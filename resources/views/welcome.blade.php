@extends('layouts.app')

@section('content')
<style>
    /* ── ① LE GRAND HERO AVEC FUSION FLUIDE (FADE OUT) ── */
    .hero-section {
        position: relative;
        background: 
            linear-gradient(to bottom, rgba(15, 23, 42, 0.5) 0%, rgba(255, 255, 255, 1) 95%),
            url('{{ asset("images/campus-default.jpg") }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        padding: 160px 0 140px;
        text-align: center;
        color: white;
    }
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(15, 23, 42, 0.75); 
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 6px 18px;
        border-radius: 30px;
        margin-bottom: 24px;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        backdrop-filter: blur(4px);
    }
    .hero-section h1 {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.25;
        margin-bottom: 20px;
        color: #ffffff;
        text-shadow: 0 4px 15px rgba(15, 23, 42, 0.6);
    }
    .hero-section h1 span {
        color: #a78bfa;
        background: linear-gradient(to right, #c084fc, #818cf8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .hero-section p {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.95);
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.7;
        text-shadow: 0 2px 8px rgba(15, 23, 42, 0.5);
    }

    /* ── ② LA BARRE DE RECHERCHE FLOATING PREMIUM ── */
    .search-container {
        max-width: 720px;
        margin: -45px auto 0;
        position: relative;
        z-index: 30;
        padding: 0 15px;
    }
    .search-wrapper {
        background: #ffffff;
        border-radius: 16px;
        padding: 8px 8px 8px 24px;
        box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08), 0 5px 15px rgba(15, 23, 42, 0.04);
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid rgba(226, 232, 240, 0.8);
    }
    .search-wrapper input {
        border: none;
        outline: none;
        flex-grow: 1;
        font-size: 0.95rem;
        color: #1e293b;
        background: transparent;
        font-family: 'Poppins', sans-serif;
    }
    .search-wrapper input::placeholder { color: #94a3b8; }
    .search-divider { width: 1px; height: 28px; background: #e2e8f0; flex-shrink: 0; }
    
    .btn-search {
        background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
        color: white !important;
        border: none;
        border-radius: 12px;
        padding: 12px 28px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.25s ease;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(124, 58, 237, 0.25);
    }
    .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(124, 58, 237, 0.35);
    }

    /* Autocomplete */
    .autocomplete-box {
        position: absolute;
        top: calc(100% + 8px);
        left: 15px; right: 15px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 16px 40px rgba(0,0,0,0.08);
        z-index: 100;
        overflow: hidden;
        display: none;
        border: 1px solid #e2e8f0;
    }
    .autocomplete-item {
        padding: 12px 20px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: #334155;
        font-size: 0.9rem;
        transition: background 0.15s;
    }
    .autocomplete-item:hover { background: #f5f3ff; color: #7c3aed; }
    .school-name { font-weight: 600; }
    .school-city { font-size: 0.75rem; color: #94a3b8; }

    /* ── ③ SECTION SERVICES MODERNISÉE ── */
    .section-spacing { padding: 90px 0; }
    .section-label {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 2px;
        color: #7c3aed;
        text-transform: uppercase;
        display: block;
        margin-bottom: 10px;
    }
    .feature-card {
        border: 1px solid #f1f5f9 !important;
        border-radius: 20px !important;
        background: #ffffff !important;
        padding: 40px 30px !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    .feature-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 4px;
        background: linear-gradient(90deg, #7c3aed, #a78bfa);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .feature-card:hover {
        transform: translateY(-8px);
        border-color: #e2e8f0 !important;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.05) !important;
    }
    .feature-card:hover  .icon-box-circle {
    transform: scale(1.05); background-color: #7c3aed !important; color: white !important;}
    .feature-card:hover::before { opacity: 1; }
    
    .icon-box-circle {
        width: 54px; height: 54px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        margin: 0 auto 20px;
        transition: all 0.3s ease;
    }

    /* ── ④ SECTION ETAPES TEXTURÉE (SOFT BACKGROUND) ── */
    .steps-bg { 
        background-color: #f8fafc; 
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
        border-radius: 40px; /* Adoucit la transition des sections */
        margin: 0 20px;
    }
    .step-timeline { position: relative; }
    .step-timeline::before {
        content: '';
        position: absolute;
        top: 24px;
        left: 10%; right: 10%;
        height: 2px;
        background: #e2e8f0;
    }
    .step-node { text-align: center; position: relative; z-index: 5; }
    .step-circle {
        width: 48px; height: 48px;
        border-radius: 50%;
        background: #ffffff;
        color: #7c3aed;
        font-size: 0.95rem;
        font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px;
        border: 2px solid #7c3aed;
        box-shadow: 0 4px 10px rgba(124, 58, 237, 0.1);
        transition: all 0.25s ease;
    }
    .step-node:hover .step-circle {
        background: #7c3aed;
        color: white;
        transform: scale(1.05);
    }

    /* ── ⑤ POURQUOI NOUS : COMPOSITION ASYMÉTRIQUE ── */
    .check-list-item {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 16px;
    }
    .check-bullet {
        width: 20px; height: 20px;
        border-radius: 50%;
        background: #f5f3ff;
        color: #7c3aed;
        font-size: 0.7rem;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .img-frame {
        position: relative;
        padding-left: 20px;
    }
    .img-frame::before {
        content: '';
        position: absolute;
        top: -15px; left: 5px; width: 80px; height: 80px;
        background: #ede9fe;
        border-radius: 16px;
        z-index: -1;
    }

    /* ── ⑥ CTA REVISITÉ DESIGN CONTEMPORAIN ── */
    .cta-container-box {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
        border-radius: 32px;
        padding: 70px 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);
    }
    .cta-container-box::after {
        content: '';
        position: absolute;
        top: -50%; right: -20%; width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(124, 58, 237, 0.15) 0%, transparent 70%);
    }

    /* RESPONSIVE */
    @media (max-width: 991px) {
        .hero-section h1 { font-size: 2.6rem; }
        .step-timeline::before { display: none; }
    }
    @media (max-width: 576px) {
        .search-wrapper { flex-wrap: wrap; padding: 12px; }
        .btn-search { width: 100%; text-align: center; }
        .search-divider { display: none; }
    }
</style>

{{-- ① HERO AVEC FADE EFFECT --}}
<section class="hero-section">
    <div class="container">
        <div class="hero-badge">
            <i class="fas fa-graduation-cap" style="font-size:0.7rem;"></i> Votre gateway vers les USA
        </div>
        <h1>Votre université idéale<br><span>aux États-Unis</span></h1>
        <p>Nous simplifions vos démarches en servant d'intermédiaire de confiance entre vous et les administrations américaines.</p>
    </div>
</section>

{{-- ② BARRE DE RECHERCHE INTEGRÉE EN DOUCEUR --}}
<div class="search-container">
    <div class="search-wrapper">
        <i class="fas fa-search" style="color:#94a3b8; font-size:0.9rem; flex-shrink:0;"></i>
        <input type="text" id="searchUniversite" placeholder="Quelle université visez-vous ? (ex: Harvard...)" autocomplete="off">
        <div class="autocomplete-box" id="resultsUniversite"></div>

        <div class="search-divider d-none d-md-block"></div>

        <div class="d-none d-md-flex align-items-center gap-2 flex-grow-1" style="position:relative;">
            <i class="fas fa-map-marker-alt" style="color:#94a3b8; font-size:0.9rem; flex-shrink:0;"></i>
            <input type="text" id="searchVille" placeholder="Localisation (ex: California...)" autocomplete="off" style="border:none;outline:none;flex-grow:1;font-size:0.95rem;background:transparent;font-family:'Poppins',sans-serif;">
            <div class="autocomplete-box" id="resultsVille"></div>
        </div>

        <a href="{{ route('ecoles.index') }}" class="btn-search">
            Explorer <i class="fas fa-arrow-right ms-2" style="font-size:0.8rem;"></i>
        </a>
    </div>
</div>

{{-- ③ NOS SERVICES --}}
<section class="container section-spacing">
    <div class="text-center mb-5">
        <span class="section-label">Solutions</span>
        <h2 class="fw-bold text-dark" style="font-size: 2.1rem; letter-spacing: -0.5px;">Ce que nous faisons pour vous</h2>
        <p class="text-muted" style="max-width:500px; margin:8px auto 0; font-size:0.95rem;">Un encadrement d'expert tout au long de votre parcours.</p>
    </div>

    @php
    $services = [
        ['fa-university',     'Choix d\'écoles',  'Accédez à nos universités partenaires et trouvez celle qui s\'aligne avec vos ambitions.', 'background:#f5f3ff; color:#7c3aed;', route('ecoles.index')],
        ['fa-file-signature', 'Dossier Admin',    'Gestion rigoureuse, contrôle et transmission de vos documents officiels.', 'background:#f8fafc; color:#475569;', route('candidatures.mes')],
        ['fa-headset',        'Accompagnement',   'Un conseiller dédié à vos côtés pour répondre à chaque interrogation.', 'background:#f5f3ff; color:#7c3aed;', route('contact')],
        ['fa-graduation-cap', 'Admission',        'Maximisez vos chances d\'obtenir votre précieuse lettre d\'acceptation.', 'background:#f8fafc; color:#475569;', route('candidatures.mes')],
    ];
    @endphp

    <div class="row g-4 mt-2">
        @foreach($services as $s)
        <div class="col-md-3">
            <a href="{{ $s[4] }}" class="text-decoration-none" style="display:block; height:100%;">
                <div class="card feature-card text-center">
                    <div class="icon-box-circle" style="{{ $s[3] }}">
                        <i class="fas {{ $s[0] }}"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-3" style="font-size:1rem; font-family:'Poppins',sans-serif;">{{ $s[1] }}</h5>
                    <p class="text-muted mb-0" style="font-size:0.85rem; line-height:1.6;">{{ $s[2] }}</p>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</section>

{{-- ④ LE PROCESSUS EN BLOC ADOUCI --}}
<section class="steps-bg section-spacing">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">Stratégie</span>
            <h2 class="fw-bold text-dark" style="font-size:2.1rem;">Votre parcours en 5 étapes</h2>
            <p class="text-muted" style="font-size:0.95rem;">Un cheminement limpide vers votre réussite.</p>
        </div>

        @php
        $etapes = [
            ['01', 'Inscription',  'Créez votre profil sur notre plateforme.', 'fa-user-plus'],
            ['02', 'Sélection',    'Ciblez vos universités favorites.', 'fa-list-check'],
            ['03', 'Vérification', 'Validation conforme des pièces.', 'fa-shield-halved'],
            ['04', 'Liaison Admin','Envoi sécurisé aux USA.', 'fa-paper-plane'],
            ['05', 'Admission',    'Réception de l\'I-20 / Acceptation.', 'fa-graduation-cap'],
        ];
        @endphp

        <div class="row g-4 step-timeline mt-2">
            @foreach($etapes as $e)
            <div class="col-lg col-md-4 col-sm-6 step-node">
                <div class="step-circle">{{ $e[0] }}</div>
                <h6 class="fw-bold text-dark mb-1" style="font-size:0.92rem;">{{ $e[1] }}</h6>
                <p class="text-muted px-2" style="font-size:0.8rem; line-height:1.4;">{{ $e[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ⑤ POURQUOI NOUS AVEC EFFETS DE RELIEF --}}
<section class="container section-spacing">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <span class="section-label">Pourquoi nous ?</span>
            <h2 class="fw-bold text-dark mb-4" style="font-size: 2.1rem; line-height: 1.3;">
                L'intermédiaire de référence pour vos études aux USA
            </h2>
            <p class="text-muted mb-4" style="font-size:0.95rem; line-height:1.7;">
                EduConnect supprime la barrière administrative entre votre projet d'avenir et les universités américaines. Nous optimisons chaque aspect pour assurer votre intégration.
            </p>
            
            <div class="check-list-item">
                <div class="check-bullet"><i class="fas fa-check"></i></div>
                <span class="text-secondary" style="font-size:0.9rem; font-weight:500;">Maîtrise totale des critères d'admissibilité américains</span>
            </div>
            <div class="check-list-item">
                <div class="check-bullet"><i class="fas fa-check"></i></div>
                <span class="text-secondary" style="font-size:0.9rem; font-weight:500;">Suivi rigoureux et réactif de chaque dossier de candidature</span>
            </div>
            <div class="check-list-item">
                <div class="check-bullet"><i class="fas fa-check"></i></div>
                <span class="text-secondary" style="font-size:0.9rem; font-weight:500;">Accès privilégié à un large réseau de partenaires académiques</span>
            </div>
            
            <div class="mt-4 pt-2">
                <a href="{{ route('apropos') }}" class="btn-search">
                    Découvrir notre histoire
                </a>
            </div>
        </div>
        <div class="col-lg-6 img-frame">
            <img src="{{ asset('images/pourquoi-nous.jpg') }}" class="img-fluid rounded-4 shadow-lg" style="width:100%; height:380px; object-fit:cover;" alt="Campus universitaire">
        </div>
    </div>
</section>

{{-- ⑥ LE CALL TO ACTION FINAL MODERNE --}}
<section class="container mb-5 pb-4">
    <div class="cta-container-box">
        <span class="section-label" style="color: #c084fc; margin-bottom: 12px;">Des opportunités infinies</span>
        <h2 class="fw-bold text-white mb-2" style="font-size:2rem;">Prêt à concevoir votre futur ?</h2>
        <p class="text-white-50" style="font-size:0.95rem; max-width:550px; margin:0 auto 32px;">Donnez vie à vos projets universitaires outre-Atlantique dès aujourd'hui.</p>
        <div class="d-flex justify-content-center align-items-center flex-wrap gap-3">
            <a href="{{ route('register') }}" class="btn-search" style="padding:14px 36px; font-size:0.95rem;">
                Créer un compte étudiant
            </a>
            <a href="{{ route('ecoles.index') }}" class="text-white fw-semibold text-decoration-none ms-2 hover-link" style="font-size:0.9rem;">
                Consulter la liste des universités <i class="fas fa-chevron-right ms-1" style="font-size:0.75rem;"></i>
            </a>
        </div>
    </div>
</section>

{{-- SCRIPT AJAX D'AUTOCOMPLETE TOTALEMENT FONCTIONNEL --}}
<script>
document.getElementById('searchUniversite').addEventListener('input', function () {
    const val = this.value.trim();
    const box = document.getElementById('resultsUniversite');
    if (val.length < 1) { box.style.display = 'none'; return; }

    fetch('/api/ecoles/search?q=' + encodeURIComponent(val))
        .then(r => r.json())
        .then(data => {
            if (!data.length) { box.style.display = 'none'; return; }
            box.innerHTML = data.map(e => `
                <a href="/ecoles/${e.id}" class="autocomplete-item">
                    <i class="fas fa-university" style="color:#7c3aed; width:16px;"></i>
                    <div>
                        <div class="school-name">${e.nom}</div>
                        <div class="school-city">${e.ville}, USA</div>
                    </div>
                </a>`).join('');
            box.style.display = 'block';
        })
        .catch(() => { box.style.display = 'none'; });
});

document.getElementById('searchVille').addEventListener('input', function () {
    const val = this.value.trim();
    const box = document.getElementById('resultsVille');
    if (val.length < 1) { box.style.display = 'none'; return; }

    fetch('/api/ecoles/search?q=' + encodeURIComponent(val))
        .then(r => r.json())
        .then(data => {
            if (!data.length) { box.style.display = 'none'; return; }
            box.innerHTML = data.map(e => `
                <a href="/ecoles/${e.id}" class="autocomplete-item">
                    <i class="fas fa-map-marker-alt" style="color:#7c3aed; width:16px;"></i>
                    <div>
                        <div class="school-name">${e.nom}</div>
                        <div class="school-city">${e.ville}, USA</div>
                    </div>
                </a>`).join('');
            box.style.display = 'block';
        })
        .catch(() => { box.style.display = 'none'; });
});

document.addEventListener('click', function (e) {
    if (!e.target.closest('.search-wrapper')) {
        document.getElementById('resultsUniversite').style.display = 'none';
        document.getElementById('resultsVille').style.display = 'none';
    }
});
</script>
@endsection