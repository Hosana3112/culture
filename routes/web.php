<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\MediasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});


// Route pour la page d'accueil
Route::get('/accueil', function () {
    return view('accueil');
})->name('accueil');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
 Route::get('/dashboard-custom', [DashboardController::class, 'index'])
        ->name('dashboard-custom');

Route::get('medias/{media}/download', [MediasController::class, 'download'])->name('medias.download');
Route::get('medias/{media}/stream', [MediasController::class, 'stream'])->name('medias.stream');
Route::resource('medias', MediasController::class);

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

