<?php

namespace App\Http\Controllers\Receptionist;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Visitor;
use App\Models\VisitorLog;
use App\Models\Tag;
use App\Models\TagLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CheckInController extends Controller
{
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
        // Log the incoming request
        Log::info('Check-in attempt', [
            'user_id' => Auth::id(),
            'has_photo' => $request->filled('photo_data'),
            'tag_id' => $request->input('tag_id'),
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
                'tag_id' => 'required|exists:tags,id', 
                'tag_number' => 'required|string', // For reference
            ]);

            DB::beginTransaction();

            // Verify tag is available
            $tag = Tag::findOrFail($validated['tag_id']);
            
            if (!$tag->isAvailable()) {
                DB::rollBack();
                return back()
                    ->withInput()
                    ->with('error', "Tag {$tag->tag_number} is not available. Please select another tag.");
            }

            // Generate unique visitor code
            $visitorCode = $this->generateVisitorCode();

            // Handle photo
            $photoPath = null;
            if ($request->filled('photo_data')) {
                try {
                    $photoPath = $this->savePhoto($request->photo_data, $visitorCode);
                } catch (\Exception $e) {
                    Log::warning('Photo save failed (continuing without photo)', [
                        'error' => $e->getMessage()
                    ]);
                    // Continue without photo
                }
            }

            // Create visitor
            $visitor = Visitor::create([
                'visitor_code' => $visitorCode,
                'full_name' => trim($validated['full_name']),
                'phone' => trim($validated['phone']),
                'email' => isset($validated['email']) ? trim($validated['email']) : null,
                'company' => isset($validated['company']) ? trim($validated['company']) : null,
                'address' => isset($validated['address']) ? trim($validated['address']) : null,
                'visit_type' => $validated['visit_type'],
                'purpose' => trim($validated['purpose']),
                'to_see_user_id' => $validated['to_see_user_id'],
                'checked_in_by' => Auth::id(),
                'check_in_time' => now(),
                'status' => 'waiting',
                'visitor_tag_number' => $tag->tag_number, // Use selected tag number
                'live_image_path' => $photoPath,
                'notes' => isset($validated['notes']) ? trim($validated['notes']) : null,
            ]);

            // Update tag status to issued
            $tag->update([
                'status' => 'issued',
                'current_visitor_id' => $visitor->id,
                'last_visitor_id' => $visitor->id,
                'last_issued_at' => now(),
                'usage_count' => $tag->usage_count + 1,
                'updated_by' => Auth::id()
            ]);

            // Create tag log
            TagLog::create([
                'tag_id' => $tag->id,
                'user_id' => Auth::id(),
                'action' => 'issued',
                'details' => [
                    'visitor_id' => $visitor->id,
                    'visitor_code' => $visitorCode,
                    'visitor_name' => $visitor->full_name
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            // Create visitor log
            VisitorLog::create([
                'visitor_id' => $visitor->id,
                'user_id' => Auth::id(),
                'action' => 'check_in',
                'new_status' => 'waiting',
                'details' => [
                    'visitor_code' => $visitorCode,
                    'tag_number' => $tag->tag_number,
                    'tag_id' => $tag->id,
                    'time' => now()->format('Y-m-d H:i:s')
                ]
            ]);

            DB::commit();

            Log::info('Visitor checked in successfully', [
                'visitor_id' => $visitor->id,
                'visitor_code' => $visitorCode,
                'tag_number' => $tag->tag_number
            ]);

            return redirect()
                ->route('receptionist.dashboard')
                ->with('success', "✓ Visitor checked in successfully!")
                ->with('visitor_name', $visitor->full_name)
                ->with('tag_number', $tag->tag_number);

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
                ->with('error', 'Check-in failed: ' . $e->getMessage());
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
     * Save photo from base64 - Direct to public folder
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

            // Create directory structure
            $year = date('Y');
            $month = date('m');
            $day = date('d');
            
            // Base directory
            $baseDir = public_path('visitor_photos');
            
            // Ensure base directory exists
            if (!file_exists($baseDir)) {
                mkdir($baseDir, 0755, true);
            }
            
            // Year directory
            $yearDir = $baseDir . '/' . $year;
            if (!file_exists($yearDir)) {
                mkdir($yearDir, 0755, true);
            }
            
            // Month directory
            $monthDir = $yearDir . '/' . $month;
            if (!file_exists($monthDir)) {
                mkdir($monthDir, 0755, true);
            }
            
            // Day directory
            $dayDir = $monthDir . '/' . $day;
            if (!file_exists($dayDir)) {
                mkdir($dayDir, 0755, true);
            }

            // Generate filename
            $filename = $visitorCode . '_' . time() . '.jpg';
            $filePath = $dayDir . '/' . $filename;
            
            // Relative path for database
            $relativePath = 'visitor_photos/' . $year . '/' . $month . '/' . $day . '/' . $filename;

            // Save the file
            file_put_contents($filePath, $imageData);

            // Return the relative path
            return $relativePath;

        } catch (\Exception $e) {
            Log::error('Photo save failed', ['error' => $e->getMessage()]);
            throw $e;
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
}