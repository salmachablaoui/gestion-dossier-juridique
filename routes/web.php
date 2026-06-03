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
use App\Http\Controllers\Admin\ClientController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==================== ROUTES PUBLIQUES ====================
Route::get('/', function () {
    return view('landing');
})->name('landing');

// ==================== ROUTES D'AUTHENTIFICATION ====================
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

// ==================== ROUTES PROTEGEES (AUTHENTIFICATION REQUISE) ====================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    
    // Redirections par rôle (compatibilité)
    Route::get('/admin/dashboard', function () {
        return redirect()->route('dashboard');
    })->middleware('role:admin');
    
    Route::get('/juriste/dashboard', function () {
        return redirect()->route('dashboard');
    })->middleware('role:juriste');
    
    Route::get('/scan/dashboard', function () {
        return redirect()->route('dashboard');
    })->middleware('role:responsable_scan');
    
    // ==================== ROUTES DOSSIERS (Juriste) ====================
    Route::get('/dossiers/debug', [DossierController::class, 'debug'])->name('dossiers.debug');
    Route::resource('dossiers', DossierController::class);
});

// ==================== ROUTES ADMIN (RÔLE ADMIN REQUIS) ====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Gestion des utilisateurs
    Route::resource('users', UserController::class);
    
    // Gestion des avocats
    Route::resource('avocats', AvocatController::class);
    
    // Gestion des clients
    Route::resource('clients', ClientController::class);
    
    // Gestion des dossiers pour admin
    Route::get('/dossiers', [AdminDossierController::class, 'index'])->name('dossiers.index');
    Route::get('/dossiers/{id}', [AdminDossierController::class, 'show'])->name('dossiers.show');
    Route::get('/dossiers/export/pdf', [AdminDossierController::class, 'exportPDF'])->name('dossiers.export-pdf');
    
    // Gestion des honoraires pour admin (CONSULTATION UNIQUEMENT)
    Route::get('/honoraires', [AdminHonoraireController::class, 'index'])->name('honoraires.index');
    Route::get('/honoraires/{id}', [AdminHonoraireController::class, 'show'])->name('honoraires.show');
});

// ==================== ROUTES SUIVI DES DOSSIERS ====================
Route::middleware(['auth'])->prefix('suivi')->name('suivi.')->group(function () {
    Route::get('/', [SuiviDossierController::class, 'index'])->name('index');
    Route::get('/{id}', [SuiviDossierController::class, 'show'])->name('show');
    
    // Routes pour les séances
    Route::get('/seances/{seanceId}/data', [SuiviDossierController::class, 'getSeanceData'])->name('seances.data');
    Route::post('/stades/{stadeId}/seances', [SuiviDossierController::class, 'addSeance'])->name('addSeance');
    Route::put('/seances/{seanceId}', [SuiviDossierController::class, 'updateSeance'])->name('updateSeance');
    Route::delete('/seances/{seanceId}', [SuiviDossierController::class, 'deleteSeance'])->name('deleteSeance');
    
    // Routes pour les stades
    Route::post('/stades/{stadeId}/complete', [SuiviDossierController::class, 'completeStade'])->name('completeStade');
    
    // Routes pour le dossier
    Route::post('/dossier/{id}/suspendre', [SuiviDossierController::class, 'suspendreDossier'])->name('dossier.suspendre');
    Route::post('/dossier/{id}/reprendre', [SuiviDossierController::class, 'reprendreDossier'])->name('dossier.reprendre');
    Route::put('/dossier/{id}/cloturer', [SuiviDossierController::class, 'cloturer'])->name('dossier.cloturer');
    Route::post('/dossier/{id}/reouvrir', [SuiviDossierController::class, 'reouvrir'])->name('dossier.reouvrir');
});

// ==================== ROUTES DOCUMENTS ====================
Route::middleware(['auth'])->prefix('documents')->name('documents.')->group(function () {
    Route::get('/', [DocumentController::class, 'index'])->name('index');
    Route::get('/{id}', [DocumentController::class, 'show'])->name('show');
    Route::post('/{id}/valider', [DocumentController::class, 'valider'])->name('valider');
    Route::post('/{id}/rejeter', [DocumentController::class, 'rejeter'])->name('rejeter');
});

// ==================== ROUTES HONORAIRES (Juriste) ====================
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

// ==================== ROUTES SCAN (Responsable scan) ====================
Route::middleware(['auth', 'role:responsable_scan'])->prefix('scan')->name('scan.')->group(function () {
    Route::get('/', [ScanController::class, 'index'])->name('index');
    Route::get('/historique', [ScanController::class, 'historique'])->name('historique');
    Route::get('/documents/{dossierId}', [ScanController::class, 'dossierDocuments'])->name('documents');
    Route::post('/documents/{dossierId}/add', [ScanController::class, 'addDocument'])->name('addDocument');
    Route::post('/document/{documentId}/scan', [ScanController::class, 'scanDocument'])->name('scanDocument');
    Route::delete('/document/{documentId}', [ScanController::class, 'deleteDocument'])->name('deleteDocument');
    Route::post('/document/{documentId}/rescanner', [ScanController::class, 'rescanner'])->name('rescanner');
});

// ==================== ROUTES SYSTEME ====================
Route::middleware(['auth'])->prefix('system')->name('system.')->group(function () {
    Route::get('/settings', [SystemController::class, 'settings'])->name('settings');
    Route::post('/settings/update', [SystemController::class, 'updateSettings'])->name('settings.update');
    Route::get('/help', [SystemController::class, 'help'])->name('help');
    Route::post('/help/send', [SystemController::class, 'sendSupportMessage'])->name('help.send');
});

// ==================== ROUTES CALENDRIER (Juriste) ====================
Route::middleware(['auth', 'role:juriste'])->prefix('calendrier')->name('calendrier.')->group(function () {
    Route::get('/', [CalendrierController::class, 'index'])->name('index');
    Route::get('/seance/{id}', [CalendrierController::class, 'getSeanceDetails'])->name('seance.details');
});

// ==================== ROUTES NOTIFICATIONS ====================
Route::middleware(['auth'])->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('mark-read');
    Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('read-all');
});