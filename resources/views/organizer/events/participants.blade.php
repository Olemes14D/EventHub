<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event World - Gestion des Événements</title>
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
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .nav-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
        }

        .nav-tab {
            padding: 12px 24px;
            background: transparent;
            border: none;
            border-radius: 8px 8px 0 0;
            cursor: pointer;
            font-weight: 600;
            color: #666;
            transition: all 0.3s ease;
        }

        .nav-tab.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: translateY(-2px);
        }

        .tab-content {
            display: none;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-secondary {
            background: #f8f9fa;
            color: #666;
            border: 1px solid #ddd;
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545, #fd7e14);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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
            border-bottom: 1px solid #e0e0e0;
        }

        .table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        .table tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .search-bar {
            position: relative;
            margin-bottom: 20px;
        }

        .search-bar input {
            padding-left: 45px;
        }

        .search-bar i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 30px;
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

        .participant-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .participant-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .qr-code {
            width: 100px;
            height: 100px;
            background: #f8f9fa;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #666;
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .nav-tabs {
                flex-wrap: wrap;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-calendar-alt"></i> Gestion des Événements</h1>
            <p>Organisez et gérez vos événements avec Event World</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="nav-tabs">
            <button class="nav-tab active" onclick="showTab(event, 'dashboard')">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </button>
            <button class="nav-tab" onclick="showTab(event, 'events')">
                <i class="fas fa-calendar"></i> Mes Événements
            </button>
            <button class="nav-tab" onclick="showTab(event, 'participants')">
                <i class="fas fa-users"></i> Participants
            </button>
            <button class="nav-tab" onclick="showTab(event, 'tickets')">
                <i class="fas fa-ticket-alt"></i> Billets
            </button>
            <button class="nav-tab" onclick="showTab(event, 'analytics')">
                <i class="fas fa-chart-bar"></i> Statistiques
            </button>
        </div>

        <!-- Dashboard Tab -->
        <div id="dashboard" class="tab-content active">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">12</div>
                    <div class="stat-label">Événements Actifs</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">1,247</div>
                    <div class="stat-label">Participants Total</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">€15,890</div>
                    <div class="stat-label">Revenus ce Mois</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">4.8/5</div>
                    <div class="stat-label">Note Moyenne</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Événements Récents</h3>
                    <a href="#" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouvel Événement
                    </a>
                </div>
                <table class="table">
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
                        <tr>
                            <td>Conférence Tech 2025</td>
                            <td>15 Mars 2025</td>
                            <td>245/300</td>
                            <td><span class="badge badge-success">Publié</span></td>
                            <td>
                                <button class="btn btn-secondary btn-sm">Modifier</button>
                                <button class="btn btn-primary btn-sm">Voir</button>
                            </td>
                        </tr>
                        <tr>
                            <td>Workshop Marketing</td>
                            <td>22 Mars 2025</td>
                            <td>89/150</td>
                            <td><span class="badge badge-warning">Brouillon</span></td>
                            <td>
                                <button class="btn btn-secondary btn-sm">Modifier</button>
                                <button class="btn btn-success btn-sm">Publier</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Events Tab -->
        <div id="events" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Mes Événements</h3>
                    <button class="btn btn-primary" onclick="openModal('createEventModal')">
                        <i class="fas fa-plus"></i> Créer un Événement
                    </button>
                </div>

                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Rechercher un événement...">
                </div>

                <div class="events-grid">
                    <!-- Event Card Template (Blade Loop) -->
                    {{-- @foreach($events as $event) --}}
                    <div class="card">
                        <div style="display: flex; gap: 20px;">
                            <img src="https://via.placeholder.com/150x100" alt="Event Cover" style="border-radius: 8px;">
                            <div style="flex: 1;">
                                <h4>{{-- $event->title --}} Conférence Tech 2025</h4>
                                <p><i class="fas fa-calendar"></i> {{-- $event->start_date --}} 15 Mars 2025, 14:00</p>
                                <p><i class="fas fa-map-marker-alt"></i> {{-- $event->venue_name --}} Centre de Convention</p>
                                <p><i class="fas fa-users"></i> {{-- $event->participants_count --}} 245 participants</p>
                                <div style="margin-top: 15px;">
                                    <span class="badge badge-success">{{-- $event->status --}} Publié</span>
                                </div>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                <button class="btn btn-secondary btn-sm">
                                    <i class="fas fa-edit"></i> Modifier
                                </button>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye"></i> Voir
                                </button>
                                <button class="btn btn-success btn-sm">
                                    <i class="fas fa-users"></i> Participants
                                </button>
                                <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </div>
                        </div>
                    </div>
                    {{-- @endforeach --}}
                </div>
            </div>
        </div>

        <!-- Participants Tab -->
        <div id="participants" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Gestion des Participants</h3>
                    <select class="form-control" style="width: auto;">
                        <option>Tous les événements</option>
                        <option>Conférence Tech 2025</option>
                        <option>Workshop Marketing</option>
                    </select>
                </div>

                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Rechercher un participant...">
                </div>

                <div class="participants-list">
                    {{-- @foreach($participants as $participant) --}}
                    <div class="participant-card">
                        <div class="participant-avatar">
                            {{-- substr($participant->first_name, 0, 1) . substr($participant->last_name, 0, 1) --}} JD
                        </div>
                        <div style="flex: 1;">
                            <h5>{{-- $participant->first_name . ' ' . $participant->last_name --}} John Doe</h5>
                            <p>{{-- $participant->email --}} john.doe@email.com</p>
                            <p><i class="fas fa-ticket-alt"></i> {{-- $participant->tickets_count --}} 2 billets</p>
                        </div>
                        <div>
                            <p><strong>Événement:</strong> Conférence Tech 2025</p>
                            <p><strong>Type:</strong> VIP</p>
                            <span class="badge badge-success">Confirmé</span>
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-envelope"></i> Contact
                            </button>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-qrcode"></i> QR Code
                            </button>
                        </div>
                    </div>
                    {{-- @endforeach --}}
                </div>
            </div>
        </div>

        <!-- Tickets Tab -->
        <div id="tickets" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Gestion des Billets</h3>
                    <button class="btn btn-primary" onclick="openModal('createTicketModal')">
                        <i class="fas fa-plus"></i> Nouveau Type de Billet
                    </button>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>Événement</th>
                            <th>Type de Billet</th>
                            <th>Prix</th>
                            <th>Vendus/Disponibles</th>
                            <th>Statut</th>
                            <th>QR Code</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @foreach($tickets as $ticket) --}}
                        <tr>
                            <td>{{-- $ticket->event->title --}} Conférence Tech 2025</td>
                            <td>{{-- $ticket->name --}} Standard</td>
                            <td>{{-- $ticket->price --}} €50</td>
                            <td>{{-- $ticket->quantity_sold --}}180/{{-- $ticket->quantity_available --}}300</td>
                            <td><span class="badge badge-success">{{-- $ticket->status --}} Actif</span></td>
                            <td>
                                <div class="qr-code">
                                    QR-{{-- $ticket->id --}}001
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-secondary btn-sm">Modifier</button>
                                <button class="btn btn-primary btn-sm">Scanner</button>
                            </td>
                        </tr>
                        <tr>
                            <td>Conférence Tech 2025</td>
                            <td>VIP</td>
                            <td>€120</td>
                            <td>65/100</td>
                            <td><span class="badge badge-success">Actif</span></td>
                            <td>
                                <div class="qr-code">
                                    QR-002
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-secondary btn-sm">Modifier</button>
                                <button class="btn btn-primary btn-sm">Scanner</button>
                            </td>
                        </tr>
                        {{-- @endforeach --}}
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Analytics Tab -->
        <div id="analytics" class="tab-content">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">2,847</div>
                    <div class="stat-label">Vues Totales</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">1,247</div>
                    <div class="stat-label">Billets Vendus</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">43.8%</div>
                    <div class="stat-label">Taux de Conversion</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">€45,230</div>
                    <div class="stat-label">Revenus Total</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Performances par Événement</h3>
                </div>
                <div style="height: 300px; background: #f8f9fa; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #666;">
                    <i class="fas fa-chart-line" style="font-size: 3rem; margin-right: 20px;"></i>
                    Graphique des performances (Chart.js à intégrer)
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Create Event -->
    <div id="createEventModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('createEventModal')">&times;</span>
            <h2>Créer un Nouvel Événement</h2>
            <form>
                <div class="form-group">
                    <label class="form-label">Titre de l'événement</label>
                    <input type="text" class="form-control" name="title" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Date de début</label>
                    <input type="datetime-local" class="form-control" name="start_date" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Date de fin</label>
                    <input type="datetime-local" class="form-control" name="end_date" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Lieu</label>
                    <input type="text" class="form-control" name="venue_name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Capacité maximale</label>
                    <input type="number" class="form-control" name="max_capacity" required>
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('createEventModal')">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Créer l'Événement
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Create Ticket Type -->
    <div id="createTicketModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('createTicketModal')">&times;</span>
            <h2>Nouveau Type de Billet</h2>
            <form>
                <div class="form-group">
                    <label class="form-label">Événement</label>
                    <select class="form-control" name="event_id" required>
                        <option value="">Sélectionner un événement</option>
                        <option value="1">Conférence Tech 2025</option>
                        <option value="2">Workshop Marketing</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Nom du billet</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Prix (€)</label>
                    <input type="number" class="form-control" name="price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Quantité disponible</label>
                    <input type="number" class="form-control" name="quantity_available" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Date limite de vente</label>
                    <input type="datetime-local" class="form-control" name="sale_end_date">
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('createTicketModal')">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Créer le Billet
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Tab Management
        function showTab(evt, tabName) {
            var i, tabcontent, tablinks;

            // Hide all tab contents
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove("active");
            }

            // Remove active class from all tabs
            tablinks = document.getElementsByClassName("nav-tab");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove("active");
            }

            // Show the selected tab and mark button as active
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }

        // Modal Management
        function openModal(modalId) {
            document.getElementById(modalId).style.display = "block";
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = "none";
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            var modals = document.getElementsByClassName("modal");
            for (var i = 0; i < modals.length; i++) {
                if (event.target == modals[i]) {
                    modals[i].style.display = "none";
                }
            }
        }

        // Search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInputs = document.querySelectorAll('.search-bar input');

            searchInputs.forEach(input => {
                input.addEventListener('keyup', function() {
                    const searchTerm = this.value.toLowerCase();
                    const cards = this.closest('.card').querySelectorAll('.participant-card, .card');

                    cards.forEach(card => {
                        const text = card.textContent.toLowerCase();
                        if (text.includes(searchTerm)) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
        });

        // Form validation and submission
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');

            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    // Basic validation
                    const requiredFields = form.querySelectorAll('[required]');
                    let isValid = true;

                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            field.style.borderColor = '#dc3545';
                            isValid = false;
                        } else {
                            field.style.borderColor = '#e0e0e0';
                        }
                    });

                    if (isValid) {
                        // Simulate form submission
                        alert('Formulaire soumis avec succès!');

                        // Close modal if it's in a modal
                        const modal = form.closest('.modal');
                        if (modal) {
                            modal.style.display = 'none';
                        }

                        // Reset form
                        form.reset();
                    } else {
                        alert('Veuillez remplir tous les champs obligatoires.');
                    }
                });
            });
        });

        // Real-time stats update (simulation)
        function updateStats() {
            const statNumbers = document.querySelectorAll('.stat-number');
            statNumbers.forEach(stat => {
                // Simulate real-time updates
                const currentValue = parseInt(stat.textContent.replace(/[^\d]/g, ''));
                if (Math.random() > 0.7) { // 30% chance to update
                    const change = Math.floor(Math.random() * 10) - 5;
                    const newValue = Math.max(0, currentValue + change);
                    if (stat.textContent.includes('€')) {
                        stat.textContent = '€' + newValue.toLocaleString();
                    } else if (stat.textContent.includes('/')) {
                        stat.textContent = newValue + '/5';
                    } else {
                        stat.textContent = newValue.toLocaleString();
                    }
                }
            });
        }

        // Update stats every 30 seconds
        setInterval(updateStats, 30000);

        // QR Code Scanner Simulation
        function scanQRCode(ticketId) {
            alert(`Scanner QR Code activé pour le billet #${ticketId}`);
            // Ici vous intégreriez une vraie librairie de scan QR comme QuaggaJS
        }

        // Export functionality
        function exportParticipants() {
            // Simulation d'export CSV
            const csvContent = "data:text/csv;charset=utf-8,"
                + "Nom,Email,Événement,Type de Billet,Statut\n"
                + "John Doe,john.doe@email.com,Conférence Tech 2025,VIP,Confirmé\n"
                + "Jane Smith,jane.smith@email.com,Workshop Marketing,Standard,En attente\n";

            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "participants.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Notification system
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.innerHTML = `
                <div style="
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#ffc107'};
                    color: white;
                    padding: 15px 20px;
                    border-radius: 8px;
                    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
                    z-index: 1001;
                    animation: slideIn 0.3s ease;
                ">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    ${message}
                </div>
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 5000);
        }

        // Drag and drop for file uploads
        function setupFileUpload() {
            const dropZones = document.querySelectorAll('.file-drop-zone');

            dropZones.forEach(zone => {
                zone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    zone.style.background = 'rgba(102, 126, 234, 0.1)';
                });

                zone.addEventListener('dragleave', (e) => {
                    zone.style.background = '#f8f9fa';
                });

                zone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    zone.style.background = '#f8f9fa';

                    const files = e.dataTransfer.files;
                    handleFileUpload(files);
                });
            });
        }

        function handleFileUpload(files) {
            Array.from(files).forEach(file => {
                if (file.type.startsWith('image/')) {
                    showNotification(`Image ${file.name} uploadée avec succès!`);
                    // Ici vous ajouteriez la logique d'upload
                } else {
                    showNotification(`Type de fichier non supporté: ${file.name}`, 'error');
                }
            });
        }

        // Advanced filtering
        function setupAdvancedFilters() {
            const filterButtons = document.querySelectorAll('.filter-btn');

            filterButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const filterType = this.dataset.filter;
                    const filterValue = this.dataset.value;

                    // Remove active class from all filter buttons
                    filterButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    applyFilter(filterType, filterValue);
                });
            });
        }

        function applyFilter(type, value) {
            const items = document.querySelectorAll('.filterable-item');

            items.forEach(item => {
                const itemValue = item.dataset[type];

                if (value === 'all' || itemValue === value) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // Initialize everything when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            setupFileUpload();
            setupAdvancedFilters();

            // Add some interactive enhancements
            addHoverEffects();
            setupKeyboardShortcuts();
            initializeTooltips();
        });

        function addHoverEffects() {
            const cards = document.querySelectorAll('.card');

            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                    this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = '0 4px 20px rgba(0,0,0,0.08)';
                });
            });
        }

        function setupKeyboardShortcuts() {
            document.addEventListener('keydown', function(e) {
                // Ctrl + N pour nouveau événement
                if (e.ctrlKey && e.key === 'n') {
                    e.preventDefault();
                    openModal('createEventModal');
                }

                // Ctrl + T pour nouveau type de billet
                if (e.ctrlKey && e.key === 't') {
                    e.preventDefault();
                    openModal('createTicketModal');
                }

                // Échap pour fermer les modales
                if (e.key === 'Escape') {
                    const modals = document.querySelectorAll('.modal');
                    modals.forEach(modal => {
                        if (modal.style.display === 'block') {
                            modal.style.display = 'none';
                        }
                    });
                }
            });
        }

        function initializeTooltips() {
            const tooltipElements = document.querySelectorAll('[data-tooltip]');

            tooltipElements.forEach(element => {
                element.addEventListener('mouseenter', function(e) {
                    const tooltip = document.createElement('div');
                    tooltip.className = 'tooltip';
                    tooltip.innerHTML = this.dataset.tooltip;
                    tooltip.style.cssText = `
                        position: absolute;
                        background: #333;
                        color: white;
                        padding: 8px 12px;
                        border-radius: 6px;
                        font-size: 14px;
                        z-index: 1000;
                        white-space: nowrap;
                        pointer-events: none;
                    `;

                    document.body.appendChild(tooltip);

                    const rect = this.getBoundingClientRect();
                    tooltip.style.left = rect.left + 'px';
                    tooltip.style.top = (rect.top - tooltip.offsetHeight - 10) + 'px';

                    this.addEventListener('mouseleave', function() {
                        tooltip.remove();
                    }, { once: true });
                });
            });
        }

        // Data persistence simulation (using sessionStorage)
        function saveFormData(formId) {
            const form = document.getElementById(formId);
            const formData = new FormData(form);
            const data = {};

            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }

            sessionStorage.setItem(formId + '_data', JSON.stringify(data));
        }

        function loadFormData(formId) {
            const savedData = sessionStorage.getItem(formId + '_data');

            if (savedData) {
                const data = JSON.parse(savedData);
                const form = document.getElementById(formId);

                Object.keys(data).forEach(key => {
                    const field = form.querySelector(`[name="${key}"]`);
                    if (field) {
                        field.value = data[key];
                    }
                });
            }
        }

        // Print functionality
        function printTickets() {
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Billets - Event World</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .ticket {
                            border: 2px dashed #333;
                            padding: 20px;
                            margin: 20px 0;
                            page-break-after: always;
                        }
                        .qr-placeholder {
                            width: 100px;
                            height: 100px;
                            border: 1px solid #ccc;
                            display: inline-block;
                            text-align: center;
                            line-height: 100px;
                        }
                    </style>
                </head>
                <body>
                    <div class="ticket">
                        <h2>Conférence Tech 2025</h2>
                        <p><strong>Participant:</strong> John Doe</p>
                        <p><strong>Type:</strong> VIP</p>
                        <p><strong>Date:</strong> 15 Mars 2025, 14:00</p>
                        <p><strong>Lieu:</strong> Centre de Convention</p>
                        <div class="qr-placeholder">QR CODE</div>
                    </div>
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }

        // Analytics helper functions
        function generateReport() {
            const reportData = {
                totalEvents: 12,
                totalParticipants: 1247,
                totalRevenue: 15890,
                averageRating: 4.8,
                topEvents: [
                    { name: "Conférence Tech 2025", participants: 245 },
                    { name: "Workshop Marketing", participants: 89 }
                ]
            };

            // Simulation de génération de rapport
            showNotification('Rapport généré avec succès!');
            console.log('Données du rapport:', reportData);
        }

        // Event calendar integration
        function addToCalendar(eventData) {
            const startDate = new Date(eventData.startDate);
            const endDate = new Date(eventData.endDate);

            const calendarUrl = `https://calendar.google.com/calendar/render?action=TEMPLATE&text=${encodeURIComponent(eventData.title)}&dates=${startDate.toISOString().replace(/[-:]/g, '').split('.')[0]}Z/${endDate.toISOString().replace(/[-:]/g, '').split('.')[0]}Z&details=${encodeURIComponent(eventData.description)}&location=${encodeURIComponent(eventData.location)}`;

            window.open(calendarUrl, '_blank');
        }

        // Live chat simulation
        function initializeLiveChat() {
            // Simulation d'un système de chat en temps réel
            const chatWidget = document.createElement('div');
            chatWidget.innerHTML = `
                <div style="
                    position: fixed;
                    bottom: 20px;
                    right: 20px;
                    width: 60px;
                    height: 60px;
                    background: linear-gradient(135deg, #667eea, #764ba2);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    cursor: pointer;
                    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
                    z-index: 1000;
                " onclick="toggleChat()">
                    <i class="fas fa-comments"></i>
                </div>
            `;

            document.body.appendChild(chatWidget);
        }

        function toggleChat() {
            alert('Chat en direct activé! (Fonctionnalité à implémenter)');
        }

        // Initialize live chat
        setTimeout(initializeLiveChat, 2000);
    </script>

    <style>
        /* Additional responsive styles */
        @media (max-width: 480px) {
            .participant-card {
                flex-direction: column;
                text-align: center;
            }

            .modal-content {
                margin: 10% auto;
                width: 95%;
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-number {
                font-size: 1.8rem;
            }
        }

        /* Print styles */
        @media print {
            .nav-tabs,
            .btn,
            .modal {
                display: none !important;
            }

            .container {
                max-width: none;
                margin: 0;
                padding: 0;
            }

            .card {
                break-inside: avoid;
                box-shadow: none;
                border: 1px solid #ccc;
            }
        }

        /* Animation keyframes */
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

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
        }

        /* Loading states */
        .loading {
            position: relative;
            pointer-events: none;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Enhanced form styles */
        .form-control:invalid {
            border-color: #dc3545;
        }

        .form-control:valid {
            border-color: #28a745;
        }

        .form-group.has-error .form-control {
            border-color: #dc3545;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
        }

        .form-group.has-success .form-control {
            border-color: #28a745;
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
        }

        /* Accessibility improvements */
        .btn:focus,
        .form-control:focus,
        .nav-tab:focus {
            outline: 2px solid #667eea;
            outline-offset: 2px;
        }

        /* High contrast mode */
        @media (prefers-contrast: high) {
            .card {
                border: 2px solid #000;
            }

            .btn {
                border: 2px solid #000;
            }
        }

        /* Reduced motion */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</body>
</html>
