@extends('layouts.organizer')

@section('title', 'Gestion des billets')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title mb-0">Gestion des billets</h3>
                        <small class="text-muted">{{ $event->title }}</small>
                    </div>
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addTicketTypeModal">
                            <i class="fas fa-plus"></i> Nouveau type
                        </button>
                        <a href="{{ route('organizer.events.show', $event->id) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques des ventes -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title">{{ $totalTicketsSold }}</h5>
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
                            <h5 class="card-title">{{ number_format($totalRevenue, 2) }} €</h5>
                            <p class="card-text">Revenus totaux</p>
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
                            <h5 class="card-title">{{ $totalTicketsAvailable }}</h5>
                            <p class="card-text">Billets disponibles</p>
                        </div>
                        <i class="fas fa-warehouse fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title">{{ $pendingOrders }}</h5>
                            <p class="card-text">Commandes en attente</p>
                        </div>
                        <i class="fas fa-hourglass-half fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Types de billets -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Types de billets</h4>
                </div>
                <div class="card-body">
                    @if($ticketTypes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Prix</th>
                                        <th>Disponible</th>
                                        <th>Vendu</th>
                                        <th>Ventes</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ticketTypes as $ticketType)
                                        <tr>
                                            <td>
                                                <strong>{{ $ticketType->name }}</strong>
                                                @if($ticketType->description)
                                                    <br><small class="text-muted">{{ Str::limit($ticketType->description, 50) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($ticketType->price > 0)
                                                    <strong>{{ number_format($ticketType->price, 2) }} {{ $ticketType->currency }}</strong>
                                                @else
                                                    <span class="badge badge-success">Gratuit</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($ticketType->quantity_available)
                                                    {{ $ticketType->quantity_available - $ticketType->quantity_sold }}
                                                @else
                                                    <span class="text-success">Illimité</span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ $ticketType->quantity_sold }}</strong>
                                                @if($ticketType->quantity_available)
                                                    <small class="text-muted">
                                                        / {{ $ticketType->quantity_available }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($ticketType->sale_start_date && $ticketType->sale_end_date)
                                                    <small>
                                                        {{ $ticketType->sale_start_date->format('d/m/Y') }} -
                                                        {{ $ticketType->sale_end_date->format('d/m/Y') }}
                                                    </small>
                                                @else
                                                    <span class="text-muted">Toujours</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $statusColor = match($ticketType->status) {
                                                        'active' => 'success',
                                                        'sold_out' => 'danger',
                                                        'inactive' => 'secondary',
                                                        default => 'secondary'
                                                    };
                                                @endphp
                                                <span class="badge badge-{{ $statusColor }}">
                                                    {{ ucfirst($ticketType->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-sm btn-info"
                                                            onclick="editTicketType({{ $ticketType->id }})">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-warning"
                                                            onclick="toggleTicketStatus({{ $ticketType->id }})">
                                                        <i class="fas fa-toggle-{{ $ticketType->status == 'active' ? 'on' : 'off' }}"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                            onclick="deleteTicketType({{ $ticketType->id }})">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-ticket-alt fa-3x text-muted mb-3"></i>
                            <h5>Aucun type de billet</h5>
                            <p class="text-muted">Créez votre premier type de billet pour commencer à vendre.</p>
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addTicketTypeModal">
                                <i class="fas fa-plus"></i> Créer un type de billet
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Commandes récentes -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Commandes récentes</h4>
                    <a href="{{ route('organizer.orders.index', ['event' => $event->id]) }}" class="btn btn-sm btn-outline-primary">
                        Voir toutes
                    </a>
                </div>
                <div class="card-body">
                    @if($recentOrders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Numéro</th>
                                        <th>Client</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOrders as $order)
                                        <tr>
                                            <td>{{ $order->order_number }}</td>
                                            <td>{{ $order->user->first_name }} {{ $order->user->last_name }}</td>
                                            <td>{{ number_format($order->total_amount, 2) }} {{ $order->currency }}</td>
                                            <td>
                                                @php
                                                    $statusColor = match($order->status) {
                                                        'completed' => 'success',
                                                        'pending' => 'warning',
                                                        'failed' => 'danger',
                                                        'refunded' => 'info',
                                                        default => 'secondary'
                                                    };
                                                @endphp
                                                <span class="badge badge-{{ $statusColor }}">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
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
                    @else
                        <p class="text-muted text-center">Aucune commande pour le moment</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ajout/Modification Type de Billet -->
<div class="modal fade" id="addTicketTypeModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="ticketTypeForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Nouveau type de billet</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="event_id" value="{{ $event->id }}">
                    <input type="hidden" name="ticket_type_id" id="ticket_type_id">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Nom du billet *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="price">Prix *</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required>
                                    <div class="input-group-append">
                                        <select class="form-control" name="currency" id="currency">
                                            <option value="EUR">EUR</option>
                                            <option value="USD">USD</option>
                                            <option value="GBP">GBP</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quantity_available">Quantité disponible</label>
                                <input type="number" class="form-control" id="quantity_available" name="quantity_available" min="1">
                                <small class="form-text text-muted">Laissez vide pour illimité</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="access_type">Type d'accès</label>
                                <select class="form-control" id="access_type" name="access_type">
                                    <option value="physical">Physique</option>
                                    <option value="virtual">Virtuel</option>
                                    <option value="both">Les deux</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sale_start_date">Début des ventes</label>
                                <input type="datetime-local" class="form-control" id="sale_start_date" name="sale_start_date">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sale_end_date">Fin des ventes</label>
                                <input type="datetime-local" class="form-control" id="sale_end_date" name="sale_end_date">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="min_quantity_per_order">Quantité minimum par commande</label>
                                <input type="number" class="form-control" id="min_quantity_per_order" name="min_quantity_per_order" min="1" value="1">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="max_quantity_per_order">Quantité maximum par commande</label>
                                <input type="number" class="form-control" id="max_quantity_per_order" name="max_quantity_per_order" min="1">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ticketTypeForm = document.getElementById('ticketTypeForm');
    const modal = document.getElementById('addTicketTypeModal');

    // Réinitialiser le formulaire à l'ouverture du modal
    $(modal).on('show.bs.modal', function (e) {
        if (!e.relatedTarget || !e.relatedTarget.dataset.edit) {
            ticketTypeForm.reset();
            document.getElementById('ticket_type_id').value = '';
            document.querySelector('.modal-title').textContent = 'Nouveau type de billet';
            ticketTypeForm.action = '{{ route("organizer.ticket-types.store") }}';
        }
    });

    // Soumettre le formulaire
    ticketTypeForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const ticketTypeId = document.getElementById('ticket_type_id').value;

        let url = '{{ route("organizer.ticket-types.store") }}';
        let method = 'POST';

        if (ticketTypeId) {
            url = `/organizer/ticket-types/${ticketTypeId}`;
            method = 'PUT';
            formData.append('_method', 'PUT');
        }

        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de l\'enregistrement');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de l\'enregistrement');
        });
    });
});

