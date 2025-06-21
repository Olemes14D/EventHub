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
                    <span>Admin: {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                </div>
            </div>

            <!-- Dashboard Overview -->
            <div class="content-section active" id="dashboard">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value" id="total-users">{{ number_format($totalUsers) }}</div>
                        <div class="stat-label">Utilisateurs Total</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="active-events">{{ number_format($activeEvents) }}</div>
                        <div class="stat-label">Événements Actifs</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="pending-kyc">{{ $pendingKyc }}</div>
                        <div class="stat-label">KYC En Attente</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="monthly-revenue">€{{ number_format($monthlyRevenue, 2) }}</div>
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
                    <form method="GET" action="{{ route('admin.dashboard') }}" id="user-filters">
                        <input type="hidden" name="section" value="users">
                        <input type="text" class="search-bar" placeholder="Rechercher un utilisateur..."
                               name="user_search" value="{{ request('user_search') }}" id="user-search">
                        <select class="filter-select" name="user_role" id="user-role-filter">
                            <option value="">Tous les rôles</option>
                            <option value="participant" {{ request('user_role') == 'participant' ? 'selected' : '' }}>Participant</option>
                            <option value="organizer" {{ request('user_role') == 'organizer' ? 'selected' : '' }}>Organisateur</option>
                            <option value="admin" {{ request('user_role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        <select class="filter-select" name="user_status" id="user-status-filter">
                            <option value="">Tous les statuts</option>
                            <option value="active" {{ request('user_status') == 'active' ? 'selected' : '' }}>Actif</option>
                            <option value="inactive" {{ request('user_status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                            <option value="suspended" {{ request('user_status') == 'suspended' ? 'selected' : '' }}>Suspendu</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Filtrer</button>
                    </form>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Photo</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Inscription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="users-table-body">
                        @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>
                                @if($user->profile_picture)
                                    <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="Photo"
                                         style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                @else
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #333; display: flex; align-items: center; justify-content: center; color: white; font-size: 14px;">
                                        {{ strtoupper(substr($user->first_name, 0, 1)) }}{{ strtoupper(substr($user->last_name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? 'N/A' }}</td>
                            <td>
                                <span class="badge badge-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'organizer' ? 'warning' : 'info') }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $user->status == 'active' ? 'success' : ($user->status == 'suspended' ? 'danger' : 'secondary') }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-sm btn-info" onclick="viewUser({{ $user->id }})" title="Voir">👁️</button>
                                    <button class="btn btn-sm btn-warning" onclick="editUser({{ $user->id }})" title="Modifier">✏️</button>
                                    @if($user->status == 'active')
                                        <form method="POST" action="{{ route('admin.users.suspend', $user->id) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Suspendre cet utilisateur ?')" title="Suspendre">🚫</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.activate', $user->id) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Activer cet utilisateur ?')" title="Activer">✅</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" style="text-align: center; color: rgba(255,255,255,0.6);">Aucun utilisateur trouvé</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="pagination-wrapper">
                    {{ $users->links() }}
                </div>
            </div>

            <!-- Validation KYC -->
            <div class="content-section" id="kyc">
                <div class="section-title">
                    🔍 Validation KYC
                </div>

                <div class="filters">
                    <form method="GET" action="{{ route('admin.dashboard') }}" id="kyc-filters">
                        <input type="hidden" name="section" value="kyc">
                        <select class="filter-select" name="kyc_status" id="kyc-status-filter">
                            <option value="">Tous les statuts</option>
                            <option value="pending" {{ request('kyc_status') == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="approved" {{ request('kyc_status') == 'approved' ? 'selected' : '' }}>Approuvé</option>
                            <option value="rejected" {{ request('kyc_status') == 'rejected' ? 'selected' : '' }}>Rejeté</option>
                        </select>
                        <select class="filter-select" name="kyc_type" id="kyc-type-filter">
                            <option value="">Tous les types</option>
                            <option value="individual" {{ request('kyc_type') == 'individual' ? 'selected' : '' }}>Particulier</option>
                            <option value="business" {{ request('kyc_type') == 'business' ? 'selected' : '' }}>Entreprise</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Filtrer</button>
                    </form>
                </div>

                <div id="kyc-requests">
                    @forelse($kycRequests as $kyc)
                    <div class="kyc-card" data-kyc-id="{{ $kyc->id }}">
                        <div class="kyc-header">
                            <div class="kyc-user-info">
                                <h4>{{ $kyc->user->first_name }} {{ $kyc->user->last_name }}</h4>
                                <p>{{ $kyc->user->email }}</p>
                                <span class="badge badge-{{ $kyc->type == 'business' ? 'warning' : 'info' }}">
                                    {{ $kyc->type == 'business' ? 'Entreprise' : 'Particulier' }}
                                </span>
                            </div>
                            <div class="kyc-status">
                                <span class="badge badge-{{ $kyc->status == 'pending' ? 'warning' : ($kyc->status == 'approved' ? 'success' : 'danger') }}">
                                    {{ ucfirst($kyc->status) }}
                                </span>
                                <p style="font-size: 12px; margin-top: 5px;">
                                    Soumis le {{ $kyc->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>

                        @if($kyc->type == 'business' && $kyc->business_name)
                        <div class="kyc-business-info">
                            <p><strong>Entreprise:</strong> {{ $kyc->business_name }}</p>
                            @if($kyc->business_address)
                            <p><strong>Adresse:</strong> {{ $kyc->business_address }}</p>
                            @endif
                        </div>
                        @endif

                        <div class="kyc-actions">
                            <button class="btn btn-info" onclick="viewKYCDetails({{ $kyc->id }})">Voir Détails</button>
                            @if($kyc->status == 'pending')
                            <button class="btn btn-success" onclick="approveKYC({{ $kyc->id }})">Approuver</button>
                            <button class="btn btn-danger" onclick="rejectKYC({{ $kyc->id }})">Rejeter</button>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p style="color: rgba(255,255,255,0.6); text-align: center;">Aucune demande KYC trouvée</p>
                    @endforelse
                </div>

                <!-- Pagination KYC -->
                <div class="pagination-wrapper">
                    {{ $kycRequests->links() }}
                </div>
            </div>

            <!-- Modération Événements -->
            <div class="content-section" id="events">
                <div class="section-title">
                    🎉 Modération des Événements
                </div>

                <div class="filters">
                    <form method="GET" action="{{ route('admin.dashboard') }}" id="event-filters">
                        <input type="hidden" name="section" value="events">
                        <input type="text" class="search-bar" placeholder="Rechercher un événement..."
                               name="event_search" value="{{ request('event_search') }}" id="event-search">
                        <select class="filter-select" name="event_status" id="event-status-filter">
                            <option value="">Tous les statuts</option>
                            <option value="draft" {{ request('event_status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
                            <option value="published" {{ request('event_status') == 'published' ? 'selected' : '' }}>Publié</option>
                            <option value="cancelled" {{ request('event_status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                            <option value="completed" {{ request('event_status') == 'completed' ? 'selected' : '' }}>Terminé</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Filtrer</button>
                    </form>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Titre</th>
                            <th>Organisateur</th>
                            <th>Catégorie</th>
                            <th>Date Début</th>
                            <th>Date Fin</th>
                            <th>Statut</th>
                            <th>Participants</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="events-table-body">
                        @forelse($events as $event)
                        <tr>
                            <td>{{ $event->id }}</td>
                            <td>
                                @if($event->cover_image)
                                    <img src="{{ asset('storage/' . $event->cover_image) }}" alt="Cover"
                                         style="width: 60px; height: 40px; border-radius: 5px; object-fit: cover;">
                                @else
                                    <div style="width: 60px; height: 40px; border-radius: 5px; background: #333; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px;">
                                        🎉
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <strong>{{ Str::limit($event->title, 30) }}</strong>
                                    @if($event->featured)
                                        <span class="badge badge-gold" style="font-size: 10px;">⭐ Featured</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $event->organizer->first_name }} {{ $event->organizer->last_name }}</td>
                            <td>
                                @if($event->category)
                                    <span class="badge" style="background-color: {{ $event->category->color ?? '#666' }}">
                                        {{ $event->category->name }}
                                    </span>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ $event->start_date->format('d/m/Y H:i') }}</td>
                            <td>{{ $event->end_date->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge badge-{{ $event->status == 'published' ? 'success' : ($event->status == 'cancelled' ? 'danger' : ($event->status == 'completed' ? 'info' : 'warning')) }}">
                                    {{ ucfirst($event->status) }}
                                </span>
                            </td>
                            <td>{{ $event->tickets_count ?? 0 }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-sm btn-info" onclick="viewEvent({{ $event->id }})" title="Voir">👁️</button>
                                    <button class="btn btn-sm btn-warning" onclick="editEvent({{ $event->id }})" title="Modifier">✏️</button>
                                    @if($event->status == 'published')
                                        <form method="POST" action="{{ route('admin.events.cancel', $event->id) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Annuler cet événement ?')" title="Annuler">❌</button>
                                        </form>
                                    @endif
                                    @if($event->status == 'draft')
                                        <form method="POST" action="{{ route('admin.events.publish', $event->id) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Publier cet événement ?')" title="Publier">✅</button>
                                        </form>
                                    @endif
                                    <button class="btn btn-sm {{ $event->featured ? 'btn-warning' : 'btn-secondary' }}"
                                            onclick="toggleFeatured({{ $event->id }})" title="{{ $event->featured ? 'Retirer des favoris' : 'Mettre en favori' }}">
                                        {{ $event->featured ? '⭐' : '☆' }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" style="text-align: center; color: rgba(255,255,255,0.6);">Aucun événement trouvé</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination Events -->
                <div class="pagination-wrapper">
                    {{ $events->links() }}
                </div>
            </div>

            <!-- Gestion des Commandes -->
            <div class="content-section" id="orders">
                <div class="section-title">🎫 Gestion des Commandes</div>

                <div class="filters">
                    <form method="GET" action="{{ route('admin.dashboard') }}" id="order-filters">
                        <input type="hidden" name="section" value="orders">
                        <select class="filter-select" name="order_status" id="order-status-filter">
                            <option value="">Tous les statuts</option>
                            <option value="pending" {{ request('order_status') == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="completed" {{ request('order_status') == 'completed' ? 'selected' : '' }}>Complétée</option>
                            <option value="failed" {{ request('order_status') == 'failed' ? 'selected' : '' }}>Échouée</option>
                            <option value="refunded" {{ request('order_status') == 'refunded' ? 'selected' : '' }}>Remboursée</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Filtrer</button>
                    </form>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>N° Commande</th>
                            <th>Utilisateur</th>
                            <th>Événement</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->user->first_name }} {{ $order->user->last_name }}</td>
                            <td>{{ Str::limit($order->event->title, 30) }}</td>
                            <td>{{ number_format($order->total_amount, 2) }} {{ $order->currency }}</td>
                            <td>
                                <span class="badge badge-{{ $order->status == 'completed' ? 'success' : ($order->status == 'failed' ? 'danger' : ($order->status == 'refunded' ? 'info' : 'warning')) }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-sm btn-info" onclick="viewOrder({{ $order->id }})" title="Voir">👁️</button>
                                    @if($order->status == 'completed')
                                        <button class="btn btn-sm btn-warning" onclick="refundOrder({{ $order->id }})" title="Rembourser">💰</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: rgba(255,255,255,0.6);">Aucune commande trouvée</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="pagination-wrapper">
                    {{ $orders->links() }}
                </div>
            </div>

            <!-- Signalements -->
            <div class="content-section" id="reports">
                <div class="section-title">⚠️ Signalements</div>

                <div class="filters">
                    <form method="GET" action="{{ route('admin.dashboard') }}" id="report-filters">
                        <input type="hidden" name="section" value="reports">
                        <select class="filter-select" name="report_status" id="report-status-filter">
                            <option value="">Tous les statuts</option>
                            <option value="pending" {{ request('report_status') == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="reviewed" {{ request('report_status') == 'reviewed' ? 'selected' : '' }}>Examiné</option>
                            <option value="resolved" {{ request('report_status') == 'resolved' ? 'selected' : '' }}>Résolu</option>
                        </select>
                        <select class="filter-select" name="report_type" id="report-type-filter">
                            <option value="">Tous les types</option>
                            <option value="event" {{ request('report_type') == 'event' ? 'selected' : '' }}>Événement</option>
                            <option value="user" {{ request('report_type') == 'user' ? 'selected' : '' }}>Utilisateur</option>
                            <option value="message" {{ request('report_type') == 'message' ? 'selected' : '' }}>Message</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Filtrer</button>
                    </form>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Rapporteur</th>
                            <th>Type</th>
                            <th>Raison</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $report)
                        <tr>
                            <td>{{ $report->id }}</td>
                            <td>{{ $report->reporter->first_name }} {{ $report->reporter->last_name }}</td>
                            <td>
                                <span class="badge badge-info">{{ ucfirst($report->reported_type) }}</span>
                            </td>
                            <td>{{ Str::limit($report->reason, 30) }}</td>
                            <td>
                                <span class="badge badge-{{ $report->status == 'resolved' ? 'success' : ($report->status == 'reviewed' ? 'info' : 'warning') }}">
                                    {{ ucfirst($report->status) }}
                                </span>
                            </td>
                            <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-sm btn-info" onclick="viewReport({{ $report->id }})" title="Voir">👁️</button>
                                    @if($report->status == 'pending')
                                        <button class="btn btn-sm btn-warning" onclick="reviewReport({{ $report->id }})" title="Examiner">🔍</button>
                                    @endif
                                    @if($report->status != 'resolved')
                                        <button class="btn btn-sm btn-success" onclick="resolveReport({{ $report->id }})" title="Résoudre">✅</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: rgba(255,255,255,0.6);">Aucun signalement trouvé</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="pagination-wrapper">
                    {{ $reports->links() }}
                </div>
            </div>

            <!-- Analytiques -->
            <div class="content-section" id="analytics">
                <div class="section-title">📈 Analytiques Avancées</div>

                <div class="analytics-grid">
                    <div class="analytics-card">
                        <h4>Événements les plus populaires</h4>
                        <div class="chart-container">
                            <canvas id="popularEventsChart" width="400" height="200"></canvas>
                        </div>
                    </div>

                    <div class="analytics-card">
                        <h4>Revenus par mois</h4>
                        <div class="chart-container">
                            <canvas id="monthlyRevenueChart" width="400" height="200"></canvas>
                        </div>
                    </div>

                    <div class="analytics-card">
                        <h4>Utilisateurs actifs</h4>
                        <div class="chart-container">
                            <canvas id="activeUsersChart" width="400" height="200"></canvas>
                        </div>
                    </div>

                    <div class="analytics-card">
                        <h4>Top Organisateurs</h4>
                        <div class="top-organizers">
                            @foreach($topOrganizers as $organizer)
                            <div class="organizer-item">
                                <span>{{ $organizer->first_name }} {{ $organizer->last_name }}</span>
                                <span class="badge badge-info">{{ $organizer->events_count }} événements</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Configuration -->
            <div class="content-section" id="settings">
                <div class="section-title">⚙️ Configuration Système</div>

                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf
                    <div class="settings-grid">
                        <div class="setting-group">
                            <h4>Paramètres généraux</h4>
                            <div class="form-group">
                                <label>Nom de l'application</label>
                                <input type="text" name="app_name" value="{{ $settings['app_name'] ?? 'EventAdmin' }}" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Email de contact</label>
                                <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Devise par défaut</label>
                                <select name="default_currency" class="form-control">
                                    <option value="EUR" {{ ($settings['default_currency'] ?? 'EUR') == 'EUR' ? 'selected' : '' }}>EUR</option>
                                    <option value="USD" {{ ($settings['default_currency'] ?? 'EUR') == 'USD' ? 'selected' : '' }}>USD</option>
                                    <option value="XOF" {{ ($settings['default_currency'] ?? 'EUR') == 'XOF' ? 'selected' : '' }}>XOF</option>
                                </select>
                            </div>
                        </div>

                        <div class="setting-group">
                            <h4>Paramètres d'événements</h4>
                            <div class="form-group">
                                <label>Capacité maximale par défaut</label>
                                <input type="number" name="default_max_capacity" value="{{ $settings['default_max_capacity'] ?? 100 }}" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Délai d'inscription par défaut (jours)</label>
                                <input type="number" name="default_registration_deadline" value="{{ $settings['default_registration_deadline'] ?? 1 }}" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Approbation automatique des événements</label>
                                <select name="auto_approve_events" class="form-control">
                                    <option value="1" {{ ($settings['auto_approve_events'] ?? 0) == 1 ? 'selected' : '' }}>Activé</option>
                                    <option value="0" {{ ($settings['auto_approve_events'] ?? 0) == 0 ? 'selected' : '' }}>Désactivé</option>
                                </select>
                            </div>
                        </div>

                        <div class="setting-group">
                            <h4>Paramètres de paiement</h4>
                            <div class="form-group">
                                <label>Commission par transaction (%)</label>
                                <input type="number" step="0.01" name="commission_rate" value="{{ $settings['commission_rate'] ?? 5.00 }}" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Délai de remboursement (jours)</label>
                                <input type="number" name="refund_deadline" value="{{ $settings['refund_deadline'] ?? 7 }}" class="form-control">
                            </div>
                        </div>

                        <div class="setting-group">
                            <h4>Paramètres de notifications</h4>
                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="email_notifications" value="1" {{ ($settings['email_notifications'] ?? 1) ? 'checked' : '' }}>
                                    Notifications par email
                                </label>
                            </div>
                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="sms_notifications" value="1" {{ ($settings['sms_notifications'] ?? 0) ? 'checked' : '' }}>
                                    Notifications par SMS
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Enregistrer les paramètres</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- Modal Détails Utilisateur -->
    <div id="userModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Détails de l'utilisateur</h2>
            <div id="userDetails"></div>
        </div>
    </div>

    <!-- Modal Détails KYC -->
    <div id="kycModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Détails KYC</h2>
            <div id="kycDetails"></div>
        </div>
    </div>

    <!-- Modal Détails Événement -->
    <div id="eventModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Détails de l'événement</h2>
            <div id="eventDetails"></div>
        </div>
    </div>

    <!-- Modal Détails Commande -->
    <div id="orderModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Détails de la commande</h2>
            <div id="orderDetails"></div>
        </div>
    </div>

    <!-- Modal Détails Signalement -->
    <div id="reportModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Détails du signalement</h2>
            <div id="reportDetails"></div>
        </div>
    </div>
<script>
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
        });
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
</body>
</html>
