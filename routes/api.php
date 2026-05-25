<?php

use App\Http\Controllers\API\V1\ArticleController;
use App\Http\Controllers\API\V1\AuthorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'v1',
    // 'middleware' => 'auth:sanctum'
], function () {
    Route::apiResource('/articles', ArticleController::class)->names('articles');

    Route::get('/authors/{user}', [AuthorController::class, 'show'])->name('authors');
});
