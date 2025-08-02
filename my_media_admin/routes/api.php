<?php

use App\Http\Controllers\Api\ActionLogController;
use App\Http\Controllers\Api\ApiPostController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    //     return $request->user();
    // });

    Route::post('user/login', [AuthController::class, 'login']);
    Route::post('user/register', [AuthController::class, 'register']);

    Route::get('category', [AuthController::class, 'categoryList'])->middleware('auth:sanctum');

    //post api
    Route::get('allPostList', [ApiPostController::class, 'getAllPost']);
    Route::post('post/search', [ApiPostController::class, 'postSearch']);
    Route::post('post/details', [ApiPostController::class, 'postDetails']);

    //category api
    Route::get('allCategory', [CategoryController::class, 'getAllCategory']);
    Route::post('category/search', [CategoryController::class, 'categorySearch']);

    //action log
    Route::post('post/actionLog', [ActionLogController::class, 'setActionLog']);


