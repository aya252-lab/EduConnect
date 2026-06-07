@extends('layouts.app')

@section('content')
<style>
    .dash-hero {
        background: linear-gradient(135deg, rgba(15,23,42,0.95) 0%, rgba(109,40,217,0.85) 100%),
            url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1920');
        background-size: cover;
        background-position: center;
        padding: 50px 0 80px;
        color: white;
    }
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 28px;
        text-align: center;
        border: 1.5px solid #e5e7eb;
        transition: all 0.25s;
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 40px rgba(124,58,237,0.12);
        border-color: #7c3aed;
    }
    .stat-icon {
        width: 55px; height: 55px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        margin: 0 auto 14px;
    }
    .stat-number {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 6px;
    }
    .stat-label {
        color: #64748b;
        font-size: 0.85rem;
        font-weight: 500;
    }
    .dash-card {
        background: white;
        border-radius: 20px;
        border: 1.5px solid #e5e7eb;
        padding: 28px;
    }
    .section-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 2.5px;
        color: #7c3aed;
        text-transform: uppercase;
        display: block;
        margin-bottom: 8px;
    }
    .btn-violet {
        background: #7c3aed;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 11px 28px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        display: inline-block;
        transition: 0.2s;
    }
    .btn-violet:hover {
        background: #6d28d9;
        color: white;
        box-shadow: 0 6px 20px rgba(124,58,237,0.3);
    }
    .badge-status {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
    }
</style>

{{-- ① HERO --}}
<section class="dash-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="section-label" style="color:#a78bfa;">Espace Personnel</span>
                <h1 class="fw-bold mb-2" style="font-size:2.2rem; color:white;">
                    Bonjour, {{ Auth::user()->prenom }} ! 👋
                </h1>
                <p style="color:rgba(255,255,255,0.65); font-size:0.95rem; line-height:1.75; max-width:500px;">
                    Bienvenue sur votre espace EduConnect. Gérez vos candidatures et suivez votre progression vers les USA.
                </p>
                <div class="mt-4 d-flex gap-3 flex-wrap">
                    <a href="{{ route('ecoles.index') }}" class="btn-violet">
                        <i class="fas fa-university me-2"></i> Explorer les universités
                    </a>
                    <a href="{{ route('candidatures.mes') }}"
                       style="color:rgba(255,255,255,0.7); font-size:0.875rem; font-weight:600; text-decoration:none; display:flex; align-items:center;">
                        Mes candidatures →
                    </a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-flex justify-content-end">
                <div style="width:140px; height:140px; border-radius:50%; background:rgba(167,139,250,0.15); border:2px solid rgba(167,139,250,0.3); display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-user-graduate" style="font-size:60px; color:rgba(167,139,250,0.6);"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container" style="margin-top:-40px; position:relative; z-index:10;">

    {{-- ② ALERTE ADMISSION --}}
    @if($stats['acceptee'] > 0)
    <div class="mb-4 p-4 rounded-4" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7); border:1.5px solid #86efac;">
        <div class="d-flex align-items-center gap-3">
            <div style="width:50px;height:50px;border-radius:50%;background:#22c55e;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-check" style="color:white;font-size:20px;"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-1" style="color:#15803d;">🎉 Félicitations ! Vous avez été admis !</h5>
                <p class="mb-0" style="color:#166534;font-size:0.875rem;">Préparez votre <strong>Visa F-1</strong> pour votre départ aux USA.</p>
            </div>
        </div>
    </div>
    @endif

    {{-- ③ STATISTIQUES --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#ede9fe;">
                    <i class="fas fa-folder-open" style="color:#7c3aed;"></i>
                </div>
                <div class="stat-number" style="color:#7c3aed;">{{ $stats['total'] }}</div>
                <div class="stat-label">Total Candidatures</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fef9c3;">
                    <i class="fas fa-clock" style="color:#ca8a04;"></i>
                </div>
                <div class="stat-number" style="color:#ca8a04;">{{ $stats['en_attente'] }}</div>
                <div class="stat-label">En attente</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#dcfce7;">
                    <i class="fas fa-check-circle" style="color:#16a34a;"></i>
                </div>
                <div class="stat-number" style="color:#16a34a;">{{ $stats['acceptee'] }}</div>
                <div class="stat-label">Acceptées</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fee2e2;">
                    <i class="fas fa-times-circle" style="color:#dc2626;"></i>
                </div>
                <div class="stat-number" style="color:#dc2626;">{{ $stats['refusee'] }}</div>
                <div class="stat-label">Refusées</div>
            </div>
        </div>
    </div>

    {{-- ④ TABLEAU --}}
    <div class="dash-card mb-5">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <span class="section-label">Activité récente</span>
                <h4 class="fw-bold mb-0" style="color:#0f172a;">Mes dernières candidatures</h4>
            </div>
            <a href="{{ route('candidatures.mes') }}" class="btn-violet" style="padding:8px 20px; font-size:0.85rem;">
                Voir tout →
            </a>
        </div>

        @if($recentes->isEmpty())
            <div class="text-center py-5">
                <div style="width:80px;height:80px;border-radius:50%;background:#ede9fe;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                    <i class="fas fa-folder-open" style="font-size:30px;color:#7c3aed;"></i>
                </div>
                <p style="color:#64748b;font-size:0.9rem;">Aucune candidature pour le moment.</p>
                <a href="{{ route('ecoles.index') }}" class="btn-violet mt-2">Explorer les universités</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle" style="border-collapse:separate; border-spacing:0 8px;">
                    <thead>
                        <tr style="background:#f8f7ff;">
                            <th style="padding:12px 16px; color:#64748b; font-size:0.78rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; border:none;">École</th>
                            <th style="padding:12px 16px; color:#64748b; font-size:0.78rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; border:none;">Statut</th>
                            <th style="padding:12px 16px; color:#64748b; font-size:0.78rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; border:none;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentes as $c)
                        <tr style="background:white; box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                            <td style="padding:14px 16px; border:none;">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:36px;height:36px;border-radius:10px;background:#ede9fe;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                        <i class="fas fa-university" style="color:#7c3aed;font-size:14px;"></i>
                                    </div>
                                    <strong style="color:#0f172a;">{{ $c->ecole->nom }}</strong>
                                </div>
                            </td>
                            <td style="padding:14px 16px; border:none;">
                                <span class="badge-status
                                    @if($c->statut == 'acceptee') " style="background:#dcfce7;color:#16a34a;">
                                    <i class="fas fa-check me-1"></i> Acceptée
                                    @elseif($c->statut == 'refusee') " style="background:#fee2e2;color:#dc2626;">
                                    <i class="fas fa-times me-1"></i> Refusée
                                    @else " style="background:#fef9c3;color:#ca8a04;">
                                    <i class="fas fa-clock me-1"></i> En attente
                                    @endif
                                </span>
                            </td>
                            <td style="padding:14px 16px; border:none; color:#64748b; font-size:0.875rem;">
                                <i class="fas fa-calendar me-1" style="color:#a78bfa;"></i>
                                {{ $c->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection