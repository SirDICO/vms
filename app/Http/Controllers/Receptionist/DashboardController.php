<?php
namespace App\Http\Controllers\Receptionist;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Visitor;
use App\Models\VisitorLog;
use App\Models\Tag;
use App\Models\TagLog;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        // Visitor statistics
        $todayVisitors = Visitor::whereDate('created_at', $today)->count();
        $checkedInVisitors = Visitor::whereDate('check_in_time', $today)
            ->whereIn('status', ['checked_in', 'waiting', 'in_meeting'])
            ->count();
        
        // Waiting visitors
        $waitingVisitors = Visitor::where('status', 'waiting')->count();
        
        // Calculate long wait dynamically
        $longWaitVisitors = Visitor::where('status', 'waiting')
            ->get()
            ->filter(function($visitor) {
                if ($visitor->check_in_time) {
                    $minutes = Carbon::now()->diffInMinutes($visitor->check_in_time);
                    return $minutes > 30;
                }
                return false;
            })
            ->count();
        
        // Scheduled visits
        $scheduledToday = Visitor::whereDate('scheduled_time', $today)
            ->whereIn('status', ['scheduled', 'waiting'])
            ->count();
        $pendingScheduled = Visitor::whereDate('scheduled_time', $today)
            ->where('status', 'scheduled')
            ->count();
        
        // Tag information
        $usedTags = Tag::where('status', 'issued')->count();
        $availableTags = Tag::where('status', 'available')
            ->where('is_active', true)
            ->count();
        
        // Office holders with visitor counts
        $officeHolders = User::where('user_type', 'office_holder')
            ->where('is_active', true)
            ->get()
            ->map(function($holder) use ($today) {
                $holder->visitors_today = Visitor::where('to_see_user_id', $holder->id)
                    ->whereDate('created_at', $today)
                    ->count();
                $holder->has_waiting = Visitor::where('to_see_user_id', $holder->id)
                    ->where('status', 'waiting')
                    ->exists();
                return $holder;
            });
        
        // Waiting visitors list with calculated times
        $waitingVisitorsList = Visitor::with('officeHolder')
            ->where('status', 'waiting')
            ->orderBy('check_in_time')
            ->get()
            ->map(function($visitor) {
                // Add dynamic waiting time
                if ($visitor->check_in_time) {
                    $visitor->current_waiting_minutes = Carbon::now()->diffInMinutes($visitor->check_in_time);
                    $visitor->current_waiting_time = $visitor->getCurrentWaitingTime();
                }
                return $visitor;
            });
        
        // Timeline data for today's visitors
        $timelineData = [];
        $timelineHours = [];
        
        for ($hour = 8; $hour <= 18; $hour++) {
            $startHour = sprintf('%02d:00', $hour);
            $endHour = sprintf('%02d:59', $hour);
            
            $count = Visitor::whereDate('check_in_time', $today)
                ->whereTime('check_in_time', '>=', $startHour)
                ->whereTime('check_in_time', '<=', $endHour)
                ->count();
            
            $timelineData[] = $count;
            $timelineHours[] = sprintf('%02d:00', $hour);
        }
        
        return view('receptionist.dashboard.index', compact(
            'todayVisitors',
            'checkedInVisitors',
            'waitingVisitors',
            'longWaitVisitors',
            'scheduledToday',
            'pendingScheduled',
            'usedTags',
            'availableTags',
            'officeHolders',
            'waitingVisitorsList',
            'timelineData',
            'timelineHours'
        ));
    }
     /**
     * Get waiting list via AJAX
     */
    public function getWaitingList()
    {
        $waitingVisitors = Visitor::with('officeHolder')
            ->where('status', 'waiting')
            ->orderBy('check_in_time')
            ->get()
            ->map(function($visitor) {
                return [
                    'id' => $visitor->id,
                    'name' => $visitor->full_name,
                    'company' => $visitor->company,
                    'office_holder' => $visitor->officeHolder->name ?? 'N/A',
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
     * Show check-in form
     */
    public function showForm()
    {
        try {
            $officeHolders = User::where('user_type', 'office_holder')
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
            
            $todayCount = Visitor::whereDate('created_at', today())->count();
            $waitingCount = Visitor::where('status', 'waiting')->count();
            
            return view('receptionist.visitors.checkin', compact(
                'officeHolders',
                'todayCount',
                'waitingCount'
            ));
        } catch (\Exception $e) {
            Log::error('Error loading check-in form: ' . $e->getMessage());
            return back()->with('error', 'Unable to load check-in form. Please try again.');
        }
    }


    /**
     * Process check-in
     */
    public function processCheckIn(Request $request)
    {
        // Log the incoming request for debugging
        Log::info('Check-in attempt', [
            'user_id' => Auth::id(),
            'has_photo' => $request->filled('photo_data'),
            'input_keys' => array_keys($request->except('photo_data'))
        ]);

        try {
            // Validate input
            $validated = $request->validate([
                'full_name' => 'required|string|min:2|max:255',
                'phone' => 'required|string|min:10|max:20',
                'email' => 'nullable|email|max:255',
                'company' => 'nullable|string|max:255',
                'address' => 'nullable|string|max:500',
                'to_see_user_id' => 'required|exists:users,id',
                'purpose' => 'required|string|min:5|max:1000',
                'visit_type' => 'required|in:official,personal',
                'photo_data' => 'nullable|string',
                'notes' => 'nullable|string|max:1000',
            ]);

            DB::beginTransaction();

            // Generate codes
            $visitorCode = $this->generateVisitorCode();
            $tagNumber = $this->generateTagNumber();

            // Handle photo
            $photoPath = null;
            if ($request->filled('photo_data')) {
                $photoPath = $this->savePhoto($request->photo_data, $visitorCode);
            }

            // Create visitor
            $visitor = Visitor::create([
                'visitor_code' => $visitorCode,
                'full_name' => trim($validated['full_name']),
                'phone' => trim($validated['phone']),
                'email' => $validated['email'] ? trim($validated['email']) : null,
                'company' => $validated['company'] ? trim($validated['company']) : null,
                'address' => $validated['address'] ? trim($validated['address']) : null,
                'visit_type' => $validated['visit_type'],
                'purpose' => trim($validated['purpose']),
                'to_see_user_id' => $validated['to_see_user_id'],
                'checked_in_by' => Auth::id(),
                'check_in_time' => now(),
                'status' => 'waiting',
                'visitor_tag_number' => $tagNumber,
                'live_image_path' => $photoPath,
                'notes' => $validated['notes'] ? trim($validated['notes']) : null,
            ]);

            // Create log
            VisitorLog::create([
                'visitor_id' => $visitor->id,
                'user_id' => Auth::id(),
                'action' => 'checked_in',
                'new_status' => 'waiting',
                'details' => [
                    'visitor_code' => $visitorCode,
                    'tag_number' => $tagNumber,
                    'time' => now()->format('Y-m-d H:i:s')
                ]
            ]);

            DB::commit();

            Log::info('Visitor checked in successfully', [
                'visitor_id' => $visitor->id,
                'visitor_code' => $visitorCode
            ]);

            return redirect()
                ->route('receptionist.dashboard')
                ->with('success', "✓ Visitor checked in successfully!")
                ->with('visitor_name', $visitor->full_name)
                ->with('tag_number', $tagNumber);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::warning('Validation failed', ['errors' => $e->errors()]);
            return back()->withInput()->withErrors($e->errors());

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Check-in failed', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Check-in failed. Please try again or contact support.');
        }
    }

     /**
     * Generate unique visitor code
     */
    private function generateVisitorCode()
    {
        do {
            $code = 'VIS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        } while (Visitor::where('visitor_code', $code)->exists());

        return $code;
    }

     /**
     * Generate tag number
     */
    private function generateTagNumber()
    {
        $todayCount = Visitor::whereDate('created_at', today())->count();
        return 'TAG-' . date('Ymd') . '-' . str_pad($todayCount + 1, 4, '0', STR_PAD_LEFT);
    }


   /**
     * Save photo from base64
     */
    private function savePhoto($base64Data, $visitorCode)
    {
        try {
            // Clean the base64 string
            $image = preg_replace('/^data:image\/\w+;base64,/', '', $base64Data);
            $image = str_replace(' ', '+', $image);

            // Decode
            $imageData = base64_decode($image, true);

            if ($imageData === false || strlen($imageData) < 100) {
                throw new \Exception('Invalid image data');
            }

            // Create directory path
            $directory = 'visitor_photos/' . date('Y/m/d');
            $filename = $visitorCode . '_' . time() . '.jpg';
            $fullPath = $directory . '/' . $filename;

            // Save to storage
            Storage::disk('public')->put($fullPath, $imageData);

            Log::info('Photo saved', ['path' => $fullPath]);

            return $fullPath;

        } catch (\Exception $e) {
            Log::error('Photo save failed', ['error' => $e->getMessage()]);
            // Don't throw - allow check-in without photo
            return null;
        }
    }

   /**
     * Search previous visitors
     */
    public function searchVisitors(Request $request)
    {
        $query = $request->input('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $visitors = Visitor::where(function($q) use ($query) {
                $q->where('full_name', 'like', "%{$query}%")
                  ->orWhere('phone', 'like', "%{$query}%")
                  ->orWhere('company', 'like', "%{$query}%");
            })
            ->select('full_name', 'phone', 'email', 'company', 'address')
            ->distinct()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->unique('phone');

        return response()->json($visitors);
    }


    /**
     * Get previous visitors for autocomplete
     */
    public function getPreviousVisitors(Request $request)
    {
        $query = $request->input('q');
        
        if (!$query || strlen($query) < 2) {
            return response()->json([]);
        }
        
        $visitors = Visitor::where('full_name', 'like', "%{$query}%")
            ->orWhere('phone', 'like', "%{$query}%")
            ->select('full_name', 'phone', 'email', 'company')
            ->distinct()
            ->limit(10)
            ->get();
        
        return response()->json($visitors);
    }

     /**
     * Get office holder info
     */
    public function getOfficeHolderInfo($id)
    {
        $holder = User::find($id);

        if (!$holder) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $todayVisitors = Visitor::where('to_see_user_id', $id)
            ->whereDate('created_at', today())
            ->count();

        $waitingVisitors = Visitor::where('to_see_user_id', $id)
            ->where('status', 'waiting')
            ->count();

        return response()->json([
            'name' => $holder->name,
            'title' => $holder->title ?? 'Office Holder',
            'today_visitors' => $todayVisitors,
            'waiting_visitors' => $waitingVisitors
        ]);
    }

    /**
     * Quick check-in form
     */
    public function quickCheckinForm()
    {
        $officeHolders = User::where('user_type', 'office_holder')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
            
        return view('receptionist.visitors.quick-checkin', compact('officeHolders'));
    }

    /**
     * Process quick check-in
     */
    public function processQuickCheckin(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'to_see_user_id' => 'required|exists:users,id',
            'purpose' => 'required|string|max:500',
        ]);
        
        // Similar to processCheckin but without photo requirement
        // ... implementation ...
        
        return response()->json(['success' => true]);
    }
    
   /**
     * Show current visitors
     */
    public function currentVisitors(Request $request)
    {
        $query = Visitor::with(['officeHolder', 'checkInBy'])
            ->whereIn('status', ['checked_in', 'waiting', 'in_meeting'])
            ->orderBy('check_in_time', 'desc');
        
        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('visitor_code', 'like', "%{$search}%")
                  ->orWhere('visitor_tag_number', 'like', "%{$search}%");
            });
        }
        
        // Apply office holder filter
        if ($request->filled('office_holder_id')) {
            $query->where('to_see_user_id', $request->office_holder_id);
        }
        
        $visitors = $query->paginate(20)->withQueryString();
        
        // Get office holders for filter dropdown
        $officeHolders = User::where('user_type', 'office_holder')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        
        return view('receptionist.visitors.current', compact('visitors', 'officeHolders'));
    }
    
    /**
     * Show today's visitors
    */
    public function todayVisitors(Request $request)
    {
        $today = Carbon::today();
        $todayFormatted = $today->format('F d, Y');
        
        $query = Visitor::with(['officeHolder', 'checkInBy', 'checkOutBy'])
            ->whereDate('check_in_time', $today)
            ->orWhereDate('created_at', $today)
            ->orderBy('check_in_time', 'desc')
            ->orderBy('created_at', 'desc');
        
        // Apply status filter
        if ($request->filled('status')) {
            $statuses = explode(',', $request->status);
            $query->whereIn('status', $statuses);
        }
        
        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('visitor_code', 'like', "%{$search}%")
                  ->orWhere('visitor_tag_number', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%");
            });
        }
        
        // Apply office holder filter
        if ($request->filled('office_holder_id')) {
            $query->where('to_see_user_id', $request->office_holder_id);
        }
        
        // Apply visit type filter
        if ($request->filled('visit_type')) {
            $query->where('visit_type', $request->visit_type);
        }
        
        // Apply time range filter
        if ($request->filled('time_from')) {
            $query->whereTime('check_in_time', '>=', $request->time_from);
        }
        
        if ($request->filled('time_to')) {
            $query->whereTime('check_in_time', '<=', $request->time_to);
        }
        
        $visitors = $query->paginate(50)->withQueryString();
        
        // Statistics
        $totalVisitors = Visitor::whereDate('check_in_time', $today)
            ->orWhereDate('created_at', $today)
            ->count();
        
        $totalVisitorsByStatus = [
            'waiting' => Visitor::whereDate('created_at', $today)->where('status', 'waiting')->count(),
            'in_meeting' => Visitor::whereDate('created_at', $today)->where('status', 'in_meeting')->count(),
            'checked_in' => Visitor::whereDate('created_at', $today)->where('status', 'checked_in')->count(),
            'checked_out' => Visitor::whereDate('created_at', $today)->where('status', 'checked_out')->count(),
            'cancelled' => Visitor::whereDate('created_at', $today)->where('status', 'cancelled')->count(),
            'scheduled' => Visitor::whereDate('created_at', $today)->where('status', 'scheduled')->count(),
        ];
        
        // Get office holders for filter dropdown
        $officeHolders = User::where('user_type', 'office_holder')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        
        // Get peak hour
        $peakHourData = [];
        for ($hour = 8; $hour <= 18; $hour++) {
            $startHour = sprintf('%02d:00', $hour);
            $endHour = sprintf('%02d:59', $hour);
            
            $count = Visitor::whereDate('check_in_time', $today)
                ->whereTime('check_in_time', '>=', $startHour)
                ->whereTime('check_in_time', '<=', $endHour)
                ->count();
            
            $peakHourData[] = [
                'hour' => sprintf('%02d:00', $hour),
                'count' => $count
            ];
        }
        
        $peakHour = collect($peakHourData)->sortByDesc('count')->first();
        
        return view('receptionist.visitors.today', compact(
            'visitors',
            'officeHolders',
            'totalVisitors',
            'totalVisitorsByStatus',
            'peakHour',
            'today',
            'todayFormatted'
        ));
    }

