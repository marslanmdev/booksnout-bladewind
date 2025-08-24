<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/testing', function () {
    return view('welcome');
});

route::get("/testing", [TestController::class, 'index']);
