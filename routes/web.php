<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\MemberReviewController;
use App\Http\Controllers\ActionItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // User Management - Admin/Manager only for create/edit/delete (roles: 1=admin, 2=manager)
    Route::middleware('role:1,2')->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'destroy']);
        Route::resource('meetings', MeetingController::class)->except(['index', 'show']);
        Route::resource('member-reviews', MemberReviewController::class)->except(['show']);
        Route::get('action-items/create', [ActionItemController::class, 'create'])->name('action-items.create');
        Route::post('action-items', [ActionItemController::class, 'store'])->name('action-items.store');
        Route::get('action-items/{action_item}/edit', [ActionItemController::class, 'edit'])->name('action-items.edit');
        Route::delete('action-items/{action_item}', [ActionItemController::class, 'destroy'])->name('action-items.destroy');
    });
    
    // User delete - Admin only (role: 1)
    Route::middleware('role:1')->group(function () {
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
    
    // Public routes (accessible to all authenticated users for viewing and updating own items)
    Route::get('meetings', [MeetingController::class, 'index'])->name('meetings.index');
    Route::get('meetings/{meeting}', [MeetingController::class, 'show'])->name('meetings.show');
    
    Route::get('action-items', [ActionItemController::class, 'index'])->name('action-items.index');
    Route::get('action-items/{action_item}', [ActionItemController::class, 'show'])->name('action-items.show');
    Route::put('action-items/{action_item}', [ActionItemController::class, 'update'])->name('action-items.update');
    
    Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('member-reviews/{member_review}', [MemberReviewController::class, 'show'])->name('member-reviews.show');
});
