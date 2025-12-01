<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BeninHeritage - L'âme de l'Afrique</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* --- VARIABLES & RESET --- */
        :root {
            --primary: #1a4d2e; /* Vert Forêt profond */
            --secondary: #d4a017; /* Or/Ocre */
            --accent: #e0542e; /* Terre cuite */
            --light: #f9f7f2; /* Blanc cassé / Coquille d'oeuf */
            --dark: #2c2c2c;
            --font-head: 'Playfair Display', serif;
            --font-body: 'Poppins', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        a { text-decoration: none; color: inherit; transition: 0.3s; }
        ul { list-style: none; }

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
        nav {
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
            transition: all 0.3s ease;
        }

        nav.scrolled {
            padding: 1rem 5%;
            background: rgba(255, 255, 255, 0.98);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-img {
            height: 40px;
            width: auto;
        }

        .logo {
            font-family: var(--font-head);
            font-size: 1.8rem;
            color: var(--primary);
            font-weight: 900;
            animation: slideInLeft 1s ease;
        }

        .logo span { 
            color: var(--secondary);
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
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

        .btn-cta {
            padding: 0.8rem 2rem;
            background: linear-gradient(135deg, var(--accent), #ff6b4a);
            color: white !important;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(224, 84, 46, 0.3);
            transition: all 0.3s ease;
        }

        .btn-cta:hover { 
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(224, 84, 46, 0.4);
        }

        /* AVATARS PAR DÉFAUT */
        .user-image-default {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: white;
            font-size: 1rem;
            background: var(--accent-color);
        }

        .user-image-default i {
            font-size: 1.2rem;
        }

        .user-menu {
            position: relative;
        }

        .user-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            padding: 1rem 0;
            min-width: 200px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }

        .user-menu:hover .user-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .user-dropdown a {
            display: block;
            padding: 0.8rem 1.5rem;
            color: var(--dark);
            transition: all 0.3s ease;
        }

        .user-dropdown a:hover {
            background: var(--light);
            color: var(--primary);
        }

        .user-dropdown .divider {
            height: 1px;
            background: #eee;
            margin: 0.5rem 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .user-info:hover {
            background: rgba(0,0,0,0.05);
        }

        .user-name {
            font-weight: 600;
            color: var(--primary);
        }

        /* --- HERO SECTION AVEC SLIDER --- */
        .hero-slider {
            height: 100vh;
            position: relative;
            overflow: hidden;
            margin-top: 80px;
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
            color: white;
            z-index: 2;
            width: 90%;
            max-width: 800px;
        }

        .hero-content h1 {
            font-family: var(--font-head);
            font-size: 4.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease 0.5s both;
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            animation: fadeInUp 1s ease 0.8s both;
        }

        .hero-btn {
            animation: fadeInUp 1s ease 1.1s both;
        }

        /* --- SECTIONS GÉNÉRALES --- */
        section {
            padding: 6rem 10%;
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

        .section-title p {
            font-size: 1.1rem;
            color: #666;
            max-width: 600px;
            margin: 2rem auto 0;
        }

        /* --- BACKGROUNDS NUANCÉS POUR CHAQUE SECTION --- */
        #gastronomie {
            background: linear-gradient(135deg, #f8f6f0 0%, #fefefe 100%);
        }

        #contes {
            background: linear-gradient(135deg, #f5f2eb 0%, #faf8f3 100%);
        }

        #regions {
            background: linear-gradient(135deg, #f0ede5 0%, #f7f5f0 100%);
        }

        /* --- GRILLE CONTENU AVEC EFFETS --- */
        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2.5rem;
        }

        .card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
            position: relative;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
        }

        .card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .card:hover::before {
            opacity: 0.1;
        }

        .card-img {
            height: 250px;
            background-size: cover;
            background-position: center;
            position: relative;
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

        .card-body {
            padding: 2rem;
            position: relative;
            z-index: 2;
        }

        .tag {
            font-size: 0.8rem;
            color: var(--accent);
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 1rem;
            display: inline-block;
            padding: 0.3rem 1rem;
            background: rgba(224, 84, 46, 0.1);
            border-radius: 20px;
        }

        .card h3 {
            margin-bottom: 1rem;
            font-family: var(--font-head);
            font-size: 1.4rem;
            color: var(--primary);
        }

        .card p {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            line-height: 1.7;
        }

        .card-link {
            color: var(--primary);
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: gap 0.3s ease;
        }

        .card-link:hover {
            gap: 1rem;
            color: var(--accent);
        }

        .read-more {
            background: var(--primary);
            color: white !important;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-size: 0.9rem;
        }

        .read-more:hover {
            background: var(--accent);
            transform: translateY(-2px);
        }

        /* --- SECTION LANGUES & RÉGIONS --- */
        .regions-section {
            background: linear-gradient(135deg, #e9e5db 0%, #f5f2eb 100%);
            position: relative;
            overflow: hidden;
        }

        .regions-section::before {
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
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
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
            color: white;
            border-color: transparent;
        }

        .tab-btn.active::before, .tab-btn:hover::before {
            left: 0;
        }

        .languages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
        }

        .lang-bubble {
            background: white;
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
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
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
            transition: all 0.3s ease;
        }

        .lang-bubble:hover > * {
            color: white;
        }

        .lang-bubble i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--secondary);
        }

        .lang-bubble:hover i {
            transform: scale(1.2);
            color: white;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 768px) {
            .hero-content h1 { font-size: 2.8rem; }
            .nav-links { display: none; }
            .section-title h2 { font-size: 2.2rem; }
            .languages-grid { grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
            .lang-bubble { width: 150px; height: 150px; }
            .user-name { display: none; }
        }

        @media (max-width: 480px) {
            .hero-content h1 { font-size: 2.2rem; }
            .section-title h2 { font-size: 1.8rem; }
            .languages-grid { grid-template-columns: 1fr; }
            .content-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- MENU HORIZONTAL COMPLET -->
    <nav id="navbar">
        <div class="logo-container">
            <img src="{{ asset('adminlte/img/logoculture__2_-removebg-preview.png') }}" alt="BeninHeritage Logo" class="logo-img">
            <div class="logo">Benin<span>Heritage</span></div>
        </div>
        <div class="nav-links">
            <a href="#gastronomie">Gastronomie</a>
            <a href="#contes">Contes & Légendes</a>
            <a href="#regions">Régions</a>
        </div>
        
        <!-- Affichage conditionnel selon l'état de connexion -->
        @auth
            <div class="user-menu">
                <div class="user-info">
                    @php
                        $user = Auth::user();
                        $sexe = strtolower($user->sexe ?? '');
                        
                        if ($sexe === 'homme') {
                            $avatarIcon = 'bi-person';
                        } elseif ($sexe === 'femme') {
                            $avatarIcon = 'bi-person-fill';
                        } else {
                            $avatarIcon = 'bi-person';
                        }
                        
                        $hasPhoto = false;
                        $photoUrl = null;
                        
                        if ($user->photo && file_exists(storage_path('app/public/' . $user->photo))) {
                            $hasPhoto = true;
                            $photoUrl = asset('storage/' . $user->photo);
                        }
                    @endphp

                    @if($hasPhoto)
                        <img src="{{ $photoUrl }}" class="user-image rounded-circle shadow" alt="Photo de profil" style="width: 40px; height: 40px; object-fit: cover;">
                    @else
                        <div class="user-image-default">
                            <i class="{{ $avatarIcon }}"></i>
                        </div>
                    @endif
                    <span class="user-name">{{ $user->prenom ?? 'Utilisateur' }}</span>
                </div>
                <div class="user-dropdown">
                    <a href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Modifier le profil</a>
                    <a href="{{ route('contenus.create') }}"><i class="bi bi-plus-circle me-2"></i>Créer un contenu</a>
                    <div class="divider"></div>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" style="background: none; border: none; width: 100%; text-align: left; padding: 0.8rem 1.5rem; color: var(--dark); cursor: pointer; transition: all 0.3s ease;">
                            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        @else
            <a href="/login" class="btn-cta">Explorer</a>
        @endauth
    </nav>

    <!-- Hero Section avec Slider -->
    <div class="hero-slider">
        <div class="slide active" style="background-image: url('{{ asset('adminlte/img/kwabo.png') }}')"></div>
        <div class="slide" style="background-image: url('{{ asset('adminlte/img/amazone.jpeg') }}')"></div>
        <div class="slide" style="background-image: url('{{ asset('adminlte/img/Ketou-guelede-tourisme.webp') }}')"></div>
        <div class="slide" style="background-image: url('{{ asset('adminlte/img/man-tindjan.webp') }}')"></div>
        
        <div class="hero-content">
            <h1>L'Héritage du Bénin</h1>
            <p>Plongez au cœur du berceau du Vaudou, découvrez une gastronomie riche et vibrez au rythme de nos traditions ancestrales.</p>
            @guest
                <a href="/login" class="btn-cta hero-btn" style="background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); border: 2px solid white;">Commencer le voyage</a>
            @endguest
        </div>
    </div>

    <!-- Section Gastronomie -->
    <section id="gastronomie">
        <div class="section-title">
            <h2>Saveurs & Culture</h2>
            <p>Découvrez les dernières recettes partagées par notre communauté</p>
        </div>

        <div class="content-grid">
            @forelse($gastronomie_contenus as $contenu)
            <div class="card">
                @php
                    $mediaUrl = null;
                    // Récupérer le premier média associé au contenu
                    if ($contenu->media && $contenu->media->isNotEmpty()) {
                        $firstMedia = $contenu->media->first();
                        $mediaUrl = asset('storage/' . $firstMedia->chemin);
                    } else {
                        // Image par défaut si aucun média n'est associé
                        $mediaUrl = asset('adminlte/img/default-food.jpg');
                    }
                @endphp
                <div class="card-img" style="background-image: url('{{ $mediaUrl }}')">
                    <div class="card-overlay"></div>
                </div>
                <div class="card-body">
                    <span class="tag">{{ $contenu->type->nom ?? 'Recette' }}</span>
                    <h3>{{ $contenu->titre }}</h3>
                    <p>{{ Str::limit($contenu->description, 120) }}</p>
                    @auth
                        <a href="{{ route('contenus.show', $contenu->id) }}" class="card-link read-more">Lire la suite</a>
                    @else
                        <a href="/login" class="card-link read-more" onclick="showLoginMessage()">Lire la suite</a>
                    @endauth
                </div>
            </div>
            @empty
            <div class="no-content">
                <p>Aucune recette disponible pour le moment.</p>
            </div>
            @endforelse
        </div>
    </section>

    <!-- Section Contes & Légendes -->
    <section id="contes">
        <div class="section-title">
            <h2>Contes & Légendes</h2>
            <p>Découvrez les dernières histoires partagées par notre communauté</p>
        </div>

        <div class="content-grid">
            @forelse($contes_contenus as $contenu)
            <div class="card">
                @php
                    $mediaUrl = null;
                    // Récupérer le premier média associé au contenu
                    if ($contenu->media && $contenu->media->isNotEmpty()) {
                        $firstMedia = $contenu->media->first();
                        $mediaUrl = asset('storage/' . $firstMedia->chemin);
                    } else {
                        // Image par défaut si aucun média n'est associé
                        $mediaUrl = asset('adminlte/img/default-story.jpg');
                    }
                @endphp
                <div class="card-img" style="background-image: url('{{ $mediaUrl }}')">
                    <div class="card-overlay"></div>
                </div>
                <div class="card-body">
                    <span class="tag">{{ $contenu->type->nom ?? 'Conte' }}</span>
                    <h3>{{ $contenu->titre }}</h3>
                    <p>{{ Str::limit($contenu->description, 120) }}</p>
                    @auth
                        <a href="{{ route('contenus.show', $contenu->id) }}" class="card-link read-more">Lire la suite</a>
                    @else
                        <a href="/login" class="card-link read-more" onclick="showLoginMessage()">Lire la suite</a>
                    @endauth
                </div>
            </div>
            @empty
            <div class="no-content">
                <p>Aucun conte disponible pour le moment.</p>
            </div>
            @endforelse
        </div>
    </section>

    <!-- Section Régions & Langues -->
    <section id="regions" class="regions-section">
        <div class="section-title">
            <h2>Régions & Langues</h2>
            <p>Découvrez la mosaïque culturelle et linguistique qui fait la richesse du Bénin</p>
        </div>

        <div class="region-tabs">
            <button class="tab-btn active">Littoral & Sud</button>
            <button class="tab-btn">Centre (Collines)</button>
            <button class="tab-btn">Nord (Atacora/Borgou)</button>
        </div>

        <div class="languages-grid">
            @foreach($langues as $langue)
            <div class="lang-bubble">
                <i class="fas fa-comments"></i>
                <h4>{{ $langue->nom }}</h4>
                <small>{{ $langue->region->nom_region ?? 'Bénin' }}</small>
            </div>
            @endforeach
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
            });
        });

        // Message de connexion
        function showLoginMessage() {
            alert('Veuillez vous connecter pour lire la suite de ce contenu.');
            return false;
        }
    </script>
</body>
</html>