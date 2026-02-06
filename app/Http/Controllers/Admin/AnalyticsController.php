<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\User;
use App\Models\MeetingNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AnalyticsController extends Controller
{
    /**
     * Show analytics dashboard
     */
    public function index(Request $request)
    {
        // Date range setup
        $dateFrom = $request->filled('date_from') 
            ? Carbon::parse($request->date_from) 
            : Carbon::now()->subDays(30);
            
        $dateTo = $request->filled('date_to') 
            ? Carbon::parse($request->date_to) 
            : Carbon::now();
        
        // Overall statistics
        $totalVisitors = Visitor::whereBetween('created_at', [$dateFrom, $dateTo])->count();
        $checkedInVisitors = Visitor::whereBetween('created_at', [$dateFrom, $dateTo])
            ->whereIn('status', ['checked_in', 'in_meeting', 'checked_out'])
            ->count();
        $waitingVisitors = Visitor::whereBetween('created_at', [$dateFrom, $dateTo])
            ->where('status', 'waiting')
            ->count();
        $noShowVisitors = Visitor::whereBetween('created_at', [$dateFrom, $dateTo])
            ->where('status', 'no_show')
            ->count();
        
        // Visitor trends by day
        $visitorTrends = $this->getVisitorTrends($dateFrom, $dateTo);
        
        // Peak hours
        $peakHours = $this->getPeakHours($dateFrom, $dateTo);
        
        // Office holder statistics
        $officeHolderStats = $this->getOfficeHolderStats($dateFrom, $dateTo);
        
        // Visit type statistics
        $visitTypeStats = $this->getVisitTypeStats($dateFrom, $dateTo);
        
        // Duration statistics
        $durationStats = $this->getDurationStats($dateFrom, $dateTo);
        
        // Waiting time statistics
        $waitingTimeStats = $this->getWaitingTimeStats($dateFrom, $dateTo);
        
        // Meeting statistics
        $meetingStats = $this->getMeetingStats($dateFrom, $dateTo);
        
        // Top visitors
        $topVisitors = $this->getTopVisitors($dateFrom, $dateTo);
        
        // Department statistics
        $departmentStats = $this->getDepartmentStats($dateFrom, $dateTo);
        
        // Status distribution
        $statusDistribution = $this->getStatusDistribution($dateFrom, $dateTo);
        
        return view('admin.analytics.index', compact(
            'totalVisitors',
            'checkedInVisitors',
            'waitingVisitors',
            'noShowVisitors',
            'visitorTrends',
            'peakHours',
            'officeHolderStats',
            'visitTypeStats',
            'durationStats',
            'waitingTimeStats',
            'meetingStats',
            'topVisitors',
            'departmentStats',
            'statusDistribution',
            'dateFrom',
            'dateTo'
        ));
    }
    
    /**
     * Export analytics data
     */
    public function export(Request $request)
    {
        $dateFrom = $request->filled('date_from') 
            ? Carbon::parse($request->date_from) 
            : Carbon::now()->subDays(30);
            
        $dateTo = $request->filled('date_to') 
            ? Carbon::parse($request->date_to) 
            : Carbon::now();
        
        // Get all data for export
        $data = [
            'date_range' => $dateFrom->format('Y-m-d') . ' to ' . $dateTo->format('Y-m-d'),
            'total_visitors' => Visitor::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'checked_in_visitors' => Visitor::whereBetween('created_at', [$dateFrom, $dateTo])
                ->whereIn('status', ['checked_in', 'in_meeting', 'checked_out'])
                ->count(),
            'average_duration' => Visitor::whereBetween('created_at', [$dateFrom, $dateTo])
                ->whereNotNull('duration_minutes')
                ->avg('duration_minutes'),
            'average_waiting_time' => Visitor::whereBetween('created_at', [$dateFrom, $dateTo])
                ->whereNotNull('waiting_time_minutes')
                ->avg('waiting_time_minutes'),
        ];
        
        $filename = 'analytics_export_' . date('Y-m-d_H-i-s') . '.json';
        
        return response()->json($data, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
    
    /**
     * Get visitor trends data
     */
    private function getVisitorTrends($dateFrom, $dateTo)
    {
        $period = CarbonPeriod::create($dateFrom, $dateTo);
        
        $trends = [];
        foreach ($period as $date) {
            $count = Visitor::whereDate('created_at', $date)->count();
            $trends[] = [
                'date' => $date->format('Y-m-d'),
                'label' => $date->format('M d'),
                'count' => $count
            ];
        }
        
        return $trends;
    }
    
    /**
     * Get peak hours data
     */
    private function getPeakHours($dateFrom, $dateTo)
    {
        $peakHours = Visitor::select(
                DB::raw('HOUR(check_in_time) as hour'),
                DB::raw('COUNT(*) as count')
            )
            ->whereBetween('check_in_time', [$dateFrom, $dateTo])
            ->whereNotNull('check_in_time')
            ->groupBy(DB::raw('HOUR(check_in_time)'))
            ->orderBy('count', 'desc')
            ->limit(8)
            ->get()
            ->map(function($item) {
                $hour = $item->hour;
                $period = $hour >= 12 ? 'PM' : 'AM';
                $displayHour = $hour % 12;
                $displayHour = $displayHour == 0 ? 12 : $displayHour;
                
                return [
                    'hour' => $hour,
                    'label' => $displayHour . ':00 ' . $period,
                    'count' => $item->count
                ];
            });
        
        return $peakHours;
    }
    
    /**
     * Get office holder statistics
     */
    private function getOfficeHolderStats($dateFrom, $dateTo)
    {
        $stats = Visitor::select(
                'users.name',
                DB::raw('COUNT(visitors.id) as visitor_count'),
                DB::raw('AVG(visitors.duration_minutes) as avg_duration'),
                DB::raw('AVG(visitors.waiting_time_minutes) as avg_waiting_time')
            )
            ->join('users', 'visitors.to_see_user_id', '=', 'users.id')
            ->whereBetween('visitors.created_at', [$dateFrom, $dateTo])
            ->whereIn('visitors.status', ['checked_in', 'in_meeting', 'checked_out'])
            ->groupBy('users.id', 'users.name')
            ->orderBy('visitor_count', 'desc')
            ->limit(10)
            ->get();
        
        return $stats;
    }
    
    /**
     * Get visit type statistics
     */
    private function getVisitTypeStats($dateFrom, $dateTo)
    {
        $stats = Visitor::select(
                'visit_type',
                DB::raw('COUNT(*) as count'),
                DB::raw('ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM visitors WHERE created_at BETWEEN ? AND ?), 1) as percentage')
            )
            ->addBinding([$dateFrom, $dateTo], 'select')
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->groupBy('visit_type')
            ->get();
        
        return $stats;
    }
    
    /**
     * Get duration statistics
     */
    private function getDurationStats($dateFrom, $dateTo)
    {
        $stats = Visitor::whereBetween('created_at', [$dateFrom, $dateTo])
            ->whereNotNull('duration_minutes')
            ->where('duration_minutes', '>', 0)
            ->select(
                DB::raw('AVG(duration_minutes) as average'),
                DB::raw('MIN(duration_minutes) as minimum'),
                DB::raw('MAX(duration_minutes) as maximum'),
                DB::raw('COUNT(*) as total')
            )
            ->first();
        
        return $stats;
    }
    
    /**
     * Get waiting time statistics
     */
    private function getWaitingTimeStats($dateFrom, $dateTo)
    {
        $stats = Visitor::whereBetween('created_at', [$dateFrom, $dateTo])
            ->whereNotNull('waiting_time_minutes')
            ->where('waiting_time_minutes', '>', 0)
            ->select(
                DB::raw('AVG(waiting_time_minutes) as average'),
                DB::raw('MIN(waiting_time_minutes) as minimum'),
                DB::raw('MAX(waiting_time_minutes) as maximum'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN waiting_time_minutes > 30 THEN 1 ELSE 0 END) as long_wait_count')
            )
            ->first();
        
        return $stats;
    }
    
    /**
     * Get meeting statistics
     */
    private function getMeetingStats($dateFrom, $dateTo)
    {
        $stats = [
            'total_meetings' => MeetingNote::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'meeting_types' => MeetingNote::whereBetween('created_at', [$dateFrom, $dateTo])
                ->select('meeting_type', DB::raw('COUNT(*) as count'))
                ->groupBy('meeting_type')
                ->get(),
            'importance_levels' => MeetingNote::whereBetween('created_at', [$dateFrom, $dateTo])
                ->select('importance', DB::raw('COUNT(*) as count'))
                ->groupBy('importance')
                ->get(),
            'follow_up_count' => MeetingNote::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('requires_follow_up', true)
                ->count(),
        ];
        
        return $stats;
    }
    
    /**
     * Get top visitors (frequent visitors)
     */
    private function getTopVisitors($dateFrom, $dateTo)
    {
        $topVisitors = Visitor::select(
                'full_name',
                'email',
                'phone',
                'company',
                DB::raw('COUNT(*) as visit_count'),
                DB::raw('AVG(duration_minutes) as avg_duration'),
                DB::raw('MAX(created_at) as last_visit')
            )
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->whereIn('status', ['checked_in', 'in_meeting', 'checked_out'])
            ->groupBy('email', 'phone', 'full_name', 'company')
            ->having('visit_count', '>', 1)
            ->orderBy('visit_count', 'desc')
            ->limit(10)
            ->get();
        
        return $topVisitors;
    }
    
    /**
     * Get department statistics
     */
    private function getDepartmentStats($dateFrom, $dateTo)
    {
        $stats = Visitor::select(
                'users.department',
                DB::raw('COUNT(visitors.id) as visitor_count'),
                DB::raw('AVG(visitors.duration_minutes) as avg_duration')
            )
            ->join('users', 'visitors.to_see_user_id', '=', 'users.id')
            ->whereBetween('visitors.created_at', [$dateFrom, $dateTo])
            ->whereIn('visitors.status', ['checked_in', 'in_meeting', 'checked_out'])
            ->whereNotNull('users.department')
            ->groupBy('users.department')
            ->orderBy('visitor_count', 'desc')
            ->limit(10)
            ->get();
        
        return $stats;
    }
    
    /**
     * Get status distribution
     */
    private function getStatusDistribution($dateFrom, $dateTo)
    {
        $distribution = Visitor::select(
                'status',
                DB::raw('COUNT(*) as count'),
                DB::raw('ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM visitors WHERE created_at BETWEEN ? AND ?), 1) as percentage')
            )
            ->addBinding([$dateFrom, $dateTo], 'select')
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->groupBy('status')
            ->get();
        
        return $distribution;
    }
    
    /**
     * Get real-time statistics for dashboard
     */
    public function getRealTimeStats()
    {
        $now = Carbon::now();
        $todayStart = Carbon::today();
        
        $stats = [
            'today' => [
                'total' => Visitor::whereDate('created_at', $todayStart)->count(),
                'waiting' => Visitor::where('status', 'waiting')->whereDate('created_at', $todayStart)->count(),
                'in_meeting' => Visitor::where('status', 'in_meeting')->whereDate('created_at', $todayStart)->count(),
                'checked_out' => Visitor::where('status', 'checked_out')->whereDate('created_at', $todayStart)->count(),
            ],
            'current' => [
                'waiting' => Visitor::where('status', 'waiting')->count(),
                'in_meeting' => Visitor::where('status', 'in_meeting')->count(),
                'long_waiting' => Visitor::where('status', 'waiting')
                    ->where('waiting_time_minutes', '>', 30)
                    ->count(),
            ],
            'peak_hour' => Visitor::select(
                    DB::raw('HOUR(check_in_time) as hour'),
                    DB::raw('COUNT(*) as count')
                )
                ->whereDate('check_in_time', $todayStart)
                ->whereNotNull('check_in_time')
                ->groupBy(DB::raw('HOUR(check_in_time)'))
                ->orderBy('count', 'desc')
                ->first(),
        ];
        
        return response()->json($stats);
    }
    
    /**
     * Generate custom report
     */
    public function generateReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:daily,weekly,monthly,yearly,custom',
            'date_from' => 'required_if:report_type,custom|date',
            'date_to' => 'required_if:report_type,custom|date',
        ]);
        
        $reportType = $request->report_type;
        $now = Carbon::now();
        
        switch ($reportType) {
            case 'daily':
                $dateFrom = $now->copy()->startOfDay();
                $dateTo = $now->copy()->endOfDay();
                $groupBy = 'hour';
                break;
                
            case 'weekly':
                $dateFrom = $now->copy()->startOfWeek();
                $dateTo = $now->copy()->endOfWeek();
                $groupBy = 'day';
                break;
                
            case 'monthly':
                $dateFrom = $now->copy()->startOfMonth();
                $dateTo = $now->copy()->endOfMonth();
                $groupBy = 'day';
                break;
                
            case 'yearly':
                $dateFrom = $now->copy()->startOfYear();
                $dateTo = $now->copy()->endOfYear();
                $groupBy = 'month';
                break;
                
            case 'custom':
                $dateFrom = Carbon::parse($request->date_from)->startOfDay();
                $dateTo = Carbon::parse($request->date_to)->endOfDay();
                $groupBy = 'day';
                break;
        }
        
        // Generate report data based on grouping
        $reportData = $this->generateGroupedReport($dateFrom, $dateTo, $groupBy);
        
        return response()->json([
            'success' => true,
            'report_type' => $reportType,
            'date_range' => $dateFrom->format('Y-m-d') . ' to ' . $dateTo->format('Y-m-d'),
            'data' => $reportData
        ]);
    }
    
    /**
     * Generate grouped report data
     */
    private function generateGroupedReport($dateFrom, $dateTo, $groupBy)
    {
        $query = Visitor::whereBetween('created_at', [$dateFrom, $dateTo]);
        
        switch ($groupBy) {
            case 'hour':
                $query->select(
                    DB::raw('HOUR(created_at) as period'),
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN status = "checked_out" THEN 1 ELSE 0 END) as completed'),
                    DB::raw('AVG(duration_minutes) as avg_duration')
                )
                ->groupBy(DB::raw('HOUR(created_at)'))
                ->orderBy('period');
                break;
                
            case 'day':
                $query->select(
                    DB::raw('DATE(created_at) as period'),
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN status = "checked_out" THEN 1 ELSE 0 END) as completed'),
                    DB::raw('AVG(duration_minutes) as avg_duration')
                )
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('period');
                break;
                
            case 'month':
                $query->select(
                    DB::raw('DATE_FORMAT(created_at, "%Y-%m") as period'),
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN status = "checked_out" THEN 1 ELSE 0 END) as completed'),
                    DB::raw('AVG(duration_minutes) as avg_duration')
                )
                ->groupBy(DB::raw('DATE_FORMAT(created_at, "%Y-%m")'))
                ->orderBy('period');
                break;
        }
        
        return $query->get();
    }
}