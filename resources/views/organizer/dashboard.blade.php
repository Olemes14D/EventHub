<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Organisateur - Event World</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(45deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 1rem;
        }

        .nav-menu {
            padding: 1rem 0;
        }

        .nav-item {
            margin: 0.5rem 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: #333;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(102, 126, 234, 0.1);
            border-left-color: #667eea;
            color: #667eea;
        }

        .nav-link i {
            margin-right: 1rem;
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 2rem;
            overflow-x: auto;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1.5rem 2rem;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #333;
            font-size: 2rem;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.8);
            color: #333;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 1.5rem;
            color: white;
        }

        .stat-icon.events { background: linear-gradient(45deg, #667eea, #764ba2); }
        .stat-icon.participants { background: linear-gradient(45deg, #f093fb, #f5576c); }
        .stat-icon.revenue { background: linear-gradient(45deg, #4facfe, #00f2fe); }
        .stat-icon.messages { background: linear-gradient(45deg, #43e97b, #38f9d7); }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        /* Events Table */
        .content-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .section-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-title {
            font-size: 1.3rem;
            color: #333;
            font-weight: 600;
        }

        .table-container {
            padding: 1.5rem 2rem;
            overflow-x: auto;
        }

        .events-table {
            width: 100%;
            border-collapse: collapse;
        }

        .events-table th,
        .events-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .events-table th {
            font-weight: 600;
            color: #333;
            background: rgba(102, 126, 234, 0.05);
        }

        .event-title {
            font-weight: 600;
            color: #333;
        }

        .event-status {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-published { background: rgba(67, 233, 123, 0.2); color: #43e97b; }
        .status-draft { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
        .status-cancelled { background: rgba(245, 87, 108, 0.2); color: #f5576c; }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-small {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
            border-radius: 8px;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .quick-action {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
        }

        .quick-action:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .quick-action i {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #667eea;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -280px;
                top: 0;
                height: 100vh;
                z-index: 1000;
                transition: left 0.3s ease;
            }

            .sidebar.open {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .header-actions {
                justify-content: center;
            }
        }

        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            padding: 0.8rem;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #000;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
    </style>
</head>
<body>
    <button class="mobile-menu-btn" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">Event World</div>
                <p style="color: #666; font-size: 0.9rem;">Organisateur</p>
            </div>

            <div class="user-info">
                <div class="user-avatar">
                     {{ substr(auth()->user()->first_name, 0, 1) }}{{ substr(auth()->user()->last_name, 0, 1) }}

                </div>
                <div>
                    <div style="font-weight: 600; color: #333;">
                         {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}

                    </div>
                    <div style="font-size: 0.8rem; color: #666;">
                         {{ auth()->user()->email }}

                    </div>
                </div>
            </div>

            <nav class="nav-menu">
                <div class="nav-item">
                    <a href="#" class="nav-link active" onclick="showSection('dashboard')">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('events')">
                        <i class="fas fa-calendar-alt"></i>
                        Mes Événements
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('create-event')">
                        <i class="fas fa-plus-circle"></i>
                        Créer Événement
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('participants')">
                        <i class="fas fa-users"></i>
                        Participants
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('tickets')">
                        <i class="fas fa-ticket-alt"></i>
                        Gestion Billets
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('statistics')">
                        <i class="fas fa-chart-bar"></i>
                        Statistiques
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('messages')">
                        <i class="fas fa-envelope"></i>
                        Messages
                        <span style="background: #f5576c; color: white; border-radius: 10px; padding: 0.2rem 0.5rem; font-size: 0.7rem; margin-left: auto;">3</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('team')">
                        <i class="fas fa-user-friends"></i>
                        Gestion Équipe
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('settings')">
                        <i class="fas fa-cog"></i>
                        Paramètres
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Dashboard Section -->
            <div id="dashboard-section" class="content-section">
                <header class="header">
                    <h1>Dashboard Organisateur</h1>
                    <div class="header-actions">
                        <button class="btn btn-secondary" onclick="showSection('statistics')">
                            <i class="fas fa-chart-line"></i>
                            Voir Analytics
                        </button>
                        <button class="btn btn-primary" >
                            <i class="fas fa-plus"></i>
                            <a href="/organizer/events/create">Nouvel Événement</a>

                        </button>
                    </div>
                </header>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon events">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="stat-number">
                             {{ $totalEvents ?? 12 }}
                            12
                        </div>
                        <div class="stat-label">Événements Créés</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon participants">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-number">
                             {{ $totalParticipants ?? 247 }}
                            247
                        </div>
                        <div class="stat-label">Participants Totaux</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon revenue">
                            <i class="fas fa-euro-sign"></i>
                        </div>
                        <div class="stat-number">
                             {{ number_format($totalRevenue ?? 15420, 0, ',', ' ') }}
                            15 420
                        </div>
                        <div class="stat-label">Revenus (€)</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon messages">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="stat-number">
                             {{ $unreadMessages ?? 3 }}
                            3
                        </div>
                        <div class="stat-label">Messages Non Lus</div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="content-section">
                    <div class="section-header">
                        <h2 class="section-title">Actions Rapides</h2>
                    </div>
                    <div style="padding: 1.5rem 2rem;">
                        <div class="quick-actions">
                            <a href="#" class="quick-action" onclick="openModal('createEventModal')">
                                <i class="fas fa-plus-circle"></i>
                                <div>Créer un Événement</div>
                            </a>
                            <a href="#" class="quick-action" onclick="showSection('participants')">
                                <i class="fas fa-user-check"></i>
                                <div>Scanner QR Code</div>
                            </a>
                            <a href="#" class="quick-action" onclick="showSection('messages')">
                                <i class="fas fa-bullhorn"></i>
                                <div>Envoyer Annonce</div>
                            </a>
                            <a href="#" class="quick-action" onclick="showSection('statistics')">
                                <i class="fas fa-download"></i>
                                <div>Exporter Données</div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Events -->
                <div class="content-section">
                    <div class="section-header">
                        <h2 class="section-title">Événements Récents</h2>
                        <button class="btn btn-secondary" onclick="showSection('events')">
                            Voir Tous
                        </button>
                    </div>
                    <div class="table-container">
                        <table class="events-table">
                            <thead>
                                <tr>
                                    <th>Événement</th>
                                    <th>Date</th>
                                    <th>Participants</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                 @forelse($recentEvents ?? [] as $event)
                                <tr>
                                    <td>
                                        <div class="event-title">Conférence Tech 2025</div>
                                        <div style="font-size: 0.8rem; color: #666;">Technologie</div>
                                    </td>
                                    <td>15 Juin 2025</td>
                                    <td>45/100</td>
                                    <td><span class="event-status status-published">Publié</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-primary btn-small">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-secondary btn-small">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="event-title">Workshop Design UX</div>
                                        <div style="font-size: 0.8rem; color: #666;">Formation</div>
                                    </td>
                                    <td>20 Juin 2025</td>
                                    <td>12/25</td>
                                    <td><span class="event-status status-draft">Brouillon</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-primary btn-small">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-secondary btn-small">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                 @empty
                                 <tr>
                                    <td colspan="5" style="text-align: center; color: #666; padding: 2rem;">
                                        Aucun événement récent
                                    </td>
                                </tr>
                                 @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Other sections would be added here with display: none initially -->
            <div id="events-section" class="content-section" style="display: none;">
                <div class="section-header">

                <div class="container">
                    <!-- En-tête -->
                    <div class="header">
                        <div class="header-content">
                            <h1 class="page-title">Mes Événements</h1>
                            <a href="/organizer/events/create" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                Créer un événement
                            </a>
                        </div>
                    </div>

                    <!-- Statistiques -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-number" id="totalEvents">12</div>
                            <div class="stat-label">Événements totaux</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number" id="publishedEvents">8</div>
                            <div class="stat-label">Événements publiés</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number" id="totalTickets">245</div>
                            <div class="stat-label">Billets vendus</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number" id="totalRevenue">€12,450</div>
                            <div class="stat-label">Revenus totaux</div>
                        </div>
                    </div>

                    <!-- Filtres -->
                    <div class="filters-section">
                        <div class="filters-grid">
                            <div class="form-group">
                                <label class="form-label">Rechercher</label>
                                <input type="text" class="form-input" id="searchInput" placeholder="Nom de l'événement...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Statut</label>
                                <select class="form-select" id="statusFilter">
                                    <option value="">Tous les statuts</option>
                                    <option value="published">Publié</option>
                                    <option value="draft">Brouillon</option>
                                    <option value="cancelled">Annulé</option>
                                    <option value="completed">Terminé</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Catégorie</label>
                                <select class="form-select" id="categoryFilter">
                                    <option value="">Toutes les catégories</option>
                                    <option value="1">Conférence</option>
                                    <option value="2">Concert</option>
                                    <option value="3">Sport</option>
                                    <option value="4">Formation</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <button class="btn btn-secondary" onclick="clearFilters()">
                                    <i class="fas fa-times"></i>
                                    Réinitialiser
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Liste des événements -->
                    <div class="events-grid" id="eventsGrid">
                        <!-- Événement exemple 1 -->
                        <div class="event-card" data-status="published" data-category="1">
                            <div class="event-image">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="event-content">
                                <span class="event-status status-published">Publié</span>
                                <h3 class="event-title">Conférence Tech 2025</h3>
                                <div class="event-meta">
                                    <div class="event-meta-item">
                                        <i class="fas fa-calendar"></i>
                                        <span>15 Juin 2025 - 10:00</span>
                                    </div>
                                    <div class="event-meta-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span>Centre de Conférence, Cotonou</span>
                                    </div>
                                    <div class="event-meta-item">
                                        <i class="fas fa-users"></i>
                                        <span>500 places max</span>
                                    </div>
                                </div>
                                <div class="event-stats">
                                    <div class="event-stat">
                                        <div class="event-stat-number">324</div>
                                        <div class="event-stat-label">Billets vendus</div>
                                    </div>
                                    <div class="event-stat">
                                        <div class="event-stat-number">€4,860</div>
                                        <div class="event-stat-label">Revenus</div>
                                    </div>
                                    <div class="event-stat">
                                        <div class="event-stat-number">65%</div>
                                        <div class="event-stat-label">Taux de remplissage</div>
                                    </div>
                                </div>
                                <div class="event-actions">
                                    <a href="/organizer/events/1" class="btn btn-primary btn-sm">
                                        <i class="fas fa-eye"></i>
                                        Voir
                                    </a>
                                    <a href="/organizer/events/1/edit" class="btn btn-outline btn-sm">
                                        <i class="fas fa-edit"></i>
                                        Modifier
                                    </a>
                                    <a href="/organizer/events/1/participants" class="btn btn-outline btn-sm">
                                        <i class="fas fa-users"></i>
                                        Participants
                                    </a>
                                    <a href="/organizer/events/1/tickets" class="btn btn-outline btn-sm">
                                        <i class="fas fa-ticket-alt"></i>
                                        Billets
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Événement exemple 2 -->
                        <div class="event-card" data-status="draft" data-category="2">
                            <div class="event-image">
                                <i class="fas fa-music"></i>
                            </div>
                            <div class="event-content">
                                <span class="event-status status-draft">Brouillon</span>
                                <h3 class="event-title">Concert Jazz Night</h3>
                                <div class="event-meta">
                                    <div class="event-meta-item">
                                        <i class="fas fa-calendar"></i>
                                        <span>25 Juillet 2025 - 20:00</span>
                                    </div>
                                    <div class="event-meta-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span>Salle de Concert, Porto-Novo</span>
                                    </div>
                                    <div class="event-meta-item">
                                        <i class="fas fa-users"></i>
                                        <span>200 places max</span>
                                    </div>
                                </div>
                                <div class="event-stats">
                                    <div class="event-stat">
                                        <div class="event-stat-number">0</div>
                                        <div class="event-stat-label">Billets vendus</div>
                                    </div>
                                    <div class="event-stat">
                                        <div class="event-stat-number">€0</div>
                                        <div class="event-stat-label">Revenus</div>
                                    </div>
                                    <div class="event-stat">
                                        <div class="event-stat-number">0%</div>
                                        <div class="event-stat-label">Taux de remplissage</div>
                                    </div>
                                </div>
                                <div class="event-actions">
                                    <a href="/organizer/events/2/edit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit"></i>
                                        Terminer
                                    </a>
                                    <button class="btn btn-outline btn-sm" onclick="publishEvent(2)">
                                        <i class="fas fa-upload"></i>
                                        Publier
                                    </button>
                                    <button class="btn btn-outline btn-sm" onclick="deleteEvent(2)">
                                        <i class="fas fa-trash"></i>
                                        Supprimer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- État vide (masqué par défaut) -->
                    <div class="empty-state" id="emptyState" style="display: none;">
                        <div class="empty-icon">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <h3 class="empty-title">Aucun événement trouvé</h3>
                        <p class="empty-text">Commencez par créer votre premier événement pour développer votre audience.</p>
                        <a href="/organizer/events/create" class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            Créer mon premier événement
                        </a>
                    </div>
                </div>

                <script>
                    // Données d'exemple (à remplacer par des appels API)
                    const events = [
                        {
                            id: 1,
                            title: 'Conférence Tech 2025',
                            status: 'published',
                            category: 1,
                            ticketsSold: 324,
                            revenue: 4860,
                            capacity: 500
                        },
                        {
                            id: 2,
                            title: 'Concert Jazz Night',
                            status: 'draft',
                            category: 2,
                            ticketsSold: 0,
                            revenue: 0,
                            capacity: 200
                        }
                    ];

                    // Fonction de recherche et filtrage
                    function filterEvents() {
                        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
                        const statusFilter = document.getElementById('statusFilter').value;
                        const categoryFilter = document.getElementById('categoryFilter').value;

                        const eventCards = document.querySelectorAll('.event-card');
                        let visibleCount = 0;

                        eventCards.forEach(card => {
                            const title = card.querySelector('.event-title').textContent.toLowerCase();
                            const status = card.dataset.status;
                            const category = card.dataset.category;

                            const matchesSearch = title.includes(searchTerm);
                            const matchesStatus = !statusFilter || status === statusFilter;
                            const matchesCategory = !categoryFilter || category === categoryFilter;

                            if (matchesSearch && matchesStatus && matchesCategory) {
                                card.style.display = 'block';
                                visibleCount++;
                            } else {
                                card.style.display = 'none';
                            }
                        });

                        // Afficher l'état vide si aucun événement n'est visible
                        const emptyState = document.getElementById('emptyState');
                        const eventsGrid = document.getElementById('eventsGrid');

                        if (visibleCount === 0) {
                            emptyState.style.display = 'block';
                            eventsGrid.style.display = 'none';
                        } else {
                            emptyState.style.display = 'none';
                            eventsGrid.style.display = 'grid';
                        }
                    }

                    // Fonction pour réinitialiser les filtres
                    function clearFilters() {
                        document.getElementById('searchInput').value = '';
                        document.getElementById('statusFilter').value = '';
                        document.getElementById('categoryFilter').value = '';
                        filterEvents();
                    }

                    // Fonction pour publier un événement
                    function publishEvent(eventId) {
                        if (confirm('Êtes-vous sûr de vouloir publier cet événement ?')) {
                            // Appel API pour publier l'événement
                            console.log('Publication de l\'événement:', eventId);

                            // Simulation de mise à jour de l'interface
                            const card = document.querySelector(`[data-event-id="${eventId}"]`);
                            if (card) {
                                const statusBadge = card.querySelector('.event-status');
                                statusBadge.textContent = 'Publié';
                                statusBadge.className = 'event-status status-published';
                                card.dataset.status = 'published';
                            }

                            // Afficher notification de succès
                            showNotification('Événement publié avec succès !', 'success');
                        }
                    }

                    // Fonction pour supprimer un événement
                    function deleteEvent(eventId) {
                        if (confirm('Êtes-vous sûr de vouloir supprimer cet événement ? Cette action est irréversible.')) {
                            // Appel API pour supprimer l'événement
                            console.log('Suppression de l\'événement:', eventId);

                            // Simulation de suppression de l'interface
                            const card = document.querySelector(`[data-event-id="${eventId}"]`);
                            if (card) {
                                card.remove();
                            }

                            // Vérifier s'il faut afficher l'état vide
                            filterEvents();

                            // Afficher notification de succès
                            showNotification('Événement supprimé avec succès !', 'success');
                        }
                    }

                    // Fonction pour afficher les notifications
                    function showNotification(message, type = 'info') {
                        // Créer l'élément de notification
                        const notification = document.createElement('div');
                        notification.className = `notification notification-${type}`;
                        notification.innerHTML = `
                            <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
                            ${message}
                        `;

                        // Ajouter les styles si pas déjà présents
                        if (!document.querySelector('#notification-styles')) {
                            const styles = document.createElement('style');
                            styles.id = 'notification-styles';
                            styles.textContent = `
                                .notification {
                                    position: fixed;
                                    top: 20px;
                                    right: 20px;
                                    padding: 1rem 1.5rem;
                                    border-radius: 8px;
                                    color: white;
                                    font-weight: 600;
                                    z-index: 1000;
                                    display: flex;
                                    align-items: center;
                                    gap: 0.5rem;
                                    animation: slideIn 0.3s ease;
                                }
                                .notification-success {
                                    background-color: #10b981;
                                }
                                .notification-error {
                                    background-color: #ef4444;
                                }
                                .notification-info {
                                    background-color: #3b82f6;
                                }
                                @keyframes slideIn {
                                    from {
                                        transform: translateX(100%);
                                        opacity: 0;
                                    }
                                    to {
                                        transform: translateX(0);
                                        opacity: 1;
                                    }
                                }
                            `;
                            document.head.appendChild(styles);
                        }

                        // Ajouter au DOM
                        document.body.appendChild(notification);

                        // Supprimer après 3 secondes
                        setTimeout(() => {
                            notification.remove();
                        }, 3000);
                    }

                    // Événements de filtrage
                    document.getElementById('searchInput').addEventListener('input', filterEvents);
                    document.getElementById('statusFilter').addEventListener('change', filterEvents);
                    document.getElementById('categoryFilter').addEventListener('change', filterEvents);

                    // Initialisation
                    document.addEventListener('DOMContentLoaded', function() {
                        // Simulation de chargement des statistiques
                        setTimeout(() => {
                            // Ici vous feriez un appel API pour récupérer les vraies données
                            console.log('Statistiques chargées');
                        }, 1000);
                    });
                </script>

                            </div>
                            <!-- Events list content here -->
                        </div>
                        <div id="participants-section" class="content-section" style="display: none;">
                        {{-- <div class="section-header"> --}}

                        <div class="container">
                            <div class="dashboard-container">
                            <!-- Header Section -->

                            <!-- Statistics Cards -->
                            <div class="stats-grid">
                                <div><h1> Participants</h1>
                                <p>{{ $event->title ?? '' }}</p></div>
                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-ticket-alt"></i>
                                    </div>
                                    <div class="stat-number" id="totalTickets">{{ $totalTickets ?? 0 }}</div>
                                    <div class="stat-label">Billets Vendus</div>
                                </div>

                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="stat-number" id="checkedIn">{{ $checkedIn ?? 0 }}</div>
                                    <div class="stat-label">Check-in Effectués</div>
                                </div>

                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-euro-sign"></i>
                                    </div>
                                    <div class="stat-number">{{ $totalRevenue ?? '0' }}€</div>
                                    <div class="stat-label">Revenus Total</div>
                                </div>

                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-percentage"></i>
                                    </div>
                                    <div class="stat-number" id="attendanceRate">{{ $attendanceRate ?? '0' }}%</div>
                                    <div class="stat-label">Taux de Présence</div>
                                </div>
                            </div>

                            <!-- Main Content -->
                            <div class="main-content">
                                <!-- Controls Section -->
                                <div class="controls-section">
                                    <div class="search-filters">
                                        <div class="search-box">
                                            <input type="text" id="searchInput" placeholder="Rechercher un participant...">
                                            <i class="fas fa-search"></i>
                                        </div>

                                        <select class="filter-select" id="statusFilter">
                                            <option value="">Tous les statuts</option>
                                            <option value="valid">Billets Valides</option>
                                            <option value="used">Billets Utilisés</option>
                                            <option value="cancelled">Billets Annulés</option>
                                        </select>

                                        <select class="filter-select" id="ticketTypeFilter">
                                            <option value="">Tous les types</option>
                                            @if(isset($ticketTypes))
                                                @foreach($ticketTypes as $type)
                                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                                @endforeach
                                            @else
                                                <option value="1">VIP</option>
                                                <option value="2">Standard</option>
                                                <option value="3">Gratuit</option>
                                            @endif
                                        </select>
                                    </div>

                                    <div class="action-buttons">
                                        <button class="btn btn-secondary" onclick="exportParticipants()">
                                            <i class="fas fa-download"></i> Exporter
                                        </button>
                                        <button class="btn btn-primary" onclick="openMessageModal()">
                                            <i class="fas fa-envelope"></i> Message Groupe
                                        </button>
                                    </div>
                                </div>

                                <!-- Participants Table -->
                                <div class="participants-table">
                                    <div class="table-header">
                                        <div class="table-title">
                                            <i class="fas fa-list"></i> Liste des Participants
                                        </div>
                                        <div class="table-actions">
                                            <button class="btn btn-secondary" onclick="refreshTable()">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="loading" id="loadingIndicator">
                                        <div class="spinner"></div>
                                        <p>Chargement des participants...</p>
                                    </div>

                                    <div class="table-content">
                                        <table id="participantsTable">
                                            <thead>
                                                <tr>
                                                    <th>Participant</th>
                                                    <th>Type de Billet</th>
                                                    <th>Prix Payé</th>
                                                    <th>Date d'Achat</th>
                                                    <th>Statut</th>
                                                    <th>Check-in</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="participantsBody">
                                                <!-- Les données seront chargées par JavaScript -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Pagination -->
                                <div class="pagination" id="paginationContainer">
                                    <!-- Pagination sera générée par JavaScript -->
                                </div>
                            </div>
                        </div>

                        <!-- Modal pour envoyer un message -->
                        <div class="modal" id="messageModal">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h2 class="modal-title">Envoyer un Message</h2>
                                    <button class="close-modal" onclick="closeMessageModal()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <form id="messageForm">
                                    <div class="form-group">
                                        <label class="form-label">Destinataires</label>
                                        <select class="form-input" id="messageRecipients">
                                            <option value="all">Tous les participants</option>
                                            <option value="checked_in">Participants présents</option>
                                            <option value="not_checked_in">Participants absents</option>
                                            <option value="selected">Participants sélectionnés</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Sujet</label>
                                        <input type="text" class="form-input" id="messageSubject" placeholder="Sujet du message">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Message</label>
                                        <textarea class="form-input" id="messageContent" rows="5" placeholder="Votre message..."></textarea>
                                    </div>
                                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                                        <button type="button" class="btn btn-secondary" onclick="closeMessageModal()">Annuler</button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-paper-plane"></i> Envoyer
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        </div>
                        </div>
                        {{-- section de cration d'évènements --}}
                        <div id="create-event-section" class="content-section">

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
                    </div>
                    {{-- section de gestion de billet --}}

                    <div id="tickets-section" class="content-section" style="display: none;">

                        <div class="container">
                            <!-- Header -->
                            <div class="header">
                                <h1><i class="fas fa-ticket-alt"></i> Gestion des Billets</h1>
                                <div class="event-info">
                                    <strong>Événement actuel :</strong>
                                    <span id="currentEvent">{{ $event?->title ?? 'Aucun événement à venir' }}</span>
                                    <br>
                                    <small>
                                        <span id="eventDate">{{ $event?->start_date?->format('d/m/Y H:i') ?? '--/--/---- --:--' }}</span> -
                                        <span id="eventVenue">{{ $event?->venue_name ?? 'Aucun lieu' }}</span>
                                    </small>
                                </div>
                            </div>

                            <!-- Statistiques Overview -->
                            <div class="stats-overview">
                                <div class="stat-card">
                                    <div class="stat-number" id="totalRevenue">
                                        <!-- Blade: {{ number_format($totalRevenue, 0, ',', ' ') }} -->
                                        15,750
                                    </div>
                                    <div class="stat-label">Revenus (€)</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-number" id="ticketsSold">
                                        <!-- Blade: {{ $ticketsSold }} -->
                                        287
                                    </div>
                                    <div class="stat-label">Billets Vendus</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-number" id="ticketsRemaining">
                                        <!-- Blade: {{ $ticketsRemaining }} -->
                                        113
                                    </div>
                                    <div class="stat-label">Places Restantes</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-number" id="conversionRate">
                                        <!-- Blade: {{ number_format($conversionRate, 1) }} -->
                                        12.5
                                    </div>
                                    <div class="stat-label">Taux Conversion (%)</div>
                                </div>
                            </div>

                            <!-- Actions rapides -->
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title">
                                        <i class="fas fa-tools"></i>
                                        Actions Rapides
                                    </div>
                                </div>
                                <div class="actions">
                                    <button class="btn" onclick="openModal('createTicketModal')">
                                        <i class="fas fa-plus"></i> Nouveau Type de Billet
                                    </button>
                                    <button class="btn btn-secondary" onclick="exportParticipants()">
                                        <i class="fas fa-download"></i> Exporter Participants
                                    </button>
                                    <button class="btn btn-success" onclick="openScanner()">
                                        <i class="fas fa-qrcode"></i> Scanner QR
                                    </button>
                                </div>
                            </div>

                            <!-- Configuration des Types de Billets -->
                            <div class="table-container">
                                <div class="card-header">
                                    <div class="card-title">
                                        <i class="fas fa-cog"></i>
                                        Types de Billets
                                    </div>
                                </div>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>Prix</th>
                                            <th>Vendus / Disponibles</th>
                                            <th>Progression</th>
                                            <th>Période de Vente</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Blade: @foreach($ticketTypes as $ticket) -->
                                        <tr>
                                            <td>
                                                <strong>Billet Standard</strong>
                                                <br><small>Accès complet à l'événement</small>
                                            </td>
                                            <td><strong>55,00 €</strong></td>
                                            <td>
                                                <strong>180 / 250</strong>
                                                <div class="progress-bar">
                                                    <div class="progress-fill" style="width: 72%"></div>
                                                </div>
                                            </td>
                                            <td>72%</td>
                                            <td>
                                                <small>01/05/2025 - 15/07/2025</small>
                                            </td>
                                            <td>
                                                <span class="status-badge status-active">Actif</span>
                                            </td>
                                            <td>
                                                <div class="actions">
                                                    <button class="btn" onclick="editTicket(1)">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-danger" onclick="deleteTicket(1)">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <strong>Billet VIP</strong>
                                                <br><small>Accès privilégié + Meet & Greet</small>
                                            </td>
                                            <td><strong>120,00 €</strong></td>
                                            <td>
                                                <strong>45 / 50</strong>
                                                <div class="progress-bar">
                                                    <div class="progress-fill" style="width: 90%"></div>
                                                </div>
                                            </td>
                                            <td>90%</td>
                                            <td>
                                                <small>01/05/2025 - 15/07/2025</small>
                                            </td>
                                            <td>
                                                <span class="status-badge status-active">Actif</span>
                                            </td>
                                            <td>
                                                <div class="actions">
                                                    <button class="btn" onclick="editTicket(2)">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-danger" onclick="deleteTicket(2)">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <strong>Billet Étudiant</strong>
                                                <br><small>Tarif réduit sur justificatif</small>
                                            </td>
                                            <td><strong>35,00 €</strong></td>
                                            <td>
                                                <strong>62 / 100</strong>
                                                <div class="progress-bar">
                                                    <div class="progress-fill" style="width: 62%"></div>
                                                </div>
                                            </td>
                                            <td>62%</td>
                                            <td>
                                                <small>01/05/2025 - 10/07/2025</small>
                                            </td>
                                            <td>
                                                <span class="status-badge status-active">Actif</span>
                                            </td>
                                            <td>
                                                <div class="actions">
                                                    <button class="btn" onclick="editTicket(3)">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-danger" onclick="deleteTicket(3)">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <!-- Blade: @endforeach -->
                                    </tbody>
                                </table>
                            </div>

                            <!-- Commandes Récentes -->
                            <div class="table-container" style="margin-top: 30px;">
                                <div class="card-header">
                                    <div class="card-title">
                                        <i class="fas fa-shopping-cart"></i>
                                        Commandes Récentes
                                    </div>
                                </div>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>N° Commande</th>
                                            <th>Client</th>
                                            <th>Billets</th>
                                            <th>Total</th>
                                            <th>Date</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Blade: @foreach($recentOrders as $order) -->
                                        <tr>
                                            <td><strong>#EW-2025-001234</strong></td>
                                            <td>
                                                <strong>Marie Dubois</strong>
                                                <br><small>marie.dubois@email.com</small>
                                            </td>
                                            <td>2x Standard</td>
                                            <td><strong>110,00 €</strong></td>
                                            <td>02/06/2025 14:30</td>
                                            <td>
                                                <span class="status-badge status-active">Payée</span>
                                            </td>
                                            <td>
                                                <div class="actions">
                                                    <button class="btn" onclick="viewOrder(1234)">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button class="btn btn-secondary" onclick="refundOrder(1234)">
                                                        <i class="fas fa-undo"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>#EW-2025-001235</strong></td>
                                            <td>
                                                <strong>Jean Martin</strong>
                                                <br><small>jean.martin@email.com</small>
                                            </td>
                                            <td>1x VIP</td>
                                            <td><strong>120,00 €</strong></td>
                                            <td>02/06/2025 16:45</td>
                                            <td>
                                                <span class="status-badge status-active">Payée</span>
                                            </td>
                                            <td>
                                                <div class="actions">
                                                    <button class="btn" onclick="viewOrder(1235)">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button class="btn btn-secondary" onclick="refundOrder(1235)">
                                                        <i class="fas fa-undo"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <!-- Blade: @endforeach -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Modal Création Type de Billet -->
                        <div id="createTicketModal" class="modal">
                            <div class="modal-content">
                                <span class="close" onclick="closeModal('createTicketModal')">&times;</span>
                                <h2 style="margin-bottom: 25px; color: #2c3e50;">
                                    <i class="fas fa-plus"></i> Nouveau Type de Billet
                                </h2>
                                <form id="ticketForm">
                                    <div class="form-group">
                                        <label for="ticketName">Nom du billet *</label>
                                        <input type="text" id="ticketName" name="name" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="ticketDescription">Description</label>
                                        <textarea id="ticketDescription" name="description" class="form-control" rows="3"></textarea>
                                    </div>
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                        <div class="form-group">
                                            <label for="ticketPrice">Prix (€) *</label>
                                            <input type="number" id="ticketPrice" name="price" class="form-control" step="0.01" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="ticketQuantity">Quantité disponible *</label>
                                            <input type="number" id="ticketQuantity" name="quantity" class="form-control" required>
                                        </div>
                                    </div>
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                        <div class="form-group">
                                            <label for="saleStart">Début des ventes</label>
                                            <input type="datetime-local" id="saleStart" name="sale_start" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label for="saleEnd">Fin des ventes</label>
                                            <input type="datetime-local" id="saleEnd" name="sale_end" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="accessType">Type d'accès</label>
                                        <select id="accessType" name="access_type" class="form-control">
                                            <option value="physical">Physique</option>
                                            <option value="virtual">Virtuel</option>
                                            <option value="both">Hybride</option>
                                        </select>
                                    </div>
                                    <div class="actions" style="margin-top: 25px;">
                                        <button type="submit" class="btn">
                                            <i class="fas fa-save"></i> Créer le Billet
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="closeModal('createTicketModal')">
                                            <i class="fas fa-times"></i> Annuler
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        </div>
                            {{-- section statistics --}}
                    <div id="statistics-section" class="content-section" style="display: none;">
                        <div class="container">
                            <!-- Header -->
                            <div class="header">
                                <h1><i class="fas fa-chart-line"></i> Statistiques & Analytics</h1>
                                <div class="period-selector">
                                    <strong>Période d'analyse :</strong>
                                    <button class="period-btn active" onclick="setPeriod('7d')">7 jours</button>
                                    <button class="period-btn" onclick="setPeriod('30d')">30 jours</button>
                                    <button class="period-btn" onclick="setPeriod('90d')">3 mois</button>
                                    <button class="period-btn" onclick="setPeriod('1y')">1 an</button>
                                    <input type="date" id="customStart" class="period-btn" style="border-radius: 10px;">
                                    <span>à</span>
                                    <input type="date" id="customEnd" class="period-btn" style="border-radius: 10px;">
                                </div>
                            </div>

                            <!-- Métriques principales -->
                            <div class="stats-grid">
                                <div class="stat-card highlight">
                                    <div class="stat-icon">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                    <div class="stat-value" id="totalViews">
                                        <!-- Blade: {{ number_format($totalViews) }} -->
                                        12,847
                                    </div>
                                    <div class="stat-label">Vues Totales</div>
                                    <div class="stat-change positive">
                                        <i class="fas fa-arrow-up"></i> +15.2% vs période précédente
                                    </div>
                                </div>

                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="stat-value" id="uniqueVisitors">
                                        <!-- Blade: {{ number_format($uniqueVisitors) }} -->
                                        3,421
                                    </div>
                                    <div class="stat-label">Visiteurs Uniques</div>
                                    <div class="stat-change positive">
                                        <i class="fas fa-arrow-up"></i> +8.7%
                                    </div>
                                </div>

                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div class="stat-value" id="conversionRate">
                                        <!-- Blade: {{ number_format($conversionRate, 1) }}% -->
                                        12.5%
                                    </div>
                                    <div class="stat-label">Taux de Conversion</div>
                                    <div class="stat-change negative">
                                        <i class="fas fa-arrow-down"></i> -2.1%
                                    </div>
                                </div>

                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-euro-sign"></i>
                                    </div>
                                    <div class="stat-value" id="avgOrderValue">
                                        <!-- Blade: {{ number_format($avgOrderValue, 0) }}€ -->
                                        78€
                                    </div>
                                    <div class="stat-label">Panier Moyen</div>
                                    <div class="stat-change positive">
                                        <i class="fas fa-arrow-up"></i> +5.3%
                                    </div>
                                </div>

                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-heart"></i>
                                    </div>
                                    <div class="stat-value" id="totalFavorites">
                                        <!-- Blade: {{ number_format($totalFavorites) }} -->
                                        892
                                    </div>
                                    <div class="stat-label">Favoris</div>
                                    <div class="stat-change positive">
                                        <i class="fas fa-arrow-up"></i> +12.4%
                                    </div>
                                </div>

                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="stat-value" id="avgSessionTime">
                                        <!-- Blade: {{ $avgSessionTime }} -->
                                        4m 32s
                                    </div>
                                    <div class="stat-label">Temps de Session Moyen</div>
                                    <div class="stat-change positive">
                                        <i class="fas fa-arrow-up"></i> +7.8%
                                    </div>
                                </div>
                            </div>

                            <!-- Graphiques -->
                            <div class="chart-container">
                                <div class="chart-header">
                                    <div class="chart-title">
                                        <i class="fas fa-chart-area"></i>
                                        Évolution des Ventes
                                    </div>
                                </div>
                                <div class="chart-canvas">
                                    <canvas id="salesChart"></canvas>
                                </div>
                            </div>

                            <div class="chart-container">
                                <div class="chart-header">
                                    <div class="chart-title">
                                        <i class="fas fa-chart-pie"></i>
                                        Répartition des Sources de Trafic
                                    </div>
                                </div>
                                <div class="chart-canvas">
                                    <canvas id="trafficChart"></canvas>
                                </div>
                            </div>

                            <!-- Données démographiques -->
                            <div class="demographic-grid">
                                <div class="demographic-card">
                                    <div class="chart-header">
                                        <div class="chart-title">
                                            <i class="fas fa-birthday-cake"></i>
                                            Répartition par Âge
                                        </div>
                                    </div>
                                    <div class="demographic-item">
                                        <div class="demographic-label">18-24 ans</div>
                                        <div class="demographic-value">24%</div>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 24%"></div>
                                    </div>

                                    <div class="demographic-item">
                                        <div class="demographic-label">25-34 ans</div>
                                        <div class="demographic-value">35%</div>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 35%"></div>
                                    </div>

                                    <div class="demographic-item">
                                        <div class="demographic-label">35-44 ans</div>
                                        <div class="demographic-value">28%</div>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 28%"></div>
                                    </div>

                                    <div class="demographic-item">
                                        <div class="demographic-label">45+ ans</div>
                                        <div class="demographic-value">13%</div>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 13%"></div>
                                    </div>
                                </div>

                                <div class="demographic-card">
                                    <div class="chart-header">
                                        <div class="chart-title">
                                            <i class="fas fa-map-marker-alt"></i>
                                            Top Localisations
                                        </div>
                                    </div>
                                    <div class="demographic-item">
                                        <div class="demographic-label">Paris</div>
                                        <div class="demographic-value">42%</div>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 42%"></div>
                                    </div>

                                    <div class="demographic-item">
                                        <div class="demographic-label">Lyon</div>
                                        <div class="demographic-value">18%</div>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 18%"></div>
                                    </div>

                                    <div class="demographic-item">
                                        <div class="demographic-label">Marseille</div>
                                        <div class="demographic-value">12%</div>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 12%"></div>
                                    </div>

                                    <div class="demographic-item">
                                        <div class="demographic-label">Autres</div>
                                        <div class="demographic-value">28%</div>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 28%"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Comparaison avec événements précédents -->
                            <div class="chart-container">
                                <div class="chart-header">
                                    <div class="chart-title">
                                        <i class="fas fa-balance-scale"></i>
                                        Comparaison avec Événements Précédents
                                    </div>
                                </div>
                                <table class="comparison-table">
                                    <thead>
                                        <tr>
                                            <th>Événement</th>
                                            <th>Date</th>
                                            <th>Participants</th>
                                            <th>Revenus</th>
                                            <th>Taux Conversion</th>
                                            <th>Satisfaction</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Blade: @foreach($eventComparisons as $event) -->
                                        <tr>
                                            <td><strong>Concert Jazz Festival 2025</strong></td>
                                            <td>15/07/2025</td>
                                            <td>287</td>
                                            <td>15,750€</td>
                                            <td>12.5%</td>
                                            <td>4.8/5</td>
                                        </tr>
                                        <tr>
                                            <td>Concert Jazz Festival 2024</td>
                                            <td>16/07/2024</td>
                                            <td>245</td>
                                            <td>12,250€</td>
                                            <td>10.2%</td>
                                            <td>4.6/5</td>
                                        </tr>
                                        <tr>
                                            <td>Soirée Électro 2025</td>
                                            <td>20/05/2025</td>
                                            <td>412</td>
                                            <td>18,540€</td>
                                            <td>15.7%</td>
                                            <td>4.7/5</td>
                                        </tr>
                                        <!-- Blade: @endforeach -->
                                    </tbody>
                                </table>
                            </div>

                            <!-- Métriques d'engagement -->
                            <div class="metric-card">
                                <h3 style="margin-bottom: 20px; color: #2c3e50;">
                                    <i class="fas fa-comments"></i> Engagement & Interaction
                                </h3>
                                <div class="stats-grid">
                                    <div style="text-align: center;">
                                        <div style="font-size: 2rem; font-weight: 700; color: #667eea;">47</div>
                                        <div style="color: #6c757d;">Messages Reçus</div>
                                    </div>
                                    <div style="text-align: center;">
                                        <div style="font-size: 2rem; font-weight: 700; color: #667eea;">98%</div>
                                        <div style="color: #6c757d;">Taux de Réponse</div>
                                    </div>
                                    <div style="text-align: center;">
                                        <div style="font-size: 2rem; font-weight: 700; color: #667eea;">2h 15m</div>
                                        <div style="color: #6c757d;">Temps de Réponse Moyen</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section Export -->
                            <div class="export-section">
                                <div class="chart-header">
                                    <div class="chart-title">
                                        <i class="fas fa-download"></i>
                                        Exporter les Données
                                    </div>
                                </div>
                                <p style="color: #6c757d; margin-bottom: 20px;">
                                    Téléchargez vos données analytics sous différents formats pour une analyse approfondie.
                                </p>
                                <div class="export-buttons">
                                    <button class="btn" onclick="exportData('excel')">
                                        <i class="fas fa-file-excel"></i> Export Excel
                                    </button>
                                    <button class="btn btn-secondary" onclick="exportData('pdf')">
                                        <i class="fas fa-file-pdf"></i> Rapport PDF
                                    </button>
                                    <button class="btn btn-success" onclick="exportData('csv')">
                                        <i class="fas fa-file-csv"></i> Export CSV
                                    </button>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                    </div>
                    </div>



                        <!-- Add more sections as needed -->

                </main>
                </div>

                <!-- Create Event Modal -->
                <div id="createEventModal" class="modal">
                    <div class="modal-content">
                        <span class="close" onclick="closeModal('createEventModal')">&times;</span>
                        <h2 style="margin-bottom: 1.5rem; color: #333;">Créer un Nouvel Événement</h2>

                        <form id="createEventForm" action="{{ route('organizer.events.store') ?? '#' }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="title">Titre de l'événement *</label>
                                <input type="text" id="title" name="title" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="short_description">Description courte</label>
                                <input type="text" id="short_description" name="short_description" class="form-control" maxlength="255">
                            </div>

                            <div class="form-group">
                                <label for="description">Description complète</label>
                                <textarea id="description" name="description" class="form-control"></textarea>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <div class="form-group">
                                    <label for="start_date">Date de début *</label>
                                    <input type="datetime-local" id="start_date" name="start_date" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="end_date">Date de fin *</label>
                                    <input type="datetime-local" id="end_date" name="end_date" class="form-control" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="venue_type">Type de lieu</label>
                                <select id="venue_type" name="venue_type" class="form-control">
                                    <option value="physical">Physique</option>
                                    <option value="virtual">Virtuel</option>
                                    <option value="hybrid">Hybride</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="max_capacity">Capacité maximum</label>
                                <input type="number" id="max_capacity" name="max_capacity" class="form-control" min="1">
                            </div>

                            <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem;">
                                <button type="button" class="btn btn-secondary" onclick="closeModal('createEventModal')">
                                    Annuler
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i>
                                    Créer l'Événement
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

    <script>
        // Toggle sidebar for mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('open');
        }

        // Show different sections
        function showSection(sectionName) {
            // Hide all sections
            const sections = document.querySelectorAll('[id$="-section"]');
            sections.forEach(section => {
                section.style.display = 'none';
            });

            // Show selected section
            const targetSection = document.getElementById(sectionName + '-section');
            if (targetSection) {
                targetSection.style.display = 'block';
            } else {
                // If section doesn't exist, show dashboard
                document.getElementById('dashboard-section').style.display = 'block';
            }

            // Update active nav link
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.classList.remove('active');
            });
            event.target.classList.add('active');

            // Close sidebar on mobile after selection
            if (window.innerWidth <= 768) {
                document.getElementById('sidebar').classList.remove('open');
            }
        }

        // Modal functions
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        }

        // Form submission handler
        document.getElementById('createEventForm')?.addEventListener('submit', function(e) {
            e.preventDefault();

            // Here you would normally submit the form via AJAX or Laravel form handling
            // For demo purposes, we'll just show an alert
            alert('Événement créé avec succès! (Demo)');
            closeModal('createEventModal');

            // In a real Laravel app, you might use:
             this.submit(); // for normal form submission
            // or handle via AJAX for better UX
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Set initial active section
            showSection('dashboard');

            // Add smooth scrolling for better UX
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                });
            });
        });

        // Handle responsive behavior
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                document.getElementById('sidebar').classList.remove('open');
            }
        });
    </script>

    {{-- Script de la section participants --}}

    <script>
        // Données simulées - À remplacer par des données réelles depuis le backend
        let participants = [
            {
                id: 1,
                name: "Jean Dupont",
                email: "jean.dupont@email.com",
                phone: "+33123456789",
                ticket_type: "VIP",
                price_paid: 150.00,
                status: "valid",
                checked_in: true,
                checked_in_at: "2024-01-15 14:30:00",
                created_at: "2024-01-10 10:15:00",
                ticket_number: "TK001234"
            },
            {
                id: 2,
                name: "Marie Martin",
                email: "marie.martin@email.com",
                phone: "+33987654321",
                ticket_type: "Standard",
                price_paid: 75.00,
                status: "valid",
                checked_in: false,
                checked_in_at: null,
                created_at: "2024-01-12 16:20:00",
                ticket_number: "TK001235"
            },
            {
                id: 3,
                name: "Pierre Durand",
                email: "pierre.durand@email.com",
                phone: "+33555444333",
                ticket_type: "Gratuit",
                price_paid: 0.00,
                status: "used",
                checked_in: true,
                checked_in_at: "2024-01-15 15:45:00",
                created_at: "2024-01-08 12:30:00",
                ticket_number: "TK001236"
            },
            {
                id: 4,
                name: "Sophie Bernard",
                email: "sophie.bernard@email.com",
                phone: "+33666777888",
                ticket_type: "VIP",
                price_paid: 150.00,
                status: "cancelled",
                checked_in: false,
                checked_in_at: null,
                created_at: "2024-01-05 09:45:00",
                ticket_number: "TK001237"
            }
        ];

        let currentPage = 1;
        let itemsPerPage = 10;
        let filteredParticipants = [...participants];

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            renderParticipants();
            setupEventListeners();
            updateStats();
        });

        function setupEventListeners() {
            // Recherche en temps réel
            document.getElementById('searchInput').addEventListener('input', filterParticipants);

            // Filtres
            document.getElementById('statusFilter').addEventListener('change', filterParticipants);
            document.getElementById('ticketTypeFilter').addEventListener('change', filterParticipants);

            // Formulaire de message
            document.getElementById('messageForm').addEventListener('submit', sendMessage);
        }

        function filterParticipants() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            const typeFilter = document.getElementById('ticketTypeFilter').value;

            filteredParticipants = participants.filter(participant => {
                const matchesSearch = participant.name.toLowerCase().includes(searchTerm) ||
                                    participant.email.toLowerCase().includes(searchTerm);

                const matchesStatus = !statusFilter || participant.status === statusFilter;

                const matchesType = !typeFilter || participant.ticket_type.toLowerCase().includes(typeFilter.toLowerCase());

                return matchesSearch && matchesStatus && matchesType;
            });

            currentPage = 1;
            renderParticipants();
            updateStats();
        }

        function renderParticipants() {
            const tbody = document.getElementById('participantsBody');
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const pageParticipants = filteredParticipants.slice(startIndex, endIndex);

            tbody.innerHTML = '';

            pageParticipants.forEach(participant => {
                const row = createParticipantRow(participant);
                tbody.appendChild(row);
            });

            renderPagination();
        }

        function createParticipantRow(participant) {
            const row = document.createElement('tr');
            row.className = 'participant-row';

            const initials = participant.name.split(' ').map(n => n[0]).join('');
            const statusClass = `status-${participant.status}`;
            const ticketClass = `ticket-${participant.ticket_type.toLowerCase()}`;

            row.innerHTML = `
                <td>
                    <div class="participant-info">
                        <div class="participant-avatar">${initials}</div>
                        <div class="participant-details">
                            <h4>${participant.name}</h4>
                            <p>${participant.email}</p>
                        </div>
                    </div>
                </td>
                <td><span class="ticket-type ${ticketClass}">${participant.ticket_type}</span></td>
                <td>${participant.price_paid.toFixed(2)}€</td>
                <td>${formatDate(participant.created_at)}</td>
                <td><span class="status-badge ${statusClass}">${getStatusText(participant.status)}</span></td>
                <td>
                    ${participant.checked_in ?
                        `<span style="color: #059669;"><i class="fas fa-check-circle"></i> ${formatDate(participant.checked_in_at)}</span>` :
                        `<button class="btn btn-primary" onclick="checkInParticipant(${participant.id})" style="padding: 5px 10px; font-size: 12px;">Check-in</button>`
                    }
                </td>
                <td>
                    <div class="action-dropdown">
                        <button class="dropdown-btn" onclick="showParticipantActions(${participant.id})">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                    </div>
                </td>
            `;

            return row;
        }

        function getStatusText(status) {
            const statusTexts = {
                'valid': 'Valide',
                'used': 'Utilisé',
                'cancelled': 'Annulé',
                'refunded': 'Remboursé'
            };
            return statusTexts[status] || status;
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('fr-FR', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function renderPagination() {
            const container = document.getElementById('paginationContainer');
            const totalPages = Math.ceil(filteredParticipants.length / itemsPerPage);

            if (totalPages <= 1) {
                container.innerHTML = '';
                return;
            }

            let paginationHTML = '';

            // Bouton précédent
            if (currentPage > 1) {
                paginationHTML += `<button onclick="changePage(${currentPage - 1})"><i class="fas fa-chevron-left"></i></button>`;
            }

            // Numéros de page
            for (let i = 1; i <= totalPages; i++) {
                if (i === currentPage) {
                    paginationHTML += `<button class="active">${i}</button>`;
                } else {
                    paginationHTML += `<button onclick="changePage(${i})">${i}</button>`;
                }
            }

            // Bouton suivant
            if (currentPage < totalPages) {
                paginationHTML += `<button onclick="changePage(${currentPage + 1})"><i class="fas fa-chevron-right"></i></button>`;
            }

            container.innerHTML = paginationHTML;
        }

        function changePage(page) {
            currentPage = page;
            renderParticipants();
        }

        function updateStats() {
            const totalTickets = filteredParticipants.length;
            const checkedIn = filteredParticipants.filter(p => p.checked_in).length;
            const attendanceRate = totalTickets > 0 ? Math.round((checkedIn / totalTickets) * 100) : 0;

            document.getElementById('totalTickets').textContent = totalTickets;
            document.getElementById('checkedIn').textContent = checkedIn;
            document.getElementById('attendanceRate').textContent = attendanceRate;
        }

        function checkInParticipant(participantId) {
            const participant = participants.find(p => p.id === participantId);
            if (participant && !participant.checked_in) {
                participant.checked_in = true;
                participant.checked_in_at = new Date().toISOString();

                // Simulation d'une requête AJAX
                showNotification('Check-in effectué avec succès!', 'success');

                // Rafraîchir l'affichage
                filterParticipants();

                // Dans un vrai projet, vous feriez :
                /*
                fetch(`/organizer/events/{{ $event->id ?? 1 }}/participants/${participantId}/checkin`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Check-in effectué avec succès!', 'success');
                        filterParticipants();
                    }
                });
                */
            }
        }

        function showParticipantActions(participantId) {
            const participant = participants.find(p => p.id === participantId);
            if (!participant) return;

            const actions = [
                { text: 'Voir détails', action: () => showParticipantDetails(participantId) },
                { text: 'Envoyer message', action: () => sendIndividualMessage(participantId) },
                { text: 'Modifier billet', action: () => editTicket(participantId) },
                { text: 'Annuler billet', action: () => cancelTicket(participantId) }
            ];

            // Créer un menu contextuel simple (dans un vrai projet, utilisez une librairie)
            const menu = document.createElement('div');
            menu.style.cssText = `
                position: fixed;
                background: white;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                z-index: 1000;
                min-width: 150px;
            `;

            actions.forEach(actionItem => {
                const item = document.createElement('div');
                item.style.cssText = `
                    padding: 10px 15px;
                    cursor: pointer;
                    border-bottom: 1px solid #f1f5f9;
                    transition: background 0.2s;
                `;
                item.textContent = actionItem.text;
                item.onmouseenter = () => item.style.background = '#f8fafc';
                item.onmouseleave = () => item.style.background = 'white';
                item.onclick = () => {
                    actionItem.action();
                    document.body.removeChild(menu);
                };
                menu.appendChild(item);
            });

            // Positionner le menu
            const event = window.event;
            menu.style.left = event.pageX + 'px';
            menu.style.top = event.pageY + 'px';

            document.body.appendChild(menu);

            // Fermer le menu en cliquant ailleurs
            setTimeout(() => {
                document.addEventListener('click', function closeMenu() {
                    if (document.body.contains(menu)) {
                        document.body.removeChild(menu);
                    }
                    document.removeEventListener('click', closeMenu);
                }, 100);
            });
        }

        function showParticipantDetails(participantId) {
            const participant = participants.find(p => p.id === participantId);
            if (!participant) return;

            alert(`Détails du participant:\n\nNom: ${participant.name}\nEmail: ${participant.email}\nTéléphone: ${participant.phone}\nBillet: ${participant.ticket_type}\nPrix: ${participant.price_paid}€\nStatut: ${getStatusText(participant.status)}`);
        }

        function sendIndividualMessage(participantId) {
            const participant = participants.find(p => p.id === participantId);
            if (!participant) return;

            // Pré-remplir le modal avec le participant sélectionné
            document.getElementById('messageRecipients').value = 'selected';
            document.getElementById('messageSubject').value = `Message pour ${participant.name}`;
            openMessageModal();
        }

        function editTicket(participantId) {
            showNotification('Fonctionnalité de modification en cours de développement', 'info');
        }

        function cancelTicket(participantId) {
            if (confirm('Êtes-vous sûr de vouloir annuler ce billet ?')) {
                const participant = participants.find(p => p.id === participantId);
                if (participant) {
                    participant.status = 'cancelled';
                    showNotification('Billet annulé avec succès', 'success');
                    filterParticipants();
                }
            }
        }

        function exportParticipants() {
            // Simuler l'export CSV
            const csvContent = generateCSV(filteredParticipants);
            downloadCSV(csvContent, 'participants.csv');
            showNotification('Export en cours...', 'info');
        }

        function generateCSV(data) {
            const headers = ['Nom', 'Email', 'Téléphone', 'Type Billet', 'Prix', 'Statut', 'Check-in', 'Date Achat'];
            const rows = data.map(p => [
                p.name,
                p.email,
                p.phone,
                p.ticket_type,
                p.price_paid,
                getStatusText(p.status),
                p.checked_in ? 'Oui' : 'Non',
                formatDate(p.created_at)
            ]);

            return [headers, ...rows].map(row => row.join(',')).join('\n');
        }

        function downloadCSV(content, filename) {
            const blob = new Blob([content], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            a.click();
            window.URL.revokeObjectURL(url);
        }

        function refreshTable() {
            document.getElementById('loadingIndicator').style.display = 'block';
            document.getElementById('participantsTable').style.opacity = '0.5';

            // Simuler une requête de rafraîchissement
            setTimeout(() => {
                document.getElementById('loadingIndicator').style.display = 'none';
                document.getElementById('participantsTable').style.opacity = '1';
                showNotification('Données mises à jour', 'success');
            }, 1000);

            // Dans un vrai projet :
            /*
            fetch(`/organizer/events/{{ $event->id ?? 1 }}/participants/refresh`)
                .then(response => response.json())
                .then(data => {
                    participants = data.participants;
                    filterParticipants();
                    document.getElementById('loadingIndicator').style.display = 'none';
                    document.getElementById('participantsTable').style.opacity = '1';
                });
            */
        }

        function openMessageModal() {
            document.getElementById('messageModal').style.display = 'block';
        }

        function closeMessageModal() {
            document.getElementById('messageModal').style.display = 'none';
            document.getElementById('messageForm').reset();
        }

        function sendMessage(event) {
            event.preventDefault();

            const recipients = document.getElementById('messageRecipients').value;
            const subject = document.getElementById('messageSubject').value;
            const content = document.getElementById('messageContent').value;

            if (!subject || !content) {
                showNotification('Veuillez remplir tous les champs', 'error');
                return;
            }

            // Simuler l'envoi du message
            showNotification('Message envoyé avec succès!', 'success');
            closeMessageModal();

            // Dans un vrai projet :
            /*
            fetch(`/organizer/events/{{ $event->id ?? 1 }}/messages`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    recipients: recipients,
                    subject: subject,
                    content: content
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Message envoyé avec succès!', 'success');
                    closeMessageModal();
                }
            });
            */
        }

        function showNotification(message, type = 'info') {
            // Créer une notification simple
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 8px;
                color: white;
                font-weight: 600;
                z-index: 9999;
                animation: slideIn 0.3s ease;
                min-width: 300px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            `;

            const colors = {
                success: '#10b981',
                error: '#ef4444',
                info: '#3b82f6',
                warning: '#f59e0b'
            };

            notification.style.background = colors[type] || colors.info;
            notification.textContent = message;

            document.body.appendChild(notification);

            // Supprimer la notification après 3 secondes
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => {
                    if (document.body.contains(notification)) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Ajouter les animations CSS pour les notifications
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100%); opacity: 0; }
            }
        `;
        document.head.appendChild(style);

        // Fermer les modals en cliquant en dehors
        window.onclick = function(event) {
            const modal = document.getElementById('messageModal');
            if (event.target === modal) {
                closeMessageModal();
            }
        };

        // Raccourcis clavier
        document.addEventListener('keydown', function(event) {
            // Échap pour fermer les modals
            if (event.key === 'Escape') {
                closeMessageModal();
            }

            // Ctrl/Cmd + K pour focus sur la recherche
            if ((event.ctrlKey || event.metaKey) && event.key === 'k') {
                event.preventDefault();
                document.getElementById('searchInput').focus();
            }
        });

        // Auto-save des filtres dans localStorage (si disponible)
        function saveFilters() {
            const filters = {
                search: document.getElementById('searchInput').value,
                status: document.getElementById('statusFilter').value,
                ticketType: document.getElementById('ticketTypeFilter').value
            };

            // Note: localStorage n'est pas disponible dans l'environnement Claude
            // Dans un vrai projet, vous pourriez l'utiliser :
            // localStorage.setItem('participantFilters', JSON.stringify(filters));
        }

        function loadFilters() {
            // Dans un vrai projet :
            // const saved = localStorage.getItem('participantFilters');
            // if (saved) {
            //     const filters = JSON.parse(saved);
            //     document.getElementById('searchInput').value = filters.search || '';
            //     document.getElementById('statusFilter').value = filters.status || '';
            //     document.getElementById('ticketTypeFilter').value = filters.ticketType || '';
            // }
        }

        // WebSocket pour les mises à jour en temps réel (simulation)
        function initializeRealTimeUpdates() {
            // Dans un vrai projet avec WebSocket :
            /*
            const ws = new WebSocket(`ws://localhost:8080/organizer/events/{{ $event->id ?? 1 }}`);

            ws.onmessage = function(event) {
                const data = JSON.parse(event.data);

                if (data.type === 'participant_checkin') {
                    // Mettre à jour le participant en temps réel
                    const participant = participants.find(p => p.id === data.participant_id);
                    if (participant) {
                        participant.checked_in = true;
                        participant.checked_in_at = data.checked_in_at;
                        filterParticipants();
                        showNotification(`${participant.name} vient de faire son check-in!`, 'info');
                    }
                }

                if (data.type === 'new_registration') {
                    // Ajouter le nouveau participant
                    participants.push(data.participant);
                    filterParticipants();
                    showNotification('Nouvelle inscription reçue!', 'success');
                }
            };
            */
        }

        // Initialiser les mises à jour temps réel
        // initializeRealTimeUpdates();
    </script>

    {{-- script de la section de gestions des billets --}}
    <script>
        // Gestion des modales
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Fermer modal en cliquant à l'extérieur
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }

        // Fonctions de gestion des billets
        function editTicket(id) {
            // Logique pour éditer un billet
            alert(`Édition du billet ID: ${id}`);
            // Dans une vraie application, cela ouvrirait un modal pré-rempli
        }

        function deleteTicket(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce type de billet ?')) {
                // Logique de suppression
                alert(`Billet ID ${id} supprimé`);
                // Dans une vraie application, cela ferait un appel AJAX
            }
        }

        function viewOrder(orderNumber) {
            // Logique pour voir les détails d'une commande
            alert(`Voir commande #${orderNumber}`);
        }

        function refundOrder(orderNumber) {
            if (confirm('Êtes-vous sûr de vouloir rembourser cette commande ?')) {
                alert(`Remboursement de la commande #${orderNumber} initié`);
            }
        }

        function exportParticipants() {
            // Logique d'export
            alert('Export des participants en cours...');
            // Dans une vraie application, cela générerait un fichier CSV/Excel
        }

        function openScanner() {
            // Logique pour ouvrir le scanner QR
            alert('Ouverture du scanner QR...');
            // Dans une vraie application, cela ouvrirait une interface de scan
        }

        // Soumission du formulaire de création de billet
        document.getElementById('ticketForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Récupération des données du formulaire
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);

            // Dans une vraie application, cela ferait un appel AJAX
            console.log('Données du nouveau billet:', data);
            alert('Nouveau type de billet créé avec succès !');
            closeModal('createTicketModal');

            // Réinitialiser le formulaire
            this.reset();
        });

        // Mise à jour en temps réel des statistiques (simulation)
        function updateStats() {
            // Dans une vraie application, cela ferait des appels AJAX pour récupérer les dernières données
            // Simulation d'une mise à jour
            const elements = ['totalRevenue', 'ticketsSold', 'ticketsRemaining', 'conversionRate'];
            elements.forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    // Animation de mise à jour
                    element.style.transform = 'scale(1.1)';
                    setTimeout(() => {
                        element.style.transform = 'scale(1)';
                    }, 200);
                }
            });
        }

        // Mise à jour automatique toutes les 30 secondes
        setInterval(updateStats, 30000);

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Interface de gestion des billets initialisée');
        });
    </script>
 {{-- Style de la section create event --}}
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8fafc;
            color: #334155;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 12px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2563eb;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: #e2e8f0;
            color: #475569;
        }

        .btn-secondary:hover {
            background-color: #cbd5e1;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #3b82f6;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .filters-section {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            align-items: end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #374151;
        }

        .form-input, .form-select {
            padding: 10px 12px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .event-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .event-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.1);
        }

        .event-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        .event-content {
            padding: 1.5rem;
        }

        .event-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .status-published {
            background-color: #dcfce7;
            color: #166534;
        }

        .status-draft {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-cancelled {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .event-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #1e293b;
        }

        .event-meta {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: 1rem;
            color: #64748b;
            font-size: 0.875rem;
        }

        .event-meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .event-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        .event-stat {
            text-align: center;
        }

        .event-stat-number {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b;
        }

        .event-stat-label {
            font-size: 0.75rem;
            color: #64748b;
        }

        .event-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 0.875rem;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #e2e8f0;
            color: #64748b;
        }

        .btn-outline:hover {
            border-color: #3b82f6;
            color: #3b82f6;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .empty-icon {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 1rem;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .empty-text {
            color: #64748b;
            margin-bottom: 2rem;
        }

        /* @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filters-grid {
                grid-template-columns: 1fr;
            }

            .events-grid {
                grid-template-columns: 1fr;
            }
        } */
    </style>

    {{-- style de la section Participants --}}

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }



        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 30px;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .header p {
            opacity: 0.9;
            font-size: 1.1rem;
            position: relative;
            z-index: 1;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 30px;
            background: #f8fafc;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .main-content {
            padding: 30px;
        }

        .controls-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-filters {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 12px 45px 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 25px;
            font-size: 14px;
            width: 300px;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .search-box i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }

        .filter-select {
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-select:focus {
            outline: none;
            border-color: #4f46e5;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .participants-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .table-header {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-title {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .table-actions {
            display: flex;
            gap: 10px;
        }

        .table-content {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
        }

        th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            color: #4b5563;
        }

        .participant-row {
            transition: all 0.3s ease;
        }

        .participant-row:hover {
            background: #f8fafc;
            transform: scale(1.01);
        }

        .participant-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 10px;
        }

        .participant-info {
            display: flex;
            align-items: center;
        }

        .participant-details h4 {
            margin: 0;
            color: #1e293b;
            font-size: 1rem;
        }

        .participant-details p {
            margin: 2px 0 0 0;
            color: #64748b;
            font-size: 0.85rem;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-valid {
            background: #dcfce7;
            color: #166534;
        }

        .status-used {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #dc2626;
        }

        .ticket-type {
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .ticket-vip {
            background: #fef3c7;
            color: #92400e;
        }

        .ticket-standard {
            background: #e0e7ff;
            color: #3730a3;
        }

        .ticket-free {
            background: #f3f4f6;
            color: #374151;
        }

        .action-dropdown {
            position: relative;
        }

        .dropdown-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .dropdown-btn:hover {
            background: #f1f5f9;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            z-index: 1000;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            width: 90%;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from { transform: translate(-50%, -40%); opacity: 0; }
            to { transform: translate(-50%, -50%); opacity: 1; }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e293b;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #64748b;
            padding: 5px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .close-modal:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 30px;
        }

        .pagination button {
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .pagination button:hover {
            background: #f8fafc;
            border-color: #4f46e5;
        }

        .pagination button.active {
            background: #4f46e5;
            color: white;
            border-color: #4f46e5;
        }

        .loading {
            display: none;
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        .spinner {
            border: 3px solid #f3f4f6;
            border-top: 3px solid #4f46e5;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .controls-section {
                flex-direction: column;
                align-items: stretch;
            }

            .search-filters {
                flex-direction: column;
            }

            .search-box input {
                width: 100%;
            }

            .action-buttons {
                justify-content: center;
            }

            table {
                font-size: 0.9rem;
            }

            th, td {
                padding: 10px 15px;
            }
        }
    </style>

    {{-- style pour la section create event --}}
        <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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
    {{-- style de la section de gestion des billet --}}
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
            color: #333;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            color: #2c3e50;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header h1 i {
            color: #667eea;
        }

        .event-info {
            background: linear-gradient(135deg, #f8f9ff, #e8f0ff);
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
            border-left: 5px solid #667eea;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: between;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f3f4;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            color: #667eea;
            font-size: 1.1rem;
        }

        .stats-overview {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(102, 126, 234, 0.4);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #495057);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545, #c82333);
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745, #20c997);
        }

        .table-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        .table th {
            background: linear-gradient(135deg, #f8f9ff, #e8f0ff);
            font-weight: 600;
            color: #2c3e50;
            position: sticky;
            top: 0;
        }

        .table tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-active {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .status-inactive {
            background: rgba(108, 117, 125, 0.1);
            color: #6c757d;
        }

        .status-sold-out {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e8ed;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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
            background: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close:hover {
            color: #667eea;
        }

        .progress-bar {
            background: #e9ecef;
            border-radius: 10px;
            height: 8px;
            overflow: hidden;
            margin-top: 10px;
        }

        .progress-fill {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100%;
            border-radius: 10px;
            transition: width 0.3s ease;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .stats-overview {
                grid-template-columns: repeat(2, 1fr);
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column;
            }
        }
    </style>
</body>
</html>
