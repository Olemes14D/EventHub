<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Événement - Event World</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Styles CSS inchangés pour le formulaire à étapes */
        :root {
            --primary-light: #6a62e7;
            --primary-dark: #5f54d1;
            --secondary-bg: #f8faff;
            --text-dark: #1f2937;
            --text-medium: #4b5563;
            --border-color: #e0e7eb;
            --shadow-light: rgba(0, 0, 0, 0.05);
            --shadow-medium: rgba(0, 0, 0, 0.1);
            --progress-bar-bg: #e0e0e0;
            --progress-bar-fill: var(--primary-light);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #e0f2f7 0%, #d1e9f0 100%);
            min-height: 100vh;
            padding: 30px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .container {
            max-width: 900px;
            width: 100%;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px var(--shadow-medium);
            overflow: hidden;
            border: 1px solid #e0e0e0;
            position: relative;
        }

        .header {
            background: linear-gradient(135deg, var(--primary-light), var(--primary-dark));
            padding: 40px 30px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .header p {
            opacity: 0.95;
            font-size: 1rem;
            font-weight: 300;
        }

        .progress-bar-container {
            padding: 20px 30px 0;
            background: #ffffff;
            border-bottom: 1px solid #e0e0e0;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background-color: var(--progress-bar-bg);
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .progress-bar-fill {
            height: 100%;
            width: 0%;
            background-color: var(--progress-bar-fill);
            border-radius: 4px;
            transition: width 0.5s ease-in-out;
        }

        .step-indicators {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding: 0 10px;
        }

        .step-indicator {
            font-size: 0.85rem;
            color: var(--text-medium);
            font-weight: 500;
            opacity: 0.6;
            transition: opacity 0.3s ease;
            text-align: center;
            flex: 1;
            position: relative;
        }
        .step-indicator.active {
            opacity: 1;
            color: var(--primary-dark);
            font-weight: 600;
        }
        .step-indicator::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 8px;
            height: 8px;
            background-color: var(--progress-bar-bg);
            border-radius: 50%;
            transition: background-color 0.3s ease;
        }
        .step-indicator.active::after {
            background-color: var(--primary-dark);
        }
        .step-indicator span {
            display: block;
            margin-top: 10px;
        }

        .form-container {
            padding: 30px;
        }

        .form-step {
            display: none;
            animation: fadeIn 0.5s ease-out;
        }

        .form-step.active {
            display: block;
        }

        .form-section {
            margin-bottom: 30px;
            padding: 25px;
            background: var(--secondary-bg);
            border-radius: 12px;
            border: 1px solid #eef2f5;
            box-shadow: 0 4px 15px var(--shadow-light);
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px dashed #cfd8dc;
            padding-bottom: 15px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            font-weight: 500;
            color: var(--text-medium);
            font-size: 0.9rem;
            margin-bottom: 2px;
        }

        input, textarea, select {
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: #ffffff;
            color: var(--text-dark);
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(106, 98, 231, 0.1);
            transform: translateY(-1px);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .image-upload {
            border: 2px dashed var(--border-color);
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #fdfefe;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 150px;
        }

        .image-upload:hover {
            border-color: var(--primary-light);
            background: rgba(106, 98, 231, 0.03);
        }

        .image-upload.dragover {
            border-color: var(--primary-dark);
            background: rgba(106, 98, 231, 0.08);
            transform: scale(1.01);
        }

        .upload-icon {
            font-size: 2.5rem;
            color: #aeb4c0;
            margin-bottom: 10px;
        }

        .image-upload p {
            font-size: 0.85rem;
            color: var(--text-medium);
        }

        .image-upload strong {
            color: var(--primary-dark);
        }

        .image-preview {
            max-width: 150px;
            max-height: 150px;
            border-radius: 8px;
            margin-top: 15px;
            display: none;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 8px var(--shadow-light);
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            background: rgba(106, 98, 231, 0.03);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid rgba(106, 98, 231, 0.1);
        }

        .checkbox-group:hover {
            background: rgba(106, 98, 231, 0.06);
        }

        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin: 0;
            accent-color: var(--primary-dark);
        }

        .btn-group {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-width: 140px;
            justify-content: center;
            box-shadow: 0 2px 8px var(--shadow-light);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-light), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 15px rgba(95, 84, 209, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(95, 84, 209, 0.4);
        }

        .btn-secondary {
            background: #f0f4f7;
            color: var(--text-medium);
            border: 1px solid #d8e0e7;
        }

        .btn-secondary:hover {
            background: #e2e8ed;
            transform: translateY(-1px);
        }

        .btn-draft {
            background: linear-gradient(135deg, #f9a825, #f57f17);
            color: white;
            box-shadow: 0 4px 15px rgba(249, 168, 37, 0.3);
        }

        .btn-draft:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(249, 168, 37, 0.4);
        }

        .tag-input {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding: 8px 10px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            min-height: 45px;
            align-items: center;
            background: white;
            transition: all 0.2s ease;
        }

        .tag-input:focus-within {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(106, 98, 231, 0.1);
        }

        .tag {
            background: var(--primary-light);
            color: white;
            padding: 4px 10px;
            border-radius: 16px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 4px;
            animation: fadeIn 0.3s ease;
        }

        .tag-remove {
            cursor: pointer;
            font-weight: bold;
            opacity: 0.7;
            font-size: 0.9em;
        }

        .tag-remove:hover {
            opacity: 1;
        }

        #tagInput {
            border: none;
            outline: none;
            flex: 1;
            min-width: 80px;
            padding: 2px;
            background: transparent;
            font-size: 0.95rem;
        }

        .error {
            color: #ef4444;
            font-size: 0.85rem;
            margin-top: 4px;
        }

        .loading {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .spinner {
            width: 45px;
            height: 45px;
            border: 4px solid rgba(255, 255, 255, 0.4);
            border-top: 4px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Styles spécifiques pour les types de billets */
        .ticket-type-group {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            position: relative;
        }
        .ticket-type-group .remove-ticket-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            font-size: 1.2rem;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .ticket-type-group .remove-ticket-btn:hover {
            background: #dc2626;
        }
        .add-ticket-btn {
            background: var(--primary-light);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 20px;
            font-weight: 600;
            transition: background 0.2s ease;
        }
        .add-ticket-btn:hover {
            background: var(--primary-dark);
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            .container {
                border-radius: 12px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .btn-group {
                flex-direction: column;
                gap: 10px;
            }
            .header h1 {
                font-size: 1.8rem;
            }
            .form-container {
                padding: 20px;
            }
            .form-section {
                padding: 20px;
                margin-bottom: 25px;
            }
            .btn {
                width: 100%;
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

        <div class="progress-bar-container">
            <div class="progress-bar">
                <div class="progress-bar-fill" style="width: 0%;"></div>
            </div>
            <div class="step-indicators">
                <div class="step-indicator active" data-step="1"><span>Informations de Base</span></div>
                <div class="step-indicator" data-step="2"><span>Date & Lieu</span></div>
                <div class="step-indicator" data-step="3"><span>Média & Billets</span></div>
                <div class="step-indicator" data-step="4"><span>Configuration</span></div>
            </div>
        </div>

        {{-- L'action du formulaire pointe vers la route 'store' --}}
        <form class="form-container" id="eventForm" action="{{ route('organizer.events.index') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-step active" data-step="1">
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
                            <textarea id="short_description" name="short_description" rows="2" required placeholder="Résumé en quelques lignes..." maxlength="500">{{ old('short_description') }}</textarea>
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
                            <label for="category_id_v2">Catégorie *</label>
                            <select id="category_id_v2" name="category_id" required>
                                <option value="">Sélectionner une catégorie</option>

                                @foreach($categories->whereNull('parent_id') as $parentCategory)
                                    <optgroup label="{{ $parentCategory->name }}">
                                        <!-- Option pour la catégorie principale -->
                                        <option value="{{ $parentCategory->id }}"
                                                {{ old('category_id') == $parentCategory->id ? 'selected' : '' }}>
                                            Général - {{ $parentCategory->name }}
                                        </option>

                                        <!-- Sous-catégories -->
                                        @foreach($parentCategory->children as $subCategory)
                                            <option value="{{ $subCategory->id }}"
                                                    {{ old('category_id') == $subCategory->id ? 'selected' : '' }}>
                                                {{ $subCategory->name }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            <div class="form-step" data-step="2">
                <div class="form-section">
                    <h3 class="section-title">📅 Date et Lieu</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="start_date">Date et heure de début *</label>
                            <input type="datetime-local" id="start_date" name="start_date" required value="{{ old('start_date') }}">
                            @error('start_date')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="end_date">Date et heure de fin *</label>
                            <input type="datetime-local" id="end_date" name="end_date" required value="{{ old('end_date') }}">
                            @error('end_date')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="timezone">Fuseau horaire *</label>
                            <select id="timezone" name="timezone" required>
                                <option value="">Sélectionner un fuseau horaire</option>
                                <option value="Africa/Porto-Novo" {{ old('timezone') == 'Africa/Porto-Novo' ? 'selected' : '' }}>GMT+1 (Cotonou)</option>
                                <option value="Europe/Paris" {{ old('timezone') == 'Europe/Paris' ? 'selected' : '' }}>GMT+1 (Paris)</option>
                                <option value="America/New_York" {{ old('timezone') == 'America/New_York' ? 'selected' : '' }}>GMT-5 (New York)</option>
                                {{-- Ajoutez d'autres fuseaux horaires pertinents --}}
                            </select>
                            @error('timezone')
                                <span class="error">{{ $message }}</span>
                            @enderror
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
                            @error('venue_name')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group venue-field full-width" id="venue_address_group">
                            <label for="venue_address">Adresse complète</label>
                            <textarea id="venue_address" name="venue_address" rows="3" placeholder="Numéro, rue, quartier..." class="full-width">{{ old('venue_address') }}</textarea>
                            @error('venue_address')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group venue-field" id="venue_city_group">
                            <label for="venue_city">Ville</label>
                            <input type="text" id="venue_city" name="venue_city" placeholder="Ex: Cotonou" value="{{ old('venue_city') }}">
                            @error('venue_city')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group venue-field" id="venue_country_group">
                            <label for="venue_country">Pays</label>
                            <input type="text" id="venue_country" name="venue_country" placeholder="Ex: Bénin" value="{{ old('venue_country') }}">
                            @error('venue_country')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group venue-field" id="latitude_group">
                            <label for="latitude">Latitude (optionnel)</label>
                            <input type="number" step="0.000001" id="latitude" name="latitude" placeholder="Ex: 6.37" value="{{ old('latitude') }}">
                            @error('latitude')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group venue-field" id="longitude_group">
                            <label for="longitude">Longitude (optionnel)</label>
                            <input type="number" step="0.000001" id="longitude" name="longitude" placeholder="Ex: 2.42" value="{{ old('longitude') }}">
                            @error('longitude')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="max_capacity">Capacité maximale (optionnel)</label>
                            <input type="number" id="max_capacity" name="max_capacity" min="1" placeholder="Nombre de participants" value="{{ old('max_capacity') }}">
                            @error('max_capacity')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group virtual-field full-width" id="livestream_group" style="display: none;">
                            <label for="livestream_url">URL de diffusion en direct</label>
                            <input type="url" id="livestream_url" name="livestream_url" placeholder="https://..." value="{{ old('livestream_url') }}">
                            @error('livestream_url')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-step" data-step="3">
                <div class="form-section">
                    <h3 class="section-title">🖼️ Images</h3>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>Image de couverture *</label>
                            <div class="image-upload" id="coverUpload">
                                <div class="upload-icon">📷</div>
                                <p><strong>Cliquez pour sélectionner</strong> ou glissez-déposez une image</p>
                                <p>Format: JPG, PNG, WebP (max 2MB)</p>
                                <input type="file" id="cover_image" name="cover_image" accept="image/*" style="display: none;">
                                <img id="coverPreview" class="image-preview" alt="Aperçu">
                            </div>
                            @error('cover_image')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full-width">
                            <label>Galerie d'images (optionnel)</label>
                            <div class="image-upload" id="galleryUpload">
                                <div class="upload-icon">📸</div>
                                <p><strong>Cliquez pour sélectionner</strong> ou glissez-déposez plusieurs images</p>
                                <p>Format: JPG, PNG, WebP (max 2MB par image)</p>
                                <input type="file" id="gallery" name="gallery[]" accept="image/*" multiple style="display: none;">
                                <div id="galleryPreviews" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px;">
                                    {{-- Les aperçus de la galerie seront ajoutés ici par JS --}}
                                </div>
                            </div>
                            @error('gallery')
                                <span class="error">{{ $message }}</span>
                            @enderror
                            @error('gallery.*')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3 class="section-title">🎫 Types de Billets</h3>
                    <div id="ticketTypesContainer">
                        {{-- Les types de billets seront ajoutés ici par JS --}}
                        {{-- Exemple de structure pour un type de billet --}}
                        {{-- Le JavaScript ajoutera des index dynamiques comme ticket_types[0][name] --}}
                        {{-- Si old('ticket_types') existe, pré-remplir les champs ici --}}
                        @if(old('ticket_types'))
                            @foreach(old('ticket_types') as $index => $ticketType)
                                <div class="ticket-type-group" data-ticket-index="{{ $index }}">
                                    <button type="button" class="remove-ticket-btn" onclick="removeTicketType(this)">×</button>
                                    <div class="form-grid">
                                        <div class="form-group">
                                            <label for="ticket_types[{{ $index }}][name]">Nom du billet *</label>
                                            <input type="text" name="ticket_types[{{ $index }}][name]" required value="{{ $ticketType['name'] ?? '' }}">
                                            @error("ticket_types.$index.name")<span class="error">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="ticket_types[{{ $index }}][price]">Prix *</label>
                                            <input type="number" step="0.01" name="ticket_types[{{ $index }}][price]" required min="0" value="{{ $ticketType['price'] ?? '' }}">
                                            @error("ticket_types.$index.price")<span class="error">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="ticket_types[{{ $index }}][currency]">Devise *</label>
                                            <input type="text" name="ticket_types[{{ $index }}][currency]" required maxlength="3" placeholder="Ex: XOF, EUR, USD" value="{{ $ticketType['currency'] ?? 'XOF' }}">
                                            @error("ticket_types.$index.currency")<span class="error">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="ticket_types[{{ $index }}][quantity_available]">Quantité disponible *</label>
                                            <input type="number" name="ticket_types[{{ $index }}][quantity_available]" required min="1" value="{{ $ticketType['quantity_available'] ?? '' }}">
                                            @error("ticket_types.$index.quantity_available")<span class="error">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="ticket_types[{{ $index }}][sale_start_date]">Début des ventes</label>
                                            <input type="datetime-local" name="ticket_types[{{ $index }}][sale_start_date]" value="{{ $ticketType['sale_start_date'] ?? '' }}">
                                            @error("ticket_types.$index.sale_start_date")<span class="error">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="ticket_types[{{ $index }}][sale_end_date]">Fin des ventes</label>
                                            <input type="datetime-local" name="ticket_types[{{ $index }}][sale_end_date]" value="{{ $ticketType['sale_end_date'] ?? '' }}">
                                            @error("ticket_types.$index.sale_end_date")<span class="error">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="ticket_types[{{ $index }}][min_quantity_per_order]">Min. par commande</label>
                                            <input type="number" name="ticket_types[{{ $index }}][min_quantity_per_order]" min="1" value="{{ $ticketType['min_quantity_per_order'] ?? '' }}">
                                            @error("ticket_types.$index.min_quantity_per_order")<span class="error">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="ticket_types[{{ $index }}][max_quantity_per_order]">Max. par commande</label>
                                            <input type="number" name="ticket_types[{{ $index }}][max_quantity_per_order]" min="1" value="{{ $ticketType['max_quantity_per_order'] ?? '' }}">
                                            @error("ticket_types.$index.max_quantity_per_order")<span class="error">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="ticket_types[{{ $index }}][access_type]">Type d'accès *</label>
                                            <select name="ticket_types[{{ $index }}][access_type]" required>
                                                <option value="">Sélectionner</option>
                                                <option value="physical" {{ ($ticketType['access_type'] ?? '') == 'physical' ? 'selected' : '' }}>Physique</option>
                                                <option value="virtual" {{ ($ticketType['access_type'] ?? '') == 'virtual' ? 'selected' : '' }}>Virtuel</option>
                                                <option value="both" {{ ($ticketType['access_type'] ?? '') == 'both' ? 'selected' : '' }}>Les deux</option>
                                            </select>
                                            @error("ticket_types.$index.access_type")<span class="error">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="form-group full-width">
                                            <label for="ticket_types[{{ $index }}][description]">Description du billet</label>
                                            <textarea name="ticket_types[{{ $index }}][description]" rows="2">{{ $ticketType['description'] ?? '' }}</textarea>
                                            @error("ticket_types.$index.description")<span class="error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            {{-- Si pas d'old data, ajouter un template vide par défaut --}}
                            <div class="ticket-type-group" data-ticket-index="0">
                                <button type="button" class="remove-ticket-btn" onclick="removeTicketType(this)">×</button>
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label for="ticket_types[0][name]">Nom du billet *</label>
                                        <input type="text" name="ticket_types[0][name]" required placeholder="Ex: Billet Standard">
                                    </div>
                                    <div class="form-group">
                                        <label for="ticket_types[0][price]">Prix *</label>
                                        <input type="number" step="0.01" name="ticket_types[0][price]" required min="0" placeholder="Ex: 25.00">
                                    </div>
                                    <div class="form-group">
                                        <label for="ticket_types[0][currency]">Devise *</label>
                                        <input type="text" name="ticket_types[0][currency]" required maxlength="3" placeholder="Ex: XOF, EUR, USD" value="XOF">
                                    </div>
                                    <div class="form-group">
                                        <label for="ticket_types[0][quantity_available]">Quantité disponible *</label>
                                        <input type="number" name="ticket_types[0][quantity_available]" required min="1" placeholder="Ex: 100">
                                    </div>
                                    <div class="form-group">
                                        <label for="ticket_types[0][sale_start_date]">Début des ventes</label>
                                        <input type="datetime-local" name="ticket_types[0][sale_start_date]">
                                    </div>
                                    <div class="form-group">
                                        <label for="ticket_types[0][sale_end_date]">Fin des ventes</label>
                                        <input type="datetime-local" name="ticket_types[0][sale_end_date]">
                                    </div>
                                    <div class="form-group">
                                        <label for="ticket_types[0][min_quantity_per_order]">Min. par commande (optionnel)</label>
                                        <input type="number" name="ticket_types[0][min_quantity_per_order]" min="1" placeholder="Ex: 1">
                                    </div>
                                    <div class="form-group">
                                        <label for="ticket_types[0][max_quantity_per_order]">Max. par commande (optionnel)</label>
                                        <input type="number" name="ticket_types[0][max_quantity_per_order]" min="1" placeholder="Ex: 10">
                                    </div>
                                    <div class="form-group">
                                        <label for="ticket_types[0][access_type]">Type d'accès *</label>
                                        <select name="ticket_types[0][access_type]" required>
                                            <option value="">Sélectionner</option>
                                            <option value="physical">Physique</option>
                                            <option value="virtual">Virtuel</option>
                                            <option value="both">Les deux</option>
                                        </select>
                                    </div>
                                    <div class="form-group full-width">
                                        <label for="ticket_types[0][description]">Description du billet (optionnel)</label>
                                        <textarea name="ticket_types[0][description]" rows="2" placeholder="Informations supplémentaires sur ce type de billet..."></textarea>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <button type="button" class="btn add-ticket-btn" id="addTicketTypeBtn">
                        ➕ Ajouter un type de billet
                    </button>
                    @error('ticket_types')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-step" data-step="4">
                <div class="form-section">
                    <h3 class="section-title">⚙️ Configuration</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="visibility">Visibilité *</label>
                            <select id="visibility" name="visibility" required>
                                <option value="public" {{ old('visibility') == 'public' ? 'selected' : '' }}>Public (Visible par tous)</option>
                                <option value="private" {{ old('visibility') == 'private' ? 'selected' : '' }}>Privé (Accessible via lien direct seulement)</option>
                                <option value="unlisted" {{ old('visibility') == 'unlisted' ? 'selected' : '' }}>Non répertorié (Non visible dans les recherches)</option>
                            </select>
                            @error('visibility')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="registration_deadline">Date limite d'inscription (optionnel)</label>
                            <input type="datetime-local" id="registration_deadline" name="registration_deadline" value="{{ old('registration_deadline') }}">
                            @error('registration_deadline')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full-width">
                            <label>Tags (mots-clés pour la recherche)</label>
                            <div class="tag-input" id="tagContainer">
                                <input type="text" id="tagInput" placeholder="Ajouter un tag et appuyer sur Entrée">
                            </div>
                            {{-- Le champ caché `tags` contiendra le JSON des tags --}}
                            <input type="hidden" id="tags" name="tags" value="{{ old('tags') ? htmlspecialchars(old('tags')) : '' }}">
                            @error('tags')
                                <span class="error">{{ $message }}</span>
                            @enderror
                            @error('tags.*')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="is_recurring">Événement récurrent ?</label>
                            <div class="checkbox-group">
                                <input type="checkbox" id="is_recurring" name="is_recurring" value="1" {{ old('is_recurring') ? 'checked' : '' }}>
                                <label for="is_recurring">Oui, cet événement se répète</label>
                            </div>
                            @error('is_recurring')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full-width" id="recurrence_pattern_group" style="display: none;">
                            <label for="recurrence_pattern">Modèle de récurrence (JSON, avancé)</label>
                            <textarea id="recurrence_pattern" name="recurrence_pattern" rows="3" placeholder='Ex: {"frequency": "weekly", "days": ["mon", "wed"], "until": "2025-12-31"}'>{{ old('recurrence_pattern') }}</textarea>
                            @error('recurrence_pattern')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="featured">Mettre en avant l'événement ?</label>
                            <div class="checkbox-group">
                                <input type="checkbox" id="featured" name="featured" value="1" {{ old('featured') ? 'checked' : '' }}>
                                <label for="featured">Afficher sur la page d'accueil / sections spéciales</label>
                            </div>
                            @error('featured')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="btn-group">
                <button type="button" class="btn btn-secondary" id="prevBtn" style="display: none;">
                    ← Précédent
                </button>
                <button type="button" class="btn btn-primary" id="nextBtn">
                    Suivant →
                </button>
                <button type="submit" name="status" value="draft" class="btn btn-draft" id="draftBtn" style="display: none;">
                    💾 Sauvegarder comme brouillon
                </button>
                <button type="submit" name="status" value="published" class="btn btn-primary" id="submitBtn" style="display: none;">
                    🚀 Publier l'événement
                </button>
            </div>
        </form>
    </div>

    <div class="loading" id="loading">
        <div class="spinner"></div>
    </div>

    <script>
        let currentStep = 1;
        const formSteps = document.querySelectorAll('.form-step');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const draftBtn = document.getElementById('draftBtn');
        const submitBtn = document.getElementById('submitBtn');
        const progressBarFill = document.querySelector('.progress-bar-fill');
        const stepIndicators = document.querySelectorAll('.step-indicator');

        function updateFormSteps() {
            formSteps.forEach(step => {
                step.classList.remove('active');
                if (parseInt(step.dataset.step) === currentStep) {
                    step.classList.add('active');
                }
            });

            stepIndicators.forEach(indicator => {
                indicator.classList.remove('active');
                // Active all indicators up to the current step
                if (parseInt(indicator.dataset.step) <= currentStep) {
                     indicator.classList.add('active');
                }
            });

            // Update button visibility
            prevBtn.style.display = (currentStep === 1) ? 'none' : 'flex';
            nextBtn.style.display = (currentStep === formSteps.length) ? 'none' : 'flex';
            draftBtn.style.display = (currentStep === formSteps.length) ? 'flex' : 'none';
            submitBtn.style.display = (currentStep === formSteps.length) ? 'flex' : 'none';

            // Update progress bar
            const progress = (currentStep - 1) / (formSteps.length - 1) * 100;
            progressBarFill.style.width = `${progress}%`;
        }

        // Function to validate current step before proceeding
        function validateStep(step) {
            let isValid = true;
            const currentStepElement = document.querySelector(`.form-step[data-step="${step}"]`);
            const requiredInputs = currentStepElement.querySelectorAll('[required]');

            requiredInputs.forEach(input => {
                // For file inputs, check if files exist or if old value indicates a file was uploaded
                if (input.type === 'file') {
                    // If it's the cover image and no file is selected and no old value
                    if (input.id === 'cover_image' && (!input.files || input.files.length === 0) && !@json(old('cover_image'))) {
                        isValid = false;
                        input.reportValidity();
                    }
                    // For gallery, it's nullable, so no required check needed here for actual files.
                    // Validation for gallery is typically on server side for each file.
                } else if (!input.value.trim()) {
                    isValid = false;
                    input.reportValidity(); // Show native browser validation message
                }
            });

            // Special validation for ticket types
            if (step === 3) {
                const ticketTypeGroups = document.querySelectorAll('#ticketTypesContainer .ticket-type-group');
                if (ticketTypeGroups.length === 0) {
                    isValid = false;
                    alert('Veuillez ajouter au moins un type de billet.'); // Custom alert for no ticket types
                } else {
                    ticketTypeGroups.forEach((group, index) => {
                        const ticketName = group.querySelector(`[name="ticket_types[${index}][name]"]`);
                        const ticketPrice = group.querySelector(`[name="ticket_types[${index}][price]"]`);
                        const ticketCurrency = group.querySelector(`[name="ticket_types[${index}][currency]"]`);
                        const ticketQuantity = group.querySelector(`[name="ticket_types[${index}][quantity_available]"]`);
                        const ticketAccessType = group.querySelector(`[name="ticket_types[${index}][access_type]"]`);

                        if (!ticketName.value.trim()) { isValid = false; ticketName.reportValidity(); }
                        if (!ticketPrice.value.trim() || isNaN(parseFloat(ticketPrice.value))) { isValid = false; ticketPrice.reportValidity(); }
                        if (!ticketCurrency.value.trim()) { isValid = false; ticketCurrency.reportValidity(); }
                        if (!ticketQuantity.value.trim() || isNaN(parseInt(ticketQuantity.value))) { isValid = false; ticketQuantity.reportValidity(); }
                        if (!ticketAccessType.value) { isValid = false; ticketAccessType.reportValidity(); }
                    });
                }
            }

            return isValid;
        }

        nextBtn.addEventListener('click', () => {
            if (validateStep(currentStep)) {
                if (currentStep < formSteps.length) {
                    currentStep++;
                    updateFormSteps();
                }
            }
        });

        prevBtn.addEventListener('click', () => {
            if (currentStep > 1) {
                currentStep--;
                updateFormSteps();
            }
        });

        // Initial setup
        updateFormSteps();

        /* --- LOGIQUE SPÉCIFIQUE DES CHAMPS --- */

        // Gestion des tags
        const tagContainer = document.getElementById('tagContainer');
        const tagInput = document.getElementById('tagInput');
        const tagsHidden = document.getElementById('tags');
        let tags = [];

        // Initialiser les tags si des valeurs existent (par ex. après une erreur de validation)
        if (tagsHidden.value) {
            try {
                tags = JSON.parse(tagsHidden.value);
                updateTagsDisplay();
            } catch (e) {
                console.error("Erreur de parsing des tags existants:", e);
                tags = []; // Reset if parsing fails
            }
        }

        tagInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addTag(this.value.trim());
                this.value = '';
            }
        });

        function addTag(tagText) {
            if (tagText && !tags.includes(tagText) && tagText.length <= 50) { // Max length from DB schema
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
            // Supprime tous les tags existants sauf l'input
            Array.from(tagContainer.children).forEach(child => {
                if (child !== tagInput) {
                    child.remove();
                }
            });

            // Ajoute les tags depuis le tableau 'tags'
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


        // Gestion du type de lieu (physical, virtual, hybrid)
        const venueTypeSelect = document.getElementById('venue_type');
        const venueFields = document.querySelectorAll('.venue-field');
        const virtualFields = document.querySelectorAll('.virtual-field');

        function toggleVenueFields() {
            const type = venueTypeSelect.value;

            venueFields.forEach(field => {
                // Physical or Hybrid needs venue name/address
                field.style.display = (type === 'physical' || type === 'hybrid') ? 'flex' : 'none';
                const input = field.querySelector('input, textarea, select');
                if (input) input.required = (type === 'physical' || type === 'hybrid');
            });

            virtualFields.forEach(field => {
                // Virtual or Hybrid needs livestream URL
                field.style.display = (type === 'virtual' || type === 'hybrid') ? 'flex' : 'none';
                const input = field.querySelector('input, textarea, select');
                if (input) input.required = (type === 'virtual' || type === 'hybrid');
            });
        }

        venueTypeSelect.addEventListener('change', toggleVenueFields);
        document.addEventListener('DOMContentLoaded', toggleVenueFields); // Initial call on load


        // Gestion de l'upload d'image de couverture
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
            } else {
                coverPreview.style.display = 'none';
                coverPreview.src = '';
            }
        });

        function previewImage(file, previewElement) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewElement.src = e.target.result;
                previewElement.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }

        // Gestion de l'upload de la galerie d'images
        const galleryUpload = document.getElementById('galleryUpload');
        const galleryInput = document.getElementById('gallery');
        const galleryPreviewsContainer = document.getElementById('galleryPreviews');

        galleryUpload.addEventListener('click', () => galleryInput.click());

        galleryUpload.addEventListener('dragover', (e) => {
            e.preventDefault();
            galleryUpload.classList.add('dragover');
        });

        galleryUpload.addEventListener('dragleave', () => {
            galleryUpload.classList.remove('dragover');
        });

        galleryUpload.addEventListener('drop', (e) => {
            e.preventDefault();
            galleryUpload.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                galleryInput.files = files; // Assign files directly
                previewGalleryImages(files);
            }
        });

        galleryInput.addEventListener('change', function() {
            previewGalleryImages(this.files);
        });

        function previewGalleryImages(files) {
            galleryPreviewsContainer.innerHTML = ''; // Clear existing previews
            if (files.length > 0) {
                Array.from(files).forEach(file => {
                    const img = document.createElement('img');
                    img.className = 'image-preview';
                    img.style.display = 'block';
                    img.style.marginRight = '10px';
                    img.style.marginBottom = '10px';
                    previewImage(file, img); // Use existing previewImage function
                    galleryPreviewsContainer.appendChild(img);
                });
            }
        }


        // Gestion des types de billets (Ajouter/Supprimer)
        const ticketTypesContainer = document.getElementById('ticketTypesContainer');
        const addTicketTypeBtn = document.getElementById('addTicketTypeBtn');
        let ticketTypeIndex = document.querySelectorAll('.ticket-type-group').length > 0
            ? Math.max(...Array.from(document.querySelectorAll('.ticket-type-group')).map(el => parseInt(el.dataset.ticketIndex))) + 1
            : 0; // Start at 0 if no old data, else find max index + 1


        function addTicketType() {
            const newIndex = ticketTypeIndex++;
            const template = `
                <div class="ticket-type-group" data-ticket-index="${newIndex}">
                    <button type="button" class="remove-ticket-btn" onclick="removeTicketType(this)">×</button>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="ticket_types[${newIndex}][name]">Nom du billet *</label>
                            <input type="text" name="ticket_types[${newIndex}][name]" required placeholder="Ex: Billet Standard">
                        </div>
                        <div class="form-group">
                            <label for="ticket_types[${newIndex}][price]">Prix *</label>
                            <input type="number" step="0.01" name="ticket_types[${newIndex}][price]" required min="0" placeholder="Ex: 25.00">
                        </div>
                        <div class="form-group">
                            <label for="ticket_types[${newIndex}][currency]">Devise *</label>
                            <input type="text" name="ticket_types[${newIndex}][currency]" required maxlength="3" placeholder="Ex: XOF, EUR, USD" value="XOF">
                        </div>
                        <div class="form-group">
                            <label for="ticket_types[${newIndex}][quantity_available]">Quantité disponible *</label>
                            <input type="number" name="ticket_types[${newIndex}][quantity_available]" required min="1" placeholder="Ex: 100">
                        </div>
                        <div class="form-group">
                            <label for="ticket_types[${newIndex}][sale_start_date]">Début des ventes</label>
                            <input type="datetime-local" name="ticket_types[${newIndex}][sale_start_date]">
                        </div>
                        <div class="form-group">
                            <label for="ticket_types[${newIndex}][sale_end_date]">Fin des ventes</label>
                            <input type="datetime-local" name="ticket_types[${newIndex}][sale_end_date]">
                        </div>
                        <div class="form-group">
                            <label for="ticket_types[${newIndex}][min_quantity_per_order]">Min. par commande (optionnel)</label>
                            <input type="number" name="ticket_types[${newIndex}][min_quantity_per_order]" min="1" placeholder="Ex: 1">
                        </div>
                        <div class="form-group">
                            <label for="ticket_types[${newIndex}][max_quantity_per_order]">Max. par commande (optionnel)</label>
                            <input type="number" name="ticket_types[${newIndex}][max_quantity_per_order]" min="1" placeholder="Ex: 10">
                        </div>
                        <div class="form-group">
                            <label for="ticket_types[${newIndex}][access_type]">Type d'accès *</label>
                            <select name="ticket_types[${newIndex}][access_type]" required>
                                <option value="">Sélectionner</option>
                                <option value="physical">Physique</option>
                                <option value="virtual">Virtuel</option>
                                <option value="both">Les deux</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label for="ticket_types[${newIndex}][description]">Description du billet (optionnel)</label>
                            <textarea name="ticket_types[${newIndex}][description]" rows="2" placeholder="Informations supplémentaires sur ce type de billet..."></textarea>
                        </div>
                    </div>
                </div>
            `;
            ticketTypesContainer.insertAdjacentHTML('beforeend', template);
        }

        // Fonction globale pour être appelée par onclick
        window.removeTicketType = function(button) {
            button.closest('.ticket-type-group').remove();
        }

        addTicketTypeBtn.addEventListener('click', addTicketType);

        // Initialisation si aucune donnée old('ticket_types') n'est présente
        document.addEventListener('DOMContentLoaded', () => {
            if (!ticketTypesContainer.querySelector('.ticket-type-group')) {
                // If there are no existing ticket type groups (e.g., first load or no old input)
                // Add one default ticket type
                addTicketType();
            }
        });


        // Gestion de la récurrence
        const isRecurringCheckbox = document.getElementById('is_recurring');
        const recurrencePatternGroup = document.getElementById('recurrence_pattern_group');
        const recurrencePatternInput = document.getElementById('recurrence_pattern');

        function toggleRecurrencePattern() {
            if (isRecurringCheckbox.checked) {
                recurrencePatternGroup.style.display = 'flex';
                // recurrencePatternInput.required = true; // Make required if you enforce it
            } else {
                recurrencePatternGroup.style.display = 'none';
                // recurrencePatternInput.required = false;
            }
        }

        isRecurringCheckbox.addEventListener('change', toggleRecurrencePattern);
        document.addEventListener('DOMContentLoaded', toggleRecurrencePattern); // Call on load


        // Validation des dates
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');
        const registrationDeadline = document.getElementById('registration_deadline');

        function updateDateConstraints() {
            const now = new Date();
            const year = now.getFullYear();
            const month = (now.getMonth() + 1).toString().padStart(2, '0');
            const day = now.getDate().toString().padStart(2, '0');
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const currentDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;

            startDate.min = currentDateTime;

            if (startDate.value) {
                endDate.min = startDate.value;
                if (endDate.value < startDate.value) {
                    endDate.value = startDate.value;
                }
                registrationDeadline.max = startDate.value;
                if (registrationDeadline.value && new Date(registrationDeadline.value) > new Date(startDate.value)) {
                    registrationDeadline.value = startDate.value;
                }
            }
        }

        startDate.addEventListener('change', updateDateConstraints);
        endDate.addEventListener('change', updateDateConstraints);
        registrationDeadline.addEventListener('change', updateDateConstraints);

        document.addEventListener('DOMContentLoaded', updateDateConstraints); // Initial call on page load


        // Afficher le spinner lors de la soumission du formulaire
        document.getElementById('eventForm').addEventListener('submit', function() {
            document.getElementById('loading').style.display = 'flex';
        });

        // Masquer le spinner si la page est rechargée (par ex. en cas d'erreur de validation Laravel)
        window.addEventListener('load', () => {
            document.getElementById('loading').style.display = 'none';
        });
    </script>
</body>
</html>
