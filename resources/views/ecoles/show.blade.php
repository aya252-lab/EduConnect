@extends('layouts.app')

@section('content')
<style>
    /* الهوية البصرية البنفسجية لـ EduConnect */
    :root {
        --edu-violet: #7c3aed;
        --edu-violet-dark: #6d28d9;
        --edu-violet-light: #f5f3ff;
    }

    body {
        background-color: #f8fafc;
    }

    /* القسم العلوي (Hero) بالبنفسجي */
    .school-hero {
        background: linear-gradient(135deg, var(--edu-violet-dark), var(--edu-violet));
        color: white;
        padding: 50px 0;
        margin-bottom: 40px;
    }

    .btn-retour-show {
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        font-weight: 500;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .btn-retour-show:hover {
        color: white;
        transform: translateX(-3px);
    }

    .school-badge-city {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .school-avatar-circle {
        width: 80px;
        height: 80px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--edu-violet);
        font-size: 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    /* ستايل الكروت والعناوين بالبنفسجي */
    .info-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        border: 1px solid rgba(124, 58, 237, 0.05);
    }

    .section-title {
        color: #1e1b4b; /* لون داكن نقي */
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: var(--edu-violet); /* الأيقونات بالبنفسجي */
    }

    /* الأرقام الرئيسية (Chiffres clés) */
    .stat-box {
        background: var(--edu-violet-light);
        border-radius: 15px;
        padding: 20px 10px;
        text-align: center;
        border: 1px solid rgba(124, 58, 237, 0.1);
        height: 100%;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--edu-violet);
    }

    .stat-label {
        font-size: 0.8rem;
        color: #6b7280;
        font-weight: 500;
        margin-top: 5px;
        margin-bottom: 0;
    }

    /* قائمة التفاصيل (Informations clés) */
    .info-list-item {
        padding: 15px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .info-list-item:last-child {
        border-bottom: none;
    }

    .info-item-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: var(--edu-violet-light);
        color: var(--edu-violet);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .info-item-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #94a3b8;
        font-weight: 700;
        margin-bottom: 2px;
    }

    .info-item-value {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0;
    }
</style>

<!-- Hero Section بالبنفسجي -->
<div class="school-hero">
    <div class="container">
        <div class="mb-4">
            <a href="{{ route('ecoles.index') }}" class="btn-retour-show">
                <i class="fas fa-arrow-left"></i> Retour aux écoles
            </a>
        </div>
        
        <div class="d-flex align-items-center gap-4 flex-wrap">
            <div class="school-avatar-circle">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div>
                <div class="mb-2">
                    <span class="school-badge-city">
                        <i class="fas fa-map-marker-alt"></i> {{ $ecole->ville }}, USA
                    </span>
                </div>
                <h1 class="fw-bold m-0" style="font-size: 2.8rem;">{{ $ecole->nom }}</h1>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <!-- الجهة اليسرى: تفاصيل المدرسة -->
        <div class="col-lg-8">
            <div class="d-flex flex-column gap-4">
                
                <!-- 1. À propos -->
                <div class="info-card">
                    <h5 class="section-title mb-4">
                        <i class="fas fa-info-circle"></i> À propos de {{ $ecole->nom }}
                    </h5>
                    <p class="text-muted" style="line-height: 1.7; font-size: 1.05rem;">
                        {{ $ecole->description ?? "Aucune description disponible pour le moment." }}
                    </p>
                </div>

                <!-- 2. Chiffres clés -->
                <div class="info-card">
                    <h5 class="section-title mb-4">
                        <i class="fas fa-chart-bar"></i> Chiffres clés
                    </h5>
                    <div class="row g-3">
                        <div class="col-sm-3 col-6">
                            <div class="stat-box">
                                <div class="stat-number">N/A</div>
                                <p class="stat-label">Taux d'admission</p>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="stat-box">
                                <div class="stat-number">N/A</div>
                                <p class="stat-label">Taux de diplomation</p>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="stat-box">
                                <div class="stat-number">N/A</div>
                                <p class="stat-label">Étudiants inscrits</p>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="stat-box">
                                <div class="stat-number">N/A</div>
                                <p class="stat-label">Frais / an</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Informations clés -->
                <div class="info-card">
                    <h5 class="section-title mb-4">
                        <i class="fas fa-list-ul"></i> Informations clés
                    </h5>
                    
                    <div class="d-flex flex-column">
                        <!-- Langues -->
                        <div class="info-list-item d-flex align-items-center gap-3">
                            <div class="info-item-icon"><i class="fas fa-language"></i></div>
                            <div>
                                <div class="info-item-label">Langues</div>
                                <p class="info-item-value">Anglais</p>
                            </div>
                        </div>

                        <!-- Admission -->
                        <div class="info-list-item d-flex align-items-center gap-3">
                            <div class="info-item-icon"><i class="fas fa-calendar-alt"></i></div>
                            <div>
                                <div class="info-item-label">Admission (Intake)</div>
                                <p class="info-item-value">Septembre</p>
                            </div>
                        </div>

                        <!-- Offre de formation -->
                        <div class="info-list-item d-flex align-items-center gap-3">
                            <div class="info-item-icon"><i class="fas fa-book-open"></i></div>
                            <div>
                                <div class="info-item-label">Offre de formation</div>
                                <p class="info-item-value">10 programmes</p>
                            </div>
                        </div>

                        <!-- Frais de scolarité -->
                        <div class="info-list-item d-flex align-items-center gap-3">
                            <div class="info-item-icon"><i class="fas fa-dollar-sign"></i></div>
                            <div>
                                <div class="info-item-label">Frais de scolarité</div>
                                <p class="info-item-value">N/A</p>
                            </div>
                        </div>

                        <!-- Localisation -->
                        <div class="info-list-item d-flex align-items-center gap-3">
                            <div class="info-item-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <div class="info-item-label">Localisation</div>
                                <p class="info-item-value">{{ $ecole->ville }}, MA, USA</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <div class="col-lg-4">
            <div class="info-card text-center py-4">
                <h6 class="fw-bold mb-3" style="color: #1e1b4b;">Intéressé par cette université ?</h6>
                <p class="text-muted small mb-4">Commencez dès maintenant vos démarches d'inscription avec EduConnect.</p>
                <a href="{{ route('register') }}" class="btn w-100 rounded-pill text-white fw-bold py-2" style="background: var(--edu-violet);"> Postuler maintenant </a>
            </div>
        </div>
    </div>
</div>
@endsection