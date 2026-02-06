<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class VisitorController extends Controller
{
    /**
     * Display a listing of all visitors
     */
    public function index(Request $request)
    {
        $query = Visitor::with(['officeHolder', 'checkInBy', 'checkOutBy']);
        
        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('visitor_code', 'like', "%{$search}%")
                  ->orWhere('visitor_tag_number', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('visit_type')) {
            $query->where('visit_type', $request->visit_type);
        }
        
        if ($request->filled('user_id')) {
            $query->where('to_see_user_id', $request->user_id);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->filled('checkin_date')) {
            $query->whereDate('check_in_time', $request->checkin_date);
        }
        
        // Sorting
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        
        $visitors = $query->paginate(25)->withQueryString();
        
        // Statistics for filters
        $statuses = [
            'scheduled' => Visitor::where('status', 'scheduled')->count(),
            'waiting' => Visitor::where('status', 'waiting')->count(),
            'checked_in' => Visitor::where('status', 'checked_in')->count(),
            'in_meeting' => Visitor::where('status', 'in_meeting')->count(),
            'checked_out' => Visitor::where('status', 'checked_out')->count(),
            'no_show' => Visitor::where('status', 'no_show')->count(),
            'cancelled' => Visitor::where('status', 'cancelled')->count(),
        ];
        
        $visitTypes = [
            'official' => Visitor::where('visit_type', 'official')->count(),
            'personal' => Visitor::where('visit_type', 'personal')->count(),
        ];
        
        $officeHolders = User::where('user_type', 'office_holder')
            ->where('is_active', true)
            ->get();
        
        return view('admin.visitors.index', compact(
            'visitors',
            'statuses',
            'visitTypes',
            'officeHolders'
        ));
    }
    
    /**
     * Show individual visitor details
     */
    public function show($id)
    {
        $visitor = Visitor::with([
            'officeHolder',
            'checkInBy',
            'checkOutBy',
            'logs.user',
            'meetingNotes.officeHolder'
        ])->findOrFail($id);
        
        // Calculate statistics
        $totalVisits = Visitor::where('email', $visitor->email)
            ->orWhere('phone', $visitor->phone)
            ->count();
            
        $avgVisitDuration = Visitor::where('email', $visitor->email)
            ->orWhere('phone', $visitor->phone)
            ->whereNotNull('duration_minutes')
            ->avg('duration_minutes');
        
        // Recent visits by same person
        $recentVisits = Visitor::where(function($q) use ($visitor) {
                $q->where('email', $visitor->email)
                  ->orWhere('phone', $visitor->phone);
            })
            ->where('id', '!=', $visitor->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.visitors.show', compact(
            'visitor',
            'totalVisits',
            'avgVisitDuration',
            'recentVisits'
        ));
    }
    
    /**
     * Show edit visitor form
     */
    public function edit($id)
    {
        $visitor = Visitor::findOrFail($id);
        $officeHolders = User::where('user_type', 'office_holder')
            ->where('is_active', true)
            ->get();
            
        return view('admin.visitors.edit', compact('visitor', 'officeHolders'));
    }
    
    /**
     * Update visitor information
     */
    public function update(Request $request, $id)
    {
        $visitor = Visitor::findOrFail($id);
        
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'required|string|max:20',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'purpose' => 'required|string',
            'to_see_user_id' => 'required|exists:users,id',
            'visit_type' => 'required|in:official,personal',
            'status' => 'required|in:scheduled,waiting,checked_in,in_meeting,checked_out,no_show,cancelled',
            'notes' => 'nullable|string',
        ]);
        
        // Log the change
        $oldStatus = $visitor->status;
        
        $visitor->update($validated);
        
        if ($oldStatus !== $visitor->status) {
            // Create status change log
            \App\Models\VisitorLog::create([
                'visitor_id' => $visitor->id,
                'user_id' => Auth::id(),
                'action' => 'status_changed',
                'old_status' => $oldStatus,
                'new_status' => $visitor->status,
                'details' => json_encode([
                    'changed_by' => Auth::user()->name,
                    'reason' => 'Admin update'
                ]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
        }
        
        // Log the update activity
        activity()
            ->causedBy(Auth::user())
            ->performedOn($visitor)
            ->withProperties([
                'ip' => $request->ip(),
                'changes' => $visitor->getChanges()
            ])
            ->log('visitor_updated');
        
        return redirect()->route('admin.visitors.show', $visitor->id)
            ->with('success', 'Visitor information updated successfully.');
    }
    
    /**
     * Delete visitor (soft delete)
     */
    public function destroy(Request $request, $id)
    {
        $visitor = Visitor::findOrFail($id);
        
        // Only allow deletion if visitor is checked out or cancelled
        if (!in_array($visitor->status, ['checked_out', 'cancelled', 'no_show'])) {
            return redirect()->back()
                ->with('error', 'Cannot delete visitor with active status. Please check out or cancel first.');
        }
        
        // Log before deletion
        activity()
            ->causedBy(Auth::user())
            ->performedOn($visitor)
            ->withProperties([
                'ip' => $request->ip(),
                'visitor_data' => $visitor->toArray()
            ])
            ->log('visitor_deleted');
        
        $visitor->delete();
        
        return redirect()->route('admin.visitors.index')
            ->with('success', 'Visitor record deleted successfully.');
    }
    
    /**
     * Export visitors to CSV
     */
    public function export(Request $request)
    {
        $query = Visitor::with(['officeHolder', 'checkInBy', 'checkOutBy']);
        
        // Apply same filters as index
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $visitors = $query->orderBy('created_at', 'desc')->get();
        
        $filename = 'visitors_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($visitors) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // Headers
            fputcsv($file, [
                'Visitor Code',
                'Full Name',
                'Email',
                'Phone',
                'Company',
                'Visit Type',
                'Purpose',
                'Office Holder',
                'Check-in Time',
                'Check-out Time',
                'Status',
                'Tag Number',
                'Duration (mins)',
                'Waiting Time (mins)',
                'Created At'
            ]);
            
            // Data
            foreach ($visitors as $visitor) {
                fputcsv($file, [
                    $visitor->visitor_code,
                    $visitor->full_name,
                    $visitor->email,
                    $visitor->phone,
                    $visitor->company,
                    $visitor->visit_type,
                    $visitor->purpose,
                    $visitor->officeHolder->name ?? 'N/A',
                    $visitor->check_in_time ? $visitor->check_in_time->format('Y-m-d H:i:s') : 'N/A',
                    $visitor->check_out_time ? $visitor->check_out_time->format('Y-m-d H:i:s') : 'N/A',
                    $visitor->status,
                    $visitor->visitor_tag_number,
                    $visitor->duration_minutes,
                    $visitor->waiting_time_minutes,
                    $visitor->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Bulk update visitor statuses
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'visitor_ids' => 'required|array',
            'visitor_ids.*' => 'exists:visitors,id',
            'status' => 'required|in:scheduled,waiting,checked_in,in_meeting,checked_out,no_show,cancelled',
            'reason' => 'nullable|string|max:500'
        ]);
        
        $count = 0;
        foreach ($request->visitor_ids as $visitorId) {
            $visitor = Visitor::find($visitorId);
            $oldStatus = $visitor->status;
            
            if ($oldStatus !== $request->status) {
                $visitor->update(['status' => $request->status]);
                
                // Log the status change
                \App\Models\VisitorLog::create([
                    'visitor_id' => $visitor->id,
                    'user_id' => Auth::id(),
                    'action' => 'status_changed',
                    'old_status' => $oldStatus,
                    'new_status' => $request->status,
                    'details' => json_encode([
                        'changed_by' => Auth::user()->name,
                        'reason' => $request->reason ?? 'Bulk update'
                    ]),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
                
                $count++;
            }
        }
        
        activity()
            ->causedBy(Auth::user())
            ->withProperties([
                'ip' => $request->ip(),
                'visitor_count' => $count,
                'new_status' => $request->status
            ])
            ->log('visitors_bulk_updated');
        
        return redirect()->back()
            ->with('success', "Updated status for {$count} visitor(s).");
    }
}