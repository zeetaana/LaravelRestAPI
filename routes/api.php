<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RobotController;

    Route::get('/robot', [RobotController::class, 'index']);
    Route::post('/robot', [RobotController::class, 'store']);
    Route::get('/robot/{id}', [RobotController::class, 'show']);
    Route::put('/robot/{id}', [RobotController::class, 'update']);
    Route::delete('/robot/{id}', [RobotController::class, 'destroy']);



