<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        // If user is already logged in, redirect based on role
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('admin.login.index');
    }

    /**
     * Handle login attempt
     */
    public function login(Request $request)
    {
        // Validate incoming credentials
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember', false);

        // Attempt to authenticate the user
        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Only allow login from this page if user is admin
            if ($user->role !== 'admin') {
                // Immediately log out non-admin users
                Auth::logout();

                // Handle AJAX / JSON requests (your form uses AJAX)
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Access denied. Only administrators can log in from this page.'
                    ], 403);
                }

                // Handle regular form submission
                return back()
                    ->withErrors(['email' => 'This login page is only for administrators. Normal users are not allowed.'])
                    ->withInput();
            }

            // Admin user → continue with successful login
            $request->session()->regenerate();

            $redirectTo = $this->redirectBasedOnRole($user);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success'  => true,
                    'message'  => 'Login successful',
                    'redirect' => $redirectTo->getTargetUrl()
                ]);
            }

            return $redirectTo;
        }

        // Invalid credentials
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], 422);
        }

        return back()
            ->withErrors(['email' => 'The provided credentials do not match our records.'])
            ->onlyInput('email');
    }

    /**
     * Redirect user based on their role
     */
    protected function redirectBasedOnRole($user)
    {
        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('home'));
    }

    /**
     * Logout the user
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

       return redirect()->route('admin.admin.root');
    }
}