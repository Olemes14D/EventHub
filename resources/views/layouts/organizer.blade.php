<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <title>Document</title>
</head>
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
            padding: 1rem 0;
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

</style>
<body>
<nav class="sidebar">
            <div class="logo">
                <i class="fas fa-calendar-alt"></i> Event World
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    @if(isset($event))
                        <a href="{{ route('organizer.tickets.manage', ['event' => $event->id]) }}"
                        class="nav-link {{ Request::routeIs('organizer.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-chart-pie"></i>
                            <span>Dashboard</span>
                        </a>
                    @else
                        <a href="#" class="nav-link" onclick="alert('Aucun événement disponible'); return false;">
                            <i class="fas fa-chart-pie"></i>
                            <span>Dashboard</span>
                        </a>
                    @endif
                </li>
                <li class="nav-item">
                    <a href="/organizer/events/create" class="nav-link {{ Request::routeIs('organizer.events.create') ? 'active' : '' }}">
                        <i class="fas fa-calendar-plus"></i>
                        <span>Créer Événement</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/organizer/events/index" class="nav-link {{ Request::routeIs('organizer.events.index') ? 'active' : '' }}">
                        <i class="fas fa-calendar"></i>
                        <span>Mes Événements</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/organizer/tickets/manage" class="nav-link {{ Request::routeIs('organizer.tickets.manage') ? 'active' : '' }}">
                        <i class="fas fa-ticket-alt"></i>
                        <span>Gestion Billets</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/organizer/participants/index" class="nav-link {{ Request::routeIs('organizer.participants.index') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Participants</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/organizer/statistics/index" class="nav-link {{ Request::routeIs('organizer.statistics.index') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span>Statistiques</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/organizer/messages/index" class="nav-link {{ Request::routeIs('organizer.messages.index') ? 'active' : '' }}">
                        <i class="fas fa-envelope"></i>
                        <span>Messages</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/organizer/livestreaming/index" class="nav-link {{ Request::routeIs('organizer.livestreaming.index') ? 'active' : '' }}">
                        <i class="fas fa-video"></i>
                        <span>Livestreaming</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/organizer/team/manage" class="nav-link {{ Request::routeIs('organizer.team.manage') ? 'active' : '' }}">
                        <i class="fas fa-user-friends"></i>
                        <span>Équipe</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/organizer/settings/index" class="nav-link {{ Request::routeIs('organizer.settings.index') ? 'active' : '' }}">
                        <i class="fas fa-cogs"></i>
                        <span>Paramètres</span>
                    </a>
                </li>
            </ul>
        </nav>
        <div class="main-content">
        @yield('content')
    </div>
</body>
</html>

