<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ResponseController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::prefix('v1')->group(function () {

    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/register', [AuthController::class, 'register']);

    Route::middleware('auth:sanctum')->group(function () {

         Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::get('/forms', [FormController::class, 'index']);
        Route::post('/forms', [FormController::class, 'store']);

        Route::post('/forms/{slug}/questions', [QuestionController::class, 'store']);
        Route::delete('/forms/{slug}/questions/{id}', [QuestionController::class, 'destroy']);

        Route::get('/forms/{slug}/responses', [ResponseController::class, 'index']);
        Route::post('/forms/{slug}/responses', [ResponseController::class, 'store']);
        
        Route::get('/forms/{slug}', [FormController::class, 'show']);
    });

});
