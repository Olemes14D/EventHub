// Functions JavaScript pour l'admin
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const toggleIcon = document.getElementById('toggle-icon');

    sidebar.classList.toggle('collapsed');
    toggleIcon.textContent = sidebar.classList.contains('collapsed') ? '›' : '‹';
}

// Autres fonctions JavaScript...
// ====================================
// DASHBOARD ADMIN - JAVASCRIPT COMPLET
// ====================================

document.addEventListener('DOMContentLoaded', function() {
    initializeDashboard();
});

// ====================================
// INITIALISATION GÉNÉRALE
// ====================================
function initializeDashboard() {
    initializeNavigation();
    initializeCharts();
    initializeModals();
    initializeFilters();
    initializeSearch();
    initializeRealTimeUpdates();
    bindAllEvents();
}

// ====================================
// NAVIGATION ENTRE SECTIONS
// ====================================
function initializeNavigation() {
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('.content-section');

    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetSection = this.dataset.section;

            // Mettre à jour la navigation active
            navLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');

            // Afficher la section correspondante
            sections.forEach(section => {
                section.classList.remove('active');
                if(section.id === targetSection) {
                    section.classList.add('active');
                }
            });

            // Mettre à jour le titre de la page
            updatePageTitle(targetSection);

            // Charger les données si nécessaire
            loadSectionData(targetSection);
        });
    });
}

function updatePageTitle(section) {
    const titles = {
        'dashboard': 'Dashboard Administrateur',
        'users': 'Gestion des Utilisateurs',
        'events': 'Modération des Événements',
        'kyc': 'Validation KYC',
        'orders': 'Gestion des Commandes',
        'reports': 'Signalements',
        'analytics': 'Analytiques Avancées',
        'settings': 'Configuration Système'
    };

    document.getElementById('page-title').textContent = titles[section] || 'Dashboard';
}

// ====================================
// GESTION DES GRAPHIQUES
// ====================================
function initializeCharts() {
    // Graphique des inscriptions
    initializeRegistrationChart();

    // Graphique des catégories d'événements
    initializeCategoryChart();

    // Graphiques analytiques
    if(document.getElementById('popularEventsChart')) {
        initializePopularEventsChart();
        initializeMonthlyRevenueChart();
        initializeActiveUsersChart();
    }
}

function initializeRegistrationChart() {
    const ctx = document.getElementById('registrationChart');
    if(!ctx) return;

    // Récupérer les données depuis le backend
    fetch('/admin/api/registration-stats')
        .then(response => response.json())
        .then(data => {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Nouvelles Inscriptions',
                        data: data.values,
                        borderColor: '#4CAF50',
                        backgroundColor: 'rgba(76, 175, 80, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            labels: { color: 'white' }
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: 'white' },
                            grid: { color: 'rgba(255,255,255,0.1)' }
                        },
                        y: {
                            ticks: { color: 'white' },
                            grid: { color: 'rgba(255,255,255,0.1)' }
                        }
                    }
                }
            });
        })
        .catch(error => console.error('Erreur chargement graphique inscriptions:', error));
}

function initializeCategoryChart() {
    const ctx = document.getElementById('categoryChart');
    if(!ctx) return;

    fetch('/admin/api/category-stats')
        .then(response => response.json())
        .then(data => {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.labels,
                    datasets: [{
                        data: data.values,
                        backgroundColor: data.colors || [
                            '#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4',
                            '#FECA57', '#FF9FF3', '#54A0FF', '#5F27CD'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: { color: 'white' }
                        }
                    }
                }
            });
        })
        .catch(error => console.error('Erreur chargement graphique catégories:', error));
}

function initializePopularEventsChart() {
    const ctx = document.getElementById('popularEventsChart');
    if(!ctx) return;

    fetch('/admin/api/popular-events')
        .then(response => response.json())
        .then(data => {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Participants',
                        data: data.values,
                        backgroundColor: '#4CAF50'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { labels: { color: 'white' } }
                    },
                    scales: {
                        x: { ticks: { color: 'white' } },
                        y: { ticks: { color: 'white' } }
                    }
                }
            });
        });
}

function initializeMonthlyRevenueChart() {
    const ctx = document.getElementById('monthlyRevenueChart');
    if(!ctx) return;

    fetch('/admin/api/monthly-revenue')
        .then(response => response.json())
        .then(data => {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Revenus (€)',
                        data: data.values,
                        borderColor: '#FF6B6B',
                        backgroundColor: 'rgba(255, 107, 107, 0.1)',
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { labels: { color: 'white' } }
                    },
                    scales: {
                        x: { ticks: { color: 'white' } },
                        y: { ticks: { color: 'white' } }
                    }
                }
            });
        });
}

function initializeActiveUsersChart() {
    const ctx = document.getElementById('activeUsersChart');
    if(!ctx) return;

    fetch('/admin/api/active-users')
        .then(response => response.json())
        .then(data => {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Utilisateurs Actifs',
                        data: data.values,
                        backgroundColor: '#4ECDC4'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { labels: { color: 'white' } }
                    },
                    scales: {
                        x: { ticks: { color: 'white' } },
                        y: { ticks: { color: 'white' } }
                    }
                }
            });
        });
}

