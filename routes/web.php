<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Home Page Route
Route::get('/', function () {
    return view('home');
})->name('home');

// Collection Page Route
Route::get('/collection', function () {
    return view('collection');
})->name('collection');

// About Us Page Route
Route::get('/about', function () {
    return view('about');
})->name('about');

// Contact Page Route
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Note: For a real e-commerce site, you would use Controllers and database models. 
// This simple route definition is perfect for a static presentation site.