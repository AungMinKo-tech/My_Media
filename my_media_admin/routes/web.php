<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ListController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrendPostController;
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

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    //admin
    Route::get('dashboard', [ProfileController::class, 'index'])->name('dashboard');
    Route::post('admin/update', [ProfileController::class, 'updateProfile'])->name('admin#update');
    Route::get('admin/changePassword', [ProfileController::class, 'changePassword'])->name('admin#changePassword');
    Route::post('admin/passwordChange', [ProfileController::class, 'passwordChange'])->name('admin#passwordChange');

    //admin list
    Route::get('admin/list', [ListController::class, 'index'])->name('admin#list');
    Route::get('admin/delete/{id}', [ListController::class, 'deleteAccount'])->name('admin1#accountDelete');
    Route::post('admin/listSearch', [ListController::class, 'adminListSearch'])->name('admin#listSearch');

    //category
    Route::get('category', [CategoryController::class, 'index'])->name('admin#category');
    Route::post('category/create', [CategoryController::class, 'createCategory'])->name('category#create');
    Route::get('category/delete/{id}', [CategoryController::class, 'deleteCategory'])->name('category#delete');
    Route::post('category/search', [CategoryController::class, 'searchCategory'])->name('category#listSearch');
    Route::get('category/editPage/{id}', [CategoryController::class, 'categoryEditPage'])->name('category#editPage');
    Route::post('category/update/{id}', [CategoryController::class, 'updateCategory'])->name('category#update');

    //post
    Route::get('post', [PostController::class, 'index'])->name('admin#post');
    Route::post('post/create', [PostController::class, 'postCreate'])->name('post#create');
    Route::get('post/delete/{id}', [PostController::class, 'deletePost'])->name('post#delete');
    Route::get('post/editPage/{id}', [PostController::class, 'editPost'])->name('post/editPage');
    Route::post('post/update/{id}', [PostController::class, 'updatePost'])->name('post#updatePost');

    //trend post
    Route::get('trendPost', [TrendPostController::class, 'index'])->name('admin#trendPost');
    Route::get('trendPost/details/{id}', [TrendPostController::class, 'trendPostDetails'])->name('trendPost#details');
});
