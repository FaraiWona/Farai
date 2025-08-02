<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\controllers\Api\AuthController;
use App\Http\Controllers\MailController;
use App\Models\Event;


Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/public-events', [EventController::class, 'publicEvents']);
Route::get('/search', function (Request $request) {
    $query = $request->input('query');
    $results = Event::search($query)->get();
    return response()->json($results);
});
 Route::get('/notifications', [MailController::class, 'index']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/Profile', [AuthController::class, 'profile']);
    Route::apiResource('events', EventController::class);
    Route::get('/notifications', [MailController::class, 'index']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


