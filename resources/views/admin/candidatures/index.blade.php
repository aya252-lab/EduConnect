@extends('layouts.app')

@section('content')

<style>
    .page-header {
        background: linear-gradient(135deg, #1a1a2e 0%, #7c3aed 100%);
        padding: 30px 0;
        margin-bottom: 30px;
    }
    .stat-card {
        border-radius: 16px;
        border: none;
        padding: 20px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .stat-number {
        font-size: 2rem;
        font-weight: 800;
    }
    .badge-attente  { background: #fff3cd; color: #856404;  padding: 6px 14px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; }
    .badge-acceptee { background: #d1fae5; color: #065f46;  padding: 6px 14px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; }
    .badge-refusee  { background: #fee2e2; color: #991b1b;  padding: 6px 14px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; }
    .table-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .table thead th {
        background: #f8f7ff;
        color: #1a1a2e;
        font-weight: 600;
        font-size: 0.85rem;
        border: none;
        padding: 14px 16px;
    }
    .table tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        font-size: 0.88rem;
        border-color: #f0f0f5;
    }
    .btn-accept {
        background: #d1fae5; color: #065f46;
        border: none; border-radius: 8px;
        padding: 6px 14px; font-size: 0.8rem; font-weight: 600;
        transition: 0.2s;
    }
    .btn-accept:hover { background: #065f46; color: white; }
    .btn-refuse {
        background: #fee2e2; color: #991b1b;
        border: none; border-radius: 8px;
        padding: 6px 14px; font-size: 0.8rem; font-weight: 600;
        transition: 0.2s;
    }
    .btn-refuse:hover { background: #991b1b; color: white; }
    .btn-attente {
        background: #fff3cd; color: #856404;
        border: none; border-radius: 8px;
        padding: 6px 14px; font-size: 0.8rem; font-weight: 600;
        transition: 0.2s;
    }
    .btn-attente:hover { background: #856404; color: white; }
    .filter-btn {
        border-radius: 50px;
        padding: 7px 18px;
        font-size: 0.85rem;
        font-weight: 500;
        border: 2px solid #e5e7eb;
        background: white;
        color: #1a1a2e;
        text-decoration: none;
        transition: 0.2s;
    }
    .filter-btn:hover, .filter-btn.active-filter {
        border-color: #7c3aed;
        color: #7c3aed;
        background: #f3f0ff;
    }
    .modal-reason .form-control {
        border-radius: 10px;
        border: 2px solid #e5e7eb;
        font-size: 0.88rem;
    }
    .modal-reason .form-control:focus {
        border-color: #7c3aed;
        box-shadow: none;
    }
</style>

{{-- Header --}}
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="text-white fw-700 mb-1">
                    <i class="fas fa-file-alt me-2"></i> Suivi des Candidatures
                </h4>
                <p class="text-white opacity-75 mb-0" style="font-size:0.88rem;">
                    Espace Administration | EduConnect
                </p>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5">

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3 mb-4" style="background:#d1fae5; color:#065f46;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background:#f3f0ff;">
                <div class="stat-number" style="color:#7c3aed;">{{ $total }}</div>
                <div style="font-size:0.82rem; color:#6b7280; font-weight:500;">Total</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background:#fff3cd;">
                <div class="stat-number" style="color:#856404;">{{ $enAttente }}</div>
                <div style="font-size:0.82rem; color:#6b7280; font-weight:500;">En attente</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background:#d1fae5;">
                <div class="stat-number" style="color:#065f46;">{{ $acceptees }}</div>
                <div style="font-size:0.82rem; color:#6b7280; font-weight:500;">Acceptées</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background:#fee2e2;">
                <div class="stat-number" style="color:#991b1b;">{{ $refusees }}</div>
                <div style="font-size:0.82rem; color:#6b7280; font-weight:500;">Refusées</div>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="d-flex gap-2 flex-wrap mb-4">
        <a href="?statut=" class="filter-btn {{ !request('statut') ? 'active-filter' : '' }}">
            <i class="fas fa-list me-1"></i> Toutes
        </a>
        <a href="?statut=en_attente" class="filter-btn {{ request('statut') == 'en_attente' ? 'active-filter' : '' }}">
            ⏳ En attente
        </a>
        <a href="?statut=acceptee" class="filter-btn {{ request('statut') == 'acceptee' ? 'active-filter' : '' }}">
            ✅ Acceptées
        </a>
        <a href="?statut=refusee" class="filter-btn {{ request('statut') == 'refusee' ? 'active-filter' : '' }}">
            ❌ Refusées
        </a>
    </div>

    {{-- Tableau --}}
    <div class="table-card card">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Filière</th>
                        <th>École</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($candidatures as $c)
                    <tr>
                        <td>
                            <div class="fw-600">{{ $c->user->name ?? 'Inconnu' }}</div>
                            <div style="font-size:0.78rem; color:#6b7280;">{{ $c->user->email ?? '' }}</div>
                        </td>
                        <td>{{ $c->filiere->nom ?? 'N/A' }}</td>
                        <td>
                            <span style="color:#7c3aed; font-weight:600;">
                                <i class="fas fa-university me-1" style="font-size:11px;"></i>
                                {{ $c->ecole->nom ?? ($c->filiere->ecole->nom ?? 'N/A') }}
                            </span>
                        </td>
                        <td style="color:#6b7280;">
                            {{ $c->created_at ? $c->created_at->format('d/m/Y') : 'N/A' }}
                        </td>
                        <td>
                            @if ($c->statut === 'acceptee')
                                <span class="badge-acceptee">✅ Acceptée</span>
                            @elseif ($c->statut === 'refusee')
                                <span class="badge-refusee">❌ Refusée</span>
                            @else
                                <span class="badge-attente">⏳ En attente</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2 flex-wrap">

                                {{-- Accepter --}}
                                @if($c->statut !== 'acceptee')
                                <form action="{{ route('admin.candidatures.accepter', $c->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-accept">
                                        <i class="fas fa-check me-1"></i> Accepter
                                    </button>
                                </form>
                                @endif

                                {{-- Refuser --}}
                                @if($c->statut !== 'refusee')
                                <button class="btn-refuse" data-bs-toggle="modal" 
                                        data-bs-target="#refuserModal{{ $c->id }}">
                                    <i class="fas fa-times me-1"></i> Refuser
                                </button>
                                @endif

                                {{-- En attente --}}
                                @if($c->statut !== 'en_attente')
                                <form action="{{ route('admin.candidatures.attente', $c->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-attente">
                                        <i class="fas fa-clock me-1"></i> Attente
                                    </button>
                                </form>
                                @endif

                            </div>
                        </td>
                    </tr>

                    {{-- Modal Refus --}}
                    <div class="modal fade modal-reason" id="refuserModal{{ $c->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 rounded-4">
                                <div class="modal-header border-0 pb-0">
                                    <h6 class="modal-title fw-700">
                                        <i class="fas fa-times-circle text-danger me-2"></i>
                                        Raison du refus
                                    </h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('admin.candidatures.refuser', $c->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <div class="modal-body">
                                        <p style="font-size:0.85rem; color:#6b7280;">
                                            Candidature de <strong>{{ $c->user->name ?? 'Inconnu' }}</strong> 
                                            pour <strong>{{ $c->filiere->nom ?? 'N/A' }}</strong>
                                        </p>
                                        <textarea name="message_refus" class="form-control" rows="3" 
                                                  placeholder="Expliquez la raison du refus..." 
                                                  required></textarea>
                                    </div>
                                    <div class="modal-footer border-0 pt-0">
                                        <button type="button" class="btn btn-light rounded-3" 
                                                data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn rounded-3" 
                                                style="background:#991b1b; color:white;">
                                            <i class="fas fa-times me-1"></i> Confirmer le refus
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5" style="color:#6b7280;">
                            <i class="fas fa-inbox fa-2x mb-3 d-block opacity-50"></i>
                            Aucune candidature trouvée
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $candidatures->appends(request()->query())->links() }}
    </div>

</div>

@endsection