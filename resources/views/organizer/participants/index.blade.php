@extends('layouts.organizer')

@section('title', 'Gestion des Participants')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Participants</h1>
        <div class="flex space-x-3">
            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-download mr-2"></i>Exporter
            </button>
            <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-envelope mr-2"></i>Message groupé
            </button>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-64">
                <label class="block text-sm font-medium text-gray-700 mb-1">Événement</label>
                <select name="event_id" class="w-full border border-gray-300 rounded-md px-3 py-2">
                    <option value="">Tous les événements</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                            {{ $event->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1 min-w-48">
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut ticket</label>
                <select name="ticket_status" class="w-full border border-gray-300 rounded-md px-3 py-2">
                    <option value="">Tous</option>
                    <option value="valid" {{ request('ticket_status') == 'valid' ? 'selected' : '' }}>Valide</option>
                    <option value="used" {{ request('ticket_status') == 'used' ? 'selected' : '' }}>Utilisé</option>
                    <option value="cancelled" {{ request('ticket_status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                </select>
            </div>
            <div class="flex-1 min-w-48">
                <label class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Nom, email..."
                       class="w-full border border-gray-300 rounded-md px-3 py-2">
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md">
                    <i class="fas fa-search mr-2"></i>Filtrer
                </button>
            </div>
        </form>
    </div>

    <!-- Statistiques rapides -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Participants</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalParticipants }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Check-in</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $checkedInCount }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="bg-yellow-100 p-3 rounded-full">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">En attente</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $pendingCount }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="bg-purple-100 p-3 rounded-full">
                    <i class="fas fa-euro-sign text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Revenus</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalRevenue, 2) }}€</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des participants -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="selectAll" class="rounded">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Participant
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Événement
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Type de ticket
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Prix payé
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Statut
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Check-in
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($participants as $ticket)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="checkbox" name="selected_tickets[]" value="{{ $ticket->id }}" class="rounded">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        @if($ticket->user->profile_picture)
                                            <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/' . $ticket->user->profile_picture) }}" alt="">
                                        @else
                                            <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                                <i class="fas fa-user text-gray-600"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $ticket->holder_name ?: $ticket->user->first_name . ' ' . $ticket->user->last_name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $ticket->holder_email ?: $ticket->user->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $ticket->event->title }}</div>
                                <div class="text-sm text-gray-500">{{ $ticket->event->start_date->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $ticket->ticketType->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ number_format($ticket->price_paid, 2) }}€</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                    @if($ticket->status === 'valid') bg-green-100 text-green-800
                                    @elseif($ticket->status === 'used') bg-blue-100 text-blue-800
                                    @elseif($ticket->status === 'cancelled') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($ticket->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($ticket->checked_in_at)
                                    <div class="text-green-600">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        {{ $ticket->checked_in_at->format('d/m/Y H:i') }}
                                    </div>
                                @else
                                    <span class="text-gray-400">Non vérifié</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <button onclick="viewTicket({{ $ticket->id }})"
                                            class="text-blue-600 hover:text-blue-900" title="Voir détails">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if(!$ticket->checked_in_at && $ticket->status === 'valid')
                                        <button onclick="checkInTicket({{ $ticket->id }})"
                                                class="text-green-600 hover:text-green-900" title="Check-in">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @endif
                                    <button onclick="sendMessage({{ $ticket->user->id }})"
                                            class="text-yellow-600 hover:text-yellow-900" title="Envoyer message">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                    <a href="{{ route('organizer.tickets.pdf', $ticket->id) }}"
                                       class="text-purple-600 hover:text-purple-900" title="Télécharger ticket">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="text-gray-500">
                                    <i class="fas fa-users text-4xl mb-4"></i>
                                    <p class="text-lg">Aucun participant trouvé</p>
                                    <p class="text-sm">Modifiez vos filtres pour voir plus de résultats</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="bg-white px-4 py-3 border-t border-gray-200">
            {{ $participants->links() }}
        </div>
    </div>
</div>

<!-- Modal détails ticket -->
<div id="ticketModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium">Détails du ticket</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div id="ticketDetails">
                    <!-- Contenu chargé dynamiquement -->
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Sélection multiple
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('input[name="selected_tickets[]"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

// Voir détails ticket
function viewTicket(ticketId) {
    fetch(`/organizer/tickets/${ticketId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('ticketDetails').innerHTML = `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Numéro de ticket</label>
                        <p class="mt-1 text-sm text-gray-900">${data.ticket_number}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">QR Code</label>
                        <img src="data:image/png;base64,${data.qr_code}" alt="QR Code" class="mt-1 h-32 w-32">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date d'achat</label>
                        <p class="mt-1 text-sm text-gray-900">${data.created_at}</p>
                    </div>
                </div>
            `;
            document.getElementById('ticketModal').classList.remove('hidden');
        });
}

// Check-in ticket
function checkInTicket(ticketId) {
    if (confirm('Confirmer le check-in de ce participant ?')) {
        fetch(`/organizer/tickets/${ticketId}/checkin`, {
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
                alert('Erreur lors du check-in');
            }
        });
    }
}

// Envoyer message
function sendMessage(userId) {
    window.location.href = `/organizer/messages/create?recipient=${userId}`;
}

// Fermer modal
function closeModal() {
    document.getElementById('ticketModal').classList.add('hidden');
}
</script>
@endpush
@endsection
