<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail du Contenu - BeninHeritage</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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
        }

        .content-image {
            width: 100%;
            height: 500px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 20px;
            margin-bottom: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
        }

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

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-family: var(--font-body);
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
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
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(224, 84, 46, 0.3);
        }

        /* --- LISTE DES COMMENTAIRES --- */
        .comments-list {
            max-height: 600px;
            overflow-y: auto;
        }

        .comment-item {
            padding: 2rem;
            border-bottom: 1px solid #eee;
            background: #f8f9fa;
            border-radius: 15px;
            margin-bottom: 1.5rem;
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
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 768px) {
            .content-container {
                margin-top: 6rem;
            }

            .content-header h1 {
                font-size: 2.2rem;
            }
            
            .content-image {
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
                display: none;
            }
        }

        @media (max-width: 480px) {
            .content-header h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>

    <!-- MENU HORIZONTAL SIMPLIFIÉ -->
    <nav id="navbar">
        <div class="logo">Benin<span>Heritage</span></div>
        <div class="nav-links">
            <a href="/#gastronomie">Gastronomie</a>
            <a href="/#contes">Contes & Légendes</a>
            <a href="/#regions">Régions</a>
        </div>
    </nav>

    <!-- CONTENU PRINCIPAL -->
    <div class="content-container">
        
        <!-- En-tête du contenu -->
        <div class="content-header">
            <h1 id="content-title">L'Amiwo au Poulet</h1>
            <div class="content-meta">
                <div class="meta-item">
                    <i class="fas fa-tag"></i>
                    <span id="content-category">Recette</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <span id="content-duration">45 min de préparation</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-user"></i>
                    <span id="content-author">Chef Traditionnel</span>
                </div>
            </div>
        </div>

        <!-- Image du contenu -->
        <div class="content-image" id="content-image">
            Image: L'Amiwo au Poulet
        </div>

        <!-- Corps du contenu -->
        <div class="content-body">
            <p id="content-description">
                L'Amiwo au Poulet est un plat emblématique de la cuisine béninoise, particulièrement apprécié lors des festivités et cérémonies traditionnelles. Cette délicieuse pâte de maïs rouge, accompagnée d'un poulet savamment assaisonné, représente l'essence même de la gastronomie du Sud-Bénin.
            </p>
            
            <h3>Ingrédients :</h3>
            <p>
                • 500g de farine de maïs rouge<br>
                • 1 poulet fermier<br>
                • 2 oignons<br>
                • 4 tomates<br>
                • Piment frais<br>
                • Épices locales<br>
                • Huile rouge
            </p>
            
            <h3>Préparation :</h3>
            <p>
                La préparation de l'Amiwo demande patience et savoir-faire. Le maïs est soigneusement moulu puis cuit à feu doux pendant plusieurs heures pour obtenir cette texture onctueuse caractéristique. Le poulet, quant à lui, est mariné dans un mélange d'épices secrètes avant d'être rôti à la perfection.
            </p>
            
            <p>
                Ce plat ne se contente pas de nourrir le corps, il raconte également l'histoire d'un peuple et ses traditions culinaires transmises de génération en génération.
            </p>
        </div>

        <!-- SYSTÈME DE NOTES -->
        <div class="rating-section">
            <h3>Notes et Appréciations</h3>
            <div class="average-rating" id="average-rating">4.7</div>
            <div class="stars" id="average-stars">
                <i class="fas fa-star star active"></i>
                <i class="fas fa-star star active"></i>
                <i class="fas fa-star star active"></i>
                <i class="fas fa-star star active"></i>
                <i class="fas fa-star-half-alt star active"></i>
            </div>
            <div class="rating-count" id="rating-count">Basé sur 128 évaluations</div>

            <div class="user-rating">
                <h4>Donnez votre avis</h4>
                <div class="stars" id="user-rating-stars">
                    <i class="far fa-star star" data-rating="1"></i>
                    <i class="far fa-star star" data-rating="2"></i>
                    <i class="far fa-star star" data-rating="3"></i>
                    <i class="far fa-star star" data-rating="4"></i>
                    <i class="far fa-star star" data-rating="5"></i>
                </div>
            </div>
        </div>

        <!-- SECTION COMMENTAIRES -->
        <div class="comments-section">
            <h3>Commentaires (15)</h3>

            <!-- Formulaire d'ajout de commentaire -->
            <div class="comment-form">
                <h4>Ajouter un commentaire</h4>
                <form id="comment-form">
                    <div class="form-group">
                        <label for="user-name">Votre nom</label>
                        <input type="text" id="user-name" required>
                    </div>
                    <div class="form-group">
                        <label for="user-comment">Votre commentaire</label>
                        <textarea id="user-comment" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Publier le commentaire
                    </button>
                </form>
            </div>

            <!-- Liste des commentaires -->
            <div class="comments-list" id="comments-list">
                <!-- Commentaire 1 -->
                <div class="comment-item">
                    <div class="comment-header">
                        <div>
                            <div class="comment-author">Marie D.</div>
                            <div class="comment-date">15 Janvier 2024</div>
                        </div>
                        <div class="comment-rating">
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                        </div>
                    </div>
                    <div class="comment-text">
                        Une recette authentique qui m'a rappelé mon enfance au Bénin. Le goût est exactement comme je me souvenais. Merci pour ce partage !
                    </div>
                </div>

                <!-- Commentaire 2 -->
                <div class="comment-item">
                    <div class="comment-header">
                        <div>
                            <div class="comment-author">Jean K.</div>
                            <div class="comment-date">12 Janvier 2024</div>
                        </div>
                        <div class="comment-rating">
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="far fa-star star"></i>
                        </div>
                    </div>
                    <div class="comment-text">
                        Très bonne recette, mais j'ai trouvé le temps de cuisson un peu long. Le résultat en vaut la peine cependant !
                    </div>
                </div>

                <!-- Commentaire 3 -->
                <div class="comment-item">
                    <div class="comment-header">
                        <div>
                            <div class="comment-author">Amina S.</div>
                            <div class="comment-date">10 Janvier 2024</div>
                        </div>
                        <div class="comment-rating">
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                        </div>
                    </div>
                    <div class="comment-text">
                        J'ai préparé ce plat pour ma famille française et ils ont adoré ! Une belle découverte de la culture béninoise.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Récupération de l'ID depuis l'URL
        function getContentIdFromURL() {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get('id') || '1'; // Par défaut ID 1
        }

        // Simulation de données basées sur l'ID
        function loadContentData(contentId) {
            const contentData = {
                '1': {
                    title: "L'Amiwo au Poulet",
                    category: "Recette",
                    duration: "45 min de préparation",
                    author: "Chef Traditionnel",
                    description: "L'Amiwo au Poulet est un plat emblématique de la cuisine béninoise...",
                    averageRating: 4.7,
                    ratingCount: 128
                },
                '2': {
                    title: "La Reine Tassi Hangbé",
                    category: "Légende",
                    duration: "10 min de lecture",
                    author: "Conteur Traditionnel",
                    description: "L'histoire méconnue de la seule femme à avoir régné sur le royaume du Dahomey...",
                    averageRating: 4.9,
                    ratingCount: 89
                }
                // Ajouter d'autres contenus selon les IDs
            };

            return contentData[contentId] || contentData['1'];
        }

        // Effet de scroll sur la navigation
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Initialisation de la page
        document.addEventListener('DOMContentLoaded', function() {
            const contentId = getContentIdFromURL();
            const contentData = loadContentData(contentId);

            // Mise à jour des données de la page
            document.getElementById('content-title').textContent = contentData.title;
            document.getElementById('content-category').textContent = contentData.category;
            document.getElementById('content-duration').textContent = contentData.duration;
            document.getElementById('content-author').textContent = contentData.author;
            document.getElementById('content-description').textContent = contentData.description;
            document.getElementById('average-rating').textContent = contentData.averageRating;
            document.getElementById('rating-count').textContent = `Basé sur ${contentData.ratingCount} évaluations`;

            // Gestion de la notation utilisateur
            const userStars = document.querySelectorAll('#user-rating-stars .star');
            let userRating = 0;

            userStars.forEach(star => {
                star.addEventListener('click', function() {
                    const rating = parseInt(this.getAttribute('data-rating'));
                    userRating = rating;
                    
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
            });

            // Gestion du formulaire de commentaire
            document.getElementById('comment-form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const userName = document.getElementById('user-name').value;
                const userComment = document.getElementById('user-comment').value;
                
                if (userName && userComment && userRating > 0) {
                    addNewComment(userName, userComment, userRating);
                    
                    // Réinitialiser le formulaire
                    document.getElementById('user-name').value = '';
                    document.getElementById('user-comment').value = '';
                    userRating = 0;
                    userStars.forEach(star => {
                        star.classList.remove('fas');
                        star.classList.add('far');
                    });
                } else {
                    alert('Veuillez remplir tous les champs et donner une note.');
                }
            });

            function addNewComment(name, comment, rating) {
                const commentsList = document.getElementById('comments-list');
                const newComment = document.createElement('div');
                newComment.className = 'comment-item';
                
                const now = new Date();
                const dateString = now.toLocaleDateString('fr-FR', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });

                let starsHTML = '';
                for (let i = 0; i < 5; i++) {
                    if (i < rating) {
                        starsHTML += '<i class="fas fa-star star"></i>';
                    } else {
                        starsHTML += '<i class="far fa-star star"></i>';
                    }
                }

                newComment.innerHTML = `
                    <div class="comment-header">
                        <div>
                            <div class="comment-author">${name}</div>
                            <div class="comment-date">${dateString}</div>
                        </div>
                        <div class="comment-rating">
                            ${starsHTML}
                        </div>
                    </div>
                    <div class="comment-text">${comment}</div>
                `;

                commentsList.insertBefore(newComment, commentsList.firstChild);
            }
        });
    </script>
</body>
</html>