// ====================================
// GESTION DES MODALS
// ====================================
function initializeModals() {
    const modals = document.querySelectorAll('.modal');
    const closeButtons = document.querySelectorAll('.modal .close');

    // Fermer les modals avec le bouton X
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modal = this.closest('.modal');
            closeModal(modal);
        });
    });

    // Fermer les modals en cliquant à l'extérieur
    modals.forEach(modal => {
        modal.addEventListener('click', function(e) {
            if(e.target === this) {
                closeModal(this);
            }
        });
    });

    // Fermer les modals avec Escape
    document.addEventListener('keydown', function(e) {
        if(e.key === 'Escape') {
            const openModal = document.querySelector('.modal[style*="block"]');
            if(openModal) {
                closeModal(openModal);
            }
        }
    });
}

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if(modal) {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modal) {
    if(typeof modal === 'string') {
        modal = document.getElementById(modal);
    }
    if(modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// ====================================
// GESTION DES UTILISATEURS
// ====================================
function viewUser(userId) {
    fetch(`/admin/api/users/${userId}`)
        .then(response => response.json())
        .then(user => {
            const userDetails = document.getElementById('userDetails');
            userDetails.innerHTML = `
                <div class="user-detail-card">
                    <div class="user-header">
                        ${user.profile_picture ?
                            `<img src="/storage/${user.profile_picture}" alt="Photo" class="user-avatar">` :
                            `<div class="user-avatar-placeholder">${user.first_name[0]}${user.last_name[0]}</div>`
                        }
                        <div class="user-info">
                            <h3>${user.first_name} ${user.last_name}</h3>
                            <p>${user.email}</p>
                            <span class="badge badge-${user.role === 'admin' ? 'danger' : (user.role === 'organizer' ? 'warning' : 'info')}">${user.role}</span>
                        </div>
                    </div>

                    <div class="user-details-grid">
                        <div class="detail-item">
                            <strong>Téléphone:</strong> ${user.phone || 'Non renseigné'}
                        </div>
                        <div class="detail-item">
                            <strong>Date de naissance:</strong> ${user.date_of_birth || 'Non renseignée'}
                        </div>
                        <div class="detail-item">
                            <strong>Statut:</strong>
                            <span class="badge badge-${user.status === 'active' ? 'success' : (user.status === 'suspended' ? 'danger' : 'secondary')}">${user.status}</span>
                        </div>
                        <div class="detail-item">
                            <strong>Email vérifié:</strong> ${user.email_verified ? '✅ Oui' : '❌ Non'}
                        </div>
                        <div class="detail-item">
                            <strong>Inscription:</strong> ${new Date(user.created_at).toLocaleDateString('fr-FR')}
                        </div>
                    </div>

                    ${user.bio ? `
                        <div class="user-bio">
                            <strong>Biographie:</strong>
                            <p>${user.bio}</p>
                        </div>
                    ` : ''}

                    <div class="user-stats">
                        <div class="stat-item">
                            <span class="stat-number">${user.events_organized || 0}</span>
                            <span class="stat-label">Événements organisés</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">${user.events_attended || 0}</span>
                            <span class="stat-label">Événements participés</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">${user.total_spent || 0}€</span>
                            <span class="stat-label">Total dépensé</span>
                        </div>
                    </div>
                </div>
            `;
            openModal('userModal');
        })
        .catch(error => {
            console.error('Erreur lors du chargement des détails utilisateur:', error);
            showNotification('Erreur lors du chargement des détails', 'error');
        });
}

function editUser(userId) {
    // Rediriger vers la page d'édition ou ouvrir un modal d'édition
    window.location.href = `/admin/users/${userId}/edit`;
}

function suspendUser(userId) {
    if(confirm('Êtes-vous sûr de vouloir suspendre cet utilisateur ?')) {
        fetch(`/admin/api/users/${userId}/suspend`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                showNotification('Utilisateur suspendu avec succès', 'success');
                refreshUsersTable();
            } else {
                showNotification('Erreur lors de la suspension', 'error');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showNotification('Erreur lors de la suspension', 'error');
        });
    }
}

function activateUser(userId) {
    if(confirm('Êtes-vous sûr de vouloir activer cet utilisateur ?')) {
        fetch(`/admin/api/users/${userId}/activate`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                showNotification('Utilisateur activé avec succès', 'success');
                refreshUsersTable();
            } else {
                showNotification('Erreur lors de l\'activation', 'error');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showNotification('Erreur lors de l\'activation', 'error');
        });
    }
}

// ====================================
// GESTION DES ÉVÉNEMENTS
// ====================================
function viewEvent(eventId) {
    fetch(`/admin/api/events/${eventId}`)
        .then(response => response.json())
        .then(event => {
            const eventDetails = document.getElementById('eventDetails');
            eventDetails.innerHTML = `
                <div class="event-detail-card">
                    <div class="event-header">
                        ${event.cover_image ?
                            `<img src="/storage/${event.cover_image}" alt="Cover" class="event-cover">` :
                            `<div class="event-cover-placeholder">🎉</div>`
                        }
                        <div class="event-info">
                            <h3>${event.title}</h3>
                            <p>Par ${event.organizer.first_name} ${event.organizer.last_name}</p>
                            <span class="badge badge-${event.category ? 'info' : 'secondary'}">${event.category ? event.category.name : 'Sans catégorie'}</span>
                        </div>
                    </div>

                    <div class="event-details-grid">
                        <div class="detail-item">
                            <strong>Début:</strong> ${new Date(event.start_date).toLocaleString('fr-FR')}
                        </div>
                        <div class="detail-item">
                            <strong>Fin:</strong> ${new Date(event.end_date).toLocaleString('fr-FR')}
                        </div>
                        <div class="detail-item">
                            <strong>Type de lieu:</strong> ${event.venue_type}
                        </div>
                        <div class="detail-item">
                            <strong>Capacité max:</strong> ${event.max_capacity}
                        </div>
                        <div class="detail-item">
                            <strong>Participants:</strong> ${event.tickets_count}
                        </div>
                        <div class="detail-item">
                            <strong>Statut:</strong>
                            <span class="badge badge-${event.status === 'published' ? 'success' : (event.status === 'cancelled' ? 'danger' : 'warning')}">${event.status}</span>
                        </div>
                    </div>

                    ${event.description ? `
                        <div class="event-description">
                            <strong>Description:</strong>
                            <p>${event.description}</p>
                        </div>
                    ` : ''}

                    ${event.venue_name ? `
                        <div class="event-venue">
                            <strong>Lieu:</strong>
                            <p>${event.venue_name}</p>
                            ${event.venue_address ? `<p>${event.venue_address}</p>` : ''}
                        </div>
                    ` : ''}
                </div>
            `;
            openModal('eventModal');
        })
        .catch(error => {
            console.error('Erreur lors du chargement des détails événement:', error);
            showNotification('Erreur lors du chargement des détails', 'error');
        });
}

