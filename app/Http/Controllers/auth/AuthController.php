<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
     public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        try {
            $request->validate([
                'first_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
                'last_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            event(new Registered($user));

            return redirect()->back()->with('success', 'Registration successful! Please check your email to verify your account.');

        } catch (\Exception $e) {
           
            return redirect()->back()->with('error', "Registration failed: " . $e->getMessage());

        }
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ]);

            if (Auth::attempt($credentials, $request->boolean('remember'))) {
                $request->session()->regenerate();

                if (!Auth::user()->hasVerifiedEmail()) {
                    //Auth::logout();
                    return redirect()->route('verification.notice')->with('error', 'You must verify your email before logging in.');

                }

                // Log login activity
                ActivityLog::logActivity(Auth::id(), 'login');

                return redirect()->route('dashboard')->with('success', 'Login successful!');

            }

            return redirect()->back()->with('error', 'The provided credentials do not match our records.');

        } catch (\Exception $e) {
           
            return redirect()->back()->with('error', 'Login failed: ' . $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        try {
            // Log logout activity before logout
            ActivityLog::logActivity(Auth::id(), 'logout');
            
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/')->with('message', 'You have been logged out successfully.');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Logout failed: ' . $e->getMessage());
        }
    }
}
