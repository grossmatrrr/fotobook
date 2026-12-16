<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilesController;
use App\Http\Controllers\PhotosController;
use App\Http\Controllers\GridsController;
use Illuminate\Support\Facades\Route;


Route::view('/', 'index')->name('home');
Route::view('/login', 'auth.login')->name('login');


// AuthController
Route::controller(AuthController::class)->group(function() {
    Route::post('/signup', 'signup')->name('signup');
    Route::post('/login', 'login')->name('login');
    Route::post('/logout', 'logout')->name('logout');
});


// ProfilesController
Route::controller(ProfilesController::class)->group(function() {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
});


// PhotosController
Route::controller(PhotosController::class)->group(function() {
    Route::post('/cover_picture={id}', 'coverImage');
    Route::post('/profile_picture={id}', 'profileImage');
});


// GridsController
Route::controller(GridsController::class)->group(function() {
    Route::post('/media={id}', 'upload');
    Route::delete('/delete={id}', 'destroy');
});
