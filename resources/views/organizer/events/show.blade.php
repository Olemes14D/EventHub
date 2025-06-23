@extends('layouts.organizer')

@section('title', 'Détails de l\'événement')

@section('content')
<div class="container-fluid event-details-page">
    <!-- En-tête avec actions rapides -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card event-header-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="event-title-section">
                        <h3 class="card-title mb-0 event-title">{{ $event->title }}</h3>
                        <div class="event-badges mt-2">
                            <span class="badge badge-status badge-{{ $event->status == 'published' ? 'success' : ($event->status == 'draft' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($event->status) }}
                            </span>
                            <span class="badge badge-visibility badge-info">{{ ucfirst($event->visibility) }}</span>
                            @if($event->featured)
                                <span class="badge badge-featured badge-primary">
                                    <i class="fas fa-star"></i> Mis en avant
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="btn-group action-buttons">
                        <a href="{{ route('organizer.events.edit', $event->id) }}" class="btn btn-primary btn-action">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="{{ route('organizer.tickets.manage', $event->id) }}" class="btn btn-success btn-action">
                            <i class="fas fa-ticket-alt"></i> Billets
                        </a>
                        <a href="{{ route('organizer.events.index') }}" class="btn btn-secondary btn-action">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="d-flex flex-nowrap gap-3 mb-4 stats-row">
    <div class="card stat-card stat-tickets">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h5 class="card-title stat-number">{{ $totalTicketsSold ?? 0 }}</h5>
                    <p class="card-text stat-label">Billets vendus</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card stat-card stat-revenue">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h5 class="card-title stat-number">{{ number_format($totalRevenue ?? 0, 2) }} €</h5>
                    <p class="card-text stat-label">Revenus</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-euro-sign"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card stat-card stat-views">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h5 class="card-title stat-number">{{ $totalViews ?? 0 }}</h5>
                    <p class="card-text stat-label">Vues</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-eye"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card stat-card stat-favorites">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h5 class="card-title stat-number">{{ $totalFavorites ?? 0 }}</h5>
                    <p class="card-text stat-label">Favoris</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-heart"></i>
                </div>
            </div>
        </div>
    </div>
