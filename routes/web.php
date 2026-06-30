<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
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

Route::get('/', function () {
    return view('welcome');
});

Route::get('hello', function(){
    return "Hello";
});
Route::get('book',Function(){
    return view('books');
});
Route::get('user', function(){
    return View('user');
});
Route::get('login',function(){
    return View('login');
});
Route::get('register', function(){
    return View('register');
}) -> name('register');
// Route::get('book',[UserController::class, 'show']);