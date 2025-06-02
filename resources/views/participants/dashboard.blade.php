<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace - Event World</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }

        .user-details h2 {
            color: #333;
            margin-bottom: 5px;
        }

        .user-details p {
            color: #666;
            font-size: 14px;
        }

        .loyalty-badge {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            color: #333;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-tabs {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 10px;
            margin-bottom: 20px;
            display: flex;
            gap: 5px;
            overflow-x: auto;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .nav-tab {
            background: transparent;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            color: #666;
            transition: all 0.3s ease;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-tab.active {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .nav-tab:hover:not(.active) {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .content-section {
            display: none;
            animation: fadeIn 0.5s ease-in-out;
        }

        .content-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .card-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ticket-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            position: relative;
            overflow: hidden;
        }

        .ticket-card::after {
            content: '';
            position: absolute;
            right: -50px;
            top: -50px;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .ticket-header {
            display: flex;
            justify-content: between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .ticket-info h3 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .ticket-info p {
            opacity: 0.8;
            font-size: 14px;
        }

        .ticket-status {
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .ticket-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 15px;
        }

        .ticket-detail {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .qr-code-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            color: white;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qr-code-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .stat-card.blue {
            background: linear-gradient(135deg, #4ecdc4, #44a08d);
        }

        .stat-card.purple {
            background: linear-gradient(135deg, #a855f7, #8b5cf6);
        }

        .stat-card.orange {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }

        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .event-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .event-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .event-image {
            width: 100%;
            height: 150px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .event-content {
            padding: 20px;
        }

        .event-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        .event-meta {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .event-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
        }

        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
        }

        .btn-secondary {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .message-item {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #667eea;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .message-sender {
            font-weight: 600;
            color: #333;
        }

        .message-date {
            color: #666;
            font-size: 12px;
        }

        .message-content {
            color: #555;
            line-height: 1.5;
        }

        .search-bar {
            position: relative;
            margin-bottom: 20px;
        }

        .search-input {
            width: 100%;
            padding: 15px 50px 15px 20px;
            border: 2px solid #e1e5e9;
            border-radius: 15px;
            font-size: 16px;
        }

        .search-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 10px;
            border-radius: 10px;
            cursor: pointer;
        }

        .loyalty-progress {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .progress-bar {
            background: #e9ecef;
            height: 10px;
            border-radius: 5px;
            overflow: hidden;
            margin: 10px 0;
        }

        .progress-fill {
            background: linear-gradient(45deg, #667eea, #764ba2);
            height: 100%;
            border-radius: 5px;
            transition: width 0.3s ease;
        }

        .reward-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }

        .reward-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .reward-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, #ff6b6b, #ee5a52);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 24px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .nav-tabs {
                flex-wrap: wrap;
            }

            .ticket-details {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .event-grid {
                grid-template-columns: 1fr;
            }
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            margin-top: -10px;
        }

        .close:hover {
            color: black;
        }

        .qr-code {
            width: 200px;
            height: 200px;
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px auto;
            font-size: 48px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="user-info">
                <div class="user-avatar">
                    {{ substr(auth()->user()->first_name ?? 'U', 0, 1) }}{{ substr(auth()->user()->last_name ?? 'ser', 0, 1) }}
                </div>
                <div class="user-details">
                    <h2>{{ auth()->user()->first_name ?? 'Utilisateur' }} {{ auth()->user()->last_name ?? '' }}</h2>
                    <p>{{ auth()->user()->email ?? 'utilisateur@email.com' }}</p>
                </div>
            </div>
            <div class="loyalty-badge">
                <i class="fas fa-star"></i>
                <span>1,250 points</span>
            </div>
        </header>

        <!-- Navigation Tabs -->
        <nav class="nav-tabs">
            <button class="nav-tab active" onclick="showSection('dashboard')">
                <i class="fas fa-tachometer-alt"></i>
                <span>Tableau de bord</span>
            </button>
            <button class="nav-tab" onclick="showSection('tickets')">
                <i class="fas fa-ticket-alt"></i>
                <span>Mes billets</span>
            </button>
            <button class="nav-tab" onclick="showSection('events')">
                <i class="fas fa-calendar-alt"></i>
                <span>Mes événements</span>
            </button>
            <button class="nav-tab" onclick="showSection('favorites')">
                <i class="fas fa-heart"></i>
                <span>Favoris</span>
            </button>
            <button class="nav-tab" onclick="showSection('loyalty')">
                <i class="fas fa-award"></i>
                <span>Fidélité</span>
            </button>
            <button class="nav-tab" onclick="showSection('messages')">
                <i class="fas fa-envelope"></i>
                <span>Messages</span>
            </button>
            <button class="nav-tab" onclick="showSection('profile')">
                <i class="fas fa-user"></i>
                <span>Profil</span>
            </button>
        </nav>

        <!-- Dashboard Section -->
        <section id="dashboard" class="content-section active">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">12</div>
                    <div class="stat-label">Billets actifs</div>
                </div>
                <div class="stat-card blue">
                    <div class="stat-number">8</div>
                    <div class="stat-label">Événements participés</div>
                </div>
                <div class="stat-card purple">
                    <div class="stat-number">1,250</div>
                    <div class="stat-label">Points fidélité</div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-number">5</div>
                    <div class="stat-label">Favoris</div>
                </div>
            </div>

            <div class="card">
                <h3 class="card-title">
                    <i class="fas fa-calendar-check"></i>
                    Prochains événements
                </h3>
                <div class="event-grid">
                    @forelse($upcomingEvents ?? [] as $event)
                    <div class="event-card">
                        <div class="event-image">
                            @if($event->cover_image ?? null)
                                <img src="{{ $event->cover_image }}" alt="{{ $event->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <i class="fas fa-calendar"></i>
                            @endif
                        </div>
                        <div class="event-content">
                            <h4 class="event-title">{{ $event->title ?? 'Concert de Jazz' }}</h4>
                            <div class="event-meta">
                                <span><i class="fas fa-calendar"></i> {{ date('d/m/Y', strtotime($event->start_date ?? '2024-06-15')) }}</span>
                                <span><i class="fas fa-map-marker-alt"></i> {{ $event->venue_city ?? 'Paris' }}</span>
                            </div>
                            <div class="event-actions">
                                <a href="#" class="btn btn-primary">
                                    <i class="fas fa-eye"></i>
                                    Voir détails
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="event-card">
                        <div class="event-image">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="event-content">
                            <h4 class="event-title">Concert de Jazz</h4>
                            <div class="event-meta">
                                <span><i class="fas fa-calendar"></i> 15/06/2024</span>
                                <span><i class="fas fa-map-marker-alt"></i> Paris</span>
                            </div>
                            <div class="event-actions">
                                <a href="#" class="btn btn-primary">
                                    <i class="fas fa-eye"></i>
                                    Voir détails
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Tickets Section -->
        <section id="tickets" class="content-section">
            <div class="search-bar">
                <input type="text" class="search-input" placeholder="Rechercher dans mes billets...">
                <button class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </div>

            @forelse($userTickets ?? [] as $ticket)
            <div class="ticket-card">
                <div class="ticket-header">
                    <div class="ticket-info">
                        <h3>{{ $ticket->event->title ?? 'Concert de Jazz' }}</h3>
                        <p>{{ $ticket->ticket_type->name ?? 'Billet Standard' }} - #{{ $ticket->ticket_number ?? 'TKT001234' }}</p>
                    </div>
                    <div class="ticket-status">
                        {{ $ticket->status == 'valid' ? 'Valide' : ($ticket->status == 'used' ? 'Utilisé' : 'Annulé') }}
                    </div>
                </div>
                <div class="ticket-details">
                    <div class="ticket-detail">
                        <i class="fas fa-calendar"></i>
                        <span>{{ date('d/m/Y H:i', strtotime($ticket->event->start_date ?? '2024-06-15 20:00')) }}</span>
                    </div>
                    <div class="ticket-detail">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>{{ $ticket->event->venue_name ?? 'Salle Pleyel' }}</span>
                    </div>
                    <div class="ticket-detail">
                        <i class="fas fa-euro-sign"></i>
                        <span>{{ $ticket->price_paid ?? '45.00' }}€</span>
                    </div>
                    <div class="ticket-detail">
                        <button class="qr-code-btn" onclick="showQRCode('{{ $ticket->qr_code ?? 'QR123456789' }}')">
                            <i class="fas fa-qrcode"></i>
                            QR Code
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="ticket-card">
                <div class="ticket-header">
                    <div class="ticket-info">
                        <h3>Concert de Jazz</h3>
                        <p>Billet Standard - #TKT001234</p>
                    </div>
                    <div class="ticket-status">Valide</div>
                </div>
                <div class="ticket-details">
                    <div class="ticket-detail">
                        <i class="fas fa-calendar"></i>
                        <span>15/06/2024 20:00</span>
                    </div>
                    <div class="ticket-detail">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Salle Pleyel</span>
                    </div>
                    <div class="ticket-detail">
                        <i class="fas fa-euro-sign"></i>
                        <span>45.00€</span>
                    </div>
                    <div class="ticket-detail">
                        <button class="qr-code-btn" onclick="showQRCode('QR123456789')">
                            <i class="fas fa-qrcode"></i>
                            QR Code
                        </button>
                    </div>
                </div>
            </div>
            @endforelse
        </section>

        <!-- Events Section -->
        <section id="events" class="content-section">
            <div class="card">
                <h3 class="card-title">
                    <i class="fas fa-history"></i>
                    Historique des événements
                </h3>
                <div class="event-grid">
                    @forelse($userEvents ?? [] as $event)
                    <div class="event-card">
                        <div class="event-image">
                            @if($event->cover_image ?? null)
                                <img src="{{ $event->cover_image }}" alt="{{ $event->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <i class="fas fa-music"></i>
                            @endif
                        </div>
                        <div class="event-content">
                            <h4 class="event-title">{{ $event->title ?? 'Festival Rock' }}</h4>
                            <div class="event-meta">
                                <span><i class="fas fa-calendar"></i> {{ date('d/m/Y', strtotime($event->start_date ?? '2024-05-20')) }}</span>
                                <span><i class="fas fa-check-circle"></i> Participé</span>
                            </div>
                            <div class="event-actions">
                                <a href="#" class="btn btn-secondary">
                                    <i class="fas fa-star"></i>
                                    Noter l'événement
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="event-card">
                        <div class="event-image">
                            <i class="fas fa-music"></i>
                        </div>
                        <div class="event-content">
                            <h4 class="event-title">Festival Rock</h4>
                            <div class="event-meta">
                                <span><i class="fas fa-calendar"></i> 20/05/2024</span>
                                <span><i class="fas fa-check-circle"></i> Participé</span>
                            </div>
                            <div class="event-actions">
                                <a href="#" class="btn btn-secondary">
                                    <i class="fas fa-star"></i>
                                    Noter l'événement
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Favorites Section -->
        <section id="favorites" class="content-section">
            <div class="card">
                <h3 class="card-title">
                    <i class="fas fa-heart"></i>
                    Mes événements favoris
                </h3>
                <div class="event-grid">
                    @forelse($favoriteEvents ?? [] as $event)
                    <div class="event-card">
                        <div class="event-image">
                            @if($event->cover_image ?? null)
                                <img src="{{ $event->cover_image }}" alt="{{ $event->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <i class="fas fa-theater-masks"></i>
                            @endif
                        </div>
                        <div class="event-content">
                            <h4 class="event-title">{{ $event->title ?? 'Théâtre Classique' }}</h4>
                            <div class="event-meta">
                                <span><i class="fas fa-calendar"></i> {{ date('d/m/Y', strtotime($event->start_date ?? '2024-07-10')) }}</span>
                                <span><i class="fas fa-map-marker-alt"></i> {{ $event->venue_city ?? 'Lyon' }}</span>
                            </div>
                            <div class="event-actions">
                                <a href="#" class="btn btn-primary">
                                    <i class="fas fa-ticket-alt"></i>
                                    Réserver
                                </a>
                                <button class="btn btn-secondary" onclick="removeFavorite('{{ $event->id ?? 1 }}')">
                                    <i class="fas fa-heart-broken"></i>
                                    Retirer
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="event-card">
                        <div class="event-image">
                            <i class="fas fa-theater-masks"></i>
                        </div>
                        <div class="event-content">
                            <h4 class="event-title">Théâtre Classique</h4>
                            <div class="event-meta">
                                <span><i class="fas fa-calendar"></i> 10/07/2024</span>
                                <span><i class="fas fa-map-marker-alt"></i> Lyon</span>
                            </div>
                            <div class="event-actions">
                                <a href="#" class="btn btn-primary">
                                    <i class="fas fa-ticket-alt"></i>
                                    Réserver
                                </a>
                                <button class="btn btn-secondary" onclick="removeFavorite('1')">
                                    <i class="fas fa-heart-broken"></i>
                                    Retirer
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Loyalty Section -->
        <section id="loyalty" class="content-section">
            <div class="card">
                <h3 class="card-title">
                    <i class="fas fa-award"></i>
                    Programme de fidélité
                </h3>
                <div class="loyalty-progress">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <span><strong>Niveau actuel:</strong> Gold</span>
                        <span><strong>1,250</strong> / 2,000 points</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 62.5%"></div>
                    </div>
                    <p style="margin-top: 10px; color: #666; font-size: 14px;">
                        Plus que 750 points pour atteindre le niveau Platinum !
                    </p>
                </div>
            </div>

            <div class="card">
                <h3 class="card-title">
                    <i class="fas fa-gift"></i>
                    Récompenses disponibles
                </h3>
                <div class="reward-grid">
                    @forelse($availableRewards ?? [] as $reward)
                    <div class="reward-card">
                        <div class="reward-icon">
                            <i class="fas fa-{{ $reward->reward_type == 'discount' ? 'percent' : ($reward->reward_type == 'free_ticket' ? 'ticket-alt' : 'trophy') }}"></i>
                        </div>
                        <h4>{{ $reward->name ?? 'Réduction 10%' }}</h4>
                        <p>{{ $reward->description ?? 'Réduction sur votre prochain achat' }}</p>
                        <div style="margin: 15px 0; font-weight: bold; color: #667eea;">
                            {{ $reward->points_required ?? 500 }} points
                        </div>
                        <button class="btn btn-primary" onclick="redeemReward('{{ $reward->id ?? 1 }}')">
                            Échanger
                        </button>
                    </div>
                    @empty
                    <div class="reward-card">
                        <div class="reward-icon">
                            <i class="fas fa-percent"></i>
                        </div>
                        <h4>Réduction 10%</h4>
                        <p>Réduction sur votre prochain achat</p>
                        <div style="margin: 15px 0; font-weight: bold; color: #667eea;">
                            500 points
                        </div>
                        <button class="btn btn-primary" onclick="redeemReward('1')">
                            Échanger
                        </button>
                    </div>
                    <div class="reward-card">
                        <div class="reward-icon">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <h4>Billet gratuit</h4>
                        <p>Un billet gratuit pour un événement</p>
                        <div style="margin: 15px 0; font-weight: bold; color: #667eea;">
                            1000 points
                        </div>
                        <button class="btn btn-primary" onclick="redeemReward('2')">
                            Échanger
                        </button>
                    </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Messages Section -->
        <section id="messages" class="content-section">
            <div class="card">
                <h3 class="card-title">
                    <i class="fas fa-envelope"></i>
                    Messagerie
                </h3>
                <div class="search-bar">
                    <input type="text" class="search-input" placeholder="Rechercher dans les messages...">
                    <button class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>

                @forelse($userMessages ?? [] as $message)
                <div class="message-item {{ $message->is_read ? '' : 'unread' }}">
                    <div class="message-header">
                        <div class="message-sender">
                            {{ $message->sender->first_name ?? 'Organisateur' }} {{ $message->sender->last_name ?? 'Événement' }}
                        </div>
                        <div class="message-date">
                            {{ date('d/m/Y H:i', strtotime($message->created_at ?? '2024-06-01 10:30')) }}
                        </div>
                    </div>
                    <h4 style="margin-bottom: 8px; color: #333;">{{ $message->subject ?? 'Confirmation de votre réservation' }}</h4>
                    <div class="message-content">
                        {{ Str::limit($message->content ?? 'Bonjour, nous vous confirmons votre réservation pour l\'événement Concert de Jazz. Votre billet est maintenant disponible dans votre espace personnel.', 150) }}
                    </div>
                    <div style="margin-top: 10px;">
                        <button class="btn btn-secondary" onclick="readMessage('{{ $message->id ?? 1 }}')">
                            <i class="fas fa-eye"></i>
                            Lire le message
                        </button>
                    </div>
                </div>
                @empty
                <div class="message-item">
                    <div class="message-header">
                        <div class="message-sender">Organisateur Événement</div>
                        <div class="message-date">01/06/2024 10:30</div>
                    </div>
                    <h4 style="margin-bottom: 8px; color: #333;">Confirmation de votre réservation</h4>
                    <div class="message-content">
                        Bonjour, nous vous confirmons votre réservation pour l'événement Concert de Jazz. Votre billet est maintenant disponible dans votre espace personnel.
                    </div>
                    <div style="margin-top: 10px;">
                        <button class="btn btn-secondary" onclick="readMessage('1')">
                            <i class="fas fa-eye"></i>
                            Lire le message
                        </button>
                    </div>
                </div>
                <div class="message-item">
                    <div class="message-header">
                        <div class="message-sender">Support Event World</div>
                        <div class="message-date">28/05/2024 14:15</div>
                    </div>
                    <h4 style="margin-bottom: 8px; color: #333;">Bienvenue sur Event World</h4>
                    <div class="message-content">
                        Bienvenue sur Event World ! Découvrez notre programme de fidélité et gagnez des points à chaque achat. N'hésitez pas à nous contacter si vous avez des questions.
                    </div>
                    <div style="margin-top: 10px;">
                        <button class="btn btn-secondary" onclick="readMessage('2')">
                            <i class="fas fa-eye"></i>
                            Lire le message
                        </button>
                    </div>
                </div>
                @endforelse
            </div>
        </section>

        <!-- Profile Section -->
        <section id="profile" class="content-section">
            <div class="card">
                <h3 class="card-title">
                    <i class="fas fa-user"></i>
                    Mon profil
                </h3>
                <form id="profileForm" onsubmit="updateProfile(event)">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div class="form-group">
                            <label class="form-label" for="first_name">Prénom</label>
                            <input type="text" id="first_name" name="first_name" class="form-input"
                                   value="{{ auth()->user()->first_name ?? 'Jean' }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="last_name">Nom</label>
                            <input type="text" id="last_name" name="last_name" class="form-input"
                                   value="{{ auth()->user()->last_name ?? 'Dupont' }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-input"
                               value="{{ auth()->user()->email ?? 'jean.dupont@email.com' }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">Téléphone</label>
                        <input type="tel" id="phone" name="phone" class="form-input"
                               value="{{ auth()->user()->phone ?? '+33 1 23 45 67 89' }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="date_of_birth">Date de naissance</label>
                        <input type="date" id="date_of_birth" name="date_of_birth" class="form-input"
                               value="{{ auth()->user()->date_of_birth ?? '1990-01-01' }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="bio">Biographie</label>
                        <textarea id="bio" name="bio" class="form-input" rows="4"
                                  placeholder="Parlez-nous de vous...">{{ auth()->user()->bio ?? '' }}</textarea>
                    </div>

                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <button type="button" class="btn btn-secondary" onclick="resetForm()">
                            <i class="fas fa-undo"></i>
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Sauvegarder
                        </button>
                    </div>
                </form>
            </div>

            <div class="card">
                <h3 class="card-title">
                    <i class="fas fa-lock"></i>
                    Sécurité
                </h3>
                <form id="passwordForm" onsubmit="updatePassword(event)">
                    <div class="form-group">
                        <label class="form-label" for="current_password">Mot de passe actuel</label>
                        <input type="password" id="current_password" name="current_password" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="new_password">Nouveau mot de passe</label>
                        <input type="password" id="new_password" name="new_password" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="confirm_password">Confirmer le mot de passe</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-input" required>
                    </div>

                    <div style="text-align: right;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-key"></i>
                            Changer le mot de passe
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <!-- QR Code Modal -->
    <div id="qrModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeQRModal()">&times;</span>
            <h2 style="margin-bottom: 20px;">QR Code du billet</h2>
            <div class="qr-code">
                <i class="fas fa-qrcode"></i>
            </div>
            <p style="color: #666; margin-top: 15px;">
                Présentez ce QR code à l'entrée de l'événement
            </p>
            <div style="margin-top: 20px;">
                <button class="btn btn-primary" onclick="downloadQR()">
                    <i class="fas fa-download"></i>
                    Télécharger
                </button>
            </div>
        </div>
    </div>

    <script>
        // Navigation entre les sections
        function showSection(sectionId) {
            // Masquer toutes les sections
            const sections = document.querySelectorAll('.content-section');
            sections.forEach(section => {
                section.classList.remove('active');
            });

            // Désactiver tous les onglets
            const tabs = document.querySelectorAll('.nav-tab');
            tabs.forEach(tab => {
                tab.classList.remove('active');
            });

            // Afficher la section demandée
            document.getElementById(sectionId).classList.add('active');

            // Activer l'onglet correspondant
            event.target.classList.add('active');
        }

        // Gestion du QR Code
        function showQRCode(qrCode) {
            document.getElementById('qrModal').style.display = 'block';
            // Ici vous pourriez générer le vrai QR code avec la valeur qrCode
            console.log('QR Code:', qrCode);
        }

        function closeQRModal() {
            document.getElementById('qrModal').style.display = 'none';
        }

        function downloadQR() {
            // Logique pour télécharger le QR code
            alert('Téléchargement du QR code...');
        }

        // Gestion des favoris
        function removeFavorite(eventId) {
            if (confirm('Êtes-vous sûr de vouloir retirer cet événement de vos favoris ?')) {
                // Ici vous feriez un appel AJAX pour supprimer le favori
                console.log('Suppression du favori:', eventId);
                alert('Événement retiré des favoris');
                // Reload la section ou masquer l'élément
            }
        }

        // Gestion des récompenses
        function redeemReward(rewardId) {
            if (confirm('Voulez-vous échanger vos points contre cette récompense ?')) {
                // Ici vous feriez un appel AJAX pour échanger la récompense
                console.log('Échange de récompense:', rewardId);
                alert('Récompense échangée avec succès !');
                // Mettre à jour l'affichage des points
            }
        }

        // Gestion des messages
        function readMessage(messageId) {
            // Ici vous feriez un appel AJAX pour marquer le message comme lu
            console.log('Lecture du message:', messageId);
            // Afficher le message complet dans une modal ou rediriger
            alert('Ouverture du message...');
        }

        // Gestion du profil
        function updateProfile(event) {
            event.preventDefault();
            const formData = new FormData(event.target);

            // Ici vous feriez un appel AJAX pour mettre à jour le profil
            console.log('Mise à jour du profil:', Object.fromEntries(formData));
            alert('Profil mis à jour avec succès !');
        }

        function resetForm() {
            document.getElementById('profileForm').reset();
        }

        function updatePassword(event) {
            event.preventDefault();
            const formData = new FormData(event.target);

            // Vérifier que les mots de passe correspondent
            if (formData.get('new_password') !== formData.get('confirm_password')) {
                alert('Les mots de passe ne correspondent pas !');
                return;
            }

            // Ici vous feriez un appel AJAX pour changer le mot de passe
            console.log('Changement de mot de passe');
            alert('Mot de passe modifié avec succès !');
            event.target.reset();
        }

        // Fermer les modals en cliquant à l'extérieur
        window.onclick = function(event) {
            const modal = document.getElementById('qrModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

        // Animation au chargement
        document.addEventListener('DOMContentLoaded', function() {
            // Ajouter des animations d'entrée
            const cards = document.querySelectorAll('.card, .ticket-card, .event-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Recherche en temps réel
        document.addEventListener('DOMContentLoaded', function() {
            const searchInputs = document.querySelectorAll('.search-input');
            searchInputs.forEach(input => {
                input.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const section = e.target.closest('.content-section');

                    if (section.id === 'tickets') {
                        const tickets = section.querySelectorAll('.ticket-card');
                        tickets.forEach(ticket => {
                            const title = ticket.querySelector('h3').textContent.toLowerCase();
                            if (title.includes(searchTerm)) {
                                ticket.style.display = 'block';
                            } else {
                                ticket.style.display = 'none';
                            }
                        });
                    } else if (section.id === 'messages') {
                        const messages = section.querySelectorAll('.message-item');
                        messages.forEach(message => {
                            const sender = message.querySelector('.message-sender').textContent.toLowerCase();
                            const subject = message.querySelector('h4').textContent.toLowerCase();
                            const content = message.querySelector('.message-content').textContent.toLowerCase();

                            if (sender.includes(searchTerm) || subject.includes(searchTerm) || content.includes(searchTerm)) {
                                message.style.display = 'block';
                            } else {
                                message.style.display = 'none';
                            }
                        });
                    }
                });
            });
        });

        // Notifications en temps réel (simulation)
        function simulateNotifications() {
            const notifications = [
                "Nouveau message reçu",
                "Votre événement commence dans 2 heures",
                "Nouveaux points de fidélité gagnés",
                "Événement ajouté à vos favoris"
            ];

            setInterval(() => {
                if (Math.random() > 0.8) { // 20% de chance
                    const randomNotif = notifications[Math.floor(Math.random() * notifications.length)];
                    showNotification(randomNotif);
                }
            }, 10000); // Vérifier toutes les 10 secondes
        }

        function showNotification(message) {
            // Créer une notification toast
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(45deg, #667eea, #764ba2);
                color: white;
                padding: 15px 20px;
                border-radius: 10px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.3);
                z-index: 10000;
                opacity: 0;
                transform: translateX(100px);
                transition: all 0.3s ease;
            `;
            toast.innerHTML = `
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-bell"></i>
                    <span>${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" style="background: none; border: none; color: white; margin-left: 10px; cursor: pointer;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;

            document.body.appendChild(toast);

            // Animation d'entrée
            setTimeout(() => {
                toast.style.opacity = '1';
                toast.style.transform = 'translateX(0)';
            }, 100);

            // Suppression automatique après 5 secondes
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100px)';
                setTimeout(() => {
                    if (toast.parentElement) {
                        toast.remove();
                    }
                }, 300);
            }, 5000);
        }

        // Initialiser les notifications simulées
        // simulateNotifications();

        // Gestion responsive du menu
        function toggleMobileMenu() {
            const navTabs = document.querySelector('.nav-tabs');
            navTabs.classList.toggle('mobile-open');
        }

        // Ajouter un bouton hamburger pour mobile
        if (window.innerWidth <= 768) {
            const header = document.querySelector('.header');
            const hamburger = document.createElement('button');
            hamburger.innerHTML = '<i class="fas fa-bars"></i>';
            hamburger.style.cssText = `
                background: none;
                border: none;
                font-size: 20px;
                color: #333;
                cursor: pointer;
                padding: 10px;
            `;
            hamburger.onclick = toggleMobileMenu;
            header.appendChild(hamburger);
        }
    </script>

    <style>
        /* Styles supplémentaires pour les messages non lus */
        .message-item.unread {
            border-left-color: #ff6b6b;
            background: rgba(255, 107, 107, 0.05);
        }

        .message-item.unread .message-sender::after {
            content: '●';
            color: #ff6b6b;
            margin-left: 5px;
        }

        /* Animation des cartes au survol */
        .stat-card:hover {
            transform: translateY(-5px) scale(1.02);
        }

        /* Responsive pour les notifications */
        @media (max-width: 768px) {
            .modal-content {
                width: 95%;
                margin: 10% auto;
                padding: 20px;
            }

            .nav-tabs.mobile-open {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                background: white;
                z-index: 1000;
                flex-direction: column;
                max-height: 100vh;
                overflow-y: auto;
            }
        }

        /* Amélioration de l'accessibilité */
        .btn:focus,
        .form-input:focus,
        .nav-tab:focus {
            outline: 2px solid #667eea;
            outline-offset: 2px;
        }

        /* Animation de chargement */
        .loading {
            opacity: 0.5;
            pointer-events: none;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            border: 2px solid #667eea;
            border-top: 2px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
    </style>
</body>
</html>
