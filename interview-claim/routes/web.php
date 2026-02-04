<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClaimController;

use App\Http\Controllers\Candidate\DashboardController;
use App\Http\Controllers\Candidate\PayoutController;

use App\Http\Controllers\HR\HrRegisterController;
use App\Http\Controllers\HR\JobPostController;
use App\Http\Controllers\HR\InterviewController;

use App\Http\Controllers\Admin\HrApprovalController;

/* -----------------------------
   Public
----------------------------- */

// Home: guest -> login, auth -> role based redirect
Route::get('/', function () {
    if (!Auth::check()) return redirect('/login');

    $role = Auth::user()->role;

    if ($role === 'admin') return redirect('/admin');
    if ($role === 'hr') return redirect('/hr/jobs');

    return redirect('/candidate');
});

// Claim link public (gate)
Route::get('/claim/{token}', [ClaimController::class, 'gate'])->name('claim.gate');

// Actual claim page (must be logged in)
Route::get('/claim/{token}/view', [ClaimController::class, 'show'])
    ->middleware('auth')
    ->name('claim.show');

// HR register (guest only)
Route::get('/hr/register', [HrRegisterController::class, 'create'])->middleware('guest');
Route::post('/hr/register', [HrRegisterController::class, 'store'])->middleware('guest');

/* -----------------------------
   Authenticated
----------------------------- */
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Candidate-only actions
    Route::middleware(['can:candidate'])->group(function () {
        Route::get('/candidate', [DashboardController::class, 'index'])->name('candidate.dashboard');
        Route::post('/candidate/payout', [PayoutController::class, 'store'])->name('candidate.payout');

        Route::post('/claim/{token}/attach', [ClaimController::class, 'attach'])->name('claim.attach');
        Route::post('/interview/{id}/present', [ClaimController::class, 'present'])->name('interview.present');
    });

    // HR (only approved)
    Route::middleware(['can:hr', 'hr.approved'])->prefix('hr')->group(function () {
        Route::get('/jobs', [JobPostController::class, 'index']);
        Route::post('/jobs', [JobPostController::class, 'store']);

        Route::get('/interviews', [InterviewController::class, 'index']);
        Route::post('/interviews', [InterviewController::class, 'store']);
        Route::post('/interviews/{id}/done', [InterviewController::class, 'markDone']);
        Route::post('/interviews/{id}/joined', [InterviewController::class, 'markJoined']);

    });

    // Admin
    Route::middleware(['can:admin'])->prefix('admin')->group(function () {
        Route::get('/', function () {
            return redirect('/admin/hr');
        });

        Route::get('/hr', [HrApprovalController::class, 'index']);
        Route::post('/hr/{id}/approve', [HrApprovalController::class, 'approve']);
        Route::post('/hr/{id}/reject', [HrApprovalController::class, 'reject']);
    });
});

require __DIR__ . '/auth.php';
