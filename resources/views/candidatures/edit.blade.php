@extends('layouts.app')

@section('content')
<style>
    .edit-hero {
        background: linear-gradient(135deg, rgba(15,23,42,0.95) 0%, rgba(109,40,217,0.85) 100%),
            url('https://images.unsplash.com/photo-1541339907198-e08756ebafe3?q=80&w=1920');
        background-size: cover;
        background-position: center;
        padding: 50px 0 80px;
        color: white;
    }
    .edit-card {
        background: white;
        border-radius: 20px;
        border: 1.5px solid #e5e7eb;
        padding: 36px;
        margin-bottom: 24px;
    }
    .section-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 2.5px;
        color: #7c3aed;
        text-transform: uppercase;
        display: block;
        margin-bottom: 8px;
    }
    .form-label-custom {
        font-size: 0.875rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
        display: block;
    }
    .form-input-custom {
        width: 100%;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        padding: 11px 16px;
        font-size: 0.9rem;
        color: #0f172a;
        outline: none;
        transition: border-color 0.2s;
        font-family: 'Poppins', sans-serif;
        background: white;
    }
    .form-input-custom:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 3px rgba(124,58,237,0.1);
    }
    .btn-violet {
        background: #7c3aed;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 11px 28px;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        transition: 0.2s;
        font-family: 'Poppins', sans-serif;
        text-decoration: none;
        display: inline-block;
    }
    .btn-violet:hover {
        background: #6d28d9;
        color: white;
        box-shadow: 0 6px 20px rgba(124,58,237,0.3);
    }
    .btn-outline {
        background: white;
        color: #7c3aed;
        border: 1.5px solid #7c3aed;
        border-radius: 10px;
        padding: 11px 28px;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        transition: 0.2s;
        font-family: 'Poppins', sans-serif;
        text-decoration: none;
        display: inline-block;
    }
    .btn-outline:hover {
        background: #ede9fe;
        color: #7c3aed;
    }
    .info-readonly {
        background: #f8f7ff;
        border: 1.5px solid #ede9fe;
        border-radius: 10px;
        padding: 11px 16px;
        font-size: 0.9rem;
        color: #64748b;
        font-weight: 600;
    }
</style>

{{-- HERO --}}
<section class="edit-hero">
    <div class="container">
        <span class="section-label" style="color:#a78bfa;">Mon Profil</span>
        <h1 class="fw-bold mb-1" style="font-size:2rem; color:white;">
            {{ $user->prenom }} {{ $user->nom }}
        </h1>
        <p style="color:rgba(255,255,255,0.6); font-size:0.875rem; margin:0;">
            <i class="fas fa-envelope me-2"></i>{{ $user->email }}
        </p>
    </div>
</section>

<div class="container" style="margin-top:-40px; position:relative; z-index:10; max-width:720px;">

    <div class="edit-card">
        <div style="width:46px;height:46px;border-radius:12px;background:#ede9fe;display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
            <i class="fas fa-edit" style="color:#7c3aed;"></i>
        </div>
        <span class="section-label">Informations non modifiables</span>
        <h4 class="fw-bold mb-4" style="color:#0f172a;">Détails de la candidature</h4>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label-custom">École</label>
                <div class="info-readonly">
                    <i class="fas fa-university me-2" style="color:#7c3aed;"></i>{{ $ecole->nom }}
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label-custom">Filière</label>
                <div class="info-readonly">
                    <i class="fas fa-graduation-cap me-2" style="color:#7c3aed;"></i>{{ $candidature->filiere->nom_filiere }}
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('candidatures.update', $candidature->id) }}">
            @csrf
            @method('PUT')

            <span class="section-label">Informations modifiables</span>
            <h4 class="fw-bold mb-4" style="color:#0f172a;">Mettre à jour votre dossier</h4>

            {{-- Message de motivation --}}
            <div class="mb-3">
                <label class="form-label-custom">Message de motivation</label>
                <textarea name="message" class="form-input-custom" rows="4"
                          placeholder="Décrivez votre motivation...">{{ old('message', $candidature->message) }}</textarea>
                @error('message')
                    <p style="color:#dc2626;font-size:0.8rem;margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label-custom">Test de langue</label>
                    <select name="test_langue" class="form-input-custom">
                        <option value="">Aucun</option>
                        @foreach(['TOEFL', 'IELTS', 'DELF', 'DALF', 'TCF', 'Autre'] as $test)
                            <option value="{{ $test }}" {{ $candidature->test_langue == $test ? 'selected' : '' }}>
                                {{ $test }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Score obtenu</label>
                    <input type="text" name="score_langue" class="form-input-custom"
                           value="{{ old('score_langue', $candidature->score_langue) }}"
                           placeholder="Ex: 85/120">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label-custom">Source de financement</label>
                    <select name="source_financement" class="form-input-custom">
                        @foreach(['Famille', 'Bourse', 'Prêt bancaire', 'Travail', 'Autre'] as $source)
                            <option value="{{ $source }}" {{ $candidature->source_financement == $source ? 'selected' : '' }}>
                                {{ $source }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Budget annuel</label>
                    <select name="budget_annuel" class="form-input-custom">
                        @foreach(['Moins de 10 000$', '10 000$ - 20 000$', '20 000$ - 30 000$', 'Plus de 30 000$'] as $budget)
                            <option value="{{ $budget }}" {{ $candidature->budget_annuel == $budget ? 'selected' : '' }}>
                                {{ $budget }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label-custom">Besoin d'une bourse ?</label>
                <select name="besoin_bourse" class="form-input-custom">
                    <option value="oui" {{ $candidature->besoin_bourse == 'oui' ? 'selected' : '' }}>Oui</option>
                    <option value="non" {{ $candidature->besoin_bourse == 'non' ? 'selected' : '' }}>Non</option>
                </select>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn-violet">
                    <i class="fas fa-save me-2"></i> Enregistrer les modifications
                </button>
                <a href="{{ route('candidatures.mes') }}" class="btn-outline">
                    <i class="fas fa-arrow-left me-2"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection