<?php

use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Middleware\EnsurePortfolioOwner;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public Portfolio Page
Route::get('/', [PortfolioController::class, 'index'])->name('home');

// Public Contact Form Submission (Bonus Module)
Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');

// Authenticated Starter Kit Dashboard
Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Owner-Only Admin Routes (Protected by auth + EnsurePortfolioOwner middleware)
Route::middleware(['auth', EnsurePortfolioOwner::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Manage Projects
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

        // Private Contact Inbox (Bonus Module)
        Route::get('/messages', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::patch('/messages/{message}/read', [ContactMessageController::class, 'markAsRead'])->name('messages.read');
    });

require __DIR__.'/settings.php';