</div>


    <div class="row">
        <!-- Informations principales -->
        <div class="col-lg-8">
            <div class="card main-info-card">
                <div class="card-header">
                    <h4 class="card-title section-title">
                        <i class="fas fa-info-circle"></i>
                        Informations de l'événement
                    </h4>
                </div>
                <div class="card-body">
                    @if($event->cover_image)
                        <div class="mb-4 cover-image-container">
                            <img src="{{ asset('storage/' . $event->cover_image) }}"
                                 alt="{{ $event->title }}" class="img-fluid rounded cover-image">
                        </div>
                    @endif

                    <div class="row event-details-grid">
                        <div class="col-md-6">
                            <div class="info-section">
                                <h6 class="info-title">
                                    <i class="fas fa-calendar-alt text-primary"></i> 
                                    Date et heure
                                </h6>
                                <div class="info-content">
                                    <div class="date-item">
                                        <strong>Début:</strong> {{ $event->start_date->format('d/m/Y H:i') }}
                                    </div>
                                    @if($event->end_date)
                                        <div class="date-item">
                                            <strong>Fin:</strong> {{ $event->end_date->format('d/m/Y H:i') }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="info-section">
                                <h6 class="info-title">
                                    <i class="fas fa-map-marker-alt text-danger"></i> 
                                    Lieu
                                </h6>
                                <div class="info-content">
                                    <div class="venue-item">
                                        <strong>Type:</strong> {{ ucfirst($event->venue_type) }}
                                    </div>
                                    @if($event->venue_name)
                                        <div class="venue-item">
                                            <strong>Nom:</strong> {{ $event->venue_name }}
                                        </div>
                                    @endif
                                    @if($event->venue_address)
                                        <div class="venue-item">
                                            <strong>Adresse:</strong> {{ $event->venue_address }}
                                        </div>
                                    @endif
                                    @if($event->venue_city && $event->venue_country)
                                        <div class="venue-item">
                                            <strong>Ville:</strong> {{ $event->venue_city }}, {{ $event->venue_country }}
                                        </div>
                                    @endif
                                    @if($event->livestream_url)
                                        <div class="venue-item">
                                            <strong>URL de diffusion:</strong>
                                            <a href="{{ $event->livestream_url }}" target="_blank" class="livestream-link">
                                                {{ $event->livestream_url }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-section">
                                <h6 class="info-title">
                                    <i class="fas fa-tag text-success"></i> 
                                    Catégorie
                                </h6>
                                <div class="info-content">
                                    <span class="category-badge">{{ $event->category->name ?? 'Non définie' }}</span>
                                </div>
                            </div>

                            @if($event->max_capacity)
                                <div class="info-section">
                                    <h6 class="info-title">
                                        <i class="fas fa-users text-info"></i> 
                                        Capacité
                                    </h6>
                                    <div class="info-content">
                                        <span class="capacity-info">{{ $event->max_capacity }} personnes</span>
                                    </div>
                                </div>
                            @endif

                            @if($event->registration_deadline)
                                <div class="info-section">
                                    <h6 class="info-title">
                                        <i class="fas fa-clock text-warning"></i> 
                                        Limite d'inscription
                                    </h6>
                                    <div class="info-content">
                                        <span class="deadline-info">{{ $event->registration_deadline->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>
                            @endif

                            @if(!empty($event->tags) && count($event->tags) > 0)
                                <div class="info-section">
                                    <h6 class="info-title">
                                        <i class="fas fa-hashtag text-secondary"></i> 
                                        Tags
                                    </h6>
                                    <div class="info-content">
                                        <div class="tags-container">
                                            @foreach($event->tags as $tag)
                                                <span class="tag-badge">{{ $tag }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($event->short_description)
                        <div class="description-section">
                            <h6 class="info-title">
                                <i class="fas fa-info-circle text-info"></i> 
                                Description courte
                            </h6>
                            <div class="description-content short-description">
                                {{ $event->short_description }}
                            </div>
                        </div>
                    @endif

                    @if($event->description)
                        <div class="description-section">
                            <h6 class="info-title">
                                <i class="fas fa-align-left text-secondary"></i> 
                                Description complète
                            </h6>
                            <div class="description-content full-description">
                                {!! nl2br(e($event->description)) !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Types de billets -->
            @if($event->ticketTypes->count() > 0)
                <div class="card mt-4 tickets-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title section-title">
                            <i class="fas fa-ticket-alt"></i>
                            Types de billets
                        </h4>
                        <a href="{{ route('organizer.tickets.manage', $event->id) }}" class="btn btn-sm btn-primary manage-btn">
                            <i class="fas fa-cog"></i> Gérer
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table tickets-table">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Prix</th>
                                        <th>Disponible</th>
                                        <th>Vendu</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($event->ticketTypes as $ticketType)
                                        <tr class="ticket-row">
                                            <td class="ticket-name">{{ $ticketType->name }}</td>
                                            <td class="ticket-price">
                                                @if($ticketType->price > 0)
                                                    <span class="price-value">{{ number_format($ticketType->price, 2) }} {{ $ticketType->currency }}</span>
                                                @else
                                                    <span class="free-ticket">Gratuit</span>
                                                @endif
                                            </td>
                                            <td class="ticket-available">{{ $ticketType->quantity_available ?? 'Illimité' }}</td>
                                            <td class="ticket-sold">{{ $ticketType->quantity_sold ?? 0 }}</td>
                                            <td>
                                                <span class="badge ticket-status badge-{{ $ticketType->status == 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($ticketType->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-info ticket-action-btn">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar avec informations complémentaires -->
        <div class="col-lg-4">
            <!-- Actions rapides -->
            <div class="card sidebar-card">
                <div class="card-header">
                    <h5 class="card-title section-title">
                        <i class="fas fa-bolt"></i>
                        Actions rapides
                    </h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('organizer.messages.create', ['event' => $event->id]) }}"
                       class="btn btn-outline-info btn-block mb-3 action-btn">
                        <i class="fas fa-envelope"></i> Envoyer un message
                    </a>
                    @if($event->venue_type != 'physical')
                        <a href="{{ route('organizer.livestreaming.index', ['event' => $event->id]) }}"
                           class="btn btn-outline-warning btn-block mb-3 action-btn">
                            <i class="fas fa-video"></i> Diffusion en direct
                        </a>
                    @endif
                    <a href="#" class="btn btn-outline-success btn-block mb-3 action-btn">
                        <i class="fas fa-download"></i> Rapport PDF
                    </a>
                </div>
            </div>

            <!-- Équipe de l'événement -->
            @if($event->team->count() > 0)
                <div class="card mt-4 sidebar-card team-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title section-title">
                            <i class="fas fa-users"></i>
                            Équipe
                        </h5>
                        <a href="{{ route('organizer.team.manage', $event->id) }}" class="btn btn-sm btn-primary manage-btn">
                            <i class="fas fa-cog"></i> Gérer
                        </a>
                    </div>
                    <div class="card-body">
                        @if($event->team->isNotEmpty())
                            @foreach($event->team as $member)
                                <div class="team-member">
                                    <div class="member-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="member-info">
                                        <div class="member-name">{{ $member->first_name }} {{ $member->last_name }}</div>
                                        <div class="member-role">{{ ucfirst($member->pivot->role) }}</div>
                                    </div>
                                    <span class="badge role-badge">{{ ucfirst($member->pivot->role) }}</span>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted empty-state">Aucun membre dans l'équipe pour le moment.</p>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Activité récente -->
            <div class="card mt-4 sidebar-card activity-card">
                <div class="card-header">
                    <h5 class="card-title section-title">
                        <i class="fas fa-history"></i>
                        Activité récente
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @forelse($recentActivity ?? [] as $activity)
                            <div class="timeline-item">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <p class="activity-message">{{ $activity['message'] }}</p>
                                    <small class="activity-time">{{ $activity['created_at'] }}</small>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted empty-state">Aucune activité récente</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Informations système -->
            <div class="card mt-4 sidebar-card system-info-card">
                <div class="card-header">
                    <h5 class="card-title section-title">
                        <i class="fas fa-server"></i>
                        Informations système
                    </h5>
                </div>
                <div class="card-body">
                    <div class="system-info-item">
                        <strong>Créé le:</strong>
                        <span>{{ $event->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="system-info-item">
                        <strong>Modifié le:</strong>
                        <span>{{ $event->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="system-info-item">
                        <strong>ID:</strong>
                        <span class="event-id">{{ $event->id }}</span>
                    </div>
                    @if($event->is_recurring)
                        <div class="system-info-item">
                            <span class="badge badge-info recurring-badge">
                                <i class="fas fa-redo"></i> Événement récurrent
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Variables CSS pour une cohérence visuelle */
:root {
    --primary-color: #4f46e5;
    --secondary-color: #6b7280;
    --success-color: #10b981;
    --warning-color: #f59e0b;
    --danger-color: #ef4444;
    --info-color: #3b82f6;
    --light-bg: #f8fafc;
    --dark-text: #1f2937;
    --medium-text: #6b7280;
    --border-color: #e5e7eb;
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --border-radius: 12px;
    --transition: all 0.3s ease;
}

/* Page principale */
.event-details-page {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 20px 0;
}

/* Header Card Styling */
.event-header-card {
    border: none;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-lg);
    background: white;
    overflow: hidden;
    position: relative;
}

.event-header-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--info-color));
}

.event-header-card .card-header {
    background: white;
    border-bottom: 1px solid var(--border-color);
    padding: 1.5rem;
}

.event-title-section {
    flex: 1;
}

.event-title {
    color: var(--dark-text);
    font-weight: 700;
    font-size: 1.75rem;
    margin-bottom: 0.5rem;
}

.event-badges {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.badge {
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-weight: 500;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-status.badge-success {
    background-color: var(--success-color);
    color: white;
}

.badge-status.badge-warning {
    background-color: var(--warning-color);
    color: white;
}

.badge-status.badge-secondary {
    background-color: var(--secondary-color);
    color: white;
}

.badge-visibility.badge-info {
    background-color: var(--info-color);
    color: white;
}

.badge-featured {
    background: linear-gradient(45deg, #ffd700, #ffed4a);
    color: #92400e;
    border: 1px solid #d69e2e;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.btn-action {
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-weight: 500;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-action:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

/* Statistics Cards */
.stats-row {
    margin-bottom: 2rem;
    overflow-x: auto;
    white-space: nowrap;
}

.stat-card {
    border: none;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-md);
    transition: var(--transition);
    overflow: hidden;
    width: 20%;
    display: flex;
    flex-wrap: nowrap;
    min-width: 250px;
    flex: 0 0 auto;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
}

.stat-tickets {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.stat-tickets::before {
    background: #4f46e5;
}

.stat-revenue {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
}

.stat-revenue::before {
    background: var(--success-color);
}

.stat-views {
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    color: white;
}

.stat-views::before {
    background: var(--info-color);
}

.stat-favorites {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}

.stat-favorites::before {
    background: #ec4899;
}

.stat-card .card-body {
    padding: 1.5rem;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    line-height: 1;
}

.stat-label {
    margin-bottom: 0;
    opacity: 0.9;
    font-weight: 500;
    font-size: 0.9rem;
}

.stat-icon {
    font-size: 2.5rem;
    opacity: 0.7;
}

/* Main Info Card */
.main-info-card {
    border: none;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-md);
    background: white;
}

.section-title {
    color: var(--dark-text);
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0;
}

.cover-image-container {
    position: relative;
    overflow: hidden;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-md);
}

.cover-image {
    width: 100%;
    height: 300px;
    object-fit: cover;
    transition: var(--transition);
}

.cover-image:hover {
    transform: scale(1.05);
}

.event-details-grid {
    margin-top: 2rem;
}

.info-section {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: var(--light-bg);
    border-radius: var(--border-radius);
    border-left: 4px solid var(--primary-color);
}

.info-title {
    color: var(--dark-text);
    font-weight: 600;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
}

.info-content {
    color: var(--medium-text);
}

.date-item, .venue-item {
    margin-bottom: 0.5rem;
    padding: 0.5rem 0;
    border-bottom: 1px solid #e5e7eb;
}

.date-item:last-child, .venue-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.category-badge {
    background: var(--success-color);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 500;
    display: inline-block;
}

.capacity-info, .deadline-info {
    background: white;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    display: inline-block;
    border: 2px solid var(--border-color);
    font-weight: 500;
}

.tags-container {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.tag-badge {
    background: var(--secondary-color);
    color: white;
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.75rem;
    font-weight: 500;
}

.livestream-link {
    color: var(--info-color);
    text-decoration: none;
    font-weight: 500;
}

.livestream-link:hover {
    text-decoration: underline;
}

.description-section {
    margin-top: 2rem;
    padding: 1.5rem;
    background: var(--light-bg);
    border-radius: var(--border-radius);
}

.description-content {
    margin-top: 1rem;
    line-height: 1.6;
    color: var(--dark-text);
}

.short-description {
    font-style: italic;
    font-size: 1.1rem;
    color: var(--medium-text);
}

.full-description {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    border: 1px solid var(--border-color);
}

/* Tickets Table */
.tickets-card {
    border: none;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-md);
    background: white;
    display: flex;
}

.manage-btn {
    border-radius: 6px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.tickets-table {
    margin-bottom: 0;
}

.tickets-table thead th {
    background: var(--light-bg);
    border: none;
    color: var(--dark-text);
    font-weight: 600;
    padding: 1rem;
    border-bottom: 2px solid var(--border-color);
}

.ticket-row {
    transition: var(--transition);
}

.ticket-row:hover {
    background: var(--light-bg);
    transform: translateX(5px);
}

.ticket-row td {
    padding: 1rem;
    vertical-align: middle;
    border-bottom: 1px solid var(--border-color);
}

.ticket-name {
    font-weight: 600;
    color: var(--dark-text);
}

.price-value {
    font-weight: 600;
    color: var(--success-color);
}

.free-ticket {
    background: var(--success-color);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 500;
}

.ticket-status.badge-success {
    background-color: var(--success-color);
    color: white;
}

.ticket-status.badge-secondary {
    background-color: var(--secondary-color);
    color: white;
}

.ticket-action-btn {
    transition: var(--transition);
    border-radius: 6px;
}

.ticket-action-btn:hover {
    transform: scale(1.1);
}

/* Sidebar Cards */
.sidebar-card {
    border: none;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-md);
    background: white;
    margin-bottom: 1.5rem;
}

.action-btn {
    border-radius: 8px;
    font-weight: 500;
    transition: var(--transition);
    padding: 0.75rem 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

/* Team Card */
.team-card .card-body {
    padding: 1rem;
}

.team-member {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: var(--light-bg);
    border-radius: 8px;
    margin-bottom: 1rem;
    transition: var(--transition);
    gap: 1rem;
}

.team-member:last-child {
    margin-bottom: 0;
}

.team-member:hover {
    background: #e5e7eb;
    transform: translateX(5px);
}

.member-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--primary-color);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.member-info {
    flex: 1;
}

.member-name {
    font-weight: 600;
    color: var(--dark-text);
    margin-bottom: 0.25rem;
}

.member-role {
    color: var(--medium-text);
    font-size: 0.875rem;
}

.role-badge {
    background-color: var(--info-color);
    color: white;
    font-size: 0.75rem;
}

/* Activity Card */
.activity-card .card-body {
    padding: 1rem;
}

.timeline {
    position: relative;
}

.timeline-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 1.5rem;
    position: relative;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-marker {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: var(--primary-color);
    margin-right: 1rem;
    margin-top: 0.25rem;
    flex-shrink: 0;
    position: relative;
    z-index: 2;
}

.timeline-item:not(:last-child) .timeline-marker::after {
    content: '';
    position: absolute;
    top: 12px;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 2rem;
    background: var(--border-color);
    z-index: -1;
}

.timeline-content {
    flex: 1;
}

.activity-message {
    margin-bottom: 0.5rem;
    color: var(--dark-text);
    font-size: 0.9rem;
}

.activity-time {
    color: var(--medium-text);
    font-size: 0.8rem;
}

/* System Info Card */
.system-info-card .card-body {
    padding: 1.5rem;
}

.system-info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border-color);
}

.system-info-item:last-child {
    border-bottom: none;
}

.system-info-item strong {
    color: var(--dark-text);
    font-weight: 600;
}

.system-info-item span {
    color: var(--medium-text);
}

.event-id {
    font-family: 'Courier New', monospace;
    background: var(--light-bg);
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.875rem;
}

.recurring-badge {
    background-color: var(--info-color);
    color: white;
    margin-top: 0.5rem;
}

/* Empty States */
.empty-state {
    text-align: center;
    padding: 2rem 1rem;
    color: var(--medium-text);
    font-style: italic;
}

/* Responsive Design */
@media (max-width: 768px) {
    .event-header-card .card-header {
        flex-direction: column;
        gap: 1rem;
    }
    
    .action-buttons {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-action {
        width: 100%;
        justify-content: center;
    }
    
    .event-details-grid {
        margin-top: 1rem;
    }
    
    .info-section {
        margin-bottom: 1rem;
        padding: 1rem;
    }
    
    .stat-card {
        margin-bottom: 1rem;
    }
    
    .cover-image {
        height: 200px;
    }
    
    .team-member {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
    
    .member-info {
        text-align: center;
    }
}

@media (max-width: 576px) {
    .event-details-page {
        padding: 10px 0;
    }
    
    .event-title {
        font-size: 1.5rem;
    }
    
    .stat-number {
        font-size: 1.5rem;
    }
    
    .stat-icon {
        font-size: 2rem;
    }
    
    .info-section {
        padding: 0.75rem;
    }
    
    .description-section {
        padding: 1rem;
    }
    
    .tickets-table {
        font-size: 0.875rem;
    }
    
    .tickets-table th,
    .tickets-table td {
        padding: 0.75rem 0.5rem;
    }
}
</style>
@endsection
