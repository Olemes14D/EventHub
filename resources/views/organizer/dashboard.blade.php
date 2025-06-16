<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Organisateur - Event World</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%, #f88d00);
            min-height: 100vh;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            padding: 2rem 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .logo {
            text-align: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 2rem;
            padding: 0 1rem;
        }

        .nav-menu {
            list-style: none;
        }

        .nav-item {
            margin: 0.5rem 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: #ffd700;
        }

        .nav-link i {
            margin-right: 0.75rem;
            width: 20px;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 2rem;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            padding: 1.5rem 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #333;
            font-size: 2rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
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
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card .icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .stat-card h3 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .stat-card p {
            color: #666;
            font-size: 1rem;
        }

        .events { color: #667eea; }
        .tickets { color: #26de81; }
        .revenue { color: #ffc048; }
        .participants { color: #fd79a8; }

        /* Content Sections */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        .section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        .section h2 {
            color: #333;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        /* Events Table */
        .events-table {
            width: 100%;
            border-collapse: collapse;
        }

        .events-table th,
        .events-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .events-table th {
            background: #f8f9fa;
            color: #333;
            font-weight: 600;
        }

        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-published { background: #d4edda; color: #155724; }
        .status-draft { background: #f8d7da; color: #721c24; }
        .status-completed { background: #d1ecf1; color: #0c5460; }
        .status-cancelled { background: #ffeeba; color: #856404; }

        /* Quick Actions */
        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .action-btn {
            padding: 1rem;
            border: none;
            border-radius: 10px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: center; /* Center content in button */
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Recent Activity */
        .activity-item {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1rem;
            flex-shrink: 0; /* Prevent icon from shrinking */
        }

        .activity-content {
            flex: 1;
        }

        .activity-time {
            color: #666;
            font-size: 0.8rem;
        }

        /* Chart Container */
        .chart-container {
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            border-radius: 10px;
            color: #666;
            flex-direction: column;
        }

        /* Notifications */
        .notification-item {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .notification-item small {
            font-size: 0.9em;
            color: #555;
        }


        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }

            .sidebar .nav-link span {
                display: none;
            }

            .main-content {
                margin-left: 70px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); /* Adjusted for smaller screens */
            }

            .header h1 {
                font-size: 1.5rem;
            }
            .user-info {
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <nav class="sidebar">
            <div class="logo">
                <i class="fas fa-calendar-alt"></i> Event World
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="{{ $event ? route('organizer.tickets.manage', ['event' => $event->id]) : '#' }}"
                        class="nav-link {{ Request::routeIs('organizer.dashboard') ? 'active' : '' }}"
                        {{ !$event ? 'onclick="alert(\'Aucun événement disponible\'); return false;"' : '' }}>
                        <i class="fas fa-chart-pie"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('organizer.events.create') }}" class="nav-link {{ Request::routeIs('organizer.events.create') ? 'active' : '' }}">
                        <i class="fas fa-calendar-plus"></i>
                        <span>Créer Événement</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('organizer.events.index') }}" class="nav-link {{ Request::routeIs('organizer.events.index') ? 'active' : '' }}">
                        <i class="fas fa-calendar"></i>
                        <span>Mes Événements</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('organizer.tickets.manage') }}" class="nav-link {{ Request::routeIs('organizer.tickets.manage') ? 'active' : '' }}">
                        <i class="fas fa-ticket-alt"></i>
                        <span>Gestion Billets</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('organizer.participants.index') }}" class="nav-link {{ Request::routeIs('organizer.participants.index') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Participants</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('organizer.statistics.index') }}" class="nav-link {{ Request::routeIs('organizer.statistics.index') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span>Statistiques</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('organizer.messages.index') }}" class="nav-link {{ Request::routeIs('organizer.messages.index') ? 'active' : '' }}">
                        <i class="fas fa-envelope"></i>
                        <span>Messages</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('organizer.livestreaming.index') }}" class="nav-link {{ Request::routeIs('organizer.livestreaming.index') ? 'active' : '' }}">
                        <i class="fas fa-video"></i>
                        <span>Livestreaming</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('organizer.team.manage') }}" class="nav-link {{ Request::routeIs('organizer.team.manage') ? 'active' : '' }}">
                        <i class="fas fa-user-friends"></i>
                        <span>Équipe</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('organizer.settings.index') }}" class="nav-link {{ Request::routeIs('organizer.settings.index') ? 'active' : '' }}">
                        <i class="fas fa-cogs"></i>
                        <span>Paramètres</span>
                    </a>
                </li>
            </ul>
        </nav>

        <main class="main-content">
            <header class="header">
                <h1>Dashboard Organisateur</h1>
                <div class="user-info">
                    <div>
                        {{-- Assuming Auth::user() is available and contains organizer's details --}}
                        <div style="font-weight: bold; color: #333;">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</div>
                        <div style="color: #666; font-size: 0.9rem;">Organisateur</div>
                    </div>
                    <div class="user-avatar">{{ substr(Auth::user()->first_name, 0, 1) }}{{ substr(Auth::user()->last_name, 0, 1) }}</div>
                </div>
            </header>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon events">
                        <i class="fas fa-calendar"></i>
                    </div>
                    {{-- Replace with dynamic data from your controller --}}
                    <h3>{{ $activeEventsCount ?? '0' }}</h3>
                    <p>Événements Actifs</p>
                </div>
                <div class="stat-card">
                    <div class="icon tickets">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    {{-- Replace with dynamic data from your controller --}}
                    <h3>{{ number_format($ticketsSold ?? 0) }}</h3>
                    <p>Billets Vendus</p>
                </div>
                <div class="stat-card">
                    <div class="icon revenue">
                        <i class="fas fa-euro-sign"></i>
                    </div>
                    {{-- Replace with dynamic data from your controller --}}
                    <h3>{{ number_format($totalRevenue ?? 0, 0, ',', ' ') }}€</h3>
                    <p>Revenus Totaux</p>
                </div>
                <div class="stat-card">
                    <div class="icon participants">
                        <i class="fas fa-users"></i>
                    </div>
                    {{-- Replace with dynamic data from your controller --}}
                    <h3>{{ number_format($totalParticipants ?? 0) }}</h3>
                    <p>Participants</p>
                </div>
            </div>

            <div class="content-grid">
                <div class="left-column">
                    <section class="section">
                        <h2><i class="fas fa-calendar"></i> Événements Récents</h2>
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
                                {{-- Loop through events data from your controller --}}
                                @forelse($recentEvents as $event)
                                    <tr>
                                        <td>
                                            <strong>{{ $event->title }}</strong><br>
                                            <small>{{ $event->category->name ?? 'N/A' }} • {{ $event->venue_city ?? 'Virtuel' }}</small>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($event->start_date)->translatedFormat('d M Y') }}</td>
                                        {{-- Calculate participants based on tickets table --}}
                                        <td>{{ $event->tickets->unique('user_id')->count() }}/{{ $event->max_capacity ?? '∞' }}</td>
                                        <td>
                                            @php
                                                $statusClass = '';
                                                switch($event->status) {
                                                    case 'published': $statusClass = 'status-published'; break;
                                                    case 'draft': $statusClass = 'status-draft'; break;
                                                    case 'completed': $statusClass = 'status-completed'; break;
                                                    case 'cancelled': $statusClass = 'status-cancelled'; break;
                                                    default: $statusClass = '';
                                                }
                                            @endphp
                                            <span class="status-badge {{ $statusClass }}">{{ ucfirst($event->status) }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('organizer.events.edit', $event->id) }}" style="cursor: pointer; margin-right: 10px; color: #667eea;" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('organizer.events.show', $event->id) }}" style="cursor: pointer; color: #26de81;" title="Voir Détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">Aucun événement récent trouvé.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </section>

                    <section class="section">
                        <h2><i class="fas fa-chart-line"></i> Ventes de Billets (30 derniers jours)</h2>
                        <div class="chart-container">
                            <canvas id="salesChart"></canvas> {{-- Placeholder for Chart.js --}}
                            {{-- <i class="fas fa-chart-area" style="font-size: 3rem; margin-right: 1rem;"></i>
                            <span>Graphique des ventes - À intégrer avec Chart.js</span> --}}
                        </div>
                    </section>
                </div>

                <div class="right-column">
                    <section class="section">
                        <h2><i class="fas fa-bolt"></i> Actions Rapides</h2>
                        <div class="quick-actions">
                            <a href="{{ route('organizer.events.create') }}" class="action-btn">
                                <i class="fas fa-plus"></i>
                                <span>Créer un Événement</span>
                            </a>
                            <a href="{{ route('organizer.tickets.manage') }}" class="action-btn">
                                <i class="fas fa-ticket-alt"></i>
                                <span>Gérer les Billets</span>
                            </a>
                            <a href="{{ route('organizer.messages.create') }}" class="action-btn">
                                <i class="fas fa-envelope"></i>
                                <span>Envoyer un Message</span>
                            </a>
                            <a href="{{ route('organizer.statistics.index') }}" class="action-btn">
                                <i class="fas fa-chart-bar"></i>
                                <span>Voir Statistiques</span>
                            </a>
                        </div>
                    </section>

                    <section class="section">
                        <h2><i class="fas fa-clock"></i> Activité Récente</h2>
                        <div class="activity-list">
                            {{-- Loop through recent activity data from your controller (e.g., from notifications or a dedicated activity log) --}}
                            @forelse($recentActivities as $activity)
                                <div class="activity-item">
                                    <div class="activity-icon" style="background: {{ $activity->icon_bg_color ?? '#e0e0e0' }}; color: {{ $activity->icon_color ?? '#333' }};">
                                        <i class="{{ $activity->icon_class ?? 'fas fa-info-circle' }}"></i>
                                    </div>
                                    <div class="activity-content">
                                        <div>{{ $activity->message }}</div>
                                        <div class="activity-time">{{ $activity->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                            @empty
                                <div style="padding: 1rem; color: #666;">Aucune activité récente.</div>
                            @endforelse
                        </div>
                    </section>

                    <section class="section">
                        <h2><i class="fas fa-bell"></i> Notifications</h2>
                        {{-- Loop through notifications data from your controller --}}
                        @forelse($notifications as $notification)
                            <div class="notification-item" style="background: {{ $notification->type_color ?? '#e0e0e0' }};">
                                <strong>{{ $notification->title }}</strong><br>
                                <small>{{ $notification->message }}</small>
                            </div>
                        @empty
                            <div style="padding: 1rem; color: #666;">Aucune notification.</div>
                        @endforelse
                    </section>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Navigation active state - Laravel Blade can handle this better with Request::routeIs
        // document.querySelectorAll('.nav-link').forEach(link => {
        //     link.addEventListener('click', function(e) {
        //         e.preventDefault(); // Prevent default if using JS for navigation, remove if using real href
        //         document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
        //         this.classList.add('active');
        //     });
        // });

        // Stats animation on load
        window.addEventListener('load', function() {
            const statNumbers = document.querySelectorAll('.stat-card h3');
            statNumbers.forEach(stat => {
                const finalNumber = parseFloat(stat.textContent.replace(/[^\d.,]/g, '').replace(',', '.')); // Handle comma for decimals
                let currentNumber = 0;
                const increment = finalNumber / 50;

                const timer = setInterval(() => {
                    currentNumber += increment;
                    if (currentNumber >= finalNumber) {
                        currentNumber = finalNumber;
                        clearInterval(timer);
                    }

                    if (stat.textContent.includes('€')) {
                        stat.textContent = Math.floor(currentNumber).toLocaleString('fr-FR') + '€'; // Format for French locale
                    } else {
                        stat.textContent = Math.floor(currentNumber).toLocaleString('fr-FR');
                    }
                }, 20);
            });
        });

        // Chart.js integration for Ticket Sales
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesChart');
            if (ctx) {
                // Fetch data for the chart from a Laravel endpoint
                // Example: fetch('/api/organizer/sales-data')
                // This data would come from your Laravel controller/API route
                const salesData = {!! json_encode($salesChartData ?? ['labels' => [], 'data' => []]) !!}; // Example: ['labels' => ['Jour 1', 'Jour 2'], 'data' => [10, 20]]

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: salesData.labels, // e.g., ['2025-05-15', '2025-05-16', ...]
                        datasets: [{
                            label: 'Billets Vendus',
                            data: salesData.data, // e.g., [15, 20, 12, ...]
                            borderColor: '#667eea',
                            backgroundColor: 'rgba(102, 126, 234, 0.2)',
                            tension: 0.3,
                            fill: true,
                            pointRadius: 3,
                            pointBackgroundColor: '#667eea'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Date'
                                }
                            },
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Nombre de Billets'
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
