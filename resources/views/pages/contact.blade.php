@extends('layouts.app')

@section('content')

<style>
    :root {
        --edu-violet: #7c3aed;
        --edu-violet-light: #f3f0ff;
        --edu-violet-dark: #6d28d9;
        --edu-border: #e5e7eb;
        --edu-bg: #f4f4f8;
        --edu-text: #1a1a2e;
        --edu-muted: #6b7280;
        --edu-green: #059669;
        --edu-green-light: #d1fae5;
    }
    body { background: var(--edu-bg) !important; }
    .page-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #2d1b69 60%, #4c1d95 100%);
        padding: 3rem 0; color: white; text-align: center;
    }
    .contact-card {
        background: white; border-radius: 20px;
        border: 1px solid var(--edu-border);
        box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        padding: 2.5rem; max-width: 1000px; margin: -40px auto 0;
        position: relative; z-index: 10;
    }
    .form-label { font-size: 13px; font-weight: 600; color: var(--edu-text); margin-bottom: 6px; }
    .form-control {
        border: 2px solid var(--edu-border); border-radius: 10px;
        font-size: 14px; padding: 10px 14px; transition: 0.15s;
    }
    .form-control:focus {
        border-color: var(--edu-violet);
        box-shadow: 0 0 0 3px rgba(124,58,237,0.1);
        outline: none;
    }
    .btn-send {
        background: var(--edu-violet); color: white;
        border: none; border-radius: 24px; padding: 12px 35px;
        font-size: 14px; font-weight: 600; width: 100%;
        cursor: pointer; transition: 0.15s;
    }
    .btn-send:hover { background: var(--edu-violet-dark); }
    .info-box {
        background: var(--edu-violet-light); border-radius: 12px;
        padding: 1rem 1.2rem; display: flex; align-items: center; gap: 12px;
        margin-bottom: 12px;
    }
    .info-icon {
        width: 40px; height: 40px; border-radius: 10px;
        background: var(--edu-violet); color: white;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; flex-shrink: 0;
    }
    .info-label { font-size: 11px; color: var(--edu-muted); font-weight: 500; }
    .info-value { font-size: 14px; font-weight: 600; color: var(--edu-text); }
    .alert-success-edu {
        background: var(--edu-green-light); border: 1px solid #6ee7b7;
        color: var(--edu-green); border-radius: 10px;
        padding: 12px 16px; font-size: 14px; font-weight: 500;
        margin-bottom: 1.5rem; display: flex; align-items: center; gap: 8px;
    }
</style>

{{-- Hero --}}
<div class="page-hero">
    <div class="container">
        <h3 class="fw-bold mb-2">
            <i class="fas fa-envelope me-2"></i> Contactez-nous
        </h3>
        <p class="mb-0" style="opacity:0.75; font-size:14px;">
            Notre équipe est là pour répondre à toutes vos questions
        </p>
    </div>
</div>

<div class="container pb-5">
    <div class="contact-card">

        @if(session('success'))
        <div class="alert-success-edu">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif

        <div class="row g-4">

            {{-- Infos --}}
            <div class="col-md-4">
                <h6 class="fw-bold mb-3" style="color:var(--edu-text);">
                    <i class="fas fa-address-card me-2" style="color:var(--edu-violet);"></i>
                    Nos coordonnées
                </h6>

                <div class="info-box">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <div class="info-label">Email</div>
                        <div class="info-value">contact@educonnect.com</div>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-icon"><i class="fas fa-phone"></i></div>
                    <div>
                        <div class="info-label">Téléphone</div>
                        <div class="info-value">067*******</div>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <div class="info-label">Horaires</div>
                        <div class="info-value">Lun - Ven : 9h – 18h</div>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <div class="info-label">Adresse</div>
                        <div class="info-value">RABAT, MAROC</div>
                    </div>
                </div>

                {{-- ✅ Délai de réponse --}}
                <div class="mt-3 p-3 rounded-3 text-center text-white"
                     style="background: linear-gradient(135deg, #4c1d95, #7c3aed);">
                    <i class="fas fa-clock fa-2x mb-2 d-block" style="opacity:0.85;"></i>
                    <div class="fw-bold mb-1">Délai de réponse</div>
                    <small style="opacity:0.85;">
                        Nous répondons à toutes les demandes dans un délai de
                        <strong>24 à 48 heures</strong> ouvrables.
                    </small>
                </div>

            </div>

            {{-- Form --}}
            <div class="col-md-8">
                <h6 class="fw-bold mb-3" style="color:var(--edu-text);">
                    <i class="fas fa-paper-plane me-2" style="color:var(--edu-violet);"></i>
                    Envoyez-nous un message
                </h6>

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">
                                <i class="fas fa-user me-1" style="color:var(--edu-violet)"></i> Nom
                            </label>
                            <input type="text" name="nom" class="form-control"
                                   placeholder="Votre nom" value="{{ old('nom') }}" required>
                            @error('nom')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label">
                                <i class="fas fa-envelope me-1" style="color:var(--edu-violet)"></i> Email
                            </label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="votre@email.com" value="{{ old('email') }}" required>
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-tag me-1" style="color:var(--edu-violet)"></i> Sujet
                        </label>
                        <input type="text" name="sujet" class="form-control"
                               placeholder="Ex: Question sur une candidature"
                               value="{{ old('sujet') }}" required>
                        @error('sujet')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-comment me-1" style="color:var(--edu-violet)"></i> Message
                        </label>
                        <textarea name="message" class="form-control" rows="5"
                                  placeholder="Écrivez votre message ici..."
                                  required>{{ old('message') }}</textarea>
                        @error('message')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn-send">
                        <i class="fas fa-paper-plane me-2"></i> Envoyer le message
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>

@endsection