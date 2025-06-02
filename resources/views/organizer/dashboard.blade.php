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
                    JD
                </div>
                <div>
                    <div style="font-weight: 600; color: #333;">
                         {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}
                        John Doe
                    </div>
                    <div style="font-size: 0.8rem; color: #666;">
                         {{ auth()->user()->email }}
                        john.doe@example.com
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
                        <button class="btn btn-primary" onclick="openModal('createEventModal')">
                            <i class="fas fa-plus"></i>
                            Nouvel Événement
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
                    <h2 class="section-title">Mes Événements</h2>
                    <button class="btn btn-primary" onclick="openModal('createEventModal')">
                        <i class="fas fa-plus"></i>
                        Nouvel Événement
                    </button>
                </div>
                <!-- Events list content here -->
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
                {{-- @csrf --}}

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
</body>
</html>
