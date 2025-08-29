<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RobotController;

Route::get('/', function () {
    return view('index');
});

Route::post('/robot/chat', [RobotController::class, 'chatWithDeepseek']);



