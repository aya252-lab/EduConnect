@extends('layouts.app')

@section('content')
<style>
    html {
        scroll-behavior: smooth;
    }
    .hero-section { padding: 60px 0; text-align: center; }
    .hero-title { font-size: 2.5rem; font-weight: 800; color: #1a237e; }
    .hero-title span { color: #3f51b5; }
    .search-container { max-width: 500px; margin: 30px auto; position: relative; }
    .search-input { border-radius: 50px; padding: 12px 25px; border: 1px solid #eee; box-shadow: 0 4px 15px rgba(0,0,0,0.05); width: 100%; }
    .btn-rechercher { position: absolute; right: 5px; top: 5px; border-radius: 50px; background: #ff9800; color: white; border: none; padding: 7px 20px; font-weight: 600; }
    
    .feature-card { border-radius: 20px; padding: 30px 15px; text-align: center; border: none; transition: 0.3s; height: 100%; cursor: pointer; }
    .feature-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    .icon-circle { width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; color: white; }
    .feature-text { font-size: 0.8rem; font-weight: 700; color: #333; }

    /* Alwan dyal l-icons */
    .bg-pink { background-color: #fff0f3; } .icon-pink { background-color: #ff4d6d; }
    .bg-blue { background-color: #f0f4ff; } .icon-blue { background-color: #4361ee; }
    .bg-green { background-color: #f0fff4; } .icon-green { background-color: #2ec4b6; }
    .bg-orange { background-color: #fff9f0; } .icon-orange { background-color: #ff9f1c; }
</style>

<div class="hero-section container">
    <h1 class="hero-title">Trouvez la bonne école pour<br>vos études aux <span>USA</span></h1>
    
    <form action="{{ route('ecoles.index') }}" method="GET" class="search-container">
        <input type="text" name="search" class="search-input" placeholder="Rechercher une école..." value="{{ request('search') }}">
        <button type="submit" class="btn-rechercher">Rechercher</button>
    </form>

    <div class="row g-4 mt-4">
        <!-- Card: Choix des écoles -->
        <div class="col-md-3 col-6">
            <a href="#section-ecoles" class="text-decoration-none">
                <div class="card feature-card bg-pink">
                    <div class="icon-circle icon-pink"><i class="fas fa-university"></i></div>
                    <div class="feature-text">Choix des écoles</div>
                </div>
            </a>
        </div>
        <!-- Card: Inscriptions -->
        <div class="col-md-3 col-6">
            <div class="card feature-card bg-blue">
                <div class="icon-circle icon-blue"><i class="fas fa-file-signature"></i></div>
                <div class="feature-text">Inscriptions</div>
            </div>
        </div>
        <!-- Card: Visa Étudiant -->
        <div class="col-md-3 col-6">
            <div class="card feature-card bg-green">
                <div class="icon-circle icon-green"><i class="fas fa-id-card"></i></div>
                <div class="feature-text">Visa Étudiant</div>
            </div>
        </div>
        <!-- Card: Arrivée aux USA -->
        <div class="col-md-3 col-6">
            <div class="card feature-card bg-orange">
                <div class="icon-circle icon-orange"><i class="fas fa-plane-arrival"></i></div>
                <div class="feature-text">Arrivée aux USA</div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5" id="section-ecoles">
    <h4 class="fw-bold mb-4" style="color: #1a237e;">Nos écoles partenaires</h4>
    <div class="row g-4">
        @forelse($ecoles as $ecole)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 15px;">
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-graduation-cap text-primary me-2"></i>
                    <h6 class="fw-bold mb-0">{{ $ecole->nom }}</h6>
                </div>
                <p class="text-muted small mb-3 flex-grow-1">{{ Str::limit($ecole->description, 80) }}</p>
                <div class="d-flex justify-content-between align-items-center mt-auto">
                    <span class="small text-muted"><i class="fas fa-map-marker-alt text-danger me-1"></i>{{ $ecole->ville }}</span>
                    <a href="{{ route('ecoles.show', $ecole) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Détails</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">
            <p>Aucune école trouvée pour votre recherche.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection