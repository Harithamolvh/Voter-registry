<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\VoterController;
use App\Http\Controllers\DashboardController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication routes - TEMPORARILY REMOVE THROTTLE FOR TESTING
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']); // No throttle for now

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Email Verification Routes
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        Log::info('Verification notice accessed', ['user' => auth()->user()->email]);
        
        if (auth()->user()->hasVerifiedEmail()) {
            Log::info('User already verified, redirecting to dashboard');
            return redirect()->route('dashboard');
        }
        
        Log::info('Showing verification page');
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        Log::info('Email verification link clicked');
        
        $request->fulfill();
        
        Log::info('Email verification fulfilled, redirecting to dashboard');
        return redirect(route('dashboard'))->with('success', 'Email verified successfully!');
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard')->with('info', 'Email already verified.');
        }
        
        // Check if the method exists (user implements MustVerifyEmail)
        if (method_exists($request->user(), 'sendEmailVerificationNotification')) {
            $request->user()->sendEmailVerificationNotification();
            return back()->with('success', 'Verification link sent to your email!');
        }
        
        return back()->with('error', 'Email verification is not configured properly.');
    })->middleware('throttle:6,1')->name('verification.send');
});

// Protected routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');

    Route::resource('voters', VoterController::class)->parameters([
        'voters' => 'voter:slug'
    ]);

    Route::post('/voters/{voter:slug}/toggle-attendance', [VoterController::class, 'toggleAttendance'])
        ->name('voters.toggle-attendance');
   
    Route::get('/voters-export', [VoterController::class, 'export'])
        ->name('voters.export');
       
    Route::get('/reports', [VoterController::class, 'index'])->name('reports.index');
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});