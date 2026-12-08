<?php

use App\Http\Controllers\Admin\ArticleAdminController;
use App\Http\Controllers\Admin\QueueController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/panduan', [ArticleController::class, 'index'])->name('kb.index');
    Route::get('/panduan/{article}', [ArticleController::class, 'show'])->name('kb.show');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [TicketController::class, 'dashboard'])->name('dashboard');
    Route::get('/tiket', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tiket/baru', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tiket', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tiket/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tiket/{ticket}/balas', [TicketController::class, 'reply'])->name('tickets.reply');
    Route::patch('/tiket/{ticket}/selesai', [TicketController::class, 'close'])->name('tickets.close');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [QueueController::class, 'dashboard'])->name('dashboard');
    Route::get('/tiket', [QueueController::class, 'index'])->name('tickets.index');
    Route::get('/tiket/{ticket}', [QueueController::class, 'show'])->name('tickets.show');
    Route::patch('/tiket/{ticket}', [QueueController::class, 'update'])->name('tickets.update');
    Route::post('/tiket/{ticket}/balas', [QueueController::class, 'reply'])->name('tickets.reply');
    Route::resource('articles', ArticleAdminController::class)->except('show');
});