function editEvent(eventId) {
    window.location.href = `/admin/events/${eventId}/edit`;
}

function cancelEvent(eventId) {
    if(confirm('Êtes-vous sûr de vouloir annuler cet événement ?')) {
        fetch(`/admin/api/events/${eventId}/cancel`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                showNotification('Événement annulé avec succès', 'success');
                refreshEventsTable();
            } else {
                showNotification('Erreur lors de l\'annulation', 'error');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showNotification('Erreur lors de l\'annulation', 'error');
        });
    }
}

function publishEvent(eventId) {
    if(confirm('Êtes-vous sûr de vouloir publier cet événement ?')) {
        fetch(`/admin/api/events/${eventId}/publish`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                showNotification('Événement publié avec succès', 'success');
                refreshEventsTable();
            } else {
                showNotification('Erreur lors de la publication', 'error');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showNotification('Erreur lors de la publication', 'error');
        });
    }
}

function toggleFeatured(eventId) {
    fetch(`/admin/api/events/${eventId}/toggle-featured`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showNotification(data.featured ? 'Événement mis en favori' : 'Événement retiré des favoris', 'success');
            refreshEventsTable();
        } else {
            showNotification('Erreur lors de la modification', 'error');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showNotification('Erreur lors de la modification', 'error');
    });
}

// ====================================
// GESTION KYC
// ====================================
function viewKYCDetails(kycId) {
    fetch(`/admin/api/kyc/${kycId}`)
        .then(response => response.json())
        .then(kyc => {
            const kycDetails = document.getElementById('kycDetails');
            kycDetails.innerHTML = `
                <div class="kyc-detail-card">
                    <div class="kyc-user-info">
                        <h3>${kyc.user.first_name} ${kyc.user.last_name}</h3>
                        <p>${kyc.user.email}</p>
                        <span class="badge badge-${kyc.type === 'business' ? 'warning' : 'info'}">${kyc.type === 'business' ? 'Entreprise' : 'Particulier'}</span>
                    </div>

                    ${kyc.type === 'business' && kyc.business_name ? `
                        <div class="business-info">
                            <h4>Informations Entreprise</h4>
                            <p><strong>Nom:</strong> ${kyc.business_name}</p>
                            ${kyc.business_address ? `<p><strong>Adresse:</strong> ${kyc.business_address}</p>` : ''}
                        </div>
                    ` : ''}

                    <div class="kyc-documents">
                        <h4>Documents soumis</h4>
                        ${kyc.documents && kyc.documents.length > 0 ?
                            kyc.documents.map(doc => `
                                <div class="document-item">
                                    <a href="/storage/${doc.path}" target="_blank" class="btn btn-info">
                                        📄 ${doc.name}
                                    </a>
                                </div>
                            `).join('') :
                            '<p>Aucun document disponible</p>'
                        }
                    </div>

                    <div class="kyc-status-info">
                        <p><strong>Statut:</strong>
                            <span class="badge badge-${kyc.status === 'pending' ? 'warning' : (kyc.status === 'approved' ? 'success' : 'danger')}">${kyc.status}</span>
                        </p>
                        <p><strong>Soumis le:</strong> ${new Date(kyc.created_at).toLocaleString('fr-FR')}</p>
                        ${kyc.admin_notes ? `<p><strong>Notes admin:</strong> ${kyc.admin_notes}</p>` : ''}
                    </div>

                    ${kyc.status === 'pending' ? `
                        <div class="kyc-actions">
                            <button class="btn btn-success" onclick="approveKYCFromModal(${kyc.id})">Approuver</button>
                            <button class="btn btn-danger" onclick="rejectKYCFromModal(${kyc.id})">Rejeter</button>
                        </div>
                    ` : ''}
                </div>
            `;
            openModal('kycModal');
        })
        .catch(error => {
            console.error('Erreur lors du chargement des détails KYC:', error);
            showNotification('Erreur lors du chargement des détails', 'error');
        });
}

function approveKYC(kycId) {
    if(confirm('Êtes-vous sûr d\'approuver cette demande KYC ?')) {
        processKYC(kycId, 'approved');
    }
}

function rejectKYC(kycId) {
    const reason = prompt('Raison du rejet (optionnel):');
    if(confirm('Êtes-vous sûr de rejeter cette demande KYC ?')) {
        processKYC(kycId, 'rejected', reason);
    }
}

function approveKYCFromModal(kycId) {
    if(confirm('Êtes-vous sûr d\'approuver cette demande KYC ?')) {
        processKYC(kycId, 'approved');
        closeModal('kycModal');
    }
}

