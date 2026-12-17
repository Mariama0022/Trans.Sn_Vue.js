<?php

use App\Http\Controllers\Auth\ConnexionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandeCreditController;
use App\Http\Controllers\DistributeurController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\TransfertController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::inertia('/', 'Welcome')->name('home');

Route::get('/login', function (Request $request) {
    if (Auth::check()) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    return Inertia::render('auth/Login');
})->name('login');

Route::post('/inscription', [InscriptionController::class, 'inscrire'])
    ->name('inscription');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/transfert', [TransfertController::class, 'transferer'])
        ->name('transfert');

    Route::post('/distributeur/creer', [DistributeurController::class, 'creer'])
        ->name('distributeur.creer');

    Route::post('/demande-credit', [DemandeCreditController::class, 'demander'])
        ->name('demande-credit.demander');

    Route::post('/demande-credit/{id}/valider', [DemandeCreditController::class, 'valider'])
        ->name('demande-credit.valider');

    Route::post('/demande-credit/{id}/refuser', [DemandeCreditController::class, 'refuser'])
        ->name('demande-credit.refuser');

    Route::get('/qr-code/mon-code', [QrCodeController::class, 'monCode'])
        ->name('qr-code.mon-code');

    Route::post('/qr-code/verifier', [QrCodeController::class, 'verifier'])
        ->name('qr-code.verifier');
});

Route::post('/connexion', [ConnexionController::class, 'connecter'])
    ->middleware('guest')
    ->name('connexion');

require __DIR__.'/settings.php';
