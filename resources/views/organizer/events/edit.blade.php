<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'Événement - Event World</title>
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
            background: linear-gradient(135deg, #f59e0b, #d97706);
            padding: 30px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-content h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .header-content p {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .status-badge {
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-draft {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .status-published {
            background: rgba(34, 197, 94, 0.9);
            color: white;
        }

        .status-cancelled {
            background: rgba(239, 68, 68, 0.9);
            color: white;
        }

        .form-container {
            padding: 40px;
        }

        .form-section {
            margin-bottom: 40px;
            padding: 30px;
            background: rgba(248, 250, 252, 0.8);
            border-radius: 15px;
            border-left: 4px solid #f59e0b;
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
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
            transform: translateY(-2px);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .current-image {
            max-width: 200px;
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .image-upload {
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(249, 250, 251, 0.8);
        }

        .image-upload:hover {
            border-color: #f59e0b;
            background: rgba(245, 158, 11, 0.05);
        }

        .upload-icon {
            font-size: 2rem;
            color: #9ca3af;
            margin-bottom: 10px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-label {
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            background: rgba(245, 158, 11, 0.05);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .checkbox-group:hover {
            background: rgba(245, 158, 11, 0.1);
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
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #d1d5db;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(34, 197, 94, 0.4);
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
            background: linear-gradient(135deg, #f59e0b, #d97706);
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

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            border: 1px solid rgba(245, 158, 11, 0.3);
            color: #92400e;
        }

        .alert-info {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.3);
            color: #1e40af;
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
            .form-grid, .stats-grid {
                grid-template-columns: 1fr;
            }

            .btn-group {
                flex-direction: column;
            }

            .header {
                text-align: center;
            }

            .header-content h1 {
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
            <div class="header-content">
                <h1>✏️ Modifier l'Événement</h1>
                <p>{{ $event->title ?? 'Événement' }}</p>
            </div>
            <div class="status-badge status-{{ $event->status ?? 'draft' }}">
                {{ ucfirst($event->status ?? 'brouillon') }}
            </div>
        </div>

        <form class="form-container" id="eventForm" action="{{ route('organizer.events.update', $event->id ?? 1) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Statistiques de l'événement -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">{{ $event->tickets_sold ?? 0 }}</div>
                    <div class="stat-label">Billets vendus</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $event->views_count ?? 0 }}</div>
                    <div class="stat-label">Vues</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $event->favorites_count ?? 0 }}</div>
                    <div class="stat-label">Favoris</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $event->days_remaining ?? 0 }}</div>
                    <div class="stat-label">Jours restants</div>
                </div>
            </div>

            @if(($event->status ?? 'draft') === 'published')
                <div class="alert alert-info">
                    ℹ️ Cet événement est publié. Les modifications importantes peuvent affecter les participants déjà inscrits.
                </div>
            @endif

            @if(($event->tickets_sold ?? 0) > 0)
                <div class="alert alert-warning">
                    ⚠️ Des billets ont déjà été vendus pour cet événement. Certaines modifications peuvent être limitées.
                </div>
            @endif

            <!-- Informations de base -->
            <div class="form-section">
                <h3 class="section-title">📝 Informations de Base</h3>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="title">Titre de l'événement *</label>
                        <input type="text" id="title" name="title" required placeholder="Ex: Concert Jazz en plein air" value="{{ old('title', $event->title ?? '') }}">
                        @error('title')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="short_description">Description courte *</label>
                        <textarea id="short_description" name="short_description" rows="2" required placeholder="Résumé en quelques lignes..." maxlength="200">{{ old('short_description', $event->short_description ?? '') }}</textarea>
                        @error('short_description')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="description">Description complète *</label>
                        <textarea id="description" name="description" rows="6" required placeholder="Décrivez votre événement en détail...">{{ old('description', $event->description ?? '') }}</textarea>
                        @error('description')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category_id">Catégorie *</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Sélectionner une catégorie</option>
                            @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $event->category_id ?? '') == $category->id ? 'selected' : '' }}>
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
                        <input type="datetime-local" id="start_date" name="start_date" required value="{{ old('start_date', isset($event->start_date) ? date('Y-m-d\TH:i', strtotime($event->start_date)) : '') }}">
                        @error('start_date')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="end_date">Date de fin *</label>
                        <input type="datetime-local" id="end_date" name="end_date" required value="{{ old('end_date', isset($event->end_date) ? date('Y-m-d\TH:i', strtotime($event->end_date)) : '') }}">
                        @error('end_date')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="timezone">Fuseau horaire</label>
                        <select id="timezone" name="timezone">
                            <option value="Africa/Porto-Novo" {{ old('timezone', $event->timezone ?? '') == 'Africa/Porto-Novo' ? 'selected' : '' }}>GMT+1 (Cotonou)</option>
                            <option value="Europe/Paris" {{ old('timezone', $event->timezone ?? '') == 'Europe/Paris' ? 'selected' : '' }}>GMT+1 (Paris)</option>
                            <option value="America/New_York" {{ old('timezone', $event->timezone ?? '') == 'America/New_York' ? 'selected' : '' }}>GMT-5 (New York)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="venue_type">Type de lieu *</label>
                        <select id="venue_type" name="venue_type" required>
                            <option value="">Sélectionner le type</option>
                            <option value="physical" {{ old('venue_type', $event->venue_type ?? '') == 'physical' ? 'selected' : '' }}>Physique</option>
                            <option value="virtual" {{ old('venue_type', $event->venue_type ?? '') == 'virtual' ? 'selected' : '' }}>Virtuel</option>
                            <option value="hybrid" {{ old('venue_type', $event->venue_type ?? '') == 'hybrid' ? 'selected' : '' }}>Hybride</option>
                        </select>
                        @error('venue_type')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group venue-field" id="venue_name_group">
                        <label for="venue_name">Nom du lieu</label>
                        <input type="text" id="venue_name" name="venue_name" placeholder="Ex: Salle des fêtes" value="{{ old('venue_name', $event->venue_name ?? '') }}">
                    </div>

                    <div class="form-group venue-field full-width" id="venue_address_group">
                        <label for="venue_address">Adresse complète</label>
                        <textarea id="venue_address" name="venue_address" rows="3" placeholder="Adresse, ville, pays...">{{ old('venue_address', $event->venue_address ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="max_capacity">Capacité maximale</label>
                        <input type="number" id="max_capacity" name="max_capacity" min="1" placeholder="Nombre de participants" value="{{ old('max_capacity', $event->max_capacity ?? '') }}">
                    </div>

                    <div class="form-group virtual-field" id="livestream_group" style="display: none;">
                        <label for="livestream_url">URL de diffusion</label>
                        <input type="url" id="livestream_url" name="livestream_url" placeholder="https://..." value="{{ old('livestream_url', $event->livestream_url ?? '') }}">
                    </div>
                </div>
            </div>

            <!-- Images -->
            <div class="form-section">
                <h3 class="section-title">🖼️ Images</h3>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Image de couverture</label>
                        @if(isset($event->cover_image) && $event->cover_image)
                            <img src="{{ asset('storage/' . $event->cover_image) }}" alt="Image actuelle" class="current-image">
                            <p><strong>Image actuelle</strong> - Sélectionnez une nouvelle image pour la remplacer</p>
                        @endif
                        <div class="image-upload" id="coverUpload">
                            <div class="upload-icon">📷</div>
                            <p><strong>Cliquez pour sélectionner</strong> une nouvelle image</p>
                            <p>Format: JPG, PNG, WebP (max 5MB)</p>
                            <input type="file" id="cover_image" name="cover_image" accept="image/*" style="display: none;">
                            <img id="coverPreview" class="image-preview" alt="Aperçu" style="display: none; max-width: 200px; margin-top: 15px; border-radius: 12px;">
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
                            <option value="public" {{ old('visibility', $event->visibility ?? '') == 'public' ? 'selected' : '' }}>Public</option>
                            <option value="private" {{ old('visibility', $event->visibility ?? '') == 'private' ? 'selected' : '' }}>Privé</option>
                            <option value="unlisted" {{ old('visibility', $event->visibility ?? '') == 'unlisted' ? 'selected' : '' }}>Non répertorié</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="registration_deadline">Date limite d'inscription</label>
                        <input type="datetime-local" id="registration_deadline" name="registration_deadline" value="{{ old('registration_deadline', isset($event->registration_deadline) ? date('Y-m-d\TH:i', strtotime($event->registration_deadline)) : '') }}">
                    </div>

                    <div class="form-group full-width">
                        <label>Tags</label>
                        <div class="tag-input" id="tagContainer">
                            <input type="text" id="tagInput" placeholder="Tapez un tag et appuyez sur Entrée">
                        </div>
                        <input type="hidden" id="tags" name="tags" value="{{ old('tags', isset($event->tags) ? (is_array($event->tags) ? json_encode($event->tags) : $event->tags) : '') }}">
                    </div>

                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="featured" name="featured" value="1" {{ old('featured', $event->featured ?? false) ? 'checked' : '' }}>
                            <label for="featured">Événement à la une</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="is_recurring" name="is_recurring" value="1" {{ old('is_recurring', $event->is_recurring ?? false) ? 'checked' : '' }}>
                            <label for="is_recurring">Événement récurrent</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="btn-group">
                <a href="{{ route('organizer.events.index') }}" class="btn btn-secondary">
                    ← Retour à la liste
                </a>

                @if(($event->status ?? 'draft') === 'published')
                    <button type="submit" name="action" value="unpublish" class="btn btn-danger">
                        📥 Dépublier
                    </button>
                @endif

                @if(($event->status ?? 'draft') === 'draft')
                    <button type="submit" name="status" value="published" class="btn btn-success">
                        🚀 Publier
                    </button>
                @endif

                <button type="submit" name="action" value="update" class="btn btn-primary">
                    💾 Sauvegarder les modifications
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

            // Charger les tags existants
            const existingTags = tagsHidden.value;
            if (existingTags) {
                try {
                    tags = JSON.parse(existingTags);
                    updateTagsDisplay();
                } catch (e) {
                    // Si ce n'est pas du JSON, traiter comme une chaîne simple
                    if (existingTags.trim()) {
                        tags = existingTags.split(',').map(tag => tag.trim()).filter(tag => tag);
                        updateTagsDisplay();
                        updateHiddenField();
                    }
                }
            }
        });
    </script>
</body>
</html>
