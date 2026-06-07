@extends('layouts.app')

@section('content')
<style>
    /* ── ON APPLIQUE L'IMAGE DIRECTEMENT AU CORPS DE LA PAGE ── */
    body {
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.75) 0%, rgba(241, 245, 249, 0.4) 30%, rgba(241, 245, 249, 0.75) 100%),
                    url('{{ asset("images/campus-default.jpg") }}') !important;
        background-size: cover !important;
        background-position: center !important;
        background-attachment: fixed !important;
    }

    /* En-tête avec textes en blanc bien contrastés */
    .page-header-center {
        text-align: center;
        margin-bottom: 50px;
        padding-top: 40px;
    }
    .page-header-center h1 {
        font-size: 3rem;
        font-weight: 800;
        color: #ffffff;
        text-shadow: 0 4px 12px rgba(0, 0, 0, 0.6);
        margin-bottom: 12px;
    }
    .page-header-center p {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.1rem;
        max-width: 650px;
        margin: 0 auto;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6);
    }
    .apropos-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 6px 18px;
        border-radius: 20px;
        margin-bottom: 20px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    /* ── CARTES ULTRA TRANSPARENTES (EFFET VERRE GAUSS_BLUR) ── */
    .section-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 2.5px;
        color: #7c3aed;
        text-transform: uppercase;
        display: block;
        margin-bottom: 8px;
    }
    .section-card {
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.4) !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        padding: 35px;
        height: 100%;
        /* On baisse l'opacité à 0.65 pour laisser traverser l'image du campus */
        background: rgba(255, 255, 255, 0.65) !important; 
        backdrop-filter: blur(12px);
    }
    .conseil-card {
        border-radius: 20px;
        padding: 25px;
        border: 1px solid rgba(255, 255, 255, 0.4) !important;
        /* Rendu très transparent pour voir le fond blanc/gris de l'image */
        background: rgba(255, 255, 255, 0.65) !important;
        backdrop-filter: blur(12px);
        transition: all 0.25s;
        height: 100%;
    }
    .conseil-card:hover {
        transform: translateY(-5px);
        border-color: #7c3aed !important;
        background: rgba(255, 255, 255, 0.85) !important;
        box-shadow: 0 16px 40px rgba(124, 58, 237, 0.1) !important;
    }
    .conseil-icon {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
        margin-bottom: 16px;
    }
    .feature-row {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 20px;
    }
    .feature-icon {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 10px;
        padding: 10px;
        flex-shrink: 0;
        color: #c4b5fd;
        font-size: 1rem;
    }
    .stat-val { font-size: 1.6rem; font-weight: 800; color: #7c3aed; }
    
    /* ── CTA Final ── */
    .cta-section {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
        border-radius: 24px;
        padding: 60px 40px;
        text-align: center;
        margin-top: 30px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);
    }
    .cta-section h3 { color: white; font-size: 1.9rem; font-weight: 800; margin-bottom: 10px; }
    .cta-section p  { color: rgba(255,255,255,0.6); font-size: 0.95rem; margin-bottom: 25px; }
    .btn-violet-cta {
        background: #7c3aed;
        color: white !important;
        border: none;
        border-radius: 50px;
        padding: 13px 36px;
        font-size: 1rem;
        font-weight: 700;
        text-decoration: none;
        transition: 0.3s;
        display: inline-block;
        font-family: 'Poppins', sans-serif;
    }
    .btn-violet-cta:hover {
        background: #6d28d9;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(124,58,237,0.35);
    }
</style>

