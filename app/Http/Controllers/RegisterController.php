<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Spatie\Activitylog\Models\Activity;

class RegisterController extends Controller
{
    /**
     * Show registration form
     * Allows:
     * 1. First user (when no users exist)
     * 2. Authenticated admins
     * 3. Local development environment
     */
    public function showRegistrationForm()
    {
        $userCount = User::count();
        
        // Allow registration if:
        // 1. No users exist (first-time setup)
        // 2. User is authenticated and is admin
        // 3. We're in local development
        if ($userCount === 0) {
            // First user registration - show all roles including admin
            return view('auth.register', ['is_first_user' => true]);
        }
        
        if (Auth::check()) {
            if (!Auth::user()->isAdmin()) {
                abort(403, 'Unauthorized access. Only administrators can register new users.');
            }
            return view('auth.register', ['is_admin' => true]);
        }
        
        // If not logged in and not first user, redirect to login
        if (!app()->environment('local')) {
            return redirect()->route('login')
                ->with('warning', 'Please login as administrator to register new users.');
        }
        
        // Local development only
        return view('auth.register', ['is_local_dev' => true]);
    }
    
    /**
     * Handle user registration
     */
    public function register(Request $request)
    {
        $userCount = User::count();
        $isFirstUser = $userCount === 0;
        
        // Validate access
        if (!$isFirstUser) {
            if (!Auth::check()) {
                if (!app()->environment('local')) {
                    abort(403, 'Unauthorized access.');
                }
            } else if (!Auth::user()->isAdmin() && !app()->environment('local')) {
                abort(403, 'Unauthorized access.');
            }
        }
        
        // Validate registration data
        $validator = $this->validator($request->all(), $isFirstUser);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }
        
        // Create new user
        $user = $this->create($request->all(), $isFirstUser);
        
        // Log registration activity
        if (Auth::check()) {
            activity()
                ->causedBy(Auth::user())
                ->performedOn($user)
                ->withProperties([
                    'ip' => $request->ip(),
                    'user_type' => $request->user_type,
                    'department' => $request->department
                ])
                ->log('user_registered_by_admin');
        } else {
            activity()
                ->performedOn($user)
                ->withProperties([
                    'ip' => $request->ip(),
                    'user_type' => $request->user_type,
                    'is_first_user' => $isFirstUser
                ])
                ->log('user_self_registered');
        }
        
        // Auto-login for first user
        if ($isFirstUser) {
            Auth::login($user);
            
            // Send welcome email (you can implement this)
            // $this->sendWelcomeEmail($user, $request->password);
            
            return redirect()->route('admin.dashboard')
                ->with('success', 'First administrator account created successfully! You are now logged in.');
        }
        
        // For admin-created users in production
        if (Auth::check() && Auth::user()->isAdmin()) {
            // Send credentials email (you can implement this)
            // $this->sendCredentialsEmail($user, $request->password);
            
            return redirect()->route('admin.users.index')
                ->with('success', 'User registered successfully. ' . $this->getRegistrationMessage($user));
        }
        
        // For local development self-registration
        if (app()->environment('local')) {
            Auth::login($user);
            return $this->redirectToDashboard()
                ->with('success', 'Account created successfully! You are now logged in.');
        }
        
