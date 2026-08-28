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
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\ChatbotController;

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
    Route::match(['PUT', 'PATCH'], '/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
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


    Route::get('/calendrier', [App\Http\Controllers\Admin\CalendrierController::class, 'index'])->name('calendrier.index');
    Route::get('/calendrier/seance/{id}', [App\Http\Controllers\Admin\CalendrierController::class, 'getSeanceDetails'])->name('calendrier.seance.details');
});

// ==================== ROUTES SUIVI DES DOSSIERS ====================
Route::middleware(['auth'])->prefix('suivi')->name('suivi.')->group(function () {

    // ── Index ──────────────────────────────────────────────────────────
    Route::get('/', [SuiviDossierController::class, 'index'])->name('index');

    // ==================== SÉANCES ====================
    // ⚠️ Toutes les routes spécifiques AVANT /{id}

    // Formulaire de création
    Route::get('/stades/{stadeId}/seances/create', [SuiviDossierController::class, 'createSeance'])
        ->name('seances.create');

    // Enregistrement
    Route::post('/stades/{stadeId}/seances', [SuiviDossierController::class, 'addSeance'])
        ->name('seances.store');

    // Formulaire d'édition
    Route::get('/seances/{seanceId}/edit', [SuiviDossierController::class, 'editSeance'])
        ->name('seances.edit');

    // ✅ Mise à jour — PUT + PATCH pour compatibilité @method('PUT')
    Route::match(['PUT', 'PATCH'], '/seances/{seanceId}', [SuiviDossierController::class, 'updateSeance'])
        ->name('seances.update');

    // Suppression séance
    Route::delete('/seances/{seanceId}', [SuiviDossierController::class, 'deleteSeance'])
        ->name('seances.delete');

    // Suppression pièce jointe
    Route::delete('/seances/{seanceId}/pieces/{index}', [SuiviDossierController::class, 'deletePieceJointe'])
        ->name('seances.pieces.delete');

    // Données séance (API interne)
    Route::get('/seances/{seanceId}/data', [SuiviDossierController::class, 'getSeanceData'])
        ->name('seances.data');

    // ==================== STADES ====================
    Route::post('/stades/{stadeId}/complete', [SuiviDossierController::class, 'completeStade'])
        ->name('stades.complete');

    // ==================== ACTIONS DOSSIER ====================
    Route::post('/dossiers/{id}/suspendre', [SuiviDossierController::class, 'suspendreDossier'])
        ->name('dossiers.suspendre');
    Route::post('/dossiers/{id}/reprendre', [SuiviDossierController::class, 'reprendreDossier'])
        ->name('dossiers.reprendre');
    Route::post('/dossiers/{id}/cloturer', [SuiviDossierController::class, 'cloturer'])
        ->name('dossiers.cloturer');
    Route::post('/dossiers/{id}/reouvrir', [SuiviDossierController::class, 'reouvrir'])
        ->name('dossiers.reouvrir');

    // ── Show dossier — EN DERNIER car /{id} est un catch-all ──────────
    Route::get('/{id}', [SuiviDossierController::class, 'show'])->name('show');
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
    Route::get('/',                          [HonoraireController::class, 'index'])->name('index');
    Route::get('/suivi',                     [HonoraireController::class, 'suivi'])->name('suivi');
    Route::get('/create/{dossierId?}',       [HonoraireController::class, 'create'])->name('create');
    Route::post('/',                         [HonoraireController::class, 'store'])->name('store');
    Route::get('/{id}',                      [HonoraireController::class, 'show'])->name('show');
    Route::get('/{id}/edit',                 [HonoraireController::class, 'edit'])->name('edit');
    Route::put('/{id}',                      [HonoraireController::class, 'update'])->name('update');
    Route::delete('/{id}',                   [HonoraireController::class, 'destroy'])->name('destroy');
 
    // Paiements par stade (nouvelles routes adaptées)
    Route::post('/{id}/payer-t1/{stade}',    [HonoraireController::class, 'payerT1'])->name('payer.t1');
    Route::post('/{id}/payer-t2/{stade}',    [HonoraireController::class, 'payerT2'])->name('payer.t2');
 
    // Activation d'un nouveau stade
    Route::post('/{id}/activer-stade/{stade}', [HonoraireController::class, 'activerStade'])->name('activer.stade');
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
    // Page unique : Paramètres & Aide (fusionnée)
    Route::get('/settings', [SystemController::class, 'settings'])->name('settings');
    Route::post('/settings/update', [SystemController::class, 'updateSettings'])->name('settings.update');
    Route::post('/help/send', [SystemController::class, 'sendSupportMessage'])->name('help.send');
});

// Redirection de /help vers /settings pour compatibilité
Route::get('/help', function () {
    return redirect()->route('system.settings');
})->name('system.help')->middleware('auth');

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
    Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
    Route::delete('/destroy-all', [NotificationController::class, 'destroyAll'])->name('destroy-all');
});

// ============================================
// ROUTES CHATBOT (Juriste & Admin uniquement)
// ============================================
Route::middleware(['auth', 'role:juriste,admin'])->prefix('chatbot')->group(function () {
    
    // Envoyer un message
    Route::post('/message', [ChatbotController::class, 'chat'])
        ->name('chatbot.message');
    
    // Récupérer les suggestions
    Route::get('/suggestions', [ChatbotController::class, 'suggestions'])
        ->name('chatbot.suggestions');
    
    // Vérifier la santé du service
    Route::get('/health', [ChatbotController::class, 'health'])
        ->name('chatbot.health');
});

// Route test temporaire - à supprimer après debug
Route::withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])->group(function () {
    Route::post('/chatbot/test', function(\Illuminate\Http\Request $request) {
        try {
            $response = \Illuminate\Support\Facades\Http::timeout(30)
                ->post('http://localhost:8001/chat', [
                    'question' => $request->input('question', 'test'),
                ]);
            return response()->json([
                'fastapi_status' => $response->status(),
                'fastapi_response' => $response->json(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    });
});