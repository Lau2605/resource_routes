<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
Route::PUT('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
Route::DELETE('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
Route::POST('/projects', [ProjectController::class, 'store'])->name('projects.store');



//Route::resource('projects', ProjectController::class);
