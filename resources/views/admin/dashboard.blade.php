<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - EventPlatform</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .nav-menu {
            list-style: none;
        }

        .nav-item {
            margin-bottom: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            transform: translateX(5px);
        }

        .nav-icon {
            margin-right: 12px;
            font-size: 20px;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }

        .header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 20px 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: between;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header h1 {
            color: white;
            font-size: 28px;
            font-weight: 600;
        }

        .user-info {
            display: flex;
            align-items: center;
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: white;
            margin-bottom: 8px;
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
        }

        .content-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: none;
        }

        .content-section.active {
            display: block;
        }

        .section-title {
            color: white;
            font-size: 24px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            overflow: hidden;
        }

        .data-table th,
        .data-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .data-table th {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-weight: 600;
        }

        .data-table td {
            color: rgba(255, 255, 255, 0.9);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-active { background: rgba(76, 175, 80, 0.3); color: #4CAF50; }
        .status-pending { background: rgba(255, 193, 7, 0.3); color: #FFC107; }
        .status-inactive { background: rgba(244, 67, 54, 0.3); color: #F44336; }
        .status-suspended { background: rgba(156, 39, 176, 0.3); color: #9C27B0; }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 2px;
        }

        .btn-primary { background: #2196F3; color: white; }
        .btn-success { background: #4CAF50; color: white; }
        .btn-danger { background: #F44336; color: white; }
        .btn-warning { background: #FF9800; color: white; }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        .search-bar {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 12px 16px;
            color: white;
            margin-bottom: 20px;
            width: 100%;
            max-width: 400px;
        }

        .search-bar::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .kyc-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .kyc-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .kyc-user {
            color: white;
            font-weight: 600;
        }

        .kyc-date {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }

        .kyc-documents {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .kyc-doc {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 15px;
            text-align: center;
        }

        .kyc-doc img {
            width: 100%;
            max-width: 150px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .kyc-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
        }

        .modal-content {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 5% auto;
            padding: 30px;
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .close {
            color: white;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            color: white;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 12px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            font-size: 16px;
        }

        .form-input::placeholder, .form-textarea::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .chart-container {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .filters {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filter-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            padding: 8px 12px;
            color: white;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .dashboard-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                🎪 EventAdmin
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a class="nav-link active" data-section="dashboard">
                        <span class="nav-icon">📊</span>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-section="users">
                        <span class="nav-icon">👥</span>
                        Gestion Utilisateurs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-section="events">
                        <span class="nav-icon">🎉</span>
                        Modération Événements
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-section="kyc">
                        <span class="nav-icon">🔍</span>
                        Validation KYC
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-section="orders">
                        <span class="nav-icon">🎫</span>
                        Commandes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-section="reports">
                        <span class="nav-icon">⚠️</span>
                        Signalements
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-section="analytics">
                        <span class="nav-icon">📈</span>
                        Analytiques
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-section="settings">
                        <span class="nav-icon">⚙️</span>
                        Configuration
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1 id="page-title">Dashboard Administrateur</h1>
                <div class="user-info">
                    <span>Admin: John Doe</span>
                </div>
            </div>

            <!-- Dashboard Overview -->
            <div class="content-section active" id="dashboard">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value" id="total-users">12,458</div>
                        <div class="stat-label">Utilisateurs Total</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="active-events">1,234</div>
                        <div class="stat-label">Événements Actifs</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="pending-kyc">23</div>
                        <div class="stat-label">KYC En Attente</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="monthly-revenue">€45,670</div>
                        <div class="stat-label">Revenus Mensuel</div>
                    </div>
                </div>

                <div class="chart-container">
                    <h3 style="color: white; margin-bottom: 20px;">Évolution des Inscriptions</h3>
                    <canvas id="registrationChart" width="400" height="200"></canvas>
                </div>

                <div class="chart-container">
                    <h3 style="color: white; margin-bottom: 20px;">Répartition des Événements par Catégorie</h3>
                    <canvas id="categoryChart" width="400" height="200"></canvas>
                </div>
            </div>

            <!-- Gestion Utilisateurs -->
            <div class="content-section" id="users">
                <div class="section-title">
                    👥 Gestion des Utilisateurs
                </div>

                <div class="filters">
                    <input type="text" class="search-bar" placeholder="Rechercher un utilisateur..." id="user-search">
                    <select class="filter-select" id="user-role-filter">
                        <option value="">Tous les rôles</option>
                        <option value="participant">Participant</option>
                        <option value="organizer">Organisateur</option>
                        <option value="admin">Admin</option>
                    </select>
                    <select class="filter-select" id="user-status-filter">
                        <option value="">Tous les statuts</option>
                        <option value="active">Actif</option>
                        <option value="inactive">Inactif</option>
                        <option value="suspended">Suspendu</option>
                    </select>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Inscription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="users-table-body">
                        <!-- Les données seront injectées ici -->
                    </tbody>
                </table>
            </div>

            <!-- Validation KYC -->
            <div class="content-section" id="kyc">
                <div class="section-title">
                    🔍 Validation KYC
                </div>

                <div class="filters">
                    <select class="filter-select" id="kyc-status-filter">
                        <option value="">Tous les statuts</option>
                        <option value="pending">En attente</option>
                        <option value="approved">Approuvé</option>
                        <option value="rejected">Rejeté</option>
                    </select>
                    <select class="filter-select" id="kyc-type-filter">
                        <option value="">Tous les types</option>
                        <option value="individual">Particulier</option>
                        <option value="business">Entreprise</option>
                    </select>
                </div>

                <div id="kyc-requests">
                    <!-- Les demandes KYC seront affichées ici -->
                </div>
            </div>

            <!-- Modération Événements -->
            <div class="content-section" id="events">
                <div class="section-title">
                    🎉 Modération des Événements
                </div>

                <div class="filters">
                    <input type="text" class="search-bar" placeholder="Rechercher un événement..." id="event-search">
                    <select class="filter-select" id="event-status-filter">
                        <option value="">Tous les statuts</option>
                        <option value="draft">Brouillon</option>
                        <option value="published">Publié</option>
                        <option value="cancelled">Annulé</option>
                        <option value="completed">Terminé</option>
                    </select>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>Organisateur</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Participants</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="events-table-body">
                        <!-- Les données seront injectées ici -->
                    </tbody>
                </table>
            </div>

            <!-- Autres sections similaires... -->
            <div class="content-section" id="orders">
                <div class="section-title">🎫 Gestion des Commandes</div>
                <p style="color: rgba(255,255,255,0.8);">Section des commandes en développement...</p>
            </div>

            <div class="content-section" id="reports">
                <div class="section-title">⚠️ Signalements</div>
                <p style="color: rgba(255,255,255,0.8);">Section des signalements en développement...</p>
            </div>

            <div class="content-section" id="analytics">
                <div class="section-title">📈 Analytiques Avancées</div>
                <p style="color: rgba(255,255,255,0.8);">Section analytiques en développement...</p>
            </div>

            <div class="content-section" id="settings">
                <div class="section-title">⚙️ Configuration Système</div>
                <p style="color: rgba(255,255,255,0.8);">Section configuration en développement...</p>
            </div>
        </div>
    </div>

    <!-- Modal pour KYC -->
    <div id="kyc-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 style="color: white; margin-bottom: 20px;">Validation KYC</h2>
            <div id="kyc-details">
                <!-- Détails KYC seront affichés ici -->
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button class="btn btn-success" onclick="approveKYC()">Approuver</button>
                <button class="btn btn-danger" onclick="rejectKYC()">Rejeter</button>
            </div>
        </div>
    </div>

    <script>
        // Données simulées
        const sampleUsers = [
            {id: 1, first_name: 'Jean', last_name: 'Dupont', email: 'jean@example.com', role: 'participant', status: 'active', created_at: '2024-01-15'},
            {id: 2, first_name: 'Marie', last_name: 'Martin', email: 'marie@example.com', role: 'organizer', status: 'active', created_at: '2024-01-20'},
            {id: 3, first_name: 'Paul', last_name: 'Bernard', email: 'paul@example.com', role: 'participant', status: 'suspended', created_at: '2024-02-01'},
        ];

        const sampleKYCRequests = [
            {
                id: 1,
                user_id: 2,
                user_name: 'Marie Martin',
                type: 'business',
                status: 'pending',
                submitted_at: '2024-03-01',
                documents: {
                    id_card: '/path/to/id.jpg',
                    business_license: '/path/to/license.jpg',
                    proof_address: '/path/to/address.jpg'
                },
                business_name: 'Events Pro SARL',
                business_address: '123 Rue de la Paix, Paris'
            },
            {
                id: 2,
                user_id: 4,
                user_name: 'Pierre Durand',
                type: 'individual',
                status: 'pending',
                submitted_at: '2024-03-05',
                documents: {
                    id_card: '/path/to/id2.jpg',
                    proof_address: '/path/to/address2.jpg'
                }
            }
        ];

        const sampleEvents = [
            {id: 1, title: 'Concert Rock 2024', organizer: 'Marie Martin', start_date: '2024-04-15', status: 'published', participants: 150},
            {id: 2, title: 'Conférence Tech', organizer: 'Paul Bernard', start_date: '2024-05-20', status: 'draft', participants: 0},
            {id: 3, title: 'Festival Jazz', organizer: 'Marie Martin', start_date: '2024-06-10', status: 'published', participants: 300},
        ];

        // Navigation
        document.addEventListener('DOMContentLoaded', function() {
            initializeCharts();
            loadUsers();
            loadKYCRequests();
            loadEvents();

            // Navigation entre sections
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const section = this.getAttribute('data-section');
                    showSection(section);

                    // Update active nav
                    document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                    this.classList.add('active');

                    // Update page title
                    const titles = {
                        'dashboard': 'Dashboard Administrateur',
                        'users': 'Gestion des Utilisateurs',
                        'events': 'Modération des Événements',
                        'kyc': 'Validation KYC',
                        'orders': 'Gestion des Commandes',
                        'reports': 'Signalements',
                        'analytics': 'Analytiques',
                        'settings': 'Configuration'
                    };
                    document.getElementById('page-title').textContent = titles[section] || 'Dashboard';
                });
            });

            // Modal KYC
            const modal = document.getElementById('kyc-modal');
            const span = document.getElementsByClassName('close')[0];
            span.onclick = function() {
                modal.style.display = 'none';
            }
            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            }
        });

        function showSection(sectionId) {
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById(sectionId).classList.add('active');
        }

        function initializeCharts() {
            // Graphique des inscriptions
            const ctx1 = document.getElementById('registrationChart').getContext('2d');
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
                    datasets: [{
                        label: 'Nouvelles inscriptions',
                        data: [120, 190, 300, 250, 200, 300],
                        borderColor: 'rgba(255, 255, 255, 0.8)',
                        backgroundColor: 'rgba(255, 255, 255, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            labels: {
                                color: 'white'
                            }
                        }
                    },
                    scales: {
                        y: {
                            ticks: {
                                color: 'white'
                            },
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            }
                        },
                        x: {
                            ticks: {
                                color: 'white'
                            },
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            }
                        }
                    }
                }
            });

            // Graphique des catégories
            const ctx2 = document.getElementById('categoryChart').getContext('2d');
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['Concerts', 'Conférences', 'Festivals', 'Ateliers', 'Autres'],
                    datasets: [{
                        data: [30, 25, 20, 15, 10],
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.8)',
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(255, 205, 86, 0.8)',
                            'rgba(75, 192, 192, 0.8)',
                            'rgba(153, 102, 255, 0.8)'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            labels: {
                                color: 'white'
                            }
                        }
                    }
                }
            });
        }

        function loadUsers() {
            const tbody = document.getElementById('users-table-body');
            tbody.innerHTML = '';

            sampleUsers.forEach(user => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${user.id}</td>
                    <td>${user.first_name} ${user.last_name}</td>
                    <td>${user.email}</td>
                    <td><span class="status-badge status-${user.role}">${user.role}</span></td>
                    <td><span class="status-badge status-${user.status}">${user.status}</span></td>
                    <td>${new Date(user.created_at).toLocaleDateString('fr-FR')}</td>
                    <td>
                        <button class="btn btn-primary" onclick="editUser(${user.id})">Éditer</button>
                        <button class="btn btn-warning" onclick="suspendUser(${user.id})">Suspendre</button>
                        <button class="btn btn-danger" onclick="deleteUser(${user.id})">Supprimer</button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        function loadKYCRequests() {
            const container = document.getElementById('kyc-requests');
            container.innerHTML = '';

            sampleKYCRequests.forEach(request => {
                const card = document.createElement('div');
                card.className = 'kyc-card';
                card.innerHTML = `
                    <div class="kyc-header">
                        <div>
                            <div class="kyc-user">${request.user_name}</div>
                            <div class="kyc-date">Soumis le ${new Date(request.submitted_at).toLocaleDateString('fr-FR')}</div>
                        </div>
                        <span class="status-badge status-${request.status}">${request.status}</span>
                    </div>
                    <div style="color: rgba(255,255,255,0.8); margin-bottom: 15px;">
                        Type: ${request.type === 'business' ? 'Entreprise' : 'Particulier'}
                        ${request.business_name ? `<br>Entreprise: ${request.business_name}` : ''}
                    </div>
                    <div class="kyc-documents">
                        <div class="kyc-doc">
                            <img src="https://via.placeholder.com/150x100/667eea/ffffff?text=ID" alt="Pièce d'identité">
                            <div style="color: white; font-size: 12px;">Pièce d'identité</div>
                        </div>
                        ${request.documents.business_license ? `
                        <div class="kyc-doc">
                            <img src="https://via.placeholder.com/150x100/764ba2/ffffff?text=License" alt="Licence">
                            <div style="color: white; font-size: 12px;">Licence commerciale</div>
                        </div>` : ''}
                        <div class="kyc-doc">
                            <img src="https://via.placeholder.com/150x100/667eea/ffffff?text=Address" alt="Justificatif">
                            <div style="color: white; font-size: 12px;">Justificatif de domicile</div>
                        </div>
                    </div>
                    <div class="kyc-actions">
                        <button class="btn btn-primary" onclick="viewKYCDetails(${request.id})">Examiner</button>
                        <button class="btn btn-success" onclick="quickApproveKYC(${request.id})">Approuver</button>
                        <button class="btn btn-danger" onclick="quickRejectKYC(${request.id})">Rejeter</button>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        function loadEvents() {
            const tbody = document.getElementById('events-table-body');
            tbody.innerHTML = '';

            sampleEvents.forEach(event => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${event.id}</td>
                    <td>${event.title}</td>
                    <td>${event.organizer}</td>
                    <td>${new Date(event.start_date).toLocaleDateString('fr-FR')}</td>
                    <td><span class="status-badge status-${event.status}">${event.status}</span></td>
                    <td>${event.participants}</td>
                    <td>
                        <button class="btn btn-primary" onclick="viewEvent(${event.id})">Voir</button>
                        <button class="btn btn-success" onclick="publishEvent(${event.id})">Publier</button>
                        <button class="btn btn-danger" onclick="cancelEvent(${event.id})">Annuler</button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Fonctions KYC
        function viewKYCDetails(kycId) {
            const request = sampleKYCRequests.find(r => r.id === kycId);
            if (!request) return;

            const modal = document.getElementById('kyc-modal');
            const details = document.getElementById('kyc-details');

            details.innerHTML = `
                <div style="margin-bottom: 20px;">
                    <h3 style="color: white; margin-bottom: 10px;">Informations du demandeur</h3>
                    <p style="color: rgba(255,255,255,0.8);">
                        <strong>Nom:</strong> ${request.user_name}<br>
                        <strong>Type:</strong> ${request.type === 'business' ? 'Entreprise' : 'Particulier'}<br>
                        <strong>Date de soumission:</strong> ${new Date(request.submitted_at).toLocaleDateString('fr-FR')}
                        ${request.business_name ? `<br><strong>Nom de l'entreprise:</strong> ${request.business_name}` : ''}
                        ${request.business_address ? `<br><strong>Adresse:</strong> ${request.business_address}` : ''}
                    </p>
                </div>

                <div style="margin-bottom: 20px;">
                    <h3 style="color: white; margin-bottom: 15px;">Documents fournis</h3>
                    <div class="kyc-documents">
                        <div class="kyc-doc">
                            <img src="https://via.placeholder.com/200x150/667eea/ffffff?text=Piece+ID" alt="Pièce d'identité">
                            <div style="color: white; font-weight: 500;">Pièce d'identité</div>
                            <button class="btn btn-primary" style="margin-top: 8px;" onclick="viewDocument('id_card')">Voir en grand</button>
                        </div>
                        ${request.documents.business_license ? `
                        <div class="kyc-doc">
                            <img src="https://via.placeholder.com/200x150/764ba2/ffffff?text=License" alt="Licence">
                            <div style="color: white; font-weight: 500;">Licence commerciale</div>
                            <button class="btn btn-primary" style="margin-top: 8px;" onclick="viewDocument('business_license')">Voir en grand</button>
                        </div>` : ''}
                        <div class="kyc-doc">
                            <img src="https://via.placeholder.com/200x150/667eea/ffffff?text=Justificatif" alt="Justificatif">
                            <div style="color: white; font-weight: 500;">Justificatif de domicile</div>
                            <button class="btn btn-primary" style="margin-top: 8px;" onclick="viewDocument('proof_address')">Voir en grand</button>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Notes d'évaluation</label>
                    <textarea class="form-textarea" rows="4" placeholder="Ajoutez vos observations sur cette demande KYC..." id="kyc-notes"></textarea>
                </div>
            `;

            // Stocker l'ID pour les actions
            modal.setAttribute('data-kyc-id', kycId);
            modal.style.display = 'block';
        }

        function quickApproveKYC(kycId) {
            if (confirm('Êtes-vous sûr de vouloir approuver cette demande KYC ?')) {
                // Ici, vous feriez un appel API pour approuver
                showNotification('Demande KYC approuvée avec succès', 'success');
                // Mettre à jour l'interface
                updateKYCStatus(kycId, 'approved');
            }
        }

        function quickRejectKYC(kycId) {
            const reason = prompt('Raison du rejet (obligatoire):');
            if (reason && reason.trim()) {
                // Ici, vous feriez un appel API pour rejeter
                showNotification('Demande KYC rejetée', 'danger');
                // Mettre à jour l'interface
                updateKYCStatus(kycId, 'rejected');
            }
        }

        function approveKYC() {
            const modal = document.getElementById('kyc-modal');
            const kycId = parseInt(modal.getAttribute('data-kyc-id'));
            const notes = document.getElementById('kyc-notes').value;

            // Ici, vous feriez un appel API avec les notes
            showNotification('Demande KYC approuvée avec succès', 'success');
            updateKYCStatus(kycId, 'approved');
            modal.style.display = 'none';
        }

        function rejectKYC() {
            const modal = document.getElementById('kyc-modal');
            const kycId = parseInt(modal.getAttribute('data-kyc-id'));
            const notes = document.getElementById('kyc-notes').value;

            if (!notes.trim()) {
                alert('Veuillez ajouter une note expliquant le rejet');
                return;
            }

            // Ici, vous feriez un appel API avec les notes
            showNotification('Demande KYC rejetée', 'warning');
            updateKYCStatus(kycId, 'rejected');
            modal.style.display = 'none';
        }

        function updateKYCStatus(kycId, newStatus) {
            // Mettre à jour les données locales
            const request = sampleKYCRequests.find(r => r.id === kycId);
            if (request) {
                request.status = newStatus;
                loadKYCRequests(); // Recharger l'affichage

                // Mettre à jour les statistiques
                const pendingCount = sampleKYCRequests.filter(r => r.status === 'pending').length;
                document.getElementById('pending-kyc').textContent = pendingCount;
            }
        }

        // Fonctions de gestion des utilisateurs
        function editUser(userId) {
            const user = sampleUsers.find(u => u.id === userId);
            if (user) {
                // Ici, vous ouvririez un modal d'édition
                showNotification(`Édition de ${user.first_name} ${user.last_name}`, 'info');
            }
        }

        function suspendUser(userId) {
            if (confirm('Êtes-vous sûr de vouloir suspendre cet utilisateur ?')) {
                const user = sampleUsers.find(u => u.id === userId);
                if (user) {
                    user.status = user.status === 'suspended' ? 'active' : 'suspended';
                    loadUsers();
                    showNotification(`Utilisateur ${user.status === 'suspended' ? 'suspendu' : 'réactivé'}`, 'warning');
                }
            }
        }

        function deleteUser(userId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')) {
                const userIndex = sampleUsers.findIndex(u => u.id === userId);
                if (userIndex > -1) {
                    sampleUsers.splice(userIndex, 1);
                    loadUsers();
                    showNotification('Utilisateur supprimé', 'danger');
                }
            }
        }

        // Fonctions de gestion des événements
        function viewEvent(eventId) {
            const event = sampleEvents.find(e => e.id === eventId);
            if (event) {
                showNotification(`Consultation de l'événement: ${event.title}`, 'info');
            }
        }

        function publishEvent(eventId) {
            if (confirm('Êtes-vous sûr de vouloir publier cet événement ?')) {
                const event = sampleEvents.find(e => e.id === eventId);
                if (event) {
                    event.status = 'published';
                    loadEvents();
                    showNotification('Événement publié avec succès', 'success');
                }
            }
        }

        function cancelEvent(eventId) {
            if (confirm('Êtes-vous sûr de vouloir annuler cet événement ?')) {
                const event = sampleEvents.find(e => e.id === eventId);
                if (event) {
                    event.status = 'cancelled';
                    loadEvents();
                    showNotification('Événement annulé', 'warning');
                }
            }
        }

        function viewDocument(docType) {
            // Simuler l'ouverture d'un document en grand
            showNotification(`Ouverture du document: ${docType}`, 'info');
            // Ici, vous ouvririez une modale avec le document en taille réelle
        }

        // Système de notifications
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 10px;
                color: white;
                font-weight: 500;
                z-index: 10000;
                transform: translateX(100%);
                transition: transform 0.3s ease;
            `;

            const colors = {
                'success': 'background: rgba(76, 175, 80, 0.9);',
                'danger': 'background: rgba(244, 67, 54, 0.9);',
                'warning': 'background: rgba(255, 152, 0, 0.9);',
                'info': 'background: rgba(33, 150, 243, 0.9);'
            };

            notification.style.cssText += colors[type] || colors.info;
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

        // Fonctions de recherche et filtrage
        document.getElementById('user-search')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            filterUsers(searchTerm);
        });

        document.getElementById('user-role-filter')?.addEventListener('change', function(e) {
            filterUsersByRole(e.target.value);
        });

        document.getElementById('user-status-filter')?.addEventListener('change', function(e) {
            filterUsersByStatus(e.target.value);
        });

        function filterUsers(searchTerm) {
            const rows = document.querySelectorAll('#users-table-body tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        }

        function filterUsersByRole(role) {
            const rows = document.querySelectorAll('#users-table-body tr');
            rows.forEach(row => {
                if (!role) {
                    row.style.display = '';
                } else {
                    const roleCell = row.querySelector('td:nth-child(4)');
                    row.style.display = roleCell.textContent.includes(role) ? '' : 'none';
                }
            });
        }

        function filterUsersByStatus(status) {
            const rows = document.querySelectorAll('#users-table-body tr');
            rows.forEach(row => {
                if (!status) {
                    row.style.display = '';
                } else {
                    const statusCell = row.querySelector('td:nth-child(5)');
                    row.style.display = statusCell.textContent.includes(status) ? '' : 'none';
                }
            });
        }

        // Mise à jour périodique des statistiques
        setInterval(() => {
            // Simuler la mise à jour des statistiques en temps réel
            const currentUsers = parseInt(document.getElementById('total-users').textContent.replace(',', ''));
            document.getElementById('total-users').textContent = (currentUsers + Math.floor(Math.random() * 3)).toLocaleString();
        }, 30000); // Mise à jour toutes les 30 secondes
    </script>
</body>
</html>
