@extends('layouts.app')

@section('content')
<style>
    :root {
        --violet: #7c3aed;
        --violet-light: #ede9fe;
        --violet-mid: #a78bfa;
        --dark: #0f172a;
        --text: #334155;
        --muted: #64748b;
        --bg: #f8f7ff;
        --border: #e5e7eb;
        --green: #059669;
        --orange: #f59e0b;
    }

    /* ===== HERO ===== */
    .form-hero {
        background: linear-gradient(135deg, rgba(15,23,42,0.95) 0%, rgba(109,40,217,0.85) 100%),
            url('https://images.unsplash.com/photo-1541339907198-e08756ebafe3?q=80&w=1920') center/cover;
        padding: 50px 0;
        color: white;
    }
    .form-hero h1 { font-size: 2.4rem; font-weight: 800; }

    /* ===== LABELS ===== */
    .form-label { font-weight: 600; color: var(--dark); font-size: 1rem; }

    /* ===== INPUTS ===== */
    .form-control, .form-select {
        border-radius: 12px;
        padding: 11px 16px;
        border: 1.5px solid var(--border);
        font-size: 1rem;
        font-family: 'Poppins', sans-serif;
        transition: 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--violet);
        box-shadow: 0 0 0 3px rgba(124,58,237,0.12);
    }
    .form-control:disabled {
        background: #f8f7ff;
        color: var(--muted);
    }

    /* ===== ECOLE INFO BOX ===== */
    .ecole-info-box {
        background: var(--bg);
        border-radius: 12px;
        padding: 12px;
        border: 1.5px solid var(--border);
        margin-bottom: 10px;
    }
    .ecole-info-box small { color: var(--muted); font-size: 1rem; }

    /* ===== STEPPER ===== */
    .stepper {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .step-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        flex: 1;
        max-width: 120px;
    }
    .step-item:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 20px;
        left: 60%;
        width: 80%;
        height: 2px;
        background: var(--border);
        z-index: 0;
        transition: background 0.3s;
    }
    .step-item.completed:not(:last-child)::after { background: var(--violet); }
    .step-circle {
        width: 40px; height: 40px;
        border-radius: 50%;
        background: #f1f5f9;
        color: var(--muted);
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 1rem;
        position: relative; z-index: 1;
        transition: all 0.3s;
        border: 3px solid var(--border);
    }
    .step-item.active .step-circle {
        background: var(--violet); color: white;
        border-color: var(--violet);
        box-shadow: 0 0 0 4px rgba(124,58,237,0.15);
    }
    .step-item.completed .step-circle {
        background: var(--green); color: white; border-color: var(--green);
    }
    .step-label {
        font-size: 1rem; font-weight: 600;
        color: var(--muted); margin-top: 6px; text-align: center;
    }
    .step-item.active .step-label    { color: var(--violet); }
    .step-item.completed .step-label { color: var(--green); }

    /* ===== FORM STEPS ===== */
    .form-step { display: none; }
    .form-step.active { display: block; animation: fadeIn 0.3s ease; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .step-card {
        background: white;
        border-radius: 18px;
        border: 1.5px solid var(--border);
        box-shadow: 0 4px 24px rgba(124,58,237,0.07);
        padding: 32px 36px;
    }
    .section-title {
        font-size: 1.5rem;
        color: var(--dark);
        font-weight: 700;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--bg);
        margin-bottom: 20px;
        display: flex; align-items: center; gap: 8px;
    }
    .section-title .icon-s {
        width: 30px; height: 30px; border-radius: 8px;
        background: var(--violet-light); color: var(--violet);
        display: flex; align-items: center; justify-content: center;
        font-size: 0.82rem; flex-shrink: 0;
    }

    /* ===== BOUTONS NAV ===== */
    .btn-next {
        background: var(--violet); color: white !important;
        border: none; border-radius: 50px;
        padding: 10px 28px; font-weight: 700; font-size: 1rem;
        transition: 0.3s; font-family: 'Poppins', sans-serif;
    }
    .btn-next:hover {
        background: #6d28d9; transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(124,58,237,0.3);
    }
    .btn-prev {
        background: white; color: var(--violet) !important;
        border: 2px solid var(--violet); border-radius: 50px;
        padding: 10px 28px; font-weight: 700; font-size: 1rem;
        transition: 0.3s; font-family: 'Poppins', sans-serif;
    }
    .btn-prev:hover { background: var(--violet-light); }
    .btn-submit-final {
        background: var(--violet); color: white !important;
        border: none; border-radius: 50px;
        padding: 12px 36px; font-size: 1rem; font-weight: 700;
        transition: 0.3s; font-family: 'Poppins', sans-serif;
    }
    .btn-submit-final:hover {
        background: #6d28d9; transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(124,58,237,0.35);
    }

    /* ===== FILIERE DROPDOWN ===== */
    .filiere-option:hover { background: var(--violet-light) !important; color: var(--violet) !important; }
    .filiere-btn {
        border: 1.5px solid var(--border) !important;
        border-radius: 12px !important;
        padding: 11px 16px !important;
        background: white !important;
        color: var(--text) !important;
        font-family: 'Poppins', sans-serif;
        font-size: 1rem;
        transition: border-color 0.2s;
    }
    .filiere-btn:hover { border-color: var(--violet) !important; }
    .filiere-btn.is-invalid { border-color: #f87171 !important; }
    .filiere-btn:disabled {
        background: #f8f7ff !important;
        cursor: not-allowed;
        opacity: 0.7;
    }

    /* ===== PROGRESS BAR ===== */
    .progress-bar-custom {
        height: 5px; background: var(--border);
        border-radius: 10px; margin-bottom: 28px; overflow: hidden;
    }
    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--violet), var(--violet-mid));
        border-radius: 10px; transition: width 0.4s ease;
    }

    /* ===== RECAP ===== */
    .recap-item {
        display: flex; justify-content: space-between;
        padding: 9px 0; border-bottom: 1px solid var(--bg); font-size: 1rem;
    }
    .recap-item:last-child { border-bottom: none; }
    .recap-label { color: var(--muted); font-weight: 500; }
    .recap-value { color: var(--violet); font-weight: 600; }

    /* ===== SIDEBAR ===== */
    .sidebar-card {
        background: white; border: 1.5px solid var(--border);
        border-radius: 16px; padding: 20px; position: sticky; top: 86px;
    }

    /* ===== INFOS BOX ===== */
    .info-warning {
        background: #fffbeb; border: 1.5px solid #fcd34d;
        border-radius: 12px; padding: 12px;
    }
    .info-success {
        background: #f0fdf4; border: 1.5px solid #86efac;
        border-radius: 12px; padding: 12px;
    }
    .info-blue {
        background: #eff6ff; border: 1.5px solid #93c5fd;
        border-radius: 12px; padding: 12px;
    }

    /* ===== ERROR MESSAGE ===== */
    .filiere-error {
        display: none;
        color: #dc2626;
        font-size: 0.85rem;
        margin-top: 6px;
    }
    .filiere-error.visible { display: block; }
