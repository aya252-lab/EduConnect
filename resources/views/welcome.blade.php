@extends('layouts.app')

@section('content')
<style>
    :root {
        --edu-violet: #7c3aed;
        --edu-violet-light: #f3f0ff;
        --edu-violet-dark: #6d28d9;
        --edu-navy: #1a1a2e;
        --edu-orange: #f5a623;
        --edu-border: #e5e7eb;
        --edu-bg: #f4f4f8;
        --edu-muted: #6b7280;
    }

    /* ===== HERO WITH BACKGROUND IMAGE ===== */
    .hero {
        position: relative;
        background: url('https://images.unsplash.com/photo-1622397333309-3056849bc70b?q=80&w=1400&auto=format&fit=crop') no-repeat center center;
        background-size: cover;
        padding: 100px 0 140px;
        color: white;
        text-align: center;
        border-radius: 0 0 50px 50px;
        overflow: hidden;
    }
    
    .hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(26, 26, 46, 0.88) 0%, rgba(45, 27, 105, 0.85) 60%, rgba(76, 29, 149, 0.82) 100%);
        z-index: 1;
    }
    
    .hero .container {
        position: relative;
        z-index: 2;
    }
    
    .hero h1 { 
        font-size: 3.2rem; 
        font-weight: 800; 
        line-height: 1.2; 
        text-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    .hero h1 span { 
        color: #a78bfa; 
    }

    /* ===== SEARCH ===== */
    .search-container { position: relative; max-width: 900px; margin: -50px auto 0; z-index: 3; }
    .search-bar {
        background: white; border-radius: 100px;
        padding: 12px; box-shadow: 0 15px 35px rgba(0,0,0,0.12);
        display: flex; align-items: center; border: 1px solid var(--edu-border);
    }
    .search-bar input { border: none; padding-left: 15px; font-size: 14px; }
    .search-bar input:focus { box-shadow: none; outline: none; }
   .btn-explorer {
    background: var(--edu-violet); /* Rj3at f l-violet */
    color: white;
    border-radius: 50px; 
    padding: 12px 40px;
    font-weight: 700; 
    border: none; 
    transition: 0.3s; 
    white-space: nowrap;
}
.btn-explorer:hover { 
    background: var(--edu-violet-dark); /* Kaywelli violet ghameq melli t7et 3lih la souris */
    color: white; 
}

    /* ===== SECTION TITLES ===== */
    .section-title { color: var(--edu-navy); font-weight: 700; }
    .subtitle {
        color: var(--edu-violet); font-weight: 700;
        text-transform: uppercase; font-size: 0.8rem; letter-spacing: 2px;
    }

    /* ===== SERVICE CARDS ===== */
    .service-card {
        border: 1px solid var(--edu-border); border-radius: 16px;
        padding: 30px; transition: 0.3s; background: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05); height: 100%;
    }
    .service-card:hover {
        border-color: var(--edu-violet);
        box-shadow: 0 8px 25px rgba(124,58,237,0.12);
        transform: translateY(-5px);
    }
    .icon-square {
        width: 55px; height: 55px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;
        background: var(--edu-violet-light);
    }
    .icon-square i { color: var(--edu-violet); }

    /* ===== TIMELINE DESIGN ===== */
    .style-timeline-section {
        background-color: #f6f5ff;
    }
    .timeline-wrapper {
        max-width: 1100px;
        margin: 0 auto;
    }
    .timeline-line {
        position: absolute;
        top: 25px;
        left: 8%;
        right: 8%;
        height: 2px;
        background: #e2d9ff;
        z-index: 1;
    }
    @media (max-width: 768px) {
        .timeline-line { display: none; }
    }
    .timeline-circle {
        width: 50px;
        height: 50px;
        background-color: var(--edu-violet);
        color: white;
        font-weight: 700;
        font-size: 1.05rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(124, 58, 237, 0.35);
        transition: transform 0.3s ease;
    }
    .timeline-item:hover .timeline-circle {
        transform: scale(1.1);
    }
    .timeline-step-title {
        font-size: 1rem;
        font-weight: 700;
    }

    /* ===== LIST BENEFITS (BHAL IMAGE 1) ===== */
    .benefit-list {
        list-style: none;
        padding-left: 0;
    }
    .benefit-list li {
        position: relative;
        padding-left: 30px;
        margin-bottom: 12px;
        font-size: 0.95rem;
        color: #4b5563;
    }
    .benefit-list li i {
        position: absolute;
        left: 0;
        top: 4px;
        color: #a78bfa;
        font-size: 1.1rem;
    }
    .btn-link-violet {
        color: var(--edu-violet);
        font-weight: 600;
        text-decoration: underline;
        font-size: 0.95rem;
        transition: 0.2s;
    }
    .btn-link-violet:hover {
        color: var(--edu-violet-dark);
    }
