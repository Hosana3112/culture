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
        /* ==========================================================================
           VARIABLES & RESET
           ========================================================================== */
        :root {
            --primary: #1a4d2e;
            --primary-light: #2c7744;
            --secondary: #d4a017;
            --accent: #e0542e;
            --light: #f9f7f2;
            --light-gray: #f5f5f5;
            --dark: #2c2c2c;
            --gray: #666;
            --white: #ffffff;
            --shadow: 0 8px 25px rgba(0,0,0,0.08);
            --shadow-hover: 0 15px 35px rgba(0,0,0,0.12);
            --shadow-card: 0 5px 15px rgba(0,0,0,0.05);
            --radius-sm: 10px;
            --radius-md: 15px;
            --radius-lg: 20px;
            --radius-xl: 30px;
            --radius-round: 50px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-slow: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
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
            scroll-padding-top: 80px;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
            padding-top: 80px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        a { 
            text-decoration: none; 
            color: inherit; 
            transition: var(--transition); 
        }
        
        ul, ol { list-style: none; }
        img { max-width: 100%; height: auto; display: block; }
        button { 
            cursor: pointer; 
            border: none; 
            background: none; 
            font-family: inherit;
            font-size: inherit;
            color: inherit;
        }

        /* ==========================================================================
           TYPOGRAPHY
           ========================================================================== */
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-head);
            font-weight: 700;
            line-height: 1.2;
            color: var(--dark);
            margin-bottom: 1rem;
        }

        h1 { font-size: 3.5rem; }
        h2 { font-size: 2.5rem; }
        h3 { font-size: 1.8rem; }
        h4 { font-size: 1.4rem; }

        p {
            margin-bottom: 1rem;
            color: var(--gray);
        }

        .text-lead {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--gray);
        }

        .text-small {
            font-size: 0.9rem;
            color: var(--gray);
        }

        /* ==========================================================================
           LAYOUT & CONTAINERS
           ========================================================================== */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .section {
            padding: 5rem 0;
            position: relative;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, var(--secondary), var(--accent));
            border-radius: 2px;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
        }

        /* ==========================================================================
           BUTTONS
           ========================================================================== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.7rem 1.8rem;
            border-radius: var(--radius-round);
            font-weight: 600;
            font-size: 0.95rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            white-space: nowrap;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        .btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255,255,255,0.2), 
                transparent
            );
            transition: left 0.6s ease;
        }

        .btn:hover::after {
            left: 100%;
        }

        /* Primary Button (Vert) */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: var(--white);
            box-shadow: 0 4px 15px rgba(26, 77, 46, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(26, 77, 46, 0.3);
        }

        /* Secondary Button (Or) */
        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary), #e6b400);
            color: var(--dark);
            box-shadow: 0 4px 15px rgba(212, 160, 23, 0.2);
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(212, 160, 23, 0.3);
        }

        /* Outline Button */
        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
        }

        /* Small Button */
        .btn-sm {
            padding: 0.5rem 1.2rem;
            font-size: 0.85rem;
        }

        /* Large Button */
        .btn-lg {
            padding: 0.9rem 2.2rem;
            font-size: 1.1rem;
        }

        /* ==========================================================================
           NAVIGATION
           ========================================================================== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            z-index: 1000;
            padding: 1rem 5%;
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
            border-bottom: 1px solid rgba(212, 160, 23, 0.1);
            transition: var(--transition);
        }

        .navbar.scrolled {
            padding: 0.8rem 5%;
            background: rgba(255, 255, 255, 0.99);
            box-shadow: 0 5px 30px rgba(0,0,0,0.08);
        }

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-family: var(--font-head);
            font-weight: 900;
            font-size: 1.8rem;
            color: var(--primary);
        }

        .logo-img {
            height: 40px;
            width: auto;
            transition: var(--transition);
        }

        .logo:hover .logo-img {
            transform: rotate(-5deg) scale(1.05);
        }

        .logo span {
            color: var(--secondary);
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin: 0;
            padding: 0;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            font-weight: 500;
            font-size: 0.95rem;
            color: var(--dark);
            padding: 0.5rem 0;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link:hover {
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* ==========================================================================
           USER MENU
           ========================================================================== */
        .user-menu {
            position: relative;
        }

        .user-trigger {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.5rem 0.8rem;
            border-radius: var(--radius-round);
            background: rgba(26, 77, 46, 0.05);
            border: 1px solid transparent;
            transition: var(--transition);
            cursor: pointer;
        }

        .user-trigger:hover {
            background: rgba(26, 77, 46, 0.1);
            border-color: rgba(26, 77, 46, 0.2);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1rem;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--primary);
        }

        .user-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            min-width: 200px;
            background: var(--white);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-hover);
            padding: 0.5rem 0;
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

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem 1.2rem;
            color: var(--dark);
            transition: var(--transition);
        }

        .dropdown-item:hover {
            background: rgba(26, 77, 46, 0.05);
            color: var(--primary);
            padding-left: 1.5rem;
        }

        .dropdown-divider {
            height: 1px;
            background: rgba(0,0,0,0.1);
            margin: 0.5rem 0;
        }

        /* ==========================================================================
           HERO SECTION
           ========================================================================== */
        .hero {
            position: relative;
            height: calc(100vh - 80px);
            min-height: 600px;
            overflow: hidden;
            background: linear-gradient(45deg, rgba(26, 77, 46, 0.9), rgba(44, 119, 68, 0.7));
        }

        .hero-slider {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .hero-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1.2s ease;
            transform: scale(1.05);
        }

        .hero-slide.active {
            opacity: 1;
            transform: scale(1);
        }

        .hero-slide::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, 
                rgba(26, 77, 46, 0.7), 
                rgba(212, 160, 23, 0.4)
            );
        }

        .hero-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: var(--white);
            padding: 0 20px;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero-title {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
            line-height: 1.1;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 2.5rem;
            opacity: 0.9;
            line-height: 1.6;
            max-width: 600px;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        /* ==========================================================================
           CARDS
           ========================================================================== */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .card {
            background: var(--white);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-card);
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .card-media {
            position: relative;
            height: 200px;
            overflow: hidden;
            background: linear-gradient(45deg, var(--light-gray), #e8e8e8);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .media-loading {
            color: var(--secondary);
            font-size: 2rem;
            animation: pulse 1.5s infinite;
        }

        .card-media-content {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition-slow);
        }

        .card:hover .card-media-content {
            transform: scale(1.05);
        }

        .media-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .media-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, 
                transparent, 
                rgba(0,0,0,0.3)
            );
            opacity: 0;
            transition: var(--transition);
            display: flex;
            align-items: flex-end;
            padding: 1.5rem;
        }

        .card:hover .card-overlay {
            opacity: 1;
        }

        .card-tag {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: rgba(224, 84, 46, 0.1);
            color: var(--accent);
            border-radius: var(--radius-round);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-body {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-title {
            font-size: 1.3rem;
            margin-bottom: 0.8rem;
            color: var(--primary);
        }

        .card-text {
            color: var(--gray);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            flex-grow: 1;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(0,0,0,0.08);
        }

        .card-author {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: var(--gray);
        }

        .card-author i {
            color: var(--accent);
        }

        /* ==========================================================================
           LANGUAGES SECTION
           ========================================================================== */
        .languages-section {
            background: var(--light-gray);
        }

        .region-tabs {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 0.8rem 2rem;
            border: 2px solid var(--primary);
            border-radius: var(--radius-round);
            background: transparent;
            color: var(--primary);
            font-weight: 600;
            transition: var(--transition);
        }

        .tab-btn.active,
        .tab-btn:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
        }

        .languages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 2rem;
        }

        .language-card {
            background: var(--white);
            padding: 2rem 1.5rem;
            border-radius: var(--radius-lg);
            text-align: center;
            box-shadow: var(--shadow-card);
            transition: var(--transition);
            border: 2px solid transparent;
        }

        .language-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
            border-color: var(--secondary);
        }

        .language-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .language-name {
            font-weight: 600;
            margin-bottom: 0.3rem;
            color: var(--dark);
        }

        .language-region {
            font-size: 0.85rem;
            color: var(--gray);
        }

        /* ==========================================================================
           EMPTY STATES
           ========================================================================== */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--white);
            border-radius: var(--radius-lg);
            border: 2px dashed rgba(26, 77, 46, 0.2);
        }

        .empty-icon {
            font-size: 3.5rem;
            color: var(--secondary);
            margin-bottom: 1.5rem;
            opacity: 0.6;
        }

        .empty-title {
            font-size: 1.5rem;
            margin-bottom: 0.8rem;
            color: var(--primary);
        }

        .empty-text {
            font-size: 1rem;
            color: var(--gray);
            margin-bottom: 2rem;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ==========================================================================
           ALERTS
           ========================================================================== */
        .alert {
            position: fixed;
            top: 100px;
            left: 50%;
            transform: translateX(-50%) translateY(-20px);
            padding: 1rem 1.5rem;
            border-radius: var(--radius-md);
            font-weight: 500;
            max-width: 500px;
            width: 90%;
            z-index: 9999;
            animation: slideDown 0.3s ease forwards;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            backdrop-filter: blur(10px);
            border-left: 4px solid;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            color: #155724;
            border-left-color: #28a745;
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.1);
            color: #721c24;
            border-left-color: #dc3545;
        }

        /* ==========================================================================
           MOBILE MENU
           ========================================================================== */
        .mobile-menu-btn {
            display: none;
            flex-direction: column;
            justify-content: space-between;
            width: 30px;
            height: 20px;
            background: transparent;
            padding: 0;
        }

        .mobile-menu-btn span {
            width: 100%;
            height: 2px;
            background: var(--primary);
            transition: var(--transition);
        }

        .mobile-menu-btn.active span:nth-child(1) {
            transform: rotate(45deg) translate(6px, 6px);
        }

        .mobile-menu-btn.active span:nth-child(2) {
            opacity: 0;
        }

        .mobile-menu-btn.active span:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }

        /* ==========================================================================
           ANIMATIONS
           ========================================================================== */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.6; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.1); }
        }

        /* ==========================================================================
           UTILITY CLASSES
           ========================================================================== */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .mb-1 { margin-bottom: 0.5rem; }
        .mb-2 { margin-bottom: 1rem; }
        .mb-3 { margin-bottom: 1.5rem; }
        .mb-4 { margin-bottom: 2rem; }
        .mt-1 { margin-top: 0.5rem; }
        .mt-2 { margin-top: 1rem; }
        .mt-3 { margin-top: 1.5rem; }
        .mt-4 { margin-top: 2rem; }
        .d-flex { display: flex; }
        .align-center { align-items: center; }
        .justify-center { justify-content: center; }
        .justify-between { justify-content: space-between; }
        .w-100 { width: 100%; }

        /* ==========================================================================
           RESPONSIVE DESIGN
           ========================================================================== */
        @media (max-width: 1024px) {
            h1 { font-size: 3rem; }
            h2 { font-size: 2.2rem; }
            .hero-title { font-size: 3rem; }
            .cards-grid { grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
            .languages-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 768px) {
            .navbar { padding: 0.8rem 5%; }
            .nav-menu {
                position: fixed;
                top: 80px;
                left: 0;
                width: 100%;
                background: var(--white);
                flex-direction: column;
                padding: 2rem;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                transform: translateY(-100%);
                opacity: 0;
                visibility: hidden;
                transition: var(--transition);
                z-index: 999;
            }
            
            .nav-menu.active {
                transform: translateY(0);
                opacity: 1;
                visibility: visible;
            }
            
            .mobile-menu-btn {
                display: flex;
            }
            
            .hero-title { font-size: 2.5rem; }
            .hero-subtitle { font-size: 1.1rem; }
            .section { padding: 4rem 0; }
            .section-header { margin-bottom: 3rem; }
            .cards-grid { grid-template-columns: 1fr; max-width: 400px; margin: 2rem auto; }
            .languages-grid { grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
            .user-name { display: none; }
        }

        @media (max-width: 576px) {
            h1 { font-size: 2.2rem; }
            h2 { font-size: 1.8rem; }
            .hero { height: calc(100vh - 70px); min-height: 500px; }
            .hero-title { font-size: 2rem; }
            .hero-subtitle { font-size: 1rem; padding: 0 1rem; }
            .hero-actions { flex-direction: column; width: 100%; max-width: 250px; }
            .hero-actions .btn { width: 100%; }
            .section { padding: 3rem 0; }
            .section-subtitle { font-size: 1rem; padding: 0 1rem; }
            .languages-grid { grid-template-columns: 1fr; max-width: 300px; margin: 0 auto; }
            .region-tabs { flex-direction: column; align-items: center; }
            .tab-btn { width: 100%; max-width: 250px; }
            .card-body { padding: 1.2rem; }
        }

        @media (max-width: 380px) {
            .logo { font-size: 1.5rem; }
            .logo-img { height: 35px; }
            .hero-title { font-size: 1.8rem; }
            .hero-subtitle { font-size: 0.9rem; }
            .btn { padding: 0.6rem 1.2rem; font-size: 0.9rem; }
            .card-media { height: 180px; }
        }
    </style>
</head>
<body>

    <!-- DEBUG: Afficher les chemins -->
    <div style="display: none;">
        <?php
        // DEBUG: Voir les chemins exacts
        echo "=== DEBUG INFO ===<br>";
        foreach($gastronomie_contenus as $contenu) {
            if($contenu->media && $contenu->media->isNotEmpty()) {
                $media = $contenu->media->first();
                echo "Contenu: " . $contenu->titre . "<br>";
                echo "Chemin DB: " . $media->chemin . "<br>";
                echo "Storage::url(): " . Storage::url($media->chemin) . "<br>";
                echo "asset('storage/'): " . asset('storage/' . $media->chemin) . "<br><br>";
            }
        }
        ?>
    </div>

    <!-- Messages de session -->
    @if(session('success'))
        <div class="alert alert-success" id="success-alert">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error" id="error-alert">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="{{ route('front.accueil') }}" class="logo">
                <img src="{{ URL::asset('adminlte/img/logoculture__2_-removebg-preview.png') }}" 
                     alt="BéninCulture Logo" 
                     class="logo-img">
                Bénin<span>Culture</span>
            </a>

            <ul class="nav-menu" id="navMenu">
                <li class="nav-item">
                    <a href="#gastronomie" class="nav-link">Gastronomie</a>
                </li>
                <li class="nav-item">
                    <a href="#contes" class="nav-link">Contes & Légendes</a>
                </li>
                <li class="nav-item">
                    <a href="#regions" class="nav-link">Régions</a>
                </li>
            </ul>

            <div class="nav-actions">
                @auth
                    <a href="{{ route('front.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i>
                        <span>Créer</span>
                    </a>

                    <div class="user-menu">
                        <div class="user-trigger">
                            @php
                                $user = Auth::user();
                                $sexe = strtolower($user->sexe ?? '');
                                $avatarIcon = $sexe === 'femme' ? 'bi-person-fill' : 'bi-person';
                                $hasPhoto = $user->photo && file_exists(public_path('storage/' . $user->photo));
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
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                <i class="bi bi-person"></i>
                                <span>Mon profil</span>
                            </a>
                            <a href="{{ route('front.create') }}" class="dropdown-item">
                                <i class="bi bi-plus-circle"></i>
                                <span>Créer un contenu</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}" class="w-100">
                                @csrf
                                <button type="submit" class="dropdown-item w-100">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Déconnexion</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Connexion</span>
                    </a>
                @endauth

                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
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
                <div class="hero-slide {{ $index === 0 ? 'active' : '' }}" 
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
                <div class="hero-actions">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plane-departure"></i>
                        <span>Commencer le voyage</span>
                    </a>
                </div>
            @endguest
        </div>
    </section>

    <!-- Gastronomie Section -->
    <section id="gastronomie" class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Saveurs & Culture</h2>
                <p class="section-subtitle">
                    Découvrez les dernières recettes traditionnelles partagées par notre communauté
                </p>
            </div>

            <div class="cards-grid">
                @forelse($gastronomie_contenus as $contenu)
                    <div class="card">
                        <div class="card-media">
                            @php
                                $mediaUrl = null;
                                $isVideo = false;
                                
                                if ($contenu->media && $contenu->media->isNotEmpty()) {
                                    $media = $contenu->media->first();
                                    $chemin = $media->chemin;
                                    
                                    // SOLUTION SIMPLE : Utiliser asset() avec le chemin tel quel
                                    // car vos logs montrent que le serveur essaie d'accéder à /storage/medias/
                                    $mediaUrl = asset('storage/' . $chemin);
                                    
                                    // Vérifier si c'est une vidéo
                                    $extension = strtolower(pathinfo($chemin, PATHINFO_EXTENSION));
                                    $isVideo = in_array($extension, ['mp4', 'mov', 'avi', 'wmv', 'flv', 'webm', 'ogg']);
                                }
                            @endphp
                            
                            @if($mediaUrl && $isVideo)
                                <video class="media-video card-media-content" muted loop playsinline preload="metadata">
                                    <source src="{{ $mediaUrl }}" type="video/mp4">
                                    Votre navigateur ne supporte pas la vidéo.
                                </video>
                            @elseif($mediaUrl)
                                <img src="{{ $mediaUrl }}" 
                                     alt="{{ $contenu->titre }}" 
                                     class="media-image card-media-content"
                                     loading="lazy"
                                     onerror="handleImageError(this, '{{ $chemin ?? '' }}')">
                            @else
                                <div class="media-loading">
                                    <i class="fas fa-utensils"></i>
                                </div>
                            @endif
                            
                            <div class="card-overlay">
                                <span class="card-tag">
                                    {{ $contenu->typeContenue->nom ?? 'Recette' }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <h3 class="card-title">{{ $contenu->titre }}</h3>
                            <p class="card-text">
                                {{ Str::limit(strip_tags($contenu->texte), 100) }}
                            </p>
                            
                            <div class="card-footer">
                                <div class="card-author">
                                    <i class="fas fa-user"></i>
                                    <span>{{ $contenu->auteur->prenom ?? 'Auteur' }}</span>
                                </div>
                                
                                @auth
                                    <a href="{{ route('front.show', $contenu->id) }}" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-book-open"></i>
                                        <span>Lire</span>
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" 
                                       class="btn btn-primary btn-sm"
                                       onclick="showLoginMessage()">
                                        <i class="fas fa-lock"></i>
                                        <span>Lire</span>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <i class="fas fa-utensils empty-icon"></i>
                        <h3 class="empty-title">Aucune recette disponible</h3>
                        <p class="empty-text">Soyez le premier à partager une recette traditionnelle !</p>
                        
                        @auth
                            <a href="{{ route('front.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                <span>Créer une recette</span>
                            </a>
                        @endauth
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Contes Section -->
    <section id="contes" class="section" style="background: var(--light-gray);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Contes & Légendes</h2>
                <p class="section-subtitle">
                    Explorez les histoires, légendes et traditions orales du Bénin
                </p>
            </div>

            <div class="cards-grid">
                @forelse($contes_contenus as $contenu)
                    <div class="card">
                        <div class="card-media">
                            @php
                                $mediaUrl = null;
                                $isVideo = false;
                                
                                if ($contenu->media && $contenu->media->isNotEmpty()) {
                                    $media = $contenu->media->first();
                                    $chemin = $media->chemin;
                                    
                                    // Même solution que pour la gastronomie
                                    $mediaUrl = asset('storage/' . $chemin);
                                    
                                    $extension = strtolower(pathinfo($chemin, PATHINFO_EXTENSION));
                                    $isVideo = in_array($extension, ['mp4', 'mov', 'avi', 'wmv', 'flv', 'webm', 'ogg']);
                                }
                            @endphp
                            
                            @if($mediaUrl && $isVideo)
                                <video class="media-video card-media-content" muted loop playsinline preload="metadata">
                                    <source src="{{ $mediaUrl }}" type="video/mp4">
                                    Votre navigateur ne supporte pas la vidéo.
                                </video>
                            @elseif($mediaUrl)
                                <img src="{{ $mediaUrl }}" 
                                     alt="{{ $contenu->titre }}" 
                                     class="media-image card-media-content"
                                     loading="lazy"
                                     onerror="handleImageError(this, '{{ $chemin ?? '' }}')">
                            @else
                                <div class="media-loading">
                                    <i class="fas fa-book-open"></i>
                                </div>
                            @endif
                            
                            <div class="card-overlay">
                                <span class="card-tag">
                                    {{ $contenu->typeContenue->nom ?? 'Conte' }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <h3 class="card-title">{{ $contenu->titre }}</h3>
                            <p class="card-text">
                                {{ Str::limit(strip_tags($contenu->texte), 100) }}
                            </p>
                            
                            <div class="card-footer">
                                <div class="card-author">
                                    <i class="fas fa-user"></i>
                                    <span>{{ $contenu->auteur->prenom ?? 'Auteur' }}</span>
                                </div>
                                
                                @auth
                                    <a href="{{ route('front.show', $contenu->id) }}" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-book-open"></i>
                                        <span>Lire</span>
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" 
                                       class="btn btn-primary btn-sm"
                                       onclick="showLoginMessage()">
                                        <i class="fas fa-lock"></i>
                                        <span>Lire</span>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <i class="fas fa-book-open empty-icon"></i>
                        <h3 class="empty-title">Aucun conte disponible</h3>
                        <p class="empty-text">Partagez les légendes et histoires traditionnelles !</p>
                        
                        @auth
                            <a href="{{ route('front.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                <span>Créer un conte</span>
                            </a>
                        @endauth
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Régions & Langues Section -->
    <section id="regions" class="section languages-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Régions & Langues</h2>
                <p class="section-subtitle">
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
                    <div class="language-card">
                        <div class="language-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h4 class="language-name">{{ $langue->nom }}</h4>
                        <p class="language-region">
                            {{ $langue->region->nom_region ?? 'Bénin' }}
                        </p>
                    </div>
                @empty
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <i class="fas fa-language empty-icon"></i>
                        <h3 class="empty-title">Aucune langue répertoriée</h3>
                        <p class="empty-text">Les informations linguistiques seront bientôt disponibles.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <script>
        // ==========================================================================
        // HERO SLIDER
        // ==========================================================================
        let currentSlide = 0;
        const slides = document.querySelectorAll('.hero-slide');
        
        function showSlide(n) {
            slides.forEach(slide => slide.classList.remove('active'));
            currentSlide = (n + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
        }
        
        function nextSlide() {
            showSlide(currentSlide + 1);
        }
        
        setInterval(nextSlide, 5000);

        // ==========================================================================
        // NAVBAR SCROLL EFFECT
        // ==========================================================================
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        // ==========================================================================
        // MOBILE MENU
        // ==========================================================================
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navMenu = document.getElementById('navMenu');
        
        if (mobileMenuBtn && navMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenuBtn.classList.toggle('active');
                navMenu.classList.toggle('active');
            });
            
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenuBtn.classList.remove('active');
                    navMenu.classList.remove('active');
                });
            });
            
            function checkScreenSize() {
                if (window.innerWidth > 768) {
                    mobileMenuBtn.classList.remove('active');
                    navMenu.classList.remove('active');
                }
            }
            
            window.addEventListener('resize', checkScreenSize);
            checkScreenSize();
        }

        // ==========================================================================
        // REGION TABS
        // ==========================================================================
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.tab-btn').forEach(b => {
                    b.classList.remove('active');
                });
                this.classList.add('active');
            });
        });

        // ==========================================================================
        // ANIMATIONS ON SCROLL
        // ==========================================================================
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'slideUp 0.6s ease forwards';
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.card, .language-card').forEach(el => {
            el.style.opacity = '0';
            observer.observe(el);
        });

        // ==========================================================================
        // VIDEO AUTOPLAY ON HOVER
        // ==========================================================================
        document.querySelectorAll('.media-video').forEach(video => {
            const card = video.closest('.card');
            
            card.addEventListener('mouseenter', () => {
                video.play().catch(e => {
                    console.log('Video autoplay failed:', e);
                });
            });
            
            card.addEventListener('mouseleave', () => {
                video.pause();
                video.currentTime = 0;
            });
        });

        // ==========================================================================
        // IMAGE ERROR HANDLING
        // ==========================================================================
        function handleImageError(img, chemin) {
            console.error('❌ Image failed to load:', img.src);
            console.log('Chemin:', chemin);
            
            const baseUrl = window.location.origin;
            const fileName = chemin.split('/').pop();
            
            // Essayer différentes URLs
            const alternatives = [
                // URL actuelle
                img.src,
                
                // URL avec /storage/
                baseUrl + '/storage/' + chemin,
                
                // URL directe (sans /storage/)
                baseUrl + '/' + chemin,
                
                // URL avec juste le nom du fichier
                baseUrl + '/storage/' + fileName
            ];
            
            console.log('Trying alternatives:', alternatives);
            
            // Tester les alternatives
            testImageAlternatives(img, alternatives);
        }

        function testImageAlternatives(img, alternatives) {
            let currentIndex = 0;
            
            function testNext() {
                if (currentIndex >= alternatives.length) {
                    // Afficher le placeholder
                    showPlaceholder(img);
                    return;
                }
                
                const testUrl = alternatives[currentIndex];
                const testImg = new Image();
                
                testImg.onload = function() {
                    console.log('✅ Image works:', testUrl);
                    img.src = testUrl;
                    img.onerror = null;
                };
                
                testImg.onerror = function() {
                    currentIndex++;
                    setTimeout(testNext, 100);
                };
                
                testImg.src = testUrl;
            }
            
            testNext();
        }

        function showPlaceholder(img) {
            const card = img.closest('.card');
            const cardMedia = card.querySelector('.card-media');
            const cardTitle = card.querySelector('.card-title')?.textContent.toLowerCase() || '';
            
            const placeholder = document.createElement('div');
            placeholder.className = 'media-loading';
            
            let iconClass = 'fas fa-image';
            if (cardTitle.includes('recette') || cardTitle.includes('gastronomie')) {
                iconClass = 'fas fa-utensils';
            } else if (cardTitle.includes('conte') || cardTitle.includes('histoire')) {
                iconClass = 'fas fa-book-open';
            }
            
            placeholder.innerHTML = `<i class="${iconClass}"></i>`;
            
            cardMedia.innerHTML = '';
            cardMedia.appendChild(placeholder);
            
            const overlay = document.createElement('div');
            overlay.className = 'card-overlay';
            overlay.innerHTML = '<span class="card-tag">Image non disponible</span>';
            cardMedia.appendChild(overlay);
        }

        // ==========================================================================
        // LOGIN MESSAGE
        // ==========================================================================
        function showLoginMessage() {
            const notification = document.createElement('div');
            notification.className = 'alert alert-error';
            notification.innerHTML = `
                <i class="fas fa-info-circle"></i>
                <span>Veuillez vous connecter pour accéder à ce contenu.</span>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.transition = 'all 0.3s ease';
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(-50%) translateY(-20px)';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
            
            return false;
        }

        // ==========================================================================
        // DEBUG FUNCTIONS
        // ==========================================================================
        document.addEventListener('DOMContentLoaded', () => {
            console.log('=== DEBUG MODE ===');
            
            // Afficher toutes les URLs dans la console
            document.querySelectorAll('.media-image').forEach((img, index) => {
                console.log(`Image ${index + 1}:`, img.src);
                
                // Tester si l'image se charge
                const testImg = new Image();
                testImg.onload = function() {
                    console.log(`✅ Image ${index + 1} loaded successfully`);
                };
                testImg.onerror = function() {
                    console.error(`❌ Image ${index + 1} failed to load`);
                };
                testImg.src = img.src;
            });
            
            // Auto-hide alerts
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    alert.style.transition = 'all 0.3s ease';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateX(-50%) translateY(-20px)';
                    setTimeout(() => alert.remove(), 300);
                });
            }, 4000);
        });

        // ==========================================================================
        // SMOOTH SCROLL
        // ==========================================================================
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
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

        // ==========================================================================
        // INITIAL LOAD ANIMATION
        // ==========================================================================
        window.addEventListener('load', () => {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.3s ease';
            document.body.style.opacity = '1';
        });
    </script>
</body>
</html>