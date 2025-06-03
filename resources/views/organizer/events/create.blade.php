<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Événement - Event World</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            padding: 30px;
            color: white;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .header p {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .form-container {
            padding: 40px;
        }

        .form-section {
            margin-bottom: 40px;
            padding: 30px;
            background: rgba(248, 250, 252, 0.8);
            border-radius: 15px;
            border-left: 4px solid #4f46e5;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            font-weight: 600;
            color: #374151;
            font-size: 0.95rem;
        }

        input, textarea, select {
            padding: 15px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            transform: translateY(-2px);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .image-upload {
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(249, 250, 251, 0.8);
        }

        .image-upload:hover {
            border-color: #4f46e5;
            background: rgba(79, 70, 229, 0.05);
        }

        .image-upload.dragover {
            border-color: #7c3aed;
            background: rgba(124, 58, 237, 0.1);
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 3rem;
            color: #9ca3af;
            margin-bottom: 15px;
        }

        .image-preview {
            max-width: 200px;
            max-height: 200px;
            border-radius: 12px;
            margin: 15px auto;
            display: none;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            background: rgba(79, 70, 229, 0.05);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .checkbox-group:hover {
            background: rgba(79, 70, 229, 0.1);
        }

        .checkbox-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin: 0;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-width: 150px;
            justify-content: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4);
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #d1d5db;
            transform: translateY(-2px);
        }

        .btn-draft {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .btn-draft:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
        }

        .tag-input {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 10px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            min-height: 50px;
            align-items: center;
            background: white;
        }

        .tag {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
            animation: fadeIn 0.3s ease;
        }

        .tag-remove {
            cursor: pointer;
            font-weight: bold;
            opacity: 0.8;
        }

        .tag-remove:hover {
            opacity: 1;
        }

        #tagInput {
            border: none;
            outline: none;
            flex: 1;
            min-width: 100px;
            padding: 5px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }

        .loading {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .btn-group {
                flex-direction: column;
            }

            .header h1 {
                font-size: 2rem;
            }

            .form-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✨ Créer un Nouvel Événement</h1>
            <p>Donnez vie à votre événement et partagez-le avec le monde</p>
        </div>

        <form class="form-container" id="eventForm" action="{{ route('organizer.events.index') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Informations de base -->
            <div class="form-section">
                <h3 class="section-title">📝 Informations de Base</h3>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="title">Titre de l'événement *</label>
                        <input type="text" id="title" name="title" required placeholder="Ex: Concert Jazz en plein air" value="{{ old('title') }}">
                        @error('title')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="short_description">Description courte *</label>
                        <textarea id="short_description" name="short_description" rows="2" required placeholder="Résumé en quelques lignes..." maxlength="200">{{ old('short_description') }}</textarea>
                        @error('short_description')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="description">Description complète *</label>
                        <textarea id="description" name="description" rows="6" required placeholder="Décrivez votre événement en détail...">{{ old('description') }}</textarea>
                        @error('description')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category_id">Catégorie *</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Sélectionner une catégorie</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Date et lieu -->
            <div class="form-section">
                <h3 class="section-title">📅 Date et Lieu</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="start_date">Date de début *</label>
                        <input type="datetime-local" id="start_date" name="start_date" required value="{{ old('start_date') }}">
                        @error('start_date')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="end_date">Date de fin *</label>
                        <input type="datetime-local" id="end_date" name="end_date" required value="{{ old('end_date') }}">
                        @error('end_date')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="timezone">Fuseau horaire</label>
                        <select id="timezone" name="timezone">
                            <option value="Africa/Porto-Novo" {{ old('timezone') == 'Africa/Porto-Novo' ? 'selected' : '' }}>GMT+1 (Cotonou)</option>
                            <option value="Europe/Paris" {{ old('timezone') == 'Europe/Paris' ? 'selected' : '' }}>GMT+1 (Paris)</option>
                            <option value="America/New_York" {{ old('timezone') == 'America/New_York' ? 'selected' : '' }}>GMT-5 (New York)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="venue_type">Type de lieu *</label>
                        <select id="venue_type" name="venue_type" required>
                            <option value="">Sélectionner le type</option>
                            <option value="physical" {{ old('venue_type') == 'physical' ? 'selected' : '' }}>Physique</option>
                            <option value="virtual" {{ old('venue_type') == 'virtual' ? 'selected' : '' }}>Virtuel</option>
                            <option value="hybrid" {{ old('venue_type') == 'hybrid' ? 'selected' : '' }}>Hybride</option>
                        </select>
                        @error('venue_type')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group venue-field" id="venue_name_group">
                        <label for="venue_name">Nom du lieu</label>
                        <input type="text" id="venue_name" name="venue_name" placeholder="Ex: Salle des fêtes" value="{{ old('venue_name') }}">
                    </div>

                    <div class="form-group venue-field full-width" id="venue_address_group">
                        <label for="venue_address">Adresse complète</label>
                        <textarea id="venue_address" name="venue_address" rows="3" placeholder="Adresse, ville, pays...">{{ old('venue_address') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="max_capacity">Capacité maximale</label>
                        <input type="number" id="max_capacity" name="max_capacity" min="1" placeholder="Nombre de participants" value="{{ old('max_capacity') }}">
                    </div>

                    <div class="form-group virtual-field" id="livestream_group" style="display: none;">
                        <label for="livestream_url">URL de diffusion</label>
                        <input type="url" id="livestream_url" name="livestream_url" placeholder="https://..." value="{{ old('livestream_url') }}">
                    </div>
                </div>
            </div>

            <!-- Images -->
            <div class="form-section">
                <h3 class="section-title">🖼️ Images</h3>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Image de couverture *</label>
                        <div class="image-upload" id="coverUpload">
                            <div class="upload-icon">📷</div>
                            <p><strong>Cliquez pour sélectionner</strong> ou glissez-déposez une image</p>
                            <p>Format: JPG, PNG, WebP (max 5MB)</p>
                            <input type="file" id="cover_image" name="cover_image" accept="image/*" style="display: none;" required>
                            <img id="coverPreview" class="image-preview" alt="Aperçu">
                        </div>
                        @error('cover_image')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Configuration -->
            <div class="form-section">
                <h3 class="section-title">⚙️ Configuration</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="visibility">Visibilité *</label>
                        <select id="visibility" name="visibility" required>
                            <option value="public" {{ old('visibility') == 'public' ? 'selected' : '' }}>Public</option>
                            <option value="private" {{ old('visibility') == 'private' ? 'selected' : '' }}>Privé</option>
                            <option value="unlisted" {{ old('visibility') == 'unlisted' ? 'selected' : '' }}>Non répertorié</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="registration_deadline">Date limite d'inscription</label>
                        <input type="datetime-local" id="registration_deadline" name="registration_deadline" value="{{ old('registration_deadline') }}">
                    </div>

                    <div class="form-group full-width">
                        <label>Tags</label>
                        <div class="tag-input" id="tagContainer">
                            <input type="text" id="tagInput" placeholder="Tapez un tag et appuyez sur Entrée">
                        </div>
                        <input type="hidden" id="tags" name="tags" value="{{ old('tags') }}">
                    </div>

                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="featured" name="featured" value="1" {{ old('featured') ? 'checked' : '' }}>
                            <label for="featured">Événement à la une</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="is_recurring" name="is_recurring" value="1" {{ old('is_recurring') ? 'checked' : '' }}>
                            <label for="is_recurring">Événement récurrent</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="btn-group">
                <button type="button" class="btn btn-secondary" onclick="history.back()">
                    ← Annuler
                </button>
                <button type="submit" name="status" value="draft" class="btn btn-draft">
                    💾 Sauvegarder comme brouillon
                </button>
                <button type="submit" name="status" value="published" class="btn btn-primary">
                    🚀 Publier l'événement
                </button>
            </div>
        </form>
    </div>

    <div class="loading" id="loading">
        <div class="spinner"></div>
    </div>

    <script>
        // Gestion des tags
        const tagContainer = document.getElementById('tagContainer');
        const tagInput = document.getElementById('tagInput');
        const tagsHidden = document.getElementById('tags');
        let tags = [];

        tagInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addTag(this.value.trim());
                this.value = '';
            }
        });

        function addTag(tagText) {
            if (tagText && !tags.includes(tagText)) {
                tags.push(tagText);
                updateTagsDisplay();
                updateHiddenField();
            }
        }

        function removeTag(tagText) {
            tags = tags.filter(tag => tag !== tagText);
            updateTagsDisplay();
            updateHiddenField();
        }

        function updateTagsDisplay() {
            const existingTags = tagContainer.querySelectorAll('.tag');
            existingTags.forEach(tag => tag.remove());

            tags.forEach(tag => {
                const tagElement = document.createElement('div');
                tagElement.className = 'tag';
                tagElement.innerHTML = `
                    ${tag}
                    <span class="tag-remove" onclick="removeTag('${tag}')">×</span>
                `;
                tagContainer.insertBefore(tagElement, tagInput);
            });
        }

        function updateHiddenField() {
            tagsHidden.value = JSON.stringify(tags);
        }

        // Gestion du type de venue
        const venueType = document.getElementById('venue_type');
        const venueFields = document.querySelectorAll('.venue-field');
        const virtualFields = document.querySelectorAll('.virtual-field');

        venueType.addEventListener('change', function() {
            const type = this.value;

            venueFields.forEach(field => {
                field.style.display = (type === 'virtual') ? 'none' : 'block';
            });

            virtualFields.forEach(field => {
                field.style.display = (type === 'virtual' || type === 'hybrid') ? 'block' : 'none';
            });
        });

        // Gestion de l'upload d'images
        const coverUpload = document.getElementById('coverUpload');
        const coverInput = document.getElementById('cover_image');
        const coverPreview = document.getElementById('coverPreview');

        coverUpload.addEventListener('click', () => coverInput.click());

        coverUpload.addEventListener('dragover', (e) => {
            e.preventDefault();
            coverUpload.classList.add('dragover');
        });

        coverUpload.addEventListener('dragleave', () => {
            coverUpload.classList.remove('dragover');
        });

        coverUpload.addEventListener('drop', (e) => {
            e.preventDefault();
            coverUpload.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                coverInput.files = files;
                previewImage(files[0], coverPreview);
            }
        });

        coverInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                previewImage(this.files[0], coverPreview);
            }
        });

        function previewImage(file, preview) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }

        // Validation des dates
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');
        const registrationDeadline = document.getElementById('registration_deadline');

        startDate.addEventListener('change', function() {
            endDate.min = this.value;
            if (registrationDeadline.value === '' || new Date(registrationDeadline.value) > new Date(this.value)) {
                registrationDeadline.max = this.value;
            }
        });

        endDate.addEventListener('change', function() {
            startDate.max = this.value;
        });

        // Soumission du formulaire
        document.getElementById('eventForm').addEventListener('submit', function() {
            document.getElementById('loading').style.display = 'flex';
        });

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            // Déclencher l'événement change sur venue_type au chargement
            venueType.dispatchEvent(new Event('change'));

            // Charger les tags existants si en mode édition
            const existingTags = tagsHidden.value;
            if (existingTags) {
                try {
                    tags = JSON.parse(existingTags);
                    updateTagsDisplay();
                } catch (e) {
                    console.log('Erreur lors du parsing des tags existants');
                }
            }
        });
    </script>
</body>
</html>
