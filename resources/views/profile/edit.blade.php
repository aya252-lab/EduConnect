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

    {{-- Message Succès --}}
    @if(session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> Profil mis à jour avec succès !
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="edit-card">
        <div style="width:46px;height:46px;border-radius:12px;background:#ede9fe;display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
            <i class="fas fa-user-edit" style="color:#7c3aed;"></i>
        </div>
        <span class="section-label">Modifier mon profil</span>
        <h4 class="fw-bold mb-4" style="color:#0f172a;">Informations personnelles</h4>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            {{-- Photo --}}
            <div class="mb-4 text-center">
                <div id="photoPreview"
                     style="width:100px;height:100px;border-radius:50%;overflow:hidden;background:#ede9fe;margin:0 auto 12px;display:flex;align-items:center;justify-content:center;">
                    @if($user->photo)
                        <img id="previewImg" src="{{ asset('storage/' . $user->photo) }}"
                             style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <span id="previewDefault"
                              style="font-size:2rem;font-weight:700;color:#7c3aed;">
                            {{ strtoupper(substr($user->prenom,0,1)) }}{{ strtoupper(substr($user->nom,0,1)) }}
                        </span>
                    @endif
                </div>
                <label class="form-label-custom">Photo de profil</label>
                <input type="file" class="form-input-custom @error('photo') is-invalid @enderror"
                       id="photo" name="photo" accept="image/*">
                <small class="text-muted">JPG, PNG (max 2MB)</small>
                @error('photo')
                    <p style="color:#dc2626;font-size:0.8rem;margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>

            <hr>

            {{-- Prénom & Nom --}}
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label-custom">Prénom</label>
                    <input type="text" name="prenom" class="form-input-custom @error('prenom') is-invalid @enderror"
                           value="{{ old('prenom', $user->prenom) }}" required>
                    @error('prenom')
                        <p style="color:#dc2626;font-size:0.8rem;margin-top:4px;">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Nom</label>
                    <input type="text" name="nom" class="form-input-custom @error('nom') is-invalid @enderror"
                           value="{{ old('nom', $user->nom) }}" required>
                    @error('nom')
                        <p style="color:#dc2626;font-size:0.8rem;margin-top:4px;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Email & Téléphone --}}
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label-custom">Email</label>
                    <input type="email" name="email" class="form-input-custom @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <p style="color:#dc2626;font-size:0.8rem;margin-top:4px;">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Téléphone</label>
                    <input type="text" name="telephone" class="form-input-custom @error('telephone') is-invalid @enderror"
                           value="{{ old('telephone', $user->telephone) }}" placeholder="+212 6 00 00 00 00">
                    @error('telephone')
                        <p style="color:#dc2626;font-size:0.8rem;margin-top:4px;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <hr>

            {{-- Niveau & Domaine --}}
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label-custom">Niveau d'études</label>
                    <select name="niveau_etudes" class="form-input-custom">
                        <option value="">-- Sélectionner --</option>
                        @foreach(['Bac', 'Licence', 'Master', 'Doctorat'] as $niveau)
                            <option value="{{ $niveau }}" {{ old('niveau_etudes', $user->niveau_etudes) === $niveau ? 'selected' : '' }}>
                                {{ $niveau }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Domaine souhaité</label>
                    <input type="text" name="domaine_souhaite" class="form-input-custom"
                           value="{{ old('domaine_souhaite', $user->domaine_souhaite) }}"
                           placeholder="Ex: Informatique, Ingénierie...">
                </div>
            </div>

            {{-- Stats candidatures --}}
            <hr>
            <div class="row text-center mb-4">
                <div class="col-3">
                    <h5 style="color:#7c3aed;font-weight:700;">{{ $stats['total'] }}</h5>
                    <small class="text-muted">Total</small>
                </div>
                <div class="col-3">
                    <h5 style="color:#22c55e;font-weight:700;">{{ $stats['acceptee'] }}</h5>
                    <small class="text-muted">Acceptées</small>
                </div>
                <div class="col-3">
                    <h5 style="color:#f59e0b;font-weight:700;">{{ $stats['en_attente'] }}</h5>
                    <small class="text-muted">En attente</small>
                </div>
                <div class="col-3">
                    <h5 style="color:#ef4444;font-weight:700;">{{ $stats['refusee'] }}</h5>
                    <small class="text-muted">Refusées</small>
                </div>
            </div>

            {{-- Boutons --}}
            <div class="d-flex gap-3 justify-content-between">
                <a href="{{ route('candidatures.mes') }}" class="btn-outline">
                    <i class="fas fa-arrow-left me-2"></i> Retour
                </a>
                <button type="submit" class="btn-violet">
                    <i class="fas fa-save me-2"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('photo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const preview = document.getElementById('photoPreview');
            const previewDefault = document.getElementById('previewDefault');
            let previewImg = document.getElementById('previewImg');
            if (previewDefault) previewDefault.remove();
            if (!previewImg) {
                previewImg = document.createElement('img');
                previewImg.id = 'previewImg';
                previewImg.style.cssText = 'width:100%;height:100%;object-fit:cover;';
                preview.appendChild(previewImg);
            }
            previewImg.src = event.target.result;
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush