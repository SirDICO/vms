<?php

namespace App\Http\Controllers\Receptionist;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Models\TagLog;
use App\Models\Visitor;
use App\Models\VisitorLog;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class TagController extends Controller
{
    /**
     * Display tag management dashboard
     */
    public function index(Request $request)
    {
        // Statistics
        $totalTags = Tag::count();
        $availableTags = Tag::available()->count();
        $issuedTags = Tag::issued()->count();
        $lostTags = Tag::lost()->count();
        $damagedTags = Tag::damaged()->count();
        $retiredTags = Tag::retired()->count();
        
        // Today's usage
        $today = Carbon::today();
        $todayIssued = Tag::whereDate('last_issued_at', $today)->count();
        $todayReturned = Tag::whereDate('last_returned_at', $today)->count();
        
        // Most used tags (top 10)
        $mostUsedTags = Tag::orderBy('usage_count', 'desc')
            ->limit(10)
            ->get();
        
        // Recently issued tags
        $recentlyIssued = Tag::with('currentVisitor')
            ->issued()
            ->orderBy('last_issued_at', 'desc')
            ->limit(10)
            ->get();
        
        // Tags that haven't been used in a while
        $inactiveTags = Tag::available()
            ->where(function($query) {
                $query->where('last_issued_at', '<=', Carbon::now()->subDays(30))
                      ->orWhereNull('last_issued_at');
            })
            ->orderBy('last_issued_at', 'asc')
            ->limit(10)
            ->get();
        
        // Color distribution
        $colorDistribution = Tag::select('color', DB::raw('count(*) as count'))
            ->whereNotNull('color')
            ->groupBy('color')
            ->get();
        
        return view('receptionist.tags.index', compact(
            'totalTags',
            'availableTags',
            'issuedTags',
            'lostTags',
            'damagedTags',
            'retiredTags',
            'todayIssued',
            'todayReturned',
            'mostUsedTags',
            'recentlyIssued',
            'inactiveTags',
            'colorDistribution'
        ));
    }
    
    /**
     * Display all tags with filtering
     */
    public function list(Request $request)
    {
        $query = Tag::with(['currentVisitor', 'lastVisitor']);
        
        // Apply status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        // Apply color filter
        if ($request->filled('color') && $request->color !== 'all') {
            $query->where('color', $request->color);
        }
        
        // Apply active filter
        if ($request->filled('active')) {
            $query->where('is_active', $request->active === 'active');
        }
        
        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('tag_number', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('currentVisitor', function($q) use ($search) {
                      $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('visitor_code', 'like', "%{$search}%");
                  });
            });
        }
        
        // Apply usage filter
        if ($request->filled('usage')) {
            switch ($request->usage) {
                case 'frequent':
                    $query->where('usage_count', '>', 50);
                    break;
                case 'normal':
                    $query->whereBetween('usage_count', [10, 50]);
                    break;
                case 'rare':
                    $query->where('usage_count', '<', 10);
                    break;
            }
        }
        
        // Apply date filter for last issued
        if ($request->filled('last_issued_from')) {
            $query->whereDate('last_issued_at', '>=', $request->last_issued_from);
        }
        
        if ($request->filled('last_issued_to')) {
            $query->whereDate('last_issued_at', '<=', $request->last_issued_to);
        }
        
        $tags = $query->orderBy('tag_number')->paginate(50)->withQueryString();
        
        // Get distinct colors for filter
        $colors = Tag::select('color')
            ->whereNotNull('color')
            ->distinct()
            ->pluck('color')
            ->toArray();
        
        return view('receptionist.tags.list', compact('tags', 'colors'));
    }
    
    /**
     * Display tag details
     */
    public function show(Tag $tag)
    {
        $tag->load(['currentVisitor', 'lastVisitor', 'creator', 'updater', 'logs.user']);
        
        // Get usage history
        $usageHistory = Visitor::where('visitor_tag_number', $tag->tag_number)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
        
        return view('receptionist.tags.show', compact('tag', 'usageHistory'));
    }
    
    /**
     * Search for a tag by tag number
     */
    public function searchTag(Request $request)
    {
        $request->validate([
            'tag_number' => 'required|string'
        ]);
        
        $tag = Tag::where('tag_number', $request->tag_number)->first();
        
        if (!$tag) {
            return response()->json([
                'success' => false,
                'message' => 'Tag not found in the system'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'tag' => [
                'id' => $tag->id,
                'tag_number' => $tag->tag_number,
                'status' => $tag->status,
                'color' => $tag->color,
                'is_available' => $tag->isAvailable(),
                'current_visitor' => $tag->currentVisitor ? [
                    'name' => $tag->currentVisitor->full_name,
                    'code' => $tag->currentVisitor->visitor_code
                ] : null,
                'usage_count' => $tag->usage_count,
                'last_used' => $tag->last_issued_at ? $tag->last_issued_at->diffForHumans() : 'Never used'
            ]
        ]);
    }
    
    /**
     * Register a new tag in the system
     */
    public function registerTag(Request $request)
    {
        $request->validate([
            'tag_number' => 'required|string|unique:tags,tag_number',
            'color' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:500'
        ]);
        
        try {
            DB::beginTransaction();
            
            $tag = Tag::create([
                'tag_number' => $request->tag_number,
                'status' => 'available',
                'color' => $request->color,
                'notes' => $request->notes,
                'is_active' => true,
                'created_by' => Auth::id()
            ]);
            
            // Log will be created automatically via model boot method
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Tag registered successfully',
                'tag' => $tag
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to register tag: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to register tag: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Register multiple tags at once
     */
    public function registerBulkTags(Request $request)
    {
        $request->validate([
            'tag_numbers' => 'required|string',
            'color' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:500'
        ]);
        
        try {
            DB::beginTransaction();
            
            // Split tag numbers by comma or newline
            $tagNumbers = preg_split('/[\r\n,]+/', $request->tag_numbers);
            $tagNumbers = array_filter(array_map('trim', $tagNumbers));
            
            $created = [];
            $skipped = [];
            
            foreach ($tagNumbers as $tagNumber) {
                // Check if tag already exists
                if (Tag::where('tag_number', $tagNumber)->exists()) {
                    $skipped[] = $tagNumber;
                    continue;
                }
                
                $tag = Tag::create([
                    'tag_number' => $tagNumber,
                    'status' => 'available',
                    'color' => $request->color,
                    'notes' => $request->notes,
                    'is_active' => true,
                    'created_by' => Auth::id()
                ]);
                
                $created[] = $tag;
            }
            
            DB::commit();
            
            $message = count($created) . ' tag(s) registered successfully';
            if (count($skipped) > 0) {
                $message .= '. ' . count($skipped) . ' tag(s) skipped (already exist): ' . implode(', ', $skipped);
            }
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'created' => count($created),
                'skipped' => count($skipped),
                'tags' => $created
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to register bulk tags: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to register tags: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Issue a specific tag to a visitor by searching tag number
     */
    public function issueTagByNumber(Request $request)
    {
        $request->validate([
            'tag_number' => 'required|string',
            'visitor_id' => 'required|exists:visitors,id'
        ]);
        
        try {
            DB::beginTransaction();
            
            $tag = Tag::where('tag_number', $request->tag_number)->first();
            
            if (!$tag) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tag number not found in the system. Please register this tag first.'
                ], 404);
            }
            
            $visitor = Visitor::findOrFail($request->visitor_id);
            
            // Check if tag is available
            if (!$tag->isAvailable()) {
                return response()->json([
                    'success' => false,
                    'message' => "Tag is currently {$tag->status}. Please select an available tag."
                ], 400);
            }
            
            // Update tag
            $tag->markAsIssued($visitor->id);
            
            // Update visitor tag number
            $visitor->update(['visitor_tag_number' => $tag->tag_number]);
            
            // Create logs
            TagLog::create([
                'tag_id' => $tag->id,
                'user_id' => Auth::id(),
                'action' => 'issued',
                'details' => [
                    'visitor_id' => $visitor->id,
                    'visitor_code' => $visitor->visitor_code,
                    'visitor_name' => $visitor->full_name
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
            
            VisitorLog::create([
                'visitor_id' => $visitor->id,
                'user_id' => Auth::id(),
                'action' => 'tag_issued',
                'details' => [
                    'tag_number' => $tag->tag_number,
                    'tag_id' => $tag->id
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Tag issued successfully',
                'tag' => $tag->fresh(),
                'visitor' => $visitor->fresh()
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to issue tag: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to issue tag: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Update tag information (color, notes, active status)
     */
    public function updateTag(Request $request, Tag $tag)
    {
        $request->validate([
            'color' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean'
        ]);
        
        try {
            DB::beginTransaction();
            
            $oldData = [
                'color' => $tag->color,
                'notes' => $tag->notes,
                'is_active' => $tag->is_active
            ];
            
            $tag->update([
                'color' => $request->color,
                'notes' => $request->notes,
                'is_active' => $request->has('is_active') ? true : false
            ]);
            
            // Create log
            TagLog::create([
                'tag_id' => $tag->id,
                'user_id' => Auth::id(),
                'action' => 'updated',
                'details' => [
                    'old' => $oldData,
                    'new' => [
                        'color' => $tag->color,
                        'notes' => $tag->notes,
                        'is_active' => $tag->is_active
                    ]
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Tag updated successfully',
                'tag' => $tag->fresh()
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update tag: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update tag: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Update tag status
     */
    public function updateStatus(Request $request, Tag $tag)
    {
        $request->validate([
            'status' => 'required|in:available,issued,lost,damaged,retired',
            'reason' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000'
        ]);
        
        try {
            DB::beginTransaction();
            
            $oldStatus = $tag->status;
            $newStatus = $request->status;
            
            // Update tag based on new status
            switch ($newStatus) {
                case 'available':
                    $tag->markAsReturned();
                    break;
                case 'lost':
                    $tag->markAsLost();
                    break;
                case 'damaged':
                    $tag->markAsDamaged();
                    break;
                case 'retired':
                    $tag->markAsRetired();
                    break;
            }
            
            // Update notes if provided
            if ($request->filled('notes')) {
                $tag->update(['notes' => $request->notes]);
            }
            
            // Create log
            TagLog::create([
                'tag_id' => $tag->id,
                'user_id' => Auth::id(),
                'action' => 'status_changed',
                'details' => [
                    'from' => $oldStatus,
                    'to' => $newStatus,
                    'reason' => $request->reason,
                    'notes' => $request->notes
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Tag status updated successfully',
                'tag' => $tag->fresh()
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update tag status: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update tag status'
            ], 500);
        }
    }
    
    /**
     * Return a tag from a visitor
     */
    public function returnTag(Request $request, Tag $tag)
    {
        $request->validate([
            'condition' => 'required|in:good,damaged,lost',
            'notes' => 'nullable|string|max:500'
        ]);
        
        try {
            DB::beginTransaction();
            
            $visitor = $tag->currentVisitor;
            
            // Update tag based on condition
            switch ($request->condition) {
                case 'good':
                    $tag->markAsReturned();
                    $action = 'returned';
                    break;
                case 'damaged':
                    $tag->markAsDamaged();
                    $action = 'damaged';
                    break;
                case 'lost':
                    $tag->markAsLost();
                    $action = 'lost';
                    break;
            }
            
            // Update notes if provided
            if ($request->filled('notes')) {
                $tag->update(['notes' => $request->notes]);
            }
            
            // Create logs
            TagLog::create([
                'tag_id' => $tag->id,
                'user_id' => Auth::id(),
                'action' => $action,
                'details' => [
                    'condition' => $request->condition,
                    'notes' => $request->notes,
                    'previous_visitor_id' => $visitor->id ?? null,
                    'previous_visitor_code' => $visitor->visitor_code ?? null
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
            
            if ($visitor) {
                VisitorLog::create([
                    'visitor_id' => $visitor->id,
                    'user_id' => Auth::id(),
                    'action' => 'tag_returned',
                    'details' => [
                        'tag_number' => $tag->tag_number,
                        'condition' => $request->condition
                    ],
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Tag returned successfully',
                'tag' => $tag->fresh()
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to return tag: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to return tag'
            ], 500);
        }
    }
    
    /**
     * Get available tags for dropdown
     */
    public function getAvailableTags()
    {
        $tags = Tag::available()
            ->orderBy('tag_number')
            ->get()
            ->map(function($tag) {
                return [
                    'id' => $tag->id,
                    'tag_number' => $tag->tag_number,
                    'color' => $tag->color,
                    'last_used' => $tag->days_since_last_use
                ];
            });
        
        return response()->json([
            'success' => true,
            'tags' => $tags
        ]);
    }
    
    /**
     * Export tags list
     */
    public function export(Request $request)
    {
        $query = Tag::with(['currentVisitor', 'lastVisitor']);
        
        // Apply filters if present
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('color') && $request->color !== 'all') {
            $query->where('color', $request->color);
        }
        
        $tags = $query->orderBy('tag_number')->get();
        
        // Generate CSV
        $filename = 'tags_export_' . date('Y_m_d_H_i_s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($tags) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // Headers
            fputcsv($file, [
                'Tag Number',
                'Status',
                'Color',
                'Current Visitor',
                'Visitor Code',
                'Last Visitor',
                'Last Visitor Code',
                'Last Issued',
                'Last Returned',
                'Usage Count',
                'Days Since Last Use',
                'Notes',
                'Is Active'
            ]);
            
            // Data
            foreach ($tags as $tag) {
                fputcsv($file, [
                    $tag->tag_number,
                    ucfirst($tag->status),
                    $tag->color,
                    $tag->currentVisitor->full_name ?? 'N/A',
                    $tag->currentVisitor->visitor_code ?? 'N/A',
                    $tag->lastVisitor->full_name ?? 'N/A',
                    $tag->lastVisitor->visitor_code ?? 'N/A',
                    $tag->last_issued_at ? $tag->last_issued_at->format('Y-m-d H:i:s') : 'N/A',
                    $tag->last_returned_at ? $tag->last_returned_at->format('Y-m-d H:i:s') : 'N/A',
                    $tag->usage_count,
                    $tag->last_issued_at ? $tag->last_issued_at->diffInDays(now()) : 'N/A',
                    $tag->notes,
                    $tag->is_active ? 'Yes' : 'No'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}