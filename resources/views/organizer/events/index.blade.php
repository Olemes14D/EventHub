@extends('layouts.organizer')

@section('title', 'Mes Événements')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Mes Événements</h3>
                    <a href="{{ route('organizer.events.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouvel Événement
                    </a>
                </div>

                <div class="card-body">
                    <!-- Filtres -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <select class="form-control" id="status-filter">
                                <option value="">Tous les statuts</option>
                                <option value="draft">Brouillon</option>
                                <option value="published">Publié</option>
                                <option value="cancelled">Annulé</option>
                                <option value="completed">Terminé</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" id="category-filter">
                                <option value="">Toutes les catégories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" placeholder="Rechercher..." id="search-input">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-outline-secondary" type="button" id="filter-btn">
                                <i class="fas fa-filter"></i> Filtrer
                            </button>
                        </div>
                    </div>

                    <!-- Tableau des événements -->
                    <div class="table-responsive">
                        <table class="table table-striped" id="events-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Titre</th>
                                    <th>Catégorie</th>
                                    <th>Date</th>
                                    <th>Lieu</th>
                                    <th>Statut</th>
                                    <th>Inscriptions</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($events as $event)
                                <tr>
                                    <td>
                                        @if($event->cover_image)
                                            <img src="{{ asset('storage/' . $event->cover_image) }}"
                                                 alt="{{ $event->title }}"
                                                 class="img-thumbnail"
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center"
                                                 style="width: 60px; height: 60px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $event->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::limit($event->short_description, 50) }}</small>
                                    </td>
                                    <td>
                                        <span class="badge badge-info">{{ $event->category->name }}</span>
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar"></i>
                                        {{ \Carbon\Carbon::parse($event->start_date)->format('d/m/Y H:i') }}
                                        @if($event->end_date)
                                            <br><small class="text-muted">au {{ \Carbon\Carbon::parse($event->end_date)->format('d/m/Y H:i') }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($event->venue_type === 'physical')
                                            <i class="fas fa-map-marker-alt"></i> {{ $event->venue_city }}
                                        @elseif($event->venue_type === 'virtual')
                                            <i class="fas fa-globe"></i> En ligne
                                        @else
                                            <i class="fas fa-globe"></i> Hybride
                                        @endif
                                    </td>
                                    <td>
                                        @switch($event->status)
                                            @case('draft')
                                                <span class="badge badge-secondary">Brouillon</span>
                                                @break
                                            @case('published')
                                                <span class="badge badge-success">Publié</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge badge-danger">Annulé</span>
                                                @break
                                            @case('completed')
                                                <span class="badge badge-primary">Terminé</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <strong>{{ $event->tickets_count }}</strong>
                                        @if($event->max_capacity)
                                            / {{ $event->max_capacity }}
                                        @endif
                                        <br>
                                        <small class="text-muted">
                                            {{ number_format(($event->tickets_count / ($event->max_capacity ?: 1)) * 100, 1) }}%
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('organizer.events.show', $event) }}"
                                               class="btn btn-sm btn-outline-info" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('organizer.events.edit', $event) }}"
                                               class="btn btn-sm btn-outline-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($event->status === 'draft')
                                                <button class="btn btn-sm btn-outline-success"
                                                        onclick="publishEvent({{ $event->id }})" title="Publier">
                                                    <i class="fas fa-play"></i>
                                                </button>
                                            @endif
                                            <button class="btn btn-sm btn-outline-danger"
                                                    onclick="deleteEvent({{ $event->id }})" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-calendar-plus fa-3x text-muted mb-3"></i>
                                        <h5>Aucun événement trouvé</h5>
                                        <p class="text-muted">Commencez par créer votre premier événement</p>
                                        <a href="{{ route('organizer.events.create') }}" class="btn btn-primary">
                                            Créer un événement
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $events->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir supprimer cet événement ? Cette action est irréversible.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Supprimer</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let eventToDelete = null;

function deleteEvent(eventId) {
    eventToDelete = eventId;
    $('#deleteModal').modal('show');
}

function publishEvent(eventId) {
    if (confirm('Êtes-vous sûr de vouloir publier cet événement ?')) {
        fetch(`/organizer/events/${eventId}/publish`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la publication');
            }
        });
    }
}

document.getElementById('confirmDelete').addEventListener('click', function() {
    if (eventToDelete) {
        fetch(`/organizer/events/${eventToDelete}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la suppression');
            }
        });
    }
    $('#deleteModal').modal('hide');
});

// Filtrage en temps réel
document.getElementById('filter-btn').addEventListener('click', function() {
    const status = document.getElementById('status-filter').value;
    const category = document.getElementById('category-filter').value;
    const search = document.getElementById('search-input').value;

    const params = new URLSearchParams();
    if (status) params.append('status', status);
    if (category) params.append('category', category);
    if (search) params.append('search', search);

    window.location.href = `${window.location.pathname}?${params.toString()}`;
});
</script>
@endsection
