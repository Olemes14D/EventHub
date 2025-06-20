@extends('layouts.organizer')

@section('title', 'Détails de l\'événement')

@section('content')
<div class="container-fluid">
    <!-- En-tête avec actions rapides -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title mb-0">{{ $event->title }}</h3>
                        <small class="text-muted">
                            <span class="badge badge-{{ $event->status == 'published' ? 'success' : ($event->status == 'draft' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($event->status) }}
                            </span>
                            <span class="badge badge-info">{{ ucfirst($event->visibility) }}</span>
                            @if($event->featured)
                                <span class="badge badge-primary">Mis en avant</span>
                            @endif
                        </small>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('organizer.events.edit', $event->id) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="{{ route('organizer.tickets.manage', $event->id) }}" class="btn btn-success">
                            <i class="fas fa-ticket-alt"></i> Billets
                        </a>
                        <a href="{{ route('organizer.events.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title">{{ $totalTicketsSold ?? 0 }}</h5>
                            <p class="card-text">Billets vendus</p>
                        </div>
                        <i class="fas fa-ticket-alt fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title">{{ number_format($totalRevenue ?? 0, 2) }} €</h5>
                            <p class="card-text">Revenus</p>
                        </div>
                        <i class="fas fa-euro-sign fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title">{{ $totalViews ?? 0 }}</h5>
                            <p class="card-text">Vues</p>
                        </div>
                        <i class="fas fa-eye fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title">{{ $totalFavorites ?? 0 }}</h5>
                            <p class="card-text">Favoris</p>
                        </div>
                        <i class="fas fa-heart fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Informations de l'événement</h4>
                </div>
                <div class="card-body">
                    @if($event->cover_image)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $event->cover_image) }}"
                                 alt="{{ $event->title }}" class="img-fluid rounded">
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-calendar-alt text-primary"></i> Date et heure</h6>
                            <p class="mb-3">
                                <strong>Début:</strong> {{ $event->start_date->format('d/m/Y H:i') }}<br>
                                @if($event->end_date)
                                    <strong>Fin:</strong> {{ $event->end_date->format('d/m/Y H:i') }}
                                @endif
                            </p>

                            <h6><i class="fas fa-map-marker-alt text-danger"></i> Lieu</h6>
                            <p class="mb-3">
                                <strong>Type:</strong> {{ ucfirst($event->venue_type) }}<br>
                                @if($event->venue_name)
                                    <strong>Nom:</strong> {{ $event->venue_name }}<br>
                                @endif
                                @if($event->venue_address)
                                    <strong>Adresse:</strong> {{ $event->venue_address }}<br>
                                @endif
                                @if($event->venue_city && $event->venue_country)
                                    <strong>Ville:</strong> {{ $event->venue_city }}, {{ $event->venue_country }}
                                @endif
                                @if($event->livestream_url)
                                    <br><strong>URL de diffusion:</strong>
                                    <a href="{{ $event->livestream_url }}" target="_blank">{{ $event->livestream_url }}</a>
                                @endif
                            </p>
                        </div>

                        <div class="col-md-6">
                            <h6><i class="fas fa-tag text-success"></i> Catégorie</h6>
                            <p class="mb-3">{{ $event->category->name ?? 'Non définie' }}</p>

                            @if($event->max_capacity)
                                <h6><i class="fas fa-users text-info"></i> Capacity</h6>
                                <p class="mb-3">{{ $event->max_capacity }} personnes</p>
                            @endif

                            @if($event->registration_deadline)
                                <h6><i class="fas fa-clock text-warning"></i> Limite d'inscription</h6>
                                <p class="mb-3">{{ $event->registration_deadline->format('d/m/Y H:i') }}</p>
                            @endif

                            @if(!empty($event->tags) && count($event->tags) > 0)
                                <h6><i class="fas fa-hashtag text-secondary"></i> Tags</h6>
                                <p class="mb-3">
                                    @foreach($event->tags as $tag)
                                        <span class="badge badge-secondary">{{ $tag }}</span>
                                    @endforeach
                                </p>
                            @endif
                        </div>
                    </div>

                    @if($event->short_description)
                        <h6><i class="fas fa-info-circle text-info"></i> Description courte</h6>
                        <p class="mb-3">{{ $event->short_description }}</p>
                    @endif

                    @if($event->description)
                        <h6><i class="fas fa-align-left text-secondary"></i> Description complète</h6>
                        <div class="mb-3">
                            {!! nl2br(e($event->description)) !!}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Types de billets -->
            @if($event->ticketTypes->count() > 0)
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Types de billets</h4>
                        <a href="{{ route('organizer.tickets.manage', $event->id) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-cog"></i> Gérer
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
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
                                        <tr>
                                            <td>{{ $ticketType->name }}</td>
                                            <td>
                                                @if($ticketType->price > 0)
                                                    {{ number_format($ticketType->price, 2) }} {{ $ticketType->currency }}
                                                @else
                                                    Gratuit
                                                @endif
                                            </td>
                                            <td>{{ $ticketType->quantity_available ?? 'Illimité' }}</td>
                                            <td>{{ $ticketType->quantity_sold ?? 0 }}</td>
                                            <td>
                                                <span class="badge badge-{{ $ticketType->status == 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($ticketType->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-info">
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
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Actions rapides</h5>
                </div>
                <div class="card-body">
                    {{-- <a href="{{ route('organizer.participants.index', ['event' => $event->id]) }}"
                       class="btn btn-outline-primary btn-block mb-2">
                        <i class="fas fa-users"></i> Voir les participants
                    </a> --}}
                    <a href="{{ route('organizer.messages.create', ['event' => $event->id]) }}"
                       class="btn btn-outline-info btn-block mb-2">
                        <i class="fas fa-envelope"></i> Envoyer un message
                    </a>
                    @if($event->venue_type != 'physical')
                        <a href="{{ route('organizer.livestreaming.index', ['event' => $event->id]) }}"
                           class="btn btn-outline-warning btn-block mb-2">
                            <i class="fas fa-video"></i> Diffusion en direct
                        </a>
                    @endif
                    <a href="#" class="btn btn-outline-success btn-block mb-2">
                        <i class="fas fa-download"></i> Rapport PDF
                    </a>
                </div>
            </div>

            <!-- Équipe de l'événement -->
            @if($event->team->count() > 0)
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title">Équipe</h5>
                        <a href="{{ route('organizer.team.manage', $event->id) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-cog"></i> Gérer
                        </a>
                    </div>
                    <div class="card-body">
                        @if($event->team->isNotEmpty())
                            @foreach($event->team as $member)
                                <div class="d-flex align-items-center mb-2">
                                    <div class="flex-grow-1">
                                        <strong>{{ $member->first_name }} {{ $member->last_name }}</strong><br>
                                        <small class="text-muted">{{ ucfirst($member->pivot->role) }}</small>
                                    </div>
                                    <span class="badge badge-secondary">{{ ucfirst($member->pivot->role) }}</span>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted">Aucun membre dans l’équipe pour le moment.</p>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Activité récente -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title">Activité récente</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @forelse($recentActivity ?? [] as $activity)
                            <div class="timeline-item">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <p class="mb-1">{{ $activity['message'] }}</p>
                                    <small class="text-muted">{{ $activity['created_at'] }}</small>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">Aucune activité récente</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Informations système -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title">Informations système</h5>
                </div>
                <div class="card-body">
                    <p><strong>Créé le:</strong><br>{{ $event->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Modifié le:</strong><br>{{ $event->updated_at->format('d/m/Y H:i') }}</p>
                    <p><strong>ID:</strong> {{ $event->id }}</p>
                    @if($event->is_recurring)
                        <p><span class="badge badge-info">Événement récurrent</span></p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 20px;
}

.timeline-item {
    position: relative;
    margin-bottom: 15px;
}

.timeline-marker {
    position: absolute;
    left: -24px;
    top: 5px;
    width: 8px;
    height: 8px;
    background: #007bff;
    border-radius: 50%;
}

.timeline-marker::before {
    content: '';
    position: absolute;
    left: 3px;
    top: 15px;
    width: 2px;
    height: 20px;
    background: #dee2e6;
}

.timeline-item:last-child .timeline-marker::before {
    display: none;
}

.opacity-75 {
    opacity: 0.75;
}
</style>
@endsection
