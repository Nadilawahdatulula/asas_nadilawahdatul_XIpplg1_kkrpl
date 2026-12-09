<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');


Route::get('/data-guru', function () {
    return view('data-guru');
})->name('data-guru');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::redirect('/dashboard.html', '/');
Route::redirect('/data-guru.html', '/data-guru');
Route::redirect('/about.html', '/about');