</style>

{{-- HERO --}}
<section class="hero">
    <div class="container text-center">
        <h1 class="mb-4">
            Votre université idéale <br>
            <span>aux États-Unis</span>
        </h1>
        <p class="lead mb-0 mx-auto" style="opacity:0.85; max-width:650px; font-weight: 500;">
            Nous simplifions vos démarches en servant d'intermédiaire entre vous et les administrations américaines pour garantir votre succès.
        </p>
    </div>
</section>

{{-- SEARCH --}}
<div class="container search-container px-3">
    <form action="{{ route('ecoles.index') }}" method="GET" class="search-bar">
        <i class="fas fa-search text-muted ms-3 fs-5"></i>
        <input type="text" name="search" class="form-control"
               placeholder="Quelle filière ou université recherchez-vous ?">
        <div class="vr mx-3" style="height:40px; opacity:0.2;"></div>
        <i class="fas fa-map-marker-alt text-muted fs-5"></i>
        <input type="text" name="location" class="form-control"
               placeholder="État ou Ville (ex: California)">
        <button type="submit" class="btn-explorer ms-2">Explorer</button>
    </form>
</div>

{{-- SERVICES --}}
<section class="py-5" style="background:#f4f4f8; margin-top: 80px;">
    <div class="container py-4 text-center">
        <h6 class="subtitle mb-2">Nos Services</h6>
        <h2 class="section-title mb-5">Ce que nous faisons pour vous</h2>

        <div class="row g-4 mt-2">
            @php
                $services = [
                    ['icon' => 'fa-university',   'title' => 'Choix des écoles',  'desc' => 'Trouvez l\'université qui correspond le mieux à vos notes et ambitions.'],
                    ['icon' => 'fa-file-alt',      'title' => 'Gestion de dossier','desc' => 'Nous vérifions et organisons vos documents pour qu\'ils soient acceptés.'],
                    ['icon' => 'fa-handshake',     'title' => 'Liaison Directe',   'desc' => 'Nous servons de pont entre vous et les universités de votre choix.'],
                    ['icon' => 'fa-check-circle',  'title' => 'Suivi d\'Admission', 'desc' => 'Nous vous accompagnons jusqu\'à la réception de votre lettre officielle.'],
                ];
            @endphp
            @foreach($services as $service)
            <div class="col-md-3">
                <div class="service-card d-flex flex-column">
                    <div class="icon-square mb-3">
                        <i class="fas {{ $service['icon'] }}"></i>
                    </div>
                    <h6 class="fw-bold">{{ $service['title'] }}</h6>
                    <p class="text-muted small mb-4">{{ $service['desc'] }}</p>
                    <a href="{{ route('ecoles.index') }}" class="mt-auto fw-bold text-decoration-none"
                       style="color:var(--edu-violet); font-size:13px;">En savoir plus →</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- PARCOURS --}}
<section class="py-5 style-timeline-section">
    <div class="container py-5 text-center">
        <h6 class="subtitle mb-2">Processus</h6>
        <h2 class="section-title mb-3">Votre parcours en 5 étapes</h2>
        <p class="text-muted small mb-5">Simple, rapide et transparent.</p>

        <div class="timeline-wrapper mt-5 position-relative">
            <div class="timeline-line"></div>

            <div class="row g-4 position-relative" style="z-index: 2;">
                @php
                    $steps = [
                        ['no' => '01', 'title' => 'Inscription',   'desc' => 'Créer votre compte.'],
                        ['no' => '02', 'title' => 'Sélection',     'desc' => 'Choisissez vos universités.'],
                        ['no' => '03', 'title' => 'Vérification',  'desc' => 'Validation des documents.'],
                        ['no' => '04', 'title' => 'Liaison Admin', 'desc' => 'Envoi des files.'],
                        ['no' => '05', 'title' => 'Admission',     'desc' => 'Lettre d\'acceptation.'],
                    ];
                @endphp
                @foreach($steps as $step)
                <div class="col-md col-sm-6 timeline-item">
                    <div class="timeline-circle mb-3 mx-auto">
                        {{ $step['no'] }}
                    </div>
                    <h6 class="fw-bold mb-1 timeline-step-title" style="color: var(--edu-navy);">{{ $step['title'] }}</h6>
                    <p class="text-muted small px-2 mb-0" style="font-size: 0.85rem;">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- POURQUOI EDUCONNECT (BHAL IMAGE 1) --}}