function editTicketType(id) {
    fetch(`/organizer/ticket-types/${id}`)
        .then(response => response.json())
        .then(data => {
            // Remplir le formulaire avec les données
            document.getElementById('ticket_type_id').value = data.id;
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description || '';
            document.getElementById('price').value = data.price;
            document.getElementById('currency').value = data.currency;
            document.getElementById('quantity_available').value = data.quantity_available || '';
            document.getElementById('access_type').value = data.access_type;
            document.getElementById('min_quantity_per_order').value = data.min_quantity_per_order;
            document.getElementById('max_quantity_per_order').value = data.max_quantity_per_order || '';

            if (data.sale_start_date) {
                document.getElementById('sale_start_date').value = new Date(data.sale_start_date).toISOString().slice(0, 16);
            }
            if (data.sale_end_date) {
                document.getElementById('sale_end_date').value = new Date(data.sale_end_date).toISOString().slice(0, 16);
            }

            document.querySelector('.modal-title').textContent = 'Modifier le type de billet';
            $('#addTicketTypeModal').modal('show');
        });
}

function toggleTicketStatus(id) {
    if (confirm('Êtes-vous sûr de vouloir changer le statut de ce type de billet ?')) {
        fetch(`/organizer/ticket-types/${id}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}

function deleteTicketType(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce type de billet ? Cette action est irréversible.')) {
        fetch(`/organizer/ticket-types/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}
</script>

<style>
.opacity-75 {
    opacity: 0.75;
}
</style>
@endsection