/**
 * Export today's visitors to Excel
 */
public function exportTodayVisitors(Request $request)
{
    $today = Carbon::today();
    
    $query = Visitor::with(['officeHolder', 'checkInBy', 'checkOutBy'])
        ->whereDate('check_in_time', $today)
        ->orWhereDate('created_at', $today)
        ->orderBy('check_in_time', 'desc');
    
    // Apply filters if present
    if ($request->filled('status')) {
        $statuses = explode(',', $request->status);
        $query->whereIn('status', $statuses);
    }
    
    if ($request->filled('office_holder_id')) {
        $query->where('to_see_user_id', $request->office_holder_id);
    }
    
    $visitors = $query->get();
    
    // Generate CSV
    $filename = 'today_visitors_' . $today->format('Y_m_d') . '.csv';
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
            'Phone',
            'Company',
            'Email',
            'Visit Type',
            'Purpose',
            'To See',
            'Office Holder Department',
            'Check-in Time',
            'Check-out Time',
            'Status',
            'Tag Number',
            'Waiting Time',
            'Meeting Duration',
            'Total Duration',
            'Checked-in By',
            'Address',
            'Notes'
        ]);
        
        // Data
        foreach ($visitors as $visitor) {
            fputcsv($file, [
                $visitor->visitor_code,
                $visitor->full_name,
                $visitor->phone,
                $visitor->company,
                $visitor->email,
                ucfirst($visitor->visit_type),
                $visitor->purpose,
                $visitor->officeHolder->name ?? 'N/A',
                $visitor->officeHolder->department ?? 'N/A',
                $visitor->check_in_time ? $visitor->check_in_time->format('Y-m-d H:i:s') : 'N/A',
                $visitor->check_out_time ? $visitor->check_out_time->format('Y-m-d H:i:s') : 'N/A',
                ucfirst(str_replace('_', ' ', $visitor->status)),
                $visitor->visitor_tag_number,
                $visitor->waiting_time,
                $visitor->meeting_duration,
                $visitor->duration,
                $visitor->checkInBy->name ?? 'N/A',
                $visitor->address,
                $visitor->notes
            ]);
        }
        
        fclose($file);
    };
    
    return response()->stream($callback, 200, $headers);
}
    
    /**
     * Show visitor history
     */
    public function visitorHistory(Request $request)
    {
        // Set default date range (last 30 days)
        $defaultStartDate = Carbon::today()->subDays(30);
        $defaultEndDate = Carbon::today();
        
        // Initialize query
        $query = Visitor::with(['officeHolder', 'checkInBy', 'checkOutBy'])
            ->orderBy('check_in_time', 'desc')
            ->orderBy('created_at', 'desc');
        
        // Apply date filters
        $startDate = $request->filled('date_from') 
            ? Carbon::parse($request->date_from)->startOfDay()
            : $defaultStartDate;
        
        $endDate = $request->filled('date_to') 
            ? Carbon::parse($request->date_to)->endOfDay()
            : $defaultEndDate;
        
        $query->whereBetween('check_in_time', [$startDate, $endDate]);
        
        // Apply status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $statuses = explode(',', $request->status);
            $query->whereIn('status', $statuses);
        }
        
        // Apply office holder filter
        if ($request->filled('office_holder_id') && $request->office_holder_id !== 'all') {
            $query->where('to_see_user_id', $request->office_holder_id);
        }
        
        // Apply visit type filter
        if ($request->filled('visit_type') && $request->visit_type !== 'all') {
            $query->where('visit_type', $request->visit_type);
        }
        
        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('visitor_code', 'like', "%{$search}%")
                  ->orWhere('visitor_tag_number', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Apply duration filter
        if ($request->filled('duration_filter')) {
            switch ($request->duration_filter) {
                case 'short':
                    $query->where('duration_minutes', '<', 30);
                    break;
                case 'medium':
                    $query->whereBetween('duration_minutes', [30, 120]);
                    break;
                case 'long':
                    $query->where('duration_minutes', '>', 120);
                    break;
            }
        }
        
        $visitors = $query->paginate(50)->withQueryString();
        
        // Statistics
        $totalVisitors = Visitor::whereBetween('check_in_time', [$startDate, $endDate])->count();
        // Calculate average duration only for checked-out visitors with valid data
        $avgDuration = Visitor::whereBetween('check_in_time', [$startDate, $endDate])
            ->where('status', 'checked_out')
            ->whereNotNull('duration_minutes')
            ->where('duration_minutes', '>', 0)
            ->avg('duration_minutes');

        $avgDuration = $avgDuration ? round($avgDuration) : 0;

        $totalDuration = Visitor::whereBetween('check_in_time', [$startDate, $endDate])
        ->where('status', 'checked_out')
        ->sum('duration_minutes');
        
        // Visitor count by status
        $statusCounts = Visitor::select('status', DB::raw('count(*) as count'))
            ->whereBetween('check_in_time', [$startDate, $endDate])
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
        
        // Get office holders for filter dropdown
        $officeHolders = User::where('user_type', 'office_holder')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        
        // Get distinct visit types
        $visitTypes = Visitor::select('visit_type')
            ->distinct()
            ->whereNotNull('visit_type')
            ->pluck('visit_type')
            ->toArray();
        
        return view('receptionist.visitors.history', compact(
            'visitors',
            'officeHolders',
            'visitTypes',
            'totalVisitors',
            'avgDuration',
            'totalDuration',
            'statusCounts',
            'startDate',
            'endDate',
            'defaultStartDate',
            'defaultEndDate'
        ));
    }
    
    /**
        * Show visitor details
    */
    public function showVisitor(Visitor $visitor)
    {
        $visitor->load(['officeHolder', 'checkInBy', 'checkOutBy', 'logs', 'meetingNotes']);
        
        // Calculate waiting time if not already calculated
        if ($visitor->status === 'waiting' && !$visitor->waiting_time_minutes && $visitor->check_in_time) {
            $visitor->waiting_time_minutes = $visitor->calculateWaitingTime();
        }
        
        // Calculate meeting duration if needed
        if ($visitor->status === 'in_meeting' && $visitor->meeting_start_time && !$visitor->meeting_end_time) {
            $meetingDuration = $visitor->calculateMeetingDuration();
        }
        
        return view('receptionist.visitors.show', compact('visitor'));
    }

    /**
     * Notify office holder about waiting visitor
     */
    public function notifyOfficeHolder(Visitor $visitor, Request $request)
    {
        try {
            // Check if visitor is still waiting
            if ($visitor->status !== 'waiting') {
                return response()->json([
                    'success' => false,
                    'message' => 'Visitor is no longer waiting'
                ], 400);
            }

            // Get office holder
            $officeHolder = $visitor->officeHolder;
            
            if (!$officeHolder) {
                return response()->json([
                    'success' => false,
                    'message' => 'Office holder not found'
                ], 404);
            }

            // TODO: Implement actual notification (email, SMS, etc.)
            // For now, just log the notification
            \App\Models\VisitorLog::create([
                'visitor_id' => $visitor->id,
                'user_id' => auth()->id(),
                'action' => 'office_holder_notified',
                'details' => [
                    'office_holder' => $officeHolder->name,
                    'visitor' => $visitor->full_name,
                    'reminder' => $request->input('reminder', false)
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Office holder notified successfully'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Failed to notify office holder: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to send notification'
            ], 500);
        }
    }

    /**
     * Start meeting with visitor
     */
    public function startMeeting(Visitor $visitor)
    {
        try {
            // Check if visitor is waiting
            if ($visitor->status !== 'waiting') {
                return response()->json([
                    'success' => false,
                    'message' => 'Visitor is not waiting'
                ], 400);
            }

            // Update visitor status
            $visitor->update([
                'status' => 'in_meeting',
                'meeting_start_time' => now()
            ]);

            // Create log
            \App\Models\VisitorLog::create([
                'visitor_id' => $visitor->id,
                'user_id' => auth()->id(),
                'action' => 'meeting_started',
                'old_status' => 'waiting',
                'new_status' => 'in_meeting',
                'details' => [
                    'started_by' => auth()->user()->name,
                    'time' => now()->format('Y-m-d H:i:s')
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Meeting started successfully'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Failed to start meeting: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to start meeting'
            ], 500);
        }
    }

    /**
     * Cancel visitor visit
     */
    public function cancelVisit(Visitor $visitor, Request $request)
    {
        try {
            $request->validate([
                'reason' => 'required|string|min:5|max:500'
            ]);

            $oldStatus = $visitor->status;
            
            // Update visitor
            $visitor->update([
                'status' => 'cancelled',
                'check_out_time' => now(),
                'notes' => ($visitor->notes ? $visitor->notes . "\n\n" : '') . 
                          "Cancelled by receptionist: " . $request->reason . 
                          " at " . now()->format('Y-m-d H:i:s')
            ]);

            // Create log
            \App\Models\VisitorLog::create([
                'visitor_id' => $visitor->id,
                'user_id' => auth()->id(),
                'action' => 'cancelled',
                'old_status' => $oldStatus,
                'new_status' => 'cancelled',
                'details' => [
                    'reason' => $request->reason,
                    'cancelled_by' => auth()->user()->name,
                    'time' => now()->format('Y-m-d H:i:s')
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Visit cancelled successfully'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Failed to cancel visit: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel visit'
            ], 500);
        }
    }

     /**
     * Checkout a visitor
     */
    public function checkout(Request $request, $id)
    {
        try {
            $visitor = Visitor::findOrFail($id);
            
            // Check if visitor is already checked out
            if ($visitor->status === 'checked_out') {
                return response()->json([
                    'message' => 'Visitor is already checked out.'
                ], 400);
            }
            
            $oldStatus = $visitor->status;

            DB::beginTransaction();
            
            // Update visitor
            $visitor->check_out_time = now();
            $visitor->checked_out_by = Auth::id();
            $visitor->status = 'checked_out';
            
            // Calculate duration
            if ($visitor->check_in_time) {
                $visitor->duration_minutes = $visitor->calculateDuration();
            }
            
            $visitor->save();
            
            // Return the tag if assigned
            if ($visitor->visitor_tag_number) {
                $tag = Tag::where('tag_number', $visitor->visitor_tag_number)->first();
                
                if ($tag) {
                    $tag->update([
                        'status' => 'available',
                        'current_visitor_id' => null,
                        'last_returned_at' => now(),
                        'updated_by' => Auth::id()
                    ]);
                    
                    // Create tag log
                    TagLog::create([
                        'tag_id' => $tag->id,
                        'user_id' => Auth::id(),
                        'action' => 'returned',
                        'details' => [
                            'condition' => 'good',
                            'previous_visitor_id' => $visitor->id,
                            'previous_visitor_code' => $visitor->visitor_code
                        ],
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent()
                    ]);
                }
            }
            
            // Create visitor log entry
            VisitorLog::create([
                'visitor_id' => $visitor->id,
                'user_id' => Auth::id(),
                'action' => 'check_out',
                'old_status' => $oldStatus,
                'new_status' => 'checked_out',
                'details' => [
                    'check_out_time' => now()->format('Y-m-d H:i:s'),
                    'reason' => $request->input('reason', ''),
                    'checked_out_by' => Auth::user()->name
                ]
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Visitor checked out successfully!'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout failed: ' . $e->getMessage(), [
                'visitor_id' => $id,
                'user_id' => Auth::id(),
                'error' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'message' => 'Failed to checkout visitor: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export visitor history
     */
    public function exportVisitorHistory(Request $request)
    {
        // Set default date range (last 30 days)
        $defaultStartDate = Carbon::today()->subDays(30);
        $defaultEndDate = Carbon::today();
        
        // Initialize query
        $query = Visitor::with(['officeHolder', 'checkInBy', 'checkOutBy'])
            ->orderBy('check_in_time', 'desc');
        
        // Apply date filters
        $startDate = $request->filled('date_from') 
            ? Carbon::parse($request->date_from)->startOfDay()
            : $defaultStartDate;
        
        $endDate = $request->filled('date_to') 
            ? Carbon::parse($request->date_to)->endOfDay()
            : $defaultEndDate;
        
        $query->whereBetween('check_in_time', [$startDate, $endDate]);
        
        // Apply status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $statuses = explode(',', $request->status);
            $query->whereIn('status', $statuses);
        }
        
        // Apply office holder filter
        if ($request->filled('office_holder_id') && $request->office_holder_id !== 'all') {
            $query->where('to_see_user_id', $request->office_holder_id);
        }
        
        // Apply visit type filter
        if ($request->filled('visit_type') && $request->visit_type !== 'all') {
            $query->where('visit_type', $request->visit_type);
        }
        
        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('visitor_code', 'like', "%{$search}%")
                  ->orWhere('visitor_tag_number', 'like', "%{$search}%");
            });
        }
        
        $visitors = $query->get();
        
        // Generate CSV
        $filename = 'visitor_history_' . date('Y_m_d_H_i_s') . '.csv';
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
                'Phone',
                'Company',
                'Email',
                'Visit Type',
                'Purpose',
                'To See',
                'Department',
                'Check-in Time',
                'Check-out Time',
                'Status',
                'Waiting Time (minutes)',
                'Meeting Duration (minutes)',
                'Total Duration (minutes)',
                'Tag Number',
                'Checked-in By',
                'Checked-out By',
                'Address',
                'Notes',
                'Scheduled Time',
                'Meeting Start Time',
                'Meeting End Time'
            ]);
            
            // Data
            foreach ($visitors as $visitor) {
                fputcsv($file, [
                    $visitor->visitor_code,
                    $visitor->full_name,
                    $visitor->phone,
                    $visitor->company,
                    $visitor->email,
                    ucfirst($visitor->visit_type),
                    $visitor->purpose,
                    $visitor->officeHolder->name ?? 'N/A',
                    $visitor->officeHolder->department ?? 'N/A',
                    $visitor->check_in_time ? $visitor->check_in_time->format('Y-m-d H:i:s') : 'N/A',
                    $visitor->check_out_time ? $visitor->check_out_time->format('Y-m-d H:i:s') : 'N/A',
                    ucfirst(str_replace('_', ' ', $visitor->status)),
                    $visitor->waiting_time_minutes,
                    $visitor->meeting_start_time && $visitor->meeting_end_time 
                        ? $visitor->calculateMeetingDuration() 
                        : 'N/A',
                    $visitor->duration_minutes,
                    $visitor->visitor_tag_number,
                    $visitor->checkInBy->name ?? 'N/A',
                    $visitor->checkOutBy->name ?? 'N/A',
                    $visitor->address,
                    $visitor->notes,
                    $visitor->scheduled_time ? $visitor->scheduled_time->format('Y-m-d H:i:s') : 'N/A',
                    $visitor->meeting_start_time ? $visitor->meeting_start_time->format('Y-m-d H:i:s') : 'N/A',
                    $visitor->meeting_end_time ? $visitor->meeting_end_time->format('Y-m-d H:i:s') : 'N/A'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}