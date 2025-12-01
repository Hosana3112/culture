<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $contenu->titre }} - BeninHeritage</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* --- VARIABLES & RESET --- */
        :root {
            --primary: #1a4d2e;
            --secondary: #d4a017;
            --accent: #e0542e;
            --light: #f9f7f2;
            --dark: #2c2c2c;
            --font-head: 'Playfair Display', serif;
            --font-body: 'Poppins', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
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
            font-size: 2rem;
            color: var(--primary);
            font-weight: 900;
        }

        .logo span { 
            color: var(--secondary);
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
            text-decoration: none;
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
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-cta:hover { 
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(224, 84, 46, 0.4);
        }

        /* MENU UTILISATEUR */
        .user-menu {
            position: relative;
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

        .user-image-default {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: white;
            font-size: 1rem;
            background: var(--accent);
        }

        .user-name {
            font-weight: 600;
            color: var(--primary);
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
            z-index: 1001;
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
            text-decoration: none;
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

        /* --- CONTENU PRINCIPAL --- */
        .content-container {
            max-width: 1200px;
            margin: 8rem auto 2rem;
            padding: 0 2rem;
        }

        .content-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .content-header h1 {
            font-family: var(--font-head);
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .content-meta {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666;
            background: #f8f9fa;
            padding: 0.5rem 1rem;
            border-radius: 25px;
        }

        /* --- GALLERIE MÉDIAS --- */
        .media-gallery {
            margin-bottom: 3rem;
        }

        .main-media {
            width: 100%;
            height: 500px;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 1rem;
            position: relative;
        }

        .main-media img,
        .main-media video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .media-thumbnails {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 1rem;
        }

        .thumbnail {
            height: 80px;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 3px solid transparent;
        }

        .thumbnail:hover,
        .thumbnail.active {
            transform: scale(1.05);
            border-color: var(--secondary);
        }

        .thumbnail img,
        .thumbnail video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* --- CORPS DU CONTENU --- */
        .content-body {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 3rem;
        }

        .content-body p {
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
        }

        .content-body h2,
        .content-body h3 {
            font-family: var(--font-head);
            color: var(--primary);
            margin: 2rem 0 1rem;
        }

        .content-body ul,
        .content-body ol {
            margin: 1rem 0 1rem 2rem;
            color: #555;
        }

        .content-body li {
            margin-bottom: 0.5rem;
        }

        /* --- SYSTÈME DE NOTES --- */
        .rating-section {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 3rem;
            text-align: center;
        }

        .rating-section h3 {
            font-family: var(--font-head);
            color: var(--primary);
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .average-rating {
            font-size: 3rem;
            font-weight: bold;
            color: var(--secondary);
            margin-bottom: 1rem;
        }

        .stars {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .star {
            font-size: 2rem;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .star.active {
            color: var(--secondary);
        }

        .star.hover {
            color: var(--secondary);
        }

        .star:hover {
            color: var(--secondary);
        }

        .rating-count {
            color: #666;
            font-size: 0.9rem;
        }

        .user-rating {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #eee;
        }

        .user-rating h4 {
            margin-bottom: 1rem;
            color: var(--primary);
            font-size: 1.2rem;
        }

        /* --- SECTION COMMENTAIRES --- */
        .comments-section {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .comments-section h3 {
            font-family: var(--font-head);
            color: var(--primary);
            margin-bottom: 2rem;
            font-size: 2rem;
        }

        .comment-form {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 3rem;
        }

        .comment-form h4 {
            margin-bottom: 1rem;
            color: var(--primary);
            font-size: 1.3rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark);
        }

        .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-family: var(--font-body);
            font-size: 1rem;
            transition: border-color 0.3s ease;
            resize: vertical;
            min-height: 120px;
        }

        .form-group textarea:focus {
            outline: none;
            border-color: var(--secondary);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--accent), #ff6b4a);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(224, 84, 46, 0.3);
        }

        .btn-submit:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* --- LISTE DES COMMENTAIRES --- */
        .comments-list {
            max-height: 600px;
            overflow-y: auto;
            padding-right: 1rem;
        }

        .comment-item {
            padding: 2rem;
            border-bottom: 1px solid #eee;
            background: #f8f9fa;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .comment-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .comment-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .comment-author {
            font-weight: 600;
            color: var(--primary);
            font-size: 1.1rem;
        }

        .comment-date {
            color: #666;
            font-size: 0.9rem;
        }

        .comment-rating {
            display: flex;
            gap: 0.2rem;
        }

        .comment-rating .star {
            font-size: 1rem;
            color: var(--secondary);
        }

        .comment-text {
            color: #555;
            line-height: 1.6;
            font-size: 1rem;
        }

        /* --- MESSAGES D'ALERTE --- */
        .alert {
            padding: 1rem 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            font-weight: 500;
            border-left: 4px solid;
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

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border-left-color: #17a2b8;
        }

        /* --- ACTIONS DU CONTENU --- */
        .content-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #eee;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 0.8rem 1.5rem;
            border: 2px solid var(--primary);
            border-radius: 25px;
            background: transparent;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .action-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .action-btn.delete {
            border-color: var(--accent);
            color: var(--accent);
        }

        .action-btn.delete:hover {
            background: var(--accent);
            color: white;
        }

        /* --- BADGE AUTEUR --- */
        .author-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 768px) {
            .content-container {
                margin-top: 6rem;
                padding: 0 1rem;
            }

            .content-header h1 {
                font-size: 2.2rem;
            }
            
            .main-media {
                height: 300px;
            }
            
            .content-body {
                padding: 2rem;
            }
            
            .comments-section {
                padding: 2rem;
            }
            
            .content-meta {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-links {
                gap: 1.5rem;
            }

            .user-name {
                display: none;
            }

            .content-actions {
                flex-direction: column;
                align-items: center;
            }

            .action-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .content-header h1 {
                font-size: 1.8rem;
            }
            
            .nav-links {
                display: none;
            }

            .media-thumbnails {
                grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
            }

            .thumbnail {
                height: 60px;
            }
        }
    </style>
</head>
<body>

    <!-- MENU HORIZONTAL COMPLET -->
    <nav id="navbar">
        <div class="logo-container">
            <img src="{{ asset('adminlte/img/logoculture__2_-removebg-preview.png') }}" alt="BeninHeritage Logo" class="logo-img">
            <a href="{{ url('/') }}" class="logo">Benin<span>Heritage</span></a>
        </div>
        <div class="nav-links">
            <a href="{{ url('/#gastronomie') }}">Gastronomie</a>
            <a href="{{ url('/#contes') }}">Contes & Légendes</a>
            <a href="{{ url('/#regions') }}">Régions</a>
            @auth
                <a href="{{ route('contenus.create') }}" class="btn-cta">
                    <i class="fas fa-plus"></i> Créer un contenu
                </a>
            @endauth
        </div>
        
        <!-- Menu utilisateur -->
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

    <!-- CONTENU PRINCIPAL -->
    <div class="content-container">
        
        <!-- Messages de session -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- En-tête du contenu -->
        <div class="content-header">
            <h1 id="content-title">{{ $contenu->titre }}</h1>
            <div class="content-meta">
                <div class="meta-item">
                    <i class="fas fa-tag"></i>
                    <span id="content-category">{{ $contenu->type->nom ?? 'Non catégorisé' }}</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <span id="content-duration">{{ $contenu->duree_lecture ?? 'Lecture' }}</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-user"></i>
                    <span id="content-author">
                        {{ $contenu->user->prenom ?? 'Auteur' }}
                        @if(Auth::check() && Auth::id() === $contenu->user_id)
                            <span class="author-badge">
                                <i class="fas fa-crown"></i> Vous
                            </span>
                        @endif
                    </span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-calendar"></i>
                    <span id="content-date">{{ $contenu->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Gallerie des médias -->
        @if($contenu->media && $contenu->media->isNotEmpty())
        <div class="media-gallery">
            <div class="main-media" id="main-media">
                @php
                    $firstMedia = $contenu->media->first();
                @endphp
                @if($firstMedia->estImage())
                    <img src="{{ asset('storage/' . $firstMedia->chemin) }}" alt="{{ $contenu->titre }}" id="main-media-display">
                @else
                    <video controls id="main-media-display">
                        <source src="{{ asset('storage/' . $firstMedia->chemin) }}" type="{{ $firstMedia->type_fichier }}">
                        Votre navigateur ne supporte pas la lecture vidéo.
                    </video>
                @endif
            </div>

            @if($contenu->media->count() > 1)
            <div class="media-thumbnails">
                @foreach($contenu->media as $index => $media)
                <div class="thumbnail {{ $index === 0 ? 'active' : '' }}" onclick="changeMainMedia('{{ asset('storage/' . $media->chemin) }}', '{{ $media->estImage() ? 'image' : 'video' }}', this)">
                    @if($media->estImage())
                        <img src="{{ asset('storage/' . $media->chemin) }}" alt="Thumbnail {{ $index + 1 }}">
                    @else
                        <video>
                            <source src="{{ asset('storage/' . $media->chemin) }}" type="{{ $media->type_fichier }}">
                        </video>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endif

        <!-- Corps du contenu -->
        <div class="content-body">
            <div id="content-description">
                {!! nl2br(e($contenu->description)) !!}
            </div>

            <!-- Actions du contenu - SEULEMENT POUR L'AUTEUR -->
            <div class="content-actions">
                <!-- Bouton Retour - TOUJOURS VISIBLE -->
                <a href="{{ url('/') }}" class="action-btn">
                    <i class="fas fa-arrow-left"></i> Retour à l'accueil
                </a>

                <!-- Boutons Modifier et Supprimer - UNIQUEMENT POUR L'AUTEUR -->
                @auth
                    @if(Auth::id() === $contenu->user_id)
                        <a href="{{ route('contenus.edit', $contenu->id) }}" class="action-btn">
                            <i class="fas fa-edit"></i> Modifier le contenu
                        </a>
                        
                        <form action="{{ route('contenus.destroy', $contenu->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn delete" 
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce contenu ? Cette action est irréversible.')">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </form>
                    @endif
                @endauth

                <!-- Bouton Partager - TOUJOURS VISIBLE -->
                <button class="action-btn" onclick="shareContent()">
                    <i class="fas fa-share"></i> Partager
                </button>
            </div>
        </div>

        <!-- SYSTÈME DE NOTES -->
        <div class="rating-section">
            <h3>Notes et Appréciations</h3>
            <div class="average-rating" id="average-rating">{{ number_format($noteMoyenne, 1) }}</div>
            <div class="stars" id="average-stars">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= floor($noteMoyenne))
                        <i class="fas fa-star star active"></i>
                    @elseif($i - 0.5 <= $noteMoyenne)
                        <i class="fas fa-star-half-alt star active"></i>
                    @else
                        <i class="far fa-star star"></i>
                    @endif
                @endfor
            </div>
            <div class="rating-count" id="rating-count">Basé sur {{ $nombreNotes }} évaluation(s)</div>

            @auth
            <div class="user-rating">
                <h4>Donnez votre avis</h4>
                <div class="stars" id="user-rating-stars">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="far fa-star star" data-rating="{{ $i }}"></i>
                    @endfor
                </div>
            </div>
            @endauth
        </div>

        <!-- SECTION COMMENTAIRES -->
        <div class="comments-section">
            <h3>Commentaires ({{ $commentaires->count() }})</h3>

            @auth
            <!-- Formulaire d'ajout de commentaire -->
            <div class="comment-form">
                <h4>Ajouter un commentaire</h4>
                <form id="comment-form" action="{{ route('commentaires.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="contenu_id" value="{{ $contenu->id }}">
                    <input type="hidden" name="note" id="user-note" value="0">
                    
                    <div class="form-group">
                        <label for="user-comment">Votre commentaire *</label>
                        <textarea id="user-comment" name="commentaire" required 
                                  placeholder="Partagez votre avis sur ce contenu..."></textarea>
                    </div>
                    <button type="submit" class="btn-submit" id="submit-comment">
                        <i class="fas fa-paper-plane"></i> Publier le commentaire
                    </button>
                </form>
            </div>
            @else
            <div class="alert alert-info">
                <a href="/login" style="color: var(--primary); font-weight: 600;">Connectez-vous</a> pour ajouter un commentaire et noter ce contenu.
            </div>
            @endauth

            <!-- Liste des commentaires -->
            <div class="comments-list" id="comments-list">
                @forelse($commentaires as $commentaire)
                <div class="comment-item">
                    <div class="comment-header">
                        <div>
                            <div class="comment-author">
                                {{ $commentaire->user->prenom ?? 'Utilisateur' }}
                                @if($commentaire->user_id === $contenu->user_id)
                                    <span class="author-badge" style="background: var(--primary); font-size: 0.8rem; padding: 0.2rem 0.6rem;">
                                        <i class="fas fa-crown"></i> Auteur
                                    </span>
                                @endif
                            </div>
                            <div class="comment-date">{{ $commentaire->created_at->format('d F Y à H:i') }}</div>
                        </div>
                        <div class="comment-rating">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $commentaire->note)
                                    <i class="fas fa-star star"></i>
                                @else
                                    <i class="far fa-star star"></i>
                                @endif
                            @endfor
                        </div>
                    </div>
                    <div class="comment-text">
                        {{ $commentaire->commentaire }}
                    </div>
                </div>
                @empty
                <div class="comment-item">
                    <div class="comment-text" style="text-align: center; color: #666; font-style: italic;">
                        Aucun commentaire pour le moment. Soyez le premier à commenter !
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        // Effet de scroll sur la navigation
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Changement de média principal
        function changeMainMedia(mediaUrl, mediaType, element) {
            const mainMedia = document.getElementById('main-media-display');
            const mainMediaContainer = document.getElementById('main-media');
            
            // Mettre à jour les thumbnails actifs
            document.querySelectorAll('.thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            element.classList.add('active');
            
            if (mediaType === 'image') {
                mainMediaContainer.innerHTML = `<img src="${mediaUrl}" alt="Media principal" id="main-media-display">`;
            } else {
                mainMediaContainer.innerHTML = `
                    <video controls id="main-media-display">
                        <source src="${mediaUrl}" type="video/mp4">
                        Votre navigateur ne supporte pas la lecture vidéo.
                    </video>
                `;
            }
        }

        // Gestion de la notation utilisateur
        document.addEventListener('DOMContentLoaded', function() {
            const userStars = document.querySelectorAll('#user-rating-stars .star');
            const userNoteInput = document.getElementById('user-note');
            let userRating = 0;

            if (userStars.length > 0) {
                userStars.forEach(star => {
                    star.addEventListener('click', function() {
                        const rating = parseInt(this.getAttribute('data-rating'));
                        userRating = rating;
                        userNoteInput.value = rating;
                        
                        userStars.forEach((s, index) => {
                            if (index < rating) {
                                s.classList.remove('far');
                                s.classList.add('fas');
                            } else {
                                s.classList.remove('fas');
                                s.classList.add('far');
                            }
                        });
                    });

                    star.addEventListener('mouseover', function() {
                        const rating = parseInt(this.getAttribute('data-rating'));
                        userStars.forEach((s, index) => {
                            if (index < rating) {
                                s.classList.add('hover');
                            } else {
                                s.classList.remove('hover');
                            }
                        });
                    });

                    star.addEventListener('mouseout', function() {
                        userStars.forEach((s, index) => {
                            s.classList.remove('hover');
                            if (index < userRating) {
                                s.classList.remove('far');
                                s.classList.add('fas');
                            } else {
                                s.classList.remove('fas');
                                s.classList.add('far');
                            }
                        });
                    });
                });
            }

            // Gestion du formulaire de commentaire avec AJAX
            const commentForm = document.getElementById('comment-form');
            if (commentForm) {
                commentForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const submitBtn = document.getElementById('submit-comment');
                    const formData = new FormData(this);
                    
                    if (userRating === 0) {
                        alert('Veuillez donner une note avant de publier votre commentaire.');
                        return;
                    }

                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Publication...';

                    fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Ajouter le nouveau commentaire à la liste
                            addNewComment(data.commentaire);
                            
                            // Mettre à jour les notes moyennes
                            document.getElementById('average-rating').textContent = data.noteMoyenne;
                            document.getElementById('rating-count').textContent = 'Basé sur ' + data.nombreNotes + ' évaluation(s)';
                            
                            // Mettre à jour les étoiles moyennes
                            updateAverageStars(data.noteMoyenne);
                            
                            // Réinitialiser le formulaire
                            commentForm.reset();
                            userRating = 0;
                            userNoteInput.value = 0;
                            userStars.forEach(star => {
                                star.classList.remove('fas');
                                star.classList.add('far');
                            });
                            
                            // Afficher message de succès
                            showAlert('Votre commentaire a été publié avec succès!', 'success');
                        } else {
                            showAlert('Erreur lors de la publication du commentaire.', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('Erreur lors de la publication du commentaire.', 'error');
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Publier le commentaire';
                    });
                });
            }

            function addNewComment(commentData) {
                const commentsList = document.getElementById('comments-list');
                const newComment = document.createElement('div');
                newComment.className = 'comment-item';
                
                let starsHTML = '';
                for (let i = 1; i <= 5; i++) {
                    if (i <= commentData.note) {
                        starsHTML += '<i class="fas fa-star star"></i>';
                    } else {
                        starsHTML += '<i class="far fa-star star"></i>';
                    }
                }

                // Vérifier si l'utilisateur est l'auteur du contenu
                const isAuthor = {{ Auth::id() }} === {{ $contenu->user_id }};
                const authorBadge = isAuthor ? 
                    '<span class="author-badge" style="background: var(--primary); font-size: 0.8rem; padding: 0.2rem 0.6rem;"><i class="fas fa-crown"></i> Auteur</span>' : 
                    '';

                newComment.innerHTML = `
                    <div class="comment-header">
                        <div>
                            <div class="comment-author">
                                ${commentData.user_name}
                                ${authorBadge}
                            </div>
                            <div class="comment-date">${new Date(commentData.created_at).toLocaleDateString('fr-FR', { 
                                day: 'numeric', 
                                month: 'long', 
                                year: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            })}</div>
                        </div>
                        <div class="comment-rating">
                            ${starsHTML}
                        </div>
                    </div>
                    <div class="comment-text">${commentData.commentaire}</div>
                `;

                // Ajouter en haut de la liste
                const firstComment = commentsList.firstChild;
                if (firstComment && firstComment.classList.contains('comment-item')) {
                    commentsList.insertBefore(newComment, firstComment);
                } else {
                    commentsList.appendChild(newComment);
                }
                
                // Mettre à jour le compteur de commentaires
                const commentTitle = document.querySelector('.comments-section h3');
                const currentCount = parseInt(commentTitle.textContent.match(/\d+/)[0]) || 0;
                commentTitle.textContent = `Commentaires (${currentCount + 1})`;

                // Supprimer le message "Aucun commentaire" s'il existe
                const emptyMessage = commentsList.querySelector('.comment-text[style*="italic"]');
                if (emptyMessage) {
                    emptyMessage.closest('.comment-item').remove();
                }
            }

            function updateAverageStars(averageRating) {
                const averageStars = document.getElementById('average-stars');
                averageStars.innerHTML = '';
                
                for (let i = 1; i <= 5; i++) {
                    const star = document.createElement('i');
                    if (i <= Math.floor(averageRating)) {
                        star.className = 'fas fa-star star active';
                    } else if (i - 0.5 <= averageRating) {
                        star.className = 'fas fa-star-half-alt star active';
                    } else {
                        star.className = 'far fa-star star';
                    }
                    averageStars.appendChild(star);
                }
            }

            function showAlert(message, type) {
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert alert-${type}`;
                alertDiv.textContent = message;
                
                const contentContainer = document.querySelector('.content-container');
                contentContainer.insertBefore(alertDiv, contentContainer.firstChild);
                
                setTimeout(() => {
                    alertDiv.remove();
                }, 5000);
            }
        });

        // Fonction de partage
        function shareContent() {
            if (navigator.share) {
                navigator.share({
                    title: '{{ $contenu->titre }}',
                    text: 'Découvrez ce contenu sur BeninHeritage',
                    url: window.location.href
                })
                .then(() => console.log('Contenu partagé avec succès'))
                .catch((error) => console.log('Erreur de partage:', error));
            } else {
                // Fallback pour les navigateurs qui ne supportent pas l'API de partage
                navigator.clipboard.writeText(window.location.href)
                    .then(() => alert('Lien copié dans le presse-papier !'))
                    .catch(() => {
                        // Fallback ultime
                        const tempInput = document.createElement('input');
                        tempInput.value = window.location.href;
                        document.body.appendChild(tempInput);
                        tempInput.select();
                        document.execCommand('copy');
                        document.body.removeChild(tempInput);
                        alert('Lien copié dans le presse-papier !');
                    });
            }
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
    </script>
</body>
</html>