function rejectKYCFromModal(kycId) {
    const reason = prompt('Raison du rejet (optionnel):');
    if(confirm('Êtes-vous sûr de rejeter cette demande KYC ?')) {
        processKYC(kycId, 'rejected', reason);
        closeModal('kycModal');
    }
}

function processKYC(kycId, status, notes = '') {
    fetch(`/admin/api/kyc/${kycId}/process`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            status: status,
            admin_notes: notes
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showNotification(`Demande KYC ${status === 'approved' ? 'approuvée' : 'rejetée'} avec succès`, 'success');
            refreshKYCRequests();
        } else {
            showNotification('Erreur lors du traitement de la demande', 'error');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showNotification('Erreur lors du traitement de la demande', 'error');
    });
}

// ====================================
// GESTION DES COMMANDES
// ====================================
function viewOrder(orderId) {
    fetch(`/admin/api/orders/${orderId}`)
        .then(response => response.json())
        .then(order => {
            const orderDetails = document.getElementById('orderDetails');
            orderDetails.innerHTML = `
                <div class="order-detail-card">
                    <div class="order-header">
                        <h3>Commande #${order.order_number}</h3>
                        <span class="badge badge-${order.status === 'completed' ? 'success' : (order.status === 'failed' ? 'danger' : (order.status === 'refunded' ? 'info' : 'warning'))}">${order.status}</span>
                    </div>

                    <div class="order-details-grid">
                        <div class="detail-item">
                            <strong>Client:</strong> ${order.user.first_name} ${order.user.last_name}
                        </div>
                        <div class="detail-item">
                            <strong>Email:</strong> ${order.user.email}
                        </div>
                        <div class="detail-item">
                            <strong>Événement:</strong> ${order.event.title}
                        </div>
                        <div class="detail-item">
                            <strong>Montant:</strong> ${order.total_amount} ${order.currency}
                        </div>
                        <div class="detail-item">
                            <strong>Méthode de paiement:</strong> ${order.payment_method}
                        </div>
                        <div class="detail-item">
                            <strong>Date:</strong> ${new Date(order.created_at).toLocaleString('fr-FR')}
                        </div>
                    </div>

                    ${order.tickets && order.tickets.length > 0 ? `
                        <div class="order-tickets">
                            <h4>Billets (${order.tickets.length})</h4>
                            ${order.tickets.map(ticket => `
                                <div class="ticket-item">
                                    <span>${ticket.ticket_type.name}</span>
                                    <span class="ticket-status badge badge-${ticket.status === 'valid' ? 'success' : (ticket.status === 'used' ? 'info' : 'danger')}">${ticket.status}</span>
                                    <span>${ticket.price_paid} ${order.currency}</span>
                                </div>
                            `).join('')}
                        </div>
                    ` : ''}

                    ${order.billing_address ? `
                        <div class="billing-address">
                            <h4>Adresse de facturation</h4>
                            <p>${JSON.stringify(order.billing_address)}</p>
                        </div>
                    ` : ''}
                </div>
            `;
            openModal('orderModal');
        })
        .catch(error => {
            console.error('Erreur lors du chargement des détails commande:', error);
            showNotification('Erreur lors du chargement des détails', 'error');
        });
}

function refundOrder(orderId) {
    const reason = prompt('Raison du remboursement:');
    if(reason && confirm('Êtes-vous sûr de vouloir rembourser cette commande ?')) {
        fetch(`/admin/api/orders/${orderId}/refund`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                reason: reason
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                showNotification('Commande remboursée avec succès', 'success');
                refreshOrdersTable();
            } else {
                console.error('Erreur:', error);
            showNotification('Erreur lors du remboursement', 'error');
    }});
    }
}

// ====================================
// GESTION DES SIGNALEMENTS
// ====================================
function viewReport(reportId) {
    fetch(`/admin/api/reports/${reportId}`)
        .then(response => response.json())
        .then(report => {
            const reportDetails = document.getElementById('reportDetails');
            reportDetails.innerHTML = `
                <div class="report-detail-card">
                    <div class="report-header">
                        <h3>Signalement #${report.id}</h3>
                        <span class="badge badge-${report.status === 'pending' ? 'warning' : (report.status === 'resolved' ? 'success' : 'info')}">${report.status}</span>
                    </div>

                    <div class="report-details-grid">
                        <div class="detail-item">
                            <strong>Rapporteur:</strong> ${report.reporter.first_name} ${report.reporter.last_name}
                        </div>
                        <div class="detail-item">
                            <strong>Type:</strong> ${report.reported_type}
                        </div>
                        <div class="detail-item">
                            <strong>Raison:</strong> ${report.reason}
                        </div>
                        <div class="detail-item">
                            <strong>Date:</strong> ${new Date(report.created_at).toLocaleString('fr-FR')}
                        </div>
                    </div>

                    <div class="report-description">
                        <strong>Description:</strong>
                        <p>${report.description}</p>
                    </div>

                    ${report.reported_type === 'event' && report.event ? `
                        <div class="reported-content">
                            <h4>Événement signalé:</h4>
                            <p><strong>Titre:</strong> ${report.event.title}</p>
                            <p><strong>Organisateur:</strong> ${report.event.organizer.first_name} ${report.event.organizer.last_name}</p>
                        </div>
                    ` : ''}

                    ${report.reported_type === 'user' && report.reported_user ? `
                        <div class="reported-content">
                            <h4>Utilisateur signalé:</h4>
                            <p><strong>Nom:</strong> ${report.reported_user.first_name} ${report.reported_user.last_name}</p>
                            <p><strong>Email:</strong> ${report.reported_user.email}</p>
                        </div>
                    ` : ''}

                    ${report.admin_notes ? `
                        <div class="admin-notes">
                            <strong>Notes admin:</strong>
                            <p>${report.admin_notes}</p>
                        </div>
                    ` : ''}

                    ${report.status === 'pending' ? `
                        <div class="report-actions">
                            <button class="btn btn-success" onclick="resolveReportFromModal(${report.id})">Résoudre</button>
                            <button class="btn btn-info" onclick="reviewReportFromModal(${report.id})">Marquer comme révisé</button>
                        </div>
                    ` : ''}
                </div>
            `;
            openModal('reportModal');
        })
        .catch(error => {
            console.error('Erreur lors du chargement des détails signalement:', error);
            showNotification('Erreur lors du chargement des détails', 'error');
        });
}

