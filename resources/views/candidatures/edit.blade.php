@extends('layouts.app')

@section('content')
<style>
    .page-hero {
        background: linear-gradient(135deg, #2d1b69 0%, #4c1d95 100%);
        padding: 50px 0;
        color: white;
    }
    .form-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        padding: 35px;
    }
    .form-label { font-weight: 600; color: #374151; }
    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e5e7eb;
        padding: 12px 15px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 3px rgba(124,58,237,0.1);
    }
    .btn-save {
        background: #7c3aed;
        color: white;
        border-radius: 50px;
        padding: 12px 35px;
        font-weight: 600;
        border: none;
        transition: 0.3s;
    }
    .btn-save:hover { background: #6d28d9; color: white; }
    .btn-cancel {
        border-radius: 50px;
        padding: 12px 35px;
        font-weight: 600;
    }
</style>

<div class="page-hero">
    <div class="container">
        <span class="badge mb-2" style="background: rgba(255,255,255,0.2); color:white; padding: 5px 15px; border-radius: 50px;">
            ✏️ MODIFIER
        </span>
        <h1 class="fw-bold mb-1" style="font-size: 2rem;">Modifier la candidature</h1>
        <p class="text-white-50 mb-0">{{ $ecole->nom }} — {{ $ecole->ville }}</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card form-card">

                @if($errors->any())
                    <div class="alert alert-danger rounded-3 mb-4">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('candidatures.update', $candidature->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Filière --}}
                    <div class="mb-4">
                        <label class="form-label">
                            📚 Filière
                        </label>
                        <select name="filiere_id" class="form-select" required>
                            <option value="">Choisir une filière</option>
                            @foreach($filieres as $filiere)
                                <option value="{{ $filiere->id }}"
                                    {{ $candidature->filiere_id == $filiere->id ? 'selected' : '' }}>
                                    {{ $filiere->nom_filiere }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Niveau --}}
                    <div class="mb-4">
                        <label class="form-label">🎓 Niveau d'études</label>
                        <select name="niveau_etudes" class="form-select" required>
                            <option value="">Choisir un niveau</option>
                            @foreach(['Licence', 'Master', 'Doctorat', 'BTS', 'DUT'] as $niveau)
                                <option value="{{ $niveau }}"
                                    {{ $candidature->niveau_etudes == $niveau ? 'selected' : '' }}>
                                    {{ $niveau }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Message --}}
                    <div class="mb-4">
                        <label class="form-label">💬 Lettre de motivation</label>
                        <textarea name="message"
                                  class="form-control"
                                  rows="5"
                                  placeholder="Expliquez votre motivation...">{{ old('message', $candidature->message) }}</textarea>
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex gap-3 justify-content-end">
                        <a href="{{ route('candidatures.mes') }}"
                           class="btn btn-outline-secondary btn-cancel">
                            Annuler
                        </a>
                        <button type="submit" class="btn btn-save">
                            💾 Enregistrer les modifications
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection