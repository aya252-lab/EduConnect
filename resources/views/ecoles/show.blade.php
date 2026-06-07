@extends('layouts.app')

@section('content')
<style>
    :root {
        --violet: #7c3aed; --violet-light: #ede9fe;
        --dark: #0f172a;   --text: #334155;
        --muted: #64748b;  --bg: #f8f7ff;
        --border: #e5e7eb; --green: #059669;
    }
    .detail-hero {
        background: linear-gradient(135deg, rgba(15,23,42,0.96) 0%, rgba(109,40,217,0.88) 100%),
        url('https://images.unsplash.com/photo-1541339907198-e08756ebafe3?q=80&w=1920') center/cover;
        padding: 56px 0 64px;
        color: white;
    }
    .hero-avatar {
        width: 72px; height: 72px;
        border-radius: 16px;
        background: rgba(255,255,255,0.12);
        border: 2px solid rgba(255,255,255,0.2);
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; font-weight: 800; color: white;
        flex-shrink: 0;
    }
    .hero-badge-pill {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(167,139,250,0.2);
        border: 1px solid rgba(167,139,250,0.35);
        color: #c4b5fd; font-size: 0.9rem; font-weight: 600;
        padding: 4px 14px; border-radius: 20px; margin-bottom: 10px;
    }
    .info-block {
        background: white; border: 1.5px solid var(--border);
        border-radius: 16px; padding: 28px; margin-bottom: 20px;
    }
    .block-title {
        font-size: 1.05rem; font-weight: 700; color: var(--dark);
        display: flex; align-items: center; gap: 10px; margin-bottom: 20px;
        padding-bottom: 14px; border-bottom: 1.5px solid var(--border);
    }
    .block-title .icon-t {
        width: 32px; height: 32px; border-radius: 8px;
        background: var(--violet-light); color: var(--violet);
        display: flex; align-items: center; justify-content: center;
        font-size: 0.85rem;
    }
    .stat-box {
        background: var(--bg); border-radius: 12px;
        padding: 18px 12px; text-align: center;
        border: 1.5px solid var(--border);
    }
    .stat-box .num { font-size: 1.6rem; font-weight: 800; line-height: 1; display: block; }
    .stat-box .lbl { font-size: 0.85rem; color: var(--muted); margin-top: 5px; display: block; }
    .info-row {
        display: flex; align-items: flex-start; gap: 14px;
        padding: 14px 0; border-bottom: 1px solid #f3f4f6;
    }
    .info-row:last-child { border-bottom: none; padding-bottom: 0; }
    .info-icon {
        width: 38px; height: 38px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.9rem; flex-shrink: 0;
    }
    .info-lbl { font-size: 0.8rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 2px; }
    .info-val { font-size: 1rem; font-weight: 600; color: var(--dark); margin: 0; }

    .sidebar-card {
        background: white; border: 1.5px solid var(--border);
        border-radius: 16px; padding: 24px;
        position: sticky; top: 86px;
    }
    .price-tag {
        background: var(--violet-light);
        border: 1.5px solid #c4b5fd;
        border-radius: 10px; padding: 12px;
        text-align: center; margin-bottom: 16px;
    }
    .price-tag .amount { font-size: 1.5rem; font-weight: 800; color: var(--violet); display: block; }
    .price-tag .period { font-size: 0.9rem; color: var(--muted); }
    .btn-postuler {
        display: block; width: 100%; text-align: center;
        background: var(--violet); color: white;
        border: none; border-radius: 10px; padding: 13px;
        font-weight: 700; font-size: 1rem;
        text-decoration: none; transition: 0.2s; cursor: pointer;
    }
    .btn-postuler:hover { background: #6d28d9; color: white; transform: translateY(-1px); }
    .sidebar-stat { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #f3f4f6; font-size: 0.95rem; }
    .sidebar-stat .s-lbl { color: var(--muted); }
    .sidebar-stat .s-val { font-weight: 700; color: var(--dark); }

    .condition-item { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 10px; }
    .cond-dot {
        width: 20px; height: 20px; border-radius: 50%;
        background: var(--violet-light); color: var(--violet);
        font-size: 0.6rem; font-weight: 800;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0; margin-top: 2px;
    }
    .taux-badge { display: inline-flex; align-items: center; gap: 6px; font-size: 0.9rem; font-weight: 700; padding: 4px 12px; border-radius: 20px; }
    .taux-low  { background: #fef2f2; color: #dc2626; }
    .taux-mid  { background: #fff7ed; color: #d97706; }
    .taux-high { background: #f0fdf4; color: #16a34a; }
</style>

<div class="detail-hero">
    <div class="container">
        <a href="{{ route('ecoles.index') }}" style="color:rgba(255,255,255,0.5); text-decoration:none; display:inline-flex; align-items:center; gap:6px; margin-bottom:20px;">
            <i class="fas fa-arrow-left"></i> Retour aux universités
        </a>
        <div class="d-flex align-items-center gap-4">
            <div class="hero-avatar">{{ strtoupper(substr($ecole->nom, 0, 1)) }}</div>
            <div>
                <div class="hero-badge-pill"><i class="fas fa-map-marker-alt"></i> {{ $ecole->ville }}, {{ $ecole->pays }}</div>
                <h1 style="font-size:2rem; font-weight:800; margin:0;">{{ $ecole->nom }}</h1>
                <div class="d-flex align-items-center gap-3 mt-2">
                    @php
                        $t = $ecole->taux_admission;
                        $tc = $t <= 10 ? 'taux-low' : ($t <= 30 ? 'taux-mid' : 'taux-high');
                    @endphp
                    <span class="taux-badge {{ $tc }}">{{ $t <= 10 ? 'Très sélective' : ($t <= 30 ? 'Sélective' : 'Accessible') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="info-block">
                <div class="block-title"><div class="icon-t"><i class="fas fa-info"></i></div> À propos</div>
                <p style="line-height:1.8; color:var(--text);">{{ $ecole->description ?? 'Aucune description disponible.' }}</p>
            </div>
            
            <div class="info-block">
                <div class="block-title"><div class="icon-t"><i class="fas fa-chart-bar"></i></div> Chiffres clés</div>
                <div class="row g-3">
                    <div class="col-6 col-md-3"><div class="stat-box"><span class="num">{{ $ecole->taux_admission }}%</span><span class="lbl">Admission</span></div></div>
                    <div class="col-6 col-md-3"><div class="stat-box"><span class="num">{{ $ecole->nb_diplomes }}%</span><span class="lbl">Diplomation</span></div></div>
                    <div class="col-6 col-md-3"><div class="stat-box"><span class="num">{{ number_format($ecole->nb_etudiants ?? 0) }}</span><span class="lbl">Étudiants</span></div></div>
                    <div class="col-6 col-md-3"><div class="stat-box"><span class="num" style="font-size:1.1rem;">${{ number_format($ecole->frais_scolarite ?? 0) }}</span><span class="lbl">Frais/an</span></div></div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card">
                <h6 class="text-center fw-bold mb-4">{{ $ecole->nom }}</h6>
                
                @if($ecole->frais_scolarite)
                <div class="price-tag">
                    <span class="amount">${{ number_format($ecole->frais_scolarite) }}</span>
                    <span class="period">par an</span>
                </div>
                @endif

                @auth
                    <a href="{{ route('candidatures.create', $ecole->id) }}" class="btn-postuler">
                        <i class="fas fa-paper-plane me-2"></i> Postuler maintenant
                    </a>
                    
                    <form action="{{ route('sauvegardes.toggle', $ecole->id) }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" style="width:100%; padding:10px; border:1.5px solid var(--border); border-radius:9px; background:white; cursor:pointer;">
                            {{ Auth::user()->sauvegardes->contains('ecole_id', $ecole->id) ? '★ Sauvegardé' : '☆ Sauvegarder' }}
                        </button>
                    </form>
                @else
                    <p class="text-center text-muted small mb-3">Connectez-vous pour postuler.</p>
                    <a href="{{ route('login') }}" class="btn-postuler">Se connecter</a>
                @endauth

                @if($ecole->site_web)
                    <a href="{{ $ecole->site_web }}" target="_blank" class="btn btn-outline-secondary w-100 mt-3">Site officiel</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection