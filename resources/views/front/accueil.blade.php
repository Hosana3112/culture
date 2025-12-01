<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BéninCulture - L'âme de l'Afrique</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* --- VARIABLES --- */
        :root {
            --primary: #1a4d2e; /* Vert Forêt profond */
            --secondary: #d4a017; /* Or/Ocre */
            --accent: #e0542e; /* Terre cuite */
            --light: #f9f7f2; /* Blanc cassé / Coquille d'oeuf */
            --dark: #2c2c2c;
            --gray: #666;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0,0,0,0.08);
            --shadow-hover: 0 20px 40px rgba(0,0,0,0.15);
            --radius: 20px;
            --transition: all 0.4s ease;
            --font-head: 'Playfair Display', serif;
            --font-body: 'Poppins', sans-serif;
        }

        /* --- RESET & BASE STYLES --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 80px; /* Pour compenser la navbar fixe */
        }

        body {
            font-family: var(--font-body);
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
            padding-top: 80px; /* Hauteur de la navbar */
        }

        a { 
            text-decoration: none; 
            color: inherit; 
            transition: var(--transition); 
        }
        
        ul { list-style: none; }
        img { max-width: 100%; height: auto; }
        button { cursor: pointer; border: none; background: none; font-family: inherit; }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* --- ANIMATIONS --- */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* --- NAVIGATION --- */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 5%;
            background: rgba(255, 255, 255, 0.98);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 30px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            transition: var(--transition);
        }

        .navbar.scrolled {
            padding: 1rem 5%;
            background: var(--white);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-img {
            height: 40px;
            width: auto;
            transition: var(--transition);
        }

        .logo-text {
            font-family: var(--font-head);
            font-size: 1.8rem;
            color: var(--primary);
            font-weight: 900;
            animation: slideInLeft 1s ease;
        }

        .logo-text span { 
            color: var(--secondary);
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            align-items: center;
        }

        .nav-links a {
            font-weight: 500;
            font-size: 1rem;
            color: var(--dark);
            position: relative;
            padding: 0.5rem 0;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--secondary);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* --- BOUTONS --- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
            text-align: center;
            white-space: nowrap;
        }

        .btn-cta {
            background: linear-gradient(135deg, var(--accent), #ff6b4a);
            color: var(--white) !important;
            box-shadow: 0 4px 15px rgba(224, 84, 46, 0.3);
        }

        .btn-cta:hover { 
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(224, 84, 46, 0.4);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
        }

        /* --- MENU UTILISATEUR --- */
        .user-menu {
            position: relative;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            padding: 0.5rem 0.75rem;
            border-radius: 25px;
            transition: var(--transition);
        }

        .user-info:hover {
            background: rgba(0,0,0,0.05);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            overflow: hidden;
            background: var(--accent);
            color: var(--white);
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-name {
            font-weight: 600;
            color: var(--primary);
            font-size: 0.95rem;
        }

        .user-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--white);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            padding: 0.75rem 0;
            min-width: 200px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: var(--transition);
            z-index: 1001;
        }

        .user-menu:hover .user-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .user-dropdown a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            color: var(--dark);
            transition: var(--transition);
        }

        .user-dropdown a:hover {
            background: rgba(26, 77, 46, 0.05);
            color: var(--primary);
        }

        .user-dropdown .divider {
            height: 1px;
            background: #eee;
            margin: 0.5rem 0;
        }

        .logout-btn {
            width: 100%;
            text-align: left;
            padding: 0.75rem 1.5rem;
            color: var(--dark);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logout-btn:hover {
            background: rgba(220, 53, 69, 0.05);
            color: #dc3545;
        }

        /* --- HERO SECTION --- */
        .hero-section {
            height: calc(100vh - 80px);
            position: relative;
            overflow: hidden;
            margin-top: 0;
        }

        .hero-slider {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
        }

        .slide.active {
            opacity: 1;
        }

        .slide::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(26, 77, 46, 0.7), rgba(212, 160, 23, 0.5));
        }

        .hero-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: var(--white);
            z-index: 2;
            width: 90%;
            max-width: 800px;
        }

        .hero-title {
            font-family: var(--font-head);
            font-size: 4.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease 0.5s both;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            animation: fadeInUp 1s ease 0.8s both;
            opacity: 0.9;
        }

        .hero-btn {
            animation: fadeInUp 1s ease 1.1s both;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid var(--white);
        }

        .hero-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* --- SECTIONS GÉNÉRALES --- */
        .section {
            padding: 6rem 5%;
            position: relative;
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-family: var(--font-head);
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
            line-height: 1.2;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--secondary), var(--accent));
            border-radius: 2px;
        }

        .section-description {
            font-size: 1.1rem;
            color: var(--gray);
            max-width: 600px;
            margin: 2rem auto 0;
            line-height: 1.6;
        }

        /* --- BACKGROUNDS DES SECTIONS --- */
        .section-gastronomie {
            background: linear-gradient(135deg, #f8f6f0 0%, #fefefe 100%);
        }

        .section-contes {
            background: linear-gradient(135deg, #f5f2eb 0%, #faf8f3 100%);
        }

        .section-regions {
            background: linear-gradient(135deg, #e9e5db 0%, #f5f2eb 100%);
        }

        /* --- GRILLE DE CONTENUS --- */
        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2.5rem;
            margin-top: 2rem;
        }

        .card {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: var(--shadow-hover);
        }

        .card-img-container {
            height: 250px;
            position: relative;
            overflow: hidden;
        }

        .card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .card:hover .card-img {
            transform: scale(1.1);
        }

        .card-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, transparent, rgba(0,0,0,0.3));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .card:hover .card-overlay {
            opacity: 1;
        }

        .card-content {
            padding: 2rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-tag {
            display: inline-block;
            padding: 0.3rem 1rem;
            background: rgba(224, 84, 46, 0.1);
            color: var(--accent);
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 1rem;
            align-self: flex-start;
        }

        .card-title {
            font-family: var(--font-head);
            font-size: 1.4rem;
            color: var(--primary);
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .card-excerpt {
            color: var(--gray);
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            line-height: 1.7;
            flex-grow: 1;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid rgba(0,0,0,0.1);
        }

        .card-author {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray);
            font-size: 0.9rem;
        }

        .card-author i {
            color: var(--accent);
        }

        .btn-read-more {
            background: var(--primary);
            color: var(--white);
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .btn-read-more:hover {
            background: var(--accent);
            transform: translateY(-2px);
        }

        /* --- SECTION LANGUES & RÉGIONS --- */
        .section-regions {
            position: relative;
            overflow: hidden;
        }

        .section-regions::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, var(--secondary) 0%, transparent 70%);
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .region-tabs {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 4rem;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 1rem 2.5rem;
            border: 2px solid var(--primary);
            border-radius: 50px;
            background: transparent;
            color: var(--primary);
            font-weight: 600;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .tab-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transition: left 0.3s ease;
            z-index: -1;
        }

        .tab-btn.active, .tab-btn:hover {
            color: var(--white);
            border-color: transparent;
        }

        .tab-btn.active::before, .tab-btn:hover::before {
            left: 0;
        }

        .languages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 2rem;
            text-align: center;
        }

        .lang-bubble {
            background: var(--white);
            padding: 2rem;
            border-radius: 50%;
            width: 180px;
            height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin: 0 auto;
            border: 3px solid var(--secondary);
            transition: var(--transition);
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .lang-bubble::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 50%;
        }
        
        .lang-bubble:hover {
            transform: translateY(-10px) scale(1.05);
            border-color: transparent;
        }

        .lang-bubble:hover::before {
            opacity: 1;
        }

        .lang-bubble > * {
            position: relative;
            z-index: 2;
            transition: var(--transition);
        }

        .lang-bubble:hover > * {
            color: var(--white);
        }

        .lang-bubble i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--secondary);
        }

        .lang-bubble:hover i {
            transform: scale(1.2);
            color: var(--white);
        }

        .lang-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .lang-region {
            font-size: 0.85rem;
            opacity: 0.8;
        }

        /* --- MESSAGES D'ALERTE --- */
        .alert {
            position: fixed;
            top: 100px;
            left: 50%;
            transform: translateX(-50%);
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: 500;
            border-left: 4px solid;
            max-width: 600px;
            width: 90%;
            z-index: 9999;
            animation: fadeInUp 0.5s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left-color: #dc3545;
        }

        /* --- ÉTAT VIDE --- */
        .empty-state {
            text-align: center;
            grid-column: 1 / -1;
            padding: 3rem;
            color: var(--gray);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--secondary);
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }

        .empty-state p {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 1024px) {
            .hero-title { font-size: 3.5rem; }
            .section-title h2 { font-size: 2.5rem; }
        }

        @media (max-width: 768px) {
            .navbar { padding: 1rem 5%; }
            .nav-links { gap: 1.5rem; }
            .hero-title { font-size: 2.8rem; }
            .hero-subtitle { font-size: 1.1rem; }
            .section { padding: 4rem 5%; }
            .section-title h2 { font-size: 2.2rem; }
            .content-grid { grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; }
            .languages-grid { grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
            .lang-bubble { width: 150px; height: 150px; padding: 1.5rem; }
            .user-name { display: none; }
        }

        @media (max-width: 640px) {
            .nav-links { 
                position: fixed;
                top: 80px;
                left: 0;
                width: 100%;
                background: var(--white);
                flex-direction: column;
                padding: 2rem;
                box-shadow: 0 10px 20px rgba(0,0,0,0.1);
                transform: translateY(-100%);
                opacity: 0;
                visibility: hidden;
                transition: var(--transition);
                z-index: 999;
            }
            
            .nav-links.active {
                transform: translateY(0);
                opacity: 1;
                visibility: visible;
            }
            
            .mobile-menu-btn {
                display: block;
                background: none;
                font-size: 1.5rem;
                color: var(--primary);
            }
            
            .hero-title { font-size: 2.2rem; }
            .section-title h2 { font-size: 1.8rem; }
            .languages-grid { grid-template-columns: 1fr; }
            .content-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 480px) {
            .hero-title { font-size: 2rem; }
            .hero-subtitle { font-size: 1rem; }
            .section-title h2 { font-size: 1.6rem; }
            .tab-btn { padding: 0.75rem 1.5rem; font-size: 0.9rem; }
            .lang-bubble { width: 140px; height: 140px; padding: 1rem; }
        }
    </style>
</head>
<body>

    <!-- Messages de session -->
    @if(session('success'))
        <div class="alert alert-success" id="success-alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error" id="error-alert">
            {{ session('error') }}
        </div>
    @endif

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="logo-container">
            <a href="{{ route('front.accueil') }}" class="logo-link">
                <img src="{{ URL::asset('adminlte/img/logoculture__2_-removebg-preview.png') }}" 
                     alt="BéninCulture Logo" 
                     class="logo-img">
                <span class="logo-text">Bénin<span>Culture</span></span>
            </a>
        </div>

        <!-- Menu Desktop -->
        <div class="nav-links" id="navLinks">
            <a href="#gastronomie" class="nav-link">Gastronomie</a>
            <a href="#contes" class="nav-link">Contes & Légendes</a>
            <a href="#regions" class="nav-link">Régions</a>
            
            @auth
                <a href="{{ route('front.create') }}" class="btn btn-cta">
                    <i class="fas fa-plus"></i> Créer un contenu
                </a>
            @endauth
        </div>

        <!-- Bouton menu mobile -->
        <button class="mobile-menu-btn" id="mobileMenuBtn" style="display: none;">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Menu utilisateur -->
        @auth
            <div class="user-menu">
                <div class="user-info">
                    @php
                        $user = Auth::user();
                        $sexe = strtolower($user->sexe ?? '');
                        $avatarIcon = $sexe === 'femme' ? 'bi-person-fill' : 'bi-person';
                        $hasPhoto = $user->photo && file_exists(storage_path('app/public/' . $user->photo));
                        $photoUrl = $hasPhoto ? asset('storage/' . $user->photo) : null;
                    @endphp

                    <div class="user-avatar">
                        @if($hasPhoto)
                            <img src="{{ $photoUrl }}" alt="Photo de profil">
                        @else
                            <i class="{{ $avatarIcon }}"></i>
                        @endif
                    </div>
                    <span class="user-name">{{ $user->prenom ?? 'Utilisateur' }}</span>
                </div>
                
                <div class="user-dropdown">
                    <a href="{{ route('profile.edit') }}">
                        <i class="bi bi-person"></i>
                        <span>Mon profil</span>
                    </a>
                    <a href="{{ route('front.create') }}">
                        <i class="bi bi-plus-circle"></i>
                        <span>Créer un contenu</span>
                    </a>
                    <div class="divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Déconnexion</span>
                        </button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" class="btn btn-cta">
                <i class="fas fa-sign-in-alt"></i> Connexion
            </a>
        @endauth
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-slider">
            @php
                $slides = [
                    asset('adminlte/img/kwabo.png'),
                    asset('adminlte/img/amazone.jpeg'),
                    asset('adminlte/img/Ketou-guelede-tourisme.webp'),
                    asset('adminlte/img/man-tindjan.webp')
                ];
            @endphp
            
            @foreach($slides as $index => $slide)
                <div class="slide {{ $index === 0 ? 'active' : '' }}" 
                     style="background-image: url('{{ $slide }}')"></div>
            @endforeach
        </div>
        
        <div class="hero-content">
            <h1 class="hero-title">La culture du Bénin</h1>
            <p class="hero-subtitle">
                Plongez au cœur du berceau du Vaudou, découvrez une gastronomie riche 
                et vibrez au rythme de nos traditions ancestrales.
            </p>
            
            @guest
                <a href="{{ route('login') }}" class="btn btn-cta hero-btn">
                    <i class="fas fa-plane-departure"></i> Commencer le voyage
                </a>
            @endguest
        </div>
    </section>

    <!-- Section Gastronomie -->
    <section id="gastronomie" class="section section-gastronomie">
        <div class="section-title">
            <h2>Saveurs & Culture</h2>
            <p class="section-description">
                Découvrez les dernières recettes traditionnelles partagées par notre communauté
            </p>
        </div>

        <div class="content-grid">
            @forelse($gastronomie_contenus as $contenu)
                <article class="card">
                    <div class="card-img-container">
                        @php
                            $mediaUrl = $contenu->media && $contenu->media->isNotEmpty() 
                                ? asset('storage/' . $contenu->media->first()->chemin)
                                : asset('adminlte/img/default-food.jpg');
                        @endphp
                        <img src="{{ $mediaUrl }}" 
                             alt="{{ $contenu->titre }}" 
                             class="card-img">
                        <div class="card-overlay"></div>
                    </div>
                    
                    <div class="card-content">
                        <span class="card-tag">
                            {{ $contenu->typeContenue->nom ?? 'Recette' }}
                        </span>
                        <h3 class="card-title">{{ $contenu->titre }}</h3>
                        <p class="card-excerpt">
                            {{ Str::limit($contenu->texte, 120) }}
                        </p>
                        
                        <div class="card-footer">
                            <div class="card-author">
                                <i class="fas fa-user"></i>
                                <span>{{ $contenu->auteur->prenom ?? 'Auteur' }}</span>
                            </div>
                            
                            @auth
                                <a href="{{ route('front.show', $contenu->id) }}" 
                                   class="btn btn-read-more">
                                    Lire la suite
                                </a>
                            @else
                                <a href="{{ route('login') }}" 
                                   class="btn btn-read-more" 
                                   onclick="showLoginMessage()">
                                    Lire la suite
                                </a>
                            @endauth
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <i class="fas fa-utensils"></i>
                    <h3>Aucune recette disponible</h3>
                    <p>Soyez le premier à partager une recette traditionnelle !</p>
                    
                    @auth
                        <a href="{{ route('front.create') }}" class="btn btn-cta">
                            <i class="fas fa-plus"></i> Créer une recette
                        </a>
                    @endauth
                </div>
            @endforelse
        </div>
    </section>

    <!-- Section Contes & Légendes -->
    <section id="contes" class="section section-contes">
        <div class="section-title">
            <h2>Contes & Légendes</h2>
            <p class="section-description">
                Explorez les histoires, légendes et traditions orales du Bénin
            </p>
        </div>

        <div class="content-grid">
            @forelse($contes_contenus as $contenu)
                <article class="card">
                    <div class="card-img-container">
                        @php
                            $mediaUrl = $contenu->media && $contenu->media->isNotEmpty() 
                                ? asset('storage/' . $contenu->media->first()->chemin)
                                : asset('adminlte/img/default-story.jpg');
                        @endphp
                        <img src="{{ $mediaUrl }}" 
                             alt="{{ $contenu->titre }}" 
                             class="card-img">
                        <div class="card-overlay"></div>
                    </div>
                    
                    <div class="card-content">
                        <span class="card-tag">
                            {{ $contenu->typeContenue->nom ?? 'Conte' }}
                        </span>
                        <h3 class="card-title">{{ $contenu->titre }}</h3>
                        <p class="card-excerpt">
                            {{ Str::limit($contenu->texte, 120) }}
                        </p>
                        
                        <div class="card-footer">
                            <div class="card-author">
                                <i class="fas fa-user"></i>
                                <span>{{ $contenu->auteur->prenom ?? 'Auteur' }}</span>
                            </div>
                            
                            @auth
                                <a href="{{ route('front.show', $contenu->id) }}" 
                                   class="btn btn-read-more">
                                    Lire la suite
                                </a>
                            @else
                                <a href="{{ route('login') }}" 
                                   class="btn btn-read-more" 
                                   onclick="showLoginMessage()">
                                    Lire la suite
                                </a>
                            @endauth
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <i class="fas fa-book-open"></i>
                    <h3>Aucun conte disponible</h3>
                    <p>Partagez les légendes et histoires traditionnelles !</p>
                    
                    @auth
                        <a href="{{ route('front.create') }}" class="btn btn-cta">
                            <i class="fas fa-plus"></i> Créer un conte
                        </a>
                    @endauth
                </div>
            @endforelse
        </div>
    </section>

    <!-- Section Régions & Langues -->
    <section id="regions" class="section section-regions">
        <div class="section-title">
            <h2>Régions & Langues</h2>
            <p class="section-description">
                Découvrez la mosaïque culturelle et linguistique qui fait la richesse du Bénin
            </p>
        </div>

        <div class="region-tabs">
            <button class="tab-btn active">Littoral & Sud</button>
            <button class="tab-btn">Centre (Collines)</button>
            <button class="tab-btn">Nord (Atacora/Borgou)</button>
        </div>

        <div class="languages-grid">
            @forelse($langues as $langue)
                <div class="lang-bubble">
                    <i class="fas fa-comments"></i>
                    <h4 class="lang-name">{{ $langue->nom }}</h4>
                    <small class="lang-region">
                        {{ $langue->region->nom_region ?? 'Bénin' }}
                    </small>
                </div>
            @empty
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <i class="fas fa-language"></i>
                    <h3>Aucune langue répertoriée</h3>
                    <p>Les informations linguistiques seront bientôt disponibles.</p>
                </div>
            @endforelse
        </div>
    </section>

    <script>
        // Slider Hero
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        
        function showSlide(n) {
            slides.forEach(slide => slide.classList.remove('active'));
            currentSlide = (n + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
        }
        
        function nextSlide() {
            showSlide(currentSlide + 1);
        }
        
        // Change slide toutes les 5 secondes
        setInterval(nextSlide, 5000);
        
        // Navigation scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Menu mobile
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navLinks = document.getElementById('navLinks');
        
        if (mobileMenuBtn && navLinks) {
            mobileMenuBtn.addEventListener('click', function() {
                navLinks.classList.toggle('active');
                mobileMenuBtn.innerHTML = navLinks.classList.contains('active') 
                    ? '<i class="fas fa-times"></i>' 
                    : '<i class="fas fa-bars"></i>';
            });
            
            // Fermer le menu au clic sur un lien
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    navLinks.classList.remove('active');
                    mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
                });
            });
        }
        
        // Afficher/masquer le menu mobile selon la taille de l'écran
        function checkScreenSize() {
            if (mobileMenuBtn && navLinks) {
                if (window.innerWidth <= 640) {
                    mobileMenuBtn.style.display = 'block';
                } else {
                    mobileMenuBtn.style.display = 'none';
                    navLinks.classList.remove('active');
                    mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
                }
            }
        }
        
        window.addEventListener('resize', checkScreenSize);
        checkScreenSize();
        
        // Animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 1s ease forwards';
                }
            });
        }, observerOptions);
        
        // Observer les cartes et autres éléments
        document.querySelectorAll('.card, .lang-bubble').forEach(el => {
            el.style.opacity = '0';
            observer.observe(el);
        });
        
        // Tab functionality
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                // Ici, vous pourriez ajouter une logique pour filtrer par région
                const region = this.textContent;
                console.log('Filtrer par région:', region);
            });
        });
        
        // Message de connexion
        function showLoginMessage() {
            alert('Veuillez vous connecter pour lire la suite de ce contenu.');
            return false;
        }
        
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                });
            }, 5000);
        });
        
        // Smooth scroll pour les ancres
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>