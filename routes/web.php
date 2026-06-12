<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Route untuk Landing Page - Berkarya Untuk Indonesia
| Mahreen Indonesia Internship Batch 1
|
*/

Route::get('/', function () {
    return view('landing');
});

Route::get('/program', function () {
    return view('program');
});

Route::get('/tim', function () {
    return view('tim');
});

Route::get('/kontak', function () {
    return view('kontak');
});
