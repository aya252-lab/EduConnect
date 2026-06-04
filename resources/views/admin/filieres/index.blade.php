@extends('layouts.app')

@section('content')
<style>
    :root {
        --edu-violet: #7c3aed;
        --edu-violet-light: #f3f0ff;
        --edu-violet-dark: #6d28d9;
        --edu-navy: #1a1a2e;
        --edu-border: #e5e7eb;
        --edu-bg: #f8fafc;
        --edu-muted: #6b7280;
    }
    body { background-color: var(--edu-bg); }

    .admin-header-box {
        background: linear-gradient(135deg, #4c1d95 0%, #2d1b69 50%, #1a1a2e 100%);
        border-radius: 0 0 30px 30px;
        padding: 40px 0 70px;
        color: white;
    }
    .badge-admin {
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.25);
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 500;
    }
    .btn-add-custom {
        background: #7c3aed;
        color: white;
        border: none;
        border-radius: 50px;
        padding: 12px 28px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(124,58,237,0.3);
        transition: 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-add-custom:hover {
        background: #6d28d9;
        color: white;
        transform: translateY(-2px);
    }
    .filter-wrapper {
        background: white;
        border-radius: 20px;
        padding: 20px 30px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.03);
        margin-top: -40px;
        border: 1px solid var(--edu-border);
    }
    .search-input-group {
        background: #f1f5f9;
        border-radius: 50px;
        padding: 6px 6px 6px 20px;
        display: flex;
        align-items: center;
        border: 1px solid transparent;
        transition: 0.3s;
    }
    .search-input-group:focus-within {
        border-color: var(--edu-violet);
        background: white;
        box-shadow: 0 0 0 4px rgba(124,58,237,0.1);
    }
    .search-input-group input {
        border: none;
        background: transparent;
        outline: none;
        width: 100%;
        font-size: 0.95rem;
    }
    .btn-search-trigger {
        background: var(--edu-violet);
        color: white;
        border: none;
        border-radius: 50px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
    }
    .btn-search-trigger:hover { background: var(--edu-violet-dark); }

    .filiere-item-card {
        background: white;
        border: 1px solid var(--edu-border);
        border-radius: 16px;
        padding: 20px 25px;
        margin-bottom: 16px;
        transition: 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 4px 6px rgba(0,0,0,0.01);
    }
    .filiere-item-card:hover {
        border-color: #cbd5e1;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.04);
    }
    .icon-box-filiere {
        width: 55px;
        height: 55px;
        background-color: #f3f0ff;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--edu-violet);
        font-size: 1.4rem;
        flex-shrink: 0;
    }
    .filiere-info-core {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-grow: 1;
        margin-left: 15px;
    }
    .filiere-title-text {
        font-weight: 700;
        color: var(--edu-navy);
        font-size: 1.1rem;
        margin-bottom: 2px;
    }
    .establishment-tag {
        color: #ef4444;
        font-size: 0.9rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .action-group-buttons { display: flex; gap: 12px; align-items: center; }
    .btn-action-mod {
        border: 1px solid #f5a623;
        color: #f5a623;
        background: transparent;
        padding: 8px 24px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: 0.2s;
        text-decoration: none;
    }
    .btn-action-mod:hover { background: #f5a623; color: white; }
    .btn-action-sup {
        border: 1px solid #ef4444;
        color: #ef4444;
        background: transparent;
        padding: 8px 24px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: 0.2s;
        text-decoration: none;
    }
    .btn-action-sup:hover { background: #ef4444; color: white; }

    .empty-state-container {
        background: white;
        border: 1px solid var(--edu-border);
        border-radius: 20px;
        padding: 80px 40px;
        text-align: center;
        margin-top: 30px;
    }
    .empty-icon-wrapper {
        width: 90px; height: 90px;
        background: var(--edu-violet-light);
        color: var(--edu-violet);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin: 0 auto 25px;
    }

    /* ===== PAGINATION ===== */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 30px 0 50px;
        gap: 8px;
    }
    .pagination-wrapper .page-link {
        border-radius: 50px !important;
        border: 1px solid var(--edu-border);
        color: var(--edu-violet);
        padding: 8px 16px;
        font-weight: 500;
        transition: 0.2s;
    }
    .pagination-wrapper .page-item.active .page-link {
        background: var(--edu-violet);
        border-color: var(--edu-violet);
        color: white;
    }
    .pagination-wrapper .page-link:hover {
        background: var(--edu-violet-light);
        border-color: var(--edu-violet);
    }
</style>

{{-- HEADER --}}
<div class="admin-header-box">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <h2 class="fw-bold m-0" style="font-size:2rem;letter-spacing:-0.5px;">
                        <i class="fas fa-book-open me-2"></i>Gestion des Filières
                    </h2>
                    <span class="badge-admin">Espace Administration</span>
                </div>
                <p class="m-0 text-white-50 small">Gérez les filières d'études disponibles sur la plateforme EduConnect</p>
            </div>
            <a href="{{ route('admin.filieres.create') }}" class="btn-add-custom">
                <i class="fas fa-plus-circle"></i> Ajouter une filière
            </a>
        </div>
    </div>
</div>

<div class="container">
    {{-- SEARCH & STATS --}}
    <div class="filter-wrapper">
        <div class="row align-items-center g-3">
            <div class="col-md-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold" style="font-size:1.8rem;color:var(--edu-violet);">
                        {{ $filieres->total() }}
                    </span>
                    <span class="text-muted small fw-semibold text-uppercase" style="letter-spacing:0.5px;line-height:1.2;">
                        Filières<br>au total
                    </span>
                </div>
            </div>
            <div class="col-md-9">
                <form action="{{ route('admin.filieres.index') }}" method="GET" class="search-input-group">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher une filière ou un établissement...">
                    <button type="submit" class="btn-search-trigger">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- LIST --}}
    <div class="mt-4">
        @forelse($filieres as $filiere)
            <div class="filiere-item-card">
                <div class="filiere-info-core">
                    <div class="icon-box-filiere">
                        <i class="fas fa-book-reader"></i>
                    </div>
                    <div>
                        <div class="filiere-title-text">{{ $filiere->nom_filiere }}</div>
                        <div class="establishment-tag">
                            <i class="fas fa-circle" style="font-size:0.5rem;"></i>
                            {{ $filiere->ecole->nom ?? 'N/A' }}
                        </div>
                    </div>
                </div>
                <div class="action-group-buttons">
                    <a href="{{ route('admin.filieres.edit', $filiere->id) }}" class="btn-action-mod">Modifier</a>
                    <form action="{{ route('admin.filieres.destroy', $filiere->id) }}" method="POST" onsubmit="return confirm('Supprimer cette filière ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-action-sup">Supprimer</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state-container">
                <div class="empty-icon-wrapper">
                    <i class="fas fa-book-open"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">Aucune filière enregistrée.</h4>
                <p class="text-muted small mb-4">Commencez par ajouter des filières d'études.</p>
                <a href="{{ route('admin.filieres.create') }}" class="btn-add-custom px-4">
                    <i class="fas fa-plus-circle"></i> Ajouter la première filière
                </a>
            </div>
        @endforelse
    </div>

    {{-- PAGINATION FEL ASFEL --}}
    @if($filieres->hasPages())
        <div class="pagination-wrapper">
            {{ $filieres->links() }}
        </div>
    @endif
</div>
@endsection