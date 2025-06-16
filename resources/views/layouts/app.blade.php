<div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">Event World</div>
                <p style="color: #666; font-size: 0.9rem;">Organisateur</p>
            </div>

            <div class="user-info">
                <div class="user-avatar">
                     {{ substr(auth()->user()->first_name, 0, 1) }}{{ substr(auth()->user()->last_name, 0, 1) }}

                </div>
                <div>
                    <div style="font-weight: 600; color: #333;">
                         {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}

                    </div>
                    <div style="font-size: 0.8rem; color: #666;">
                         {{ auth()->user()->email }}

                    </div>
                </div>
            </div>

            <nav class="nav-menu">
                <div class="nav-item">
                    <a href="#" class="nav-link active" onclick="showSection('dashboard')">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('events')">
                        <i class="fas fa-calendar-alt"></i>
                        Mes Événements
                    </a>
                </div>
                <div class="nav-item">
                    <a href="/orgaizer/events/creat" class="nav-link">
                        <i class="fas fa-plus-circle"></i>
                        Créer Événement
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('participants')">
                        <i class="fas fa-users"></i>
                        Participants
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('tickets')">
                        <i class="fas fa-ticket-alt"></i>
                        Gestion Billets
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('statistics')">
                        <i class="fas fa-chart-bar"></i>
                        Statistiques
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('messages')">
                        <i class="fas fa-envelope"></i>
                        Messages
                        <span style="background: #f5576c; color: white; border-radius: 10px; padding: 0.2rem 0.5rem; font-size: 0.7rem; margin-left: auto;">3</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('team')">
                        <i class="fas fa-user-friends"></i>
                        Gestion Équipe
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('settings')">
                        <i class="fas fa-cog"></i>
                        Paramètres
                    </a>
                </div>
            </nav>
        </aside>
