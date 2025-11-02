<?php

declare(strict_types=1);

use Slenix\Http\Message\Router;
use App\Controllers\AuthController;
use App\Controllers\EventController;
use App\Controllers\CategoryController;

Router::group(['prefix' => '/api'], function (): void {

    // Rotas de autenticação
    Router::post('/register', [AuthController::class, 'register']);
    Router::post('/login', [AuthController::class, 'login']);

    // Rotas públicas de eventos
    Router::get('/events', [EventController::class, 'index']);
    Router::get('/categories', [CategoryController::class, 'index']);
    Router::get('/event/{event_id}', [EventController::class, 'show']);
    Router::get('/category/{category_id}', [CategoryController::class, 'show']);
    Router::get('/events/search', [EventController::class, 'search']);

    // Rotas protegidas (requer middleware 'auth')
    Router::group(['middleware' => ['jwt']], function (): void {
        Router::get('/profile', [AuthController::class, 'profile']);
        Router::post('/logout', [AuthController::class, 'logout']);
        Router::post('/event', [EventController::class, 'store']);
        Router::put('/event/{event_id}', [EventController::class, 'update']);
        Router::delete('/event/{event_id}', [EventController::class, 'destroy']);
    });

});