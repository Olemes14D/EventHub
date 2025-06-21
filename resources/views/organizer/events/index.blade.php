@extends('layouts.organizer')

@section('title', 'Mes Événements')

@section('content')

<style>
    /* Conteneur principal */
    .container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1rem;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
    }

    /* En-tête */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }
    .header h1 {
        font-size: 2rem;
        font-weight: 700;
    }
    .btn-primary {
        background-color: #4f46e5;
        color: white;
        padding: 0.6rem 1.2rem;
        border: none;
        border-radius: 0.4rem;
        cursor: pointer;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: background-color 0.3s ease;
        text-decoration: none;
    }
    .btn-primary:hover {
        background-color: #4338ca;
    }

    /* Formulaire filtres */
    form.filters {
        display: flex;
        gap: 1rem;
        flex-wrap: nowrap;
        margin-bottom: 2rem;
        align-items: center;
    }
    form.filters select,
    form.filters input[type="text"] {
        padding: 0.5rem 0.8rem;
        border: 1px solid #ccc;
        border-radius: 0.4rem;
        font-size: 1rem;
        flex-shrink: 0;
    }
    form.filters select {
        width: 160px;
    }
    form.filters input[type="text"] {
        flex-grow: 1;
        min-width: 200px;
    }
    form.filters button {
        background-color: transparent;
        border: 2px solid #4f46e5;
        color: #4f46e5;
        padding: 0.5rem 1rem;
        border-radius: 0.4rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    form.filters button:hover {
        background-color: #4f46e5;
        color: white;
    }

    /* Liste événements en carte */
    .event-list {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    .event-card {
        display: flex;
        background: white;
        border-radius: 0.6rem;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        overflow: hidden;
        padding: 1rem;
        align-items: center;
    }
    .event-image {
        flex-shrink: 0;
        width: 100px;
        height: 100px;
        border-radius: 0.5rem;
        background: #f0f0f0;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #aaa;
        font-size: 2rem;
        margin-right: 1rem;
    }
    .event-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Infos principales */
    .event-info {
        flex-grow: 1;
        min-width: 0;
    }
    .event-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 0.2rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .event-desc {
        font-style: italic;
        color: #666;
        margin-bottom: 0.5rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .event-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        font-size: 0.9rem;
        color: #555;
    }
    .event-meta span {
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }
    .event-meta i {
        color: #4f46e5;
        min-width: 16px;
        text-align: center;
    }

    /* Inscriptions */
    .event-registrations {
        margin-top: 0.5rem;
        font-weight: 600;
        color: #4f46e5;
    }

    /* Statut */
    .event-status {
        margin-left: 1rem;
        flex-shrink: 0;
    }
    .badge {
        padding: 0.3rem 0.8rem;
        border-radius: 9999px;
        font-size: 0.85rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-draft {
        background-color: #e5e7eb;
        color: #6b7280;
    }
    .badge-published {
        background-color: #d1fae5;
        color: #047857;
    }
    .badge-cancelled {
        background-color: #fee2e2;
        color: #b91c1c;
    }
    .badge-completed {
        background-color: #dbeafe;
        color: #2563eb;
    }

    /* Actions */
    .event-actions {
        margin-left: 1rem;
        flex-shrink: 0;
        display: flex;
        gap: 0.6rem;
    }
    .event-actions button,
    .event-actions a {
        border: none;
        background: transparent;
        cursor: pointer;
        font-size: 1.1rem;
        color: #4f46e5;
        transition: color 0.3s ease;
        padding: 0.3rem;
        border-radius: 0.3rem;
    }
    .event-actions a:hover,
    .event-actions button:hover {
        color: #3730a3;
    }
    .event-actions .btn-publish {
        color: #16a34a;
    }
    .event-actions .btn-publish:hover {
        color: #14532d;
    }
    .event-actions .btn-delete {
        color: #dc2626;
    }
    .event-actions .btn-delete:hover {
        color: #991b1b;
    }

    /* Message aucun événement */
    .no-events {
        text-align: center;
        color: #999;
        margin-top: 4rem;
    }
    .no-events i {
        font-size: 4rem;
        margin-bottom: 1rem;
    }
    .no-events h2 {
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
    }
    .no-events a {
        margin-top: 1rem;
        display: inline-block;
        background-color: #4f46e5;
        color: white;
        padding: 0.7rem 1.5rem;
        border-radius: 0.5rem;
        text-decoration: none;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }
    .no-events a:hover {
        background-color: #4338ca;
    }

    /* Responsive */
    @media (max-width: 700px) {
        form.filters {
            flex-wrap: wrap;
        }
        form.filters select,
        form.filters input[type="text"],
        form.filters button {
            flex: 1 1 100%;
            max-width: 100%;
        }
        .event-card {
            flex-direction: column;
            align-items: flex-start;
        }
        .event-image {
            width: 100%;
            height: 180px;
            margin-bottom: 1rem;
        }
        .event-status, .event-actions {
            margin-left: 0;
            margin-top: 0.75rem;
        }
        .event-actions {
            justify-content: flex-start;
        }
    }
</style>

<div class="container">
    <div class="header">
        <h1>Mes Événements</h1>
        <a href="{{ route('organizer.events.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Nouvel Événement
        </a>
    </div>

    <form method="GET" action="{{ route('organizer.events.index') }}" class="filters" novalidate>
        <select name="status" onchange="this.form.submit()">
            <option value="">Tous les statuts</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Publié</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Terminé</option>
        </select>

        <select name="category" onchange="this.form.submit()">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <input type="text" name="search" placeholder="Rechercher..." value="{{ request('search') }}" />

        <button type="submit">
            <i class="fas fa-filter"></i> Filtrer
        </button>
    </form>

    @if($events->count() > 0)
        <div class="event-list">
            @foreach($events as $event)
                <div class="event-card">
                    <div class="event-image">
                        @if($event->cover_image)
                            <img src="{{ asset('storage/' . $event->cover_image) }}" alt="{{ $event->title }}">
                        @else
                            <i class="fas fa-image"></i>
                        @endif
                    </div>
                    <div class="event-info">
                        <div class="event-title" title="{{ $event->title }}">{{ $event->title }}</div>
                        <div class="event-desc" title="{{ $event->short_description }}">{{ Str::limit($event->short_description, 70) }}</div>

                        <div class="event-meta">
                            <span><i class="fas fa-tag"></i> {{ $event->category->name }}</span>
                            <span><i class="fas fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($event->start_date)->format('d/m/Y H:i') }}</span>
                            <span>
                                @if($event->venue_type === 'physical')
                                    <i class="fas fa-map-marker-alt"></i> {{ $event->venue_city }}
                                @elseif($event->venue_type === 'virtual')
                                    <i class="fas fa-globe"></i> En ligne
                                @else
                                    <i class="fas fa-globe-americas"></i> Hybride
                                @endif
                            </span>
                        </div>
                        <div class="event-registrations">
                            Inscriptions : <strong>{{ $event->tickets_count }}</strong>
                            @if($event->max_capacity)
                                / {{ $event->max_capacity }} ({{ number_format(($event->tickets_count / $event->max_capacity) * 100, 1) }}%)
                            @endif
                        </div>
                    </div>

                    <div class="event-status">
                        @switch($event->status)
                            @case('draft')
                                <span class="badge badge-draft">Brouillon</span>
                                @break
                            @case('published')
                                <span class="badge badge-published">Publié</span>
                                @break
                            @case('cancelled')
                                <span class="badge badge-cancelled">Annulé</span>
                                @break
                            @case('completed')
                                <span class="badge badge-completed">Terminé</span>
                                @break
                        @endswitch
                    </div>

                    <div class="event-actions">
                        <a href="{{ route('organizer.events.show', $event) }}" title="Voir"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('organizer.events.edit', $event) }}" title="Modifier"><i class="fas fa-edit"></i></a>
                        @if($event->status === 'draft')
                            <button type="button" class="btn-publish" onclick="publishEvent({{ $event->id }})" title="Publier">
                                <i class="fas fa-play"></i>
                            </button>
                        @endif
                        <button type="button" class="btn-delete" onclick="deleteEvent({{ $event->id }})" title="Supprimer">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-top: 2rem;">
            {{ $events->withQueryString()->links() }}
        </div>
    @else
        <div class="no-events">
            <i class="fas fa-calendar-plus"></i>
            <h2>Aucun événement trouvé</h2>
            <p>Commencez par créer votre premier événement.</p>
            <a href="{{ route('organizer.events.create') }}">Créer un événement</a>
        </div>
    @endif
</div>

@endsection

@section('scripts')
<script>
    function deleteEvent(eventId) {
        if (confirm('Êtes-vous sûr de vouloir supprimer cet événement ? Cette action est irréversible.')) {
            fetch(`/organizer/events/${eventId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    location.reload();
                } else {
                    alert('Erreur lors de la suppression');
                }
            });
        }
    }

    function publishEvent(eventId) {
        if (confirm('Êtes-vous sûr de vouloir publier cet événement ?')) {
            fetch(`/organizer/events/${eventId}/publish`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    location.reload();
                } else {
                    alert('Erreur lors de la publication');
                }
            });
        }
    }
</script>
@endsection
