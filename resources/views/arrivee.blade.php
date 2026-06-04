@extends('layouts.app')

@section('content')
<div class="container py-5 text-center">
    <div class="py-5">
        <i class="fas fa-plane-arrival fa-5x text-warning mb-4"></i>
        <h1 class="fw-bold">Arrivée aux USA</h1>
        <p class="lead text-muted">Cette section est en cours de développement.</p>
        <div class="alert alert-warning d-inline-block mt-4">
            <i class="fas fa-clock"></i> Conseils sur le logement, le transport et l'installation aux États-Unis.
        </div>
        <div class="mt-5">
            <a href="{{ route('home') }}" class="btn btn-primary rounded-pill px-4">Retour à l'accueil</a>
        </div>
    </div>
</div>
@endsection