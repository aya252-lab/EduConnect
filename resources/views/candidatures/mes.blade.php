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
        --edu-red: #e24b4a;
        --edu-orange: #f5a623;
    }
    body { background: var(--edu-bg) !important; }
    .admin-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #2d1b69 60%, #4c1d95 100%);
        padding: 2.5rem 0; color: white;
    }
    .candidature-card {
        background: white; border-radius: 16px;
        border: 1px solid var(--edu-border);
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        padding: 1.5rem;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .candidature-card:hover {
        border-color: var(--edu-violet);
        box-shadow: 0 6px 20px rgba(124,58,237,0.12);
    }
    .school-avatar {
        width: 48px; height: 48px; border-radius: 12px;
        background: var(--edu-violet-light);
        display: flex; align-items: center; justify-content: center;
        color: var(--edu-violet); font-size: 20px; flex-shrink: 0;
    }
    .badge-attente  { background: #fff3cd; color: #856404; padding: 5px 14px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; }
    .badge-acceptee { background: #d1fae5; color: #065f46; padding: 5px 14px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; }
    .badge-refusee  { background: #fee2e2; color: #991b1b; padding: 5px 14px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; }
    .info-label { font-size: 11px; color: var(--edu-muted); font-weight: 500; margin-bottom: 2px; }
    .info-value { font-size: 14px; font-weight: 600; color: var(--edu-text); }
    .btn-parcourir {
        background: var(--edu-violet); color: white;
        border: none; border-radius: 24px; padding: 10px 28px;
        font-size: 14px; font-weight: 600; text-decoration: none;
        display: inline-flex; align-items: center; gap: 8px;
        transition: background 0.15s;
    }
    .btn-parcourir:hover { background: var(--edu-violet-dark); color: white; }
    .message-box {
        background: var(--edu-violet-light); border-radius: 10px;
        padding: 10px 14px; margin-top: 12px;
        font-size: 13px; color: var(--edu-text);
    }
    .divider { border-color: var(--edu-border); margin: 12px 0; }
</style>

{{-- Hero --}}
<div class="admin-hero">
    <div class="container">
        <h4 class="fw-bold mb-1">
            <i class="fas fa-file-alt me-2"></i> Mes Candidatures
        </h4>
        <p class="mb-0" style="opacity:0.7; font-size:0.88rem;">
            Suivez l'état de vos dossiers en temps réel
        </p>
    </div>
</div>

<div class="container py-5">

    @if(session('success'))
    <div class="alert border-0 rounded-3 mb-4" style="background:#d1fae5; color:#065f46;">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    </div>
    @endif

    @if($candidatures->isEmpty())
    {{-- Empty state --}}
    <div class="text-center py-5">
        <div style="width:80px; height:80px; background:var(--edu-violet-light);
                    border-radius:50%; display:flex; align-items:center;
                    justify-content:center; margin:0 auto 1.5rem;">
            <i class="fas fa-folder-open fa-2x" style="color:var(--edu-violet);"></i>
        </div>
        <h5 style="color:var(--edu-text); font-weight:700;">Vous n'avez pas encore de candidature</h5>
        <p style="color:var(--edu-muted); font-size:14px;">
            Parcourez les universités et postulez à la filière de votre choix.
        </p>
        <a href="{{ route('ecoles.index') }}" class="btn-parcourir mt-2">
            <i class="fas fa-search"></i> Parcourir les écoles
        </a>
    </div>

    @else
    {{-- Cards --}}
    <div class="row g-4">
        @foreach($candidatures as $c)
        <div class="col-md-6">
            <div class="candidature-card">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="school-avatar">
                            <i class="fas fa-university"></i>
                        </div>
                        <div>
                            <div class="fw-bold" style="font-size:15px; color:var(--edu-text);">
                                {{ $c->filiere->ecole->nom ?? '—' }}
                            </div>
                            <small style="color:var(--edu-muted);">
                                <i class="fas fa-map-marker-alt me-1" style="color:var(--edu-red);"></i>
                                {{ $c->filiere->ecole->ville ?? '' }}
                            </small>
                        </div>
                    </div>
                    {{-- Statut --}}
                    @if($c->statut === 'acceptee')
                        <span class="badge-acceptee">✅ Acceptée</span>
                    @elseif($c->statut === 'refusee')
                        <span class="badge-refusee">❌ Refusée</span>
                    @else
                        <span class="badge-attente">⏳ En attente</span>
                    @endif
                </div>

                <hr class="divider">

                {{-- Infos --}}
                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="info-label">Filière</div>
                        <div class="info-value">{{ $c->filiere->nom_filiere ?? '—' }}</div>
                    </div>
                    <div class="col-6">
                        <div class="info-label">Date d'envoi</div>
                        <div class="info-value">{{ $c->created_at->format('d/m/Y') }}</div>
                    </div>
                </div>

                {{-- Message admin si refusée --}}
                @if($c->statut === 'refusee' && $c->message)
                <div class="message-box" style="background:#fee2e2;">
                    <small style="color:#991b1b; font-weight:600;">
                        <i class="fas fa-info-circle me-1"></i> Raison du refus :
                    </small>
                    <p class="mb-0 mt-1" style="font-size:13px; color:#7f1d1d;">
                        {{ $c->message }}
                    </p>
                </div>
                @endif

            </div>
        </div>
        @endforeach
    </div>
    @endif

</div>
@endsection