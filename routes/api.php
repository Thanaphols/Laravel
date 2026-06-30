<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Bookcontroller;
use App\Http\Controllers\Authcontroller;
use App\http\Controllers\CategorysController;
use App\http\Controllers\Dashboardcontroller;
use App\Http\Controllers\LendsController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::prefix('/User')->group(function(){
    Route::get('showUser',[UserController::class,'show'])
        ->name('user.view');
    Route::post('useradd',[UserController::class,'addUser']);
    Route::middleware('auth:sanctum')->get('find/{name}',[UserController::class,'showUser']);
    Route::get('findname/{name}',[UserController::class,'findNameUser']);
    Route::middleware('auth:sanctum')->get('findLimitUser/{name}',[UserController::class,'findLimitUser']);
    Route::middleware('auth:sanctum')->get('userPaginate',[UserController::class,'paginateUser']);
    Route::middleware('auth:sanctum')->get('findOne/{name}',[UserController::class,'findOneUser']);
    Route::put('updateUser/{id}',[UserController::class,'userUpdate']);
    Route::delete('delete/{id}',[UserController::class,'deleteUser']);
    Route::delete('deleteUser/{id}',[UserController::class,'deleteUserReal']);
    
});

Route::prefix('/Auth')->group(function(){
    Route::post('login',[AuthController::class,'loginUser'])->name('login');
    Route::post('/refresh', [AuthController::class, 'refreshToken'])->name('refresh');
    Route::middleware('auth:sanctum')->post('logout',[AuthController::class,'logoutUser'])->name('logout');
    });

Route::prefix('/category')->group(function(){
    Route::get('all',[CategorysController::class,'index'])->name('all');
    Route::post('addcategory',[CategorysController::class,'store'])->name('addcategory');
    Route::put('updatecategory/{id}',[CategorysController::class,'update']);
    Route::delete('delete/{id}',[CategorysController::class,'delete']);
    Route::get('alldata',[CategorysController::class,'show']);
    }); 
Route::middleware('auth:sanctum')->group(function (){
    Route::get('dashboard',[Dashboardcontroller::class,'index']);
});

Route::prefix('/book')->group(function(){
    Route::get('all',[Bookcontroller::class,'index']);
    Route::post('addBook',[Bookcontroller::class,'store']);
    Route::put('updateBook/{id}',[Bookcontroller::class,'updateBook']);
    Route::delete('deleteBook/{id}',[Bookcontroller::class,'deleteBook']);
});

Route::prefix('/dashboard')->group(function(){
    Route::get('all',[Dashboardcontroller::class,'index']);
});

Route::prefix('/lends')->group(function(){
    Route::get('all', [LendsController::class, 'index']);
    Route::post('borrow', [LendsController::class, 'borrowBook']);
    Route::put('return/{id}', [LendsController::class, 'returnBook']);
});