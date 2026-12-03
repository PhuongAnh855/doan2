<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DesignController;

Route::get('/', [DesignController::class, 'index'])->name('design.index');
Route::post('/designs/save', [DesignController::class, 'store'])->name('design.store');