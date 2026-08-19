<?php

use App\Http\Controllers\AreaController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::resource('dealers', DealerController::class);
Route::resource('departments', DepartmentController::class);
Route::resource('areas', AreaController::class);
Route::resource('tasks', TaskController::class);   

