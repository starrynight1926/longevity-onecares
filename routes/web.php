<?php

use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('patients.index'));

Route::get('patients/{patient}/pdf', [PatientController::class, 'pdf'])->name('patients.pdf');
Route::resource('patients', PatientController::class);
