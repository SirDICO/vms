<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Visitor; // Add this import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;

class UserController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index(Request $request)
    {
        $query = User::withTrashed()->latest();
        
        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('staff_id', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }
        
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'active':
                    $query->where('is_active', true)->whereNull('deleted_at');
                    break;
                case 'inactive':
                    $query->where('is_active', false)->whereNull('deleted_at');
                    break;
                case 'deleted':
                    $query->onlyTrashed();
                    break;
            }
        }
        
        $users = $query->paginate(20)->withQueryString();
        
        $userTypes = User::distinct()->whereNotNull('user_type')->pluck('user_type');
        $departments = User::distinct()->whereNotNull('department')->pluck('department');
        
        return view('admin.users.index', compact('users', 'userTypes', 'departments'));
    }
    
    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        return view('admin.users.create');
    }
    
    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'staff_id' => ['required', 'string', 'max:50', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(4)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()],
            'user_type' => ['required', 'string', 'in:admin,receptionist,office_holder'],
            'department' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'rank' => ['nullable', 'string', 'max:50'],
            'appointment' => ['nullable', 'string', 'max:100'],
            'office_phone_number' => ['nullable', 'string', 'max:20'],
            'is_active' => ['boolean'],
        ], [
            'staff_id.unique' => 'This staff ID is already registered.',
            'email.unique' => 'This email address is already registered.',
            'password.confirmed' => 'Password confirmation does not match.',
            'user_type.in' => 'Please select a valid user role.',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }
        
        // Create the user with all fields from the User model
        $user = User::create([
            'name' => $request->name,
            'staff_id' => $request->staff_id,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_type' => $request->user_type,
            'department' => $request->department ?? null,
            'phone' => $request->phone ?? null,
            'rank' => $request->rank ?? null,
            'appointment' => $request->appointment ?? null,
            'office_phone_number' => $request->office_phone_number ?? null,
            'is_active' => $request->boolean('is_active'),
            'email_verified_at' => now(),
        ]);
        
        // Log registration activity
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties([
                'ip' => $request->ip(),
                'user_type' => $request->user_type,
                'department' => $request->department
            ])
            ->log('user_registered_by_admin');
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User registered successfully. ' . $this->getRegistrationMessage($user));
    }
    
    /**
     * Generate registration success message
     */
    protected function getRegistrationMessage(User $user)
    {
        $messages = [
            'admin' => "Administrator account has been created successfully.",
            'receptionist' => "Receptionist account created. They can now access the front desk system.",
            'office_holder' => "Office holder account created. They can now receive visitors and manage appointments.",
        ];
        
        return $messages[$user->user_type] ?? "User account created successfully.";
    }
    
    /**
     * Display the specified user
     */
    public function show($id)
    {
        $user = User::withTrashed()->with(['visitorsToSee', 'checkedInVisitors', 'checkedOutVisitors'])
            ->findOrFail($id);
        
        $recentActivity = Activity::where('causer_id', $id)
            ->orWhere(function($query) use ($id) {
                $query->where('subject_id', $id)
                      ->where('subject_type', User::class);
            })
            ->latest()
            ->limit(10)
            ->get();
        
        return view('admin.users.show', compact('user', 'recentActivity'));
    }
    
    /**
     * Show the form for editing the specified user
     */
    public function edit($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        
        return view('admin.users.edit', compact('user'));
    }
    
    /**
     * Update the specified user
     */
    public function update(Request $request, $id)
    {
        $user = User::withTrashed()->findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'staff_id' => ['required', 'string', 'max:50', 'unique:users,staff_id,' . $user->id],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'user_type' => ['required', 'string', 'in:admin,receptionist,office_holder'],
            'department' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'rank' => ['nullable', 'string', 'max:50'],
            'appointment' => ['nullable', 'string', 'max:100'],
            'office_phone_number' => ['nullable', 'string', 'max:20'],
            'is_active' => ['boolean'],
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $oldData = $user->toArray();
        
        $user->update([
            'name' => $request->name,
            'staff_id' => $request->staff_id,
            'email' => $request->email,
            'user_type' => $request->user_type,
            'department' => $request->department,
            'phone' => $request->phone,
            'rank' => $request->rank,
            'appointment' => $request->appointment,
            'office_phone_number' => $request->office_phone_number,
            'is_active' => $request->boolean('is_active'),
        ]);
        
        // Log user update activity
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties([
                'ip' => $request->ip(),
                'old_data' => $oldData,
                'new_data' => $user->toArray()
            ])
            ->log('user_updated');
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }
    
    /**
     * Remove the specified user (soft delete)
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent self-deletion
        if ($user->id === Auth::id()) {
            return redirect()->back()
                ->with('error', 'You cannot delete your own account.');
        }
        
        $userName = $user->name;
        $user->delete();
        
        // Log deletion activity
        activity()
            ->causedBy(Auth::user())
            ->withProperties(['ip' => request()->ip()])
            ->log('user_deleted');
        
        return redirect()->back()
            ->with('success', "User '{$userName}' has been deactivated.");
    }
    
    /**
     * Restore a deleted user
     */
    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $userName = $user->name;
        $user->restore();
        
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['ip' => request()->ip()])
            ->log('user_restored');
        
        return redirect()->back()
            ->with('success', "User '{$userName}' has been restored.");
    }
    
    /**
     * Permanently delete a user
     */
    public function forceDelete($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        
        // Prevent self-deletion
        if ($user->id === Auth::id()) {
            return redirect()->back()
                ->with('error', 'You cannot delete your own account.');
        }
        
        $userName = $user->name;
        $user->forceDelete();
        
        activity()
            ->causedBy(Auth::user())
            ->withProperties([
                'ip' => request()->ip(),
                'deleted_user' => $userName
            ])
            ->log('user_permanently_deleted');
        
        return redirect()->back()
            ->with('success', "User '{$userName}' has been permanently deleted.");
    }
    
    /**
     * Show password reset form
     */
    public function showResetPassword($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        
        return view('admin.users.reset-password', compact('user'));
    }
    
    /**
     * Reset user password
     */
    public function resetPassword(Request $request, $id)
    {
        $user = User::withTrashed()->findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'password' => ['required', 'confirmed', Password::min(4)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()],
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $user->update([
            'password' => Hash::make($request->password)
        ]);
        
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['ip' => $request->ip()])
            ->log('password_reset_by_admin');
        
        return redirect()->route('admin.users.show', $user->id)
            ->with('success', 'Password has been reset successfully.');
    }
    
    /**
     * Toggle user active status
     */
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent self-deactivation
        if ($user->id === Auth::id()) {
            return redirect()->back()
                ->with('error', 'You cannot deactivate your own account.');
        }
        
        $user->update([
            'is_active' => !$user->is_active
        ]);
        
        $status = $user->is_active ? 'activated' : 'deactivated';
        
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties([
                'ip' => request()->ip(),
                'new_status' => $status
            ])
            ->log('user_status_changed');
        
        return redirect()->back()
            ->with('success', "User has been {$status}.");
    }
    
    /**
     * Export users to CSV
     */
    public function export(Request $request)
    {
        $query = User::withTrashed()->latest();
        
        // Apply filters same as index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('staff_id', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }
        
        $users = $query->get();
        
        $fileName = 'users-export-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];
        
        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'ID',
                'Staff ID',
                'Name',
                'Email',
                'User Type',
                'Department',
                'Rank',
                'Appointment',
                'Phone',
                'Office Phone',
                'Status',
                'Last Login',
                'Created At'
            ]);
            
            // Add data rows
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->staff_id,
                    $user->name,
                    $user->email,
                    ucfirst($user->user_type),
                    $user->department,
                    $user->rank,
                    $user->appointment,
                    $user->phone,
                    $user->office_phone_number,
                    $user->is_active ? 'Active' : 'Inactive',
                    $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i:s') : 'Never',
                    $user->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        activity()
            ->causedBy(Auth::user())
            ->withProperties(['export_type' => 'users_csv'])
            ->log('users_exported');
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Bulk user registration from CSV
     */
    public function bulkImport(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);
        
        $file = $request->file('csv_file');
        $path = $file->getRealPath();
        
        $successCount = 0;
        $errorCount = 0;
        $errors = [];
        
        if (($handle = fopen($path, 'r')) !== false) {
            // Skip header row
            fgetcsv($handle);
            
            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                try {
                    $name = $data[0] ?? null;
                    $staff_id = $data[1] ?? null;
                    $email = $data[2] ?? null;
                    $password = $data[3] ?? Str::random(12);
                    $user_type = $data[4] ?? 'office_holder';
                    $department = $data[5] ?? null;
                    $phone = $data[6] ?? null;
                    $rank = $data[7] ?? null;
                    $appointment = $data[8] ?? null;
                    $office_phone_number = $data[9] ?? null;
                    $is_active = isset($data[10]) ? (bool)$data[10] : true;
                    
                    // Validate required fields
                    if (empty($name) || empty($staff_id) || empty($email)) {
                        $errorCount++;
                        $errors[] = "Row skipped: Missing required fields for staff ID: {$staff_id}";
                        continue;
                    }
                    
                    // Check for existing user
                    if (User::where('staff_id', $staff_id)->exists()) {
                        $errorCount++;
                        $errors[] = "Row skipped: Staff ID {$staff_id} already exists";
                        continue;
                    }
                    
                    if (User::where('email', $email)->exists()) {
                        $errorCount++;
                        $errors[] = "Row skipped: Email {$email} already exists";
                        continue;
                    }
                    
                    // Create user
                    User::create([
                        'name' => $name,
                        'staff_id' => $staff_id,
                        'email' => $email,
                        'password' => Hash::make($password),
                        'user_type' => in_array($user_type, ['admin', 'receptionist', 'office_holder']) ? $user_type : 'office_holder',
                        'department' => $department,
                        'phone' => $phone,
                        'rank' => $rank,
                        'appointment' => $appointment,
                        'office_phone_number' => $office_phone_number,
                        'is_active' => $is_active,
                        'email_verified_at' => now(),
                    ]);
                    
                    $successCount++;
                    
                } catch (\Exception $e) {
                    $errorCount++;
                    $errors[] = "Error processing row: " . $e->getMessage();
                }
            }
            
            fclose($handle);
        }
        
        activity()
            ->causedBy(Auth::user())
            ->withProperties([
                'success_count' => $successCount,
                'error_count' => $errorCount
            ])
            ->log('bulk_user_import');
        
        $message = "Bulk import completed. Successfully imported {$successCount} users.";
        if ($errorCount > 0) {
            $message .= " Failed to import {$errorCount} users.";
            
            // Store errors in session for display
            session()->flash('import_errors', array_slice($errors, 0, 10)); // Show first 10 errors
            if (count($errors) > 10) {
                session()->flash('import_warning', '... and ' . (count($errors) - 10) . ' more errors.');
            }
        }
        
        return redirect()->route('admin.users.index')
            ->with('success', $message);
    }
    
    /**
     * Show visitors for a specific office holder
     */
    public function showVisitors($id, Request $request)
    {
        $user = User::withTrashed()->findOrFail($id);
        
        // Ensure user is an office holder
        if ($user->user_type !== 'office_holder') {
            abort(404, 'This user is not an office holder.');
        }
        
        // Query visitors assigned to this office holder
        // Use the correct relationship - toSeeUser instead of checkedInBy
        $query = Visitor::where('to_see_user_id', $user->id)
            ->with(['toSeeUser']) // Load the office holder relationship
            ->latest();
        
        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('date')) {
            $query->whereDate('check_in_time', $request->date);
        }
        
        $visitors = $query->paginate(20)->withQueryString();
        
        return view('admin.users.visitors', compact('user', 'visitors'));
    }
}