<section class="py-5 bg-white">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h6 class="subtitle mb-2">L'INTERMÉDIAIRE DE CONFIANCE</h6>
                <h2 class="section-title mb-4" style="font-size:2.5rem;">Pourquoi choisir EduConnect ?</h2>
                <p class="text-muted mb-4" style="line-height:1.7;">
                    Nous sommes votre représentant auprès des universités américaines pour garantir que votre dossier soit traité avec succès.
                </p>
                
                <ul class="benefit-list mb-4">
                    <li><i class="far fa-check-circle"></i> Expertise complète des procédures d'admission américaines</li>
                    <li><i class="far fa-check-circle"></i> Suivi personnalisé à chaque étape de votre dossier</li>
                    <li><i class="far fa-check-circle"></i> Réseau de 500+ universités partenaires aux USA</li>
                    <li><i class="far fa-check-circle"></i> Traitement rapide, transparent et sécurisé</li>
                </ul>

                <a href="#" class="btn-link-violet">En savoir plus</a>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800"
                     class="img-fluid shadow-lg" style="border-radius:30px;" alt="EduConnect students">
            </div>
        </div>
    </div>
</section>

{{-- CTA (BHAL IMAGE 1 - CARD DARK) --}}
<section class="py-5 bg-white">
    <div class="container my-4">
        <div class="mx-auto p-5 text-center text-white shadow-lg" 
             style="background-color: #0f172a; border-radius: 30px; max-width: 1000px;">
            <h6 class="text-uppercase fw-bold mb-3" style="color: #a78bfa; font-size: 0.8rem; letter-spacing: 2px;">
                PRÊT À VOUS LANCER ?
            </h6>
            <h2 class="fw-bold mb-3" style="font-size: 2.2rem; letter-spacing: -0.5px;">
                Commencez votre aventure américaine
            </h2>
            <p class="mb-4 small opacity-75 mx-auto" style="max-width: 600px;">
                Rejoignez des milliers d'étudiants qui ont réalisé leur rêve avec EduConnect.
            </p>
            <div class="d-flex justify-content-center align-items-center gap-4 mt-2">
                <a href="{{ route('register') }}" class="fw-bold text-decoration-underline" style="color: #3b82f6; font-size: 0.95rem;">
                    Créer mon compte
                </a>
                <a href="{{ route('ecoles.index') }}" class="fw-bold text-white text-decoration-none" style="font-size: 0.95rem;">
                    Voir les universités →
                </a>
            </div>
        </div>
    </div>
</section>

{{-- FOOTER (BHAL IMAGE 1) --}}
<footer class="py-5" style="background-color: #0b0f19; color: #9ca3af;">
    <div class="container py-3">
        <div class="row g-4 text-start">
            <div class="col-md-4">
                <h5 class="fw-bold mb-3 text-white" style="font-size: 1.2rem;">
                    Edu<span style="color: #a78bfa;">Connect</span>
                </h5>
                <p class="small lh-base opacity-75" style="max-width: 280px; font-size: 0.85rem;">
                    La plateforme qui connecte les étudiants africains aux meilleures universités internationales.
                </p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold text-white mb-3" style="font-size: 0.95rem;">Liens rapides</h6>
                <ul class="list-unstyled d-flex flex-column gap-2" style="font-size: 0.85rem;">
                    <li><a href="{{ route('home') }}" class="text-reset text-decoration-none opacity-75">Accueil</a></li>
                    <li><a href="{{ route('ecoles.index') }}" class="text-reset text-decoration-none opacity-75">Universités</a></li>
                    <li><a href="#" class="text-reset text-decoration-none opacity-75">Mes candidatures</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold text-white mb-3" style="font-size: 0.95rem;">Contact</h6>
                <ul class="list-unstyled d-flex flex-column gap-2" style="font-size: 0.85rem;">
                    <li class="d-flex align-items-center gap-2 opacity-75">
                        <i class="fas fa-envelope" style="color: #a78bfa;"></i> 
                        <span>contact@educonnect.com</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 opacity-75">
                        <i class="fas fa-phone-alt" style="color: #a78bfa;"></i> 
                        <span>+212 6 00 00 00 00</span>
                    </li>
                </ul>
            </div>
        </div>
        <hr style="border-color: rgba(255,255,255,0.08); margin: 2.5rem 0 1.5rem;">
        <p class="text-center small mb-0 opacity-50" style="font-size: 0.75rem;">
            © 2026 EduConnect — Tous droits réservés.
        </p>
    </div>
</footer>

@endsection