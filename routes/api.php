<?php

use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// RUTES PROTEGIDES PER MÚLTIPLES MÈTODES D'AUTENTICACIÓ
Route::middleware('MULTI-AUTH')->group(function () {  // Protegit per 'auth:sanctum' i per 'api-key'
    // Route::middleware('auth:sanctum')->group(function () {  // Protegit per 'auth:sanctum'
    // Route::middleware('API-KEY')->group(function () {  // Protegit per 'api-key'
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

    // RUTES 'event'
    // Cerca per 'agrupació de rutes'
    Route::get('event/find/{value}', [EventController::class, 'find']);
    // Cerca per 'Rutes separades'
    Route::get('event/findById/{id}', [EventController::class, 'showById']);
    Route::get('event/home/{team}', [EventController::class, 'showByTeamHome']);
    Route::get('event/team/{team}', [EventController::class, 'showByTeam']);
    Route::apiResource('event', EventController::class)->only(['index', 'show', 'store']);

    // Classificació del torneig
    Route::get('standing', [EventController::class, 'standings']);

    // RUTES 'user'
    // Cerca per 'binding ajustat'
    Route::bind('user', function ($value) {
        return is_numeric($value)
            ? User::findOrFail($value) // Cerca per 'id'
            : User::where('email', mb_strtolower(urldecode($value), 'UTF-8'))->firstOrFail(); // Cerca per 'email'
    });
    Route::apiResource('user', UserController::class)->only('show');

    // RUTES PROTEGIDES NOMÉS PER 'ADMIN'
    Route::middleware('CHECK-ROLEADMIN')->group(function () {
        Route::apiResource('user', UserController::class)->except(['show', 'store']);
    });
});
