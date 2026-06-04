<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EcoleController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\Admin\AdminEcoleController;
use App\Http\Controllers\Admin\CandidatureController as AdminCandidatureController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\AnnonceController as AdminAnnonceController;
use Illuminate\Support\Facades\Route;

// 1. Routes Publiques
Route::get('/', [EcoleController::class, 'home'])->name('home');

Route::view('/visa-etudiant', 'pages.visa')->name('visa.info');
Route::view('/arrivee-usa', 'pages.arrivee')->name('arrivee.info');
Route::view('/apropos', 'pages.apropos')->name('apropos');
Route::get('/contact', function() {
    return view('pages.contact');
})->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/annonces', [AnnonceController::class, 'index'])->name('annonces.liste');

// 2. Ecoles pour les Etudiants
Route::prefix('ecoles-list')->name('ecoles.')->group(function () {
    Route::get('/', [EcoleController::class, 'index'])->name('index');
    Route::get('/{ecole}', [EcoleController::class, 'show'])->name('show');
});

// 3. Dashboard Général
Route::get('/dashboard', function () {
    $ecoles = \App\Models\Ecole::all();
    return view('dashboard', compact('ecoles'));
})->middleware(['auth', 'verified'])->name('dashboard');

// 4. Routes Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('ecoles', AdminEcoleController::class);
    Route::resource('filieres', FiliereController::class);

    // Candidatures admin
    Route::prefix('candidatures')->name('candidatures.')->group(function () {
        Route::get('/', [AdminCandidatureController::class, 'index'])->name('index');
        Route::patch('/{candidature}/accepter', [AdminCandidatureController::class, 'accepter'])->name('accepter');
        Route::patch('/{candidature}/refuser', [AdminCandidatureController::class, 'refuser'])->name('refuser');
        Route::patch('/{candidature}/attente', [AdminCandidatureController::class, 'attente'])->name('attente');
        Route::delete('/candidatures/{candidature}', [CandidatureController::class, 'destroy'])->name('candidatures.destroy');
    });

    // Messages admin
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [AdminMessageController::class, 'index'])->name('index');
        Route::get('/{user}', [AdminMessageController::class, 'conversation'])->name('conversation');
        Route::post('/{user}/envoyer', [AdminMessageController::class, 'envoyer'])->name('envoyer');
    });

    // Annonces admin
    Route::prefix('annonces')->name('annonces.')->group(function () {
        Route::get('/', [AdminAnnonceController::class, 'index'])->name('index');
        Route::get('/create', [AdminAnnonceController::class, 'create'])->name('create');
        Route::post('/', [AdminAnnonceController::class, 'store'])->name('store');
        Route::patch('/{annonce}/toggle', [AdminAnnonceController::class, 'toggle'])->name('toggle');
        Route::delete('/{annonce}', [AdminAnnonceController::class, 'destroy'])->name('destroy');
    });
});

// 5. Messages Étudiant ✅ مستقلين — بلا double prefix
Route::middleware('auth')->prefix('messages')->name('messages.')->group(function () {
    Route::get('/', [MessageController::class, 'index'])->name('index');
    Route::post('/envoyer', [MessageController::class, 'envoyer'])->name('envoyer');
});

// 6. Auth Group
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/postuler/{ecole_id}', [CandidatureController::class, 'create'])->name('candidatures.create');
    Route::post('/postuler', [CandidatureController::class, 'store'])->name('candidatures.store');
    Route::get('/mes-candidatures', [CandidatureController::class, 'mes'])->name('candidatures.mes');
});

require __DIR__.'/auth.php';