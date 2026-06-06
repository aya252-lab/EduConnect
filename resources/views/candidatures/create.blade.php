@extends('layouts.app')

@section('content')
<style>
    .form-hero {
        background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%);
        padding: 50px 0;
        color: white;
    }
    .form-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        padding: 35px;
    }
    .form-label { font-weight: 600; color: #1a237e; }
    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px 18px;
        border: 1px solid #e0e0e0;
        font-size: 0.95rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #1a237e;
        box-shadow: 0 0 0 3px rgba(26,35,126,0.1);
    }
    .btn-submit {
        background: #ff9800;
        color: white;
        border: none;
        border-radius: 50px;
        padding: 14px 40px;
        font-size: 1rem;
        font-weight: 600;
        width: 100%;
        transition: 0.3s;
    }
    .btn-submit:hover {
        background: #e65100;
        color: white;
        transform: translateY(-2px);
    }
    .ecole-info-box {
        background: #f8f9ff;
        border-radius: 16px;
        padding: 20px;
        border: 1px solid #eef0ff;
    }
</style>

<div class="form-hero">
    <div class="container">
        <a href="{{ route('ecoles.show', $ecole) }}" class="text-white-50 text-decoration-none mb-3 d-block">
            <i class="fas fa-arrow-left me-2"></i> Retour à l'école
        </a>
        <h1 class="fw-bold mb-1" style="font-size: 2rem;">Formulaire de candidature</h1>
        <p class="text-white-50 mb-0">Complétez votre dossier pour {{ $ecole->nom }}</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4 justify-content-center">

        <div class="col-lg-7">

            {{-- Message d'erreur --}}
            @if(session('error'))
                <div class="alert alert-danger rounded-3 mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                </div>
            @endif

            <div class="form-card card">
                <h4 class="fw-bold mb-4" style="color: #1a237e;">
                    <i class="fas fa-file-alt me-2" style="color: #ff9800;"></i>
                    Votre candidature
                </h4>

                <form action="{{ route('candidatures.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="ecole_id" value="{{ $ecole->id }}">

                    {{-- Filière --}}
                    <div class="mb-4">
                        <label class="form-label">Filière souhaitée</label>
                        <select name="filiere_id" class="form-select" required>
                            <option value="">-- Choisissez une filière --</option>
                            @foreach($filieres as $filiere)
                                <option value="{{ $filiere->id }}">
                                    {{ $filiere->nom_filiere }} ({{ $filiere->duree_etudes }} ans)
                                </option>
                            @endforeach
                        </select>
                        @error('filiere_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Niveau d'études --}}
                    <div class="mb-4">
                        <label class="form-label">Votre niveau d'études actuel</label>
                        <select name="niveau_etudes" class="form-select" required>
                            <option value="">-- Choisissez votre niveau --</option>
                            <option value="Bac">Bac</option>
                            <option value="Bac+1">Bac+1</option>
                            <option value="Bac+2">Bac+2</option>
                            <option value="Bac+3">Bac+3</option>
                            <option value="Bac+4">Bac+4</option>
                            <option value="Bac+5">Bac+5</option>
                        </select>
                        @error('niveau_etudes')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Message de motivation --}}
                    <div class="mb-4">
                        <label class="form-label">Message de motivation <span class="text-muted fw-normal">(optionnel)</span></label>
                        <textarea name="message" class="form-control" rows="5"
                            placeholder="Expliquez pourquoi vous souhaitez intégrer cette école...">{{ old('message') }}</textarea>
                        @error('message')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane me-2"></i> Envoyer ma candidature
                    </button>
                </form>
            </div>
        </div>

        {{-- Résumé école --}}
        <div class="col-lg-4">
            <div class="form-card card text-center sticky-top" style="top: 90px;">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                     style="width: 65px; height: 65px;">
                    <i class="fas fa-graduation-cap fa-2x text-primary"></i>
                </div>
                <h5 class="fw-bold" style="color: #1a237e;">{{ $ecole->nom }}</h5>
                <p class="text-muted small">
                    <i class="fas fa-map-marker-alt text-danger me-1"></i>
                    {{ $ecole->ville }}, {{ $ecole->pays }}
                </p>
                @if($ecole->frais_scolarite)
                <div class="ecole-info-box mt-3">
                    <small class="text-muted">Frais de scolarité</small>
                    <p class="fw-bold mb-0" style="color: #ff9800; font-size: 1.2rem;">
                        ${{ number_format($ecole->frais_scolarite) }} / an
                    </p>
                </div>
                @endif
                @if($ecole->taux_admission)
                <div class="ecole-info-box mt-2">
                    <small class="text-muted">Taux d'admission</small>
                    <p class="fw-bold mb-0 text-danger" style="font-size: 1.2rem;">
                        {{ $ecole->taux_admission }}%
                    </p>
                </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection