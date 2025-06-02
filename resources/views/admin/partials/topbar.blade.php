<div class="top-bar">
    <div class="welcome-text">
        <h1>@yield('page-title', 'Tableau de Bord Admin')</h1>
        <p>@yield('page-description', 'Bienvenue dans l\'interface d\'administration Event World')</p>
    </div>
    <div class="user-profile">
        <div class="profile-avatar">
            {{ strtoupper(substr(auth()->user()->first_name, 0, 1) . substr(auth()->user()->last_name, 0, 1)) }}
        </div>
        <div>
            <div style="font-weight: 600;">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
            <div style="font-size: 0.9rem; color: #718096;">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
        <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle">⋮</button>
            <div class="dropdown-menu">
                <a href="{{ route('profile.edit') }}">Profil</a>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Déconnexion</a>
            </div>
        </div>
    </div>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>
