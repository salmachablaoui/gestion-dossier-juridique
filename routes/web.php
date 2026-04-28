<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AvocatController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\SuiviDossierController;
use App\Http\Controllers\HonoraireController;



// Routes publiques
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Routes d'authentification
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    
    // Mot de passe oublié
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Routes protégées avec gestion des rôles
Route::middleware(['auth'])->group(function () {
    // Dashboard
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
    // Routes séparées par rôle (redirection)
    Route::get('/admin/dashboard', function () {
        return redirect()->route('dashboard');
    })->middleware('role:admin');
    
    Route::get('/juriste/dashboard', function () {
        return redirect()->route('dashboard');
    })->middleware('role:juriste');
    
    Route::get('/scan/dashboard', function () {
        return redirect()->route('dashboard');
    })->middleware('role:responsable_scan');
    
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});


// Routes Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Gestion des utilisateurs
    Route::resource('users', UserController::class);
    
    // Gestion des avocats
    Route::resource('avocats', AvocatController::class);
});


// Routes protégées
Route::middleware(['auth'])->group(function () {
    // Dossiers
    Route::resource('dossiers', DossierController::class);
});

// Routes de suivi
Route::middleware(['auth'])->prefix('suivi')->name('suivi.')->group(function () {
    Route::get('/', [SuiviDossierController::class, 'index'])->name('index');
    Route::get('/{id}', [SuiviDossierController::class, 'show'])->name('show');
    Route::get('/seances/{seanceId}/data', [SuiviDossierController::class, 'getSeanceData'])->name('seances.data');
    Route::post('/stades/{stadeId}/seances', [SuiviDossierController::class, 'addSeance'])->name('addSeance');
    Route::put('/seances/{seanceId}', [SuiviDossierController::class, 'updateSeance'])->name('updateSeance');
    Route::delete('/seances/{seanceId}', [SuiviDossierController::class, 'deleteSeance'])->name('deleteSeance');
    Route::post('/stades/{stadeId}/complete', [SuiviDossierController::class, 'completeStade'])->name('completeStade');
    Route::put('/dossier/{id}/cloturer', [SuiviDossierController::class, 'cloturer'])->name('dossier.cloturer');
});


// Routes des honoraires
Route::middleware(['auth'])->prefix('honoraires')->name('honoraires.')->group(function () {
    Route::get('/', [HonoraireController::class, 'index'])->name('index');
    Route::get('/suivi', [HonoraireController::class, 'suivi'])->name('suivi');
    Route::get('/create/{dossierId?}', [HonoraireController::class, 'create'])->name('create');
    Route::post('/', [HonoraireController::class, 'store'])->name('store');
    Route::get('/{id}', [HonoraireController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [HonoraireController::class, 'edit'])->name('edit');
    Route::put('/{id}', [HonoraireController::class, 'update'])->name('update');
    Route::delete('/{id}', [HonoraireController::class, 'destroy'])->name('destroy');
    Route::post('/tranches/{trancheId}/payer', [HonoraireController::class, 'payerTranche'])->name('payer.tranche');
    Route::post('/{id}/recalculer', [HonoraireController::class, 'recalculer'])->name('recalculer');
    Route::get('/tranches/{trancheId}/data', [HonoraireController::class, 'getTrancheData'])->name('tranche.data');
    Route::put('/tranches/{trancheId}/update', [HonoraireController::class, 'updateTranchePaiement'])->name('tranche.update');
});