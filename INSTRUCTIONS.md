# ══════════════════════════════════════
# 2FA – Instructions d'intégration
# ══════════════════════════════════════

## 1. MIGRATION
php artisan migrate

## 2. ROUTES – Ajouter dans routes/web.php
# (avant les autres routes auth)

use App\Http\Controllers\Auth\TwoFactorController;

Route::middleware('auth')->group(function () {
    Route::get('/2fa',         [TwoFactorController::class, 'show'])->name('2fa.show');
    Route::get('/2fa/send',    [TwoFactorController::class, 'send'])->name('2fa.send');
    Route::post('/2fa/verify', [TwoFactorController::class, 'verify'])->name('2fa.verify');
    Route::get('/2fa/resend',  [TwoFactorController::class, 'resend'])->name('2fa.resend');
});

## 3. MIDDLEWARE – Enregistrer dans bootstrap/app.php
# Laravel 12 – dans bootstrap/app.php:

->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'two-factor' => \App\Http\Middleware\TwoFactorMiddleware::class,
    ]);
})

## 4. APPLIQUER LE MIDDLEWARE sur les routes admin
# Dans routes/web.php, modifier le group admin:

Route::middleware(['auth', 'two-factor'])->prefix('admin')->name('admin.')->group(function () {
    // ... tes routes admin
});

## 5. LOGOUT – Reset two_factor_verified
# Dans AuthenticatedSessionController@destroy, ajouter avant logout:

Auth::user()->update(['two_factor_verified' => false]);

## 6. CONFIG MAIL – Dans .env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=ton-email@gmail.com
MAIL_PASSWORD=ton-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=ton-email@gmail.com
MAIL_FROM_NAME="EduConnect"

## 7. USER MODEL – Ajouter dans $fillable
'two_factor_code',
'two_factor_expires_at',
'two_factor_verified',
