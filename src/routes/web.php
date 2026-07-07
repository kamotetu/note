<?php

use App\Http\Controllers\PaperController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/paper/html/new', [PaperController::class, 'htmlNew'])->name('paper.html.new');
    Route::get('/paper/html/edit/{paper_id}', [PaperController::class, 'htmlEdit'])->name('paper.html.edit');
    Route::post('/paper/html/create', [PaperController::class, 'htmlCreate'])->name('paper.html.create');
    Route::post('/paper/html/update', [PaperController::class, 'htmlUpdate'])->name('paper.html.update');
    Route::post('/paper/html/upload/image_url', [PaperController::class, 'htmlUploadImageUrl'])->name('paper.html.upload.image_url');
    Route::post('/paper/html/upload/image_file', [PaperController::class, 'htmlUploadImageFile'])->name('paper.html.upload.image_file');

});

require __DIR__.'/auth.php';
