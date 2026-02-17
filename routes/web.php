<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', [StudentController::class, 'show']);
Route::get('/students', [StudentController::class, 'index']);
