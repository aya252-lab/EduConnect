@extends('layouts.app')

@section('content')

{{-- Hero Section --}}
<div style="
    background-image: url('https://images.unsplash.com/photo-1562774053-701939374585?w=1600');
    background-size: cover;
    background-position: center 30%;
    min-height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
">
    <div style="position:absolute; inset:0; background: rgba(0,0,0,0.55);"></div>
    <div style="position:relative; z-index:2; text-align:center; padding: 60px 20px;">
        <span style="background: rgba(124,58,237,0.8); color:white; padding: 6px 20px; border-radius:50px; font-size:0.85rem;">
            À PROPOS D'EDUCONNECT
        </span>
        <h1 class="fw-bold text-white mt-3" style="font-size: 3rem;">Notre mission</h1>
        <p class="text-white-50" style="max-width: 600px; margin: 0 auto; font-size: 1.1rem;">
            Connecter les étudiants du monde entier aux meilleures universités américaines, simplement et efficacement.
        </p>
    </div>
</div>

{{-- Objectif + Avantages --}}
<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-6">
            <div class="p-4 rounded-4 h-100" style="background: #f8f7ff; border: 1px solid #ede9fe;">
                <small class="text-muted fw-semibold">NOTRE OBJECTIF</small>
                <h4 class="fw-bold mt-2 mb-3">
                    <i class="fas fa-bullseye" style="color:#7c3aed;"></i> EduConnect en quelques mots
                </h4>
                <p class="text-muted">
                    EduConnect est une plateforme dédiée à aider les étudiants à trouver et intégrer 
                    les meilleures universités aux États-Unis.
                </p>
                <p class="text-muted">
                    Notre plateforme vous permet de comparer les universités, consulter leurs filières, 
                    leurs frais de scolarité et leurs taux d'admission, puis de postuler directement en ligne.
                </p>
                <div class="d-flex gap-4 mt-4">
                    <div>
                        <div class="fw-bold" style="font-size:1.5rem; color:#7c3aed;">50</div>
                        <small class="text-muted">Universités</small>
                    </div>
                    <div>
                        <div class="fw-bold" style="font-size:1.5rem; color:#7c3aed;">100%</div>
                        <small class="text-muted">En ligne</small>
                    </div>
                    <div>
                        <div class="fw-bold" style="font-size:1.5rem; color:#22c55e;">Gratuit</div>
                        <small class="text-muted">Sans frais</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="p-4 rounded-4 h-100" style="background: linear-gradient(135deg, #4c1d95, #7c3aed); color:white;">
                <small style="color: rgba(255,255,255,0.7);">NOS AVANTAGES</small>
                <h4 class="fw-bold mt-2 mb-4">
                    <i class="fas fa-star" style="color:#fbbf24;"></i> Pourquoi nous choisir ?
                </h4>
                @foreach([
                    ['fa-search', 'Recherche simplifiée', 'Trouvez l\'université idéale grâce à notre moteur de recherche avancé.'],
                    ['fa-paper-plane', 'Candidature en ligne', 'Postulez directement depuis la plateforme en quelques clics.'],
                    ['fa-chart-bar', 'Informations détaillées', 'Frais, taux d\'admission, filières — tout est transparent.'],
                    ['fa-bolt', 'Suivi en temps réel', 'Suivez l\'état de vos candidatures depuis votre espace personnel.'],
                ] as $item)
                <div class="d-flex gap-3 mb-3">
                    <div style="background: rgba(255,255,255,0.15); border-radius:10px; width:40px; height:40px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <i class="fas {{ $item[0] }} text-white"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $item[1] }}</div>
                        <small style="color: rgba(255,255,255,0.7);">{{ $item[2] }}</small>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Conseils --}}
<div class="container pb-5">
    <div class="text-center mb-5">
        <small class="text-muted fw-semibold">CONSEILS</small>
        <h2 class="fw-bold mt-1">Nos conseils pour réussir</h2>
        <p class="text-muted">Suivez ces étapes pour maximiser vos chances d'admission</p>
    </div>
    <div class="row g-4">
        @foreach([
            ['fa-search', '1. Bien choisir son université', 'Comparez les universités selon vos objectifs, votre budget et votre niveau académique.'],
            ['fa-file-alt', '2. Préparer son dossier', 'Préparez un message de motivation clair et convaincant.'],
            ['fa-globe', '3. Maîtriser l\'anglais', 'La plupart des universités exigent un score TOEFL ou IELTS.'],
            ['fa-wallet', '4. Planifier son budget', 'Les frais varient généralement entre $43,000 et $62,000 par an.'],
            ['fa-calendar-check', '5. Respecter les délais', 'Soumettez votre dossier rapidement pour maximiser vos chances.'],
            ['fa-users', '6. Rejoindre la communauté', 'Échangez avec d\'autres étudiants internationaux.'],
        ] as $conseil)
        <div class="col-md-4">
            <div class="p-4 rounded-4 h-100" style="background:white; box-shadow: 0 3px 15px rgba(0,0,0,0.06);">
                <div style="background:#f3f0ff; width:45px; height:45px; border-radius:12px; display:flex; align-items:center; justify-content:center; margin-bottom:12px;">
                    <i class="fas {{ $conseil[0] }}" style="color:#7c3aed; font-size:1.1rem;"></i>
                </div>
                <h6 class="fw-bold">{{ $conseil[1] }}</h6>
                <p class="text-muted small mb-0">{{ $conseil[2] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- CTA --}}
<div class="py-5 text-center text-white" style="background: #1a1a2e;">
    <small style="color: #7c3aed; font-weight:600;">PRÊT À VOUS LANCER ?</small>
    <h2 class="fw-bold mt-2">Prêt à commencer votre aventure ?</h2>
    <p style="color: rgba(255,255,255,0.6);">Explorez nos universités partenaires et postulez dès aujourd'hui.</p>
    <a href="{{ route('ecoles.index') }}" class="btn mt-2"
       style="background:#7c3aed; color:white; border-radius:50px; padding: 12px 30px; font-weight:600;">
        <i class="fas fa-search me-2"></i> Explorer les universités
    </a>
</div>

@endsection