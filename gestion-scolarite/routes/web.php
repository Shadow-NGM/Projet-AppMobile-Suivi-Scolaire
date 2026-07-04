<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReleveController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\ClasseMatiereController;
use App\Http\Controllers\AffectationController;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\EnseignantDashboardController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\AbsenceController; 
use App\Http\Controllers\AnnonceController;

// --- 1. ROUTES PUBLIQUES ---
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- 2. ESPACE GESTIONNAIRE ---
Route::middleware(['auth', 'role:gestionnaire'])->prefix('gestionnaire')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('gestionnaire.dashboard');

    // Relevés (accessible depuis l'espace gestionnaire)
    Route::get('/releves', [ReleveController::class, 'index'])
        ->name('releves.index');
    Route::get('/releves/generer', [ReleveController::class, 'show'])
        ->name('releves.show');

    // Classes
    Route::get('/classes', [ClasseController::class, 'index'])
        ->name('classes.index');
    Route::get('/classes/creer', [ClasseController::class, 'create'])
        ->name('classes.create');
    Route::post('/classes/stocker', [ClasseController::class, 'store'])
        ->name('classes.store');

    // Programme des classes (classe_matieres)
    Route::get('/classe-matieres', [ClasseMatiereController::class, 'index'])
        ->name('classe_matieres.index');
    Route::get('/classe-matieres/creer', [ClasseMatiereController::class, 'create'])
        ->name('classe_matieres.create');
    Route::post('/classe-matieres/stocker', [ClasseMatiereController::class, 'store'])
        ->name('classe_matieres.store');
    Route::delete('/classe-matieres/{id}', [ClasseMatiereController::class, 'destroy'])
        ->name('classe_matieres.destroy');

    // Affectations
    Route::get('/affectations', [AffectationController::class, 'index'])
        ->name('affectations.index');
    Route::get('/affectations/creer', [AffectationController::class, 'create'])
        ->name('affectations.create');
    Route::post('/affectations/stocker', [AffectationController::class, 'store'])
        ->name('affectations.store');
    Route::delete('/affectations/{id}', [AffectationController::class, 'destroy'])
        ->name('affectations.destroy');

    // Élèves
    Route::get('/eleves', [EleveController::class, 'index'])
        ->name('eleves.index');
    Route::get('/eleves/creer', [EleveController::class, 'create'])
        ->name('eleves.create');
    Route::post('/eleves/stocker', [EleveController::class, 'store'])
        ->name('eleves.store');
    Route::get('/eleves/{id}', [EleveController::class, 'show'])
        ->name('eleves.show');
    Route::get('/eleves/{id}/modifier', [EleveController::class, 'edit'])
        ->name('eleves.edit');
    Route::put('/eleves/{id}', [EleveController::class, 'update'])
        ->name('eleves.update');
    Route::delete('/eleves/{id}', [EleveController::class, 'destroy'])
        ->name('eleves.destroy');
    //Routes pour lier/délier les comptes parents depuis l'edit de l'élève
    Route::post('/eleves/{id}/parents/associer', [EleveController::class, 'attachParent'])->name('eleves.parents.attach');
    Route::delete('/eleves/{id}/parents/{parent_id}/detacher', [EleveController::class, 'detachParent'])->name('eleves.parents.detach');

    // Paiements
    Route::get('/paiements', [PaiementController::class, 'index'])
        ->name('paiements.index');
    Route::get('/paiements/creer', [PaiementController::class, 'create'])
        ->name('paiements.create');
    Route::post('/paiements/stocker', [PaiementController::class, 'store'])
        ->name('paiements.store');
    // IMPORTANT : recu AVANT {id} sinon Laravel confond "recu" avec un ID
    Route::get('/paiements/recu/{id}', [PaiementController::class, 'showRecu'])
        ->name('paiements.recu');

    // Enseignants
    Route::get('/enseignants', [EnseignantController::class, 'index'])
        ->name('enseignants.index');
    Route::get('/enseignants/creer', [EnseignantController::class, 'create'])
        ->name('enseignants.create');
    Route::post('/enseignants/stocker', [EnseignantController::class, 'store'])
        ->name('enseignants.store');
    Route::get('/enseignants/{id}/modifier', [EnseignantController::class, 'edit'])
        ->name('enseignants.edit');
    Route::put('/enseignants/{id}', [EnseignantController::class, 'update'])
        ->name('enseignants.update');
    Route::delete('/enseignants/{id}', [EnseignantController::class, 'destroy'])
        ->name('enseignants.destroy');

    // Matières
    Route::get('/matieres', [MatiereController::class, 'index'])
        ->name('matieres.index');
    Route::get('/matieres/creer', [MatiereController::class, 'create'])
        ->name('matieres.create');
    Route::post('/matieres/stocker', [MatiereController::class, 'store'])
        ->name('matieres.store');
    Route::get('/matieres/{id}/modifier', [MatiereController::class, 'edit'])
        ->name('matieres.edit');
    Route::put('/matieres/{id}', [MatiereController::class, 'update'])
        ->name('matieres.update');
    Route::delete('/matieres/{id}', [MatiereController::class, 'destroy'])
        ->name('matieres.destroy');
    
    //Routes pour la consultation des notes et classements
    Route::get('/classes/{ecole_classe_id}/notes', [NoteController::class, 'indexGestionnaire'])
        ->name('gestionnaire.notes.index');
        
    Route::get('/classes/{ecole_classe_id}/classement', [NoteController::class, 'classementGestionnaire'])
    ->name('gestionnaire.notes.classement');

    // Écran de suivi global et modification/justification (Réservé au Gestionnaire)
    Route::get('/absences', [AbsenceController::class, 'index'])->name('absences.index');
    Route::get('/absences/{id}', [AbsenceController::class, 'show'])->name('absences.show');
    Route::put('/absences/{id}/modifier', [AbsenceController::class, 'update'])->name('absences.update'); // Pour enregistrer la justification

    // Annonces & Notifications (Espace Gestionnaire)
    Route::get('/annonces', [AnnonceController::class, 'index'])->name('annonces.index');
    Route::get('/annonces/creer', [AnnonceController::class, 'create'])->name('annonces.create');
    Route::post('/annonces/stocker', [AnnonceController::class, 'store'])->name('annonces.store');
    Route::delete('/annonces/{id}', [AnnonceController::class, 'destroy'])->name('annonces.destroy');

    // Réinitialiser le mot de passe d'un parent
    Route::put('/eleves/{eleveId}/parents/{parentId}/reset-password', [EleveController::class, 'resetParentPassword'])
    ->name('eleves.parents.reset-password');
    
});

// --- 3. ESPACE ENSEIGNANT ---
Route::middleware(['auth', 'role:enseignant'])->prefix('enseignant')->group(function () {

    Route::get('/dashboard', [EnseignantDashboardController::class, 'index'])
    ->name('enseignant.dashboard');

    Route::get('/notes', [NoteController::class, 'index'])
        ->name('notes.index');
    Route::get('/notes/saisir', [NoteController::class, 'create'])
        ->name('notes.create');
    Route::post('/notes/stocker', [NoteController::class, 'store'])
        ->name('notes.store');
    // Classement  
    Route::get('/notes/classement', [NoteController::class, 'classement'])
    ->name('notes.classement');

    // Écran pour faire l'appel (Réservé à l'Enseignant)
    Route::get('/absences/saisir', [AbsenceController::class, 'create'])->name('absences.create');
    Route::post('/absences/stocker', [AbsenceController::class, 'store'])->name('absences.store');

});