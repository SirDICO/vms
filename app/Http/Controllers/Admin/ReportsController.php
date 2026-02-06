<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\User;
use App\Models\MeetingNote;
use App\Models\VisitorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class ReportsController extends Controller
{
    /**
     * Show reports dashboard
     */
    public function index()
    {
        return view('admin.reports.index');
    }

    /**
     * Generate visitor report
     */
    public function visitorReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:daily,weekly,monthly,custom',
            'date_from' => 'required_if:report_type,custom|date',
            'date_to' => 'required_if:report_type,custom|date',
            'format' => 'nullable|in:html,pdf,csv,excel'
        ]);

        $reportType = $request->report_type;
        $format = $request->format ?? 'html';
        
        // Set date range based on report type
        list($dateFrom, $dateTo) = $this->getDateRange($reportType, $request);
        
        // Get visitor data
        $visitors = $this->getVisitorReportData($dateFrom, $dateTo);
        $statistics = $this->getVisitorStatistics($dateFrom, $dateTo);
        
        if ($format === 'html') {
            return view('admin.reports.visitor-report', compact(
                'visitors',
                'statistics',
                'dateFrom',
                'dateTo',
                'reportType'
            ));
        }
        
        return $this->exportReport($format, $visitors, $statistics, $dateFrom, $dateTo, 'visitor-report');
    }

    /**
     * Generate meeting report
     */
    public function meetingReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:daily,weekly,monthly,custom',
            'date_from' => 'required_if:report_type,custom|date',
            'date_to' => 'required_if:report_type,custom|date',
            'format' => 'nullable|in:html,pdf,csv,excel'
        ]);

        $reportType = $request->report_type;
        $format = $request->format ?? 'html';
        
        // Set date range
        list($dateFrom, $dateTo) = $this->getDateRange($reportType, $request);
        
        // Get meeting data
        $meetings = MeetingNote::with(['visitor', 'officeHolder'])
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->orderBy('created_at', 'desc')
            ->get();
            
        $meetingStats = $this->getMeetingStatistics($dateFrom, $dateTo);
        
        if ($format === 'html') {
            return view('admin.reports.meeting-report', compact(
                'meetings',
                'meetingStats',
                'dateFrom',
                'dateTo',
                'reportType'
            ));
        }
        
        return $this->exportReport($format, $meetings, $meetingStats, $dateFrom, $dateTo, 'meeting-report');
    }

    /**
     * Generate attendance report
     */
    public function attendanceReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:daily,weekly,monthly,custom',
            'date_from' => 'required_if:report_type,custom|date',
            'date_to' => 'required_if:report_type,custom|date',
            'format' => 'nullable|in:html,pdf,csv,excel'
        ]);

        $reportType = $request->report_type;
        $format = $request->format ?? 'html';
        
        // Set date range
        list($dateFrom, $dateTo) = $this->getDateRange($reportType, $request);
        
        // Get attendance data
        $attendanceData = $this->getAttendanceData($dateFrom, $dateTo);
        $statistics = $this->getAttendanceStatistics($dateFrom, $dateTo);
        
        if ($format === 'html') {
            return view('admin.reports.attendance-report', compact(
                'attendanceData',
                'statistics',
                'dateFrom',
                'dateTo',
                'reportType'
            ));
        }
        
        return $this->exportReport($format, $attendanceData, $statistics, $dateFrom, $dateTo, 'attendance-report');
    }

    /**
     * Generate user activity report
     */
    public function userActivityReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:daily,weekly,monthly,custom',
            'date_from' => 'required_if:report_type,custom|date',
            'date_to' => 'required_if:report_type,custom|date',
            'user_id' => 'nullable|exists:users,id',
            'format' => 'nullable|in:html,pdf,csv,excel'
        ]);

        $reportType = $request->report_type;
        $format = $request->format ?? 'html';
        $userId = $request->user_id;
        
        // Set date range
        list($dateFrom, $dateTo) = $this->getDateRange($reportType, $request);
        
        // Get user activity data
        $activities = $this->getUserActivityData($dateFrom, $dateTo, $userId);
        $statistics = $this->getUserActivityStatistics($dateFrom, $dateTo, $userId);
        
        $users = User::where('is_active', true)->get();
        
        if ($format === 'html') {
            return view('admin.reports.user-activity-report', compact(
                'activities',
                'statistics',
                'dateFrom',
                'dateTo',
                'reportType',
                'users',
                'userId'
            ));
        }
        
        return $this->exportReport($format, $activities, $statistics, $dateFrom, $dateTo, 'user-activity-report');
    }

    /**
     * Generate summary report
     */
    public function summaryReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:daily,weekly,monthly,custom',
            'date_from' => 'required_if:report_type,custom|date',
            'date_to' => 'required_if:report_type,custom|date',
            'format' => 'nullable|in:html,pdf,csv,excel'
        ]);

        $reportType = $request->report_type;
        $format = $request->format ?? 'html';
        
        // Set date range
        list($dateFrom, $dateTo) = $this->getDateRange($reportType, $request);
        
        // Get summary data
        $summaryData = $this->getSummaryData($dateFrom, $dateTo);
        
        if ($format === 'html') {
            return view('admin.reports.summary-report', compact(
                'summaryData',
                'dateFrom',
                'dateTo',
                'reportType'
            ));
        }
        
        return $this->exportReport($format, $summaryData, [], $dateFrom, $dateTo, 'summary-report');
    }

    /**
     * Generate detailed visitor log
     */
    public function visitorLogReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:daily,weekly,monthly,custom',
            'date_from' => 'required_if:report_type,custom|date',
            'date_to' => 'required_if:report_type,custom|date',
            'format' => 'nullable|in:html,pdf,csv,excel'
        ]);

        $reportType = $request->report_type;
        $format = $request->format ?? 'html';
        
        // Set date range
        list($dateFrom, $dateTo) = $this->getDateRange($reportType, $request);
        
        // Get visitor logs
        $logs = VisitorLog::with(['visitor', 'user'])
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->orderBy('created_at', 'desc')
            ->get();
            
        $logStatistics = $this->getLogStatistics($dateFrom, $dateTo);
        
        if ($format === 'html') {
            return view('admin.reports.visitor-log-report', compact(
                'logs',
                'logStatistics',
                'dateFrom',
                'dateTo',
                'reportType'
            ));
        }
        
        return $this->exportReport($format, $logs, $logStatistics, $dateFrom, $dateTo, 'visitor-log-report');
    }

    /**
     * Get date range based on report type
     */
    private function getDateRange($reportType, $request)
    {
        $now = Carbon::now();
        
        switch ($reportType) {
            case 'daily':
                $dateFrom = $now->copy()->startOfDay();
                $dateTo = $now->copy()->endOfDay();
                break;
                
            case 'weekly':
                $dateFrom = $now->copy()->startOfWeek();
                $dateTo = $now->copy()->endOfWeek();
                break;
                
            case 'monthly':
                $dateFrom = $now->copy()->startOfMonth();
                $dateTo = $now->copy()->endOfMonth();
                break;
                
            case 'custom':
                $dateFrom = Carbon::parse($request->date_from)->startOfDay();
                $dateTo = Carbon::parse($request->date_to)->endOfDay();
                break;
                
            default:
                $dateFrom = $now->copy()->startOfMonth();
                $dateTo = $now->copy()->endOfMonth();
        }
        
        return [$dateFrom, $dateTo];
    }

    /**
     * Get visitor report data
     */
    private function getVisitorReportData($dateFrom, $dateTo)
    {
        return Visitor::with(['officeHolder', 'checkInBy', 'checkOutBy'])
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get visitor statistics
     */
    private function getVisitorStatistics($dateFrom, $dateTo)
    {
        return [
            'total_visitors' => Visitor::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'checked_in' => Visitor::whereBetween('check_in_time', [$dateFrom, $dateTo])->count(),
            'checked_out' => Visitor::whereBetween('check_out_time', [$dateFrom, $dateTo])->count(),
            'official_visits' => Visitor::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('visit_type', 'official')->count(),
            'personal_visits' => Visitor::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('visit_type', 'personal')->count(),
            'avg_duration' => Visitor::whereBetween('created_at', [$dateFrom, $dateTo])
                ->whereNotNull('duration_minutes')
                ->avg('duration_minutes'),
            'avg_waiting_time' => Visitor::whereBetween('created_at', [$dateFrom, $dateTo])
                ->whereNotNull('waiting_time_minutes')
                ->avg('waiting_time_minutes'),
            'top_office_holder' => Visitor::select('users.name', DB::raw('COUNT(visitors.id) as count'))
                ->join('users', 'visitors.to_see_user_id', '=', 'users.id')
                ->whereBetween('visitors.created_at', [$dateFrom, $dateTo])
                ->groupBy('users.id', 'users.name')
                ->orderBy('count', 'desc')
                ->first(),
        ];
    }

    /**
     * Get meeting statistics
     */
    private function getMeetingStatistics($dateFrom, $dateTo)
    {
        return [
            'total_meetings' => MeetingNote::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'in_person' => MeetingNote::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('meeting_type', 'in_person')->count(),
            'phone' => MeetingNote::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('meeting_type', 'phone')->count(),
            'virtual' => MeetingNote::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('meeting_type', 'virtual')->count(),
            'high_importance' => MeetingNote::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('importance', 'high')->count(),
            'critical_importance' => MeetingNote::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('importance', 'critical')->count(),
            'follow_up_required' => MeetingNote::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('requires_follow_up', true)->count(),
            'successful_meetings' => MeetingNote::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('meeting_outcome', 'successful')->count(),
        ];
    }

    /**
     * Get attendance data
     */
    private function getAttendanceData($dateFrom, $dateTo)
    {
        return Visitor::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "checked_in" OR status = "in_meeting" THEN 1 ELSE 0 END) as active'),
                DB::raw('SUM(CASE WHEN status = "checked_out" THEN 1 ELSE 0 END) as completed'),
                DB::raw('SUM(CASE WHEN status = "no_show" THEN 1 ELSE 0 END) as no_show'),
                DB::raw('AVG(duration_minutes) as avg_duration')
            )
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'desc')
            ->get();
    }

    /**
     * Get attendance statistics
     */
    private function getAttendanceStatistics($dateFrom, $dateTo)
    {
        return [
            'total_days' => $this->getAttendanceData($dateFrom, $dateTo)->count(),
            'peak_day' => $this->getAttendanceData($dateFrom, $dateTo)
                ->sortByDesc('total')
                ->first(),
            'avg_daily_visitors' => $this->getAttendanceData($dateFrom, $dateTo)
                ->avg('total'),
            'completion_rate' => Visitor::whereBetween('created_at', [$dateFrom, $dateTo])
                ->where('status', 'checked_out')
                ->count() * 100 / max(Visitor::whereBetween('created_at', [$dateFrom, $dateTo])->count(), 1),
        ];
    }

    /**
     * Get user activity data
     */
    private function getUserActivityData($dateFrom, $dateTo, $userId = null)
    {
        $query = VisitorLog::with(['user', 'visitor'])
            ->whereBetween('created_at', [$dateFrom, $dateTo]);
            
        if ($userId) {
            $query->where('user_id', $userId);
        }
        
        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get user activity statistics
     */
    private function getUserActivityStatistics($dateFrom, $dateTo, $userId = null)
    {
        $query = VisitorLog::whereBetween('created_at', [$dateFrom, $dateTo]);
        
        if ($userId) {
            $query->where('user_id', $userId);
        }
        
        $totalActivities = $query->count();
        
        return [
            'total_activities' => $totalActivities,
            'top_actions' => VisitorLog::select('action', DB::raw('COUNT(*) as count'))
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->when($userId, function($q) use ($userId) {
                    return $q->where('user_id', $userId);
                })
                ->groupBy('action')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->get(),
            'busiest_day' => VisitorLog::select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('COUNT(*) as count')
                )
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->when($userId, function($q) use ($userId) {
                    return $q->where('user_id', $userId);
                })
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('count', 'desc')
                ->first(),
        ];
    }

    /**
     * Get summary data
     */
    private function getSummaryData($dateFrom, $dateTo)
    {
        return [
            'visitors' => $this->getVisitorStatistics($dateFrom, $dateTo),
            'meetings' => $this->getMeetingStatistics($dateFrom, $dateTo),
            'attendance' => $this->getAttendanceStatistics($dateFrom, $dateTo),
            'user_activity' => $this->getUserActivityStatistics($dateFrom, $dateTo),
        ];
    }

    /**
     * Get log statistics
     */
    private function getLogStatistics($dateFrom, $dateTo)
    {
        return [
            'total_logs' => VisitorLog::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'unique_visitors' => VisitorLog::whereBetween('created_at', [$dateFrom, $dateTo])
                ->distinct('visitor_id')
                ->count('visitor_id'),
            'unique_users' => VisitorLog::whereBetween('created_at', [$dateFrom, $dateTo])
                ->distinct('user_id')
                ->count('user_id'),
            'most_common_action' => VisitorLog::select('action', DB::raw('COUNT(*) as count'))
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->groupBy('action')
                ->orderBy('count', 'desc')
                ->first(),
        ];
    }

    /**
     * Export report in different formats
     */
    private function exportReport($format, $data, $statistics, $dateFrom, $dateTo, $reportType)
    {
        $filename = $reportType . '_' . $dateFrom->format('Y-m-d') . '_to_' . $dateTo->format('Y-m-d');
        
        switch ($format) {
            case 'pdf':
                // Return PDF view (you can use a PDF library like DomPDF)
                return response()->view('admin.reports.pdf.' . $reportType, compact('data', 'statistics', 'dateFrom', 'dateTo'))
                    ->header('Content-Type', 'application/pdf')
                    ->header('Content-Disposition', 'attachment; filename="' . $filename . '.pdf"');
                    
            case 'csv':
                $headers = [
                    'Content-Type' => 'text/csv',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
                ];
                
                $callback = function() use ($data, $statistics) {
                    $file = fopen('php://output', 'w');
                    fwrite($file, "\xEF\xBB\xBF"); // UTF-8 BOM
                    
                    // Add headers
                    fputcsv($file, ['Report Data']);
                    
                    // Add data based on report type
                    foreach ($data as $row) {
                        if (is_array($row)) {
                            fputcsv($file, $row);
                        } else {
                            fputcsv($file, $row->toArray());
                        }
                    }
                    
                    fclose($file);
                };
                
                return response()->stream($callback, 200, $headers);
                
            case 'excel':
                // For Excel export, you can use Laravel Excel package
                // This is a simplified version
                $headers = [
                    'Content-Type' => 'application/vnd.ms-excel',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '.xls"',
                ];
                
                return response()->view('admin.reports.excel.' . $reportType, compact('data', 'statistics', 'dateFrom', $dateTo))
                    ->withHeaders($headers);
                    
            default:
                return redirect()->back()->with('error', 'Unsupported export format.');
        }
    }

    /**
     * Generate custom report
     */
    public function generateCustomReport(Request $request)
    {
        $request->validate([
            'report_name' => 'required|string|max:255',
            'report_type' => 'required|in:visitor,meeting,attendance,user_activity,summary',
            'parameters' => 'nullable|array',
            'save_template' => 'nullable|boolean'
        ]);
        
        $reportName = $request->report_name;
        $reportType = $request->report_type;
        $parameters = $request->parameters ?? [];
        $saveTemplate = $request->save_template ?? false;
        
        // Generate report based on type
        $reportData = $this->generateReportData($reportType, $parameters);
        
        if ($saveTemplate) {
            // Save report template to database (you need to create a ReportTemplate model)
            // ReportTemplate::create([
            //     'name' => $reportName,
            //     'type' => $reportType,
            //     'parameters' => json_encode($parameters),
            //     'created_by' => auth()->id()
            // ]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Report generated successfully',
            'data' => $reportData,
            'download_url' => route('admin.reports.download', [
                'type' => $reportType,
                'parameters' => $parameters
            ])
        ]);
    }

    /**
     * Generate report data
     */
    private function generateReportData($reportType, $parameters)
    {
        $dateFrom = $parameters['date_from'] ?? now()->startOfMonth();
        $dateTo = $parameters['date_to'] ?? now()->endOfMonth();
        
        switch ($reportType) {
            case 'visitor':
                return $this->getVisitorReportData($dateFrom, $dateTo);
            case 'meeting':
                return MeetingNote::with(['visitor', 'officeHolder'])
                    ->whereBetween('created_at', [$dateFrom, $dateTo])
                    ->get();
            case 'attendance':
                return $this->getAttendanceData($dateFrom, $dateTo);
            case 'user_activity':
                return $this->getUserActivityData($dateFrom, $dateTo, $parameters['user_id'] ?? null);
            case 'summary':
                return $this->getSummaryData($dateFrom, $dateTo);
            default:
                return [];
        }
    }
}