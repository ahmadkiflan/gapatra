<?php

use App\Http\Controllers\PageController;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Support\Facades\Route;

Route::middleware(SecurityHeaders::class)->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/tentang', [PageController::class, 'about'])->name('about');
    Route::get('/program', [PageController::class, 'programs'])->name('programs');
    Route::get('/struktur', [PageController::class, 'structure'])->name('structure');
    Route::get('/berita', [PageController::class, 'news'])->name('news');
    Route::get('/berita/{slug}', [PageController::class, 'newsShow'])->name('news.show');
    Route::get('/dokumen', [PageController::class, 'documents'])->name('documents');
    Route::get('/dokumen/{document}/unduh', [PageController::class, 'download'])
        ->middleware('throttle:30,1')->name('documents.download');
    Route::get('/daftar', [PageController::class, 'join'])->name('join');
    Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
});
