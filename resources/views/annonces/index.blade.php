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
    .page-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #2d1b69 60%, #4c1d95 100%);
        padding: 2.5rem 0; color: white;
    }
    .annonce-card {
        background: white; border-radius: 16px;
        border: 1px solid var(--edu-border);
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 16px;
        transition: border-color 0.15s, box-shadow 0.15s;
        border-left: 4px solid var(--edu-violet);
    }
    .annonce-card.urgent   { border-left-color: #e24b4a; }
    .annonce-card.evenement{ border-left-color: #059669; }
    .annonce-card:hover {
        box-shadow: 0 6px 20px rgba(124,58,237,0.12);
    }
    .badge-info     { background: #dbeafe; color: #1d4ed8; padding: 4px 12px; border-radius: 50px; font-size: 12px; font-weight: 600; }
    .badge-urgent   { background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 50px; font-size: 12px; font-weight: 600; }
    .badge-evenement{ background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 50px; font-size: 12px; font-weight: 600; }
    .annonce-titre  { font-size: 16px; font-weight: 700; color: var(--edu-text); margin: 8px 0 6px; }
    .annonce-contenu{ font-size: 14px; color: var(--edu-muted); line-height: 1.6; }
    .annonce-date   { font-size: 11px; color: var(--edu-muted); margin-top: 10px; }
    .empty-state {
        text-align: center; padding: 4rem 1rem;
        background: white; border-radius: 16px;
        border: 1px solid var(--edu-border);
    }
</style>

{{-- Hero --}}
<div class="page-hero">
    <div class="container">
        <h4 class="fw-bold mb-1">
            <i class="fas fa-bullhorn me-2"></i> Annonces & Actualités
        </h4>
        <p class="mb-0" style="opacity:0.7; font-size:0.88rem;">
            Restez informé des dernières nouvelles d'EduConnect
        </p>
    </div>
</div>

<div class="container py-5">

    @forelse($annonces as $annonce)
    <div class="annonce-card {{ $annonce->type }}">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div class="flex-grow-1">
                {{-- Badge type --}}
                @if($annonce->type === 'urgent')
                    <span class="badge-urgent">🚨 Urgent</span>
                @elseif($annonce->type === 'evenement')
                    <span class="badge-evenement">📅 Événement</span>
                @else
                    <span class="badge-info">ℹ️ Information</span>
                @endif

                <div class="annonce-titre">{{ $annonce->titre }}</div>
                <div class="annonce-contenu">{{ $annonce->contenu }}</div>
                <div class="annonce-date">
                    <i class="fas fa-calendar me-1"></i>
                    Publié le {{ $annonce->created_at->format('d/m/Y à H:i') }}
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="fas fa-bullhorn fa-3x mb-3" style="color:#e0d4ff;"></i>
        <h5 style="color:var(--edu-text);">Aucune annonce pour le moment</h5>
        <p style="color:var(--edu-muted); font-size:14px;">
            Revenez bientôt pour les dernières actualités.
        </p>
    </div>
    @endforelse

    <div class="mt-4">{{ $annonces->links() }}</div>

</div>

@endsection