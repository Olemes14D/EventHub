<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Événements - Event World</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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

        @media (max-width: 768px) {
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
        }
    </style>
</head>
<body>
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
</body>
</html>
