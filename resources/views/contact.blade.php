@extends('layouts.app')

@section('content')
<style>
    /* ── La bannière unifiée avec l'image claire du campus ── */
    .hero-banner-sub {
        background: linear-gradient(135deg, rgba(15,23,42,0.4) 0%, rgba(109,40,217,0.2) 100%),
                    url('{{ asset("images/campus-default.jpg") }}');
        background-size: cover;
        background-position: center;
        padding: 90px 0;
        text-align: center;
        color: white;
        position: relative;
    }
    .hero-banner-sub h1 {
        font-size: 2.8rem;
        font-weight: 800;
        text-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
        margin-bottom: 10px;
    }
    .hero-banner-sub p {
        color: #ffffff;
        font-size: 1.05rem;
        max-width: 550px;
        margin: 0 auto;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
    }
    .contact-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.4);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 5px 16px;
        border-radius: 20px;
        margin-bottom: 16px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    /* ── Cartes et Formulaire ── */
    .contact-card {
        border-radius: 20px;
        border: 1.5px solid #e5e7eb !important;
        box-shadow: 0 4px 24px rgba(124,58,237,0.07) !important;
        padding: 35px;
        background: white;
    }
    .form-label {
        font-weight: 600;
        color: #0f172a;
        font-size: 0.9rem;
    }
    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px 18px;
        border: 1.5px solid #e5e7eb;
        font-size: 0.92rem;
        font-family: 'Poppins', sans-serif;
        transition: 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 3px rgba(124,58,237,0.12);
    }
    .btn-envoyer {
        background: #7c3aed;
        color: white;
        border: none;
        border-radius: 50px;
        padding: 13px 40px;
        font-size: 0.95rem;
        font-weight: 700;
        width: 100%;
        transition: 0.3s;
        font-family: 'Poppins', sans-serif;
        cursor: pointer;
    }
    .btn-envoyer:hover {
        background: #6d28d9;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(124,58,237,0.3);
    }
    .info-box {
        background: #f8f7ff;
        border-radius: 14px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 12px;
        border: 1.5px solid #ede9fe;
    }
    .info-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: white;
        flex-shrink: 0;
    }
    .info-box small { color: #64748b; }
    .info-box .fw-semibold { color: #0f172a; font-size: 0.9rem; }
    .card-title-violet { color: #0f172a; }
    .card-title-violet i { color: #7c3aed; }
</style>

{{-- BANNIÈRE UNIFIÉE (CAMPUS DEFAULT) --}}
<section class="hero-banner-sub">
    <div class="container">
        <div class="contact-badge">
            <i class="fas fa-headset" style="font-size:0.65rem;"></i>
            Support & Accompagnement
        </div>
        <h1>Nous sommes là pour vous</h1>
        <p>Une question sur votre candidature ou sur nos universités partenaires ? Écrivez-nous !</p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4 justify-content-center">

        {{-- FORMULAIRE --}}
        <div class="col-lg-7">
            <div class="contact-card card">
                <h4 class="fw-bold mb-4 card-title-violet">
                    <i class="fas fa-paper-plane me-2"></i>
                    Envoyez-nous un message
                </h4>

                @if(session('success'))
                    <div class="alert rounded-3 mb-4" style="background:#f0fdf4; border:1.5px solid #86efac; color:#065f46;">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nom complet</label>
                            <input type="text" name="nom" class="form-control" placeholder="Votre nom" value="{{ old('nom') }}" required>
                            @error('nom')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Adresse email</label>
                            <input type="email" name="email" class="form-control" placeholder="votre@email.com" value="{{ old('email') }}" required>
                            @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sujet</label>
                        <select name="sujet" class="form-select" required>
                            <option value="">-- Choisissez un sujet --</option>
                            <option value="Candidature" {{ old('sujet') == 'Candidature' ? 'selected' : '' }}>Question sur une candidature</option>
                            <option value="Université"  {{ old('sujet') == 'Université'  ? 'selected' : '' }}>Informations sur une université</option>
                            <option value="Technique"   {{ old('sujet') == 'Technique'   ? 'selected' : '' }}>Problème technique ou connexion</option>
                            <option value="Autre"       {{ old('sujet') == 'Autre'       ? 'selected' : '' }}>Autre demande</option>
                        </select>
                        @error('sujet')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="6" placeholder="Décrivez votre demande..." required>{{ old('message') }}</textarea>
                        @error('message')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="rgpd" id="rgpd" required>
                        <label class="form-check-label small" style="color:#64748b;" for="rgpd">
                            J'accepte que mes données soient utilisées pour traiter ma demande de contact.
                        </label>
                        @error('rgpd')<br><small class="text-danger">{{ $message }}</small>@enderror
                    </div>

                    <button type="submit" class="btn-envoyer">
                        <i class="fas fa-paper-plane me-2"></i> Envoyer le message
                    </button>
                </form>
            </div>
        </div>

        {{-- COORDONNÉES --}}
        <div class="col-lg-4">
            <div class="contact-card card mb-4">
                <h5 class="fw-bold mb-4 card-title-violet">
                    <i class="fas fa-address-book me-2"></i>
                    Nos coordonnées
                </h5>

                <div class="info-box">
                    <div class="info-icon" style="background:#7c3aed;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <small class="d-block">Email</small>
                        <span class="fw-semibold">contact@educonnect.com</span>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-icon" style="background:#6d28d9;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <small class="d-block">Téléphone</small>
                        <span class="fw-semibold">067*******</span>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-icon" style="background:#a78bfa;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <small class="d-block">Horaires</small>
                        <span class="fw-semibold">Lun - Ven : 9h - 18h</span>
                    </div>
                </div>

                <div class="info-box mb-0">
                    <div class="info-icon" style="background:#5b21b6;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <small class="d-block">Adresse</small>
                        <span class="fw-semibold">RABAT, MAROC</span>
                    </div>
                </div>
            </div>

            {{-- Délai de réponse --}}
            <div class="contact-card card text-center" style="background: linear-gradient(135deg, rgba(15,23,42,0.97) 0%, rgba(109,40,217,0.9) 100%); border-color: transparent !important;">
                <i class="fas fa-clock fa-2x mb-3" style="color:#a78bfa;"></i>
                <h6 class="fw-bold mb-2" style="color:white;">Délai de réponse</h6>
                <p class="small mb-0" style="color:rgba(255,255,255,0.55);">
                    Nous répondons à toutes les demandes dans un délai de
                    <strong style="color:white;">24 à 48 heures</strong> ouvrables.
                </p>
            </div>
        </div>

    </div>
</div>
@endsection