<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Event World</title>

</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <span id="toggle-icon">‹</span>
            </button>

            <div class="sidebar-header">
                <div class="logo">Event World</div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-item">
                    <a href="#" class="nav-link active" onclick="showSection('dashboard')">
                        <span class="nav-icon">📊</span>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('users')">
                        <span class="nav-icon">👥</span>
                        <span class="nav-text">Gestion Utilisateurs</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('events')">
                        <span class="nav-icon">🎫</span>
                        <span class="nav-text">Modération Événements</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('stats')">
                        <span class="nav-icon">📈</span>
                        <span class="nav-text">Statistiques</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('content')">
                        <span class="nav-icon">📝</span>
                        <span class="nav-text">Gestion Contenus</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('settings')">
                        <span class="nav-icon">⚙️</span>
                        <span class="nav-text">Configuration</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('reports')">
                        <span class="nav-icon">⚠️</span>
                        <span class="nav-text">Signalements</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="welcome-text">
                    <h1>Tableau de Bord Admin</h1>
                    <p>Bienvenue dans l'interface d'administration Event World</p>
                </div>
                <div class="user-profile">
                    <div class="profile-avatar">AD</div>
                    <div>
                        <div style="font-weight: 600;">Admin User</div>
                        <div style="font-size: 0.9rem; color: #718096;">Administrateur</div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Section -->
            <div id="dashboard-section" class="content-section">
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-title">Total Utilisateurs</div>
                            <div class="stat-icon" style="background: #e6fffa; color: #00d8cc;">👥</div>
                        </div>
                        <div class="stat-value">1,247</div>
                        <div class="stat-change positive">+12% ce mois</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-title">Événements Actifs</div>
                            <div class="stat-icon" style="background: #fef5e7; color: #f6ad55;">🎫</div>
                        </div>
                        <div class="stat-value">89</div>
                        <div class="stat-change positive">+5 cette semaine</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-title">Revenus Totaux</div>
                            <div class="stat-icon" style="background: #e6ffed; color: #38a169;">💰</div>
                        </div>
                        <div class="stat-value">€45,672</div>
                        <div class="stat-change positive">+8.5% ce mois</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-title">Tickets Vendus</div>
                            <div class="stat-icon" style="background: #f0fff4; color: #68d391;">🎟️</div>
                        </div>
                        <div class="stat-value">3,456</div>
                        <div class="stat-change positive">+23% ce mois</div>
                    </div>
                </div>

                <!-- Content Grid -->
                <div class="content-grid">
                    <div class="content-card">
                        <div class="card-header">
                            <h3 class="card-title">Événements Récents</h3>
                            <a href="#" class="btn btn-secondary">Voir tout</a>
                        </div>

                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Événement</th>
                                        <th>Organisateur</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Concert Jazz Festival</td>
                                        <td>Jean Dupont</td>
                                        <td>15 Juin 2025</td>
                                        <td><span class="status active">Publié</span></td>
                                        <td>
                                            <button class="btn btn-secondary" style="padding: 0.5rem;">👁️</button>
                                            <button class="btn btn-secondary" style="padding: 0.5rem;">✏️</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Conférence Tech 2025</td>
                                        <td>Marie Martin</td>
                                        <td>20 Juin 2025</td>
                                        <td><span class="status pending">En attente</span></td>
                                        <td>
                                            <button class="btn btn-secondary" style="padding: 0.5rem;">👁️</button>
                                            <button class="btn btn-secondary" style="padding: 0.5rem;">✏️</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Festival Culinaire</td>
                                        <td>Pierre Leblanc</td>
                                        <td>25 Juin 2025</td>
                                        <td><span class="status active">Publié</span></td>
                                        <td>
                                            <button class="btn btn-secondary" style="padding: 0.5rem;">👁️</button>
                                            <button class="btn btn-secondary" style="padding: 0.5rem;">✏️</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="content-card">
                        <div class="card-header">
                            <h3 class="card-title">Activité Récente</h3>
                        </div>

                        <div class="activity-feed">
                            <div class="activity-item">
                                <div class="activity-icon" style="background: #667eea;">👤</div>
                                <div class="activity-content">
                                    <h4>Nouvel utilisateur inscrit</h4>
                                    <p>Sophie Durand s'est inscrite</p>
                                    <div class="activity-time">Il y a 2 heures</div>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-icon" style="background: #f6ad55;">🎫</div>
                                <div class="activity-content">
                                    <h4>Événement publié</h4>
                                    <p>"Exposition d'Art Moderne" a été approuvé</p>
                                    <div class="activity-time">Il y a 4 heures</div>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-icon" style="background: #38a169;">💰</div>
                                <div class="activity-content">
                                    <h4>Vente de tickets</h4>
                                    <p>50 tickets vendus pour "Concert Jazz"</p>
                                    <div class="activity-time">Il y a 6 heures</div>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-icon" style="background: #e53e3e;">⚠️</div>
                                <div class="activity-content">
                                    <h4>Signalement reçu</h4>
                                    <p>Contenu inapproprié signalé</p>
                                    <div class="activity-time">Il y a 8 heures</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other sections would be added here -->
            <div id="users-section" class="content-section" style="display: none;">
                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Gestion des Utilisateurs</h3>
                        <button class="btn btn-primary">Ajouter Utilisateur</button>
                    </div>
                    <p>Interface de gestion des utilisateurs...</p>
                </div>
            </div>

            <div id="events-section" class="content-section" style="display: none;">
                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Modération des Événements</h3>
                        <button class="btn btn-primary">Filtrer</button>
                    </div>
                    <p>Interface de modération des événements...</p>
                </div>
            </div>
        </main>
    </div>

    </body>
</html>