function resolveReport(reportId) {
    const notes = prompt('Notes de résolution (optionnel):');
    if(confirm('Êtes-vous sûr de vouloir résoudre ce signalement ?')) {
        processReport(reportId, 'resolved', notes);
    }
}

function reviewReport(reportId) {
    const notes = prompt('Notes de révision (optionnel):');
    if(confirm('Êtes-vous sûr de vouloir marquer ce signalement comme révisé ?')) {
        processReport(reportId, 'reviewed', notes);
    }
}

function resolveReportFromModal(reportId) {
    const notes = prompt('Notes de résolution (optionnel):');
    if(confirm('Êtes-vous sûr de vouloir résoudre ce signalement ?')) {
        processReport(reportId, 'resolved', notes);
        closeModal('reportModal');
    }
}

function reviewReportFromModal(reportId) {
    const notes = prompt('Notes de révision (optionnel):');
    if(confirm('Êtes-vous sûr de vouloir marquer ce signalement comme révisé ?')) {
        processReport(reportId, 'reviewed', notes);
        closeModal('reportModal');
    }
}

function processReport(reportId, status, notes = '') {
    fetch(`/admin/api/reports/${reportId}/process`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            status: status,
            admin_notes: notes
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showNotification(`Signalement ${status === 'resolved' ? 'résolu' : 'révisé'} avec succès`, 'success');
            refreshReportsTable();
        } else {
            showNotification('Erreur lors du traitement du signalement', 'error');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showNotification('Erreur lors du traitement du signalement', 'error');
    });
}

// ====================================
// FILTRES ET RECHERCHE
// ====================================
function initializeFilters() {
    // Filtres pour les utilisateurs
    const userStatusFilter = document.getElementById('userStatusFilter');
    const userRoleFilter = document.getElementById('userRoleFilter');

    if(userStatusFilter) {
        userStatusFilter.addEventListener('change', function() {
            filterUsers();
        });
    }

    if(userRoleFilter) {
        userRoleFilter.addEventListener('change', function() {
            filterUsers();
        });
    }

    // Filtres pour les événements
    const eventStatusFilter = document.getElementById('eventStatusFilter');
    const eventCategoryFilter = document.getElementById('eventCategoryFilter');
    const eventDateFilter = document.getElementById('eventDateFilter');

    if(eventStatusFilter) {
        eventStatusFilter.addEventListener('change', function() {
            filterEvents();
        });
    }

    if(eventCategoryFilter) {
        eventCategoryFilter.addEventListener('change', function() {
            filterEvents();
        });
    }

    if(eventDateFilter) {
        eventDateFilter.addEventListener('change', function() {
            filterEvents();
        });
    }

    // Filtres pour les commandes
    const orderStatusFilter = document.getElementById('orderStatusFilter');
    const orderDateFilter = document.getElementById('orderDateFilter');

    if(orderStatusFilter) {
        orderStatusFilter.addEventListener('change', function() {
            filterOrders();
        });
    }

    if(orderDateFilter) {
        orderDateFilter.addEventListener('change', function() {
            filterOrders();
        });
    }

    // Filtres pour KYC
    const kycStatusFilter = document.getElementById('kycStatusFilter');
    const kycTypeFilter = document.getElementById('kycTypeFilter');

    if(kycStatusFilter) {
        kycStatusFilter.addEventListener('change', function() {
            filterKYC();
        });
    }

    if(kycTypeFilter) {
        kycTypeFilter.addEventListener('change', function() {
            filterKYC();
        });
    }

    // Filtres pour les signalements
    const reportStatusFilter = document.getElementById('reportStatusFilter');
    const reportTypeFilter = document.getElementById('reportTypeFilter');

    if(reportStatusFilter) {
        reportStatusFilter.addEventListener('change', function() {
            filterReports();
        });
    }

    if(reportTypeFilter) {
        reportTypeFilter.addEventListener('change', function() {
            filterReports();
        });
    }
}

function initializeSearch() {
    // Recherche utilisateurs
    const userSearch = document.getElementById('userSearch');
    if(userSearch) {
        let userSearchTimeout;
        userSearch.addEventListener('input', function() {
            clearTimeout(userSearchTimeout);
            userSearchTimeout = setTimeout(() => {
                searchUsers(this.value);
            }, 500);
        });
    }

    // Recherche événements
    const eventSearch = document.getElementById('eventSearch');
    if(eventSearch) {
        let eventSearchTimeout;
        eventSearch.addEventListener('input', function() {
            clearTimeout(eventSearchTimeout);
            eventSearchTimeout = setTimeout(() => {
                searchEvents(this.value);
            }, 500);
        });
    }

    // Recherche commandes
    const orderSearch = document.getElementById('orderSearch');
    if(orderSearch) {
        let orderSearchTimeout;
        orderSearch.addEventListener('input', function() {
            clearTimeout(orderSearchTimeout);
            orderSearchTimeout = setTimeout(() => {
                searchOrders(this.value);
            }, 500);
        });
    }
}

