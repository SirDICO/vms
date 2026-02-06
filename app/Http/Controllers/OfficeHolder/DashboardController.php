<?php
namespace App\Http\Controllers\OfficeHolder;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\MeetingNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    /**
     * Show office holder dashboard
     */
    public function index()
    {
        $userId = Auth::id();
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        
        // Today's statistics
        $todayVisitors = Visitor::where('to_see_user_id', $userId)
            ->whereDate('created_at', $today)
            ->count();
        
        $scheduledToday = Visitor::where('to_see_user_id', $userId)
            ->whereDate('scheduled_time', $today)
            ->count();
        
        $completedToday = Visitor::where('to_see_user_id', $userId)
            ->whereDate('check_in_time', $today)
            ->where('status', 'checked_out')
            ->count();
        
        // Waiting visitors
        $waitingVisitors = Visitor::where('to_see_user_id', $userId)
            ->where('status', 'waiting')
            ->count();
        
        $longWaitVisitors = Visitor::where('to_see_user_id', $userId)
            ->where('status', 'waiting')
            ->where('waiting_time_minutes', '>', 30)
            ->count();
        
        $myWaitingVisitors = Visitor::where('to_see_user_id', $userId)
            ->where('status', 'waiting')
            ->orderBy('check_in_time')
            ->get();
        
        // Weekly statistics
        $weeklyVisitors = Visitor::where('to_see_user_id', $userId)
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->count();
        
        $completedThisWeek = Visitor::where('to_see_user_id', $userId)
            ->whereBetween('check_in_time', [$startOfWeek, $endOfWeek])
            ->where('status', 'checked_out')
            ->count();
        
        // Monthly statistics
        $monthlyVisitors = Visitor::where('to_see_user_id', $userId)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();
        
        // Average calculations
        $averageMeetingTime = $this->calculateAverageMeetingTime($userId);
        $averageWaitTime = $this->calculateAverageWaitTime($userId);
        
        // Work days this month
        $workDays = $this->getWorkDaysInMonth();
        $averageDailyVisitors = $workDays > 0 ? round($monthlyVisitors / $workDays, 1) : 0;
        
        // Today's schedule
        $todaysSchedule = Visitor::where('to_see_user_id', $userId)
            ->where(function($query) use ($today) {
                $query->whereDate('scheduled_time', $today)
                      ->orWhere(function($q) use ($today) {
                          $q->whereNull('scheduled_time')
                            ->whereDate('created_at', $today);
                      });
            })
            ->orderBy('scheduled_time')
            ->get();
        
        // Upcoming scheduled visits
        $upcomingScheduled = Visitor::where('to_see_user_id', $userId)
            ->where('status', 'scheduled')
            ->where('scheduled_time', '>', now())
            ->orderBy('scheduled_time')
            ->limit(5)
            ->get();
        
        // Recent visitors for meeting notes dropdown
        $myRecentVisitors = Visitor::where('to_see_user_id', $userId)
            ->whereIn('status', ['checked_out', 'in_meeting'])
            ->whereDate('created_at', '>=', Carbon::now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
        
        return view('office-holder.dashboard.index', compact(
            'todayVisitors',
            'scheduledToday',
            'completedToday',
            'waitingVisitors',
            'longWaitVisitors',
            'myWaitingVisitors',
            'weeklyVisitors',
            'completedThisWeek',
            'monthlyVisitors',
            'averageMeetingTime',
            'averageWaitTime',
            'averageDailyVisitors',
            'todaysSchedule',
            'upcomingScheduled',
            'myRecentVisitors'
        ));
    }
    
    /**
     * Calculate average meeting time
     */
    private function calculateAverageMeetingTime($userId)
    {
        $completedVisits = Visitor::where('to_see_user_id', $userId)
            ->where('status', 'checked_out')
            ->whereNotNull('meeting_start_time')
            ->whereNotNull('meeting_end_time')
            ->get();
        
        if ($completedVisits->isEmpty()) {
            return 'N/A';
        }
        
        $totalMinutes = $completedVisits->sum(function($visit) {
            return $visit->meeting_start_time->diffInMinutes($visit->meeting_end_time);
        });
        
        $averageMinutes = round($totalMinutes / $completedVisits->count());
        
        if ($averageMinutes >= 60) {
            $hours = floor($averageMinutes / 60);
            $minutes = $averageMinutes % 60;
            return "{$hours}h {$minutes}m";
        }
        
        return "{$averageMinutes}m";
    }
    
    /**
     * Calculate average wait time
     */
    private function calculateAverageWaitTime($userId)
    {
        $visitsWithWait = Visitor::where('to_see_user_id', $userId)
            ->where('status', 'checked_out')
            ->whereNotNull('waiting_time_minutes')
            ->get();
        
        if ($visitsWithWait->isEmpty()) {
            return 'N/A';
        }
        
        $averageMinutes = round($visitsWithWait->avg('waiting_time_minutes'));
        
        if ($averageMinutes >= 60) {
            $hours = floor($averageMinutes / 60);
            $minutes = $averageMinutes % 60;
            return "{$hours}h {$minutes}m";
        }
        
        return "{$averageMinutes}m";
    }
    
    /**
     * Get work days in current month
     */
    private function getWorkDaysInMonth()
    {
        $now = Carbon::now();
        $start = $now->copy()->startOfMonth();
        $end = $now->copy()->endOfMonth();
        
        $workDays = 0;
        for ($date = $start; $date->lte($end); $date->addDay()) {
            if (!$date->isWeekend()) {
                $workDays++;
            }
        }
        
        return $workDays;
    }
    
    /**
     * Get waiting list via AJAX
     */
    public function getWaitingList()
    {
        $userId = Auth::id();
        
        $waitingVisitors = Visitor::where('to_see_user_id', $userId)
            ->where('status', 'waiting')
            ->orderBy('check_in_time')
            ->get()
            ->map(function($visitor) {
                return [
                    'id' => $visitor->id,
                    'name' => $visitor->full_name,
                    'company' => $visitor->company,
                    'check_in_time' => $visitor->check_in_time->format('h:i A'),
                    'waiting_time' => $visitor->waiting_time,
                    'is_long_wait' => $visitor->waiting_time_minutes > 30
                ];
            });
        
        return response()->json([
            'count' => $waitingVisitors->count(),
            'visitors' => $waitingVisitors
        ]);
    }
    
    /**
     * Show all visitors
     */
    public function visitors(Request $request)
    {
        $userId = Auth::id();
        $query = Visitor::where('to_see_user_id', $userId)
            ->orderBy('created_at', 'desc');
        
        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('visit_type')) {
            $query->where('visit_type', $request->visit_type);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('visitor_code', 'like', "%{$search}%");
            });
        }
        
        $visitors = $query->paginate(20)->withQueryString();
        
        return view('office-holder.visitors.index', compact('visitors'));
    }
    
    /**
     * Show visitor details
     */
    public function showVisitor($id)
    {
        $userId = Auth::id();
        
        $visitor = Visitor::where('to_see_user_id', $userId)
            ->with(['logs', 'meetingNotes'])
            ->findOrFail($id);
        
        $meetingNotes = $visitor->meetingNotes()->latest()->get();
        
        return view('office-holder.visitors.show', compact('visitor', 'meetingNotes'));
    }
    
    /**
     * Start meeting with visitor
     */
    public function startMeeting(Request $request, $id)
    {
        $userId = Auth::id();
        
        $visitor = Visitor::where('to_see_user_id', $userId)
            ->findOrFail($id);
        
        $visitor->update([
            'meeting_start_time' => now(),
            'status' => 'in_meeting'
        ]);
        
        // Log activity
        activity()
            ->causedBy(Auth::user())
            ->performedOn($visitor)
            ->withProperties(['meeting_started' => now()])
            ->log('meeting_started');
        
        return response()->json(['success' => true]);
    }
    
    /**
     * End meeting
     */
    public function endMeeting(Request $request, $id)
    {
        $userId = Auth::id();
        
        $visitor = Visitor::where('to_see_user_id', $userId)
            ->findOrFail($id);
        
        $visitor->update([
            'meeting_end_time' => now()
        ]);
        
        activity()
            ->causedBy(Auth::user())
            ->performedOn($visitor)
            ->withProperties(['meeting_ended' => now()])
            ->log('meeting_ended');
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Reschedule visit
     */
    public function reschedule(Request $request, $id)
    {
        $userId = Auth::id();
        
        $request->validate([
            'new_time' => 'required|date'
        ]);
        
        $visitor = Visitor::where('to_see_user_id', $userId)
            ->findOrFail($id);
        
        $oldTime = $visitor->scheduled_time;
        
        $visitor->update([
            'scheduled_time' => $request->new_time,
            'status' => 'rescheduled'
        ]);
        
        activity()
            ->causedBy(Auth::user())
            ->performedOn($visitor)
            ->withProperties([
                'old_time' => $oldTime,
                'new_time' => $request->new_time
            ])
            ->log('visit_rescheduled');
        
        // TODO: Send notification to receptionist
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Cancel visit
     */
    public function cancelVisit(Request $request, $id)
    {
        $userId = Auth::id();
        
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);
        
        $visitor = Visitor::where('to_see_user_id', $userId)
            ->findOrFail($id);
        
        $visitor->update([
            'status' => 'cancelled',
            'notes' => $visitor->notes . "\n\nCancelled by office holder. Reason: " . $request->reason
        ]);
        
        activity()
            ->causedBy(Auth::user())
            ->performedOn($visitor)
            ->withProperties(['reason' => $request->reason])
            ->log('visit_cancelled_by_office_holder');
        
        // TODO: Send notification to receptionist
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Store meeting note
     */
    public function storeMeetingNote(Request $request)
    {
        $userId = Auth::id();
        
        $request->validate([
            'visitor_id' => 'required|exists:visitors,id',
            'notes' => 'required|string',
            'meeting_type' => 'nullable|in:in_person,phone,virtual',
            'meeting_outcome' => 'nullable|in:successful,needs_follow_up,unsuccessful,rescheduled',
            'requires_follow_up' => 'boolean',
            'follow_up_action' => 'nullable|string|max:255',
            'follow_up_date' => 'nullable|date',
            'is_confidential' => 'boolean'
        ]);
        
        // Verify visitor belongs to this office holder
        $visitor = Visitor::where('to_see_user_id', $userId)
            ->findOrFail($request->visitor_id);
        
        $meetingNote = MeetingNote::create([
            'visitor_id' => $visitor->id,
            'office_holder_id' => $userId,
            'notes' => $request->notes,
            'meeting_type' => $request->meeting_type ?? 'in_person',
            'meeting_outcome' => $request->meeting_outcome,
            'requires_follow_up' => $request->boolean('requires_follow_up'),
            'follow_up_action' => $request->follow_up_action,
            'follow_up_date' => $request->follow_up_date,
            'is_confidential' => $request->boolean('is_confidential')
        ]);
        
        // Update visitor notes if needed
        if ($request->filled('notes')) {
            $visitor->update([
                'notes' => $visitor->notes . "\n\nMeeting Note: " . $request->notes
            ]);
        }
        
        activity()
            ->causedBy(Auth::user())
            ->performedOn($visitor)
            ->withProperties(['meeting_note_id' => $meetingNote->id])
            ->log('meeting_note_added');
        
        return response()->json(['success' => true, 'note' => $meetingNote]);
    }
}