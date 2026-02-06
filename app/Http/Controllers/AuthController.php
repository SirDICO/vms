<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Validation\ValidationException;
use Spatie\Activitylog\Models\Activity;

class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        // If user is already logged in, redirect to appropriate dashboard
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }
        
        return view('auth.login');
    }
    
    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        // Throttle login attempts
        $this->checkTooManyFailedAttempts($request);
        
        // Validate login credentials
        $validator = Validator::make($request->all(), [
            'email' => 'required|string',
            'password' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }
        
        // Check if user exists by email or staff_id
        $user = User::where('email', $request->email)
            ->orWhere('staff_id', $request->email)
            ->first();
        
        // Check if user exists and is active
        if (!$user) {
            $this->incrementLoginAttempts($request);
            return $this->sendFailedLoginResponse($request);
        }
        
        // Check if user account is active
        if (!$user->is_active) {
            return redirect()->back()
                ->withInput($request->except('password'))
                ->withErrors(['email' => 'Your account has been deactivated. Please contact administrator.']);
        }
        
        // Attempt to authenticate user
        $credentials = [
            'email' => $user->email,
            'password' => $request->password
        ];
        
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Clear login attempts
            RateLimiter::clear($this->throttleKey($request));
            
            // Update last login time
            $user->update([
                'last_login_at' => Carbon::now(),
                'last_login_ip' => $request->ip()
            ]);
            
            // Log the login activity
            activity()
                ->causedBy($user)
                ->withProperties(['ip' => $request->ip()])
                ->log('logged_in');
            
            // Regenerate session ID for security
            $request->session()->regenerate();
            
            // Redirect to appropriate dashboard
            return $this->redirectToDashboard();
        }
        
        // Increment failed login attempts
        $this->incrementLoginAttempts($request);
        
        return $this->sendFailedLoginResponse($request);
    }
    
    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        // Log logout activity
        if (Auth::check()) {
            activity()
                ->causedBy(Auth::user())
                ->withProperties(['ip' => $request->ip()])
                ->log('logged_out');
        }
        
        // Logout user
        Auth::logout();
        
        // Invalidate session
        $request->session()->invalidate();
        
        // Regenerate CSRF token
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'You have been logged out successfully.');
    }
    
    /**
     * Redirect to appropriate dashboard based on user type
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
     * Show password reset request form
     */
    public function showPasswordResetForm()
    {
        return view('auth.forgot-password');
    }
    
    /**
     * Handle password reset request
     */
    public function sendPasswordResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return redirect()->back()
                ->withErrors(['email' => 'No account found with this email address.'])
                ->withInput();
        }
        
        if (!$user->is_active) {
            return redirect()->back()
                ->withErrors(['email' => 'Account is deactivated. Contact administrator.'])
                ->withInput();
        }
        
        // Generate reset token (simplified - you should implement email sending)
        $token = Str::random(60);
        
        // Store token in database (you should create password_resets table)
        // DB::table('password_resets')->updateOrInsert(
        //     ['email' => $user->email],
        //     ['token' => Hash::make($token), 'created_at' => now()]
        // );
        
        // TODO: Send reset email with token
        
        // For now, show token in development
        if (app()->environment('local')) {
            Session::flash('reset_token', $token);
        }
        
        return redirect()->back()
            ->with('success', 'Password reset link has been sent to your email.');
    }
    
    /**
     * Show password reset form with token
     */
    public function showResetPasswordForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }
    
    /**
     * Handle password reset
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);
        
        // Verify token (you should implement proper token verification)
        // $resetRecord = DB::table('password_resets')
        //     ->where('email', $request->email)
        //     ->first();
        
        // if (!$resetRecord || !Hash::check($request->token, $resetRecord->token)) {
        //     return redirect()->back()
        //         ->withErrors(['token' => 'Invalid or expired reset token.'])
        //         ->withInput();
        // }
        
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return redirect()->back()
                ->withErrors(['email' => 'No account found with this email.'])
                ->withInput();
        }
        
        // Update password
        $user->update([
            'password' => Hash::make($request->password)
        ]);
        
        // Delete used reset token
        // DB::table('password_resets')->where('email', $request->email)->delete();
        
        // Log password reset activity
        activity()
            ->causedBy($user)
            ->withProperties(['ip' => $request->ip()])
            ->log('password_reset');
        
        return redirect()->route('login')
            ->with('success', 'Password has been reset successfully. You can now login with your new password.');
    }
    
    /**
     * Show user profile
     */
    public function showProfile()
    {
        $user = Auth::user();
        $recentLogins = Activity::where('causer_id', $user->id)
            ->where('log_name', 'login')
            ->latest()
            ->take(5)
            ->get();
            
        return view('profile', compact('user', 'recentLogins'));
    }
    
    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'current_password' => 'required_with:password|current_password',
            'password' => 'nullable|confirmed|min:4',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ];
        
        // Update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }
        
        $user->update($updateData);
        
        // Log profile update activity
        activity()
            ->causedBy($user)
            ->withProperties([
                'ip' => $request->ip(),
                'changes' => $updateData
            ])
            ->log('profile_updated');
        
        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
    
    /**
     * Check if too many failed login attempts
     */
    protected function checkTooManyFailedAttempts(Request $request)
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }
        
        event(new Lockout($request));
        
        $seconds = RateLimiter::availableIn($this->throttleKey($request));
        
        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }
    
    /**
     * Increment login attempts
     */
    protected function incrementLoginAttempts(Request $request)
    {
        RateLimiter::hit($this->throttleKey($request), 60 * 15); // 15 minutes lockout
    }
    
    /**
     * Get throttle key for rate limiting
     */
    protected function throttleKey(Request $request)
    {
        return Str::lower($request->input('email')) . '|' . $request->ip();
    }
    
    /**
     * Send failed login response
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        $attempts = RateLimiter::attempts($this->throttleKey($request));
        $remaining = 5 - $attempts;
        
        $errors = ['email' => 'Invalid credentials.'];
        
        if ($remaining > 0) {
            $errors['email'] .= " You have {$remaining} attempt(s) remaining.";
        }
        
        throw ValidationException::withMessages($errors);
    }
}