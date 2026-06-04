@extends('layouts.app')

@section('content')

<style>
    :root {
        --edu-violet: #7c3aed;
        --edu-violet-light: #f3f0ff;
        --edu-violet-dark: #6d28d9;
        --edu-navy: #1a1a2e;
        --edu-orange: #f5a623;
        --edu-orange-light: #fff3d6;
        --edu-red: #e24b4a;
        --edu-green: #059669;
        --edu-green-light: #d1fae5;
        --edu-text: #1a1a2e;
        --edu-muted: #6b7280;
        --edu-border: #e5e7eb;
        --edu-bg: #f4f4f8;
    }
    
    body { 
        background: var(--edu-bg) !important; 
    }
    
    html, body {
        margin: 0;
        padding: 0;
        width: 100%;
        overflow-x: hidden;
    }

    .container-fluid {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 auto !important;
        padding-left: 20px !important;
        padding-right: 20px !important;
    }

    .admin-hero,
    .stats-bar,
    .col-headers,
    #schoolList,
    .edu-pagination {
        width: 100%;
        max-width: 1400px;
        margin-left: auto;
        margin-right: auto;
    }

    .admin-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #2d1b69 60%, #4c1d95 100%);
        padding: 2rem; 
        color: white;
        display: flex; 
        align-items: center;
        justify-content: space-between; 
        flex-wrap: wrap; 
        gap: 1rem;
        border-radius: 0 0 12px 12px;
    }

    .admin-hero-title {
        font-size: 22px; 
        font-weight: 700;
        display: flex; 
        align-items: center; 
        gap: 10px; 
        margin-bottom: 4px;
    }

    .admin-hero-sub { 
        font-size: 13px; 
        opacity: 0.7; 
        margin: 0; 
    }

    .badge-admin {
        background: rgba(124,58,237,0.35);
        border: 1px solid rgba(124,58,237,0.5);
        border-radius: 20px; 
        padding: 3px 12px;
        font-size: 12px; 
        font-weight: 500;
    }

    .btn-add-ecole {
        background: var(--edu-violet); 
        color: white;
        border: none; 
        border-radius: 24px; 
        padding: 10px 22px;
        font-size: 14px; 
        font-weight: 600; 
        text-decoration: none;
        display: inline-flex; 
        align-items: center; 
        gap: 8px; 
        transition: background 0.15s;
    }

    .btn-add-ecole:hover { 
        background: var(--edu-violet-dark); 
        color: white; 
    }

    .stats-bar {
        background: white; 
        border: 1px solid var(--edu-border);
        border-radius: 12px;
        padding: 0.9rem 2rem; 
        display: flex; 
        align-items: center;
        gap: 2rem; 
        flex-wrap: wrap; 
        margin-top: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .stat-item { 
        display: flex; 
        align-items: center; 
        gap: 8px; 
    }

    .stat-num { 
        font-size: 20px; 
        font-weight: 700; 
        color: var(--edu-violet); 
        line-height: 1; 
    }

    .stat-label { 
        font-size: 11px; 
        color: var(--edu-muted); 
        line-height: 1.3; 
    }

    .stat-divider { 
        width: 1px; 
        height: 32px; 
        background: var(--edu-border); 
    }

    .search-wrap { 
        margin-left: auto; 
        display: flex; 
        align-items: center; 
        gap: 8px; 
    }

    .search-input {
        border: 1px solid var(--edu-border); 
        border-radius: 24px;
        padding: 7px 16px; 
        font-size: 13px; 
        width: 220px;
        background: var(--edu-bg); 
        outline: none; 
        transition: border-color 0.15s;
    }

    .search-input:focus { 
        border-color: var(--edu-violet); 
        box-shadow: 0 0 0 3px rgba(124,58,237,0.1); 
    }

    .search-btn {
        background: var(--edu-violet); 
        border: none; 
        border-radius: 50%;
        width: 34px; 
        height: 34px; 
        display: flex; 
        align-items: center;
        justify-content: center; 
        color: white; 
        cursor: pointer; 
        font-size: 14px;
    }

    .col-headers {
        display: grid;
        grid-template-columns: 70px 2fr 1.3fr 1fr 160px;
        padding: 0 1rem 0 1.2rem; 
        margin-bottom: 10px;
    }

    .col-head {
        font-size: 11px; 
        font-weight: 600; 
        color: var(--edu-muted);
        text-transform: uppercase; 
        letter-spacing: 0.06em;
    }
    
    .col-head.end { 
        text-align: right; 
    }

    .school-card {
        background: white; 
        border-radius: 12px; 
        border: 1px solid var(--edu-border);
        display: grid; 
        grid-template-columns: 70px 2fr 1.3fr 1fr 160px;
        align-items: center; 
        padding: 0.85rem 1rem 0.85rem 1.2rem;
        margin-bottom: 8px; 
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    .school-card:hover { 
        border-color: var(--edu-violet); 
        box-shadow: 0 2px 12px rgba(124,58,237,0.1); 
    }

    .school-icon {
        width: 50px; 
        height: 50px; 
        border-radius: 12px;
        overflow: hidden;
        background: var(--edu-violet-light);
        display: flex; 
        align-items: center; 
        justify-content: center;
        color: var(--edu-violet); 
        font-size: 18px;
    }

    .school-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .school-name { 
        font-size: 14px; 
        font-weight: 600; 
        color: var(--edu-text); 
    }

    .school-country {
        display: inline-block; 
        background: var(--edu-violet-light);
        color: var(--edu-violet); 
        font-size: 11px; 
        font-weight: 600;
        padding: 2px 8px; 
        border-radius: 10px; 
        margin-top: 3px;
    }

    .school-location { 
        display: flex; 
        align-items: center; 
        gap: 5px; 
        font-size: 13px; 
        color: var(--edu-muted); 
    }

    .loc-dot { 
        width: 7px; 
        height: 7px; 
        border-radius: 50%; 
        background: var(--edu-red); 
        flex-shrink: 0; 
    }

    .status-pill {
        display: inline-flex; 
        align-items: center; 
        gap: 5px;
        padding: 4px 12px; 
        border-radius: 20px; 
        font-size: 12px; 
        font-weight: 600;
        background: var(--edu-green-light); 
        color: var(--edu-green);
    }

    .card-actions { 
        display: flex; 
        justify-content: flex-end; 
        gap: 6px; 
    }

    .btn-modifier {
        border: 1.5px solid var(--edu-orange); 
        color: var(--edu-orange);
        background: transparent; 
        border-radius: 20px; 
        padding: 5px 14px;
        font-size: 12px; 
        font-weight: 600; 
        text-decoration: none;
        transition: background 0.12s; 
        display: inline-block;
    }

    .btn-modifier:hover { 
        background: var(--edu-orange-light); 
        color: var(--edu-orange); 
    }

    .btn-supprimer {
        border: 1.5px solid var(--edu-red); 
        color: var(--edu-red);
        background: transparent; 
        border-radius: 20px; 
        padding: 5px 14px;
        font-size: 12px; 
        font-weight: 600; 
        cursor: pointer; 
        transition: background 0.12s;
    }

    .btn-supprimer:hover { 
        background: #fff0f0; 
    }

    .edu-pagination { 
        display: flex; 
        justify-content: center; 
        gap: 6px; 
        padding: 1rem 0 0.5rem; 
    }

    .alert-edu {
        background: var(--edu-green-light); 
        border: 1px solid #6ee7b7;
        color: var(--edu-green); 
        border-radius: 10px; 
        padding: 12px 16px;
        display: flex; 
        align-items: center; 
        gap: 10px;
        font-size: 14px; 
        font-weight: 500; 
        margin-bottom: 1rem;
    }

    .empty-state {
        text-align: center; 
        padding: 3rem 1rem;
        background: white; 
        border-radius: 12px; 
        border: 1px solid var(--edu-border);
    }
    
    .empty-state p { 
        color: var(--edu-muted); 
        font-size: 14px; 
    }
</style>

{{-- Hero Section --}}
<div class="admin-hero">
    <div>
        <div class="admin-hero-title">
            <i class="fas fa-university"></i>
            Gestion des Écoles
            <span class="badge-admin">Espace Administration</span>
        </div>
        <p class="admin-hero-sub">Gérez les universités disponibles sur la plateforme EduConnect</p>
    </div>
    <a href="{{ route('admin.ecoles.create') }}" class="btn-add-ecole">
        <i class="fas fa-plus-circle"></i> Ajouter une école
    </a>
</div>

{{-- Stats & Search Bar --}}
<div class="stats-bar">
    <div class="stat-item">
        <div class="stat-num">{{ $ecoles->total() }}</div>
        <div class="stat-label">Universités<br>Enregistrées</div>
    </div>
    <div class="stat-divider"></div>
    <div class="search-wrap">
        <input class="search-input" type="text" id="searchInput" placeholder="Rechercher..." oninput="filterCards()">
        <button class="search-btn">
            <i class="fas fa-search"></i>
        </button>
    </div>
</div>

<div class="container-fluid px-4 pb-4">
    @if(session('success'))
        <div class="alert-edu">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Column Headers for alignment --}}
    <div class="col-headers">
        <div class="col-head">Logo</div>
        <div class="col-head">Nom / Pays</div>
        <div class="col-head">Ville</div>
        <div class="col-head">Statut</div>
        <div class="col-head end">Actions</div>
    </div>

    {{-- School Cards List --}}
    <div id="schoolList">
        @forelse($ecoles as $ecole)
        <div class="school-card" data-name="{{ strtolower($ecole->nom) }} {{ strtolower($ecole->ville ?? '') }}">
            
            {{-- Image / Icon --}}
            <div class="school-icon">
                @if($ecole->image)
                    <img src="{{ asset('storage/'.$ecole->image) }}" alt="{{ $ecole->nom }}">
                @else
                    <i class="fas fa-university"></i>
                @endif
            </div>

            {{-- Name & Country --}}
            <div>
                <div class="school-name">{{ $ecole->nom }}</div>
                <span class="school-country">
                    {{ $ecole->pays ?? 'Pays' }}
                </span>
            </div>

            {{-- Location --}}
            <div class="school-location">
                <div class="loc-dot"></div>
                {{ $ecole->ville }}{{ $ecole->etat ? ', '.$ecole->etat : '' }}
            </div>

            {{-- Status --}}
            <div>
                <span class="status-pill">Active</span>
            </div>

            {{-- Actions --}}
            <div class="card-actions">
                <a href="{{ route('admin.ecoles.edit', $ecole->id) }}" class="btn-modifier">
                    Modifier
                </a>

                <form action="{{ route('admin.ecoles.destroy', $ecole->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cette école ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-supprimer">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <p>Aucune école enregistrée.</p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="edu-pagination">
        {{ $ecoles->links() }}
    </div>
</div>

<script>
function filterCards() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('.school-card').forEach(card => {
        card.style.display = card.dataset.name.includes(q) ? '' : 'none';
    });
}
</script>

@endsection