</style>

{{-- HERO --}}
<div class="form-hero">
    <div class="container">
        @if(isset($ecole) && $ecole)
            <a href="{{ route('ecoles.show', $ecole) }}" style="color:rgba(255,255,255,0.7); text-decoration:none; font-size:0.9rem;">
                <i class="fas fa-arrow-left me-1"></i> Retour à {{ $ecole->nom }}
            </a>
            <h1 class="mt-2"><i class="fas fa-file-alt me-2" style="color:#a78bfa;"></i> Dossier de Candidature</h1>
            <p style="color:rgba(255,255,255,0.6); margin:0; font-size:0.9rem;">
                Complétez votre dossier pour postuler à <strong style="color:white;">{{ $ecole->nom }}</strong>
            </p>
        @else
            <h1><i class="fas fa-file-alt me-2" style="color:#a78bfa;"></i> Bienvenue sur EduConnect</h1>
            <p style="color:rgba(255,255,255,0.6); margin:0; font-size:0.9rem;">
                Complétez votre dossier de candidature
            </p>
        @endif
    </div>
</div>

<div class="container py-5" style="max-width:880px;">
    <div class="row g-4">

        {{-- FORMULAIRE PRINCIPAL --}}
        <div class="col-lg-8">

            @if(session('error'))
                <div class="alert alert-danger rounded-3 mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                </div>
            @endif

            {{-- STEPPER --}}
            <div class="stepper" id="stepper">
                <div class="step-item active" data-step="1">
                    <div class="step-circle"><i class="fas fa-user"></i></div>
                    <div class="step-label">Identité</div>
                </div>
                <div class="step-item" data-step="2">
                    <div class="step-circle"><i class="fas fa-graduation-cap"></i></div>
                    <div class="step-label">Académique</div>
                </div>
                <div class="step-item" data-step="3">
                    <div class="step-circle"><i class="fas fa-language"></i></div>
                    <div class="step-label">Langues</div>
                </div>
                <div class="step-item" data-step="4">
                    <div class="step-circle"><i class="fas fa-coins"></i></div>
                    <div class="step-label">Financement</div>
                </div>
                <div class="step-item" data-step="5">
                    <div class="step-circle"><i class="fas fa-check"></i></div>
                    <div class="step-label">Récapitulatif</div>
                </div>
            </div>

            {{-- PROGRESS BAR --}}
            <div class="progress-bar-custom">
                <div class="progress-fill" id="progressFill" style="width: 20%"></div>
            </div>

            <form action="{{ route('candidatures.store') }}" method="POST" id="mainForm">
                @csrf
                <input type="hidden" name="ecole_id" value="{{ $ecole->id }}">

                {{-- ==================== ÉTAPE 1 : IDENTITÉ ==================== --}}
                <div class="form-step active step-card" id="step1">
                    <div class="section-title">
                        <div class="icon-s"><i class="fas fa-user-circle"></i></div>
                        Informations Personnelles
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Prénom</label>
                            <input type="text" class="form-control" value="{{ auth()->user()->prenom }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nom</label>
                            <input type="text" class="form-control" value="{{ auth()->user()->nom }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="{{ auth()->user()->email }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="text" class="form-control" value="{{ auth()->user()->telephone ?? '' }}" disabled>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Genre <span class="text-danger">*</span></label>
                            <select name="genre" class="form-select" required>
                                <option value="">-- Sélectionnez --</option>
                                <option value="M">Masculin</option>
                                <option value="F">Féminin</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date de naissance <span class="text-danger">*</span></label>
                            <input type="date" name="date_naissance" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nationalité <span class="text-danger">*</span></label>
                            <input type="text" name="nationalite" class="form-control" placeholder="Ex: Marocaine" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">N° Passeport</label>
                            <input type="text" name="passeport_numero" class="form-control" placeholder="Ex: A1234567 (optionnel)">
                        </div>
                    </div>{{-- fin row --}}
                    <div class="d-flex justify-content-end mt-4">
                        <button type="button" class="btn btn-next" onclick="nextStep(1)">
                            Suivant <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>{{-- fin step1 --}}

                {{-- ==================== ÉTAPE 2 : ACADÉMIQUE ==================== --}}
                <div class="form-step step-card" id="step2">
                    <div class="section-title">
                        <div class="icon-s"><i class="fas fa-graduation-cap"></i></div>
                        Parcours Académique - {{ $ecole->nom }}
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Filière souhaitée à {{ $ecole->nom }} <span class="text-danger">*</span></label>
                            <div class="dropdown w-100">
                                <button class="btn w-100 text-start d-flex justify-content-between align-items-center filiere-btn"
                                    type="button" id="filiereDropdown"
                                    data-bs-toggle="dropdown" aria-expanded="false"
                                    @if($filieres->isEmpty()) disabled @endif>
                                    <span id="filiereLabel" style="color:var(--muted);">
                                        @if($filieres->isEmpty())
                                            Aucune filière disponible
                                        @else
                                            -- Sélectionnez une filière --
                                        @endif
                                    </span>
                                    <i class="fas fa-chevron-down" style="color:var(--muted);"></i>
                                </button>
                                <ul class="dropdown-menu w-100 shadow-sm border-0 rounded-3 p-2"
                                    style="max-height:240px;overflow-y:auto;">
                                    @forelse($filieres as $filiere)
                                    <li>
                                        <a class="dropdown-item rounded-2 py-2 px-3 filiere-option" href="#"
                                           data-id="{{ $filiere->id }}"
                                           data-nom="{{ $filiere->nom_filiere }}"
                                           data-niveau="{{ $filiere->niveau ?? '' }}">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span>
                                                    <i class="fas fa-book-open me-2" style="color:var(--violet);"></i>
                                                    {{ $filiere->nom_filiere }}
                                                </span>
                                                @if($filiere->niveau ?? false)
                                                <small class="badge" style="background:var(--violet-light); color:var(--violet);">
                                                    {{ $filiere->niveau }}
                                                </small>
                                                @endif
                                            </div>
                                        </a>
                                    </li>
                                    @empty
                                    <li>
                                        <span class="dropdown-item text-muted py-2 px-3">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            Aucune filière configurée pour {{ $ecole->nom }}
                                        </span>
                                    </li>
                                    @endforelse
                                </ul>
                            </div>
                            <input type="hidden" name="filiere_id" id="filiereInput" required>
                            <div class="filiere-error" id="filiereError">
                                <i class="fas fa-exclamation-circle me-1"></i> Veuillez sélectionner une filière.
                            </div>
                            @if($filieres->isEmpty())
                            <small class="text-warning d-block mt-1">
                                <i class="fas fa-info-circle me-1"></i>
                                Contactez l'administration si aucune filière n'apparaît.
                            </small>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Niveau visé <span class="text-danger">*</span></label>
                            <select name="niveau_etudes" class="form-select" required id="niveauEtudesSelect">
                                <option value="">-- Sélectionnez --</option>
                                <option value="Licence">Licence (Bachelor)</option>
                                <option value="Master">Master</option>
                                <option value="Doctorat">Doctorat (PhD)</option>
                                <option value="MBA">MBA</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Dernier diplôme obtenu <span class="text-danger">*</span></label>
                            <select name="dernier_diplome" class="form-select" required>
                                <option value="">-- Sélectionnez --</option>
                                <option value="Bac">Baccalauréat</option>
                                <option value="Bac+2">Bac+2 (BTS/DUT)</option>
                                <option value="Licence">Licence</option>
                                <option value="Master">Master</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date de début souhaitée <span class="text-danger">*</span></label>
                            <select name="date_debut" class="form-select" required>
                                <option value="">-- Sélectionnez --</option>
                                <option value="Septembre 2026">Septembre 2026</option>
                                <option value="Janvier 2027">Janvier 2027</option>
                                <option value="Septembre 2027">Septembre 2027</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Établissement d'origine <span class="text-danger">*</span></label>
                            <input type="text" name="etablissement_origine" class="form-control" placeholder="Nom de votre université actuelle" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Moyenne Générale <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" max="20" name="moyenne_generale" class="form-control" placeholder="Ex: 16.50" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Pourquoi cette université ? <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="4"
                                placeholder="Expliquez votre motivation pour rejoindre {{ $ecole->nom }}..." required></textarea>
                        </div>
                    </div>{{-- fin row --}}
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-prev" onclick="prevStep(2)">
                            <i class="fas fa-arrow-left me-2"></i> Précédent
                        </button>
                        <button type="button" class="btn btn-next" onclick="nextStep(2)">
                            Suivant <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>{{-- fin step2 --}}

                {{-- ==================== ÉTAPE 3 : LANGUES ==================== --}}
                <div class="form-step step-card" id="step3">
                    <div class="section-title">
                        <div class="icon-s"><i class="fas fa-language"></i></div>
                        Compétences Linguistiques
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Test d'anglais passé</label>
                            <select name="test_langue" class="form-select" id="testLangueSelect">
                                <option value="Aucun">Aucun pour le moment</option>
                                <option value="TOEFL">TOEFL iBT</option>
                                <option value="IELTS">IELTS Academic</option>
                                <option value="Duolingo">Duolingo English Test</option>
                                <option value="SAT">SAT</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="scoreBlock">
                            <label class="form-label">Score obtenu</label>
                            <input type="text" name="score_langue" class="form-control" placeholder="Ex: 105 (TOEFL) ou 7.5 (IELTS)">
                        </div>
                        <div class="col-md-12">
                            <div class="info-warning">
                                <small style="color:#92400e; font-weight:700;">
                                    <i class="fas fa-info-circle me-1"></i> Information importante
                                </small>
                                <p class="small mb-0 mt-1" style="color:#78350f;">
                                    La plupart des universités américaines exigent un score TOEFL minimum de 90 ou IELTS 6.5.
                                    Si vous n'avez pas encore passé de test, vous pouvez quand même soumettre votre candidature.
                                </p>
                            </div>
                        </div>
                    </div>{{-- fin row --}}
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-prev" onclick="prevStep(3)">
                            <i class="fas fa-arrow-left me-2"></i> Précédent
                        </button>
                        <button type="button" class="btn btn-next" onclick="nextStep(3)">
                            Suivant <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>{{-- fin step3 --}}

                {{-- ==================== ÉTAPE 4 : FINANCEMENT ==================== --}}
                <div class="form-step step-card" id="step4">
                    <div class="section-title">
                        <div class="icon-s"><i class="fas fa-coins"></i></div>
                        Plan de Financement
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Source principale de financement <span class="text-danger">*</span></label>
                            <select name="source_financement" class="form-select" required>
                                <option value="">-- Sélectionnez --</option>
                                <option value="Famille">Famille / Parents</option>
                                <option value="Bourse gouvernementale">Bourse gouvernementale</option>
                                <option value="Bourse universitaire">Bourse universitaire</option>
                                <option value="Prêt bancaire">Prêt bancaire</option>
                                <option value="Employeur">Employeur / Entreprise</option>
                                <option value="Mixte">Mixte (plusieurs sources)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Budget annuel disponible <span class="text-danger">*</span></label>
                            <select name="budget_annuel" class="form-select" required>
                                <option value="">-- Sélectionnez --</option>
                                <option value="Moins de 20 000$">Moins de 20 000$</option>
                                <option value="20 000$ - 40 000$">20 000$ - 40 000$</option>
                                <option value="40 000$ - 60 000$">40 000$ - 60 000$</option>
                                <option value="Plus de 60 000$">Plus de 60 000$</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Avez-vous besoin d'une bourse ? <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3 mt-2 flex-wrap">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="besoin_bourse" value="Oui" id="bourseOui" required>
                                    <label class="form-check-label" for="bourseOui">Oui, c'est indispensable</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="besoin_bourse" value="Souhaitable" id="bourseSouh">
                                    <label class="form-check-label" for="bourseSouh">Souhaitable mais pas obligatoire</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="besoin_bourse" value="Non" id="bourseNon">
                                    <label class="form-check-label" for="bourseNon">Non</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mt-2">
                            <div class="info-success">
                                <small style="color:#065f46; font-weight:700;">
                                    <i class="fas fa-lightbulb me-1"></i> Conseil EduConnect
                                </small>
                                <p class="small mb-0 mt-1" style="color:#047857;">
                                    Les frais de scolarité annuels de <strong>{{ $ecole->nom }}</strong> s'élèvent à
                                    <strong>${{ number_format($ecole->frais_scolarite) }}</strong>.
                                    Pensez aussi aux frais de vie (~$15,000/an).
                                </p>
                            </div>
                        </div>
                    </div>{{-- fin row --}}
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-prev" onclick="prevStep(4)">
                            <i class="fas fa-arrow-left me-2"></i> Précédent
                        </button>
                        <button type="button" class="btn btn-next" onclick="nextStep(4)">
                            Récapitulatif <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>{{-- fin step4 --}}

                {{-- ==================== ÉTAPE 5 : RÉCAPITULATIF ==================== --}}
                <div class="form-step step-card" id="step5">
                    <div class="section-title">
                        <div class="icon-s"><i class="fas fa-check-double"></i></div>
                        Récapitulatif de votre dossier
                    </div>
                    <div class="info-blue mb-4">
                        <small style="color:#1d4ed8; font-weight:700;">
                            <i class="fas fa-info-circle me-1"></i> Vérifiez bien vos informations avant d'envoyer
                        </small>
                    </div>

                    <h6 style="font-size:1rem; letter-spacing:1.5px; color:var(--muted); font-weight:700; text-transform:uppercase;" class="mb-2">Identité</h6>
                    <div class="mb-3">
                        <div class="recap-item"><span class="recap-label">Nom complet</span><span class="recap-value">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</span></div>
                        <div class="recap-item"><span class="recap-label">Genre</span><span class="recap-value" id="recap-genre">—</span></div>
                        <div class="recap-item"><span class="recap-label">Date de naissance</span><span class="recap-value" id="recap-dob">—</span></div>
                        <div class="recap-item"><span class="recap-label">Nationalité</span><span class="recap-value" id="recap-nationalite">—</span></div>
                        <div class="recap-item"><span class="recap-label">N° Passeport</span><span class="recap-value" id="recap-passeport">—</span></div>
                    </div>

                    <h6 style="font-size:1rem; letter-spacing:1.5px; color:var(--muted); font-weight:700; text-transform:uppercase;" class="mb-2 mt-3">Académique</h6>
                    <div class="mb-3">
                        <div class="recap-item"><span class="recap-label">Université visée</span><span class="recap-value">{{ $ecole->nom }}</span></div>
                        <div class="recap-item"><span class="recap-label">Filière souhaitée</span><span class="recap-value" id="recap-filiere">—</span></div>
                        <div class="recap-item"><span class="recap-label">Niveau visé</span><span class="recap-value" id="recap-niveau">—</span></div>
                        <div class="recap-item"><span class="recap-label">Dernier diplôme</span><span class="recap-value" id="recap-diplome">—</span></div>
                        <div class="recap-item"><span class="recap-label">Moyenne générale</span><span class="recap-value" id="recap-moyenne">—</span></div>
                    </div>

                    <h6 style="font-size:1rem; letter-spacing:1.5px; color:var(--muted); font-weight:700; text-transform:uppercase;" class="mb-2 mt-3">Langues</h6>
                    <div class="mb-3">
                        <div class="recap-item"><span class="recap-label">Test d'anglais</span><span class="recap-value" id="recap-test">—</span></div>
                        <div class="recap-item"><span class="recap-label">Score</span><span class="recap-value" id="recap-score">—</span></div>
                    </div>

                    <h6 style="font-size:1rem; letter-spacing:1.5px; color:var(--muted); font-weight:700; text-transform:uppercase;" class="mb-2 mt-3">Financement</h6>
                    <div class="mb-4">
                        <div class="recap-item"><span class="recap-label">Source de financement</span><span class="recap-value" id="recap-financement">—</span></div>
                        <div class="recap-item"><span class="recap-label">Budget annuel</span><span class="recap-value" id="recap-budget">—</span></div>
                        <div class="recap-item"><span class="recap-label">Besoin de bourse</span><span class="recap-value" id="recap-bourse">—</span></div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-prev" onclick="prevStep(5)">
                            <i class="fas fa-arrow-left me-2"></i> Modifier
                        </button>
                        <button type="submit" class="btn btn-submit-final">
                            <i class="fas fa-paper-plane me-2"></i> Envoyer mon dossier complet
                        </button>
                    </div>
                </div>{{-- fin step5 --}}

            </form>
        </div>{{-- fin col-lg-8 --}}

        {{-- ==================== SIDEBAR ÉCOLE ==================== --}}
        <div class="col-lg-4">
            <div class="sidebar-card">
                <div class="text-center mb-4">
                    <div style="width:58px; height:58px; border-radius:14px; background:var(--violet-light); color:var(--violet);
                                font-size:1rem; font-weight:800; display:flex; align-items:center; justify-content:center; margin:0 auto 10px;">
                        {{ strtoupper(substr($ecole->nom, 0, 1)) }}
                    </div>
                    <h6 style="font-weight:700; color:var(--dark); font-size:1rem; margin:0;">{{ $ecole->nom }}</h6>
                    <p style="font-size:0.8rem; color:var(--muted); margin:4px 0 0;">
                        <i class="fas fa-map-marker-alt me-1" style="color:#dc2626;"></i>
                        {{ $ecole->ville }}, USA
                    </p>
                </div>
                <div class="mb-3">
                    <div class="ecole-info-box text-center">
                        <small>Frais de scolarité</small>
                        <p class="fw-bold mb-0" style="color:var(--violet); font-size:1.5rem;">
                            ${{ number_format($ecole->frais_scolarite) }} / an
                        </p>
                    </div>
                    <div class="ecole-info-box text-center">
                        <small>Taux d'admission</small>
                        <p class="fw-bold mb-0 text-danger" style="font-size:1.5rem;">
                            {{ $ecole->taux_admission }}%
                        </p>
                    </div>
                </div>
                <div style="background:var(--bg); border-radius:12px; padding:14px; border:1.5px solid var(--border);">
                    <small style="color:var(--muted); font-weight:700; font-size:0.75rem; text-transform:uppercase; letter-spacing:1px;">
                        Exigences minimales
                    </small>
                    <div class="mt-2">
                        <p class="small mb-2"><i class="fas fa-check-circle me-2" style="color:var(--green);"></i>GPA > 14/20</p>
                        <p class="small mb-2"><i class="fas fa-check-circle me-2" style="color:var(--green);"></i>TOEFL > 90 / IELTS 6.5</p>
                        <p class="small mb-0"><i class="fas fa-check-circle me-2" style="color:var(--green);"></i>Passeport valide</p>
                    </div>
                </div>
                <div class="mt-3 text-center" style="background:var(--violet-light); border-radius:12px; padding:12px;">
                    <small style="color:var(--muted); font-size:1rem;">Étape actuelle</small>
                    <p class="fw-bold mb-0" style="color:var(--violet); font-size:0.9rem;" id="currentStepLabel">1 / 5 — Identité</p>
                </div>
            </div>
        </div>{{-- fin col-lg-4 --}}

    </div>{{-- fin row --}}
</div>{{-- fin container --}}

<script>
let currentStep = 1;
const totalSteps = 5;
const stepLabels = ['Identité', 'Académique', 'Langues', 'Financement', 'Récapitulatif'];

function nextStep(step) {
    if (!validateStep(step)) return;
    goToStep(step + 1);
    if (step + 1 === 5) updateRecap();
}
function prevStep(step) { goToStep(step - 1); }

function goToStep(step) {
    document.getElementById('step' + currentStep).classList.remove('active');
    if (step < currentStep) {
        document.querySelectorAll('.step-item')[currentStep - 1].classList.remove('completed');
    }
    currentStep = step;
    document.getElementById('step' + currentStep).classList.add('active');
    document.querySelectorAll('.step-item').forEach((el, idx) => {
        el.classList.remove('active');
        if (idx + 1 < currentStep)        el.classList.add('completed');
        else if (idx + 1 === currentStep) el.classList.add('active');
        else                              el.classList.remove('completed');
    });
    document.getElementById('progressFill').style.width = (currentStep / totalSteps * 100) + '%';
    document.getElementById('currentStepLabel').textContent = currentStep + ' / ' + totalSteps + ' — ' + stepLabels[currentStep - 1];
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function validateStep(step) {
    const stepEl = document.getElementById('step' + step);
    let valid = true;
    let firstInvalidEl = null;

    const required = stepEl.querySelectorAll('[required]:not([type="hidden"])');
    required.forEach(el => {
        let isEmpty = false;

        if (el.type === 'radio') {
            const groupName = el.name;
            const checked = stepEl.querySelector('[name="' + groupName + '"]:checked');
            isEmpty = !checked;
            stepEl.querySelectorAll('[name="' + groupName + '"]').forEach(r => {
                r.style.outlineColor = isEmpty ? '#f87171' : '';
            });
        } else {
            isEmpty = !el.value.trim();
            el.style.borderColor = isEmpty ? '#f87171' : '#e5e7eb';
        }

        if (isEmpty && !firstInvalidEl) firstInvalidEl = el;
        if (isEmpty) valid = false;
    });

    if (step === 2) {
        const filiereVal   = document.getElementById('filiereInput').value;
        const filiereBtn   = document.getElementById('filiereDropdown');
        const filiereError = document.getElementById('filiereError');

        if (!filiereVal) {
            filiereBtn.classList.add('is-invalid');
            filiereError.classList.add('visible');
            if (!firstInvalidEl) firstInvalidEl = filiereBtn;
            valid = false;
        } else {
            filiereBtn.classList.remove('is-invalid');
            filiereError.classList.remove('visible');
        }
    }

    if (firstInvalidEl) firstInvalidEl.focus();
    return valid;
}

function updateRecap() {
    const g = (name) => {
        const el = document.querySelector('[name="' + name + '"]');
        return el ? el.value : '—';
    };
    const genre = g('genre');
    document.getElementById('recap-genre').textContent       = genre === 'M' ? 'Masculin' : genre === 'F' ? 'Féminin' : '—';
    document.getElementById('recap-dob').textContent         = g('date_naissance');
    document.getElementById('recap-nationalite').textContent = g('nationalite');
    document.getElementById('recap-passeport').textContent   = g('passeport_numero') || 'Non renseigné';
    document.getElementById('recap-filiere').textContent     = document.getElementById('filiereLabel').textContent.trim();
    document.getElementById('recap-niveau').textContent      = g('niveau_etudes');
    document.getElementById('recap-diplome').textContent     = g('dernier_diplome');
    document.getElementById('recap-moyenne').textContent     = g('moyenne_generale') ? g('moyenne_generale') + ' / 20' : '—';
    document.getElementById('recap-test').textContent        = g('test_langue');
    document.getElementById('recap-score').textContent       = g('score_langue') || 'Non renseigné';
    document.getElementById('recap-financement').textContent = g('source_financement');
    document.getElementById('recap-budget').textContent      = g('budget_annuel');
    const bourse = document.querySelector('[name="besoin_bourse"]:checked');
    document.getElementById('recap-bourse').textContent      = bourse ? bourse.value : '—';
}

// Gestion du dropdown filière
document.querySelectorAll('.filiere-option').forEach(function(item) {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('filiereInput').value       = this.dataset.id;
        document.getElementById('filiereLabel').textContent = this.dataset.nom;
        document.getElementById('filiereLabel').style.color = 'var(--dark)';
        document.getElementById('filiereDropdown').style.borderColor = 'var(--violet)';
        document.getElementById('filiereDropdown').classList.remove('is-invalid');
        document.getElementById('filiereError').classList.remove('visible');

        if (this.dataset.niveau) {
            document.getElementById('niveauEtudesSelect').value = this.dataset.niveau;
        }
    });
});

// Afficher/masquer le champ score selon le test choisi
document.getElementById('testLangueSelect').addEventListener('change', function() {
    document.getElementById('scoreBlock').style.display = this.value === 'Aucun' ? 'none' : 'block';
});
</script>
@endsection