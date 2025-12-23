<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/about', function(){
//     // $aboutt='Passing this data from Route';
//     return view('about' );
// });

Route::get('/hello', [PageController::class, 'hello']);

Route::prefix('student')->group(function () {
});

Route::resource('users', UserController::class);
