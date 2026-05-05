<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentApiController;

Route::apiResource('students', StudentApiController::class);