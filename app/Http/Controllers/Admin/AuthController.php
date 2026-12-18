<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\AdminResetPasswordLink;
use Hash;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    //Index function
    public function index()
    {
        return view('admin.auth.index');
    }

    // Forgot password form
    public function forgot()
    {
        return view('admin.auth.forgot');
    }

    // Send reset link
    public function forgotsubmit(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::with('role')
            ->where('email', $request->email)
            ->first();

        if (!$user) {
            return back()->with('error', 'No account found with this email.');
        }

        if (!$user->role || strtolower($user->role->name) !== 'admin') {
            return back()->with('error', 'You are not authorized to reset the admin password.');
        }

        $token = Password::getRepository()->create($user);

        $resetUrl = route('admin.password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        $notification = new AdminResetPasswordLink($resetUrl, $user->email);

        // Send the reset link separately to the registered user and to the info mailbox.
        Notification::route('mail', $user->email)->notify($notification);
        Notification::route('mail', config('constants.EMAIL.contact'))->notify($notification);

        return back()->with('success', 'Password reset link has been sent to your email.');
    }

    // Reset password form
    public function resetpassword(Request $request, string $token)
    {
        return view('admin.auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    // Update password
    public function resetpasswordsubmit(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();

                $user->setRememberToken(Str::random(60));

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('admin.login.index')->with('success', __($status))
            : back()->withInput($request->only('email'))->with('error', __($status));
    }


    // Login Submit Function
    public function submit(Request $req, $guard)
{
    try {
        $req->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:8'
        ]);

        $user = User::withTrashed()
            ->with('role')
            ->where('email', $req->email)
            ->first();

        if (!$user) {
            return back()->with('error', 'No account found with this email.');
        }

        if ($user->trashed()) {
            return back()->with('error', 'Your account has been deleted. Contact support.');
        }

        if (!$user->is_active) {
            return back()->with('error', 'Your account is deactivated. Contact admin.');
        }

        /*
        |--------------------------------------------------------------------------
        | Check User Role Before Login
        |--------------------------------------------------------------------------
        */

        if ($guard === 'admin') {
            if (!$user->role || strtolower($user->role->name) !== 'admin') {
                return back()->with(
                    'error',
                    'You are not authorized to access the admin panel.'
                );
            }
        }

        // Attempt login with the appropriate guard
        if (!Auth::guard($guard)->attempt([
            'email'    => $req->email,
            'password' => $req->password,
        ], $req->filled('remember'))) {
            return back()->with('error', 'Incorrect password. Please try again.');
        }

        // Regenerate session for security
        $req->session()->regenerate();

        return redirect()
            ->route(
                $guard === 'admin'
                    ? 'admin.dashboard.index'
                    : 'user.dashboard.index'
            )
            ->with('success', 'Welcome back, ' . $user->name . '!');

    } catch (\Throwable $e) {
        Log::error('Login Error: ' . $e->getMessage());

        return back()->with(
            'error',
            'Unexpected error occurred. Please try again later.'
        );
    }
}
    // public function submit(Request $req, $guard)
    // {

    //     // dd($req,$guard);
    //     try {
    //         $req->validate([
    //             'email'    => 'required|email',
    //             'password' => 'required|string|min:8'
    //         ]);

    //         // dd(Hash::make($req->password));
    //         $user = User::withTrashed()->with('role')->where('email', $req->email)->first();

    //         if (!$user) {
    //             return back()->with('error', 'No account found with this email.');
    //         }
    //         if ($user->trashed()) {
    //             return back()->with('error', 'Your account has been deleted. Contact support.');
    //         }
    //         if (!$user->is_active) {
    //             return back()->with('error', 'Your account is deactivated. Contact admin.');
    //         }

    //         // Attempt login with the appropriate guard
    //         if (!Auth::guard($guard)->attempt([
    //             'email' => $req->email,
    //             'password' => $req->password,
    //         ], $req->filled('remember'))) {
    //             return back()->with('error', 'Incorrect password. Please try again.');
    //         }



    //         // Regenerate session for security
    //         $req->session()->regenerate();

    //         return redirect()->route($guard === 'admin' ? 'admin.dashboard.index' : 'user.dashboard.index')
    //             ->with('success', 'Welcome back, ' . $user->name . '!');
    //     } catch (\Throwable $e) {
    //         Log::error('Login Error: ' . $e->getMessage());
    //         return back()->with('error', 'Unexpected error occurred. Please try again later.');
    //     }
    // }

    // Logout Function
    public function logout(Request $request)
{
    try {

        Auth::guard('admin')->logout();

        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login.index')
            ->with(
                'success',
                'Logged out successfully.'
            );

    } catch (\Throwable $e) {

        Log::error('Admin Logout Error: ' . $e->getMessage());

        return redirect()
            ->back()
            ->with(
                'error',
                'Logout failed. Try again.'
            );
    }
}
}
