<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\WorkoutPlanController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [MemberController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Member routes - CRUD operations
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/members', [MemberController::class, 'store'])->name('members.store');
    Route::put('/members/{member}', [MemberController::class, 'update'])->name('members.update');
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');

    Route::get('/members/trash', [MemberController::class, 'trash'])->name('members.trash');
    Route::post('/members/{id}/restore', [MemberController::class, 'restore'])->name('members.restore');
    Route::delete('/members/{id}/force-delete', [MemberController::class, 'forceDelete'])->name('members.force-delete');

    Route::get('/members/export', [MemberController::class, 'export'])->name('members.export');
});


// Workout Plan routes - CRUD operations
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/workout-plans', [WorkoutPlanController::class, 'index'])->name('workout-plans.index');
    Route::post('/workout-plans', [WorkoutPlanController::class, 'store'])->name('workout-plans.store');
    Route::put('/workout-plans/{workoutPlan}', [WorkoutPlanController::class, 'update'])->name('workout-plans.update');
    Route::delete('/workout-plans/{workoutPlan}', [WorkoutPlanController::class, 'destroy'])->name('workout-plans.destroy');
});


Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__.'/auth.php';