<div class="container py-4">

    {{-- ① EN-TÊTE DE LA PAGE --}}
    <div class="page-header-center">
        <div class="apropos-badge">
            <i class="fas fa-info-circle" style="font-size:0.65rem;"></i>
            À propos d'EduConnect
        </div>
        <h1>Notre mission</h1>
        <p>Connecter les étudiants du monde entier aux meilleures universités américaines, simplement et efficacement.</p>
    </div>

    {{-- ② BLOCS PRÉSENTATION & AVANTAGES --}}
    <div class="row g-4 mb-5 align-items-stretch">
        <div class="col-lg-6">
            <div class="section-card card">
                <span class="section-label">Notre objectif</span>
                <h3 class="fw-bold mb-4" style="color:#0f172a; font-size:1.4rem;">
                    <i class="fas fa-bullseye me-2" style="color:#7c3aed;"></i>
                    EduConnect en quelques mots
                </h3>
                <p style="color:#475569; line-height:1.8; font-size:0.9rem;">
                    EduConnect est une plateforme dédiée à aider les étudiants à trouver et intégrer les meilleures universités aux États-Unis. Nous simplifions le processus de recherche et de candidature en regroupant toutes les informations essentielles en un seul endroit.
                </p>
                <p style="color:#475569; line-height:1.8; font-size:0.9rem;">
                    Notre plateforme vous permet de comparer les universités, consulter leurs filières, leurs frais de scolarité et leurs taux d'admission, puis de postuler directement en ligne.
                </p>
                <div class="d-flex gap-4 mt-4 pt-3" style="border-top:1.5px solid rgba(0, 0, 0, 0.08);">
                    <div class="text-center">
                        <div class="stat-val">50</div>
                        <small style="color:#64748b; font-weight: 500;">Universités</small>
                    </div>
                    <div class="vr"></div>
                    <div class="text-center">
                        <div class="stat-val">100%</div>
                        <small style="color:#64748b; font-weight: 500;">En ligne</small>
                    </div>
                    <div class="vr"></div>
                    <div class="text-center">
                        <div class="stat-val" style="color:#059669;">Gratuit</div>
                        <small style="color:#64748b; font-weight: 500;">Sans frais</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="section-card card" style="background: linear-gradient(135deg, rgba(15,23,42,0.92) 0%, rgba(109,40,217,0.85) 100%) !important; border-color: transparent !important;">
                <span class="section-label" style="color:#a78bfa;">Nos avantages</span>
                <h4 class="fw-bold mb-4" style="color:white; font-size:1.3rem;">
                    <i class="fas fa-star me-2" style="color:#a78bfa;"></i>
                    Pourquoi nous choisir ?
                </h4>
                <div class="feature-row">
                    <div class="feature-icon"><i class="fas fa-search"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color:white;">Recherche simplifiée</h6>
                        <p style="color:rgba(255,255,255,0.6); font-size:0.85rem; margin:0;">Trouvez l'université idéale grâce à notre moteur de recherche avancé.</p>
                    </div>
                </div>
                <div class="feature-row">
                    <div class="feature-icon"><i class="fas fa-file-alt"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color:white;">Candidature en ligne</h6>
                        <p style="color:rgba(255,255,255,0.6); font-size:0.85rem; margin:0;">Postulez directement depuis la plateforme en quelques clics.</p>
                    </div>
                </div>
                <div class="feature-row">
                    <div class="feature-icon"><i class="fas fa-chart-bar"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color:white;">Informations détaillées</h6>
                        <p style="color:rgba(255,255,255,0.6); font-size:0.85rem; margin:0;">Frais, taux d'admission, filières — tout est transparent.</p>
                    </div>
                </div>
                <div class="feature-row" style="margin-bottom:0;">
                    <div class="feature-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1" style="color:white;">Suivi en temps réel</h6>
                        <p style="color:rgba(255,255,255,0.6); font-size:0.85rem; margin:0;">Suivez l'état de vos candidatures depuis votre espace personnel.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ③ SECTION CONSEILS --}}
    <div class="text-center mb-4 pt-3">
        <span class="section-label">Conseils</span>
        <h3 class="fw-bold" style="color:#0f172a; font-size:2rem;">Nos conseils pour réussir</h3>
        <p class="mt-2" style="color:#475569; font-size:0.95rem;">Suivez ces étapes pour maximiser vos chances d'admission.</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="conseil-card card">
                <div class="conseil-icon" style="background:#7c3aed;">
                    <i class="fas fa-search"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color:#0f172a; font-size:0.95rem;">1. Bien choisir son université</h5>
                <p style="color:#475569; font-size:0.85rem; line-height:1.6; margin:0;">Comparez les universités selon vos objectifs, votre budget et votre niveau académique. Consultez les taux d'admission avant de vous lancer.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="conseil-card card">
                <div class="conseil-icon" style="background:#6d28d9;">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color:#0f172a; font-size:0.95rem;">2. Préparer son dossier</h5>
                <p style="color:#475569; font-size:0.85rem; line-height:1.6; margin:0;">Préparez un message de motivation clair et convaincant. Mentionnez vos objectifs académiques et pourquoi vous choisissez cette institution.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="conseil-card card">
                <div class="conseil-icon" style="background:#a78bfa;">
                    <i class="fas fa-language"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color:#0f172a; font-size:0.95rem;">3. Maîtriser l'anglais</h5>
                <p style="color:#475569; font-size:0.85rem; line-height:1.6; margin:0;">Un bon niveau est indispensable. La plupart des universités exigent un score TOEFL ou IELTS. Commencez votre préparation le plus tôt possible.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="conseil-card card">
                <div class="conseil-icon" style="background:#5b21b6;">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color:#0f172a; font-size:0.95rem;">4. Planifier son budget</h5>
                <p style="color:#475569; font-size:0.85rem; line-height:1.6; margin:0;">Les frais de scolarité varient généralement entre $43,000 et $62,000 par an. Renseignez-vous à l'avance sur les options de financement.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="conseil-card card">
                <div class="conseil-icon" style="background:#7c3aed;">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color:#0f172a; font-size:0.95rem;">5. Respecter les délais</h5>
                <p style="color:#475569; font-size:0.85rem; line-height:1.6; margin:0;">Les admissions ouvrent dès septembre pour l'année suivante. Soumettez votre dossier rapidement pour maximiser vos chances de sélection.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="conseil-card card">
                <div class="conseil-icon" style="background:#6d28d9;">
                    <i class="fas fa-users"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color:#0f172a; font-size:0.95rem;">6. Rejoindre la communauté</h5>
                <p style="color:#475569; font-size:0.85rem; line-height:1.6; margin:0;">Échangez avec d'autres étudiants internationaux sur le départ. Leurs retours d'expérience sont précieux pour éviter les erreurs.</p>
            </div>
        </div>
    </div>

    {{-- ④ CTA FINALE --}}
    <div class="cta-section">
        <p class="section-label" style="color:#a78bfa; margin-bottom:12px;">Prêt à vous lancer ?</p>
        <h3>Prêt à commencer votre aventure ?</h3>
        <p>Explorez nos universités partenaires et postulez dès aujourd'hui.</p>
        <a href="{{ route('ecoles.index') }}" class="btn-violet-cta">
            <i class="fas fa-search me-2"></i> Explorer les universités
        </a>
    </div>

</div>
@endsection