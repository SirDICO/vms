<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Visitor;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index()
    {
        $today = Carbon::today();
        
        // User statistics
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $inactiveUsers = User::where('is_active', false)->count();
        
        // User counts by role
        $adminCount = User::where('user_type', 'admin')->where('is_active', true)->count();
        $receptionistCount = User::where('user_type', 'receptionist')->where('is_active', true)->count();
        $officeHolderCount = User::where('user_type', 'office_holder')->where('is_active', true)->count();
        
        // Visitor statistics
        $todayVisitors = Visitor::whereDate('created_at', $today)->count();
        $totalVisitors = Visitor::count();
        $monthVisitors = Visitor::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        
        // Current status statistics
        $checkedInVisitors = Visitor::whereDate('check_in_time', $today)
            ->whereIn('status', ['checked_in', 'waiting', 'in_meeting'])
            ->count();
        
        $waitingVisitors = Visitor::where('status', 'waiting')->count();
        $longWaitVisitors = Visitor::where('status', 'waiting')
            ->where('waiting_time_minutes', '>', 30)
            ->count();
        
        // Recent visitors
        $recentVisitors = Visitor::with('officeHolder')
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Recent system activity 
        $recentActivity = Activity::with('causer')
            ->latest()
            ->limit(10)
            ->get();
       
        // System info
        $storageUsage = $this->getStorageUsage();
        $lastBackup = $this->getLastBackupTime();
        
        return view('admin.dashboard.index', compact(
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'adminCount',
            'receptionistCount',
            'officeHolderCount',
            'todayVisitors',
            'totalVisitors',
            'monthVisitors',
            'checkedInVisitors',
            'waitingVisitors',
            'longWaitVisitors',
            'recentVisitors',
            'recentActivity',
            'storageUsage',
            'lastBackup'
        ));
    }
    
    /**
     * Get storage usage percentage
     */
    private function getStorageUsage()
    {
        try {
            // Get total storage (in MB)
            $totalSpace = disk_total_space('/') / (1024 * 1024);
            $freeSpace = disk_free_space('/') / (1024 * 1024);
            $usedSpace = $totalSpace - $freeSpace;
            $usagePercentage = ($usedSpace / $totalSpace) * 100;
            
            return round(100 - $usagePercentage, 1);
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get last backup time
     */
    private function getLastBackupTime()
    {
        // Check backup file exists (adjust path as needed)
        $backupPath = storage_path('app/backups');
        if (!is_dir($backupPath)) {
            return null;
        }
        
        $files = glob($backupPath . '/*.zip');
        if (empty($files)) {
            return null;
        }
        
        // Get the latest backup file
        $latestFile = max(array_map('filemtime', $files));
        return Carbon::createFromTimestamp($latestFile);
    }
    
    /**
     * Get dashboard statistics via AJAX
     */
    public function getStats(Request $request)
    {
        $today = Carbon::today();
        
        $stats = [
            'today_visitors' => Visitor::whereDate('created_at', $today)->count(),
            'waiting_visitors' => Visitor::where('status', 'waiting')->count(),
            'checked_in_visitors' => Visitor::whereDate('check_in_time', $today)
                ->whereIn('status', ['checked_in', 'waiting', 'in_meeting'])
                ->count(),
            'total_users' => User::where('is_active', true)->count(),
        ];
        
        return response()->json($stats);
    }

    /**
     * Show system settings page
     */
    public function settings()
    {
        $settings = SystemSetting::orderBy('category')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');
            
        return view('admin.settings.index', compact('settings'));
    }
    
    /**
     * Update system settings
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'settings' => 'required|array',
        ]);
        
        foreach ($request->settings as $key => $value) {
            $setting = SystemSetting::where('key', $key)->first();
            if ($setting) {
                $setting->update(['value' => $value]);
            }
        }
        
        // Clear settings cache if method exists
        if (method_exists(SystemSetting::class, 'clearCache')) {
            SystemSetting::clearCache();
        }
        
        // Log settings update
        activity()
            ->causedBy(Auth::user())
            ->withProperties([
                'ip' => $request->ip(),
                'updated_settings' => array_keys($request->settings)
            ])
            ->log('settings_updated');
        
        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
    
    /**
     * Show activity logs 
     */
    public function logs(Request $request)
    {
        // Use Activity model for querying
        $query = Activity::with('causer')->latest();
        
        // Apply filters
        if ($request->filled('user_id')) {
            $query->where('causer_id', $request->user_id);
        }
        
        if ($request->filled('log_name')) {
            $query->where('log_name', $request->log_name);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('properties', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $activities = $query->paginate(50)->withQueryString();
        
        $users = User::where('is_active', true)->get();
        
        // Get distinct log names from the Activity model
        $logNames = Activity::distinct()->pluck('log_name');
        
        return view('admin.logs.index', compact('activities', 'users', 'logNames'));
    }
    
    /**
     * Clear old activity logs - FIXED VERSION
     */
    public function clearLogs(Request $request)
    {
        $days = $request->input('days', 30);
        $cutoffDate = Carbon::now()->subDays($days);
        
        // Delete using Activity model
        $deletedCount = Activity::where('created_at', '<', $cutoffDate)->delete();
        
        // Log the clearing activity
        activity()
            ->causedBy(Auth::user())
            ->withProperties([
                'ip' => $request->ip(),
                'days' => $days,
                'deleted_count' => $deletedCount
            ])
            ->log('logs_cleared');
        
        return redirect()->back()
            ->with('success', "Deleted {$deletedCount} activity logs older than {$days} days.");
    }
}