@extends('layouts.app')

@section('content')
<style>
    .two-factor-card {
        max-width: 440px;
        margin: 80px auto;
        background: white;
        border-radius: 20px;
        padding: 48px 40px;
        box-shadow: 0 20px 60px rgba(124,58,237,0.12);
        border: 1.5px solid #e5e7eb;
        text-align: center;
    }
    .shield-icon {
        width: 70px; height: 70px;
        background: #ede9fe;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 24px;
        font-size: 28px;
        color: #7c3aed;
    }
    .two-factor-card h2 {
        font-size: 1.5rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }
    .two-factor-card p {
        color: #64748b;
        font-size: 0.875rem;
        margin-bottom: 32px;
        line-height: 1.6;
    }
    .code-input {
        width: 100%;
        text-align: center;
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: 12px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px;
        color: #0f172a;
        outline: none;
        transition: border-color 0.2s;
    }
    .code-input:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 3px rgba(124,58,237,0.1);
    }
    .btn-verify {
        width: 100%;
        background: #7c3aed;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 700;
        font-size: 0.95rem;
        cursor: pointer;
        margin-top: 20px;
        transition: 0.2s;
    }
    .btn-verify:hover {
        background: #6d28d9;
        box-shadow: 0 6px 20px rgba(124,58,237,0.3);
    }
    .resend-link {
        color: #7c3aed;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }
    .resend-link:hover { text-decoration: underline; }
</style>

<div class="container">
    <div class="two-factor-card">

        <div class="shield-icon">
            <i class="fas fa-shield-alt"></i>
        </div>

        <h2>Vérification 2FA</h2>
        <p>Un code de vérification a été envoyé à votre adresse email. Saisissez-le ci-dessous pour accéder au back-office.</p>

        {{-- Messages d'erreur --}}
        @if ($errors->any())
            <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:10px; padding:12px; margin-bottom:20px;">
                <p style="color:#dc2626; font-size:0.85rem; margin:0;">{{ $errors->first() }}</p>
            </div>
        @endif

        {{-- Message de succès --}}
        @if (session('success'))
            <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px; margin-bottom:20px;">
                <p style="color:#16a34a; font-size:0.85rem; margin:0;">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Formulaire --}}
        <form method="POST" action="{{ route('2fa.verify') }}">
            @csrf
            <input
                type="text"
                name="code"
                class="code-input"
                placeholder="000000"
                maxlength="6"
                autofocus
                inputmode="numeric"
                pattern="[0-9]*"
            >
            <button type="submit" class="btn-verify">
                <i class="fas fa-check-circle me-2"></i> Vérifier le code
            </button>
        </form>

        <div class="mt-4">
            <p style="color:#94a3b8; font-size:0.8rem; margin-bottom:8px;">Vous n'avez pas reçu le code ?</p>
            <form method="POST" action="{{ route('2fa.resend') }}">
                @csrf
                <button type="submit" class="resend-link" style="background:none; border:none; padding:0;">
                    <i class="fas fa-redo me-1"></i> Renvoyer un nouveau code
                </button>
            </form>
        </div>

    </div>
</div>
@endsection