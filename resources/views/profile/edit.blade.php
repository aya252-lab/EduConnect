@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex align-items-center gap-3 mb-4">
                <div style="width: 45px; height: 45px; background: #7c3aed; color: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                    <i class="fas fa-user-cog"></i>
                </div>
                <div>
                    <h2 class="fw-bold m-0" style="color: #1a1a2e;">Mon Profil</h2>
                    <p class="text-muted m-0 small">Gérez vos informations personnelles et la sécurité de votre compte</p>
                </div>
            </div>

            @if(session('status') === 'profile-updated')
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert" style="background-color: #f3f0ff; color: #7c3aed;">
                    <i class="fas fa-check-circle me-2"></i> Profil mis à jour avec succès !
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-3 p-4 mb-4" style="background: white;">
                <h5 class="fw-bold mb-3" style="color: #1a1a2e;">
                    <i class="fas fa-info-circle me-2" style="color: #7c3aed;"></i> Informations du profil
                </h5>
                <p class="text-muted small mb-4">Mettez à jour le nom et l'adresse e-mail de votre compte.</p>

                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-bold text-secondary">Nom complet</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required style="border-radius: 8px; padding: 10px;">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label small fw-bold text-secondary">Adresse E-mail</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" required style="border-radius: 8px; padding: 10px;">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-violet rounded-pill px-4">Enregistrer</button>
                    </div>
                </form>
            </div>

            <div class="card border-0 shadow-sm rounded-3 p-4" style="background: white;">
                <h5 class="fw-bold mb-3" style="color: #1a1a2e;">
                    <i class="fas fa-lock me-2" style="color: #7c3aed;"></i> Modifier le mot de passe
                </h5>
                <p class="text-muted small mb-4">Assurez-vous que votre compte utilise un mot de passe long et sécurisé.</p>

                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-bold text-secondary">Mot de passe actuel</label>
                        <input type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" id="current_password" name="current_password" required style="border-radius: 8px; padding: 10px;">
                        @error('current_password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-bold text-secondary">Nouveau mot de passe</label>
                        <input type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" id="password" name="password" required style="border-radius: 8px; padding: 10px;">
                        @error('password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-bold text-secondary">Confirmer le mot de passe</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required style="border-radius: 8px; padding: 10px;">
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-violet rounded-pill px-4">Mettre à jour</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection