<?php

use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('home');
})->name('home'); // <-- nom de la route

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');
