<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'BEM SV API is Running!',
        'status' => 'Connected'
    ]);
});