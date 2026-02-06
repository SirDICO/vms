<?php

namespace App\Http\Controllers\Receptionist;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\Tag;
use App\Models\User;
use App\Models\TagLog;
use App\Models\VisitorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class ReportController extends Controller
{
    /**
     * Display reports dashboard
     */
    public function index()
    {
        // Quick statistics for the reports dashboard
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $monthStart = Carbon::now()->startOfMonth();
        
        $stats = [
            'today_visitors' => Visitor::whereDate('check_in_time', $today)->count(),
            'week_visitors' => Visitor::where('check_in_time', '>=', $weekStart)->count(),
            'month_visitors' => Visitor::where('check_in_time', '>=', $monthStart)->count(),
            'today_tags_issued' => Tag::whereDate('last_issued_at', $today)->count(),
            'active_visitors' => Visitor::whereIn('status', ['waiting', 'in_meeting', 'checked_in'])->count(),
            'avg_waiting_time' => Visitor::where('status', 'waiting')->avg('waiting_time_minutes') ?? 0,
        ];
        
        // Popular report types with correct route names
        $popularReports = [
            ['name' => 'Daily Visitor Report', 'icon' => 'calendar-day', 'color' => 'primary'],
            ['name' => 'Tag Usage Report', 'icon' => 'tags', 'color' => 'success'],
            ['name' => 'Office Holder Report', 'icon' => 'user-tie', 'color' => 'warning'],
            ['name' => 'Peak Hours Report', 'icon' => 'chart-line', 'color' => 'danger'],
            ['name' => 'Visitor Duration Report', 'icon' => 'clock', 'color' => 'secondary'],
        ];
        
        return view('receptionist.reports.index', compact('stats', 'popularReports'));
    }

    // Helper dynamic route
    private function getReportRoute($reportName)
    {
        $routeMap = [
            'Daily Visitor Report' => 'daily-visitor',
            'Visitor History Report' => 'visitor-history', // If you have this route
            'Tag Usage Report' => 'tag-usage',
            'Office Holder Report' => 'office-holder',
            'Peak Hours Report' => 'peak-hours',
            'Visitor Duration Report' => 'visitor-duration',
            'Custom Date Range Report' => 'custom-range',
        ];
        
        return $routeMap[$reportName] ?? strtolower(str_replace(' ', '-', $reportName));
    }
    
    /**
     * Generate daily visitor report
     */
    public function dailyVisitorReport(Request $request)
    {
        $defaultDate = $request->filled('date') 
            ? Carbon::parse($request->date) 
            : Carbon::today();
        
        $date = $defaultDate->format('Y-m-d');
        
        // Get visitors for the selected day
        $visitors = Visitor::with(['officeHolder', 'checkInBy'])
            ->whereDate('check_in_time', $date)
            ->orWhereDate('created_at', $date)
            ->orderBy('check_in_time', 'asc')
            ->get();
        
        // Statistics
        $totalVisitors = $visitors->count();
        $byStatus = $visitors->groupBy('status')->map->count();
        $byVisitType = $visitors->groupBy('visit_type')->map->count();
        
        // Peak hours analysis
        $peakHours = [];
        for ($hour = 8; $hour <= 18; $hour++) {
            $hourStart = $date . ' ' . sprintf('%02d:00:00', $hour);
            $hourEnd = $date . ' ' . sprintf('%02d:59:59', $hour);
            
            $count = Visitor::whereBetween('check_in_time', [$hourStart, $hourEnd])->count();
            $peakHours[$hour . ':00'] = $count;
        }
        
        // Office holder statistics
        $officeHolderStats = Visitor::select('to_see_user_id', DB::raw('count(*) as count'))
            ->whereDate('check_in_time', $date)
            ->groupBy('to_see_user_id')
            ->with('officeHolder')
            ->get()
            ->mapWithKeys(function($item) {
                return [$item->officeHolder->name ?? 'Unknown' => $item->count];
            })
            ->sortDesc()
            ->take(10);
        
        // Average waiting time
        $avgWaitingTime = Visitor::whereDate('check_in_time', $date)
            ->whereNotNull('waiting_time_minutes')
            ->avg('waiting_time_minutes') ?? 0;
        
        // Average duration
        $avgDuration = Visitor::whereDate('check_in_time', $date)
            ->whereNotNull('duration_minutes')
            ->avg('duration_minutes') ?? 0;
        
        return view('receptionist.reports.daily', compact(
            'visitors',
            'date',
            'totalVisitors',
            'byStatus',
            'byVisitType',
            'peakHours',
            'officeHolderStats',
            'avgWaitingTime',
            'avgDuration'
        ));
    }
    
    /**
     * Generate custom date range report
     */
    public function customDateRangeReport(Request $request)
    {
        // Default to last 7 days
        $startDate = $request->filled('start_date') 
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::today()->subDays(7)->startOfDay();
        
        $endDate = $request->filled('end_date') 
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::today()->endOfDay();
        
        // Validate date range
        if ($startDate->diffInDays($endDate) > 365) {
            return back()->with('error', 'Date range cannot exceed 365 days.');
        }
        
        // Get visitors for the date range
        $visitors = Visitor::with(['officeHolder', 'checkInBy'])
            ->whereBetween('check_in_time', [$startDate, $endDate])
            ->orderBy('check_in_time', 'desc')
            ->get();
        
        // Daily visitor counts
        $dailyCounts = [];
        $period = CarbonPeriod::create($startDate, $endDate);
        
        foreach ($period as $date) {
            $dateStr = $date->format('Y-m-d');
            $dailyCounts[$dateStr] = Visitor::whereDate('check_in_time', $dateStr)->count();
        }
        
        // Statistics
        $totalVisitors = $visitors->count();
        $avgVisitorsPerDay = $totalVisitors / max(count($dailyCounts), 1);
        $totalDuration = $visitors->sum('duration_minutes');
        $avgDuration = $visitors->avg('duration_minutes') ?? 0;
        
        // Status distribution
        $statusDistribution = $visitors->groupBy('status')->map->count();
        
        // Visit type distribution
        $visitTypeDistribution = $visitors->groupBy('visit_type')->map->count();
        
        // Top office holders
        $topOfficeHolders = Visitor::select('to_see_user_id', DB::raw('count(*) as count'))
            ->whereBetween('check_in_time', [$startDate, $endDate])
            ->groupBy('to_see_user_id')
            ->with('officeHolder')
            ->orderByDesc('count')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return [
                    'name' => $item->officeHolder->name ?? 'Unknown',
                    'count' => $item->count,
                    'department' => $item->officeHolder->department ?? 'N/A'
                ];
            });
        
        // Busiest days
        $busiestDays = Visitor::select(DB::raw('DATE(check_in_time) as date'), DB::raw('count(*) as count'))
            ->whereBetween('check_in_time', [$startDate, $endDate])
            ->groupBy('date')
            ->orderByDesc('count')
            ->limit(5)
            ->get();
        
        return view('receptionist.reports.custom-range', compact(
            'visitors',
            'startDate',
            'endDate',
            'dailyCounts',
            'totalVisitors',
            'avgVisitorsPerDay',
            'totalDuration',
            'avgDuration',
            'statusDistribution',
            'visitTypeDistribution',
            'topOfficeHolders',
            'busiestDays'
        ));
    }
    
    /**
     * Generate tag usage report
     */
    public function tagUsageReport(Request $request)
    {
        // Default to last 30 days
        $startDate = $request->filled('start_date') 
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::today()->subDays(30)->startOfDay();
        
        $endDate = $request->filled('end_date') 
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::today()->endOfDay();
        
        // Get tag usage data
        $tags = Tag::with(['currentVisitor', 'lastVisitor'])
            ->where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('last_issued_at', [$startDate, $endDate])
                      ->orWhereBetween('created_at', [$startDate, $endDate]);
            })
            ->orderBy('usage_count', 'desc')
            ->get();
        
        // Statistics
        $totalTags = Tag::count();
        $availableTags = Tag::available()->count();
        $issuedTags = Tag::issued()->count();
        $lostTags = Tag::lost()->count();
        $damagedTags = Tag::damaged()->count();
        $retiredTags = Tag::retired()->count();
        
        // Most used tags
        $mostUsedTags = Tag::where('usage_count', '>', 0)
            ->orderBy('usage_count', 'desc')
            ->limit(10)
            ->get();
        
        // Least used tags (available tags with low usage)
        $leastUsedTags = Tag::available()
            ->orderBy('usage_count', 'asc')
            ->orderBy('last_issued_at', 'asc')
            ->limit(10)
            ->get();
        
        // Color distribution
        $colorDistribution = Tag::select('color', DB::raw('count(*) as count'))
            ->whereNotNull('color')
            ->groupBy('color')
            ->orderByDesc('count')
            ->get();
        
        // Daily tag issuance
        $dailyIssuance = [];
        $period = CarbonPeriod::create($startDate, $endDate);
        
        foreach ($period as $date) {
            $dateStr = $date->format('Y-m-d');
            $dailyIssuance[$dateStr] = Tag::whereDate('last_issued_at', $dateStr)->count();
        }
        
        // Tag status changes in period
        $statusChanges = TagLog::whereIn('action', ['status_changed', 'issued', 'returned', 'lost', 'damaged', 'retired'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with(['tag', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();
        
        return view('receptionist.reports.tag-usage', compact(
            'tags',
            'startDate',
            'endDate',
            'totalTags',
            'availableTags',
            'issuedTags',
            'lostTags',
            'damagedTags',
            'retiredTags',
            'mostUsedTags',
            'leastUsedTags',
            'colorDistribution',
            'dailyIssuance',
            'statusChanges'
        ));
    }
    
    /**
     * Generate office holder report
     */
    public function officeHolderReport(Request $request)
    {
        // Default to last 30 days
        $startDate = $request->filled('start_date') 
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::today()->subDays(30)->startOfDay();
        
        $endDate = $request->filled('end_date') 
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::today()->endOfDay();
        
        // Get office holders with visitor statistics - FIXED: Use 'visitorsToSee' instead of 'visitors'
        $officeHolders = User::where('user_type', 'office_holder')
            ->where('is_active', true)
            ->withCount(['visitorsToSee' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('check_in_time', [$startDate, $endDate]);
            }])
            ->orderBy('visitors_to_see_count', 'desc') 
            ->get();
        
        // Get detailed statistics for each office holder
    $officeHolders = $officeHolders->map(function($holder) use ($startDate, $endDate) {
        $visitors = Visitor::where('to_see_user_id', $holder->id)
            ->whereBetween('check_in_time', [$startDate, $endDate])
            ->get();
        
        $holder->total_visitors = $visitors->count();
        
        // Filter out NULL and negative values
        $validWaitingTimes = $visitors->whereNotNull('waiting_time_minutes')
            ->where('waiting_time_minutes', '>=', 0);
        $holder->avg_waiting_time = $validWaitingTimes->avg('waiting_time_minutes') ?? 0;
        
        $validDurations = $visitors->whereNotNull('duration_minutes')
            ->where('duration_minutes', '>=', 0);
        $holder->avg_duration = $validDurations->avg('duration_minutes') ?? 0;
        
        $holder->status_distribution = $visitors->groupBy('status')->map->count();
        $holder->visit_type_distribution = $visitors->groupBy('visit_type')->map->count();
        
        return $holder;
    });
        
        // Overall statistics
        $totalVisitors = $officeHolders->sum('total_visitors');
        $avgVisitorsPerHolder = $officeHolders->avg('total_visitors') ?? 0;
        $topHolder = $officeHolders->first();
        
        // Monthly trend for top 5 office holders
        $topHoldersMonthly = [];
        if ($officeHolders->isNotEmpty()) {
            $top5 = $officeHolders->take(5);
            
            foreach ($top5 as $holder) {
                $monthlyData = [];
                $months = CarbonPeriod::create($startDate, '1 month', $endDate);
                
                foreach ($months as $month) {
                    $monthStart = $month->copy()->startOfMonth();
                    $monthEnd = $month->copy()->endOfMonth();
                    
                    $count = Visitor::where('to_see_user_id', $holder->id)
                        ->whereBetween('check_in_time', [$monthStart, $monthEnd])
                        ->count();
                    
                    $monthlyData[$month->format('M Y')] = $count;
                }
                
                $topHoldersMonthly[$holder->name] = $monthlyData;
            }
        }
        
        // Department statistics
        $departmentStats = $officeHolders->groupBy('department')
            ->map(function($holders) {
                return [
                    'count' => $holders->count(),
                    'total_visitors' => $holders->sum('total_visitors'),
                    'avg_waiting_time' => $holders->avg('avg_waiting_time'),
                    'avg_duration' => $holders->avg('avg_duration')
                ];
            })
            ->sortByDesc('total_visitors');
        
        return view('receptionist.reports.office-holder', compact(
            'officeHolders',
            'startDate',
            'endDate',
            'totalVisitors',
            'avgVisitorsPerHolder',
            'topHolder',
            'topHoldersMonthly',
            'departmentStats'
        ));
    }
    
    /**
     * Generate peak hours report
     */
    public function peakHoursReport(Request $request)
    {
        // Default to last 30 days
        $startDate = $request->filled('start_date') 
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::today()->subDays(30)->startOfDay();
        
        $endDate = $request->filled('end_date') 
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::today()->endOfDay();
        
        // Hourly visitor counts
        $hourlyData = [];
        $hourlyLabels = [];
        
        for ($hour = 8; $hour <= 18; $hour++) {
            $hourStart = sprintf('%02d:00:00', $hour);
            $hourEnd = sprintf('%02d:59:59', $hour);
            
            $count = Visitor::whereBetween('check_in_time', [$startDate, $endDate])
                ->whereRaw('TIME(check_in_time) BETWEEN ? AND ?', [$hourStart, $hourEnd])
                ->count();
            
            $hourlyData[] = $count;
            $hourlyLabels[] = sprintf('%02d:00', $hour);
        }
        
        // Find peak hours
        $maxCount = max($hourlyData);
        $peakHours = array_keys($hourlyData, $maxCount);
        $peakHourLabels = array_map(function($index) use ($hourlyLabels) {
            return $hourlyLabels[$index];
        }, $peakHours);
        
        // Daily patterns
        $dailyPatterns = [];
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        
        foreach ($daysOfWeek as $day) {
            $count = Visitor::whereBetween('check_in_time', [$startDate, $endDate])
                ->whereRaw('DAYNAME(check_in_time) = ?', [$day])
                ->count();
            
            $dailyPatterns[$day] = $count;
        }
        
        // Busiest day
        $busiestDay = array_search(max($dailyPatterns), $dailyPatterns);
        $busiestDayCount = $dailyPatterns[$busiestDay] ?? 0;
        
        // Average visitors per hour
        $avgPerHour = array_sum($hourlyData) / count($hourlyData);
        
        // Quiet hours (below average)
        $quietHours = [];
        foreach ($hourlyData as $index => $count) {
            if ($count < $avgPerHour) {
                $quietHours[] = $hourlyLabels[$index];
            }
        }
        
        // Monthly trend
        $monthlyTrend = [];
        $months = CarbonPeriod::create($startDate, '1 month', $endDate);
        
        foreach ($months as $month) {
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();
            
            $count = Visitor::whereBetween('check_in_time', [$monthStart, $monthEnd])->count();
            $monthlyTrend[$month->format('M Y')] = $count;
        }
        
        // Top 5 busiest hours with details
        $topHours = [];
        foreach ($hourlyData as $index => $count) {
            if ($count > 0) {
                $topHours[$hourlyLabels[$index]] = $count;
            }
        }
        arsort($topHours);
        $topHours = array_slice($topHours, 0, 5, true);
        
        return view('receptionist.reports.peak-hours', compact(
            'startDate',
            'endDate',
            'hourlyData',
            'hourlyLabels',
            'peakHourLabels',
            'maxCount',
            'dailyPatterns',
            'busiestDay',
            'busiestDayCount',
            'avgPerHour',
            'quietHours',
            'monthlyTrend',
            'topHours'
        ));
    }
    
    /**
     * Generate visitor duration report
     */
    public function visitorDurationReport(Request $request)
    {
        // Default to last 30 days
        $startDate = $request->filled('start_date') 
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::today()->subDays(30)->startOfDay();
        
        $endDate = $request->filled('end_date') 
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::today()->endOfDay();
        
        // Get visitors with duration data
        $visitors = Visitor::with(['officeHolder', 'checkInBy'])
            ->whereBetween('check_in_time', [$startDate, $endDate])
            ->whereNotNull('duration_minutes')
            ->where('duration_minutes', '>', 0)
            ->orderBy('duration_minutes', 'desc')
            ->get();
        
        // Duration statistics
        $totalVisitors = $visitors->count();
        $avgDuration = $visitors->avg('duration_minutes') ?? 0;
        $minDuration = $visitors->min('duration_minutes') ?? 0;
        $maxDuration = $visitors->max('duration_minutes') ?? 0;
        $totalDurationHours = $visitors->sum('duration_minutes') / 60;
        
        // Duration distribution
        $durationDistribution = [
            'short' => $visitors->where('duration_minutes', '<', 30)->count(),
            'medium' => $visitors->whereBetween('duration_minutes', [30, 120])->count(),
            'long' => $visitors->where('duration_minutes', '>', 120)->count(),
        ];
        
        // Longest visits
        $longestVisits = $visitors->take(10)->values();
        
        // Shortest visits (excluding very short)
        $shortestVisits = $visitors->where('duration_minutes', '>', 5)
            ->sortBy('duration_minutes')
            ->take(10)
            ->values();
        
        // Duration by visit type
        $durationByType = $visitors->groupBy('visit_type')
            ->map(function($group) {
                return [
                    'count' => $group->count(),
                    'avg_duration' => $group->avg('duration_minutes'),
                    'total_duration' => $group->sum('duration_minutes')
                ];
            });
        
        // Duration by office holder
        $durationByHolder = $visitors->groupBy('to_see_user_id')
            ->map(function($group) {
                return [
                    'count' => $group->count(),
                    'avg_duration' => $group->avg('duration_minutes'),
                    'total_duration' => $group->sum('duration_minutes')
                ];
            })
            ->sortByDesc('avg_duration')
            ->take(10);
        
        // Add office holder names
        foreach ($durationByHolder as $holderId => $data) {
            $holder = User::find($holderId);
            $durationByHolder[$holderId]['name'] = $holder->name ?? 'Unknown';
            $durationByHolder[$holderId]['department'] = $holder->department ?? 'N/A';
        }
        
        // Daily average duration
        $dailyAverages = [];
        $period = CarbonPeriod::create($startDate, $endDate);
        
        foreach ($period as $date) {
            $dateStr = $date->format('Y-m-d');
            $dailyVisitors = Visitor::whereDate('check_in_time', $dateStr)
                ->whereNotNull('duration_minutes')
                ->where('duration_minutes', '>', 0);
            
            $count = $dailyVisitors->count();
            $dailyAverages[$dateStr] = $count > 0 
                ? $dailyVisitors->avg('duration_minutes') 
                : 0;
        }
        
        return view('receptionist.reports.visitor-duration', compact(
            'visitors',
            'startDate',
            'endDate',
            'totalVisitors',
            'avgDuration',
            'minDuration',
            'maxDuration',
            'totalDurationHours',
            'durationDistribution',
            'longestVisits',
            'shortestVisits',
            'durationByType',
            'durationByHolder',
            'dailyAverages'
        ));
    }
    
    /**
     * Export report data
     */
    public function exportReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|string',
            'format' => 'required|in:csv,pdf',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'date' => 'nullable|date',
        ]);
        
        $reportType = $request->report_type;
        $format = $request->format;
        
        // Generate filename
        $filename = str_replace(' ', '_', $reportType) . '_' . date('Y_m_d_H_i_s');
        
        if ($format === 'csv') {
            return $this->exportToCsv($reportType, $request, $filename);
        }
        
        // PDF export would require DomPDF or similar
        return back()->with('error', 'PDF export not implemented yet.');
    }
    
    /**
     * Export data to CSV
     */
    private function exportToCsv($reportType, $request, $filename)
    {
        // Based on report type, fetch data
        switch ($reportType) {
            case 'Daily Visitor Report':
                $date = $request->filled('date') 
                    ? Carbon::parse($request->date)
                    : Carbon::today();
                
                $data = Visitor::with(['officeHolder', 'checkInBy'])
                    ->whereDate('check_in_time', $date)
                    ->orWhereDate('created_at', $date)
                    ->orderBy('check_in_time', 'asc')
                    ->get();
                
                $headers = [
                    'Visitor Code',
                    'Full Name',
                    'Phone',
                    'Company',
                    'Visit Type',
                    'Purpose',
                    'To See',
                    'Department',
                    'Check-in Time',
                    'Check-out Time',
                    'Status',
                    'Waiting Time (min)',
                    'Duration (min)',
                    'Tag Number'
                ];
                
                $rows = $data->map(function($visitor) {
                    return [
                        $visitor->visitor_code,
                        $visitor->full_name,
                        $visitor->phone,
                        $visitor->company,
                        ucfirst($visitor->visit_type),
                        $visitor->purpose,
                        $visitor->officeHolder->name ?? 'N/A',
                        $visitor->officeHolder->department ?? 'N/A',
                        $visitor->check_in_time ? $visitor->check_in_time->format('Y-m-d H:i:s') : 'N/A',
                        $visitor->check_out_time ? $visitor->check_out_time->format('Y-m-d H:i:s') : 'N/A',
                        ucfirst(str_replace('_', ' ', $visitor->status)),
                        $visitor->waiting_time_minutes,
                        $visitor->duration_minutes,
                        $visitor->visitor_tag_number
                    ];
                });
                break;
                
            case 'Tag Usage Report':
                $startDate = $request->filled('start_date') 
                    ? Carbon::parse($request->start_date)
                    : Carbon::today()->subDays(30);
                
                $endDate = $request->filled('end_date') 
                    ? Carbon::parse($request->end_date)
                    : Carbon::today();
                
                $data = Tag::with(['currentVisitor', 'lastVisitor'])
                    ->where(function($query) use ($startDate, $endDate) {
                        $query->whereBetween('last_issued_at', [$startDate, $endDate])
                              ->orWhereBetween('created_at', [$startDate, $endDate]);
                    })
                    ->orderBy('usage_count', 'desc')
                    ->get();
                
                $headers = [
                    'Tag Number',
                    'Status',
                    'Color',
                    'Current Visitor',
                    'Last Visitor',
                    'Last Issued',
                    'Last Returned',
                    'Usage Count',
                    'Notes'
                ];
                
                $rows = $data->map(function($tag) {
                    return [
                        $tag->tag_number,
                        ucfirst($tag->status),
                        $tag->color,
                        $tag->currentVisitor->full_name ?? 'N/A',
                        $tag->lastVisitor->full_name ?? 'N/A',
                        $tag->last_issued_at ? $tag->last_issued_at->format('Y-m-d H:i:s') : 'N/A',
                        $tag->last_returned_at ? $tag->last_returned_at->format('Y-m-d H:i:s') : 'N/A',
                        $tag->usage_count,
                        $tag->notes
                    ];
                });
                break;
                
            default:
                return back()->with('error', 'Report type not supported for export.');
        }
        
        // Generate CSV
        $csvData = [];
        $csvData[] = $headers;
        
        foreach ($rows as $row) {
            $csvData[] = $row;
        }
        
        $filename .= '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Quick report generation (AJAX)
     */
    public function quickReport(Request $request)
    {
        $request->validate([
            'type' => 'required|in:today,yesterday,last_week,last_month',
            'report' => 'required|in:visitors,tags,office_holders'
        ]);
        
        $type = $request->type;
        $report = $request->report;
        
        // Calculate date range
        switch ($type) {
            case 'today':
                $startDate = Carbon::today()->startOfDay();
                $endDate = Carbon::today()->endOfDay();
                break;
            case 'yesterday':
                $startDate = Carbon::yesterday()->startOfDay();
                $endDate = Carbon::yesterday()->endOfDay();
                break;
            case 'last_week':
                $startDate = Carbon::now()->subWeek()->startOfWeek();
                $endDate = Carbon::now()->subWeek()->endOfWeek();
                break;
            case 'last_month':
                $startDate = Carbon::now()->subMonth()->startOfMonth();
                $endDate = Carbon::now()->subMonth()->endOfMonth();
                break;
        }
        
        // Generate report data
        switch ($report) {
            case 'visitors':
                $count = Visitor::whereBetween('check_in_time', [$startDate, $endDate])->count();
                $avgDuration = Visitor::whereBetween('check_in_time', [$startDate, $endDate])
                    ->whereNotNull('duration_minutes')
                    ->avg('duration_minutes') ?? 0;
                
                $data = [
                    'count' => $count,
                    'avg_duration' => round($avgDuration, 1),
                    'period' => $type
                ];
                break;
                
            case 'tags':
                $issued = Tag::whereBetween('last_issued_at', [$startDate, $endDate])->count();
                $returned = Tag::whereBetween('last_returned_at', [$startDate, $endDate])->count();
                
                $data = [
                    'issued' => $issued,
                    'returned' => $returned,
                    'period' => $type
                ];
                break;
                
            case 'office_holders':
                $topHolder = Visitor::select('to_see_user_id', DB::raw('count(*) as count'))
                    ->whereBetween('check_in_time', [$startDate, $endDate])
                    ->groupBy('to_see_user_id')
                    ->with('officeHolder')
                    ->orderByDesc('count')
                    ->first();
                
                $data = [
                    'top_holder' => $topHolder->officeHolder->name ?? 'None',
                    'visitor_count' => $topHolder->count ?? 0,
                    'period' => $type
                ];
                break;
        }
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}