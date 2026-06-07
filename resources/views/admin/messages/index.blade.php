@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex align-items-center gap-3 mb-4">
                <div style="width: 45px; height: 45px; background: #7c3aed; color: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                    <i class="fas fa-paper-plane"></i>
                </div>
                <div>
                    <h2 class="fw-bold m-0" style="color: #1a1a2e;">Contacter un étudiant</h2>
                    <p class="text-muted m-0 small">Envoyer un e-mail direct à un étudiant inscrit</p>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4" style="background-color: #f3f0ff; color: #7c3aed; padding: 15px;">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-3 p-4" style="background: white;">
                <form method="POST" action="{{ route('admin.emails.envoyer', ['user' => 0]) }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Choisir l'étudiant</label>
                        <select name="etudiant_id" class="form-select @error('etudiant_id') is-invalid @enderror" required style="border-radius: 8px; padding: 10px;">
                            <option value="">-- Sélectionner un étudiant --</option>
                            @foreach($etudiants as $etudiant)
                                <option value="{{ $etudiant->id }}" {{ old('etudiant_id') == $etudiant->id ? 'selected' : '' }}>
                                    {{ $etudiant->name }} ({{ $etudiant->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('etudiant_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Sujet de l'e-mail</label>
                        <input type="text" name="sujet" value="{{ old('sujet') }}" class="form-control @error('sujet') is-invalid @enderror" placeholder="Ex: Update sur votre candidature" required style="border-radius: 8px; padding: 10px;">
                        @error('sujet')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Message</label>
                        <textarea name="contenu" class="form-control @error('contenu') is-invalid @enderror" rows="6" placeholder="Écrivez votre message ici..." required style="border-radius: 8px; padding: 10px;">{{ old('contenu') }}</textarea>
                        @error('contenu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-violet rounded-pill px-5 py-2 fw-bold">
                            <i class="fas fa-envelope me-2"></i> Envoyer l'e-mail
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection