@extends('layouts.app')

@section('content')
<style>
    .page-hero {
        background:
            linear-gradient(135deg, rgba(15,23,42,0.93) 0%, rgba(109,40,217,0.82) 100%),
            url('https://images.unsplash.com/photo-1541339907198-e08756ebafe3?q=80&w=1920&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        padding: 60px 0;
        color: white;
    }
    .page-hero h1 { font-size: 2rem; font-weight: 800; margin-bottom: 6px; }
    .page-hero p  { color: rgba(255,255,255,0.65); margin: 0; font-size: 0.9rem; }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(167,139,250,0.15);
        border: 1px solid rgba(167,139,250,0.35);
        color: #c4b5fd;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 4px 14px;
        border-radius: 20px;
        margin-bottom: 16px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .candidature-card {
        border-radius: 20px;
        border: 1.5px solid #e5e7eb !important;
        box-shadow: 0 4px 24px rgba(124,58,237,0.06) !important;
        transition: all 0.25s;
        padding: 24px;
        background: white;
        height: 100%;
    }
    .candidature-card:hover {
        transform: translateY(-4px);
        border-color: #7c3aed !important;
        box-shadow: 0 16px 40px rgba(124,58,237,0.1) !important;
    }

    /* Badges statut */
    .badge-statut {
        border-radius: 50px;
        padding: 5px 14px;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }
    .statut-en_attente {
        background: #fffbeb;
        color: #92400e;
        border: 1.5px solid #fcd34d;
    }
    .statut-acceptee {
        background: #f0fdf4;
        color: #065f46;
        border: 1.5px solid #86efac;
    }
    .statut-refusee {
        background: #fef2f2;
        color: #991b1b;
        border: 1.5px solid #fca5a5;
    }

    /* Icône école */
    .school-avatar {
        width: 48px; height: 48px;
        border-radius: 12px;
        background: #ede9fe;
        color: #7c3aed;
        font-size: 1.2rem;
        font-weight: 800;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    /* Info pills */
    .info-pill {
        background: #f8f7ff;
        border: 1.5px solid #ede9fe;
        border-radius: 10px;
        padding: 8px 12px;
        text-align: center;
    }
    .info-pill small { color: #64748b; font-size: 0.72rem; display: block; margin-bottom: 2px; }
    .info-pill span  { color: #0f172a; font-weight: 600; font-size: 0.85rem; }

    /* Message box */
    .message-box {
        background: #f8f7ff;
        border: 1.5px solid #ede9fe;
        border-radius: 10px;
        padding: 12px;
        margin-top: 14px;
    }
    .message-box small { color: #64748b; font-size: 0.72rem; }
    .message-box p { color: #334155; font-size: 0.82rem; margin: 4px 0 0; line-height: 1.5; }

    /* Barre de progression statut */
    .statut-steps {
        display: flex;
        align-items: center;
        gap: 0;
        margin-top: 16px;
    }
    .statut-step {
        flex: 1;
        text-align: center;
        position: relative;
    }
    .statut-step:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 10px;
        left: 60%;
        width: 80%;
        height: 2px;
        background: #e5e7eb;
    }
    .statut-step.done:not(:last-child)::after { background: #7c3aed; }
    .statut-dot {
        width: 20px; height: 20px;
        border-radius: 50%;
        background: #e5e7eb;
        margin: 0 auto 4px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.5rem;
        color: white;
        position: relative;
        z-index: 1;
    }
    .statut-dot.done    { background: #7c3aed; }
    .statut-dot.success { background: #059669; }
    .statut-dot.danger  { background: #dc2626; }
    .statut-step label  { font-size: 0.65rem; color: #94a3b8; }
    .statut-step.done label { color: #7c3aed; font-weight: 600; }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 24px;
        border: 1.5px solid #e5e7eb;
    }
    .empty-icon {
        width: 80px; height: 80px;
        border-radius: 20px;
        background: #ede9fe;
        color: #7c3aed;
        font-size: 2rem;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px;
    }

    /* Stats header */
    .stats-bar {
        background: white;
        border: 1.5px solid #e5e7eb;
        border-radius: 16px;
        padding: 16px 24px;
        margin-bottom: 28px;
        display: flex;
        gap: 24px;
        flex-wrap: wrap;
        align-items: center;
    }
    .stats-bar .stat { text-align: center; }
    .stats-bar .stat-num { font-size: 1.4rem; font-weight: 800; color: #7c3aed; line-height: 1; }
    .stats-bar .stat-lbl { font-size: 0.72rem; color: #64748b; margin-top: 2px; }
    .stats-bar .divider { width: 1px; height: 36px; background: #e5e7eb; }
</style>

{{-- HERO --}}
<div class="page-hero">
    <div class="container">
        <div class="hero-badge">
            <i class="fas fa-folder-open" style="font-size:0.65rem;"></i>
            Espace personnel
        </div>
        <h1>Mes candidatures</h1>
        <p>Suivez l'état de vos dossiers en temps réel</p>
    </div>
</div>

<div class="container py-5">

    @if($candidatures->isEmpty())
        {{-- EMPTY STATE --}}
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-folder-open"></i>
            </div>
            <h4 class="fw-bold mb-2" style="color:#0f172a;">Aucune candidature pour le moment</h4>
            <p style="color:#64748b; font-size:0.9rem; max-width:400px; margin:0 auto 24px;">
                Explorez nos universités partenaires et soumettez votre premier dossier.
            </p>
            <a href="{{ route('ecoles.index') }}" class="btn-violet"
               style="border-radius:50px; padding:12px 32px; font-size:0.95rem;">
                <i class="fas fa-search me-2"></i> Explorer les universités
            </a>
        </div>

    @else

        {{-- BARRE STATS --}}
        @php
            $total    = $candidatures->count();
            $attente  = $candidatures->where('statut','en_attente')->count();
            $acceptee = $candidatures->where('statut','acceptee')->count();
            $refusee  = $candidatures->where('statut','refusee')->count();
        @endphp
        <div class="stats-bar">
            <div class="stat">
                <div class="stat-num">{{ $total }}</div>
                <div class="stat-lbl">Total</div>
            </div>
            <div class="divider"></div>
            <div class="stat">
                <div class="stat-num" style="color:#92400e;">{{ $attente }}</div>
                <div class="stat-lbl">En attente</div>
            </div>
            <div class="divider"></div>
            <div class="stat">
                <div class="stat-num" style="color:#059669;">{{ $acceptee }}</div>
                <div class="stat-lbl">Acceptées</div>
            </div>
            <div class="divider"></div>
            <div class="stat">
                <div class="stat-num" style="color:#dc2626;">{{ $refusee }}</div>
                <div class="stat-lbl">Refusées</div>
            </div>
            <div style="margin-left:auto;">
                <a href="{{ route('ecoles.index') }}" class="btn-violet"
                   style="border-radius:50px; padding:9px 22px; font-size:0.85rem;">
                    <i class="fas fa-plus me-1"></i> Nouvelle candidature
                </a>
            </div>
        </div>

        {{-- CARTES --}}
        <div class="row g-4">
            @foreach($candidatures as $candidature)
            <div class="col-md-6">
                <div class="card candidature-card">

                    {{-- Header --}}
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="school-avatar">
                                {{ strtoupper(substr($candidature->ecole->nom, 0, 1)) }}
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0" style="color:#0f172a; font-size:0.97rem;">
                                    {{ $candidature->ecole->nom }}
                                </h5>
                                <small style="color:#64748b;">
                                    <i class="fas fa-map-marker-alt me-1" style="color:#dc2626;"></i>
                                    {{ $candidature->ecole->ville }}, USA
                                </small>
                            </div>
                        </div>
                        <span class="badge-statut statut-{{ $candidature->statut }}">
                            @if($candidature->statut === 'en_attente')
                                <i class="fas fa-clock"></i> En attente
                            @elseif($candidature->statut === 'acceptee')
                                <i class="fas fa-check-circle"></i> Acceptée
                            @else
                                <i class="fas fa-times-circle"></i> Refusée
                            @endif
                        </span>
                    </div>

                    {{-- Barre de progression --}}
                    <div class="statut-steps">
                        <div class="statut-step done">
                            <div class="statut-dot done"><i class="fas fa-check" style="font-size:0.55rem;"></i></div>
                            <label>Envoyé</label>
                        </div>
                        <div class="statut-step {{ in_array($candidature->statut, ['acceptee','refusee']) ? 'done' : '' }}">
                            <div class="statut-dot {{ in_array($candidature->statut, ['acceptee','refusee']) ? 'done' : '' }}">
                                @if(in_array($candidature->statut, ['acceptee','refusee']))
                                    <i class="fas fa-check" style="font-size:0.55rem;"></i>
                                @endif
                            </div>
                            <label>En cours</label>
                        </div>
                        <div class="statut-step {{ in_array($candidature->statut, ['acceptee','refusee']) ? 'done' : '' }}">
                            <div class="statut-dot
                                {{ $candidature->statut === 'acceptee' ? 'success' : ($candidature->statut === 'refusee' ? 'danger' : '') }}">
                                @if($candidature->statut === 'acceptee')
                                    <i class="fas fa-check" style="font-size:0.55rem;"></i>
                                @elseif($candidature->statut === 'refusee')
                                    <i class="fas fa-times" style="font-size:0.55rem;"></i>
                                @endif
                            </div>
                            <label>Décision</label>
                        </div>
                    </div>

                    <hr style="border-color:#f1f5f9; margin:16px 0;">

                    {{-- Infos --}}
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="info-pill">
                                <small>Filière</small>
                                <span>{{ $candidature->filiere->nom_filiere }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-pill">
                                <small>Niveau</small>
                                <span>{{ $candidature->niveau_etudes }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Message --}}
                    @if($candidature->message)
                    <div class="message-box">
                        <small>Votre motivation</small>
                        <p>{{ Str::limit($candidature->message, 100) }}</p>
                    </div>
                    @endif

                    {{-- Date --}}
                    <div class="mt-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
    <small style="color:#94a3b8; font-size:0.78rem;">
        <i class="fas fa-calendar me-1"></i>
        Envoyée le {{ $candidature->created_at->format('d/m/Y') }}
    </small>
    <div class="d-flex gap-2">
        @if($candidature->statut === 'en_attente')
        <a href="{{ route('candidatures.edit', $candidature->id) }}"
           style="background:#ede9fe; color:#7c3aed; border:none; border-radius:8px; padding:6px 14px; font-size:0.78rem; font-weight:600; text-decoration:none;">
            <i class="fas fa-edit me-1"></i> Modifier
        </a>
        @endif
        <form method="POST" action="{{ route('candidatures.destroy', $candidature->id) }}"
              onsubmit="return confirm('Supprimer cette candidature ?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    style="background:#fee2e2; color:#dc2626; border:none; border-radius:8px; padding:6px 14px; font-size:0.78rem; font-weight:600; cursor:pointer;">
                <i class="fas fa-trash me-1"></i> Supprimer
            </button>
        </form>
        @if($candidature->statut === 'acceptee')
        <small style="color:#059669; font-weight:600; font-size:0.78rem; display:flex; align-items:center;">
            <i class="fas fa-star me-1"></i> Félicitations !
        </small>
        @endif
    </div>
</div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
