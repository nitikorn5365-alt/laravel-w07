<?php

use App\Http\Controllers\StaffController;
use App\Http\Controllers\ExpertPersonController;
use Illuminate\Support\Facades\Route;   
Route::resource('staff', StaffController::class);
Route::resource('expert_person', ExpertPersonController::class);
Route::get('/', function () {
    return view('welcome');
});