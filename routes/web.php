<?php

use App\Http\Controllers\HomeworkProofController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('homework-proofs.index');
});

Route::resource('homework-proofs', HomeworkProofController::class)->except(['edit', 'update']);