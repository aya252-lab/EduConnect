<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduConnect | USA</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #f4f4f8; 
            color: #1a1a2e; 
        }
        .navbar { 
            background: #1a1a2e !important; 
            padding: 12px 0; 
            border-bottom: none;
        }
        .navbar-brand {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: white !important;
        }
        .navbar-brand span { color: #7c3aed; }
        .nav-link { 
            color: rgba(255,255,255,0.75) !important; 
            font-weight: 500; 
            font-size: 0.88rem; 
            transition: 0.2s;
            padding: 6px 14px !important;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .nav-link:hover, .nav-link.active { 
            color: white !important;
            background: rgba(255,255,255,0.08);
        }
        .nav-link.active {
            background: #7c3aed !important;
            color: white !important;
        }
        .user-dropdown { 
            background: #7c3aed;
            color: white;
            border-radius: 50px; 
            padding: 7px 18px; 
            border: none; 
            font-weight: 600; 
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }
        .user-dropdown:hover { background: #6d28d9; color: white; }
        .user-dropdown .avatar-circle {
            width: 28px; height: 28px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px;
        }
        .dropdown-toggle::after { display: none; }
        .dropdown-menu {
            border-radius: 12px;
            padding: 8px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
            margin-top: 10px !important;
            min-width: 180px;
        }
        .dropdown-item {
            border-radius: 8px;
            font-size: 13px;
            padding: 8px 12px;
            font-weight: 500;
        }
        .dropdown-item:hover { background: #f3f0ff; color: #7c3aed; }
        .btn-violet {
            background: #7c3aed;
            color: white !important;
            border-radius: 50px;
            font-weight: 600;
            padding: 7px 20px;
            border: none;
            font-size: 0.88rem;
            transition: 0.2s;
        }
        .btn-violet:hover { background: #6d28d9; }
        .navbar-toggler { border-color: rgba(255,255,255,0.3); }
        .navbar-toggler-icon { filter: invert(1); }
        .badge-msg {
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 18px; height: 18px;
            font-size: 10px; font-weight: 700;
            display: inline-flex; align-items: center; justify-content: center;
            margin-left: 2px;
        }
        /* Footer */
        .site-footer {
            background: #0f0f1a;
            color: rgba(255,255,255,0.75);
            padding: 40px 0 20px;
            font-size: 13px;
        }
        .site-footer .brand {
            font-size: 1.2rem;
            font-weight: 800;
            color: white;
        }
        .site-footer .brand span { color: #7c3aed; }
        .site-footer h6 {
            color: white;
            font-weight: 700;
            margin-bottom: 12px;
            font-size: 14px;
        }
        .site-footer a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            display: block;
            margin-bottom: 6px;
            transition: 0.2s;
        }
        .site-footer a:hover { color: #7c3aed; }
        .footer-divider {
            border-color: rgba(255,255,255,0.08);
            margin: 20px 0 15px;
        }
        .footer-bottom {
            color: rgba(255,255,255,0.35);
            font-size: 12px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                EDU<span>CONNECT</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home" style="font-size:13px;"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('ecoles.*') || Route::is('admin.ecoles.*') ? 'active' : '' }}" href="/admin/ecoles">
                            <i class="fas fa-university" style="font-size:13px;"></i> Universités
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('admin.filieres.*') ? 'active' : '' }}" href="{{ route('admin.filieres.index') }}">
                            <i class="fas fa-book-open" style="font-size:13px;"></i> Filières
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                            <i class="fas fa-envelope" style="font-size:13px;"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('apropos') ? 'active' : '' }}" href="{{ route('apropos') }}">
                            <i class="fas fa-info-circle" style="font-size:13px;"></i> À propos
                        </a>
                    </li>
                    @auth
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('candidatures.*') ? 'active' : '' }}" href="{{ route('candidatures.mes') }}">
                            <i class="fas fa-file-alt" style="font-size:13px;"></i> Mes Candidatures
                        </a>
                    </li>
                    @if(Auth::user()->role !== 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('messages.*') ? 'active' : '' }}" href="{{ route('messages.index') }}">
                            <i class="fas fa-comments" style="font-size:13px;"></i> Messages
                        </a>
                    </li>
                    @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center">
                    @guest
                        <a href="{{ route('login') }}" class="nav-link px-3 me-1">Connexion</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-violet px-4 py-2 text-decoration-none rounded-pill">S'inscrire</a>
                        @endif
                    @else
                        <div class="dropdown">
                            <button class="user-dropdown dropdown-toggle" type="button" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="avatar-circle">
                                    <i class="fas fa-user" style="font-size:12px;"></i>
                                </div>
                                {{ Auth::user()->name }}
                                <i class="fas fa-chevron-down" style="font-size:10px; opacity:0.7;"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-2">
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('dashboard') }}">
                                        <i class="fas fa-th-large me-2" style="color:#7c3aed;"></i>Dashboard
                                    </a>
                                </li>
                                @if(Auth::user()->role === 'admin')
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('admin.messages.index') }}">
                                        <i class="fas fa-comments me-2" style="color:#7c3aed;"></i>Messages
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('admin.candidatures.index') }}">
                                        <i class="fas fa-file-alt me-2" style="color:#7c3aed;"></i>Candidatures
                                    </a>
                                </li>
                                @endif
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                                        <i class="fas fa-user-cog me-2" style="color:#7c3aed;"></i>Profil
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider opacity-25 my-1"></li>
                                <li>
                                    <a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}" 
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                    </a>
                                </li>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    {{-- ✅ Footer --}}
    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">

                {{-- Brand --}}
                <div class="col-md-4">
                    <div class="brand mb-2">EDU<span>CONNECT</span></div>
                    <p style="color:rgba(255,255,255,0.5); font-size:13px; max-width:260px;">
                        La plateforme qui connecte les étudiants africains aux meilleures universités internationales.
                    </p>
                </div>

                {{-- Liens rapides --}}
                <div class="col-md-4">
                    <h6>Liens rapides</h6>
                    <a href="{{ route('home') }}">Accueil</a>
                    <a href="/admin/ecoles">Universités</a>
                    <a href="{{ route('admin.filieres.index') }}">Filières</a>
                    <a href="{{ route('contact') }}">Contact</a>
                    <a href="{{ route('apropos') }}">À propos</a>
                    @auth
                    <a href="{{ route('candidatures.mes') }}">Mes candidatures</a>
                    @endauth
                </div>

                {{-- Contact --}}
                <div class="col-md-4">
                    <h6>Contact</h6>
                    <a href="mailto:contact@educonnect.com">
                        <i class="fas fa-envelope me-2" style="color:#7c3aed;"></i>
                        contact@educonnect.com
                    </a>
                    <a href="tel:+212600000000">
                        <i class="fas fa-phone me-2" style="color:#7c3aed;"></i>
                        +212 6 00 00 00 00
                    </a>
                    <a href="#">
                        <i class="fas fa-map-marker-alt me-2" style="color:#7c3aed;"></i>
                        Rabat, Maroc
                    </a>
                </div>

            </div>

            <hr class="footer-divider">

            <div class="text-center footer-bottom">
                © {{ date('Y') }} EduConnect. Tous droits réservés.
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>