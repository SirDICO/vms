<?php
// app/Http\Controllers\OfficeHolder\ReportController.php
namespace App\Http\Controllers\OfficeHolder;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\MeetingNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Show reports dashboard
     */
    public function index()
    {
        $userId = Auth::id();
        
        return view('office-holder.reports.index');
    }
    
    /**
     * Generate visitor report
     */
    public function visitorReport(Request $request)
    {
        $userId = Auth::id();
        
        // Base query
        $baseQuery = Visitor::where('to_see_user_id', $userId);
        
        // Apply filters to base query
        if ($request->filled('date_from')) {
            $baseQuery->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $baseQuery->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->filled('status')) {
            $baseQuery->where('status', $request->status);
        }
        
        if ($request->filled('visit_type')) {
            $baseQuery->where('visit_type', $request->visit_type);
        }
        
        // Get statistics using cloned queries to avoid conflicts
        $totalVisitors = (clone $baseQuery)->count();
        $completedVisitors = (clone $baseQuery)->where('status', 'checked_out')->count();
        $scheduledVisitors = (clone $baseQuery)->where('status', 'scheduled')->count();
        $cancelledVisitors = (clone $baseQuery)->where('status', 'cancelled')->count();
        
        // Get average times
        $avgWaitTime = (clone $baseQuery)->whereNotNull('waiting_time_minutes')
            ->avg('waiting_time_minutes');
        
        // Calculate average meeting time correctly
        $avgMeetingTime = Visitor::where('to_see_user_id', $userId)
            ->whereNotNull('meeting_start_time')
            ->whereNotNull('meeting_end_time')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, meeting_start_time, meeting_end_time)) as avg_time')
            ->value('avg_time');
        
        $avgTotalTime = (clone $baseQuery)->whereNotNull('duration_minutes')
            ->avg('duration_minutes');
        
        // Get visitors by hour - FIXED: Use check_in_time
        $visitorsByHourQuery = (clone $baseQuery)->whereNotNull('check_in_time')
            ->selectRaw('HOUR(check_in_time) as hour, COUNT(*) as count')
            ->groupBy(DB::raw('HOUR(check_in_time)'))
            ->orderBy('hour');
        
        $visitorsByHour = $visitorsByHourQuery->get()->pluck('count', 'hour');
        
        // Get visitors by day of week - FIXED: Use check_in_time and correct grouping
        $visitorsByDayQuery = (clone $baseQuery)->whereNotNull('check_in_time')
            ->selectRaw('DAYNAME(check_in_time) as day, COUNT(*) as count')
            ->groupBy(DB::raw('DAYNAME(check_in_time)'));
        
        // Order by day of week
        $visitorsByDayRaw = $visitorsByDayQuery->get();
        $orderedDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $visitorsByDay = collect([]);
        
        foreach ($orderedDays as $day) {
            $dayData = $visitorsByDayRaw->firstWhere('day', $day);
            $visitorsByDay[$day] = $dayData ? $dayData->count : 0;
        }
        
        // Get top visitors - FIXED: Simplify the query
        $topVisitorsQuery = (clone $baseQuery)->whereNotNull('full_name')
            ->select('full_name', DB::raw('COUNT(*) as visit_count'))
            ->groupBy('full_name')
            ->orderBy('visit_count', 'desc')
            ->limit(10);
        
        $topVisitors = $topVisitorsQuery->get();
        
        // Get top companies - FIXED: Simplify the query
        $topCompaniesQuery = (clone $baseQuery)->whereNotNull('company')
            ->where('company', '!=', '')
            ->select('company', DB::raw('COUNT(*) as visit_count'))
            ->groupBy('company')
            ->orderBy('visit_count', 'desc')
            ->limit(10);
        
        $topCompanies = $topCompaniesQuery->get();
        
        // Get detailed visitor list
        $visitors = (clone $baseQuery)->orderBy('created_at', 'desc')->paginate(50);
        
        return view('office-holder.reports.visitor', compact(
            'totalVisitors',
            'completedVisitors',
            'scheduledVisitors',
            'cancelledVisitors',
            'avgWaitTime',
            'avgMeetingTime',
            'avgTotalTime',
            'visitorsByHour',
            'visitorsByDay',
            'topVisitors',
            'topCompanies',
            'visitors'
        ));
    }
    
    /**
     * Generate meeting report
     */
    public function meetingReport(Request $request)
    {
        $userId = Auth::id();
        
        $query = MeetingNote::where('office_holder_id', $userId)
            ->with(['visitor']);
        
        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->filled('meeting_type')) {
            $query->where('meeting_type', $request->meeting_type);
        }
        
        if ($request->filled('meeting_outcome')) {
            $query->where('meeting_outcome', $request->meeting_outcome);
        }
        
        if ($request->filled('requires_follow_up')) {
            $query->where('requires_follow_up', $request->boolean('requires_follow_up'));
        }
        
        // Get statistics
        $totalMeetings = $query->count();
        $inPersonMeetings = MeetingNote::where('office_holder_id', $userId)
            ->where('meeting_type', 'in_person')->count();
        $phoneMeetings = MeetingNote::where('office_holder_id', $userId)
            ->where('meeting_type', 'phone')->count();
        $virtualMeetings = MeetingNote::where('office_holder_id', $userId)
            ->where('meeting_type', 'virtual')->count();
        
        // Meeting outcomes
        $successfulMeetings = MeetingNote::where('office_holder_id', $userId)
            ->where('meeting_outcome', 'successful')->count();
        $needsFollowUp = MeetingNote::where('office_holder_id', $userId)
            ->where('meeting_outcome', 'needs_follow_up')->count();
        $unsuccessfulMeetings = MeetingNote::where('office_holder_id', $userId)
            ->where('meeting_outcome', 'unsuccessful')->count();
        
        // Follow-up statistics
        $followUpRequired = MeetingNote::where('office_holder_id', $userId)
            ->where('requires_follow_up', true)->count();
        $followUpCompleted = MeetingNote::where('office_holder_id', $userId)
            ->where('requires_follow_up', true)
            ->where('follow_up_date', '<', now())
            ->count();
        $followUpPending = MeetingNote::where('office_holder_id', $userId)
            ->where('requires_follow_up', true)
            ->where('follow_up_date', '>', now())
            ->count();
        
        // Get meetings by type
        $meetingsByType = MeetingNote::where('office_holder_id', $userId)
            ->selectRaw('meeting_type, COUNT(*) as count')
            ->groupBy('meeting_type')
            ->pluck('count', 'meeting_type');
        
        // Get meetings by outcome
        $meetingsByOutcome = MeetingNote::where('office_holder_id', $userId)
            ->whereNotNull('meeting_outcome')
            ->selectRaw('meeting_outcome, COUNT(*) as count')
            ->groupBy('meeting_outcome')
            ->pluck('count', 'meeting_outcome');
        
        // Get monthly meeting trends
        $monthlyMeetings = MeetingNote::where('office_holder_id', $userId)
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Get detailed meeting notes
        $meetingNotes = $query->orderBy('created_at', 'desc')->paginate(50);
        
        return view('office-holder.reports.meeting', compact(
            'totalMeetings',
            'inPersonMeetings',
            'phoneMeetings',
            'virtualMeetings',
            'successfulMeetings',
            'needsFollowUp',
            'unsuccessfulMeetings',
            'followUpRequired',
            'followUpCompleted',
            'followUpPending',
            'meetingsByType',
            'meetingsByOutcome',
            'monthlyMeetings',
            'meetingNotes'
        ));
    }
    
    /**
     * Generate waiting time report
    */
    public function waitingTimeReport(Request $request)
    {
        $userId = Auth::id();
        
        // Base query
        $baseQuery = Visitor::where('to_see_user_id', $userId)
            ->whereNotNull('waiting_time_minutes')
            ->where('waiting_time_minutes', '>', 0);
        
        // Apply filters
        if ($request->filled('date_from')) {
            $baseQuery->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $baseQuery->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Statistics
        $totalVisits = (clone $baseQuery)->count();
        $avgWaitingTime = $totalVisits > 0 ? (clone $baseQuery)->avg('waiting_time_minutes') : 0;
        $maxWaitingTime = $totalVisits > 0 ? (clone $baseQuery)->max('waiting_time_minutes') : 0;
        $minWaitingTime = $totalVisits > 0 ? (clone $baseQuery)->min('waiting_time_minutes') : 0;
        
        // Distribution
        $lessThan15 = $totalVisits > 0 ? (clone $baseQuery)->where('waiting_time_minutes', '<=', 15)->count() : 0;
        $between15and30 = $totalVisits > 0 ? (clone $baseQuery)->whereBetween('waiting_time_minutes', [16, 30])->count() : 0;
        $between31and60 = $totalVisits > 0 ? (clone $baseQuery)->whereBetween('waiting_time_minutes', [31, 60])->count() : 0;
        $moreThan60 = $totalVisits > 0 ? (clone $baseQuery)->where('waiting_time_minutes', '>', 60)->count() : 0;
        
        // Longest waits
        $longestWaits = (clone $baseQuery)->orderBy('waiting_time_minutes', 'desc')
            ->limit(20)
            ->get();
        
        // Average wait by hour
        $avgWaitByHour = Visitor::where('to_see_user_id', $userId)
            ->whereNotNull('waiting_time_minutes')
            ->where('waiting_time_minutes', '>', 0)
            ->whereNotNull('check_in_time')
            ->selectRaw('HOUR(check_in_time) as hour, AVG(waiting_time_minutes) as avg_wait')
            ->groupBy(DB::raw('HOUR(check_in_time)'))
            ->orderBy('hour')
            ->get();
        
        // Average wait by day
        $avgWaitByDay = Visitor::where('to_see_user_id', $userId)
            ->whereNotNull('waiting_time_minutes')
            ->where('waiting_time_minutes', '>', 0)
            ->whereNotNull('check_in_time')
            ->selectRaw('DAYNAME(check_in_time) as day, AVG(waiting_time_minutes) as avg_wait')
            ->groupBy(DB::raw('DAYNAME(check_in_time)'))
            ->orderByRaw("FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')")
            ->get();
        
        return view('office-holder.reports.waiting-time', compact(
            'totalVisits',
            'avgWaitingTime',
            'maxWaitingTime',
            'minWaitingTime',
            'lessThan15',
            'between15and30',
            'between31and60',
            'moreThan60',
            'longestWaits',
            'avgWaitByHour',
            'avgWaitByDay'
        ));
    }
    
   /**
     * Generate productivity report
     */
    public function productivityReport(Request $request)
    {
        $userId = Auth::id();
        
        // Get date range
        $dateFrom = $request->filled('date_from') ? $request->date_from : Carbon::now()->startOfMonth()->format('Y-m-d');
        $dateTo = $request->filled('date_to') ? $request->date_to : Carbon::now()->endOfMonth()->format('Y-m-d');
        
        // Daily statistics
        $dailyStats = Visitor::where('to_see_user_id', $userId)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->selectRaw('DATE(created_at) as date, 
                        COUNT(*) as total_visitors,
                        SUM(CASE WHEN status = "checked_out" THEN 1 ELSE 0 END) as completed,
                        SUM(CASE WHEN status = "waiting" THEN 1 ELSE 0 END) as waiting,
                        SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) as cancelled,
                        AVG(waiting_time_minutes) as avg_wait,
                        AVG(duration_minutes) as avg_duration')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        // Weekly statistics
        $weeklyStats = Visitor::where('to_see_user_id', $userId)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->selectRaw('YEAR(created_at) as year, 
                        WEEK(created_at) as week,
                        COUNT(*) as total_visitors,
                        SUM(CASE WHEN status = "checked_out" THEN 1 ELSE 0 END) as completed,
                        AVG(waiting_time_minutes) as avg_wait')
            ->groupBy('year', 'week')
            ->orderBy('year', 'desc')
            ->orderBy('week', 'desc')
            ->get();
        
        // Monthly statistics
        $monthlyStats = Visitor::where('to_see_user_id', $userId)
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month,
                        COUNT(*) as total_visitors,
                        SUM(CASE WHEN status = "checked_out" THEN 1 ELSE 0 END) as completed,
                        AVG(waiting_time_minutes) as avg_wait,
                        AVG(duration_minutes) as avg_duration')
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->get();
        
        // Busiest days
        $busiestDays = Visitor::where('to_see_user_id', $userId)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->selectRaw('DAYNAME(created_at) as day, COUNT(*) as count')
            ->groupBy('day')
            ->orderBy('count', 'desc')
            ->get();
        
        // Busiest hours
        $busiestHours = Visitor::where('to_see_user_id', $userId)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
            ->whereNotNull('created_at')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();
        
        return view('office-holder.reports.productivity', compact(
            'dailyStats',
            'weeklyStats',
            'monthlyStats',
            'busiestDays',
            'busiestHours',
            'dateFrom',
            'dateTo'
        ));
    }
    
    /**
     * Export visitor report to CSV
     */
    public function exportVisitorReport(Request $request)
    {
        $userId = Auth::id();
        $query = Visitor::where('to_see_user_id', $userId);
        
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
        
        $visitors = $query->orderBy('created_at', 'desc')->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="visitor_report_' . date('Y-m-d') . '.csv"',
        ];
        
        $callback = function() use ($visitors) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Visitor Code', 'Name', 'Phone', 'Company', 'Visit Type', 'Purpose',
                'Status', 'Scheduled Time', 'Check-in Time', 'Check-out Time',
                'Waiting Time (min)', 'Meeting Duration (min)', 'Total Duration (min)',
                'Created At'
            ]);
            
            foreach ($visitors as $visitor) {
                fputcsv($file, [
                    $visitor->visitor_code,
                    $visitor->full_name,
                    $visitor->phone,
                    $visitor->company,
                    $visitor->visit_type,
                    $visitor->purpose,
                    $visitor->status,
                    $visitor->scheduled_time ? $visitor->scheduled_time->format('Y-m-d H:i:s') : '',
                    $visitor->check_in_time ? $visitor->check_in_time->format('Y-m-d H:i:s') : '',
                    $visitor->check_out_time ? $visitor->check_out_time->format('Y-m-d H:i:s') : '',
                    $visitor->waiting_time_minutes,
                    $visitor->meeting_start_time && $visitor->meeting_end_time 
                        ? $visitor->meeting_start_time->diffInMinutes($visitor->meeting_end_time) : '',
                    $visitor->duration_minutes,
                    $visitor->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Export meeting report to CSV
     */
    public function exportMeetingReport(Request $request)
    {
        $userId = Auth::id();
        
        $query = MeetingNote::where('office_holder_id', $userId)
            ->with(['visitor']);
        
        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $meetingNotes = $query->orderBy('created_at', 'desc')->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="meeting_report_' . date('Y-m-d') . '.csv"',
        ];
        
        $callback = function() use ($meetingNotes) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Meeting Date', 'Visitor Name', 'Visitor Company', 'Meeting Type',
                'Outcome', 'Notes', 'Follow-up Required', 'Follow-up Action',
                'Follow-up Date', 'Confidential', 'Created At'
            ]);
            
            foreach ($meetingNotes as $note) {
                fputcsv($file, [
                    $note->created_at->format('Y-m-d'),
                    $note->visitor->full_name ?? 'N/A',
                    $note->visitor->company ?? 'N/A',
                    $note->meeting_type,
                    $note->meeting_outcome,
                    substr($note->notes, 0, 200), // Limit notes length
                    $note->requires_follow_up ? 'Yes' : 'No',
                    $note->follow_up_action,
                    $note->follow_up_date ? $note->follow_up_date->format('Y-m-d') : '',
                    $note->is_confidential ? 'Yes' : 'No',
                    $note->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Generate custom report
    */
    public function customReport(Request $request)
    {
        $userId = Auth::id();
        
        // Validate request
        $request->validate([
            'report_type' => 'required|in:visitor_summary,meeting_analysis,waiting_times,productivity',
            'date_range' => 'required|in:today,this_week,this_month,last_month,custom',
            'custom_start' => 'nullable|required_if:date_range,custom|date',
            'custom_end' => 'nullable|required_if:date_range,custom|date|after_or_equal:custom_start',
            'group_by' => 'nullable|in:day,week,month,visit_type,status',
        ]);
        
        // Determine date range
        switch ($request->date_range) {
            case 'today':
                $startDate = Carbon::today();
                $endDate = Carbon::today()->endOfDay();
                break;
            case 'this_week':
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                break;
            case 'this_month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            case 'last_month':
                $startDate = Carbon::now()->subMonth()->startOfMonth();
                $endDate = Carbon::now()->subMonth()->endOfMonth();
                break;
            case 'custom':
                $startDate = Carbon::parse($request->custom_start);
                $endDate = Carbon::parse($request->custom_end);
                break;
        }
        
        // Get group_by parameter
        $groupBy = $request->group_by;
        
        // Generate report based on type
        switch ($request->report_type) {
            case 'visitor_summary':
                $data = $this->generateVisitorSummary($userId, $startDate, $endDate, $groupBy);
                $view = 'office-holder.reports.partials.visitor-summary';
                break;
            case 'meeting_analysis':
                $data = $this->generateMeetingAnalysis($userId, $startDate, $endDate, $groupBy);
                $view = 'office-holder.reports.partials.meeting-analysis';
                break;
            case 'waiting_times':
                $data = $this->generateWaitingTimesAnalysis($userId, $startDate, $endDate, $groupBy);
                $view = 'office-holder.reports.partials.waiting-times';
                break;
            case 'productivity':
                $data = $this->generateProductivityAnalysis($userId, $startDate, $endDate, $groupBy);
                $view = 'office-holder.reports.partials.productivity';
                break;
        }
        
        // Add group_by to data array if it exists
        if ($groupBy) {
            $data['groupBy'] = $groupBy;
        }
        
        return view($view, $data);
    }
    
    private function generateVisitorSummary($userId, $startDate, $endDate, $groupBy)
    {
        $query = Visitor::where('to_see_user_id', $userId)
            ->whereBetween('created_at', [$startDate, $endDate]);
        
        if ($groupBy) {
            $data = $query->selectRaw($this->getGroupBySelect($groupBy) . ', COUNT(*) as count')
                ->groupBy(DB::raw($this->getGroupBySelect($groupBy)))
                ->orderBy('count', 'desc')
                ->get();
        } else {
            $data = $query->get();
        }
        
        $totalVisitors = $data->count();
        $completed = $data->where('status', 'checked_out')->count();
        $waiting = $data->where('status', 'waiting')->count();
        $cancelled = $data->where('status', 'cancelled')->count();
        
        return compact('data', 'totalVisitors', 'completed', 'waiting', 'cancelled', 'startDate', 'endDate');
    }
    
    private function generateMeetingAnalysis($userId, $startDate, $endDate, $groupBy)
    {
        $query = MeetingNote::where('office_holder_id', $userId)
            ->whereBetween('created_at', [$startDate, $endDate]);
        
        if ($groupBy) {
            $data = $query->selectRaw($this->getGroupBySelect($groupBy) . ', COUNT(*) as count')
                ->groupBy(DB::raw($this->getGroupBySelect($groupBy)))
                ->orderBy('count', 'desc')
                ->get();
        } else {
            $data = $query->with('visitor')->get();
        }
        
        $totalMeetings = $data->count();
        $successful = $data->where('meeting_outcome', 'successful')->count();
        $needsFollowUp = $data->where('meeting_outcome', 'needs_follow_up')->count();
        
        return compact('data', 'totalMeetings', 'successful', 'needsFollowUp', 'startDate', 'endDate');
    }
    
    private function generateWaitingTimesAnalysis($userId, $startDate, $endDate, $groupBy)
    {
        $query = Visitor::where('to_see_user_id', $userId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('waiting_time_minutes');
        
        if ($groupBy) {
            $data = $query->selectRaw($this->getGroupBySelect($groupBy) . ', AVG(waiting_time_minutes) as avg_wait')
                ->groupBy(DB::raw($this->getGroupBySelect($groupBy)))
                ->orderBy('avg_wait', 'desc')
                ->get();
        } else {
            $data = $query->get();
        }
        
        $avgWaitTime = $data->avg('waiting_time_minutes');
        $maxWaitTime = $data->max('waiting_time_minutes');
        $minWaitTime = $data->min('waiting_time_minutes');
        
        return compact('data', 'avgWaitTime', 'maxWaitTime', 'minWaitTime', 'startDate', 'endDate');
    }
    
    private function generateProductivityAnalysis($userId, $startDate, $endDate, $groupBy)
    {
        $query = Visitor::where('to_see_user_id', $userId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'checked_out');
        
        if ($groupBy) {
            $data = $query->selectRaw($this->getGroupBySelect($groupBy) . ', COUNT(*) as count, AVG(duration_minutes) as avg_duration')
                ->groupBy(DB::raw($this->getGroupBySelect($groupBy)))
                ->orderBy('count', 'desc')
                ->get();
        } else {
            $data = $query->get();
        }
        
        $totalMeetings = $data->count();
        $avgDuration = $data->avg('duration_minutes');
        
        return compact('data', 'totalMeetings', 'avgDuration', 'startDate', 'endDate');
    }
    
    private function getGroupBySelect($groupBy)
    {
        switch ($groupBy) {
            case 'day':
                return 'DATE(created_at)';
            case 'week':
                return 'YEAR(created_at), WEEK(created_at)';
            case 'month':
                return 'DATE_FORMAT(created_at, "%Y-%m")';
            case 'visit_type':
                return 'visit_type';
            case 'status':
                return 'status';
            default:
                return 'DATE(created_at)';
        }
    }
}