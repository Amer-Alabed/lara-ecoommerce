<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Standard API middleware template
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
