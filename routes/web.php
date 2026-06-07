<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EcoleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\SauvegardeController;
use App\Http\Controllers\Admin\AdminEcoleController;
use App\Http\Controllers\Admin\CandidatureController as AdminCandidatureController;
use App\Http\Controllers\Admin\FiliereController as AdminFiliereController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\AnnonceController as AdminAnnonceController;

// ─────────────────────────────────────────────────────────────────────────────
// 1. Pages Publiques
// ─────────────────────────────────────────────────────────────────────────────
Route::get('/', fn() => view('welcome'));
Route::get('/ecoles', [EcoleController::class, 'index'])->name('ecoles.index');
Route::get('/ecoles/{ecole}', [EcoleController::class, 'show'])->name('ecoles.show');
Route::get('/apropos', fn() => view('apropos'))->name('apropos');
Route::get('/contact', fn() => view('contact'))->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// Annonces publiques
Route::get('/annonces', function () {
    $annonces = \App\Models\Annonce::where('active', true)->latest()->get();
    return view('annonces.index', compact('annonces'));
})->name('annonces.index');

// API Autocomplete écoles
Route::get('/api/ecoles/search', function (\Illuminate\Http\Request $request) {
    return response()->json(
        \App\Models\Ecole::where('nom', 'like', $request->input('q', '') . '%')
            ->orWhere('ville', 'like', $request->input('q', '') . '%')
            ->select('id', 'nom', 'ville')
            ->limit(6)
            ->get()
    );
});

// ─────────────────────────────────────────────────────────────────────────────
// 2. Authentification 2FA (accessible après login, avant dashboard)
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/2fa', [TwoFactorController::class, 'show'])->name('2fa.show');
    Route::post('/2fa', [TwoFactorController::class, 'verify'])->name('2fa.verify');
    Route::post('/2fa/resend', [TwoFactorController::class, 'resend'])->name('2fa.resend');
});

// ─────────────────────────────────────────────────────────────────────────────
// 3. Espace Étudiant (auth + verified)
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard étudiant
    Route::get('/dashboard', [CandidatureController::class, 'dashboard'])->name('dashboard');

    // Profil
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // Candidatures
    Route::get('/postuler/{ecole_id}', [CandidatureController::class, 'create'])->name('candidatures.create');
    Route::post('/postuler', [CandidatureController::class, 'store'])->middleware('throttle:5,1')->name('candidatures.store');
    Route::get('/mes-candidatures', [CandidatureController::class, 'mes'])->name('candidatures.mes');
    Route::get('/candidatures/{id}/edit', [CandidatureController::class, 'edit'])->name('candidatures.edit');
    Route::put('/candidatures/{id}', [CandidatureController::class, 'update'])->name('candidatures.update');
    Route::delete('/candidatures/{id}', [CandidatureController::class, 'destroy'])->name('candidatures.destroy');

    // Favoris / Sauvegardes
    Route::post('/sauvegarder/{filiere_id}', [SauvegardeController::class, 'toggle'])->name('sauvegardes.toggle');
    Route::get('/mes-favoris', [SauvegardeController::class, 'index'])->name('sauvegardes.index');
});

// ─────────────────────────────────────────────────────────────────────────────
// 4. Espace Admin
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Gestion Écoles
    Route::resource('ecoles', AdminEcoleController::class);

    // Gestion Filières
    Route::resource('filieres', AdminFiliereController::class);
    Route::patch('/filieres/{id}/toggle', [AdminFiliereController::class, 'toggleActive'])->name('filieres.toggle');

    // Gestion Candidatures
    Route::prefix('candidatures')->name('candidatures.')->group(function () {
        Route::get('/', [AdminCandidatureController::class, 'index'])->name('index');
        Route::get('/{candidature}', [AdminCandidatureController::class, 'show'])->name('show');
        Route::patch('/{candidature}/accepter', [AdminCandidatureController::class, 'accepter'])->name('accepter');
        Route::patch('/{candidature}/refuser', [AdminCandidatureController::class, 'refuser'])->name('refuser');
        Route::patch('/{candidature}/attente', [AdminCandidatureController::class, 'attente'])->name('attente');
        Route::get('/{candidature}/document', [AdminCandidatureController::class, 'downloadDocument'])->name('document');
    });

    // Messagerie Admin ↔ Étudiants
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::get('/{user}', [MessageController::class, 'conversation'])->name('conversation');
        Route::post('/{user}/envoyer', [MessageController::class, 'envoyer'])->name('envoyer');
    });

    // Annonces
    Route::prefix('annonces')->name('annonces.')->group(function () {
        Route::get('/', [AdminAnnonceController::class, 'index'])->name('index');
        Route::get('/create', [AdminAnnonceController::class, 'create'])->name('create');
        Route::post('/', [AdminAnnonceController::class, 'store'])->name('store');
        Route::patch('/{annonce}/toggle', [AdminAnnonceController::class, 'toggle'])->name('toggle');
        Route::delete('/{annonce}', [AdminAnnonceController::class, 'destroy'])->name('destroy');
    });
});

require __DIR__.'/auth.php';