<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/status', function (Request $request) {
    return ['app' => 'Todo API', 'status' => 'running'];
});

Route::get('/greet/{name}', function (Request $request, $name) {
    return ['message' => 'Hello, ' . $name . '!'];
});
