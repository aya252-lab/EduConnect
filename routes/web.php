<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EcoleController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\CandidatureController; 
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\Admin\AdminEcoleController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\AnnonceController as AdminAnnonceController;
use App\Http\Controllers\Auth\TwoFactorController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. Routes Publiques (L-Page d'accueil o les infos)
// ==========================================
Route::get('/', [EcoleController::class, 'home'])->name('home');

Route::view('/visa-etudiant', 'pages.visa')->name('visa.info');
Route::view('/arrivee-usa', 'pages.arrivee')->name('arrivee.info');
Route::view('/apropos', 'pages.apropos')->name('apropos');

// Contact (هادي الخدمة العادية د صاحبتك كتبقى ف تيساع)
Route::get('/contact', function() {
    return view('pages.contact');
})->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Annonces
Route::get('/annonces', [AnnonceController::class, 'index'])->name('annonces.liste');


// ==========================================
// 2. Ecoles pour les Etudiants 
// ==========================================
Route::prefix('ecoles-list')->name('ecoles.')->group(function () {
    Route::get('/', [EcoleController::class, 'index'])->name('index'); 
    Route::get('/{ecole}', [EcoleController::class, 'show'])->name('show');
});


// ==========================================
// 3. Dashboard Général
// ==========================================
Route::get('/dashboard', function () {
    $ecoles = \App\Models\Ecole::all();
    return view('dashboard', compact('ecoles'));
})->middleware(['auth', 'verified'])->name('dashboard');


// ==========================================
// 4. Routes Admin (Espace Gestion)
// ==========================================
Route::middleware(['auth', 'two-factor'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', function () {
        $ecoles = \App\Models\Ecole::all(); 
        return view('dashboard', compact('ecoles'));
    })->name('dashboard');

    Route::resource('ecoles', AdminEcoleController::class);
    Route::resource('filieres', FiliereController::class);

    // Candidatures Admin
    Route::prefix('candidatures')->name('candidatures.')->controller(CandidatureController::class)->group(function () {
        Route::get('/', 'indexAdmin')->name('index'); 
        Route::patch('/{id}/accepter', 'accepter')->name('accepter');
        Route::patch('/{id}/refuser', 'refuser')->name('refuser');
        Route::patch('/{id}/attente', 'attente')->name('attente');
    });

    Route::delete('/candidatures/{candidature}', [CandidatureController::class, 'destroy'])->name('candidatures.destroy');

    // 👑 الـ Emails ديالك (تفرزو بالـ prefix والـ name باش ما يتخلطوش مع حتى شي حاجة أخرى)
    Route::prefix('emails')->name('emails.')->controller(AdminMessageController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{user}', 'conversation')->name('conversation');
        Route::post('/{user}/envoyer', 'envoyer')->name('envoyer');
    });

    // Annonces admin
    Route::prefix('annonces')->name('annonces.')->controller(AdminAnnonceController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::patch('/{annonce}/toggle', 'toggle')->name('toggle');
        Route::delete('/{annonce}', 'destroy')->name('destroy');
    });
});


// ==========================================
// 5. Messages Étudiant 
// ==========================================
Route::middleware('auth')->prefix('messages')->name('messages.')->controller(MessageController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/envoyer', 'envoyer')->name('envoyer');
});


// ==========================================
// 6. Auth Group (Profile & Inscriptions)
// ==========================================
Route::middleware('auth')->group(function () {
    // Profile (أدمن + طالب)
    Route::controller(ProfileController::class)->prefix('profile')->name('profile.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::patch('/', 'update')->name('update');
        Route::delete('/', 'destroy')->name('destroy');
    });

    // 🎓 Candidatures Étudiant
    Route::controller(CandidatureController::class)->group(function () {
        Route::get('/postuler/{ecole_id}', 'create')->name('candidatures.create');
        Route::post('/postuler', 'store')->name('candidatures.store');
        Route::get('/mes-candidatures', 'mes')->name('candidatures.mes');
    });
});

// 2FA Security
Route::middleware('auth')->group(function () {
    Route::get('/2fa',         [TwoFactorController::class, 'show'])->name('2fa.show');
    Route::get('/2fa/send',    [TwoFactorController::class, 'send'])->name('2fa.send');
    Route::post('/2fa/verify', [TwoFactorController::class, 'verify'])->name('2fa.verify');
    Route::get('/2fa/resend',  [TwoFactorController::class, 'resend'])->name('2fa.resend');
});

require __DIR__.'/auth.php';