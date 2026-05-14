<?php

use App\Http\Controllers\Patient\AppointmentController;
use App\Http\Controllers\Patient\ConsultationController;
use App\Http\Controllers\Patient\DashboardController;
use App\Http\Controllers\Patient\MedicalRecordController;
use App\Http\Controllers\Patient\OrderController;
use App\Http\Controllers\Patient\PharmacyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Patient Routes
|--------------------------------------------------------------------------
| All routes here are prefixed with /patient and gated by role:patient middleware.
*/

Route::middleware(['auth', 'verified', 'role:patient'])
    ->prefix('patient')
    ->name('patient.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('appointments', AppointmentController::class)->only(['index', 'create', 'store', 'show']);

        Route::get('/pharmacy', [PharmacyController::class, 'index'])->name('pharmacy.index');
        Route::get('/pharmacy/{medicine}', [PharmacyController::class, 'show'])->name('pharmacy.show');

        Route::resource('orders', OrderController::class)->only(['index', 'store', 'show']);

        Route::resource('consultations', ConsultationController::class)->only(['index', 'show']);
        Route::post('/consultations/{consultation}/message', [ConsultationController::class, 'sendMessage'])->name('consultations.message');

        Route::get('/records', [MedicalRecordController::class, 'index'])->name('records.index');
    });