function filterUsers() {
    const status = document.getElementById('userStatusFilter')?.value;
    const role = document.getElementById('userRoleFilter')?.value;
    const search = document.getElementById('userSearch')?.value;

    const params = new URLSearchParams();
    if(status) params.append('status', status);
    if(role) params.append('role', role);
    if(search) params.append('search', search);

    loadUsersTable(params.toString());
}

function filterEvents() {
    const status = document.getElementById('eventStatusFilter')?.value;
    const category = document.getElementById('eventCategoryFilter')?.value;
    const date = document.getElementById('eventDateFilter')?.value;
    const search = document.getElementById('eventSearch')?.value;

    const params = new URLSearchParams();
    if(status) params.append('status', status);
    if(category) params.append('category', category);
    if(date) params.append('date', date);
    if(search) params.append('search', search);

    loadEventsTable(params.toString());
}

function filterOrders() {
    const status = document.getElementById('orderStatusFilter')?.value;
    const date = document.getElementById('orderDateFilter')?.value;
    const search = document.getElementById('orderSearch')?.value;

    const params = new URLSearchParams();
    if(status) params.append('status', status);
    if(date) params.append('date', date);
    if(search) params.append('search', search);

    loadOrdersTable(params.toString());
}

function filterKYC() {
    const status = document.getElementById('kycStatusFilter')?.value;
    const type = document.getElementById('kycTypeFilter')?.value;

    const params = new URLSearchParams();
    if(status) params.append('status', status);
    if(type) params.append('type', type);

    loadKYCTable(params.toString());
}

function filterReports() {
    const status = document.getElementById('reportStatusFilter')?.value;
    const type = document.getElementById('reportTypeFilter')?.value;

    const params = new URLSearchParams();
    if(status) params.append('status', status);
    if(type) params.append('type', type);

    loadReportsTable(params.toString());
}

function searchUsers(query) {
    filterUsers();
}

function searchEvents(query) {
    filterEvents();
}

function searchOrders(query) {
    filterOrders();
}

// ====================================
// CHARGEMENT DES DONNÉES PAR SECTION
// ====================================
function loadSectionData(section) {
    switch(section) {
        case 'dashboard':
            loadDashboardStats();
            break;
        case 'users':
            loadUsersTable();
            break;
        case 'events':
            loadEventsTable();
            break;
        case 'kyc':
            loadKYCTable();
            break;
        case 'orders':
            loadOrdersTable();
            break;
        case 'reports':
            loadReportsTable();
            break;
        case 'analytics':
            loadAnalyticsData();
            break;
        case 'settings':
            loadSettings();
            break;
    }
}

function loadDashboardStats() {
    fetch('/admin/api/dashboard-stats')
        .then(response => response.json())
        .then(data => {
            // Mettre à jour les statistiques
            updateStatCard('totalUsers', data.totalUsers);
            updateStatCard('totalEvents', data.totalEvents);
            updateStatCard('totalOrders', data.totalOrders);
            updateStatCard('totalRevenue', data.totalRevenue);
            updateStatCard('pendingKYC', data.pendingKYC);
            updateStatCard('pendingReports', data.pendingReports);

            // Mettre à jour les activités récentes
            updateRecentActivities(data.recentActivities);
        })
        .catch(error => console.error('Erreur chargement stats dashboard:', error));
}

function updateStatCard(cardId, value) {
    const element = document.getElementById(cardId);
    if(element) {
        // Animation du compteur
        animateCounter(element, value);
    }
}

function animateCounter(element, targetValue) {
    const startValue = parseInt(element.textContent) || 0;
    const duration = 1000;
    const startTime = performance.now();

    function updateCounter(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);

        const currentValue = Math.floor(startValue + (targetValue - startValue) * progress);
        element.textContent = currentValue.toLocaleString();

        if(progress < 1) {
            requestAnimationFrame(updateCounter);
        }
    }

    requestAnimationFrame(updateCounter);
}

function updateRecentActivities(activities) {
    const container = document.getElementById('recentActivities');
    if(!container || !activities) return;

    container.innerHTML = activities.map(activity => `
        <div class="activity-item">
            <div class="activity-icon">
                ${getActivityIcon(activity.type)}
            </div>
            <div class="activity-content">
                <p>${activity.description}</p>
                <small>${formatTimeAgo(activity.created_at)}</small>
            </div>
        </div>
    `).join('');
}

function getActivityIcon(type) {
    const icons = {
        'user_registered': '👤',
        'event_created': '🎉',
        'order_completed': '💳',
        'kyc_submitted': '📋',
        'report_created': '⚠️',
        'event_published': '✅',
        'user_suspended': '🚫'
    };
    return icons[type] || '📝';
}

function formatTimeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now - date) / 1000);

    if(diffInSeconds < 60) return 'Il y a quelques secondes';
    if(diffInSeconds < 3600) return `Il y a ${Math.floor(diffInSeconds / 60)} minutes`;
    if(diffInSeconds < 86400) return `Il y a ${Math.floor(diffInSeconds / 3600)} heures`;
    return `Il y a ${Math.floor(diffInSeconds / 86400)} jours`;
}

function loadUsersTable(params = '') {
    const url = `/admin/api/users${params ? '?' + params : ''}`;

    fetch(url)
        .then(response => response.json())
        .then(data => {
            updateUsersTable(data.data);
            updatePagination('usersPagination', data);
        })
        .catch(error => console.error('Erreur chargement utilisateurs:', error));
}

