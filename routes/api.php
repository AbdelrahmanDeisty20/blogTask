<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\{AuthControler, CommentController, PostController};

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
Route::post('register',[AuthControler::class, 'register']);
Route::post('login',[AuthControler::class, 'login']);
Route::group(['middleware' => 'auth:sanctum'], function() {
    Route::post('logout',[AuthControler::class, 'logout']);
    Route::apiResource('posts', PostController::class);
    Route::get('comments', [CommentController::class, 'index']);
    Route::get('comment/{id}', [CommentController::class, 'show']);
    Route::post('posts/comments', [CommentController::class, 'store']);
    Route::post('posts/comments/{id}/delete', [CommentController::class, 'delete']);
});