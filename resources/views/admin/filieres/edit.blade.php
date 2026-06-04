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
    }
    body { background: var(--edu-bg) !important; }
    .admin-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #2d1b69 60%, #4c1d95 100%);
        padding: 2rem; color: white;
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap; gap: 1rem;
    }
    .admin-hero-title {
        font-size: 22px; font-weight: 700;
        display: flex; align-items: center; gap: 10px; margin-bottom: 4px;
    }
    .admin-hero-sub { font-size: 13px; opacity: 0.7; margin: 0; }
    .badge-admin {
        background: rgba(124,58,237,0.35);
        border: 1px solid rgba(124,58,237,0.5);
        border-radius: 20px; padding: 3px 12px;
        font-size: 12px; font-weight: 500;
    }
    .form-card {
        background: white; border-radius: 16px;
        border: 1px solid var(--edu-border);
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        padding: 2rem; max-width: 650px; margin: 2rem auto;
    }
    .form-label {
        font-size: 13px; font-weight: 600;
        color: var(--edu-text); margin-bottom: 6px;
    }
    .form-control, .form-select {
        border: 2px solid var(--edu-border); border-radius: 10px;
        font-size: 14px; padding: 10px 14px;
        transition: border-color 0.15s; color: var(--edu-text);
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--edu-violet);
        box-shadow: 0 0 0 3px rgba(124,58,237,0.1);
        outline: none;
    }
    .btn-save {
        background: var(--edu-violet); color: white;
        border: none; border-radius: 24px;
        padding: 10px 28px; font-size: 14px; font-weight: 600;
        transition: background 0.15s; cursor: pointer;
    }
    .btn-save:hover { background: var(--edu-violet-dark); }
    .btn-cancel {
        background: transparent; color: var(--edu-muted);
        border: 2px solid var(--edu-border); border-radius: 24px;
        padding: 10px 28px; font-size: 14px; font-weight: 600;
        text-decoration: none; transition: 0.15s;
    }
    .btn-cancel:hover { border-color: var(--edu-violet); color: var(--edu-violet); }
    .alert-error {
        background: #fee2e2; border: 1px solid #fca5a5;
        color: #991b1b; border-radius: 10px;
        padding: 12px 16px; font-size: 13px; margin-bottom: 1rem;
    }
</style>

{{-- Hero --}}
<div class="admin-hero">
    <div>
        <div class="admin-hero-title">
            <i class="fas fa-edit"></i>
            Modifier une Filière
            <span class="badge-admin">Espace Administration</span>
        </div>
        <p class="admin-hero-sub">EduConnect | Gestion des Filières</p>
    </div>
    <a href="{{ route('admin.filieres.index') }}" class="btn-cancel">
        <i class="fas fa-arrow-left me-1"></i> Retour
    </a>
</div>

{{-- Form --}}
<div class="container">
    <div class="form-card">

        @if($errors->any())
        <div class="alert-error">
            <i class="fas fa-exclamation-circle me-2"></i>
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
        @endif

        <form action="{{ route('admin.filieres.update', $filiere->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">
                    <i class="fas fa-book-open me-1" style="color:var(--edu-violet)"></i>
                    Nom de la filière
                </label>
                <input type="text" name="nom_filiere" class="form-control"
                       value="{{ old('nom_filiere', $filiere->nom_filiere) }}"
                       placeholder="Ex: Data Science" required>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="fas fa-university me-1" style="color:var(--edu-violet)"></i>
                    Établissement
                </label>
                <select name="ecole_id" class="form-control" required>
                    <option value="">-- Sélectionner l'école --</option>
                    @foreach($ecoles as $ecole)
                        <option value="{{ $ecole->id }}"
                            {{ $filiere->ecole_id == $ecole->id ? 'selected' : '' }}>
                            {{ $ecole->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex gap-3 mt-4">
                <button type="submit" class="btn-save">
                    <i class="fas fa-save me-1"></i> Enregistrer les modifications
                </button>
                <a href="{{ route('admin.filieres.index') }}" class="btn-cancel">
                    Annuler
                </a>
            </div>

        </form>
    </div>
</div>

@endsection