function updateUsersTable(users) {
    const tbody = document.querySelector('#usersTable tbody');
    if(!tbody) return;

    tbody.innerHTML = users.map(user => `
        <tr>
            <td>
                <div class="user-info">
                    ${user.profile_picture ?
                        `<img src="/storage/${user.profile_picture}" alt="Avatar" class="table-avatar">` :
                        `<div class="table-avatar-placeholder">${user.first_name[0]}${user.last_name[0]}</div>`
                    }
                    <div>
                        <strong>${user.first_name} ${user.last_name}</strong>
                        <small>${user.email}</small>
                    </div>
                </div>
            </td>
            <td><span class="badge badge-${user.role === 'admin' ? 'danger' : (user.role === 'organizer' ? 'warning' : 'info')}">${user.role}</span></td>
            <td><span class="badge badge-${user.status === 'active' ? 'success' : (user.status === 'suspended' ? 'danger' : 'secondary')}">${user.status}</span></td>
            <td>${user.email_verified ? '✅' : '❌'}</td>
            <td>${new Date(user.created_at).toLocaleDateString('fr-FR')}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-sm btn-info" onclick="viewUser(${user.id})" title="Voir détails">
                        👁️
                    </button>
                    <button class="btn btn-sm btn-warning" onclick="editUser(${user.id})" title="Éditer">
                        ✏️
                    </button>
                    ${user.status === 'active' ?
                        `<button class="btn btn-sm btn-danger" onclick="suspendUser(${user.id})" title="Suspendre">🚫</button>` :
                        `<button class="btn btn-sm btn-success" onclick="activateUser(${user.id})" title="Activer">✅</button>`
                    }
                </div>
            </td>
        </tr>
    `).join('');
}

function loadEventsTable(params = '') {
    const url = `/admin/api/events${params ? '?' + params : ''}`;

    fetch(url)
        .then(response => response.json())
        .then(data => {
            updateEventsTable(data.data);
            updatePagination('eventsPagination', data);
        })
        .catch(error => console.error('Erreur chargement événements:', error));
}

