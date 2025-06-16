@extends('layouts.organizer')

@section('title', 'Gestion des Messages')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Messages</h1>
            <p class="mb-0 text-muted">Gérez vos conversations avec les participants</p>
        </div>
        <a href="{{ route('organizer.messages.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouveau Message
        </a>
    </div>

    <!-- Filtres -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('organizer.messages.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Type de message</label>
                    <select name="message_type" class="form-select">
                        <option value="">Tous les types</option>
                        <option value="direct" {{ request('message_type') == 'direct' ? 'selected' : '' }}>Direct</option>
                        <option value="event_inquiry" {{ request('message_type') == 'event_inquiry' ? 'selected' : '' }}>Demande d'événement</option>
                        <option value="support" {{ request('message_type') == 'support' ? 'selected' : '' }}>Support</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Événement</label>
                    <select name="event_id" class="form-select">
                        <option value="">Tous les événements</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                {{ $event->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select name="status" class="form-select">
                        <option value="">Tous</option>
                        <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>Non lus</option>
                        <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Lus</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-flex align-items-end">
                        <button type="submit" class="btn btn-outline-primary me-2">
                            <i class="fas fa-filter"></i> Filtrer
                        </button>
                        <a href="{{ route('organizer.messages.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Messages Total
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalMessages }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-envelope fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Non Lus
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $unreadMessages }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-envelope-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Cette Semaine
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $weekMessages }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-week fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Taux de Réponse
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $responseRate }}%</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-reply fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des Messages -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Liste des Messages</h6>
            <div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow">
                    <a class="dropdown-item" href="#" onclick="markAllAsRead()">
                        <i class="fas fa-check fa-sm fa-fw mr-2 text-gray-400"></i>
                        Marquer tout comme lu
                    </a>
                    <a class="dropdown-item" href="#" onclick="exportMessages()">
                        <i class="fas fa-download fa-sm fa-fw mr-2 text-gray-400"></i>
                        Exporter
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($messages->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" id="messagesTable">
                        <thead>
                            <tr>
                                <th width="5%">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th>Expéditeur</th>
                                <th>Sujet</th>
                                <th>Événement</th>
                                <th>Type</th>
                                <th>Statut</th>
                                <th>Date</th>
                                <th width="10%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($messages as $message)
                                <tr class="{{ !$message->is_read ? 'table-warning' : '' }}">
                                    <td>
                                        <input type="checkbox" name="message_ids[]" value="{{ $message->id }}">
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($message->sender->profile_picture)
                                                <img src="{{ asset('storage/' . $message->sender->profile_picture) }}"
                                                     class="rounded-circle me-2" width="30" height="30">
                                            @else
                                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2"
                                                     style="width: 30px; height: 30px; font-size: 12px;">
                                                    {{ strtoupper(substr($message->sender->first_name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-weight-bold">{{ $message->sender->first_name }} {{ $message->sender->last_name }}</div>
                                                <small class="text-muted">{{ $message->sender->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $message->subject }}</div>
                                        <small class="text-muted">{{ Str::limit($message->content, 100) }}</small>
                                    </td>
                                    <td>
                                        @if($message->event)
                                            <a href="{{ route('organizer.events.show', $message->event) }}"
                                               class="text-decoration-none">
                                                {{ $message->event->title }}
                                            </a>
                                        @else
                                            <span class="text-muted">Aucun</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $message->message_type == 'direct' ? 'primary' : ($message->message_type == 'event_inquiry' ? 'info' : 'warning') }}">
                                            {{ ucfirst(str_replace('_', ' ', $message->message_type)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($message->is_read)
                                            <span class="badge badge-success">Lu</span>
                                        @else
                                            <span class="badge badge-warning">Non lu</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>{{ $message->created_at->format('d/m/Y') }}</div>
                                        <small class="text-muted">{{ $message->created_at->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                    onclick="viewMessage({{ $message->id }})"
                                                    data-toggle="tooltip" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-success"
                                                    onclick="replyMessage({{ $message->id }})"
                                                    data-toggle="tooltip" title="Répondre">
                                                <i class="fas fa-reply"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                    onclick="deleteMessage({{ $message->id }})"
                                                    data-toggle="tooltip" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        Affichage de {{ $messages->firstItem() }} à {{ $messages->lastItem() }}
                        sur {{ $messages->total() }} résultats
                    </div>
                    {{ $messages->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-gray-300 mb-3"></i>
                    <h5 class="text-gray-600">Aucun message trouvé</h5>
                    <p class="text-muted">Les messages de vos participants apparaîtront ici.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal de visualisation -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="messageModalTitle">Message</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="messageModalBody">
                <!-- Contenu chargé dynamiquement -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="replyFromModal()">Répondre</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialiser les tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Sélection multiple
    $('#selectAll').change(function() {
        $('input[name="message_ids[]"]').prop('checked', this.checked);
    });
});

function viewMessage(messageId) {
    $.get(`/organizer/messages/${messageId}`, function(data) {
        $('#messageModalTitle').text(data.subject);
        $('#messageModalBody').html(`
            <div class="mb-3">
                <strong>De:</strong> ${data.sender_name} (${data.sender_email})<br>
                <strong>Date:</strong> ${data.created_at}<br>
                <strong>Type:</strong> ${data.message_type}<br>
                ${data.event ? `<strong>Événement:</strong> ${data.event.title}<br>` : ''}
            </div>
            <div class="border-top pt-3">
                ${data.content}
            </div>
        `);
        $('#messageModal').modal('show');

        // Marquer comme lu
        if (!data.is_read) {
            markAsRead(messageId);
        }
    });
}

function replyMessage(messageId) {
    window.location.href = `/organizer/messages/create?reply_to=${messageId}`;
}

function replyFromModal() {
    $('#messageModal').modal('hide');
    // Récupérer l'ID depuis le modal ou une variable globale
    replyMessage(currentMessageId);
}

function deleteMessage(messageId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce message ?')) {
        $.ajax({
            url: `/organizer/messages/${messageId}`,
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(result) {
                location.reload();
            },
            error: function(xhr) {
                alert('Erreur lors de la suppression');
            }
        });
    }
}

function markAsRead(messageId) {
    $.post(`/organizer/messages/${messageId}/mark-read`, {
        _token: $('meta[name="csrf-token"]').attr('content')
    });
}

function markAllAsRead() {
    if (confirm('Marquer tous les messages comme lus ?')) {
        $.post('/organizer/messages/mark-all-read', {
            _token: $('meta[name="csrf-token"]').attr('content')
        }, function() {
            location.reload();
        });
    }
}

function exportMessages() {
    window.location.href = '/organizer/messages/export?' + $('#filterForm').serialize();
}

let currentMessageId = null;
</script>
@endpush
