<?php

use App\Livewire\Settings;
use App\Livewire\AuditLogs;
use App\Livewire\Notifications;
use App\Livewire\Payments;
use App\Livewire\ReservationConflicts;
use App\Livewire\Reservations;
use App\Livewire\RecurrenceRules;
use App\Livewire\AvailabilityRules;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Livewire\Resources;
use App\Livewire\MakeReservation;
use App\Http\Controllers\GoogleCalendarController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['role:admin,manager'])->group(function () {
    Route::get('/resources', Resources::class)->name('resources');
    Route::get('/availability-rules', AvailabilityRules::class)->name('availability-rules');
    Route::get('/recurrence-rules', RecurrenceRules::class)->name('recurrence-rules');
    Route::get('/reservations', Reservations::class)->name('reservations');
    Route::get('/reservation-conflicts', ReservationConflicts::class)->name('reservation-conflicts');
    Route::get('/payments', Payments::class)->name('payments');
    Route::get('/notifications', Notifications::class)->name('notifications');
    Route::get('/auditLogs', AuditLogs::class)->name('auditLogs');
    Route::get('/settings', Settings::class)->name('settings');
    Route::get('/calendar', [GoogleCalendarController::class, 'index'])
          ->name('calendar.index');
    Route::get('/calendar/api/events', [GoogleCalendarController::class, 'getEvents'])
          ->name('calendar.api.events');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {

    Route::middleware(['role:admin,manager'])
    ->get('/resources', Resources::class)
    ->name('resources');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    Route::put('/profile/user/{user}', [AuthController::class, 'updateUser'])
    ->name('profile.user.update');

    Route::delete('/profile/user/{user}', [AuthController::class, 'deleteUser'])
    ->name('profile.user.delete');

    Route::get('/dashboard/user', [UserController::class, 'index'])
        ->name('dashboard.user');

    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('dashboard');

    Route::get('/reservations/create', MakeReservation::class)->name('reservations.create');


        // Créer session Stripe Checkout
    Route::get('/payment/{reservation}/checkout', [PaymentController::class, 'createCheckout'])
        ->name('payment.checkout');

    // Page de succès après paiement
    Route::get('/payment/{reservation}/success', [PaymentController::class, 'success'])
        ->name('payment.success');

    // Page d'annulation de paiement
    Route::get('/payment/{reservation}/cancel', [PaymentController::class, 'cancel'])
        ->name('payment.cancel');

    // Remboursement (admin uniquement)
    Route::post('/payment/{reservation}/refund', [PaymentController::class, 'refund'])
        ->name('payment.refund');

});

Route::post('/webhook/stripe', [PaymentController::class, 'webhook'])
    ->name('webhook.stripe');



