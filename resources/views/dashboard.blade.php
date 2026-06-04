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
        --edu-orange: #f5a623;
        --edu-red: #e24b4a;
    }
    body { background: var(--edu-bg) !important; }

    .dashboard-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #2d1b69 60%, #4c1d95 100%);
        padding: 2.5rem 0; color: white;
    }
    .stat-card {
        background: white; border-radius: 16px;
        border: 1px solid var(--edu-border);
        padding: 1.5rem; text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        transition: 0.2s;
    }
    .stat-card:hover {
        border-color: var(--edu-violet);
        box-shadow: 0 6px 20px rgba(124,58,237,0.12);
    }
    .stat-icon {
        width: 50px; height: 50px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; margin: 0 auto 12px;
    }
    .stat-number { font-size: 2rem; font-weight: 800; line-height: 1; }
    .stat-label { font-size: 13px; color: var(--edu-muted); font-weight: 500; margin-top: 4px; }

    .section-title {
        font-size: 18px; font-weight: 700;
        color: var(--edu-text); margin-bottom: 1.2rem;
        display: flex; align-items: center; gap: 8px;
    }
    .uni-card {
        background: white; border-radius: 16px;
        border: 1px solid var(--edu-border);
        overflow: hidden; transition: 0.2s;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .uni-card:hover {
        border-color: var(--edu-violet);
        box-shadow: 0 8px 25px rgba(124,58,237,0.12);
        transform: translateY(-3px);
    }
    .uni-img { height: 160px; overflow: hidden; }
    .uni-img img { width: 100%; height: 100%; object-fit: cover; }
    .uni-badge {
        position: absolute; top: 10px; right: 10px;
        background: rgba(124,58,237,0.9); color: white;
        padding: 3px 10px; border-radius: 50px;
        font-size: 11px; font-weight: 600;
    }
    .btn-details {
        background: var(--edu-violet); color: white;
        border: none; border-radius: 20px; padding: 7px 18px;
        font-size: 12px; font-weight: 600; text-decoration: none;
        transition: 0.15s;
    }
    .btn-details:hover { background: var(--edu-violet-dark); color: white; }
    .quick-link {
        background: white; border-radius: 12px;
        border: 1px solid var(--edu-border);
        padding: 1rem; text-decoration: none;
        display: flex; align-items: center; gap: 12px;
        transition: 0.15s; color: var(--edu-text);
    }
    .quick-link:hover {
        border-color: var(--edu-violet);
        box-shadow: 0 4px 12px rgba(124,58,237,0.1);
        color: var(--edu-violet);
    }
    .quick-icon {
        width: 40px; height: 40px; border-radius: 10px;
        background: var(--edu-violet-light);
        display: flex; align-items: center; justify-content: center;
        color: var(--edu-violet); font-size: 16px; flex-shrink: 0;
    }
</style>

{{-- Hero --}}
<div class="dashboard-hero">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <p class="mb-1" style="opacity:0.7; font-size:14px;">Ravi de vous revoir,</p>
                <h3 class="fw-bold mb-0">
    {{ Auth::user()->role === 'admin' ? 'Admin' : Auth::user()->name }} 👋
</h3>
                <p class="mb-0 mt-1" style="opacity:0.6; font-size:13px;">
                    @if(Auth::user()->role === 'admin')
                        Espace Administration — EduConnect
                    @else
                        Espace Étudiant — EduConnect
                    @endif
                </p>
            </div>
            @if(Auth::user()->role === 'admin')
            <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.annonces.create') }}"
   style="background:var(--edu-violet); color:white; border-radius:24px;
          padding:8px 20px; font-size:13px; font-weight:600;
          text-decoration:none; border: none;">
    <i class="fas fa-bullhorn me-1"></i> Nouvelle annonce
</a>
<a href="{{ route('admin.candidatures.index') }}"
   style="background:rgba(255,255,255,0.15); color:white; border-radius:24px;
          padding:8px 20px; font-size:13px; font-weight:600;
          text-decoration:none;">
    <i class="fas fa-file-alt me-1"></i> Candidatures
</a> 
            </div>
            @endif
        </div>
    </div>
</div>

<div class="container py-4">

    {{-- Stats --}}
    @if(Auth::user()->role === 'admin')
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#f3f0ff;">
                    <i class="fas fa-university" style="color:var(--edu-violet);"></i>
                </div>
                <div class="stat-number" style="color:var(--edu-violet);">
                    {{ \App\Models\Ecole::count() }}
                </div>
                <div class="stat-label">Universités</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fff3cd;">
                    <i class="fas fa-file-alt" style="color:#856404;"></i>
                </div>
                <div class="stat-number" style="color:#856404;">
                    {{ \App\Models\Candidature::where('statut','en_attente')->count() }}
                </div>
                <div class="stat-label">En attente</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#d1fae5;">
                    <i class="fas fa-check-circle" style="color:var(--edu-green);"></i>
                </div>
                <div class="stat-number" style="color:var(--edu-green);">
                    {{ \App\Models\Candidature::where('statut','acceptee')->count() }}
                </div>
                <div class="stat-label">Acceptées</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fee2e2;">
                    <i class="fas fa-times-circle" style="color:var(--edu-red);"></i>
                </div>
                <div class="stat-number" style="color:var(--edu-red);">
                    {{ \App\Models\Candidature::where('statut','refusee')->count() }}
                </div>
                <div class="stat-label">Refusées</div>
            </div>
        </div>
    </div>

    {{-- Quick Links Admin --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="section-title">
                <i class="fas fa-bolt" style="color:var(--edu-orange);"></i> Accès rapide
            </div>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.ecoles.index') }}" class="quick-link">
                <div class="quick-icon"><i class="fas fa-university"></i></div>
                <div>
                    <div style="font-size:13px; font-weight:600;">Universités</div>
                    <div style="font-size:11px; color:var(--edu-muted);">Gérer</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.filieres.index') }}" class="quick-link">
                <div class="quick-icon"><i class="fas fa-book-open"></i></div>
                <div>
                    <div style="font-size:13px; font-weight:600;">Filières</div>
                    <div style="font-size:11px; color:var(--edu-muted);">Gérer</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.messages.index') }}" class="quick-link">
                <div class="quick-icon"><i class="fas fa-comments"></i></div>
                <div>
                    <div style="font-size:13px; font-weight:600;">Messages</div>
                    <div style="font-size:11px; color:var(--edu-muted);">Étudiants</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.annonces.index') }}" class="quick-link">
                <div class="quick-icon"><i class="fas fa-bullhorn"></i></div>
                <div>
                    <div style="font-size:13px; font-weight:600;">Annonces</div>
                    <div style="font-size:11px; color:var(--edu-muted);">Publier</div>
                </div>
            </a>
        </div>
    </div>

    @else
    {{-- Stats étudiant --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="stat-card">
                <div class="stat-icon" style="background:#f3f0ff;">
                    <i class="fas fa-file-alt" style="color:var(--edu-violet);"></i>
                </div>
                <div class="stat-number" style="color:var(--edu-violet);">
                    {{ Auth::user()->candidatures()->count() }}
                </div>
                <div class="stat-label">Mes candidatures</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="stat-card">
                <div class="stat-icon" style="background:#d1fae5;">
                    <i class="fas fa-check-circle" style="color:var(--edu-green);"></i>
                </div>
                <div class="stat-number" style="color:var(--edu-green);">
                    {{ Auth::user()->candidatures()->where('statut','acceptee')->count() }}
                </div>
                <div class="stat-label">Acceptées</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fff3cd;">
                    <i class="fas fa-clock" style="color:#856404;"></i>
                </div>
                <div class="stat-number" style="color:#856404;">
                    {{ Auth::user()->candidatures()->where('statut','en_attente')->count() }}
                </div>
                <div class="stat-label">En attente</div>
            </div>
        </div>
    </div>
    @endif

    {{-- Universités --}}
    <div class="section-title">
        <i class="fas fa-handshake" style="color:var(--edu-orange);"></i> Nos universités partenaires
    </div>

    <div class="row g-3">
        @foreach($ecoles->take(6) as $ecole)
        <div class="col-md-4">
            <div class="uni-card">
                <div class="uni-img position-relative">
                    <img src="{{ $ecole->image ? asset('storage/'.$ecole->image) : 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=600&auto=format&fit=crop' }}"
                         alt="{{ $ecole->nom }}">
                    <span class="uni-badge">USA</span>
                </div>
                <div class="p-3">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div style="width:32px; height:32px; border-radius:8px;
                                    background:var(--edu-violet-light);
                                    display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-university" style="color:var(--edu-violet); font-size:13px;"></i>
                        </div>
                        <div style="font-size:14px; font-weight:700; color:var(--edu-text);">
                            {{ $ecole->nom }}
                        </div>
                    </div>
                    <p style="font-size:12px; color:var(--edu-muted); margin-bottom:12px; line-height:1.5;">
                        {{ Str::limit($ecole->description, 80) }}
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span style="font-size:12px; color:var(--edu-red); font-weight:600;">
                            <i class="fas fa-map-marker-alt me-1"></i>{{ $ecole->ville }}
                        </span>
                        <a href="{{ route('ecoles.show', $ecole) }}" class="btn-details">
                            Détails
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>

@endsection