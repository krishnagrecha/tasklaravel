<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogAuthorsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\WorkController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('blogs', BlogController::class);
Route::resource('blogsauthors', BlogAuthorsController::class);

Route::resource('users', UserController::class);

Route::resource('videos', VideoController::class);

Route::resource('tags', TagController::class);
Route::resource('works', WorkController::class); 
Route::get('/videotags', function () {
    return view('videotag.index');
})->name('videotags');