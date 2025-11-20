<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('assignments.dashboard');
});

Route::get('/dashboard', [AssignmentController::class, 'dashboard'])->name('assignments.dashboard');

Route::resource('assignments', AssignmentController::class);

Route::patch('/assignments/{assignment}/status', [AssignmentController::class, 'updateStatus'])->name('assignments.update-status');
Route::patch('/assignments/{assignment}/rating', [AssignmentController::class, 'updateRating'])->name('assignments.update-rating');

Route::post('/assignments/{assignment}/comments', [CommentController::class, 'store'])->name('comments.store');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');