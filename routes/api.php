<?php

use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\FeatureController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\AuthController;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');;


Route::group(['middleware' => ['auth:sanctum']], function(){

    Route::group(['middleware' => ['role:admin']], function(){

        //users
        Route::get('users', [UserController::class, 'get']);
        Route::post('users', [UserController::class, 'store']);
        Route::put('users/{user}', [UserController::class, 'update']);
        Route::delete('users/{user}', [UserController::class, 'destroy']);
        //features
        Route::post('features', [FeatureController::class, 'store']);
        Route::put('features/{feature}', [FeatureController::class, 'update']);
        Route::delete('features/{feature}', [FeatureController::class, 'destroy']);

        //products
        Route::post('products', [ProductController::class, 'store']);
        Route::put('products/{product}', [ProductController::class, 'update']);
        Route::delete('products/{product}', [ProductController::class, 'destroy']);

        //projects
        Route::post('projects', [ProjectController::class, 'store']);
        Route::put('projects/{project}', [ProjectController::class, 'update']);
        Route::delete('projects/{project}', [ProjectController::class, 'destroy']);


    });

    Route::group(['middleware' => ['role:user']], function(){
       Route::post('/activities', [ActivityController::class, 'store']);
       Route::put('/activities/{activity}', [ActivityController::class, 'update']);
       Route::delete('/activities/{activity}', [ActivityController::class, 'destroy']);
       Route::post('/reports', [ReportController::class, 'store']);
       Route::put('/reports/{report}', [ReportController::class, 'update']);
       Route::delete('/reports/{report}', [ReportController::class, 'destroy']);
       Route::post('/projects/{project}/assign', [ProjectController::class, 'assign']);
    });
    Route::get('features', [FeatureController::class, 'get']);
    Route::get('products', [ProductController::class, 'get']);
    Route::get('projects', [ProjectController::class, 'get']);
    Route::get('activities',[ActivityController::class,'get']);
    Route::get('activities',[ActivityController::class,'get']);
    Route::get('reports', [ReportController::class, 'get']);
    
    Route::get('/projects/{project}/reports', [ReportController::class, 'indexByProject']);

    Route::get('categories', [ProductController::class, 'categories']);
    Route::get('/profile', [AuthController::class,'myInfo']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
});



