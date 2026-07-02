<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ParentAuthController;
use App\Http\Controllers\API\ParentDashboardController;
use App\Http\Controllers\API\ParentPaiementController;
use App\Http\Controllers\API\ParentNoteController;
use App\Http\Controllers\API\ParentAbsenceController;
use App\Http\Controllers\API\ParentAnnonceController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API is running'
    ]);
});
// --- ROUTES PUBLIQUES ---
Route::post('/login', [ParentAuthController::class, 'login']);

// --- ROUTES SOUS SANCTUM (AUTHENTIFIÉES) ---
Route::middleware('auth:sanctum')->group(function () {
    
    // Le parent peut TOUJOURS se déconnecter ou changer son mot de passe initial
    Route::post('/logout', [ParentAuthController::class, 'logout']);
    Route::post('/parent/change-password', [ParentAuthController::class, 'updatePassword']);

    Route::get('/parent/profil', [ParentDashboardController::class, 'profil']); // infos du parent

    // ✅ NOUVELLES ROUTES POUR LES NOTIFICATIONS
    Route::get('/notifications', [ParentAnnonceController::class, 'notifications']);
    Route::post('/notifications/marquer-tout-lu', [ParentAnnonceController::class, 'marquerToutCommeLu']);


    // --- ROUTES BLOQUÉES TANT QUE LE MOT DE PASSE INITIAL N'EST PAS CHANGÉ ---
    Route::middleware('password.changed')->group(function () {
        
        // --- DASHBOARD ---
        Route::get('/parent/enfants', [ParentDashboardController::class, 'mesEnfants']);
        Route::get('/eleve/{id}/resume', [ParentDashboardController::class, 'resumeEnfant']);
        
        // --- NOTES ---
        Route::get('/enfants/{id}/notes', [ParentNoteController::class, 'index']);
        
        // --- PAIEMENTS ---
        Route::get('/enfants/{id}/paiements', [ParentPaiementController::class, 'index']);
        Route::get('/paiements/{id}/recu', [ParentPaiementController::class, 'downloadRecu']);
        
        // --- ABSENCES ---
        Route::get('/enfants/{id}/absences', [ParentAbsenceController::class, 'index']);
        
        // --- ANNONCES ---
        Route::get('/annonces', [ParentAnnonceController::class, 'index']);
        Route::post('/annonces/{id}/lue', [ParentAnnonceController::class, 'marquerCommeLue']);
        
    });
});