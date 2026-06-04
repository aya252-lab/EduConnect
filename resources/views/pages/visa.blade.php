@extends('layouts.app')

@section('content')
<style>
    .visa-header {
        background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%);
        color: white;
        padding: 60px 0;
        border-radius: 0 0 50px 50px;
        margin-bottom: 50px;
    }
    .step-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: 0.3s;
        height: 100%;
    }
    .step-number {
        width: 40px;
        height: 40px;
        background-color: #ff5e6c;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 15px;
    }
</style>

<div class="visa-header text-center">
    <div class="container">
        <i class="fas fa-passport fa-4x mb-4"></i>
        <h1 class="fw-bold">Obtenir votre Visa Étudiant (F-1)</h1>
        <p class="lead">Guide complet pour préparer votre départ aux États-Unis</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <!-- Étape 1 -->
        <div class="col-md-4">
            <div class="card step-card p-4">
                <div class="step-number">1</div>
                <h5 class="fw-bold">Réception de l'I-20</h5>
                <p class="text-muted">Une fois admis, l'école partenaire vous enverra le formulaire I-20, document essentiel pour votre demande de visa.</p>
            </div>
        </div>

        <!-- Étape 2 -->
        <div class="col-md-4">
            <div class="card step-card p-4">
                <div class="step-number">2</div>
                <h5 class="fw-bold">Paiement des frais SEVIS</h5>
                <p class="text-muted">Vous devez régler les frais SEVIS I-901 en ligne avant votre entretien à l'ambassade des États-Unis.</p>
            </div>
        </div>

        <!-- Étape 3 -->
        <div class="col-md-4">
            <div class="card step-card p-4">
                <div class="step-number">3</div>
                <h5 class="fw-bold">Entretien Consulaire</h5>
                <p class="text-muted">Préparez vos documents financiers et académiques pour votre rendez-vous de visa F-1.</p>
            </div>
        </div>
    </div>

    <div class="mt-5 p-4 bg-light rounded-4 border-start border-primary border-5">
        <h5 class="fw-bold"><i class="fas fa-info-circle text-primary me-2"></i> Note Importante</h5>
        <p class="mb-0 text-muted">Les délais de traitement peuvent varier. Nous vous recommandons de commencer vos démarches au moins 3 mois avant la date de début de vos cours.</p>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('home') }}" class="btn btn-outline-primary rounded-pill px-5">
            <i class="fas fa-arrow-left me-2"></i> Retour à l'accueil
        </a>
    </div>
</div>
@endsection