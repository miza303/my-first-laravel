<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// route default Laravel (bisa tetap ada)
// Route::get('/', function () {
//     return view('welcome');
// });

// route ke halaman-halaman kita
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/study', [PageController::class, 'study'])->name('study');
Route::get('/experience', [PageController::class, 'experience'])->name('experience');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');



Route::get('/projects/{id}', [App\Http\Controllers\ProjectController::class, 'show'])->name('projects.show');
