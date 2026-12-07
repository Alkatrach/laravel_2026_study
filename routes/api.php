<?php

use App\Http\Controllers\Api\CommentApiController;
use App\Http\Controllers\Api\TurtleApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->group(function () {
    // Информация о текущем авторизованном по токену пользователе
    Route::get('/user', fn (Request $request) => $request->user());

    // Основная сущность: GET (список и запись), POST, PUT
    Route::get('/turtles', [TurtleApiController::class, 'index']);
    Route::get('/turtles/{turtle}', [TurtleApiController::class, 'show']);
    Route::post('/turtles', [TurtleApiController::class, 'store']);
    Route::put('/turtles/{turtle}', [TurtleApiController::class, 'update']);

    // Вспомогательная сущность: GET (список и запись), POST, PUT
    Route::get('/comments', [CommentApiController::class, 'index']);
    Route::get('/comments/{comment}', [CommentApiController::class, 'show']);
    Route::post('/comments', [CommentApiController::class, 'store']);
    Route::put('/comments/{comment}', [CommentApiController::class, 'update']);
});
