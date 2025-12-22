<?php

use App\Http\Controllers\Api\ReservationController;

Route::middleware('auth:sanctum')->group(function () {
    // Vérifier disponibilité
    Route::get('/availability', [ReservationController::class, 'checkAvailability']);
    Route::get('/availability/day', [ReservationController::class, 'getDayAvailability']);

    // Réservations
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::post('/reservations/{id}/confirm', [ReservationController::class, 'confirm']);
    Route::post('/reservations/{id}/cancel', [ReservationController::class, 'cancel']);
});
