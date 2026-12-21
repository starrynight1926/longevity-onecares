<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('patients/{patient}/result', [PatientController::class, 'result'])->name('patients.result');
Route::get('patients/{patient}/pdf', [PatientController::class, 'pdf'])->name('patients.pdf');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::get('patients/{patient}/pdf/preview', [PatientController::class, 'pdfPreview'])->name('patients.pdf.preview');
    Route::resource('patients', PatientController::class);

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::view('/', 'admin.index')->name('index');
    });
});