        return redirect()->route('login')
            ->with('success', 'Registration successful. Please login with your credentials.');
    }
    
    /**
     * Get a validator for an incoming registration request.
     */
    protected function validator(array $data, $isFirstUser = false)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'staff_id' => ['required', 'string', 'max:50', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()],
            'phone' => ['nullable', 'string', 'max:20'],
            'department' => ['nullable', 'string', 'max:100'],
            'rank' => ['nullable', 'string', 'max:50'],
            'is_active' => ['boolean'],
        ];
        
        // For first user, automatically set as admin
        if ($isFirstUser) {
            $rules['user_type'] = ['sometimes', 'string', 'in:admin'];
        } else {
            // Determine who can set admin role
            if (Auth::check() && Auth::user()->isAdmin()) {
                $rules['user_type'] = ['required', 'string', 'in:admin,receptionist,office_holder'];
            } else if (app()->environment('local')) {
                // Local development allows all roles
                $rules['user_type'] = ['required', 'string', 'in:admin,receptionist,office_holder'];
            } else {
                // Non-admin users can only register non-admin roles
                $rules['user_type'] = ['required', 'string', 'in:receptionist,office_holder'];
            }
        }
        
        return Validator::make($data, $rules, [
            'staff_id.unique' => 'This staff ID is already registered.',
            'email.unique' => 'This email address is already registered.',
            'password.confirmed' => 'Password confirmation does not match.',
            'user_type.in' => 'Please select a valid user role.',
        ]);
    }
    
    /**
     * Create a new user instance after valid registration.
     */
    protected function create(array $data, $isFirstUser = false)
    {
        // Force admin role for first user
        if ($isFirstUser) {
            $data['user_type'] = 'admin';
            $data['is_active'] = true;
        }
        
        return User::create([
            'name' => $data['name'],
            'staff_id' => $data['staff_id'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'user_type' => $data['user_type'],
            'department' => $data['department'] ?? null,
            'phone' => $data['phone'] ?? null,
            'rank' => $data['rank'] ?? null,
            'appointment' => $data['appointment'] ?? null,
            'office_phone_number' => $data['office_phone_number'] ?? null,
            'is_active' => $data['is_active'] ?? true,
            'email_verified_at' => now(), // Auto-verify for simplicity
        ]);
    }
    
    /**
     * Redirect to appropriate dashboard
     */
    protected function redirectToDashboard()
    {
        $user = Auth::user();
        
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
     * Show user listing (admin only)
     */
    public function index(Request $request)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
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
                    $query->where('is_active', true);
                    break;
                case 'inactive':
                    $query->where('is_active', false);
                    break;
                case 'deleted':
                    $query->onlyTrashed();
                    break;
            }
        }
        
        $users = $query->paginate(20)->withQueryString();
        
        $userTypes = User::distinct()->pluck('user_type');
        $departments = User::distinct()->pluck('department');
        
        return view('admin.users.index', compact('users', 'userTypes', 'departments'));
    }
    
    /**
     * Show user edit form (admin only)
     */
    public function edit($id)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        $user = User::withTrashed()->findOrFail($id);
        
        return view('admin.users.edit', compact('user'));
    }
    
    /**
     * Update user (admin only)
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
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
     * Delete user (soft delete - admin only)
     */
    public function destroy($id)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        $user = User::findOrFail($id);
        
        // Prevent self-deletion
        if ($user->id === Auth::id()) {
            return redirect()->back()
                ->with('error', 'You cannot delete your own account.');
        }
        
        $user->delete();
        
        // Log deletion activity
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['ip' => request()->ip()])
            ->log('user_deleted');
        
        return redirect()->back()
            ->with('success', 'User has been deactivated.');
    }
    
    /**
     * Restore deleted user (admin only)
     */
    public function restore($id)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();
        
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['ip' => request()->ip()])
            ->log('user_restored');
        
        return redirect()->back()
            ->with('success', 'User has been restored.');
    }
    
    /**
     * Force delete user (admin only)
     */
    public function forceDelete($id)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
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
            ->with('success', 'User has been permanently deleted.');
    }
    
    /**
     * Reset user password (admin only)
     */
    public function resetPassword(Request $request, $id)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        $validator = Validator::make($request->all(), [
            'password' => ['required', 'confirmed', Password::min(8)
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
        
        $user = User::withTrashed()->findOrFail($id);
        
        $user->update([
            'password' => Hash::make($request->password)
        ]);
        
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['ip' => $request->ip()])
            ->log('password_reset_by_admin');
        
        // TODO: Send email notification to user
        
        return redirect()->back()
            ->with('success', 'Password has been reset successfully.');
    }
    
    /**
     * Toggle user active status (admin only)
     */
    public function toggleStatus($id)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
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
     * Quick register for receptionists (admin only)
     * Simplified form for bulk registration
     */
    public function quickRegister(Request $request)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'staff_id' => ['required', 'string', 'max:50', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'user_type' => ['required', 'string', 'in:receptionist,office_holder'],
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        // Generate random password
        $password = Str::random(12);
        
        $user = User::create([
            'name' => $request->name,
            'staff_id' => $request->staff_id,
            'email' => $request->email,
            'password' => Hash::make($password),
            'user_type' => $request->user_type,
            'is_active' => true,
        ]);
        
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties([
                'ip' => $request->ip(),
                'quick_register' => true
            ])
            ->log('user_quick_registered');
        
        // TODO: Send email with credentials
        
        return response()->json([
            'success' => true,
            'message' => 'User registered successfully.',
            'user' => $user,
            'password' => $password // Only for immediate display
        ]);
    }
}