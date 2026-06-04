@extends('layouts.app')

@section('content')
<style>
    .page-hero {
        background: linear-gradient(135deg, #2d1b69 0%, #4c1d95 100%);
        padding: 50px 0;
        color: white;
    }
    .candidature-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: 0.3s;
        padding: 25px;
    }
    .candidature-card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .badge-statut {
        border-radius: 50px;
        padding: 6px 18px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .statut-en_attente { background: #fff8e1; color: #f59e0b; }
    .statut-acceptee   { background: #f0fff4; color: #22c55e; }
    .statut-refusee    { background: #fff5f6; color: #ff5e6c; }
    .stats-bar {
        background: white;
        border-radius: 15px;
        padding: 20px 30px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        margin-bottom: 30px;
    }
    .stat-item { text-align: center; }
    .stat-number { font-size: 1.8rem; font-weight: 700; }
    .stat-label { font-size: 0.8rem; color: #888; }
    .progress-steps {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 15px 0;
    }
    .step-dot {
        width: 20px; height: 20px;
        border-radius: 50%;
        background: #e5e7eb;
        display: flex; align-items: center; justify-content: center;
        font-size: 10px; color: white;
    }
    .step-dot.active { background: #7c3aed; }
    .step-line {
        flex: 1; height: 3px;
        background: #e5e7eb;
        border-radius: 2px;
    }
    .step-line.active { background: #7c3aed; }
    .step-label { font-size: 0.7rem; color: #888; }
    .step-label.active { color: #7c3aed; font-weight: 600; }
</style>

<div class="page-hero">
    <div class="container">
        <span class="badge mb-2" style="background: rgba(255,255,255,0.2); color:white; padding: 5px 15px; border-radius: 50px;">
            🗂 ESPACE PERSONNEL
        </span>
        <h1 class="fw-bold mb-1" style="font-size: 2rem;">Mes candidatures</h1>
        <p class="text-white-50 mb-0">Suivez l'état de vos dossiers en temps réel</p>
    </div>
</div>

<div class="container py-5">

    @if(session('success'))
        <div class="alert alert-success rounded-3 mb-4">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Stats Bar --}}
    @if($candidatures->isNotEmpty())
    <div class="stats-bar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="stat-item">
            <div class="stat-number" style="color: #7c3aed;">{{ $candidatures->count() }}</div>
            <div class="stat-label">Total</div>
        </div>
        <div class="stat-item">
            <div class="stat-number" style="color: #f59e0b;">{{ $candidatures->where('statut','en_attente')->count() }}</div>
            <div class="stat-label">En attente</div>
        </div>
        <div class="stat-item">
            <div class="stat-number" style="color: #22c55e;">{{ $candidatures->where('statut','acceptee')->count() }}</div>
            <div class="stat-label">Acceptées</div>
        </div>
        <div class="stat-item">
            <div class="stat-number" style="color: #ef4444;">{{ $candidatures->where('statut','refusee')->count() }}</div>
            <div class="stat-label">Refusées</div>
        </div>
        <a href="{{ route('candidatures.create', 1) }}" class="btn btn-sm"
           style="background: #7c3aed; color: white; border-radius: 50px; padding: 8px 20px;">
            + Nouvelle candidature
        </a>
    </div>
    @endif

    @if($candidatures->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
            <h5 class="fw-bold mt-3">Vous n'avez pas encore de candidature</h5>
            <p class="text-muted">Parcourez les universités et postulez à la filière de votre choix.</p>
            <a href="{{ route('ecoles.index') }}" class="btn mt-3"
               style="background: #7c3aed; color: white; border-radius: 50px; padding: 10px 25px;">
                <i class="fas fa-search me-2"></i> Parcourir les écoles
            </a>
        </div>
    @else
        <div class="row g-4">
            @foreach($candidatures as $candidature)
            <div class="col-md-6">
                <div class="card candidature-card">

                    {{-- Header --}}
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                 style="width:45px; height:45px; background:#7c3aed; font-size:1.2rem; flex-shrink:0;">
                                {{ strtoupper(substr($candidature->ecole->nom, 0, 1)) }}
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">{{ $candidature->ecole->nom }}</h5>
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                    {{ $candidature->ecole->ville }}
                                </small>
                            </div>
                        </div>
                        <span class="badge-statut statut-{{ $candidature->statut }}">
                            @if($candidature->statut === 'en_attente')
                                ⏳ En attente
                            @elseif($candidature->statut === 'acceptee')
                                ✅ Acceptée
                            @else
                                ❌ Refusée
                            @endif
                        </span>
                    </div>

                    {{-- Progress Steps --}}
                    <div class="progress-steps">
                        <div>
                            <div class="step-dot active">✓</div>
                            <div class="step-label active">Envoyé</div>
                        </div>
                        <div class="step-line {{ $candidature->statut !== 'en_attente' ? 'active' : '' }}"></div>
                        <div>
                            <div class="step-dot {{ $candidature->statut !== 'en_attente' ? 'active' : '' }}"></div>
                            <div class="step-label {{ $candidature->statut !== 'en_attente' ? 'active' : '' }}">En cours</div>
                        </div>
                        <div class="step-line {{ $candidature->statut === 'acceptee' || $candidature->statut === 'refusee' ? 'active' : '' }}"></div>
                        <div>
                            <div class="step-dot {{ $candidature->statut === 'acceptee' || $candidature->statut === 'refusee' ? 'active' : '' }}"></div>
                            <div class="step-label">Décision</div>
                        </div>
                    </div>

                    <hr>

                    {{-- Filière & Niveau --}}
                    <div class="row g-2 text-center">
                        <div class="col-6 border-end">
                            <small class="text-muted d-block">Filière</small>
                            <span class="fw-semibold">{{ $candidature->filiere->nom_filiere }}</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Niveau</small>
                            <span class="fw-semibold">{{ $candidature->niveau_etudes }}</span>
                        </div>
                    </div>

                    {{-- Message --}}
                    @if($candidature->message)
                    <div class="mt-3 p-3 bg-light rounded-3">
                        <small class="text-muted">Votre motivation</small>
                        <p class="mb-0 small mt-1">{{ Str::limit($candidature->message, 100) }}</p>
                    </div>
                    @endif

                    {{-- Footer --}}
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            Envoyée le {{ $candidature->created_at->format('d/m/Y') }}
                        </small>
                        @if($candidature->statut === 'en_attente')
                        <div class="d-flex gap-2">
                            <a href="{{ route('candidatures.create', $candidature->ecole_id) }}"
                               class="btn btn-sm btn-outline-primary rounded-pill">
                                ✏️ Modifier
                            </a>
                            <form action="{{ route('candidatures.destroy', $candidature->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Supprimer cette candidature ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger rounded-pill">
                                    🗑 Supprimer
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>

                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection