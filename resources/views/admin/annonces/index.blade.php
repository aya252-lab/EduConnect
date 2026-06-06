@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color:#1e293b;">
                <i class="fas fa-bullhorn me-2" style="color:#7c3aed;"></i> Gestion des Annonces
            </h4>
            <p class="text-muted small mb-0">Gérez les annonces visibles par les étudiants</p>
        </div>
        <a href="{{ route('admin.annonces.create') }}" class="btn btn-purple">
            <i class="fas fa-plus me-1"></i> Nouvelle annonce
        </a>
    </div>

    {{-- FLASH --}}
    @if(session('success'))
        <div class="alert alert-success rounded-3 border-0 shadow-sm">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- TABLE --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#f8fafc;">
                    <tr>
                        <th class="ps-4 py-3 text-muted fw-600 small">TITRE</th>
                        <th class="py-3 text-muted fw-600 small">TYPE</th>
                        <th class="py-3 text-muted fw-600 small">STATUT</th>
                        <th class="py-3 text-muted fw-600 small">DATE</th>
                        <th class="py-3 text-muted fw-600 small">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($annonces as $annonce)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold" style="color:#1e293b;">{{ $annonce->titre }}</div>
                            <div class="text-muted small">{{ Str::limit($annonce->contenu, 60) }}</div>
                        </td>
                        <td>
                            @if($annonce->type === 'urgent')
                                <span class="badge rounded-pill" style="background:#ede9fe;color:#7c3aed;padding:7px 14px;">
                                    <i class="fas fa-bolt me-1"></i> Urgent
                                </span>
                            @elseif($annonce->type === 'evenement')
                                <span class="badge rounded-pill" style="background:#ede9fe;color:#7c3aed;padding:7px 14px;">
                                    <i class="fas fa-calendar-alt me-1"></i> Événement
                                </span>
                            @else
                                <span class="badge rounded-pill" style="background:#ede9fe;color:#7c3aed;padding:7px 14px;">
                                    <i class="fas fa-info-circle me-1"></i> Info
                                </span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.annonces.toggle', $annonce->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="badge border-0 rounded-pill px-3 py-2"
                                    style="{{ $annonce->active ? 'background:#ede9fe;color:#7c3aed;' : 'background:#f8fafc;color:#94a3b8;' }}">
                                    @if($annonce->active)
                                        <i class="fas fa-check me-1"></i> Active
                                    @else
                                        <i class="fas fa-pause me-1"></i> Inactive
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="text-muted small">
                            {{ $annonce->created_at->format('d/m/Y') }}
                        </td>
                        <td>
                            <form action="{{ route('admin.annonces.destroy', $annonce->id) }}" method="POST"
                                  onsubmit="return confirm('Supprimer cette annonce ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                    <i class="fas fa-trash-alt me-1"></i> Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-2x mb-2 d-block" style="color:#cbd5e1;"></i>
                            Aucune annonce pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-3 d-flex justify-content-end">
        {{ $annonces->links() }}
    </div>

</div>

<style>
.btn-purple {
    background: #7c3aed;
    color: white;
    border: none;
    border-radius: 12px;
    padding: 10px 20px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: 0.2s;
    text-decoration: none;
}
.btn-purple:hover {
    background: #6d28d9;
    color: white;
    transform: translateY(-1px);
}
.fw-600 { font-weight: 600; }
</style>
@endsection
