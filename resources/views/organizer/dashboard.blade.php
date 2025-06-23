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

        /* KYC Status Banner */
        .kyc-banner {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .kyc-status {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .kyc-status-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .kyc-not-submitted {
            background: #ffeaa7;
            color: #d63031;
        }

        .kyc-pending {
            background: #74b9ff;
            color: #0984e3;
        }

        .kyc-approved {
            background: #55a3ff;
            color: #00b894;
        }

        .kyc-rejected {
            background: #ff7675;
            color: #d63031;
        }

        .kyc-btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .kyc-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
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

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            overflow-y: auto;
        }

        .modal-content {
            background-color: white;
            margin: 2% auto;
            padding: 2rem;
            border-radius: 15px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }

        .close {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #000;
        }

        /* Form Styles */
        .kyc-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .form-section h3 {
            color: #333;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .file-upload-group {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-upload-group:hover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.05);
        }

        .file-upload-group input[type="file"] {
            display: none;
        }

        .file-upload-preview {
            margin-top: 0.5rem;
            font-size: 0.9rem;
            color: #666;
        }

        .submit-btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Type selector */
        .kyc-type-selector {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .type-option {
            flex: 1;
            padding: 1rem;
            border: 2px solid #ddd;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .type-option.active {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }

        .type-option h4 {
            margin-bottom: 0.5rem;
            color: #333;
        }

        .type-option p {
            color: #666;
            font-size: 0.9rem;
        }

        /* Progress indicator */
        .progress-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding: 1rem 0;
        }

        .progress-step {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .progress-step::after {
            content: '';
            position: absolute;
            top: 15px;
            right: -50%;
            width: 100%;
            height: 2px;
            background: #ddd;
            z-index: 1;
        }

        .progress-step:last-child::after {
            display: none;
        }

        .progress-step.active::after {
            background: #667eea;
        }

        .progress-step-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            position: relative;
            z-index: 2;
        }

        .progress-step.active .progress-step-circle {
            background: #667eea;
            color: white;
        }

        .error-message {
            color: #d63031;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .success-message {
            color: #00b894;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        /* Loading spinner */
        .loading-spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 0.5rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            justify-content: space-between;
            margin-top: 2rem;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: #5a6268;
        }

        .btn-next {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-next:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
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

            .form-row {
                grid-template-columns: 1fr;
            }

            .modal-content {
                width: 95%;
                margin: 1% auto;
                padding: 1rem;
            }

            .kyc-type-selector {
                flex-direction: column;
            }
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

            <!-- KYC Status Banner -->
            <div class="kyc-banner">
                <div class="kyc-status">
                    <div class="kyc-status-icon
                        @if(auth()->user()->kyc_status == 'not_submitted') kyc-not-submitted
                        @elseif(auth()->user()->kyc_status == 'pending') kyc-pending
                        @elseif(auth()->user()->kyc_status == 'approved') kyc-approved
                        @elseif(auth()->user()->kyc_status == 'rejected') kyc-rejected
                        @endif">
                        @if(auth()->user()->kyc_status == 'not_submitted')
                            <i class="fas fa-exclamation-triangle"></i>
                        @elseif(auth()->user()->kyc_status == 'pending')
                            <i class="fas fa-clock"></i>
                        @elseif(auth()->user()->kyc_status == 'approved')
                            <i class="fas fa-check-circle"></i>
                        @elseif(auth()->user()->kyc_status == 'rejected')
                            <i class="fas fa-times-circle"></i>
                        @endif
                    </div>
                    <div>
                        <strong>Statut KYC:
                            @if(auth()->user()->kyc_status == 'not_submitted') Non soumis
                            @elseif(auth()->user()->kyc_status == 'pending') En attente
                            @elseif(auth()->user()->kyc_status == 'approved') Approuvé
                            @elseif(auth()->user()->kyc_status == 'rejected') Rejeté
                            @endif
                        </strong>
                        <p style="margin: 0; color: #666;">
                            @if(auth()->user()->kyc_status == 'not_submitted')
                                Votre compte n'est pas encore vérifié. Complétez votre vérification KYC pour débloquer toutes les fonctionnalités.
                            @elseif(auth()->user()->kyc_status == 'pending')
                                Votre demande de vérification est en cours d'examen. Nous vous contacterons sous peu.
                            @elseif(auth()->user()->kyc_status == 'approved')
                                Félicitations ! Votre compte est vérifié. Vous avez accès à toutes les fonctionnalités.
                            @elseif(auth()->user()->kyc_status == 'rejected')
                                Votre demande a été rejetée. Veuillez corriger les informations et soumettre à nouveau.
                            @endif
                        </p>
                    </div>
                </div>

                @if(auth()->user()->kyc_status == 'not_submitted' || auth()->user()->kyc_status == 'rejected')
                <button class="kyc-btn" onclick="openKycModal()">
                    <i class="fas fa-id-card"></i>
                    @if(auth()->user()->kyc_status == 'not_submitted')
                        Commencer la vérification
                    @else
                        Soumettre à nouveau
                    @endif
                </button>
                @endif
            </div>

            <!-- KYC Modal -->
            <div id="kycModal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2><i class="fas fa-id-card"></i> Vérification KYC</h2>
                        <span class="close" onclick="closeKycModal()">&times;</span>
                    </div>

                    <!-- Progress Indicator -->
                    <div class="progress-indicator">
                        <div class="progress-step active" id="step1">
                            <div class="progress-step-circle">1</div>
                            <div>Type de compte</div>
                        </div>
                        <div class="progress-step" id="step2">
                            <div class="progress-step-circle">2</div>
                            <div>Informations</div>
                        </div>
                        <div class="progress-step" id="step3">
                            <div class="progress-step-circle">3</div>
                            <div>Documents</div>
                        </div>
                        <div class="progress-step" id="step4">
                            <div class="progress-step-circle">4</div>
                            <div>Validation</div>
                        </div>
                    </div>

                    <form id="kycForm" class="kyc-form" enctype="multipart/form-data">
                        @csrf

                        <!-- Step 1: Account Type Selection -->
                        <div class="form-step" id="formStep1">
                            <h3><i class="fas fa-user-tag"></i> Sélectionnez le type de compte</h3>
                            <div class="kyc-type-selector">
                                <div class="type-option" data-type="individual">
                                    <h4><i class="fas fa-user"></i> Particulier</h4>
                                    <p>Pour les organisateurs individuels</p>
                                </div>
                                <div class="type-option" data-type="business">
                                    <h4><i class="fas fa-building"></i> Entreprise</h4>
                                    <p>Pour les sociétés et organisations</p>
                                </div>
                            </div>
                            <input type="hidden" id="kyc_type" name="type" value="">
                            <div class="error-message" id="typeError"></div>
                        </div>

                        <!-- Step 2: Personal Information -->
                        <div class="form-step" id="formStep2" style="display: none;">
                            <div class="form-section">
                                <h3><i class="fas fa-user"></i> Informations Personnelles</h3>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="first_name">Prénom *</label>
                                        <input type="text" id="first_name" name="first_name"
                                            value="{{ auth()->user()->first_name ?? '' }}" required>
                                        <div class="error-message" id="firstNameError"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="last_name">Nom *</label>
                                        <input type="text" id="last_name" name="last_name"
                                            value="{{ auth()->user()->last_name ?? '' }}" required>
                                        <div class="error-message" id="lastNameError"></div>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="date_of_birth">Date de naissance *</label>
                                        <input type="date" id="date_of_birth" name="date_of_birth" required>
                                        <div class="error-message" id="dateOfBirthError"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="nationality">Nationalité *</label>
                                        <select id="nationality" name="nationality" required>
                                            <option value="">Sélectionnez</option>
                                            <option value="FR" {{ auth()->user()->nationality == 'FR' ? 'selected' : '' }}>Française</option>
                                            <option value="BE">Belge</option>
                                            <option value="DE">Allemande</option>
                                            <option value="ES">Espagnole</option>
                                            <option value="IT">Italienne</option>
                                            <option value="GB">Britannique</option>
                                            <option value="US">Américaine</option>
                                            <option value="CA">Canadienne</option>
                                            <option value="AU">Australienne</option>
                                            <option value="other">Autre</option>
                                        </select>
                                        <div class="error-message" id="nationalityError"></div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="phone">Téléphone *</label>
                                    <input type="tel" id="phone" name="phone"
                                        value="{{ auth()->user()->phone ?? '' }}"
                                        required placeholder="+33 6 12 34 56 78">
                                    <div class="error-message" id="phoneError"></div>
                                </div>
                                <div class="form-group">
                                    <label for="address">Adresse complète *</label>
                                    <textarea id="address" name="address" rows="3" required
                                            placeholder="Numéro, rue, ville, code postal, pays">{{ auth()->user()->address ?? '' }}</textarea>
                                    <div class="error-message" id="addressError"></div>
                                </div>
                            </div>

                            <!-- Business Information (only shown for business type) -->
                            <div class="form-section" id="businessSection" style="display: none;">
                                <h3><i class="fas fa-building"></i> Informations Entreprise</h3>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="business_name">Nom de l'entreprise *</label>
                                        <input type="text" id="business_name" name="business_name">
                                        <div class="error-message" id="businessNameError"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="business_registration_number">SIRET/RCS *</label>
                                        <input type="text" id="business_registration_number" name="business_registration_number">
                                        <div class="error-message" id="businessRegistrationError"></div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="business_type">Type d'entreprise *</label>
                                    <select id="business_type" name="business_type">
                                        <option value="">Sélectionnez</option>
                                        <option value="SARL">SARL</option>
                                        <option value="SAS">SAS</option>
                                        <option value="SASU">SASU</option>
                                        <option value="EURL">EURL</option>
                                        <option value="SA">SA</option>
                                        <option value="SNC">SNC</option>
                                        <option value="Auto-entrepreneur">Auto-entrepreneur</option>
                                        <option value="Association">Association</option>
                                        <option value="Autre">Autre</option>
                                    </select>
                                    <div class="error-message" id="businessTypeError"></div>
                                </div>
                                <div class="form-group">
                                    <label for="business_address">Adresse de l'entreprise *</label>
                                    <textarea id="business_address" name="business_address" rows="3"
                                            placeholder="Adresse complète du siège social"></textarea>
                                    <div class="error-message" id="businessAddressError"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Documents Upload -->
                        <div class="form-step" id="formStep3" style="display: none;">
                            <h3><i class="fas fa-file-upload"></i> Documents requis</h3>

                            <!-- Identity Documents -->
                            <div class="document-section">
                                <h4><i class="fas fa-id-card"></i> Pièce d'identité</h4>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="identity_document_type">Type de document *</label>
                                        <select id="identity_document_type" name="identity_document_type" required>
                                            <option value="">Sélectionnez</option>
                                            <option value="passport">Passeport</option>
                                            <option value="national_id">Carte d'identité nationale</option>
                                            <option value="driving_license">Permis de conduire</option>
                                        </select>
                                        <div class="error-message" id="identityTypeError"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="identity_document_number">Numéro du document *</label>
                                        <input type="text" id="identity_document_number" name="identity_document_number" required>
                                        <div class="error-message" id="identityNumberError"></div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="identity_front">Recto du document *</label>
                                        <div class="file-upload-area" onclick="document.getElementById('identity_front').click()">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <p>Cliquez pour télécharger le recto</p>
                                            <span class="file-info" id="identityFrontInfo"></span>
                                        </div>
                                        <input type="file" id="identity_front" name="identity_front"
                                            accept=".jpg,.jpeg,.png,.pdf" style="display: none;" required>
                                        <div class="error-message" id="identityFrontError"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="identity_back">Verso du document</label>
                                        <div class="file-upload-area" onclick="document.getElementById('identity_back').click()">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <p>Cliquez pour télécharger le verso</p>
                                            <span class="file-info" id="identityBackInfo"></span>
                                        </div>
                                        <input type="file" id="identity_back" name="identity_back"
                                            accept=".jpg,.jpeg,.png,.pdf" style="display: none;">
                                        <div class="error-message" id="identityBackError"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Proof of Address -->
                            <div class="document-section">
                                <h4><i class="fas fa-home"></i> Justificatif de domicile</h4>
                                <div class="form-group">
                                    <label for="proof_of_address">Document de moins de 3 mois *</label>
                                    <div class="file-upload-area" onclick="document.getElementById('proof_of_address').click()">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <p>Facture, relevé bancaire, quittance...</p>
                                        <span class="file-info" id="proofAddressInfo"></span>
                                    </div>
                                    <input type="file" id="proof_of_address" name="proof_of_address"
                                        accept=".jpg,.jpeg,.png,.pdf" style="display: none;" required>
                                    <div class="error-message" id="proofAddressError"></div>
                                </div>
                            </div>

                            <!-- Business Documents (only for business accounts) -->
                            <div class="document-section" id="businessDocumentSection" style="display: none;">
                                <h4><i class="fas fa-building"></i> Documents entreprise</h4>
                                <div class="form-group">
                                    <label for="business_document">Kbis ou statuts *</label>
                                    <div class="file-upload-area" onclick="document.getElementById('business_document').click()">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <p>Extrait Kbis de moins de 3 mois ou statuts</p>
                                        <span class="file-info" id="businessDocumentInfo"></span>
                                    </div>
                                    <input type="file" id="business_document" name="business_document"
                                        accept=".jpg,.jpeg,.png,.pdf" style="display: none;">
                                    <div class="error-message" id="businessDocumentError"></div>
                                </div>
                            </div>

                            <!-- Selfie -->
                            <div class="document-section">
                                <h4><i class="fas fa-camera"></i> Photo selfie</h4>
                                <div class="form-group">
                                    <label for="selfie">Selfie avec pièce d'identité *</label>
                                    <div class="file-upload-area" onclick="document.getElementById('selfie').click()">
                                        <i class="fas fa-camera"></i>
                                        <p>Photo de vous tenant votre pièce d'identité</p>
                                        <span class="file-info" id="selfieInfo"></span>
                                    </div>
                                    <input type="file" id="selfie" name="selfie"
                                        accept=".jpg,.jpeg,.png" style="display: none;" required>
                                    <div class="error-message" id="selfieError"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4: Review and Submit -->
                        <div class="form-step" id="formStep4" style="display: none;">
                            <h3><i class="fas fa-check"></i> Vérification des informations</h3>

                            <div class="review-section">
                                <h4>Type de compte</h4>
                                <p id="reviewAccountType"></p>
                            </div>

                            <div class="review-section">
                                <h4>Informations personnelles</h4>
                                <div id="reviewPersonalInfo"></div>
                            </div>

                            <div class="review-section" id="reviewBusinessSection" style="display: none;">
                                <h4>Informations entreprise</h4>
                                <div id="reviewBusinessInfo"></div>
                            </div>

                            <div class="review-section">
                                <h4>Documents téléchargés</h4>
                                <div id="reviewDocuments"></div>
                            </div>

                            <div class="form-group">
                                <label class="checkbox-container">
                                    <input type="checkbox" id="terms_accepted" name="terms_accepted" required>
                                    <span class="checkmark"></span>
                                    J'accepte les <a href="#" target="_blank">conditions d'utilisation</a> et certifie que toutes les informations fournies sont exactes.
                                </label>
                                <div class="error-message" id="termsError"></div>
                            </div>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="modal-footer">
                            <button type="button" id="prevBtn" onclick="changeStep(-1)" style="display: none;">
                                <i class="fas fa-arrow-left"></i> Précédent
                            </button>
                            <button type="button" id="nextBtn" onclick="changeStep(1)">
                                Suivant <i class="fas fa-arrow-right"></i>
                            </button>
                            <button type="submit" id="submitBtn" style="display: none;">
                                <i class="fas fa-paper-plane"></i> Soumettre la demande
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Success Modal -->
            <div id="successModal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2><i class="fas fa-check-circle" style="color: #28a745;"></i> Demande soumise</h2>
                    </div>
                    <div class="modal-body">
                        <p>Votre demande de vérification KYC a été soumise avec succès.</p>
                        <p>Notre équipe l'examinera sous 24-48 heures et vous contactera par email.</p>
                        <div style="text-align: center; margin-top: 20px;">
                            <button onclick="closeSuccessModal()" class="kyc-btn">
                                <i class="fas fa-check"></i> Compris
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon events">
                        <i class="fas fa-calendar"></i>
                    </div>
                    {{-- Replace with dynamic data from your controller --}}
                    <h3>{{ $activeEventsCount ??  0}}</h3>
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

        // ====scripte kyc====
        //Variables globales
let currentStep = 1;
const totalSteps = 4;
let selectedType = '';

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    initializeFileUploads();
    updateStepDisplay();
});

// Gestion des étapes
function openKycModal() {
    document.getElementById('kycModal').style.display = 'block';
    currentStep = 1;
    updateStepDisplay();
}

function closeKycModal() {
    document.getElementById('kycModal').style.display = 'none';
    resetForm();
}

function closeSuccessModal() {
    document.getElementById('successModal').style.display = 'none';
    location.reload(); // Recharger pour mettre à jour le statut KYC
}

function changeStep(direction) {
    if (direction === 1 && !validateCurrentStep()) {
        return;
    }

    currentStep += direction;

    if (currentStep < 1) currentStep = 1;
    if (currentStep > totalSteps) currentStep = totalSteps;

    updateStepDisplay();

    if (currentStep === 4) {
        updateReviewSection();
    }
}

function updateStepDisplay() {
    // Masquer toutes les étapes
    for (let i = 1; i <= totalSteps; i++) {
        document.getElementById(`formStep${i}`).style.display = 'none';
        document.getElementById(`step${i}`).classList.remove('active');
    }

    // Afficher l'étape courante
    document.getElementById(`formStep${currentStep}`).style.display = 'block';
    document.getElementById(`step${currentStep}`).classList.add('active');

    // Gestion des boutons
    document.getElementById('prevBtn').style.display = currentStep > 1 ? 'inline-block' : 'none';
    document.getElementById('nextBtn').style.display = currentStep < totalSteps ? 'inline-block' : 'none';
    document.getElementById('submitBtn').style.display = currentStep === totalSteps ? 'inline-block' : 'none';
}

// Gestion du type de compte
document.querySelectorAll('.type-option').forEach(option => {
    option.addEventListener('click', function() {
        document.querySelectorAll('.type-option').forEach(opt => opt.classList.remove('selected'));
        this.classList.add('selected');

        selectedType = this.dataset.type;
        document.getElementById('kyc_type').value = selectedType;

        // Afficher/masquer les sections business
        const businessSection = document.getElementById('businessSection');
        const businessDocumentSection = document.getElementById('businessDocumentSection');

        if (selectedType === 'business') {
            businessSection.style.display = 'block';
            businessDocumentSection.style.display = 'block';
            // Rendre les champs business requis
            document.getElementById('business_name').required = true;
            document.getElementById('business_registration_number').required = true;
            document.getElementById('business_type').required = true;
            document.getElementById('business_address').required = true;
            document.getElementById('business_document').required = true;
        } else {
            businessSection.style.display = 'none';
            businessDocumentSection.style.display = 'none';
            // Retirer les requirements des champs business
            document.getElementById('business_name').required = false;
            document.getElementById('business_registration_number').required = false;
            document.getElementById('business_type').required = false;
            document.getElementById('business_address').required = false;
            document.getElementById('business_document').required = false;
        }

        clearError('typeError');
    });
});

// Validation des étapes
function validateCurrentStep() {
    clearAllErrors();

    switch (currentStep) {
        case 1:
            return validateStep1();
        case 2:
            return validateStep2();
        case 3:
            return validateStep3();
        case 4:
            return validateStep4();
        default:
            return true;
    }
}

function validateStep1() {
    if (!selectedType) {
        showError('typeError', 'Veuillez sélectionner un type de compte');
        return false;
    }
    return true;
}

function validateStep2() {
    let isValid = true;

    // Validation des champs personnels
    const personalFields = [
        { id: 'first_name', error: 'firstNameError', message: 'Le prénom est requis' },
        { id: 'last_name', error: 'lastNameError', message: 'Le nom est requis' },
        { id: 'date_of_birth', error: 'dateOfBirthError', message: 'La date de naissance est requise' },
        { id: 'nationality', error: 'nationalityError', message: 'La nationalité est requise' },
        { id: 'phone', error: 'phoneError', message: 'Le téléphone est requis' },
        { id: 'address', error: 'addressError', message: 'L\'adresse est requise' }
    ];

    personalFields.forEach(field => {
        const value = document.getElementById(field.id).value.trim();
        if (!value) {
            showError(field.error, field.message);
            isValid = false;
        }
    });

    // Validation de l'âge (18 ans minimum)
    const birthDate = document.getElementById('date_of_birth').value;
    if (birthDate) {
        const today = new Date();
        const birth = new Date(birthDate);
        const age = today.getFullYear() - birth.getFullYear();

        if (age < 18 || (age === 18 && today < new Date(birth.getFullYear() + 18, birth.getMonth(), birth.getDate()))) {
            showError('dateOfBirthError', 'Vous devez avoir au moins 18 ans');
            isValid = false;
        }
    }

    // Validation des champs business si nécessaire
    if (selectedType === 'business') {
        const businessFields = [
            { id: 'business_name', error: 'businessNameError', message: 'Le nom de l\'entreprise est requis' },
            { id: 'business_registration_number', error: 'businessRegistrationError', message: 'Le numéro SIRET/RCS est requis' },
            { id: 'business_type', error: 'businessTypeError', message: 'Le type d\'entreprise est requis' },
            { id: 'business_address', error: 'businessAddressError', message: 'L\'adresse de l\'entreprise est requise' }
        ];

        businessFields.forEach(field => {
            const value = document.getElementById(field.id).value.trim();
            if (!value) {
                showError(field.error, field.message);
                isValid = false;
            }
        });
    }

    return isValid;
}

function validateStep3() {
    let isValid = true;

    // Validation des documents requis
    const requiredDocs = [
        { id: 'identity_document_type', error: 'identityTypeError', message: 'Le type de document est requis' },
        { id: 'identity_document_number', error: 'identityNumberError', message: 'Le numéro de document est requis' },
        { id: 'identity_front', error: 'identityFrontError', message: 'Le recto du document est requis' },
        { id: 'proof_of_address', error: 'proofAddressError', message: 'Le justificatif de domicile est requis' },
        { id: 'selfie', error: 'selfieError', message: 'Le selfie est requis' }
    ];

    requiredDocs.forEach(doc => {
        const element = document.getElementById(doc.id);
        if (element.type === 'file') {
            if (!element.files || element.files.length === 0) {
                showError(doc.error, doc.message);
                isValid = false;
            }
        } else {
            if (!element.value.trim()) {
                showError(doc.error, doc.message);
                isValid = false;
            }
        }
    });

    // Validation document business si nécessaire
    if (selectedType === 'business') {
        const businessDoc = document.getElementById('business_document');
        if (!businessDoc.files || businessDoc.files.length === 0) {
            showError('businessDocumentError', 'Le document business est requis');
            isValid = false;
        }
    }

    return isValid;
}

function validateStep4() {
    const termsAccepted = document.getElementById('terms_accepted').checked;
    if (!termsAccepted) {
        showError('termsError', 'Vous devez accepter les conditions d\'utilisation');
        return false;
    }
    return true;
}

// Gestion des fichiers
function initializeFileUploads() {
    const fileInputs = ['identity_front', 'identity_back', 'proof_of_address', 'business_document', 'selfie'];

    fileInputs.forEach(inputId => {
        const input = document.getElementById(inputId);
        if (input) {
            input.addEventListener('change', function() {
                handleFileUpload(this, inputId);
            });
        }
    });
}

function handleFileUpload(input, inputId) {
    const file = input.files[0];
    const infoSpan = document.getElementById(inputId + 'Info');

    if (file) {
        // Validation de la taille (5MB max)
        if (file.size > 5 * 1024 * 1024) {
            showError(inputId + 'Error', 'Le fichier ne doit pas dépasser 5MB');
            input.value = '';
            infoSpan.textContent = '';
            return;
        }

        // Validation du type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
        if (!allowedTypes.includes(file.type)) {
            showError(inputId + 'Error', 'Format non autorisé. Utilisez JPG, PNG ou PDF');
            input.value = '';
            infoSpan.textContent = '';
            return;
        }

        infoSpan.textContent = `✓ ${file.name} (${formatFileSize(file.size)})`;
        infoSpan.style.color = '#28a745';
        clearError(inputId + 'Error');
    } else {
        infoSpan.textContent = '';
    }
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Section de révision
function updateReviewSection() {
    // Type de compte
    document.getElementById('reviewAccountType').textContent =
        selectedType === 'individual' ? 'Particulier' : 'Entreprise';

    // Informations personnelles
    const personalInfo = `
        <p><strong>Nom :</strong> ${document.getElementById('first_name').value} ${document.getElementById('last_name').value}</p>
        <p><strong>Date de naissance :</strong> ${document.getElementById('date_of_birth').value}</p>
        <p><strong>Nationalité :</strong> ${document.getElementById('nationality').options[document.getElementById('nationality').selectedIndex].text}</p>
        <p><strong>Téléphone :</strong> ${document.getElementById('phone').value}</p>
        <p><strong>Adresse :</strong> ${document.getElementById('address').value}</p>
    `;
    document.getElementById('reviewPersonalInfo').innerHTML = personalInfo;

    // Informations business
    if (selectedType === 'business') {
        const businessInfo = `
            <p><strong>Nom :</strong> ${document.getElementById('business_name').value}</p>
            <p><strong>SIRET/RCS :</strong> ${document.getElementById('business_registration_number').value}</p>
            <p><strong>Type :</strong> ${document.getElementById('business_type').value}</p>
            <p><strong>Adresse :</strong> ${document.getElementById('business_address').value}</p>
        `;
        document.getElementById('reviewBusinessInfo').innerHTML = businessInfo;
        document.getElementById('reviewBusinessSection').style.display = 'block';
    } else {
        document.getElementById('reviewBusinessSection').style.display = 'none';
    }

    // Documents
    let documentsInfo = '';
    const docFields = [
        { id: 'identity_front', label: 'Recto pièce d\'identité' },
        { id: 'identity_back', label: 'Verso pièce d\'identité' },
        { id: 'proof_of_address', label: 'Justificatif de domicile' },
        { id: 'selfie', label: 'Selfie' }
    ];

    if (selectedType === 'business') {
        docFields.push({ id: 'business_document', label: 'Document entreprise' });
    }

    docFields.forEach(doc => {
        const input = document.getElementById(doc.id);
        if (input.files && input.files.length > 0) {
            documentsInfo += `<p><strong>${doc.label} :</strong> ✓ ${input.files[0].name}</p>`;
        }
    });

    document.getElementById('reviewDocuments').innerHTML = documentsInfo;
}

// Soumission du formulaire
document.getElementById('kycForm').addEventListener('submit', function(e) {
    e.preventDefault();

    if (!validateCurrentStep()) {
        return;
    }

    // Désactiver le bouton de soumission
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi en cours...';

    // Créer FormData pour gérer les fichiers
    const formData = new FormData(this);

    // Envoyer la demande
    fetch('{{ route("kyc.submit") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeKycModal();
            document.getElementById('successModal').style.display = 'block';
        } else {
            // Afficher les erreurs
            if (data.errors) {
                Object.keys(data.errors).forEach(field => {
                    showError(field + 'Error', data.errors[field][0]);
                });
            } else {
                alert('Une erreur est survenue. Veuillez réessayer.');
            }
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue. Veuillez réessayer.');
    })
    .finally(() => {
        // Réactiver le bouton
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Soumettre la demande';
    });
});

// Utilitaires pour les erreurs
function showError(errorId, message) {
    const errorElement = document.getElementById(errorId);
    if (errorElement) {
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }
}

function clearError(errorId) {
    const errorElement = document.getElementById(errorId);
    if (errorElement) {
        errorElement.textContent = '';
        errorElement.style.display = 'none';
    }
}

function clearAllErrors() {
    const errorElements = document.querySelectorAll('.error-message');
    errorElements.forEach(element => {
        element.textContent = '';
        element.style.display = 'none';
    });
}

function resetForm() {
    document.getElementById('kycForm').reset();
    currentStep = 1;
    selectedType = '';

    // Retirer les sélections
    document.querySelectorAll('.type-option').forEach(opt => opt.classList.remove('selected'));

    // Nettoyer les infos de fichiers
    document.querySelectorAll('.file-info').forEach(info => {
        info.textContent = '';
    });

    clearAllErrors();
    updateStepDisplay();
}

// Fermer les modals en cliquant à l'extérieur
window.onclick = function(event) {
    const kycModal = document.getElementById('kycModal');
    const successModal = document.getElementById('successModal');

    if (event.target === kycModal) {
        closeKycModal();
    }
    if (event.target === successModal) {
        closeSuccessModal();
    }
}
    </script>
</body>
</html>
