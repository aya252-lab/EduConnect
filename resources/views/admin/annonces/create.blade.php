@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <a href="{{ route('admin.annonces.index') }}" class="btn-retour">
            ← Retour aux annonces
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">

                <h5 class="fw-bold mb-1" style="color:#1e293b;">📢 Nouvelle Annonce</h5>
                <p class="text-muted small mb-4">Remplissez les informations ci-dessous</p>

                @if($errors->any())
                    <div class="alert alert-danger rounded-3 border-0">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.annonces.store') }}" method="POST">
                    @csrf

                    {{-- TITRE --}}
                    <div class="mb-3">
                        <label class="form-label fw-600 small">Titre</label>
                        <input type="text" name="titre" value="{{ old('titre') }}"
                               class="form-control rounded-3 @error('titre') is-invalid @enderror"
                               placeholder="Ex: Ouverture des candidatures 2026">
                        @error('titre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TYPE --}}
                    <div class="mb-3">
                        <label class="form-label fw-600 small">Type d'annonce</label>
                        <select name="type" class="form-select rounded-3 @error('type') is-invalid @enderror">
                            <option value="">-- Choisir un type --</option>
                            <option value="info"      {{ old('type') == 'info'      ? 'selected' : '' }}>ℹ️ Information</option>
                            <option value="urgent"    {{ old('type') == 'urgent'    ? 'selected' : '' }}>🔴 Urgent</option>
                            <option value="evenement" {{ old('type') == 'evenement' ? 'selected' : '' }}>🎯 Événement</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- CONTENU --}}
                    <div class="mb-4">
                        <label class="form-label fw-600 small">Contenu</label>
                        <textarea name="contenu" rows="5"
                                  class="form-control rounded-3 @error('contenu') is-invalid @enderror"
                                  placeholder="Rédigez le contenu de votre annonce...">{{ old('contenu') }}</textarea>
                        @error('contenu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-purple flex-fill text-center">
                            ✅ Publier l'annonce
                        </button>
                        <a href="{{ route('admin.annonces.index') }}"
                           class="btn btn-outline-secondary rounded-3 px-4">
                            Annuler
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<style>
.btn-purple {
    background: #7c3aed;
    color: white;
    border: none;
    border-radius: 12px;
    padding: 12px 20px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: 0.2s;
    text-decoration: none;
    display: inline-block;
}
.btn-purple:hover {
    background: #6d28d9;
    color: white;
    transform: translateY(-1px);
}
.btn-retour {
    display: inline-flex;
    align-items: center;
    color: #7c3aed;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s;
}
.btn-retour:hover {
    color: #6d28d9;
    transform: translateX(-3px);
}
.fw-600 { font-weight: 600; }
</style>
@endsection
