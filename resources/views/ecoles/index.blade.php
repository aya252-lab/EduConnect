@extends('layouts.app')

@section('content')
<style>
    :root {
        --violet: #7c3aed;
        --violet-light: #ede9fe;
        --violet-mid: #a78bfa;
        --dark: #0f172a;
        --text: #334155;
        --muted: #64748b;
        --bg: #f8f7ff;
        --border: #e5e7eb;
    }

    /* Hero avec ton image de fond locale */
    .index-hero {
        background: linear-gradient(135deg, rgba(15,23,42,0.95) 0%, rgba(109,40,217,0.85) 100%),
            url('{{ asset("images/bg-accueil.jpg") }}') center/cover;
        padding: 70px 0 90px;
        text-align: center;
        color: white;
    }
    .index-hero h1 { font-size: 2.4rem; font-weight: 800; letter-spacing: -0.5px; }
    .index-hero h1 span { color: #a78bfa; border-bottom: 3px solid rgba(167,139,250,0.4); }
    .index-hero p   { color: rgba(255,255,255,0.6); font-size: 1rem; margin: 10px 0 0; }

    /* Barre de recherche */
    .search-bar {
        background: white;
        border-radius: 14px;
        display: flex;
        align-items: center;
        max-width: 640px;
        margin: -28px auto 0;
        padding: 7px 7px 7px 18px;
        border: 1.5px solid var(--border);
        box-shadow: 0 20px 60px rgba(124,58,237,0.13);
        position: relative;
        z-index: 20;
        gap: 10px;
    }
    .search-bar input {
        flex: 1; border: none; outline: none;
        font-size: 1.4rem; color: var(--dark);
        font-family: 'Poppins', sans-serif;
        background: transparent;
    }
    .search-bar input::placeholder { color: #94a3b8; }
    .search-bar button {
        background: var(--violet); color: white;
        border: none; border-radius: 9px;
        padding: 10px 22px; font-weight: 700;
        font-size: 1.4rem; cursor: pointer;
        font-family: 'Poppins', sans-serif;
        white-space: nowrap; transition: 0.2s;
    }
    .search-bar button:hover { background: #6d28d9; }

    /* Filtres */
    .filter-bar {
        display: flex; gap: 10px; flex-wrap: wrap;
        align-items: center; margin-bottom: 28px;
    }
    .filter-bar select {
        border: 1.5px solid var(--border);
        border-radius: 9px; padding: 10px 16px;
        font-size: 1.4rem; color: var(--text);
        font-family: 'Poppins', sans-serif;
        background: white; cursor: pointer;
        outline: none; transition: border-color 0.2s;
    }
    .filter-bar select:focus { border-color: var(--violet); }
    .results-count {
        font-size: 0.95rem; color: var(--muted);
        margin-left: auto;
    }

    /* Cartes */
    .ecole-card {
        background: white;
        border: 1.5px solid var(--border);
        border-radius: 16px;
        transition: all 0.22s ease;
        height: 100%;
    }
    .ecole-card:hover {
        transform: translateY(-5px);
        border-color: var(--violet);
        box-shadow: 0 16px 40px rgba(124,58,237,0.1);
    }
    .card-avatar {
        width: 46px; height: 46px;
        border-radius: 10px;
        background: var(--violet);
        color: white; font-weight: 800;
        font-size: 1rem;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .card-name { font-size: 1.15rem; font-weight: 700; color: var(--dark); margin: 0; }
    .card-city { font-size: 1rem; color: var(--muted); margin: 0; }
    .stat-pill {
        background: var(--bg);
        border-radius: 8px; padding: 10px;
        text-align: center; flex: 1;
    }
    .stat-pill .val { font-size: 1rem; font-weight: 700; display: block; }
    .stat-pill .lbl { font-size: 0.85rem; color: var(--muted); display: block; margin-top: 2px; }
    .card-btn {
        display: flex; align-items: center; justify-content: space-between;
        background: var(--bg); color: var(--violet);
        border: 1.5px solid var(--border);
        border-radius: 9px; padding: 10px 16px;
        font-weight: 600; font-size: 1rem;
        text-decoration: none; transition: 0.2s;
    }
    .ecole-card:hover .card-btn {
        background: var(--violet); color: white; border-color: var(--violet);
    }

    /* Pagination */
    .page-link { border-radius: 8px !important; font-family: 'Poppins', sans-serif; }
    .page-item.active .page-link {
        background: var(--violet) !important;
        border-color: var(--violet) !important;
    }

    /* Badge taux */
    .badge-taux {
        font-size: 0.85rem; font-weight: 700;
        padding: 4px 11px; border-radius: 20px;
    }
    .badge-taux.low  { background: #fef2f2; color: #dc2626; }
    .badge-taux.mid  { background: #fff7ed; color: #d97706; }
    .badge-taux.high { background: #f0fdf4; color: #16a34a; }
</style>

{{-- Hero --}}
<section class="index-hero">
    <div class="container">
        <p style="color:#a78bfa; font-size:0.85rem; font-weight:700; letter-spacing:2.5px; text-transform:uppercase; margin-bottom:12px;">
            {{ $ecoles->total() }} universités disponibles
        </p>
        <h1>Trouvez votre université <span>idéale</span></h1>
        <p>Les meilleures institutions américaines, toutes les informations en un seul endroit</p>
    </div>
</section>

{{-- Barre de recherche --}}
<div class="container" style="position:relative; z-index:20;">
    <form action="{{ route('ecoles.index') }}" method="GET" class="search-bar">
        <i class="fas fa-search" style="color:#94a3b8; font-size:0.85rem; flex-shrink:0;"></i>
        <input type="text" name="search"
               placeholder="Université ou ville (ex: Harvard, New York...)"
               value="{{ request('search') }}">
        <button type="submit">
            <i class="fas fa-search me-1"></i> Rechercher
        </button>
    </form>
</div>

{{-- Contenu principal --}}
<div class="container py-5">

    {{-- Filtres --}}
    <form action="{{ route('ecoles.index') }}" method="GET" id="filterForm">
        <input type="hidden" name="search" value="{{ request('search') }}">
        <div class="filter-bar">
            <select name="tri" onchange="document.getElementById('filterForm').submit()">
                <option value="">Trier par</option>
                <option value="taux_asc"   {{ request('tri') == 'taux_asc'   ? 'selected' : '' }}>Taux d'admission ↑</option>
                <option value="taux_desc"  {{ request('tri') == 'taux_desc'  ? 'selected' : '' }}>Taux d'admission ↓</option>
                <option value="frais_asc"  {{ request('tri') == 'frais_asc'  ? 'selected' : '' }}>Frais les moins chers</option>
                <option value="frais_desc" {{ request('tri') == 'frais_desc' ? 'selected' : '' }}>Frais les plus élevés</option>
                <option value="nom_asc"    {{ request('tri') == 'nom_asc'    ? 'selected' : '' }}>Nom A → Z</option>
            </select>

            <select name="frais_max" onchange="document.getElementById('filterForm').submit()">
                <option value="">Budget max</option>
                <option value="30000" {{ request('frais_max') == '30000' ? 'selected' : '' }}>- de $30k/an</option>
                <option value="40000" {{ request('frais_max') == '40000' ? 'selected' : '' }}>- de $40k/an</option>
                <option value="50000" {{ request('frais_max') == '50000' ? 'selected' : '' }}>- de $50k/an</option>
                <option value="65000" {{ request('frais_max') == '65000' ? 'selected' : '' }}>- de $65k/an</option>
            </select>

            <select name="taux_min" onchange="document.getElementById('filterForm').submit()">
                <option value="">Taux d'admission</option>
                <option value="50" {{ request('taux_min') == '50' ? 'selected' : '' }}>+ de 50% (accessible)</option>
                <option value="20" {{ request('taux_min') == '20' ? 'selected' : '' }}>+ de 20% (modéré)</option>
                <option value="0"  {{ request('taux_min') == '0'  ? 'selected' : '' }}>Tous niveaux</option>
            </select>

            @if(request()->hasAny(['search','tri','frais_max','taux_min']))
                <a href="{{ route('ecoles.index') }}"
                   style="font-size:1rem; color:var(--violet); text-decoration:none; font-weight:600;">
                    <i class="fas fa-times me-1"></i> Réinitialiser
                </a>
            @endif

            <span class="results-count">
                {{ $ecoles->total() }} université{{ $ecoles->total() > 1 ? 's' : '' }} trouvée{{ $ecoles->total() > 1 ? 's' : '' }}
            </span>
        </div>
    </form>

    {{-- Grille --}}
    @if($ecoles->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-university fa-3x mb-3" style="color:#ddd6fe;"></i>
            <h5 style="color:var(--muted);">Aucune université trouvée</h5>
            <a href="{{ route('ecoles.index') }}" class="btn-violet mt-3 d-inline-block" style="padding:10px 24px; border-radius:9px; background:var(--violet); color:white; text-decoration:none; font-weight:700;">
                Voir toutes les universités
            </a>
        </div>
    @else
        <div class="row g-4">
            @foreach($ecoles as $ecole)
                @php
                    $t = $ecole->taux_admission;
                    $tauxClass = $t <= 10 ? 'low' : ($t <= 30 ? 'mid' : 'high');
                    $tauxLabel = $t <= 10 ? 'Très sélective' : ($t <= 30 ? 'Sélective' : 'Accessible');
                    
                    // Récupération de la première lettre pour l'avatar (Sécurisé sans l'extension PHP intl)
                    $firstLetter = substr($ecole->nom, 0, 1);
                    $firstLetter = strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', $firstLetter));

                    // Si l'école possède une photo spécifique en base de données, on la prend, sinon on met ton image locale par défaut
                    $photoUrl = $ecole->photo ? asset('storage/' . $ecole->photo) : asset('images/campus-default.jpg');
                @endphp
                <div class="col-lg-4 col-md-6">
                    <div class="ecole-card p-4">

                        {{-- Image de l'université --}}
                        <div style="height:160px; border-radius:12px; overflow:hidden; margin-bottom:16px; position:relative;">
                            <img src="{{ $photoUrl }}"
                                 alt="{{ $ecole->nom }}"
                                 style="width:100%; height:100%; object-fit:cover;"
                                 onerror="this.src='{{ asset('images/campus-default.jpg') }}'">
                            <div style="position:absolute; top:10px; right:10px;">
                                <span class="badge-taux {{ $tauxClass }}">{{ $tauxLabel }}</span>
                            </div>
                        </div>

                        {{-- Header --}}
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="card-avatar">{{ strtoupper($firstLetter) }}</div>
                            <div style="flex:1; min-width:0;">
                                <p class="card-name">{{ $ecole->nom }}</p>
                                <p class="card-city">
                                    <i class="fas fa-location-dot me-1"></i>{{ $ecole->ville }}, USA
                                </p>
                            </div>
                        </div>

                        {{-- Stats --}}
                        <div class="d-flex gap-2 mb-4">
                            <div class="stat-pill">
                                <span class="val" style="color:var(--violet);">{{ $ecole->taux_admission }}%</span>
                                <span class="lbl">Admission</span>
                            </div>
                            <div class="stat-pill">
                                <span class="val" style="color:#059669;">${{ number_format($ecole->frais_scolarite / 1000, 0) }}k</span>
                                <span class="lbl">Frais /an</span>
                            </div>
                            <div class="stat-pill">
                                <span class="val" style="color:#0f172a;">{{ $ecole->nb_diplomes ?? 'N/A' }}{{ $ecole->nb_diplomes ? '%' : '' }}</span>
                                <span class="lbl">Diplomation</span>
                            </div>
                        </div>

                        {{-- Bouton --}}
                        <a href="{{ route('ecoles.show', $ecole->id) }}" class="card-btn">
                            <span>Découvrir l'université</span>
                            <i class="fas fa-arrow-right" style="font-size:0.8rem;"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $ecoles->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection