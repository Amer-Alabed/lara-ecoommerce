<?php

use App\Http\Controllers\BoardController;
use App\Http\Controllers\ColumnController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

// Redirect home to boards index
Route::get('/', function () {
    return redirect()->route('boards.index');
});

// Board Routes
Route::resource('boards', BoardController::class)->only(['index', 'show', 'store', 'destroy']);

// Column Routes
Route::post('boards/{board}/columns', [ColumnController::class, 'store'])->name('columns.store');
Route::put('columns/{column}', [ColumnController::class, 'update'])->name('columns.update');
Route::delete('columns/{column}', [ColumnController::class, 'destroy'])->name('columns.destroy');
Route::post('boards/{board}/columns/reorder', [ColumnController::class, 'reorder'])->name('columns.reorder');

// Task Routes
Route::post('columns/{column}/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::get('tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
Route::put('tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
Route::post('tasks/{task}/move', [TaskController::class, 'move'])->name('tasks.move');

// Comment Routes
Route::post('tasks/{task}/comments', [CommentController::class, 'store'])->name('comments.store');
Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
