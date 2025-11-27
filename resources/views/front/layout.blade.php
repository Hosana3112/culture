<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Culture Béninoise') - Valorisation du Patrimoine</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --benin-green: #008751;
            --benin-yellow: #fcd116;
            --benin-red: #e70013;
            --benin-dark: #1a1a1a;
            --benin-light: #f8f9fa;
        }
        
        .bg-benin-green { background-color: var(--benin-green) !important; }
        .text-benin-green { color: var(--benin-green) !important; }
        .bg-benin-yellow { background-color: var(--benin-yellow) !important; }
        .bg-benin-red { background-color: var(--benin-red) !important; }
        
        .hero-section {
            background: linear-gradient(135deg, var(--benin-green) 0%, var(--benin-yellow) 50%, var(--benin-red) 100%);
            color: white;
            padding: 100px 0;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .culture-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        
        .culture-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .culture-card img {
            height: 200px;
            object-fit: cover;
        }
        
        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--benin-green), var(--benin-yellow));
        }
        
        .btn-benin {
            background: linear-gradient(135deg, var(--benin-green), var(--benin-yellow));
            border: none;
            color: white;
            font-weight: 500;
            padding: 10px 25px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        .btn-benin:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 135, 81, 0.3);
            color: white;
        }
        
        .language-badge {
            background: var(--benin-yellow);
            color: var(--benin-dark);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .region-tag {
            background: var(--benin-green);
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.75rem;
        }
        
        footer {
            background: var(--benin-dark);
            color: white;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-benin-green" href="{{ url('/') }}">
                <i class="bi bi-globe-africa me-2"></i>
                Culture Béninoise
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contenus.public') }}">Contenus</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('langues.public') }}">Langues</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('regions.public') }}">Régions</a>
                    </li>
                </ul>
                
                <div class="navbar-nav">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-benin">Tableau de Bord</a>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">Connexion</a>
                        <a href="{{ route('register') }}" class="btn btn-benin">Inscription</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu Principal -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold">Culture Béninoise</h5>
                    <p>Plateforme de valorisation du patrimoine culturel et linguistique du Bénin.</p>
                </div>
                <div class="col-lg-2 mb-4">
                    <h6>Explorer</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ url('/') }}" class="text-light text-decoration-none">Accueil</a></li>
                        <li><a href="{{ route('contenus.public') }}" class="text-light text-decoration-none">Contenus</a></li>
                        <li><a href="{{ route('langues.public') }}" class="text-light text-decoration-none">Langues</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 mb-4">
                    <h6>Ressources</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('regions.public') }}" class="text-light text-decoration-none">Régions</a></li>
                        <li><a href="#" class="text-light text-decoration-none">À propos</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h6>Newsletter</h6>
                    <p>Restez informé des nouvelles publications.</p>
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Votre email">
                        <button class="btn btn-benin" type="button">S'abonner</button>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2024 Culture Béninoise. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>