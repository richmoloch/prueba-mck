<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StatesController;

Route::get('/', [StatesController::class,'consult']);

Route::get('/getstates', [StatesController::class,'getStates']);

Route::get('/updatestates', [StatesController::class,'updateStates']);

Route::get('/getdetails/{id}', [StatesController::class,'getDetails']);

