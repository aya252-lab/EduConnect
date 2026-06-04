@extends('layouts.app')

@section('content')
<style>
    .login-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fff;
    }
    .login-card {
        width: 100%;
        max-width: 400px;
        padding: 40px;
        border-radius: 20px;
        border: 1px solid #f0f0f0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }
    .login-title {
        color: #1a237e;
        font-weight: 800;
        margin-bottom: 30px;
        text-align: center;
    }
    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #eee;
        background-color: #fcfcfc;
    }
    .form-control:focus {
        box-shadow: 0 0 0 3px rgba(255, 152, 0, 0.1);
        border-color: #ff9800;
    }
    .btn-login {
        background: #ff9800;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 10px;
        font-weight: 600;
        width: 100%;
        margin-top: 20px;
        transition: 0.3s;
    }
    .btn-login:hover {
        background: #e68a00;
        transform: translateY(-2px);
    }
    .login-footer {
        text-align: center;
        margin-top: 20px;
        font-size: 0.85rem;
        color: #666;
    }
    .login-footer a {
        color: #ff9800;
        text-decoration: none;
        font-weight: 600;
    }
</style>

<div class="login-container">
    <div class="login-card">
        <h3 class="login-title">Connexion</h3>
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="mb-3">
                <label class="form-label small fw-bold">Adresse Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Mot de passe</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                @error('password')
                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Se souvenir de moi</label>
            </div>

            <button type="submit" class="btn btn-login">
                Se connecter
            </button>

            <div class="login-footer">
                Vous n'avez pas de compte ? <a href="{{ route('register') }}">S'inscrire</a>
            </div>
        </form>
    </div>
</div>
@endsection