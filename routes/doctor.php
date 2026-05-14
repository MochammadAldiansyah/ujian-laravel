<?php

use App\Http\Controllers\Doctor\ConsultationController;
use App\Http\Controllers\Doctor\DashboardController;
use App\Http\Controllers\Doctor\PatientQueueController;
use App\Http\Controllers\Doctor\PrescriptionController;
use App\Http\Controllers\Doctor\ScheduleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Doctor Routes
|--------------------------------------------------------------------------
| All routes here are prefixed with /doctor and gated by role:doctor middleware.
*/

Route::middleware(['auth', 'verified', 'role:doctor'])
    ->prefix('doctor')
    ->name('doctor.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/queue', [PatientQueueController::class, 'index'])->name('queue.index');

        Route::resource('consultations', ConsultationController::class)->only(['index', 'show', 'update']);
        Route::post('/consultations/{consultation}/message', [ConsultationController::class, 'sendMessage'])->name('consultations.message');

        Route::resource('prescriptions', PrescriptionController::class)->only(['create', 'store', 'show']);

        Route::resource('schedules', ScheduleController::class)->only(['index', 'store', 'update', 'destroy']);
    });
