<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/contact', function () {
    return view('contact');
});

Route::get('/features', function(){
    return view('features');
});

Route::get('/specs', function(){
    return view('specification');
});

Route::get('/gallery', function(){
    return view('gallery');
});

Route::get('/pricing', function(){
    return view('pricing');
});

Route::get('/clear-cache', function(){
    Artisan::call('view:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    return "Cache cleared!";
});

Route::fallback(function(){
    return view('404');
});
