<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Culture</title>
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --secondary-color: #f8fafc;
            --text-color: #1e293b;
            --border-color: #e2e8f0;
            --error-color: #dc2626;
            --success-color: #16a34a;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 480px;
        }
        
        .card {
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 40px;
            width: 100%;
        }
        
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo {
            max-width: 180px;
            height: auto;
        }
        
        .title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 8px;
            text-align: center;
        }
        
        .subtitle {
            color: #64748b;
            text-align: center;
            margin-bottom: 30px;
            font-size: 15px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-color);
            margin-bottom: 6px;
        }
        
        .input-field {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.2s;
            background-color: white;
        }
        
        .input-field:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        .input-error {
            border-color: var(--error-color);
        }
        
        .error-message {
            color: var(--error-color);
            font-size: 13px;
            margin-top: 5px;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .btn:hover {
            background-color: var(--primary-hover);
        }
        
        .btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.3);
        }
        
        .link {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }
        
        .link:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }
        
        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
        }
        
        @media (max-width: 640px) {
            .card {
                padding: 30px 20px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .form-footer {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }
            
            .form-footer .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="logo-container">
                <img src="C:\xampp\htdocs\culture\public\adminlte\img\logoculture__2_-removebg-preview.png" alt="Logo Culture" class="logo">
            </div>
            
            <h1 class="title">Créer un compte</h1>
            <p class="subtitle">Rejoignez notre communauté culturelle</p>
            
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <!-- Prénom et Nom -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="prenom">Prénom</label>
                        <input 
                            id="prenom" 
                            class="input-field" 
                            type="text" 
                            name="prenom" 
                            :value="old('prenom')" 
                            required 
                            autofocus 
                            autocomplete="given-name" 
                            placeholder="Votre prénom" 
                        />
                        <div class="error-message" id="prenom-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="nom">Nom</label>
                        <input 
                            id="nom" 
                            class="input-field" 
                            type="text" 
                            name="nom" 
                            :value="old('nom')" 
                            required 
                            autocomplete="family-name" 
                            placeholder="Votre nom"
                        />
                        <div class="error-message" id="nom-error"></div>
                    </div>
                </div>
                
                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email</label>
                    <input 
                        id="email" 
                        class="input-field" 
                        type="email" 
                        name="email" 
                        :value="old('email')" 
                        required 
                        autocomplete="email" 
                        placeholder="exemple@email.com"
                    />
                    <div class="error-message" id="email-error"></div>
                </div>
                
                <!-- Sexe et Date de Naissance -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="sexe">Sexe</label>
                        <select 
                            id="sexe" 
                            name="sexe" 
                            class="input-field"
                            required
                        >
                            <option value="">Sélectionnez</option>
                            <option value="M">Masculin</option>
                            <option value="F">Féminin</option>
                        </select>
                        <div class="error-message" id="sexe-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="date_naissance">Date de Naissance</label>
                        <input 
                            id="date_naissance" 
                            class="input-field" 
                            type="date" 
                            name="date_naissance" 
                            :value="old('date_naissance')" 
                            required 
                            max="{{ date('Y-m-d', strtotime('-18 years')) }}"
                        />
                        <div class="error-message" id="date_naissance-error"></div>
                    </div>
                </div>
                
                <!-- Langue -->
                <div class="form-group">
                    <label for="langue_id">Langue</label>
                    <select 
                        id="langue_id" 
                        name="langue_id" 
                        class="input-field"
                        required
                    >
                        <option value="">Sélectionnez votre langue préférée</option>
                        <option value="1">Français</option>
                        <option value="2">Anglais</option>
                        <option value="3">Espagnol</option>
                    </select>
                    <div class="error-message" id="langue_id-error"></div>
                </div>
                
                <!-- Mot de passe -->
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input 
                        id="password" 
                        class="input-field"
                        type="password"
                        name="password"
                        required 
                        autocomplete="new-password"
                        placeholder="Minimum 8 caractères"
                    />
                    <div class="error-message" id="password-error"></div>
                </div>
                
                <!-- Confirmation du mot de passe -->
                <div class="form-group">
                    <label for="password_confirmation">Confirmer le mot de passe</label>
                    <input 
                        id="password_confirmation" 
                        class="input-field"
                        type="password"
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        placeholder="Répétez votre mot de passe"
                    />
                    <div class="error-message" id="password_confirmation-error"></div>
                </div>
                
                <div class="form-footer">
                    <a class="link" href="{{ route('login') }}">
                        Déjà inscrit ?
                    </a>
                    
                    <button type="submit" class="btn">
                        S'inscrire
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Validation côté client basique
        document.querySelector('form').addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validation du prénom
            const prenom = document.getElementById('prenom');
            if (!prenom.value.trim()) {
                document.getElementById('prenom-error').textContent = 'Le prénom est requis';
                prenom.classList.add('input-error');
                isValid = false;
            } else {
                document.getElementById('prenom-error').textContent = '';
                prenom.classList.remove('input-error');
            }
            
            // Validation du nom
            const nom = document.getElementById('nom');
            if (!nom.value.trim()) {
                document.getElementById('nom-error').textContent = 'Le nom est requis';
                nom.classList.add('input-error');
                isValid = false;
            } else {
                document.getElementById('nom-error').textContent = '';
                nom.classList.remove('input-error');
            }
            
            // Validation de l'email
            const email = document.getElementById('email');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email.value.trim()) {
                document.getElementById('email-error').textContent = 'L\'email est requis';
                email.classList.add('input-error');
                isValid = false;
            } else if (!emailRegex.test(email.value)) {
                document.getElementById('email-error').textContent = 'Format d\'email invalide';
                email.classList.add('input-error');
                isValid = false;
            } else {
                document.getElementById('email-error').textContent = '';
                email.classList.remove('input-error');
            }
            
            // Validation du sexe
            const sexe = document.getElementById('sexe');
            if (!sexe.value) {
                document.getElementById('sexe-error').textContent = 'Le sexe est requis';
                sexe.classList.add('input-error');
                isValid = false;
            } else {
                document.getElementById('sexe-error').textContent = '';
                sexe.classList.remove('input-error');
            }
            
            // Validation de la date de naissance
            const dateNaissance = document.getElementById('date_naissance');
            if (!dateNaissance.value) {
                document.getElementById('date_naissance-error').textContent = 'La date de naissance est requise';
                dateNaissance.classList.add('input-error');
                isValid = false;
            } else {
                document.getElementById('date_naissance-error').textContent = '';
                dateNaissance.classList.remove('input-error');
            }
            
            // Validation de la langue
            const langue = document.getElementById('langue_id');
            if (!langue.value) {
                document.getElementById('langue_id-error').textContent = 'La langue est requise';
                langue.classList.add('input-error');
                isValid = false;
            } else {
                document.getElementById('langue_id-error').textContent = '';
                langue.classList.remove('input-error');
            }
            
            // Validation du mot de passe
            const password = document.getElementById('password');
            if (!password.value) {
                document.getElementById('password-error').textContent = 'Le mot de passe est requis';
                password.classList.add('input-error');
                isValid = false;
            } else if (password.value.length < 8) {
                document.getElementById('password-error').textContent = 'Le mot de passe doit contenir au moins 8 caractères';
                password.classList.add('input-error');
                isValid = false;
            } else {
                document.getElementById('password-error').textContent = '';
                password.classList.remove('input-error');
            }
            
            // Validation de la confirmation du mot de passe
            const passwordConfirmation = document.getElementById('password_confirmation');
            if (!passwordConfirmation.value) {
                document.getElementById('password_confirmation-error').textContent = 'La confirmation du mot de passe est requise';
                passwordConfirmation.classList.add('input-error');
                isValid = false;
            } else if (password.value !== passwordConfirmation.value) {
                document.getElementById('password_confirmation-error').textContent = 'Les mots de passe ne correspondent pas';
                passwordConfirmation.classList.add('input-error');
                isValid = false;
            } else {
                document.getElementById('password_confirmation-error').textContent = '';
                passwordConfirmation.classList.remove('input-error');
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>