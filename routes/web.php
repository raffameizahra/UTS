<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frames');
});

Route::get('/frames', function () {
    return view('frames');
});

Route::get('/quizessay', function () {
    return view('quizessay');
});
