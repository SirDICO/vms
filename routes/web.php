<?php
// routes/web.php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\VisitorController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\ReportsController;

use App\Http\Controllers\Receptionist\DashboardController;
use App\Http\Controllers\Receptionist\CheckInController;
use App\Http\Controllers\Receptionist\TagController;
use App\Http\Controllers\Receptionist\ReportController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::middleware('guest')->group(function () {
    // Login routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Password reset routes
    Route::get('/forgot-password', [AuthController::class, 'showPasswordResetForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendPasswordResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
    
    // Home page
    Route::get('/', function () {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }
        return redirect()->route('login');
    });
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Profile
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    
    // Dashboard redirect
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        switch ($user->user_type) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'receptionist':
                return redirect()->route('receptionist.dashboard');
            case 'office_holder':
                return redirect()->route('office-holder.dashboard');
            default:
                return redirect('/');
        }
    })->name('dashboard');

    // Admin Dashboard Routes
    Route::middleware(['auth', 'checkUserType:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/stats', [App\Http\Controllers\Admin\DashboardController::class, 'getStats'])->name('dashboard.stats');
        Route::get('/settings', [App\Http\Controllers\Admin\DashboardController::class, 'settings'])->name('settings');
        Route::post('/settings', [App\Http\Controllers\Admin\DashboardController::class, 'updateSettings'])->name('settings.update');
        Route::get('/logs', [App\Http\Controllers\Admin\DashboardController::class, 'logs'])->name('logs');
        Route::post('/logs/clear', [App\Http\Controllers\Admin\DashboardController::class, 'clearLogs'])->name('logs.clear');

         // Users Management
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}', [UserController::class, 'show'])->name('show');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
            Route::post('/{user}/restore', [UserController::class, 'restore'])->name('restore');
            Route::delete('/{user}/force', [UserController::class, 'forceDelete'])->name('force');
            Route::get('/{user}/reset-password', [UserController::class, 'showResetPassword'])->name('reset-password');
            Route::put('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password.update');
            Route::post('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
            Route::get('/export', [UserController::class, 'export'])->name('export');
            Route::get('/users/{user}/visitors', [UserController::class, 'showVisitors'])->name('visitors');
        });

        // System Settings Routes
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingsController::class, 'index'])->name('index');
            Route::get('/create', [SettingsController::class, 'create'])->name('create');
            Route::post('/', [SettingsController::class, 'store'])->name('store');
            Route::get('/{setting}/edit', [SettingsController::class, 'edit'])->name('edit');
            Route::put('/{setting}', [SettingsController::class, 'update'])->name('update');
            Route::delete('/{setting}', [SettingsController::class, 'destroy'])->name('destroy');
            Route::get('/{setting}/history', [SettingsController::class, 'history'])->name('history');
            Route::post('/{setting}/reset', [SettingsController::class, 'reset'])->name('reset');
            Route::post('/bulk-update', [SettingsController::class, 'bulkUpdate'])->name('bulk-update');
            Route::get('/export', [SettingsController::class, 'export'])->name('export');
            Route::post('/import', [SettingsController::class, 'import'])->name('import');
            Route::post('/clear-cache', [SettingsController::class, 'clearCache'])->name('clear-cache');
        });

        //Logs
        Route::prefix('logs')->name('logs.')->group(function () {
            Route::get('/', [LogController::class, 'index'])->name('index');
            Route::get('/stats', [LogController::class, 'getStats'])->name('stats');
            Route::get('/{activity}', [LogController::class, 'show'])->name('show');
            Route::delete('/{activity}', [LogController::class, 'destroy'])->name('destroy');
            Route::post('/clear-old', [LogController::class, 'clearOld'])->name('clear-old');
            Route::get('/clear-all', [LogController::class, 'clearAll'])->name('clear-all');
            Route::post('/clear-all', [LogController::class, 'clearAll']);
            Route::get('/export', [LogController::class, 'export'])->name('export');
            Route::get('/user/{user}/timeline', [LogController::class, 'userTimeline'])->name('user-timeline');
        });

        // Visitors Management Routes
        Route::prefix('visitors')->name('visitors.')->group(function () {
            Route::get('/', [VisitorController::class, 'index'])->name('index');
            Route::get('/export', [VisitorController::class, 'export'])->name('export');
            Route::post('/bulk-update', [VisitorController::class, 'bulkUpdate'])->name('bulk-update');
            Route::get('/{visitor}', [VisitorController::class, 'show'])->name('show');
            Route::get('/{visitor}/edit', [VisitorController::class, 'edit'])->name('edit');
            Route::put('/{visitor}', [VisitorController::class, 'update'])->name('update');
            Route::delete('/{visitor}', [VisitorController::class, 'destroy'])->name('destroy');
        });

        // Admin Analytics Routes
        Route::prefix('analytics')->name('analytics.')->group(function () {
            Route::get('/', [AnalyticsController::class, 'index'])->name('index');
            Route::get('/export', [AnalyticsController::class, 'export'])->name('export');
            Route::get('/real-time-stats', [AnalyticsController::class, 'getRealTimeStats'])->name('real-time-stats');
            Route::post('/generate-report', [AnalyticsController::class, 'generateReport'])->name('generate-report');
        });

        // Admin Reports Routes
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportsController::class, 'index'])->name('index');
            Route::get('/visitor', [ReportsController::class, 'visitorReport'])->name('visitor');
            Route::get('/meeting', [ReportsController::class, 'meetingReport'])->name('meeting');
            Route::get('/attendance', [ReportsController::class, 'attendanceReport'])->name('attendance');
            Route::get('/user-activity', [ReportsController::class, 'userActivityReport'])->name('user-activity');
            Route::get('/summary', [ReportsController::class, 'summaryReport'])->name('summary');
            Route::get('/visitor-log', [ReportsController::class, 'visitorLogReport'])->name('visitor-log');
            Route::post('/generate-custom', [ReportsController::class, 'generateCustomReport'])->name('generate-custom');
        });

    });

    // Receptionist Dashboard Routes
    Route::middleware(['auth', 'checkUserType:receptionist'])->prefix('receptionist')->name('receptionist.')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
         
        Route::post('/quick-checkin', [DashboardController::class, 'quickCheckin'])->name('quick-checkin');
        Route::get('/visitors/search', [DashboardController::class, 'searchVisitors'])->name('visitors.search');
        Route::get('/current-visitors', [DashboardController::class, 'currentVisitors'])->name('current-visitors');
        Route::get('/today-visitors', [DashboardController::class, 'todayVisitors'])->name('today-visitors');
        Route::get('/visitor-history', [DashboardController::class, 'visitorHistory'])->name('visitor-history');
        Route::get('/waiting-list', [DashboardController::class, 'getWaitingList'])->name('waiting-list');
        Route::get('/visitor-history/export', [DashboardController::class, 'exportVisitorHistory'])->name('visitor-history.export');

        // Check-in routes
        Route::get('/checkin', [CheckInController::class, 'showForm'])->name('checkin');
        Route::post('/checkin/process', [CheckInController::class, 'processCheckIn'])->name('checkin.process');

        // Checkout route
        Route::post('/visitor/{visitor}/checkout', [DashboardController::class, 'checkout'])->name('visitor.checkout');
        
        // Helper routes
        Route::get('/visitors/search', [CheckInController::class, 'searchVisitors'])->name('visitors.search');
        Route::get('/office-holder/{id}/info', [CheckInController::class, 'getOfficeHolderInfo'])->name('office-holder.info');     

        // Dashboard currently waiting visitors route
        Route::post('/visitor/{visitor}/notify', [DashboardController::class, 'notifyOfficeHolder'])->name('visitor.notify');
        Route::post('/visitor/{visitor}/start-meeting', [DashboardController::class, 'startMeeting'])->name('visitor.start-meeting');
        Route::post('/visitor/{visitor}/cancel', [DashboardController::class, 'cancelVisit'])->name('visitor.cancel');
        Route::get('/visitor/{visitor}', [DashboardController::class, 'showVisitor'])->name('visitor.show');
        Route::get('/visitors/{visitor}', [DashboardController::class, 'showVisitor'])->name('visitors.show');

        Route::get('/today-visitors/export', [DashboardController::class, 'exportTodayVisitors'])->name('today-visitors.export');

        // Tag Management Routes
        Route::prefix('tags')->name('tags.')->group(function () {
            // Dashboard
            Route::get('/', [TagController::class, 'index'])->name('index');
            
            // List with filters
            Route::get('/list', [TagController::class, 'list'])->name('list');
            
            // View single tag
            Route::get('/{tag}', [TagController::class, 'show'])->name('show');
            
            // Update tag
            Route::post('/{tag}/update', [TagController::class, 'updateTag'])->name('update');
            
            // Search for a tag
            Route::post('/search', [TagController::class, 'searchTag'])->name('search');
            
            // Register new tag(s)
            Route::post('/register', [TagController::class, 'registerTag'])->name('register');
            Route::post('/register-bulk', [TagController::class, 'registerBulkTags'])->name('register-bulk');
            
            // Issue tag to visitor
            Route::post('/issue', [TagController::class, 'issueTagByNumber'])->name('issue');
            
            // Return tag
            Route::post('/{tag}/return', [TagController::class, 'returnTag'])->name('return');
            
            // Update tag status
            Route::post('/{tag}/status', [TagController::class, 'updateStatus'])->name('update-status');
            
            // Get available tags
            Route::get('/available/list', [TagController::class, 'getAvailableTags'])->name('available');
            
            // Export tags
            Route::get('/export/csv', [TagController::class, 'export'])->name('export');
        });


        // Reports Routes
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            
            // Individual reports
            Route::get('/daily-visitor', [ReportController::class, 'dailyVisitorReport'])->name('daily-visitor');
            Route::get('/custom-range', [ReportController::class, 'customDateRangeReport'])->name('custom-range');
            Route::get('/tag-usage', [ReportController::class, 'tagUsageReport'])->name('tag-usage');
            Route::get('/office-holder', [ReportController::class, 'officeHolderReport'])->name('office-holder');
            Route::get('/peak-hours', [ReportController::class, 'peakHoursReport'])->name('peak-hours');
            Route::get('/visitor-duration', [ReportController::class, 'visitorDurationReport'])->name('visitor-duration');
            
            // Export and quick reports
            Route::post('/export', [ReportController::class, 'exportReport'])->name('export');
            Route::post('/quick-report', [ReportController::class, 'quickReport'])->name('quick-report');
        });

       
    });

    

    // Office Holder Dashboard Routes
    Route::middleware(['auth', 'checkUserType:office_holder'])->prefix('office-holder')->name('office-holder.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\OfficeHolder\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/waiting-list', [App\Http\Controllers\OfficeHolder\DashboardController::class, 'getWaitingList'])->name('waiting-list');
        Route::get('/visitors', [App\Http\Controllers\OfficeHolder\DashboardController::class, 'visitors'])->name('visitors');
        Route::get('/visitors/{id}', [App\Http\Controllers\OfficeHolder\DashboardController::class, 'showVisitor'])->name('visitor.show');
        Route::post('/visitor/{id}/start-meeting', [App\Http\Controllers\OfficeHolder\DashboardController::class, 'startMeeting'])->name('visitor.start-meeting');
        Route::post('/visitor/{id}/end-meeting', [App\Http\Controllers\OfficeHolder\DashboardController::class, 'endMeeting'])->name('visitor.end-meeting');
        Route::post('/visitor/{id}/reschedule', [App\Http\Controllers\OfficeHolder\DashboardController::class, 'reschedule'])->name('visitor.reschedule');
        Route::post('/visitor/{id}/cancel', [App\Http\Controllers\OfficeHolder\DashboardController::class, 'cancelVisit'])->name('visitor.cancel');
        Route::post('/meeting-notes', [App\Http\Controllers\OfficeHolder\DashboardController::class, 'storeMeetingNote'])->name('meeting-notes.store');

        // Office Holder Reports Routes
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [App\Http\Controllers\OfficeHolder\ReportController::class, 'index'])->name('index');
            Route::get('/visitor', [App\Http\Controllers\OfficeHolder\ReportController::class, 'visitorReport'])->name('visitor');
            Route::get('/meeting', [App\Http\Controllers\OfficeHolder\ReportController::class, 'meetingReport'])->name('meeting');
            Route::get('/waiting-time', [App\Http\Controllers\OfficeHolder\ReportController::class, 'waitingTimeReport'])->name('waiting-time');
            Route::get('/productivity', [App\Http\Controllers\OfficeHolder\ReportController::class, 'productivityReport'])->name('productivity');
            Route::get('/custom', [App\Http\Controllers\OfficeHolder\ReportController::class, 'customReport'])->name('custom');
            Route::post('/export-visitor', [App\Http\Controllers\OfficeHolder\ReportController::class, 'exportVisitorReport'])->name('export.visitor');
            Route::post('/export-meeting', [App\Http\Controllers\OfficeHolder\ReportController::class, 'exportMeetingReport'])->name('export.meeting');
        });

        // Meeting notes API endpoint
        Route::get('/api/meeting-notes/{id}', function ($id) {
            $userId = Auth::id();
            $note = \App\Models\MeetingNote::where('office_holder_id', $userId)
                ->with('visitor')
                ->findOrFail($id);
            
            return response()->json([
                'visitor_name' => $note->visitor->full_name ?? 'N/A',
                'date' => $note->created_at->format('M d, Y h:i A'),
                'meeting_type' => $note->meeting_type_text,
                'outcome' => $note->meeting_outcome ? ucfirst(str_replace('_', ' ', $note->meeting_outcome)) : 'Not set',
                'notes' => nl2br(e($note->notes)),
                'follow_up_action' => $note->follow_up_action,
                'follow_up_date' => $note->follow_up_date ? $note->follow_up_date->format('M d, Y') : null,
                'is_confidential' => $note->is_confidential
            ]);
        })->name('api.meeting-notes.show');
    });
    
    // Admin-only registration routes
    Route::middleware([\App\Http\Middleware\CheckUserType::class . ':admin'])->group(function () {
        
        // User management routes
        // Route::prefix('admin/users')->name('admin.users.')->group(function () {
            
           
        //     Route::get('/{user}/edit', [RegisterController::class, 'edit'])->name('edit');
        //     Route::put('/{user}', [RegisterController::class, 'update'])->name('update');
        //     Route::delete('/{user}', [RegisterController::class, 'destroy'])->name('destroy');
        //     Route::post('/{user}/restore', [RegisterController::class, 'restore'])->name('restore');
        //     Route::delete('/{user}/force', [RegisterController::class, 'forceDelete'])->name('forceDelete');
        //     Route::post('/{user}/reset-password', [RegisterController::class, 'resetPassword'])->name('resetPassword');
        //     Route::post('/{user}/toggle-status', [RegisterController::class, 'toggleStatus'])->name('toggleStatus');
        // });
    });
});