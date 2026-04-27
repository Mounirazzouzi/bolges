<?php

use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::prefix('posts')
    
    ->group(function () {
        Route::get('/',[PostController::class,'index'])->name('index');
        Route::get('/{post}',[PostController::class,'show'])->name('show');
        Route::get('/{post}/comments',[PostController::class,'index'])->name('indext');
        Route::get('/{post}/edit',[PostController::class,'edit'])->name('edit');
        Route::put('/{post}',[PostController::class,'edit'])->name('edit');

        Route::get('/post', function () {return view('post');})->middleware('auth')->name('post');
        

    });
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
































// Route::resource('posts', PostController::class);
// Route::resource('categories', CategoryController::class);
// Route::resource('tags', TagController::class);

// Route::post('comments', [CommentController::class, 'store']);
// Route::patch('comments/{comment}', [CommentController::class, 'update']);
// Route::delete('comments/{comment}', [CommentController::class, 'destroy']);

// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');