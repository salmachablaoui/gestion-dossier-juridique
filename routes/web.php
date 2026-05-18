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
use App\Http\Controllers\ScanController;
use App\Http\Controllers\Admin\DossierController as AdminDossierController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\Admin\HonoraireController as AdminHonoraireController;
use App\Http\Controllers\CalendrierController;
use App\Http\Controllers\NotificationController;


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

// Routes protégées (Authentification requise)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    
    // Redirections par rôle
    Route::get('/admin/dashboard', function () {
        return redirect()->route('dashboard');
    })->middleware('role:admin');
    
    Route::get('/juriste/dashboard', function () {
        return redirect()->route('dashboard');
    })->middleware('role:juriste');
    
    Route::get('/scan/dashboard', function () {
        return redirect()->route('dashboard');
    })->middleware('role:responsable_scan');
    
    // Dossiers
    Route::resource('dossiers', DossierController::class);
});

// Routes Admin (Rôle admin requis)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Gestion des utilisateurs
    Route::resource('users', UserController::class);
    
    // Gestion des avocats
    Route::resource('avocats', AvocatController::class);
    
    // Gestion des dossiers pour admin
    Route::get('/dossiers', [AdminDossierController::class, 'index'])->name('dossiers.index');
    Route::get('/dossiers/{id}', [AdminDossierController::class, 'show'])->name('dossiers.show');
    Route::get('/dossiers/export/pdf', [AdminDossierController::class, 'exportPDF'])->name('dossiers.export-pdf');
    
    // Gestion des honoraires pour admin (CONSULTATION UNIQUEMENT)
    Route::get('/honoraires', [AdminHonoraireController::class, 'index'])->name('honoraires.index');
    Route::get('/honoraires/{id}', [AdminHonoraireController::class, 'show'])->name('honoraires.show');
    
});

// Routes Suivi des dossiers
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

// Routes Honoraires
Route::middleware(['auth'])->prefix('honoraires')->name('honoraires.')->group(function () {
    Route::get('/', [HonoraireController::class, 'index'])->name('index');
    Route::get('/suivi', [HonoraireController::class, 'suivi'])->name('suivi');
    Route::get('/create/{dossierId?}', [HonoraireController::class, 'create'])->name('create');
    Route::post('/', [HonoraireController::class, 'store'])->name('store');
    Route::get('/{id}', [HonoraireController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [HonoraireController::class, 'edit'])->name('edit');
    Route::put('/{id}', [HonoraireController::class, 'update'])->name('update');
    Route::delete('/{id}', [HonoraireController::class, 'destroy'])->name('destroy');
    
    // Paiement des 2 tranches
    Route::post('/{id}/payer-tranche-1', [HonoraireController::class, 'payerTranche1'])->name('payer.tranche1');
    Route::post('/{id}/payer-tranche-2', [HonoraireController::class, 'payerTranche2'])->name('payer.tranche2');
});

// Routes Scan (Responsable scan)
Route::middleware(['auth'])->prefix('scan')->name('scan.')->group(function () {
    Route::get('/', [ScanController::class, 'index'])->name('index');
    Route::get('/historique', [ScanController::class, 'historique'])->name('historique');
    Route::get('/documents/{dossierId}', [ScanController::class, 'dossierDocuments'])->name('documents');
    Route::post('/documents/{dossierId}/add', [ScanController::class, 'addDocument'])->name('addDocument');
    Route::post('/document/{documentId}/scan', [ScanController::class, 'scanDocument'])->name('scanDocument');
    Route::post('/document/{documentId}/valider', [ScanController::class, 'validerDocument'])->name('validerDocument');
    Route::delete('/document/{documentId}', [ScanController::class, 'deleteDocument'])->name('deleteDocument');
    Route::get('/document/{documentId}/rescanner', [ScanController::class, 'rescanner'])->name('rescanner');
});


// Routes pour les documents (Validation par le juriste)
Route::middleware(['auth'])->prefix('documents')->name('documents.')->group(function () {
    Route::get('/', [DocumentController::class, 'index'])->name('index');
    Route::post('/{id}/valider', [DocumentController::class, 'valider'])->name('valider');
    Route::post('/{id}/rejeter', [DocumentController::class, 'rejeter'])->name('rejeter');
});


// Routes pour les documents (Validation par le juriste)
Route::middleware(['auth'])->prefix('documents')->name('documents.')->group(function () {
    Route::get('/', [App\Http\Controllers\DocumentController::class, 'index'])->name('index');
    Route::post('/{id}/valider', [App\Http\Controllers\DocumentController::class, 'valider'])->name('valider');
    Route::post('/{id}/rejeter', [App\Http\Controllers\DocumentController::class, 'rejeter'])->name('rejeter');
});

// Routes Système (accessibles à tous les rôles)
Route::middleware(['auth'])->prefix('system')->name('system.')->group(function () {
    Route::get('/settings', [SystemController::class, 'settings'])->name('settings');
    Route::post('/settings/update', [SystemController::class, 'updateSettings'])->name('settings.update');
    Route::get('/help', [SystemController::class, 'help'])->name('help');
    Route::post('/help/send', [SystemController::class, 'sendSupportMessage'])->name('help.send');
});

// Routes Juriste - Calendrier
Route::middleware(['auth', 'role:juriste'])->prefix('calendrier')->name('calendrier.')->group(function () {
    Route::get('/', [CalendrierController::class, 'index'])->name('index');
    Route::get('/seance/{id}', [CalendrierController::class, 'getSeanceDetails'])->name('seance.details');
});

// Routes pour les notifications (pour tous les utilisateurs connectés)
Route::middleware(['auth'])->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('mark-read');
    Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('read-all');
});