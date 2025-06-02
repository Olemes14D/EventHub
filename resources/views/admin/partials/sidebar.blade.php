<aside class="sidebar" id="sidebar">
    <button class="sidebar-toggle" onclick="toggleSidebar()">
        <span id="toggle-icon">‹</span>
    </button>

    <div class="sidebar-header">
        <div class="logo">Event World</div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">📊</span>
                <span class="nav-text">Dashboard</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <span class="nav-icon">👥</span>
                <span class="nav-text">Gestion Utilisateurs</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.events.index') }}" class="nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                <span class="nav-icon">🎫</span>
                <span class="nav-text">Modération Événements</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.statistics.index') }}" class="nav-link {{ request()->routeIs('admin.statistics.*') ? 'active' : '' }}">
                <span class="nav-icon">📈</span>
                <span class="nav-text">Statistiques</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.content.index') }}" class="nav-link {{ request()->routeIs('admin.content.*') ? 'active' : '' }}">
                <span class="nav-icon">📝</span>
                <span class="nav-text">Gestion Contenus</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <span class="nav-icon">⚙️</span>
                <span class="nav-text">Configuration</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <span class="nav-icon">⚠️</span>
                <span class="nav-text">Signalements</span>
            </a>
        </div>
    </nav>
</aside>
