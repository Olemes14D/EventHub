@vite('resources/js/admin.js')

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
                        @forelse($recentUsers as $user)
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
                            <td>{{ $user->created_at ? $user->created_at->format('d/m/Y') : 'N/A' }}</td>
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

</body>
</html>
