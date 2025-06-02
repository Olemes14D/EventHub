<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventHub - Découvrez des événements extraordinaires</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f8fafc;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .nav-menu a:hover {
            opacity: 0.8;
        }

        .auth-buttons {
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.5rem 1.5rem;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-primary {
            background: #ff6b6b;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 0;
            text-align: center;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .search-bar {
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 1rem 1.5rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .search-btn {
            position: absolute;
            right: 5px;
            top: 5px;
            bottom: 5px;
            background: #ff6b6b;
            border: none;
            border-radius: 50px;
            padding: 0 2rem;
            color: white;
            cursor: pointer;
            font-weight: 600;
        }

        /* Filters */
        .filters-section {
            background: white;
            padding: 2rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
            justify-content: center;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .filter-select {
            padding: 0.5rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 25px;
            background: white;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .filter-select:hover, .filter-select:focus {
            border-color: #667eea;
            outline: none;
        }

        /* Featured Events */
        .featured-section {
            padding: 4rem 0;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2d3748;
            font-weight: 700;
        }

        .featured-carousel {
            display: flex;
            gap: 2rem;
            overflow-x: auto;
            padding: 1rem 0;
            scroll-behavior: smooth;
        }

        .featured-card {
            min-width: 400px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .featured-card:hover {
            transform: translateY(-10px);
        }

        .card-image {
            height: 200px;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            position: relative;
            overflow: hidden;
        }

        .card-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255,255,255,0.9);
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #667eea;
        }

        .card-content {
            padding: 1.5rem;
        }

        .card-date {
            color: #667eea;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }

        .card-location {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #ff6b6b;
        }

        /* Events Grid */
        .events-section {
            padding: 4rem 0;
            background: white;
        }

        .events-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .view-toggle {
            display: flex;
            gap: 0.5rem;
        }

        .toggle-btn {
            padding: 0.5rem;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .toggle-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .event-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s;
            border: 1px solid #f1f5f9;
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .event-image {
            height: 160px;
            background: linear-gradient(45deg, #4ecdc4, #44a08d);
            position: relative;
        }

        .favorite-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255,255,255,0.9);
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .favorite-btn:hover {
            background: white;
            color: #ff6b6b;
        }

        .event-info {
            padding: 1.5rem;
        }

        .event-category {
            background: #667eea;
            color: white;
            padding: 0.2rem 0.8rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 0.8rem;
        }

        .event-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .event-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #f1f5f9;
        }

        .event-price {
            font-weight: 700;
            color: #ff6b6b;
            font-size: 1.1rem;
        }

        .participants-count {
            color: #718096;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        /* Categories Section */
        .categories-section {
            padding: 4rem 0;
            background: #f8fafc;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .category-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .category-card:hover {
            transform: translateY(-5px);
            border-color: #667eea;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .category-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #667eea;
        }

        .category-name {
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .category-count {
            color: #718096;
            font-size: 0.9rem;
        }

        /* Footer */
        .footer {
            background: #2d3748;
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
            color: #667eea;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.5rem;
        }

        .footer-section ul li a {
            color: #cbd5e0;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section ul li a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #4a5568;
            color: #a0aec0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .filters {
                justify-content: flex-start;
                overflow-x: auto;
            }

            .featured-card {
                min-width: 280px;
            }

            .events-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Loading Animation */
        .loading {
            display: none;
            text-align: center;
            padding: 2rem;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="nav-container">
            <div class="logo">
                <i class="fas fa-calendar-alt"></i>
                EventHub
            </div>
            <nav>
                <ul class="nav-menu">
                    <li><a href="/">Accueil</a></li>
                    <li><a href="/events">Événements</a></li>
                    <li><a href="/categories">Catégories</a></li>
                    <li><a href="/about">À propos</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                 @guest
                <a href="/login" class="btn btn-outline">Connexion</a>
                <a href="/login" class="btn btn-primary">Inscription</a>
                 @else
                <a href="/dashboard" class="btn btn-outline">Dashboard</a>
                 @endguest
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Découvrez des événements extraordinaires</h1>
            <p>Trouvez et participez aux meilleurs événements près de chez vous ou en ligne</p>
            <div class="search-bar">
                <input type="text" class="search-input" placeholder="Rechercher des événements..." id="searchInput">
                <button class="search-btn" onclick="searchEvents()">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- Filters Section -->
    <section class="filters-section">
        <div class="container">
            <div class="filters">
                <div class="filter-group">
                    <i class="fas fa-map-marker-alt"></i>
                    <select class="filter-select" id="locationFilter">
                        <option value="">Toutes les villes</option>
                         @foreach($cities as $city)
                         <option value="{{ $city }}">{{ $city }}</option>
                         @endforeach
                        <option value="paris">Paris</option>
                        <option value="lyon">Lyon</option>
                        <option value="marseille">Marseille</option>
                    </select>
                </div>

                <div class="filter-group">
                    <i class="fas fa-tag"></i>
                    <select class="filter-select" id="categoryFilter">
                        <option value="">Toutes catégories</option>
                         @foreach($categories as $category) -->
                         <option value="{{ $category->slug }}">{{ $category->name }}</option>
                         @endforeach
                        <option value="music">Musique</option>
                        <option value="sports">Sports</option>
                        <option value="technology">Technologie</option>
                        <option value="food">Gastronomie</option>
                    </select>
                </div>

                <div class="filter-group">
                    <i class="fas fa-calendar"></i>
                    <select class="filter-select" id="dateFilter">
                        <option value="">Toutes les dates</option>
                        <option value="today">Aujourd'hui</option>
                        <option value="week">Cette semaine</option>
                        <option value="month">Ce mois</option>
                        <option value="weekend">Ce weekend</option>
                    </select>
                </div>

                <div class="filter-group">
                    <i class="fas fa-euro-sign"></i>
                    <select class="filter-select" id="priceFilter">
                        <option value="">Tous les prix</option>
                        <option value="free">Gratuit</option>
                        <option value="0-20">0€ - 20€</option>
                        <option value="20-50">20€ - 50€</option>
                        <option value="50+">50€+</option>
                    </select>
                </div>

                <button class="btn btn-primary" onclick="resetFilters()">
                    <i class="fas fa-redo"></i> Réinitialiser
                </button>
            </div>
        </div>
    </section>

    <!-- Featured Events -->
    <section class="featured-section">
        <div class="container">
            <h2 class="section-title">Événements à la Une</h2>
            <div class="featured-carousel" id="featuredCarousel">
                 @foreach($featuredEvents as $event)
                <div class="featured-card">
                    <div class="card-image">
                         <img src="{{ $event->cover_image }}" alt="{{ $event->title }}">
                        <div class="card-badge">À la une</div>
                    </div>
                    <div class="card-content">
                        <div class="card-date">
                             {{ \Carbon\Carbon::parse($event->start_date)->format('d M Y') }}
                            15 Juin 2024
                        </div>
                        <h3 class="card-title">Festival de Musique Électronique</h3>
                        <div class="card-location">
                            <i class="fas fa-map-marker-alt"></i>
                            Paris, France
                        </div>
                        <div class="card-price">À partir de 45€</div>
                    </div>
                </div>
                 @endforeach

                <!-- Exemple d'autres cartes -->
                <div class="featured-card">
                    <div class="card-image">
                        <div class="card-badge">Populaire</div>
                    </div>
                    <div class="card-content">
                        <div class="card-date">22 Juin 2024</div>
                        <h3 class="card-title">Conférence Tech Innovation</h3>
                        <div class="card-location">
                            <i class="fas fa-map-marker-alt"></i>
                            Lyon, France
                        </div>
                        <div class="card-price">Gratuit</div>
                    </div>
                </div>

                <div class="featured-card">
                    <div class="card-image">
                        <div class="card-badge">Nouveau</div>
                    </div>
                    <div class="card-content">
                        <div class="card-date">30 Juin 2024</div>
                        <h3 class="card-title">Marathon de Marseille</h3>
                        <div class="card-location">
                            <i class="fas fa-map-marker-alt"></i>
                            Marseille, France
                        </div>
                        <div class="card-price">35€</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- All Events -->
    <section class="events-section">
        <div class="container">
            <div class="events-header">
                <h2 class="section-title">Tous les Événements</h2>
                <div class="view-toggle">
                    <button class="toggle-btn active" onclick="setView('grid')">
                        <i class="fas fa-th"></i>
                    </button>
                    <button class="toggle-btn" onclick="setView('list')">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>

            <div class="loading" id="loading">
                <div class="spinner"></div>
                <p>Chargement des événements...</p>
            </div>

            <div class="events-grid" id="eventsGrid">
                 @foreach($events as $event)
                <div class="event-card" data-category="music" data-location="paris" data-price="45">
                    <div class="event-image">
                         <img src="{{ $event->cover_image }}" alt="{{ $event->title }}">
                        <button class="favorite-btn" onclick="toggleFavorite(this, 1)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="event-info">
                        <span class="event-category">Musique</span>
                         <span class="event-category">{{ $event->category->name }}</span>
                        <h3 class="event-title">Concert Jazz au Sunset</h3>
                         <h3 class="event-title">{{ $event->title }}</h3>
                        <div class="card-location">
                            <i class="fas fa-map-marker-alt"></i>
                            Paris, France
                             {{ $event->venue_city }}, {{ $event->venue_country }}
                        </div>
                        <div class="card-date">
                            <i class="fas fa-calendar"></i>
                            15 Juin 2024 - 20h00
                             {{ \Carbon\Carbon::parse($event->start_date)->format('d M Y - H:i') }}
                        </div>
                        <div class="event-meta">
                            <span class="event-price">25€</span>
                             <span class="event-price">{{ $event->ticketTypes->min('price') }}€</span>
                            <span class="participants-count">
                                <i class="fas fa-users"></i>
                                42 participants
                                 {{ $event->tickets->count() }} participants
                            </span>
                        </div>
                    </div>
                </div>
                 @endforeach

                <!-- Plus d'exemples d'événements -->
                <div class="event-card" data-category="sports" data-location="lyon" data-price="0">
                    <div class="event-image">
                        <button class="favorite-btn" onclick="toggleFavorite(this, 2)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="event-info">
                        <span class="event-category">Sports</span>
                        <h3 class="event-title">Tournoi de Tennis Amateur</h3>
                        <div class="card-location">
                            <i class="fas fa-map-marker-alt"></i>
                            Lyon, France
                        </div>
                        <div class="card-date">
                            <i class="fas fa-calendar"></i>
                            18 Juin 2024 - 14h00
                        </div>
                        <div class="event-meta">
                            <span class="event-price">Gratuit</span>
                            <span class="participants-count">
                                <i class="fas fa-users"></i>
                                18 participants
                            </span>
                        </div>
                    </div>
                </div>

                <div class="event-card" data-category="technology" data-location="paris" data-price="75">
                    <div class="event-image">
                        <button class="favorite-btn" onclick="toggleFavorite(this, 3)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="event-info">
                        <span class="event-category">Technologie</span>
                        <h3 class="event-title">Workshop IA et Machine Learning</h3>
                        <div class="card-location">
                            <i class="fas fa-map-marker-alt"></i>
                            Paris, France
                        </div>
                        <div class="card-date">
                            <i class="fas fa-calendar"></i>
                            25 Juin 2024 - 09h00
                        </div>
                        <div class="event-meta">
                            <span class="event-price">75€</span>
                            <span class="participants-count">
                                <i class="fas fa-users"></i>
                                32 participants
                            </span>
                        </div>
                    </div>
                </div>

                <div class="event-card" data-category="food" data-location="marseille" data-price="35">
                    <div class="event-image">
                        <button class="favorite-btn" onclick="toggleFavorite(this, 4)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="event-info">
                        <span class="event-category">Gastronomie</span>
                        <h3 class="event-title">Cours de Cuisine Méditerranéenne</h3>
                        <div class="card-location">
                            <i class="fas fa-map-marker-alt"></i>
                            Marseille, France
                        </div>
                        <div class="card-date">
                            <i class="fas fa-calendar"></i>
                            28 Juin 2024 - 18h00
                        </div>
                        <div class="event-meta">
                            <span class="event-price">35€</span>
                            <span class="participants-count">
                                <i class="fas fa-users"></i>
                                12 participants
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 3rem;">
                <button class="btn btn-primary" onclick="loadMoreEvents()">
                    Voir plus d'événements
                </button>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="categories-section">
        <div class="container">
            <h2 class="section-title">Parcourir par Catégorie</h2>
            <div class="categories-grid">
                 @foreach($categories as $category)
                <div class="category-card" onclick="filterByCategory('music')">
                    <div class="category-icon">
                        <i class="fas fa-music"></i>
                         <i class="{{ $category->icon }}"></i>
                    </div>
                    <h3 class="category-name">Musique</h3>
                     <h3 class="category-name">{{ $category->name }}</h3>
                    <p class="category-count">142 événements</p>
                     <p class="category-count">{{ $category->events_count }} événements</p>
                </div>
                 @endforeach

                <div class="category-card" onclick="filterByCategory('sports')">
                    <div class="category-icon">
                        <i class="fas fa-futbol"></i>
                    </div>
                    <h3 class="category-name">Sports</h3>
                    <p class="category-count">89 événements</p>
                </div>

                <div class="category-card" onclick="filterByCategory('technology')">
                    <div class="category-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3 class="category-name">Technologie</h3>
                    <p class="category-count">67 événements</p>
                </div>

                <div class="category-card" onclick="filterByCategory('food')">
                    <div class="category-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3 class="category-name">Gastronomie</h3>
                    <p class="category-count">45 événements</p>
                </div>

                <div class="category-card" onclick="filterByCategory('art')">
                    <div class="category-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h3 class="category-name">Art & Culture</h3>
                    <p class="category-count">78 événements</p>
                </div>

                <div class="category-card" onclick="filterByCategory('business')">
                    <div class="category-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3 class="category-name">Business</h3>
                    <p class="category-count">52 événements</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>EventHub</h3>
                    <p>La plateforme leader pour découvrir et organiser des événements extraordinaires. Rejoignez notre communauté de passionnés.</p>
                    <div style="margin-top: 1rem;">
                        <a href="#" style="color: #667eea; margin-right: 1rem;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" style="color: #667eea; margin-right: 1rem;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="color: #667eea; margin-right: 1rem;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: #667eea;"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="footer-section">
                    <h3>Événements</h3>
                    <ul>
                        <li><a href="/events">Tous les événements</a></li>
                        <li><a href="/events?filter=today">Aujourd'hui</a></li>
                        <li><a href="/events?filter=weekend">Ce weekend</a></li>
                        <li><a href="/events?filter=free">Événements gratuits</a></li>
                        <li><a href="/events/create">Créer un événement</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Catégories</h3>
                    <ul>
                        <li><a href="/categories/music">Musique</a></li>
                        <li><a href="/categories/sports">Sports</a></li>
                        <li><a href="/categories/technology">Technologie</a></li>
                        <li><a href="/categories/food">Gastronomie</a></li>
                        <li><a href="/categories">Toutes les catégories</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="/help">Centre d'aide</a></li>
                        <li><a href="/contact">Contact</a></li>
                        <li><a href="/about">À propos</a></li>
                        <li><a href="/privacy">Confidentialité</a></li>
                        <li><a href="/terms">Conditions d'utilisation</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2024 EventHub. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        // Variables globales
        let currentView = 'grid';
        let allEvents = [];
        let filteredEvents = [];
        let favorites = JSON.parse(localStorage.getItem('favorites') || '[]');

        // Initialisation au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            loadEvents();
            setupEventListeners();
            updateFavoriteButtons();
        });

        // Configuration des écouteurs d'événements
        function setupEventListeners() {
            // Filtres
            document.getElementById('locationFilter').addEventListener('change', applyFilters);
            document.getElementById('categoryFilter').addEventListener('change', applyFilters);
            document.getElementById('dateFilter').addEventListener('change', applyFilters);
            document.getElementById('priceFilter').addEventListener('change', applyFilters);

            // Recherche
            document.getElementById('searchInput').addEventListener('input', debounce(searchEvents, 300));

            // Défilement infini pour le carousel
            const carousel = document.getElementById('featuredCarousel');
            carousel.addEventListener('wheel', function(e) {
                e.preventDefault();
                carousel.scrollLeft += e.deltaY;
            });
        }

        // Fonction de recherche d'événements
        function searchEvents() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            if (query.length === 0) {
                displayEvents(allEvents);
                return;
            }

            const filtered = allEvents.filter(event =>
                event.title.toLowerCase().includes(query) ||
                event.description.toLowerCase().includes(query) ||
                event.location.toLowerCase().includes(query) ||
                event.category.toLowerCase().includes(query)
            );

            displayEvents(filtered);
        }

        // Application des filtres
        function applyFilters() {
            showLoading();

            setTimeout(() => {
                const location = document.getElementById('locationFilter').value;
                const category = document.getElementById('categoryFilter').value;
                const date = document.getElementById('dateFilter').value;
                const price = document.getElementById('priceFilter').value;

                let filtered = [...allEvents];

                if (location) {
                    filtered = filtered.filter(event => event.location.toLowerCase().includes(location));
                }

                if (category) {
                    filtered = filtered.filter(event => event.category.toLowerCase() === category);
                }

                if (date) {
                    filtered = filterByDate(filtered, date);
                }

                if (price) {
                    filtered = filterByPrice(filtered, price);
                }

                filteredEvents = filtered;
                displayEvents(filtered);
                hideLoading();
            }, 500);
        }

        // Filtrage par date
        function filterByDate(events, dateFilter) {
            const now = new Date();
            const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());

            return events.filter(event => {
                const eventDate = new Date(event.date);

                switch(dateFilter) {
                    case 'today':
                        return eventDate.toDateString() === today.toDateString();
                    case 'week':
                        const weekEnd = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000);
                        return eventDate >= today && eventDate <= weekEnd;
                    case 'month':
                        return eventDate.getMonth() === today.getMonth() &&
                               eventDate.getFullYear() === today.getFullYear();
                    case 'weekend':
                        const day = eventDate.getDay();
                        return day === 0 || day === 6; // Dimanche ou Samedi
                    default:
                        return true;
                }
            });
        }

        // Filtrage par prix
        function filterByPrice(events, priceFilter) {
            return events.filter(event => {
                const price = parseFloat(event.price);

                switch(priceFilter) {
                    case 'free':
                        return price === 0;
                    case '0-20':
                        return price >= 0 && price <= 20;
                    case '20-50':
                        return price > 20 && price <= 50;
                    case '50+':
                        return price > 50;
                    default:
                        return true;
                }
            });
        }

        // Réinitialisation des filtres
        function resetFilters() {
            document.getElementById('locationFilter').value = '';
            document.getElementById('categoryFilter').value = '';
            document.getElementById('dateFilter').value = '';
            document.getElementById('priceFilter').value = '';
            document.getElementById('searchInput').value = '';

            displayEvents(allEvents);
        }

        // Filtrage par catégorie (depuis les cartes de catégories)
        function filterByCategory(category) {
            document.getElementById('categoryFilter').value = category;
            applyFilters();

            // Défilement vers la section des événements
            document.querySelector('.events-section').scrollIntoView({
                behavior: 'smooth'
            });
        }

        // Changement de vue (grille/liste)
        function setView(view) {
            currentView = view;
            const toggleBtns = document.querySelectorAll('.toggle-btn');
            const eventsGrid = document.getElementById('eventsGrid');

            toggleBtns.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            if (view === 'list') {
                eventsGrid.style.display = 'block';
                eventsGrid.style.gridTemplateColumns = '1fr';
            } else {
                eventsGrid.style.display = 'grid';
                eventsGrid.style.gridTemplateColumns = 'repeat(auto-fill, minmax(300px, 1fr))';
            }
        }

        // Gestion des favoris
        function toggleFavorite(button, eventId) {
            const icon = button.querySelector('i');
            const isFavorite = favorites.includes(eventId);

            if (isFavorite) {
                favorites = favorites.filter(id => id !== eventId);
                icon.classList.remove('fas');
                icon.classList.add('far');
                button.style.color = '#718096';
            } else {
                favorites.push(eventId);
                icon.classList.remove('far');
                icon.classList.add('fas');
                button.style.color = '#ff6b6b';
            }

            localStorage.setItem('favorites', JSON.stringify(favorites));

            // Animation
            button.style.transform = 'scale(1.2)';
            setTimeout(() => {
                button.style.transform = 'scale(1)';
            }, 200);
        }

        // Mise à jour des boutons favoris
        function updateFavoriteButtons() {
            document.querySelectorAll('.favorite-btn').forEach((button, index) => {
                const eventId = index + 1; // Simulation d'ID
                const icon = button.querySelector('i');

                if (favorites.includes(eventId)) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    button.style.color = '#ff6b6b';
                }
            });
        }

        // Chargement des événements (simulation)
        function loadEvents() {
            showLoading();

            // Simulation d'un appel API
            setTimeout(() => {
                allEvents = [
                    {
                        id: 1,
                        title: 'Concert Jazz au Sunset',
                        description: 'Soirée jazz exceptionnelle avec des artistes renommés',
                        category: 'music',
                        location: 'Paris, France',
                        date: '2024-06-15',
                        price: 25,
                        participants: 42
                    },
                    {
                        id: 2,
                        title: 'Tournoi de Tennis Amateur',
                        description: 'Compétition amicale pour tous niveaux',
                        category: 'sports',
                        location: 'Lyon, France',
                        date: '2024-06-18',
                        price: 0,
                        participants: 18
                    },
                    {
                        id: 3,
                        title: 'Workshop IA et Machine Learning',
                        description: 'Formation pratique sur les dernières technologies IA',
                        category: 'technology',
                        location: 'Paris, France',
                        date: '2024-06-25',
                        price: 75,
                        participants: 32
                    },
                    {
                        id: 4,
                        title: 'Cours de Cuisine Méditerranéenne',
                        description: 'Apprenez les secrets de la cuisine méditerranéenne',
                        category: 'food',
                        location: 'Marseille, France',
                        date: '2024-06-28',
                        price: 35,
                        participants: 12
                    }
                ];

                filteredEvents = [...allEvents];
                displayEvents(allEvents);
                hideLoading();
            }, 1000);
        }

        // Affichage des événements
        function displayEvents(events) {
            // Cette fonction serait normalement utilisée pour mettre à jour dynamiquement
            // le contenu des cartes d'événements avec les données filtrées
            console.log('Affichage de', events.length, 'événements');
        }

        // Chargement de plus d'événements
        function loadMoreEvents() {
            const button = event.target;
            const originalText = button.innerHTML;

            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Chargement...';
            button.disabled = true;

            // Simulation du chargement
            setTimeout(() => {
                // Ici, vous ajouteriez la logique pour charger plus d'événements
                // via une requête AJAX vers votre backend Laravel

                button.innerHTML = originalText;
                button.disabled = false;

                // Exemple: ajouter des cartes d'événements dynamiquement
                // appendMoreEventCards();
            }, 1500);
        }

        // Affichage du loader
        function showLoading() {
            document.getElementById('loading').style.display = 'block';
            document.getElementById('eventsGrid').style.opacity = '0.5';
        }

        // Masquage du loader
        function hideLoading() {
            document.getElementById('loading').style.display = 'none';
            document.getElementById('eventsGrid').style.opacity = '1';
        }

        // Fonction debounce pour optimiser la recherche
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Animation d'apparition des cartes
        function animateCards() {
            const cards = document.querySelectorAll('.event-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';

                setTimeout(() => {
                    card.classList.add('fade-in');
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        }

        // Gestion responsive du menu mobile
        function toggleMobileMenu() {
            const navMenu = document.querySelector('.nav-menu');
            navMenu.classList.toggle('active');
        }

        // Smooth scroll pour les liens d'ancrage
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Lazy loading des images
        function lazyLoadImages() {
            const images = document.querySelectorAll('img[data-src]');
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            images.forEach(img => imageObserver.observe(img));
        }

        // Appel des fonctions d'animation au chargement
        window.addEventListener('load', () => {
            animateCards();
            lazyLoadImages();
        });

        /*
        INTÉGRATION LARAVEL - Exemples de code Blade à utiliser:

        1. Dans le contrôleur HomeController:

        public function index()
        {
            $featuredEvents = Event::where('featured', true)
                ->where('status', 'published')
                ->with(['category', 'ticketTypes'])
                ->orderBy('start_date')
                ->limit(5)
                ->get();

            $events = Event::where('status', 'published')
                ->where('start_date', '>=', now())
                ->with(['category', 'ticketTypes'])
                ->orderBy('start_date')
                ->paginate(12);

            $categories = Category::withCount('events')
                ->orderBy('events_count', 'desc')
                ->get();

            $cities = Event::select('venue_city')
                ->distinct()
                ->whereNotNull('venue_city')
                ->orderBy('venue_city')
                ->pluck('venue_city');

            return view('home', compact('featuredEvents', 'events', 'categories', 'cities'));
        }

        2. Routes à ajouter dans web.php:

        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/events/search', [EventController::class, 'search'])->name('events.search');
        Route::post('/events/{event}/favorite', [EventController::class, 'toggleFavorite'])->name('events.favorite');

        3. Pour la recherche AJAX, créer une route API:

        Route::get('/api/events/search', [EventController::class, 'apiSearch']);

        4. Dans EventController pour la recherche:

        public function apiSearch(Request $request)
        {
            $query = Event::query()->where('status', 'published');

            if ($request->has('q')) {
                $query->where('title', 'like', '%' . $request->q . '%');
            }

            if ($request->has('category')) {
                $query->whereHas('category', function($q) use ($request) {
                    $q->where('slug', $request->category);
                });
            }

            if ($request->has('location')) {
                $query->where('venue_city', 'like', '%' . $request->location . '%');
            }

            $events = $query->with(['category', 'ticketTypes'])->paginate(12);

            return response()->json($events);
        }
        */
    </script>
</body>
</html>
