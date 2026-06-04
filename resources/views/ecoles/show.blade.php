@extends('layouts.app')

@section('content')
<style>
    .detail-hero {
        background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%);
        padding: 60px 0;
        color: white;
    }
    .detail-badge {
        background: rgba(255,255,255,0.15);
        border-radius: 50px;
        padding: 6px 18px;
        font-size: 0.85rem;
        display: inline-block;
    }
    .info-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        padding: 30px;
    }
    .stat-box {
        background: #f8f9ff;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        border: 1px solid #eef0ff;
    }
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #1a237e;
        line-height: 1;
    }
    .stat-label {
        font-size: 0.78rem;
        color: #888;
        margin-top: 8px;
    }
    .info-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .info-item:last-child { border-bottom: none; }
    .info-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .btn-postuler {
        background: #ff9800;
        color: white !important;
        border: none;
        border-radius: 50px;
        padding: 14px 40px;
        font-size: 1rem;
        font-weight: 600;
        width: 100%;
        transition: 0.3s;
        text-decoration: none;
        display: block;
        text-align: center;
    }
    .btn-postuler:hover {
        background: #e65100;
        transform: translateY(-2px);
    }
    .price-badge {
        background: #fff8e1;
        border: 1px solid #ffe082;
        border-radius: 50px;
        padding: 8px 20px;
        display: inline-block;
        color: #e65100;
        font-weight: 700;
        font-size: 1.1rem;
    }
</style>

{{-- Bannière --}}
<div class="detail-hero">
    <div class="container">
        <a href="{{ route('ecoles.index') }}" class="text-white-50 text-decoration-none mb-3 d-block">
            <i class="fas fa-arrow-left me-2"></i> Retour aux écoles
        </a>
        <div class="d-flex align-items-center gap-4 mt-3">
            <div class="bg-white rounded-circle d-flex align-items-center justify-content-center"
                 style="width: 80px; height: 80px; flex-shrink: 0;">
                <i class="fas fa-graduation-cap fa-2x" style="color: #1a237e;"></i>
            </div>
            <div>
                <span class="detail-badge mb-2">
                    <i class="fas fa-map-marker-alt me-1"></i> {{ $ecole->ville }}, {{ $ecole->pays }}
                </span>
                <h1 class="fw-bold mb-0 mt-2" style="font-size: 2.2rem;">{{ $ecole->nom }}</h1>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">

        {{-- Colonne gauche --}}
        <div class="col-lg-8">

            {{-- Description --}}
            <div class="info-card card mb-4">
                <h4 class="fw-bold mb-3" style="color: #1a237e;">
                    <i class="fas fa-info-circle me-2" style="color: #ff9800;"></i>
                    À propos de {{ $ecole->nom }}
                </h4>
                <p class="text-muted" style="line-height: 1.9; font-size: 1rem;">
                    {{ $ecole->description ?? 'Aucune description disponible.' }}
                </p>
            </div>

            {{-- Conditions d'admission --}}
            @if($ecole->conditions)
            <div class="info-card card mb-4">
                <h4 class="fw-bold mb-3" style="color: #1a237e;">
                    <i class="fas fa-clipboard-list me-2" style="color: #ff9800;"></i>
                    Conditions d'admission
                </h4>
                <p class="text-muted" style="line-height: 1.9; font-size: 1rem;">
                    {{ $ecole->conditions }}
                </p>
            </div>
            @endif

            {{-- Chiffres clés --}}
            <div class="info-card card mb-4">
                <h4 class="fw-bold mb-4" style="color: #1a237e;">
                    <i class="fas fa-chart-bar me-2" style="color: #ff9800;"></i>
                    Chiffres clés
                </h4>
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="stat-box">
                            <div class="stat-number text-danger">
                                {{ $ecole->taux_admission ?? 'N/A' }}{{ $ecole->taux_admission ? '%' : '' }}
                            </div>
                            <div class="stat-label">Taux d'admission</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-box">
                            <div class="stat-number text-success">
                                {{ $ecole->nb_diplomes ?? 'N/A' }}{{ $ecole->nb_diplomes ? '%' : '' }}
                            </div>
                            <div class="stat-label">Taux de diplomation</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-box">
                            <div class="stat-number" style="color: #3b82f6;">
                                {{ $ecole->nb_etudiants ? number_format($ecole->nb_etudiants) : 'N/A' }}
                            </div>
                            <div class="stat-label">Étudiants inscrits</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-box">
                            <div class="stat-number" style="font-size: 1.3rem; color: #ff9800;">
                                {{ $ecole->frais_scolarite ? '$' . number_format($ecole->frais_scolarite) : 'N/A' }}
                            </div>
                            <div class="stat-label">Frais / an</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informations clés --}}
            <div class="info-card card">
                <h4 class="fw-bold mb-4" style="color: #1a237e;">
                    <i class="fas fa-list-ul me-2" style="color: #ff9800;"></i>
                    Informations clés
                </h4>

                <div class="info-item">
                    <div class="info-icon" style="background: #f0f7ff;">
                        <i class="fas fa-language" style="color: #3b82f6;"></i>
                    </div>
                    <div>
                        <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Langues</small>
                        <p class="mb-0 fw-semibold">Anglais</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon" style="background: #f0fff4;">
                        <i class="fas fa-calendar-check" style="color: #22c55e;"></i>
                    </div>
                    <div>
                        <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Admission (Intake)</small>
                        <p class="mb-0 fw-semibold">Septembre</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon" style="background: #fff5f6;">
                        <i class="fas fa-graduation-cap" style="color: #ff5e6c;"></i>
                    </div>
                    <div>
                        <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Offre de formation</small>
                        <p class="mb-0 fw-semibold">{{ $ecole->filieres->count() }} programmes</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon" style="background: #fff9f0;">
                        <i class="fas fa-dollar-sign" style="color: #f59e0b;"></i>
                    </div>
                    <div>
                        <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Frais de scolarité</small>
                        <p class="mb-0 fw-semibold">
                            {{ $ecole->frais_scolarite ? '$' . number_format($ecole->frais_scolarite) . ' / an' : 'N/A' }}
                        </p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon" style="background: #fff5f6;">
                        <i class="fas fa-map-marker-alt" style="color: #ff5e6c;"></i>
                    </div>
                    <div>
                        <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Localisation</small>
                        <p class="mb-0 fw-semibold">{{ $ecole->ville }}, {{ $ecole->pays }}</p>
                    </div>
                </div>

                @if($ecole->site_web)
                <div class="info-item">
                    <div class="info-icon" style="background: #f0f7ff;">
                        <i class="fas fa-globe" style="color: #3b82f6;"></i>
                    </div>
                    <div>
                        <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Site web</small>
                        <p class="mb-0">
                            <a href="{{ $ecole->site_web }}" target="_blank" class="text-primary fw-semibold">
                                Visiter le site officiel
                            </a>
                        </p>
                    </div>
                </div>
                @endif

            </div>

        </div>
    </div>
</div>
@endsection