function updateEventsTable(events) {
    const tbody = document.querySelector('#eventsTable tbody');
    if(!tbody) return;

    tbody.innerHTML = events.map(event => `
        <tr>
            <td>
                <div class="event-info">
                    ${event.cover_image ?
                        `<img src="/storage/${event.cover_image}" alt="Cover" class="table-cover">` :
                        `<div class="table-cover-placeholder">🎉</div>`
                    }
                    <div>
                        <strong>${event.title}</strong>
                        <small>Par ${event.organizer.first_name} ${event.organizer.last_name}</small>
                    </div>
                </div>
            </td>
            <td>${event.category ? event.category.name : 'Sans catégorie'}</td>
            <td>${new Date(event.start_date).toLocaleDateString('fr-FR')}</td>
            <td><span class="badge badge-${event.status === 'published' ? 'success' : (event.status === 'cancelled' ? 'danger' : 'warning')}">${event.status}</span></td>
            <td>${event.tickets_count || 0}/${event.max_capacity || '∞'}</td>
            <td>${event.featured ? '⭐' : ''}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-sm btn-info" onclick="viewEvent(${event.id})" title="Voir détails">
                        👁️
                    </button>
                    <button class="btn btn-sm btn-warning" onclick="editEvent(${event.id})" title="Éditer">
                        ✏️
                    </button>
                    ${event.status === 'draft' ?
                        `<button class="btn btn-sm btn-success" onclick="publishEvent(${event.id})" title="Publier">✅</button>` :
                        `<button class="btn btn-sm btn-danger" onclick="cancelEvent(${event.id})" title="Annuler">❌</button>`
                    }
                    <button class="btn btn-sm btn-secondary" onclick="toggleFeatured(${event.id})" title="Mettre en avant">
                        ${event.featured ? '⭐' : '☆'}
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function loadKYCTable(params = '') {
    const url = `/admin/api/kyc${params ? '?' + params : ''}`;

    fetch(url)
        .then(response => response.json())
        .then(data => {
            updateKYCTable(data.data);
            updatePagination('kycPagination', data);
        })
        .catch(error => console.error('Erreur chargement KYC:', error));
}

function updateKYCTable(kycRequests) {
    const tbody = document.querySelector('#kycTable tbody');
    if(!tbody) return;

    tbody.innerHTML = kycRequests.map(kyc => `
        <tr>
            <td>
                <div class="user-info">
                    <strong>${kyc.user.first_name} ${kyc.user.last_name}</strong>
                    <small>${kyc.user.email}</small>
                </div>
            </td>
            <td><span class="badge badge-${kyc.type === 'business' ? 'warning' : 'info'}">${kyc.type === 'business' ? 'Entreprise' : 'Particulier'}</span></td>
            <td><span class="badge badge-${kyc.status === 'pending' ? 'warning' : (kyc.status === 'approved' ? 'success' : 'danger')}">${kyc.status}</span></td>
            <td>${new Date(kyc.created_at).toLocaleDateString('fr-FR')}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-sm btn-info" onclick="viewKYCDetails(${kyc.id})" title="Voir détails">
                        👁️
                    </button>
                    ${kyc.status === 'pending' ? `
                        <button class="btn btn-sm btn-success" onclick="approveKYC(${kyc.id})" title="Approuver">
                            ✅
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="rejectKYC(${kyc.id})" title="Rejeter">
                            ❌
                        </button>
                    ` : ''}
                </div>
            </td>
        </tr>
    `).join('');
}

function loadOrdersTable(params = '') {
    const url = `/admin/api/orders${params ? '?' + params : ''}`;

    fetch(url)
        .then(response => response.json())
        .then(data => {
            updateOrdersTable(data.data);
            updatePagination('ordersPagination', data);
        })
        .catch(error => console.error('Erreur chargement commandes:', error));
}

function updateOrdersTable(orders) {
    const tbody = document.querySelector('#ordersTable tbody');
    if(!tbody) return;

    tbody.innerHTML = orders.map(order => `
        <tr>
            <td><strong>#${order.order_number}</strong></td>
            <td>
                <div class="user-info">
                    <strong>${order.user.first_name} ${order.user.last_name}</strong>
                    <small>${order.user.email}</small>
                </div>
            </td>
            <td>${order.event.title}</td>
            <td>${order.total_amount} ${order.currency}</td>
            <td><span class="badge badge-${order.status === 'completed' ? 'success' : (order.status === 'failed' ? 'danger' : (order.status === 'refunded' ? 'info' : 'warning'))}">${order.status}</span></td>
            <td>${new Date(order.created_at).toLocaleDateString('fr-FR')}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-sm btn-info" onclick="viewOrder(${order.id})" title="Voir détails">
                        👁️
                    </button>
                    ${order.status === 'completed' ? `
                        <button class="btn btn-sm btn-warning" onclick="refundOrder(${order.id})" title="Rembourser">
                            💰
                        </button>
                    ` : ''}
                </div>
            </td>
        </tr>
    `).join('');
}

function loadReportsTable(params = '') {
    const url = `/admin/api/reports${params ? '?' + params : ''}`;

    fetch(url)
        .then(response => response.json())
        .then(data => {
            updateReportsTable(data.data);
            updatePagination('reportsPagination', data);
        })
        .catch(error => console.error('Erreur chargement signalements:', error));
}

function updateReportsTable(reports) {
    const tbody = document.querySelector('#reportsTable tbody');
    if(!tbody) return;

    tbody.innerHTML = reports.map(report => `
        <tr>
            <td>
                <strong>${report.reporter.first_name} ${report.reporter.last_name}</strong>
                <small>${report.reporter.email}</small>
            </td>
            <td><span class="badge badge-${report.reported_type === 'event' ? 'info' : (report.reported_type === 'user' ? 'warning' : 'secondary')}">${report.reported_type}</span></td>
            <td>${report.reason}</td>
            <td><span class="badge badge-${report.status === 'pending' ? 'warning' : (report.status === 'resolved' ? 'success' : 'info')}">${report.status}</span></td>
            <td>${new Date(report.created_at).toLocaleDateString('fr-FR')}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-sm btn-info" onclick="viewReport(${report.id})" title="Voir détails">
                        👁️
                    </button>
                    ${report.status === 'pending' ? `
                        <button class="btn btn-sm btn-success" onclick="resolveReport(${report.id})" title="Résoudre">
                            ✅
                        </button>
                        <button class="btn btn-sm btn-warning" onclick="reviewReport(${report.id})" title="Réviser">
                            👁️
                        </button>
                    ` : ''}
                </div>
            </td>
        </tr>
    `).join('');
}

function loadAnalyticsData() {
    // Charger tous les graphiques analytiques
    if(document.getElementById('popularEventsChart')) {
        initializePopularEventsChart();
    }
    if(document.getElementById('monthlyRevenueChart')) {
        initializeMonthlyRevenueChart();
    }
    if(document.getElementById('activeUsersChart')) {
        initializeActiveUsersChart();
    }

    // Charger les métriques analytiques
    loadAnalyticsMetrics();
}

function loadAnalyticsMetrics() {
    fetch('/admin/api/analytics-metrics')
        .then(response => response.json())
        .then(data => {
            updateAnalyticsMetrics(data);
        })
        .catch(error => console.error('Erreur chargement métriques:', error));
}

function updateAnalyticsMetrics(metrics) {
    // Mettre à jour les métriques d'analyse
    if(metrics.topEvents) {
        updateTopEventsList(metrics.topEvents);
    }
    if(metrics.userGrowth) {
        updateUserGrowthMetrics(metrics.userGrowth);
    }
    if(metrics.revenueMetrics) {
        updateRevenueMetrics(metrics.revenueMetrics);
    }
}

function updateTopEventsList(topEvents) {
    const container = document.getElementById('topEventsList');
    if(!container) return;

    container.innerHTML = topEvents.map(event => `
        <div class="top-event-item">
            <span class="event-name">${event.title}</span>
            <span class="event-participants">${event.participants} participants</span>
        </div>
    `).join('');
}

function updateUserGrowthMetrics(userGrowth) {
    const container = document.getElementById('userGrowthMetrics');
    if(!container) return;

    container.innerHTML = `
        <div class="metric-item">
            <span class="metric-label">Nouveaux utilisateurs (7j)</span>
            <span class="metric-value">${userGrowth.last7Days}</span>
        </div>
        <div class="metric-item">
            <span class="metric-label">Nouveaux utilisateurs (30j)</span>
            <span class="metric-value">${userGrowth.last30Days}</span>
        </div>
        <div class="metric-item">
            <span class="metric-label">Taux de croissance</span>
            <span class="metric-value ${userGrowth.growthRate >= 0 ? 'positive' : 'negative'}">
                ${userGrowth.growthRate >= 0 ? '+' : ''}${userGrowth.growthRate}%
            </span>
        </div>
    `;
}
