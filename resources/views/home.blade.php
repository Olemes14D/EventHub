<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue d'Événements</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;

        }

        .header h1 {
            color: #2c3e50;
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            color: #7f8c8d;
            font-size: 1.2em;
        }

        /* Filtres */
        .filters-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .filters-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #2c3e50;
        }

        .filter-group select,
        .filter-group input {
            padding: 12px;
            border: 2px solid #e0e6ed;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: #3498db;
        }

        .search-bar {
            position: relative;
            grid-column: 1 / -1;
        }

        .search-bar input {
            width: 100%;
            padding-left: 45px;
        }

        .search-bar i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #7f8c8d;
        }

        .filter-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        /* Contrôles d'affichage */
        .view-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .results-info {
            color: #7f8c8d;
            font-size: 14px;
        }

        .view-toggle {
            display: flex;
            gap: 10px;
        }

        .view-btn {
            padding: 10px;
            border: 2px solid #e0e6ed;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .view-btn.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }

        .sort-select {
            padding: 10px;
            border: 2px solid #e0e6ed;
            border-radius: 8px;
            background: white;
        }

        /* Affichage grille */
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .event-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .event-image {
            position: relative;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            overflow: hidden;
        }

        .event-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .event-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(231, 76, 60, 0.9);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .event-badge.featured {
            background: rgba(241, 196, 15, 0.9);
        }

        .favorite-btn {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .favorite-btn:hover, .favorite-btn.active {
            background: #e74c3c;
            color: white;
        }

        .event-content {
            padding: 20px;
        }

        .event-category {
            color: #3498db;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .event-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #2c3e50;
            line-height: 1.3;
        }

        .event-description {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .event-meta {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 15px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #7f8c8d;
            font-size: 13px;
        }

        .meta-item i {
            color: #3498db;
            width: 16px;
        }

        .event-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #ecf0f1;
        }

        .event-price {
            font-size: 18px;
            font-weight: 700;
            color: #27ae60;
        }

        .event-price.free {
            color: #3498db;
        }

        .btn-small {
            padding: 8px 16px;
            font-size: 12px;
        }

        /* Affichage liste */
        .events-list {
            display: none;
        }

        .events-list.active {
            display: block;
        }

        .event-list-item {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            display: flex;
            gap: 20px;
            align-items: center;
            transition: all 0.3s ease;
        }

        .event-list-item:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .event-list-image {
            width: 120px;
            height: 80px;
            border-radius: 8px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            flex-shrink: 0;
        }

        .event-list-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }

        .event-list-content {
            flex: 1;
        }

        .event-list-actions {
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: end;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }

        .pagination .btn {
            padding: 10px 15px;
            background: white;
            color: #3498db;
            border: 2px solid #e0e6ed;
        }

        .pagination .btn.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .filters-row {
                grid-template-columns: 1fr;
            }

            .view-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .events-grid {
                grid-template-columns: 1fr;
            }

            .event-list-item {
                flex-direction: column;
                text-align: center;
            }

            .event-list-image {
                width: 100%;
                height: 150px;
            }

            .event-list-actions {
                align-items: center;
            }
        }

        /* États de chargement */
        .loading {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }

        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #7f8c8d;
        }

        .no-results i {
            font-size: 48px;
            margin-bottom: 20px;
            color: #bdc3c7;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- En-tête -->
        <div class="header" style="background-image: url('event1.jpg')">
            <h1>Découvrez nos Événements</h1>
            <p>Trouvez l'événement parfait parmi notre sélection</p>
        </div>

        <!-- Section des filtres -->
        <div class="filters-section">
            <form id="filtersForm">
                <div class="filters-row">
                    <!-- Barre de recherche -->
                    <div class="filter-group search-bar">
                        <label for="search">Rechercher un événement</label>
                        <div style="position: relative;">
                            <input type="text"
                                   id="search"
                                   name="search"
                                   placeholder="Nom d'événement, lieu, organisateur..."
                                   value="{{ request('search') }}">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>

                    <!-- Catégorie -->
                    <div class="filter-group">
                        <label for="category">Catégorie</label>
                        <select id="category" name="category_id">
                            <option value="">Toutes les catégories</option>
                             @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                         request('category_id') == $category->id ? 'selected' : '' >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                            <!-- Exemples statiques pour la démo -->
                            <option value="1">Conférences</option>
                            <option value="2">Concerts</option>
                            <option value="3">Formations</option>
                            <option value="4">Networking</option>
                        </select>
                    </div>

                    <!-- Ville -->
                    <div class="filter-group">
                        <label for="city">Ville</label>
                        <select id="city" name="venue_city">
                            <option value="">Toutes les villes</option>
                             @foreach($cities as $city)
                                <option value="{{ $city }}"
                                        {{ request('venue_city') == $city ? 'selected' : '' }}>
                                    {{ $city }}
                                </option>
                            @endforeach
                            <!-- Exemples statiques -->
                            <option value="Cotonou">Cotonou</option>
                            <option value="Porto-Novo">Porto-Novo</option>
                            <option value="Parakou">Parakou</option>
                        </select>
                    </div>

                    <!-- Type de lieu -->
                    <div class="filter-group">
                        <label for="venue_type">Type de lieu</label>
                        <select id="venue_type" name="venue_type">
                            <option value="">Tous les types</option>
                            <option value="physical" {{ request('venue_type') == 'physical' ? 'selected' : '' }}>
                                Présentiel
                            </option>
                            <option value="virtual" {{ request('venue_type') == 'virtual' ? 'selected' : '' }}>
                                Virtuel
                            </option>
                            <option value="hybrid" {{ request('venue_type') == 'hybrid' ? 'selected' : '' }}>
                                Hybride
                            </option>
                        </select>
                    </div>

                    <!-- Date de début -->
                    <div class="filter-group">
                        <label for="start_date">Date de début</label>
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               value="{{ request('start_date') }}">
                    </div>

                    <!-- Date de fin -->
                    <div class="filter-group">
                        <label for="end_date">Date de fin</label>
                        <input type="date"
                               id="end_date"
                               name="end_date"
                               value="{{ request('end_date') }}">
                    </div>

                    <!-- Prix -->
                    <div class="filter-group">
                        <label for="price_range">Gamme de prix</label>
                        <select id="price_range" name="price_range">
                            <option value="">Tous les prix</option>
                            <option value="free" {{ request('price_range') == 'free' ? 'selected' : '' }}>
                                Gratuit
                            </option>
                            <option value="0-50" {{ request('price_range') == '0-50' ? 'selected' : '' }}>
                                0 - 50 FCFA
                            </option>
                            <option value="50-100" {{ request('price_range') == '50-100' ? 'selected' : '' }}>
                                50 - 100 FCFA
                            </option>
                            <option value="100+" {{ request('price_range') == '100+' ? 'selected' : '' }}>
                                100+ FCFA
                            </option>
                        </select>
                    </div>

                    <!-- Événements uniquement avec places disponibles -->
                    <div class="filter-group">
                        <label style="display: flex; align-items: center; gap: 8px; margin-top: 25px;">
                            <input type="checkbox"
                                   name="available_only"
                                   value="1"
                                   {{ request('available_only') ? 'checked' : '' }}>
                            Uniquement les événements avec places disponibles
                        </label>
                    </div>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i>
                        Filtrer
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="resetFilters()">
                        <i class="fas fa-times"></i>
                        Réinitialiser
                    </button>
                </div>
            </form>
        </div>

        <!-- Contrôles d'affichage -->
        <div class="view-controls">
            <div class="results-info">
                <span id="results-count">12 événements trouvés</span>
            </div>

            <div style="display: flex; gap: 20px; align-items: center;">
                <!-- Boutons de vue -->
                <div class="view-toggle">
                    <button class="view-btn active" data-view="grid">
                        <i class="fas fa-th"></i>
                    </button>
                    <button class="view-btn" data-view="list">
                        <i class="fas fa-list"></i>
                    </button>
                </div>

                <!-- Tri -->
                <select class="sort-select" id="sort" name="sort">
                    <option value="start_date_asc">Date (croissant)</option>
                    <option value="start_date_desc">Date (décroissant)</option>
                    <option value="title_asc">Nom (A-Z)</option>
                    <option value="title_desc">Nom (Z-A)</option>
                    <option value="price_asc">Prix (croissant)</option>
                    <option value="price_desc">Prix (décroissant)</option>
                    <option value="created_at_desc">Récemment ajoutés</option>
                </select>
            </div>
        </div>

        <!-- Affichage grille -->
        <div class="events-grid active" id="grid-view">
             @forelse($events as $event)
            <!-- Event Card Template - Répéter pour chaque événement -->
            <div class="event-card" onclick="window.location.href='/events/1'">
                <div class="event-image">
                    <img src="https://picsum.photos/400/200?random=1" alt="Événement">
                    <span class="event-badge featured">À LA UNE</span>
                    <button class="favorite-btn" onclick="event.stopPropagation(); toggleFavorite(1)">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="event-content">
                    <div class="event-category">CONFÉRENCE</div>
                    <h3 class="event-title">Conférence sur l'Innovation Technologique</h3>
                    <p class="event-description">
                        Découvrez les dernières tendances en matière d'innovation technologique...
                    </p>
                    <div class="event-meta">
                        <div class="meta-item">
                            <i class="fas fa-calendar"></i>
                            <span>15 Juin 2025, 14:00</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Centre de Conférence, Cotonou</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-users"></i>
                            <span>150 places disponibles</span>
                        </div>
                    </div>
                    <div class="event-footer">
                        <div class="event-price">2,500 FCFA</div>
                        <a href="/events/1" class="btn btn-primary btn-small" onclick="event.stopPropagation()">
                            Voir détails
                        </a>
                    </div>
                </div>
            </div>

            <!-- Event Card 2 -->
            <div class="event-card" onclick="window.location.href='/events/2'">
                <div class="event-image">
                    <img src="https://picsum.photos/400/200?random=2" alt="Événement">
                    <button class="favorite-btn" onclick="event.stopPropagation(); toggleFavorite(2)">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="event-content">
                    <div class="event-category">CONCERT</div>
                    <h3 class="event-title">Concert de Jazz en plein air</h3>
                    <p class="event-description">
                        Une soirée magique avec les meilleurs artistes de jazz du pays...
                    </p>
                    <div class="event-meta">
                        <div class="meta-item">
                            <i class="fas fa-calendar"></i>
                            <span>20 Juin 2025, 18:00</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Parc des Expositions, Cotonou</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-users"></i>
                            <span>500 places disponibles</span>
                        </div>
                    </div>
                    <div class="event-footer">
                        <div class="event-price free">GRATUIT</div>
                        <a href="/events/2" class="btn btn-primary btn-small" onclick="event.stopPropagation()">
                            Voir détails
                        </a>
                    </div>
                </div>
            </div>

            <!-- Event Card 3 -->
            <div class="event-card" onclick="window.location.href='/events/3'">
                <div class="event-image">
                    <img src="https://picsum.photos/400/200?random=3" alt="Événement">
                    <button class="favorite-btn" onclick="event.stopPropagation(); toggleFavorite(3)">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="event-content">
                    <div class="event-category">FORMATION</div>
                    <h3 class="event-title">Formation en Marketing Digital</h3>
                    <p class="event-description">
                        Apprenez les bases du marketing digital avec nos experts...
                    </p>
                    <div class="event-meta">
                        <div class="meta-item">
                            <i class="fas fa-calendar"></i>
                            <span>25 Juin 2025, 09:00</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-laptop"></i>
                            <span>En ligne (Zoom)</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-users"></i>
                            <span>50 places disponibles</span>
                        </div>
                    </div>
                    <div class="event-footer">
                        <div class="event-price">15,000 FCFA</div>
                        <a href="/events/3" class="btn btn-primary btn-small" onclick="event.stopPropagation()">
                            Voir détails
                        </a>
                    </div>
                </div>
            </div>
             @empty
        </div>

        <!-- Affichage liste -->
        <div class="events-list" id="list-view">
            <!-- Event List Item Template -->
            <div class="event-list-item">
                <div class="event-list-image">
                    <img src="https://picsum.photos/400/200?random=1" alt="Événement">
                </div>
                <div class="event-list-content">
                    <div class="event-category">CONFÉRENCE</div>
                    <h3 class="event-title">Conférence sur l'Innovation Technologique</h3>
                    <p class="event-description">
                        Découvrez les dernières tendances en matière d'innovation technologique et leur impact sur notre société...
                    </p>
                    <div class="event-meta">
                        <div class="meta-item">
                            <i class="fas fa-calendar"></i>
                            <span>15 Juin 2025, 14:00</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Centre de Conférence, Cotonou</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-users"></i>
                            <span>150 places disponibles</span>
                        </div>
                    </div>
                </div>
                <div class="event-list-actions">
                    <div class="event-price">2,500 FCFA</div>
                    <button class="favorite-btn" onclick="toggleFavorite(1)">
                        <i class="far fa-heart"></i>
                    </button>
                    <a href="/events/1" class="btn btn-primary btn-small">
                        Voir détails
                    </a>
                </div>
            </div>

            <div class="event-list-item">
                <div class="event-list-image">
                    <img src="https://picsum.photos/400/200?random=2" alt="Événement">
                </div>
                <div class="event-list-content">
                    <div class="event-category">CONCERT</div>
                    <h3 class="event-title">Concert de Jazz en plein air</h3>
                    <p class="event-description">
                        Une soirée magique avec les meilleurs artistes de jazz du pays dans un cadre exceptionnel...
                    </p>
                    <div class="event-meta">
                        <div class="meta-item">
                            <i class="fas fa-calendar"></i>
                            <span>20 Juin 2025, 18:00</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Parc des Expositions, Cotonou</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-users"></i>
                            <span>500 places disponibles</span>
                        </div>
                    </div>
                </div>
                <div class="event-list-actions">
                    <div class="event-price free">GRATUIT</div>
                    <button class="favorite-btn" onclick="toggleFavorite(2)">
                        <i class="far fa-heart"></i>
                    </button>
                    <a href="/events/2" class="btn btn-primary btn-small">
                        Voir détails
                    </a>
                </div>
            </div>
        </div>

        <!-- Message aucun résultat -->
        <div class="no-results" id="no-results" style="display: none;">
            <i class="fas fa-search"></i>
            <h3>Aucun événement trouvé</h3>
            <p>Essayez de modifier vos critères de recherche ou de supprimer certains filtres.</p>
        </div>

        <!-- Pagination -->
        <div class="pagination">
             {{ $events->appends(request()->query())->links() }}
            <!-- Pagination statique pour la démo -->
            <a href="#" class="btn">
                <i class="fas fa-chevron-left"></i>
                Précédent
            </a>
            <a href="#" class="btn active">1</a>
            <a href="#" class="btn">2</a>
            <a href="#" class="btn">3</a>
            <a href="#" class="btn">
                Suivant
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>

    <script>
        // Gestion des vues (grille/liste)
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const view = this.dataset.view;

                // Mise à jour des boutons
                document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                // Affichage de la vue correspondante
                document.getElementById('grid-view').classList.toggle('active', view === 'grid');
                document.getElementById('list-view').classList.toggle('active', view === 'list');
            });
        });

        // Gestion des favoris
        function toggleFavorite(eventId) {
            const favoriteBtn = document.querySelector(`[onclick*="toggleFavorite(${eventId})"]`);
            const icon = favoriteBtn.querySelector('i');

            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                favoriteBtn.classList.add('active');

                // Ici vous pouvez ajouter un appel AJAX pour sauvegarder en base
                fetch('/events/favorite', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ event_id: eventId })
                });

                showNotification('Événement ajouté aux favoris', 'success');
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                favoriteBtn.classList.remove('active');

                // Appel AJAX pour supprimer des favoris
                fetch('/events/unfavorite', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ event_id: eventId })
                });

                showNotification('Événement retiré des favoris', 'info');
            }@endif
        }

        // Réinitialisation des filtres
        function resetFilters() {
            document.getElementById('filtersForm').reset();
            // Optionnel : soumettre automatiquement après réinitialisation
            document.getElementById('filtersForm').submit();
        }

        // Gestion du tri
        document.getElementById('sort').addEventListener('change', function() {
            const form = document.getElementById('filtersForm');
            const sortInput = document.createElement('input');
            sortInput.type = 'hidden';
            sortInput.name = 'sort';
            sortInput.value = this.value;
            form.appendChild(sortInput);
            form.submit();
        });

        // Filtrage dynamique (optionnel - pour une expérience plus fluide)
        let filterTimeout;
        document.querySelectorAll('#filtersForm input, #filtersForm select').forEach(input => {
            input.addEventListener('input', function() {
                clearTimeout(filterTimeout);
                filterTimeout = setTimeout(() => {
                    // Ici vous pouvez implémenter un filtrage AJAX en temps réel
                    filterEvents();
                }, 500);
            });
        });

        // Fonction de notification
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#27ae60' : type === 'error' ? '#e74c3c' : '#3498db'};
                color: white;
                padding: 15px 20px;
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                z-index: 1000;
                transform: translateX(100%);
                transition: transform 0.3s ease;
            `;
            notification.textContent = message;

            document.body.appendChild(notification);

            // Animation d'entrée
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);

            // Suppression automatique
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Filtrage AJAX (fonction exemple)
        async function filterEvents() {
            const formData = new FormData(document.getElementById('filtersForm'));
            const params = new URLSearchParams(formData);

            try {
                // Afficher un indicateur de chargement
                showLoading(true);

                const response = await fetch(`/events/filter?${params}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    updateEventsDisplay(data.events);
                    updateResultsCount(data.total);
                } else {
                    showNotification('Erreur lors du filtrage', 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                showNotification('Erreur de connexion', 'error');
            } finally {
                showLoading(false);
            }
        }

        // Affichage du chargement
        function showLoading(show) {
            let loadingDiv = document.getElementById('loading');

            if (show) {
                if (!loadingDiv) {
                    loadingDiv = document.createElement('div');
                    loadingDiv.id = 'loading';
                    loadingDiv.className = 'loading';
                    loadingDiv.innerHTML = `
                        <i class="fas fa-spinner fa-spin" style="font-size: 24px; margin-bottom: 10px;"></i>
                        <p>Chargement des événements...</p>
                    `;
                    document.querySelector('.container').appendChild(loadingDiv);
                }
                loadingDiv.style.display = 'block';
                document.getElementById('grid-view').style.display = 'none';
                document.getElementById('list-view').style.display = 'none';
            } else {
                if (loadingDiv) {
                    loadingDiv.style.display = 'none';
                }
                // Rétablir l'affichage selon la vue active
                const activeView = document.querySelector('.view-btn.active').dataset.view;
                document.getElementById('grid-view').style.display = activeView === 'grid' ? 'grid' : 'none';
                document.getElementById('list-view').style.display = activeView === 'list' ? 'block' : 'none';
            }
        }

        // Mise à jour de l'affichage des événements
        function updateEventsDisplay(events) {
            const gridView = document.getElementById('grid-view');
            const listView = document.getElementById('list-view');
            const noResults = document.getElementById('no-results');

            if (events.length === 0) {
                gridView.style.display = 'none';
                listView.style.display = 'none';
                noResults.style.display = 'block';
                return;
            }

            noResults.style.display = 'none';

            // Génération du HTML pour la vue grille
            const gridHTML = events.map(event => `
                <div class="event-card" onclick="window.location.href='/events/${event.id}'">
                    <div class="event-image">
                        <img src="${event.cover_image || 'https://picsum.photos/400/200?random=' + event.id}" alt="${event.title}">
                        ${event.featured ? '<span class="event-badge featured">À LA UNE</span>' : ''}
                        <button class="favorite-btn" onclick="event.stopPropagation(); toggleFavorite(${event.id})">
                            <i class="${event.is_favorited ? 'fas' : 'far'} fa-heart"></i>
                        </button>
                    </div>
                    <div class="event-content">
                        <div class="event-category">${event.category?.name?.toUpperCase() || 'ÉVÉNEMENT'}</div>
                        <h3 class="event-title">${event.title}</h3>
                        <p class="event-description">${event.short_description || event.description.substring(0, 100) + '...'}</p>
                        <div class="event-meta">
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span>${formatDate(event.start_date)}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-${event.venue_type === 'virtual' ? 'laptop' : 'map-marker-alt'}"></i>
                                <span>${event.venue_type === 'virtual' ? 'En ligne' : event.venue_name + ', ' + event.venue_city}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-users"></i>
                                <span>${event.available_tickets} places disponibles</span>
                            </div>
                        </div>
                        <div class="event-footer">
                            <div class="event-price ${event.min_price == 0 ? 'free' : ''}">${event.min_price == 0 ? 'GRATUIT' : event.min_price + ' FCFA'}</div>
                            <a href="/events/${event.id}" class="btn btn-primary btn-small" onclick="event.stopPropagation()">
                                Voir détails
                            </a>
                        </div>
                    </div>
                </div>
            `).join('');

            // Génération du HTML pour la vue liste
            const listHTML = events.map(event => `
                <div class="event-list-item">
                    <div class="event-list-image">
                        <img src="${event.cover_image || 'https://picsum.photos/400/200?random=' + event.id}" alt="${event.title}">
                    </div>
                    <div class="event-list-content">
                        <div class="event-category">${event.category?.name?.toUpperCase() || 'ÉVÉNEMENT'}</div>
                        <h3 class="event-title">${event.title}</h3>
                        <p class="event-description">${event.short_description || event.description.substring(0, 150) + '...'}</p>
                        <div class="event-meta">
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span>${formatDate(event.start_date)}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-${event.venue_type === 'virtual' ? 'laptop' : 'map-marker-alt'}"></i>
                                <span>${event.venue_type === 'virtual' ? 'En ligne' : event.venue_name + ', ' + event.venue_city}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-users"></i>
                                <span>${event.available_tickets} places disponibles</span>
                            </div>
                        </div>
                    </div>
                    <div class="event-list-actions">
                        <div class="event-price ${event.min_price == 0 ? 'free' : ''}">${event.min_price == 0 ? 'GRATUIT' : event.min_price + ' FCFA'}</div>
                        <button class="favorite-btn" onclick="toggleFavorite(${event.id})">
                            <i class="${event.is_favorited ? 'fas' : 'far'} fa-heart"></i>
                        </button>
                        <a href="/events/${event.id}" class="btn btn-primary btn-small">
                            Voir détails
                        </a>
                    </div>
                </div>
            `).join('');

            gridView.innerHTML = gridHTML;
            listView.innerHTML = listHTML;
        }

        // Formatage de date
        function formatDate(dateString) {
            const date = new Date(dateString);
            const options = {
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            return date.toLocaleDateString('fr-FR', options);
        }

        // Mise à jour du compteur de résultats
        function updateResultsCount(total) {
            document.getElementById('results-count').textContent = `${total} événement${total > 1 ? 's' : ''} trouvé${total > 1 ? 's' : ''}`;
        }

        // Gestion responsive du menu mobile (si nécessaire)
        function toggleMobileFilters() {
            const filtersSection = document.querySelector('.filters-section');
            filtersSection.classList.toggle('mobile-expanded');
        }

        // Initialisation au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            // Vérifier s'il y a des paramètres GET et mettre à jour l'affichage
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('sort')) {
                document.getElementById('sort').value = urlParams.get('sort');
            }

            // Autres initialisations si nécessaires
            console.log('Catalogue d\'événements initialisé');
        });

        // Gestion du scroll infini (optionnel)
        let isLoadingMore = false;
        let currentPage = 1;

        function loadMoreEvents() {
            if (isLoadingMore) return;

            isLoadingMore = true;
            currentPage++;

            const formData = new FormData(document.getElementById('filtersForm'));
            formData.append('page', currentPage);
            const params = new URLSearchParams(formData);

            fetch(`/events/filter?${params}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.events.length > 0) {
                    appendEvents(data.events);
                } else {
                    // Plus d'événements à charger
                    window.removeEventListener('scroll', handleScroll);
                }
            })
            .catch(error => {
                console.error('Erreur lors du chargement:', error);
                currentPage--; // Revenir à la page précédente en cas d'erreur
            })
            .finally(() => {
                isLoadingMore = false;
            });
        }

        function appendEvents(events) {
            const gridView = document.getElementById('grid-view');
            const listView = document.getElementById('list-view');

            // Ajouter les nouveaux événements aux vues existantes
            events.forEach(event => {
                // Code pour ajouter chaque événement...
            });
        }

        function handleScroll() {
            if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 1000) {
                loadMoreEvents();
            }
        }

        // Activer le scroll infini (décommenter si nécessaire)
        window.addEventListener('scroll', handleScroll);
    </script>
</body>
</html>
