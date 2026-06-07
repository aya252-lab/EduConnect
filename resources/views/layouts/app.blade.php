<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduConnect</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background: #f8f7ff; }

        /* ===== NAVBAR ===== */
        .navbar-custom {
            background: rgba(15,23,42,0.97);
            backdrop-filter: blur(10px);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0,0,0,0.15);
        }
        .navbar-brand {
            font-size: 1.6rem;
            font-weight: 800;
            color: white !important;
            letter-spacing: -0.5px;
        }
        .navbar-brand span { color: #a78bfa; }
        .nav-link-custom {
            color: rgba(255,255,255,0.75) !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .nav-link-custom:hover {
            color: white !important;
            background: rgba(255,255,255,0.08);
        }
        .nav-link-custom.active {
            color: white !important;
            background: rgba(124,58,237,0.3);
        }
        .btn-navbar {
            background: #7c3aed;
            color: white !important;
            border: none;
            border-radius: 50px;
            padding: 8px 22px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.2s;
        }
        .btn-navbar:hover {
            background: #6d28d9;
            transform: translateY(-1px);
        }
        .user-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #7c3aed, #a78bfa);
            color: white;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.85rem;
        }

        /* ===== FOOTER ===== */
        .footer-custom {
            background: #0f172a;
            color: rgba(255,255,255,0.6);
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        .footer-custom a {
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-custom a:hover { color: #a78bfa; }
    </style>

    @stack('styles')
</head>
<body>

{{-- ===== NAVBAR ===== --}}
<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="/">
            Edu<span>Connect</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <i class="fas fa-bars" style="color:white;"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto ms-4 gap-1">
                <li class="nav-item">
                    <a class="nav-link-custom {{ request()->is('/') ? 'active' : '' }}"
                       href="/">
                        <i class="fas fa-home me-1"></i> Accueil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom {{ request()->routeIs('ecoles.*') ? 'active' : '' }}"
                       href="{{ route('ecoles.index') }}">
                        <i class="fas fa-university me-1"></i> Universités
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom {{ request()->routeIs('apropos') ? 'active' : '' }}"
                       href="{{ route('apropos') }}">
                        <i class="fas fa-info-circle me-1"></i> À propos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom {{ request()->routeIs('contact') ? 'active' : '' }}"
                       href="{{ route('contact') }}">
                        <i class="fas fa-envelope me-1"></i> Contact
                    </a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link-custom {{ request()->routeIs('candidatures.*') ? 'active' : '' }}"
                       href="{{ route('candidatures.mes') }}">
                        <i class="fas fa-folder-open me-1"></i> Mes Candidatures
                    </a>
                </li>
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-3">
                @guest
                    <a href="{{ route('login') }}" class="nav-link-custom">Connexion</a>
                    <a href="{{ route('register') }}" class="btn btn-navbar">
                        <i class="fas fa-user-plus me-1"></i> S'inscrire
                    </a>
                @else
                    <div class="dropdown">
                        <button class="btn d-flex align-items-center gap-2 p-0 border-0 bg-transparent"
                                data-bs-toggle="dropdown">
                            <div class="user-avatar">
                                {{ strtoupper(substr(auth()->user()->prenom ?? auth()->user()->name, 0, 1)) }}
                            </div>
                            <span style="color:rgba(255,255,255,0.85); font-size:0.9rem; font-weight:500;">
                                {{ auth()->user()->prenom ?? auth()->user()->name }}
                            </span>
                            <i class="fas fa-chevron-down" style="color:rgba(255,255,255,0.5); font-size:0.7rem;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2" style="min-width:200px;">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('candidatures.mes') }}">
                                    <i class="fas fa-folder-open me-2" style="color:#7c3aed;"></i> Mes candidatures
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user-cog me-2" style="color:#7c3aed;"></i> Mon profil
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

{{-- ===== CONTENU PRINCIPAL ===== --}}
@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

@yield('content')

{{-- ===== FOOTER ===== --}}
<footer class="footer-custom">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <h5 style="color:white; font-weight:800;">Edu<span style="color:#a78bfa;">Connect</span></h5>
                <p class="small mt-2">
                    La plateforme qui connecte les étudiants africains aux meilleures universités internationales.
                </p>
            </div>
            <div class="col-md-4">
                <h6 style="color:white; font-weight:700;">Liens rapides</h6>
                <ul class="list-unstyled mt-2 small">
                    <li><a href="/">Accueil</a></li>
                    <li><a href="{{ route('ecoles.index') }}">Universités</a></li>
                    @auth
                    <li><a href="{{ route('candidatures.mes') }}">Mes candidatures</a></li>
                    @endauth
                </ul>
            </div>
            <div class="col-md-4">
                <h6 style="color:white; font-weight:700;">Contact</h6>
                <p class="small mt-2">
                    <i class="fas fa-envelope me-2" style="color:#a78bfa;"></i> contact@educonnect.com<br>
                    <i class="fas fa-phone me-2" style="color:#a78bfa;"></i> +212 6 00 00 00 00
                </p>
            </div>
        </div>
        <hr style="border-color:rgba(255,255,255,0.1);">
        <p class="text-center small mb-0">
            © {{ date('Y') }} EduConnect — Tous droits réservés
        </p>
    </div>
</footer>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
