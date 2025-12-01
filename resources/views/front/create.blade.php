<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Contenu - BeninHeritage</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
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
            background: linear-gradient(135deg, #f8f6f0 0%, #fefefe 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 3rem 2rem;
            text-align: center;
        }

        .form-header h1 {
            font-family: var(--font-head);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .form-body {
            padding: 3rem;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--primary);
            font-size: 1.1rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 1rem 1.5rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-family: var(--font-body);
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--secondary);
            background: white;
            box-shadow: 0 0 0 3px rgba(212, 160, 23, 0.1);
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .file-upload {
            border: 2px dashed #ddd;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            background: #fafafa;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-upload:hover {
            border-color: var(--secondary);
            background: #f8f9fa;
        }

        .file-upload i {
            font-size: 3rem;
            color: var(--secondary);
            margin-bottom: 1rem;
        }

        .file-upload input {
            display: none;
        }

        .file-preview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .preview-item {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .preview-item img {
            width: 100%;
            height: 120px;
            object-fit: cover;
        }

        .remove-file {
            position: absolute;
            top: 5px;
            right: 5px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #eee;
        }

        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #ff6b4a);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(224, 84, 46, 0.3);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .character-count {
            text-align: right;
            font-size: 0.9rem;
            color: #666;
            margin-top: 0.5rem;
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .form-body {
                padding: 2rem;
            }

            .form-header {
                padding: 2rem 1rem;
            }

            .form-header h1 {
                font-size: 2rem;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-header">
            <h1>Partager un Contenu</h1>
            <p>Faites découvrir une partie de notre riche patrimoine culturel</p>
        </div>

        <form action="{{ route('contenus.store') }}" method="POST" enctype="multipart/form-data" class="form-body">
            @csrf

            <!-- Titre -->
            <div class="form-group">
                <label for="titre">Titre du contenu *</label>
                <input type="text" id="titre" name="titre" value="{{ old('titre') }}" required 
                       placeholder="Ex: La légende de la princesse Yennenga">
                @error('titre')
                    <span style="color: var(--accent); font-size: 0.9rem; margin-top: 0.5rem; display: block;">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Type de contenu -->
            <div class="form-group">
                <label for="type_contenu_id">Type de contenu *</label>
                <select id="type_contenu_id" name="type_contenu_id" required>
                    <option value="">Sélectionnez un type</option>
                    @foreach($types as $type)
                        <option value="{{ $type->id }}" {{ old('type_contenu_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->nom }}
                        </option>
                    @endforeach
                </select>
                @error('type_contenu_id')
                    <span style="color: var(--accent); font-size: 0.9rem; margin-top: 0.5rem; display: block;">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Description -->
            <div class="form-group">
                <label for="description">Description détaillée *</label>
                <textarea id="description" name="description" required 
                          placeholder="Décrivez votre contenu en détail...">{{ old('description') }}</textarea>
                <div class="character-count">
                    <span id="char-count">0</span> caractères
                </div>
                @error('description')
                    <span style="color: var(--accent); font-size: 0.9rem; margin-top: 0.5rem; display: block;">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Durée de lecture -->
            <div class="form-group">
                <label for="duree_lecture">Durée de lecture estimée</label>
                <input type="text" id="duree_lecture" name="duree_lecture" value="{{ old('duree_lecture') }}"
                       placeholder="Ex: 5 min de lecture">
            </div>

            <!-- Médias -->
            <div class="form-group">
                <label>Médias (images/vidéos)</label>
                <div class="file-upload" onclick="document.getElementById('medias').click()">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <h3>Glissez-déposez vos fichiers ici</h3>
                    <p>ou cliquez pour sélectionner</p>
                    <p style="font-size: 0.9rem; color: #666; margin-top: 0.5rem;">
                        Formats acceptés: JPG, PNG, GIF, MP4, AVI, MOV (max 10MB)
                    </p>
                    <input type="file" id="medias" name="medias[]" multiple accept="image/*,video/*" onchange="previewFiles()">
                </div>
                <div class="file-preview" id="file-preview"></div>
                @error('medias.*')
                    <span style="color: var(--accent); font-size: 0.9rem; margin-top: 0.5rem; display: block;">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <a href="{{ url('/') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Publier le contenu
                </button>
            </div>
        </form>
    </div>

    <script>
        // Compteur de caractères
        const description = document.getElementById('description');
        const charCount = document.getElementById('char-count');

        description.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });

        // Prévisualisation des fichiers
        function previewFiles() {
            const preview = document.getElementById('file-preview');
            const files = document.getElementById('medias').files;
            
            preview.innerHTML = '';

            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const reader = new FileReader();

                reader.onload = function(e) {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'preview-item';
                    
                    if (file.type.startsWith('image/')) {
                        previewItem.innerHTML = `
                            <img src="${e.target.result}" alt="${file.name}">
                            <button type="button" class="remove-file" onclick="removeFile(${i})">
                                <i class="fas fa-times"></i>
                            </button>
                        `;
                    } else if (file.type.startsWith('video/')) {
                        previewItem.innerHTML = `
                            <video controls style="width: 100%; height: 120px; object-fit: cover;">
                                <source src="${e.target.result}" type="${file.type}">
                            </video>
                            <button type="button" class="remove-file" onclick="removeFile(${i})">
                                <i class="fas fa-times"></i>
                            </button>
                        `;
                    }
                    
                    preview.appendChild(previewItem);
                }

                reader.readAsDataURL(file);
            }
        }

        function removeFile(index) {
            const input = document.getElementById('medias');
            const files = Array.from(input.files);
            files.splice(index, 1);
            
            // Créer un nouveau DataTransfer pour mettre à jour les fichiers
            const dt = new DataTransfer();
            files.forEach(file => dt.items.add(file));
            input.files = dt.files;
            
            // Recharger la prévisualisation
            previewFiles();
        }

        // Glisser-déposer
        const fileUpload = document.querySelector('.file-upload');

        fileUpload.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = 'var(--secondary)';
            this.style.background = '#f0f0f0';
        });

        fileUpload.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.style.borderColor = '#ddd';
            this.style.background = '#fafafa';
        });

        fileUpload.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '#ddd';
            this.style.background = '#fafafa';
            
            const files = e.dataTransfer.files;
            document.getElementById('medias').files = files;
            previewFiles();
        });

        // Initialiser le compteur de caractères
        charCount.textContent = description.value.length;
    </script>
</body>
</html>