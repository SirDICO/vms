<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LogController extends Controller
{
    /**
     * Display activity logs
     */
    public function index(Request $request)
    {
        // Start with base query
        $query = Activity::with(['causer', 'subject'])
            ->latest();
        
        // Apply filters
        if ($request->filled('causer_id')) {
            $query->where('causer_id', $request->causer_id);
        }
        
        if ($request->filled('subject_type')) {
            $query->where('subject_type', $request->subject_type);
        }
        
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        
        if ($request->filled('log_name')) {
            $query->where('log_name', $request->log_name);
        }
        
        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }
        
        if ($request->filled('description')) {
            $query->where('description', 'like', '%' . $request->description . '%');
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('properties', 'like', "%{$search}%")
                  ->orWhereHas('causer', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->filled('has_properties')) {
            $query->whereNotNull('properties');
        }
        
        // Get paginated results
        $activities = $query->paginate(50)->withQueryString();
        
        // Get filter options
        $users = User::where('is_active', true)->orderBy('name')->get();
        $logNames = Activity::distinct()->whereNotNull('log_name')->pluck('log_name');
        $subjectTypes = Activity::distinct()->whereNotNull('subject_type')->pluck('subject_type');
        $events = Activity::distinct()->whereNotNull('event')->pluck('event');
        $descriptions = Activity::distinct()->whereNotNull('description')->pluck('description');
        
        // Get statistics
        $stats = $this->getLogStatistics();
        
        return view('admin.logs.index', compact(
            'activities', 
            'users', 
            'logNames', 
            'subjectTypes', 
            'events', 
            'descriptions',
            'stats'
        ));
    }
    
    /**
     * Get log statistics
     */
    private function getLogStatistics()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $weekStart = Carbon::now()->startOfWeek();
        $monthStart = Carbon::now()->startOfMonth();
        
        return [
            'today' => Activity::whereDate('created_at', $today)->count(),
            'yesterday' => Activity::whereDate('created_at', $yesterday)->count(),
            'this_week' => Activity::where('created_at', '>=', $weekStart)->count(),
            'this_month' => Activity::where('created_at', '>=', $monthStart)->count(),
            'total' => Activity::count(),
            'top_users' => Activity::selectRaw('causer_id, COUNT(*) as activity_count')
                ->whereNotNull('causer_id')
                ->groupBy('causer_id')
                ->orderByDesc('activity_count')
                ->limit(5)
                ->get()
                ->map(function($item) {
                    // Eager load the user relationship
                    $user = User::find($item->causer_id);
                    return [
                        'user' => $user,
                        'count' => $item->activity_count
                    ];
                })
                ->filter(function($item) {
                    // Filter out items where user doesn't exist
                    return $item['user'] !== null;
                }),
            'top_actions' => Activity::selectRaw('description, COUNT(*) as count')
                ->groupBy('description')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
        ];
    }
    
    /**
     * Show activity log details
     */
    public function show($id)
    {
        $activity = Activity::with(['causer', 'subject'])
            ->findOrFail($id);
        
        // Get related activities
        $relatedActivities = Activity::where('causer_id', $activity->causer_id)
            ->where('id', '!=', $activity->id)
            ->latest()
            ->limit(10)
            ->get();
        
        return view('admin.logs.show', compact('activity', 'relatedActivities'));
    }
    
    /**
     * Delete a specific activity log
     */
    public function destroy($id)
    {
        $activity = Activity::findOrFail($id);
        $activity->delete();
        
        activity()
            ->causedBy(Auth::user())
            ->withProperties([
                'ip' => request()->ip(),
                'deleted_log_id' => $id,
                'deleted_log_description' => $activity->description
            ])
            ->log('activity_log_deleted');
        
        return redirect()->route('admin.logs.index')
            ->with('success', 'Activity log deleted successfully.');
    }
    
    /**
     * Clear old activity logs
     */
    public function clearOld(Request $request)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:3650',
        ]);
        
        $days = $request->days;
        $cutoffDate = Carbon::now()->subDays($days);
        
        $deletedCount = Activity::where('created_at', '<', $cutoffDate)->delete();
        
        activity()
            ->causedBy(Auth::user())
            ->withProperties([
                'ip' => $request->ip(),
                'days' => $days,
                'deleted_count' => $deletedCount
            ])
            ->log('old_activity_logs_cleared');
        
        return redirect()->route('admin.logs.index')
            ->with('success', "Deleted {$deletedCount} activity logs older than {$days} days.");
    }
    
    /**
     * Clear all activity logs (with confirmation)
     */
    public function clearAll(Request $request)
    {
        if (!$request->has('confirm')) {
            return view('admin.logs.confirm-clear');
        }
        
        $totalCount = Activity::count();
        Activity::truncate();
        
        activity()
            ->causedBy(Auth::user())
            ->withProperties([
                'ip' => $request->ip(),
                'cleared_count' => $totalCount
            ])
            ->log('all_activity_logs_cleared');
        
        return redirect()->route('admin.logs.index')
            ->with('success', "Cleared all {$totalCount} activity logs.");
    }
    
    /**
     * Export activity logs
     */
    public function export(Request $request)
    {
        $query = Activity::with(['causer', 'subject'])->latest();
        
        // Apply same filters as index
        if ($request->filled('causer_id')) {
            $query->where('causer_id', $request->causer_id);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $activities = $query->get();
        
        $fileName = 'activity-logs-export-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];
        
        $callback = function() use ($activities) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'ID',
                'Timestamp',
                'User',
                'User Email',
                'Action',
                'Description',
                'Subject Type',
                'Subject ID',
                'Log Name',
                'Event',
                'IP Address',
                'User Agent',
                'Properties'
            ]);
            
            // Add data rows
            foreach ($activities as $activity) {
                $properties = $activity->properties ? json_encode($activity->properties) : '';
                
                fputcsv($file, [
                    $activity->id,
                    $activity->created_at->format('Y-m-d H:i:s'),
                    $activity->causer->name ?? 'System',
                    $activity->causer->email ?? '',
                    $activity->description,
                    $activity->description,
                    $activity->subject_type,
                    $activity->subject_id,
                    $activity->log_name,
                    $activity->event,
                    $activity->getExtraProperty('ip') ?? '',
                    $activity->getExtraProperty('user_agent') ?? '',
                    $properties
                ]);
            }
            
            fclose($file);
        };
        
        activity()
            ->causedBy(Auth::user())
            ->withProperties(['export_type' => 'activity_logs_csv'])
            ->log('activity_logs_exported');
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Get activity log statistics for dashboard
     */
    public function getStats()
    {
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        
        $stats = [
            'today' => Activity::whereDate('created_at', $today)->count(),
            'this_week' => Activity::where('created_at', '>=', $weekStart)->count(),
            'total' => Activity::count(),
            'top_actions_today' => Activity::selectRaw('description, COUNT(*) as count')
                ->whereDate('created_at', $today)
                ->groupBy('description')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->get()
                ->pluck('count', 'description')
                ->toArray(),
        ];
        
        return response()->json($stats);
    }
    
    /**
     * Get user activity timeline
     */
    public function userTimeline($userId)
    {
        $user = User::findOrFail($userId);
        
        $activities = Activity::where('causer_id', $userId)
            ->orWhere('subject_id', $userId)
            ->where('subject_type', User::class)
            ->with('subject')
            ->latest()
            ->paginate(30);
        
        $userStats = [
            'total_activities' => Activity::where('causer_id', $userId)->count(),
            'last_activity' => Activity::where('causer_id', $userId)->latest()->first(),
            'top_actions' => Activity::where('causer_id', $userId)
                ->selectRaw('description, COUNT(*) as count')
                ->groupBy('description')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->get(),
        ];
        
        return view('admin.logs.user-timeline', compact('user', 'activities', 'userStats'));
    }
}