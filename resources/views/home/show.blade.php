@php
    dd('Vue chargée');
@endphp
@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Hero Section avec Image de Couverture -->
    <div class="relative h-96 overflow-hidden">
        @if($event->cover_image)
            <img src="{{ asset('storage/' . $event->cover_image) }}"
                 alt="{{ $event->title }}"
                 class="w-full h-full object-cover">
        @else
            <div class="w-full h-full bg-gradient-to-r from-purple-500 to-pink-500"></div>
        @endif

        <!-- Overlay -->
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>

        <!-- Contenu Hero -->
        <div class="absolute inset-0 flex items-end">
            <div class="container mx-auto px-4 pb-8">
                <div class="text-white">
                    <!-- Catégorie -->
                    @if($event->category)
                        <span class="inline-block px-3 py-1 bg-{{ $event->category->color ?? 'blue' }}-500 rounded-full text-sm font-medium mb-2">
                            {{ $event->category->name }}
                        </span>
                    @endif

                    <!-- Titre -->
                    <h1 class="text-4xl md:text-5xl font-bold mb-2">{{ $event->title }}</h1>

                    <!-- Description courte -->
                    @if($event->short_description)
                        <p class="text-xl text-gray-200 mb-4">{{ $event->short_description }}</p>
                    @endif

                    <!-- Informations rapides -->
                    <div class="flex flex-wrap gap-4 text-sm">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            {{ \Carbon\Carbon::parse($event->start_date)->format('d/m/Y à H:i') }}
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            {{ $event->venue_name ?? 'Lieu à définir' }}
                        </div>
                        @if($event->max_capacity)
                            <div class="flex items-center">
                                <i class="fas fa-users mr-2"></i>
                                {{ $event->max_capacity }} places
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Contenu Principal -->
            <div class="lg:col-span-2">

                <!-- Statut de l'événement -->
                @if($event->status !== 'published')
                    <div class="mb-6 p-4 rounded-lg
                        @if($event->status === 'draft') bg-yellow-100 text-yellow-800 border border-yellow-200
                        @elseif($event->status === 'cancelled') bg-red-100 text-red-800 border border-red-200
                        @elseif($event->status === 'completed') bg-green-100 text-green-800 border border-green-200
                        @endif">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            <span class="font-medium">
                                @if($event->status === 'draft') Événement en brouillon
                                @elseif($event->status === 'cancelled') Événement annulé
                                @elseif($event->status === 'completed') Événement terminé
                                @endif
                            </span>
                        </div>
                    </div>
                @endif

                <!-- Description -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <h2 class="text-2xl font-bold mb-4">À propos de cet événement</h2>
                    <div class="prose max-w-none">
                        {!! nl2br(e($event->description)) !!}
                    </div>
                </div>

                <!-- Informations Pratiques -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <h2 class="text-2xl font-bold mb-4">Informations Pratiques</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Date et Heure -->
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">
                                <i class="fas fa-calendar-alt text-blue-500 mr-2"></i>
                                Date et Heure
                            </h3>
                            <p class="text-gray-700">
                                Du {{ \Carbon\Carbon::parse($event->start_date)->format('d/m/Y à H:i') }}
                                @if($event->end_date)
                                    au {{ \Carbon\Carbon::parse($event->end_date)->format('d/m/Y à H:i') }}
                                @endif
                            </p>
                            @if($event->timezone)
                                <p class="text-sm text-gray-500">Fuseau horaire: {{ $event->timezone }}</p>
                            @endif
                        </div>

                        <!-- Lieu -->
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">
                                <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>
                                Lieu
                            </h3>
                            @if($event->venue_type === 'virtual')
                                <p class="text-gray-700">Événement virtuel</p>
                                @if($event->livestream_url)
                                    <a href="{{ $event->livestream_url }}" target="_blank"
                                       class="text-blue-600 hover:text-blue-800 text-sm">
                                        Lien de diffusion →
                                    </a>
                                @endif
                            @elseif($event->venue_type === 'hybrid')
                                <p class="text-gray-700">Événement hybride (présentiel + virtuel)</p>
                                @if($event->venue_name)
                                    <p class="text-gray-600">{{ $event->venue_name }}</p>
                                @endif
                            @else
                                @if($event->venue_name)
                                    <p class="text-gray-700">{{ $event->venue_name }}</p>
                                @endif
                                @if($event->venue_address)
                                    <p class="text-gray-600">{{ $event->venue_address }}</p>
                                @endif
                                @if($event->venue_city)
                                    <p class="text-gray-600">{{ $event->venue_city }}, {{ $event->venue_country }}</p>
                                @endif
                            @endif
                        </div>

                        <!-- Organisateur -->
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">
                                <i class="fas fa-user text-green-500 mr-2"></i>
                                Organisateur
                            </h3>
                            <div class="flex items-center">
                                @if($event->organizer->profile_picture)
                                    <img src="{{ asset('storage/' . $event->organizer->profile_picture) }}"
                                         alt="{{ $event->organizer->first_name }}"
                                         class="w-8 h-8 rounded-full mr-2">
                                @endif
                                <div>
                                    <p class="text-gray-700">{{ $event->organizer->first_name }} {{ $event->organizer->last_name }}</p>
                                    @if($event->organizer->bio)
                                        <p class="text-sm text-gray-500">{{ Str::limit($event->organizer->bio, 100) }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Capacité -->
                        @if($event->max_capacity)
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-2">
                                    <i class="fas fa-users text-purple-500 mr-2"></i>
                                    Capacité
                                </h3>
                                <p class="text-gray-700">{{ $event->max_capacity }} participants maximum</p>
                                @php
                                    $soldTickets = $event->ticketTypes->sum('quantity_sold');
                                    $availableSpots = $event->max_capacity - $soldTickets;
                                @endphp
                                <p class="text-sm text-gray-500">{{ $availableSpots }} places restantes</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Galerie d'images -->
                @if($event->gallery && is_array($event->gallery) && count($event->gallery) > 0)
                    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                        <h2 class="text-2xl font-bold mb-4">Galerie</h2>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($event->gallery as $image)
                                <img src="{{ asset('storage/' . $image) }}"
                                     alt="Galerie {{ $event->title }}"
                                     class="w-full h-32 object-cover rounded-lg cursor-pointer hover:opacity-90 transition-opacity"
                                     onclick="openImageModal('{{ asset('storage/' . $image) }}')">
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Tags -->
                @if($event->tags && is_array($event->tags) && count($event->tags) > 0)
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h2 class="text-2xl font-bold mb-4">Tags</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($event->tags as $tag)
                                <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm">
                                    #{{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">

                <!-- Billets -->
                @if($event->ticketTypes->count() > 0)
                    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                        <h3 class="text-xl font-bold mb-4">Billets</h3>

                        @foreach($event->ticketTypes as $ticketType)
                            <div class="border rounded-lg p-4 mb-4 last:mb-0">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <h4 class="font-semibold">{{ $ticketType->name }}</h4>
                                        @if($ticketType->description)
                                            <p class="text-sm text-gray-600">{{ $ticketType->description }}</p>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        @if($ticketType->price > 0)
                                            <p class="text-lg font-bold text-green-600">
                                                {{ number_format($ticketType->price, 0, ',', ' ') }} {{ $ticketType->currency }}
                                            </p>
                                        @else
                                            <p class="text-lg font-bold text-green-600">Gratuit</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Disponibilité -->
                                <div class="flex justify-between items-center text-sm text-gray-500 mb-3">
                                    <span>
                                        {{ $ticketType->quantity_available - $ticketType->quantity_sold }}
                                        / {{ $ticketType->quantity_available }} disponibles
                                    </span>
                                    @if($ticketType->sale_end_date)
                                        <span>Jusqu'au {{ \Carbon\Carbon::parse($ticketType->sale_end_date)->format('d/m/Y') }}</span>
                                    @endif
                                </div>

                                <!-- Bouton d'achat -->
                                @if($ticketType->status === 'active' && $ticketType->quantity_sold < $ticketType->quantity_available)
                                    @if($event->registration_deadline && \Carbon\Carbon::now()->gt($event->registration_deadline))
                                        <button class="w-full bg-gray-300 text-gray-500 py-2 px-4 rounded-lg cursor-not-allowed" disabled>
                                            Inscriptions fermées
                                        </button>
                                    @else
                                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition-colors">
                                            Acheter maintenant
                                        </button>
                                    @endif
                                @elseif($ticketType->status === 'sold_out')
                                    <button class="w-full bg-red-300 text-red-700 py-2 px-4 rounded-lg cursor-not-allowed" disabled>
                                        Complet
                                    </button>
                                @else
                                    <button class="w-full bg-gray-300 text-gray-500 py-2 px-4 rounded-lg cursor-not-allowed" disabled>
                                        Non disponible
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <h3 class="text-xl font-bold mb-4">Actions</h3>

                    <div class="space-y-3">
                        <!-- Ajouter aux favoris -->
                        <button class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="far fa-heart mr-2"></i>
                            Ajouter aux favoris
                        </button>

                        <!-- Partager -->
                        <button class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-share-alt mr-2"></i>
                            Partager
                        </button>

                        <!-- Contacter l'organisateur -->
                        <button class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-envelope mr-2"></i>
                            Contacter l'organisateur
                        </button>
                    </div>
                </div>

                <!-- Informations complémentaires -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-xl font-bold mb-4">Informations</h3>

                    <div class="space-y-3 text-sm">
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-eye mr-2"></i>
                            <span>{{ $event->views->count() }} vues</span>
                        </div>

                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-calendar-plus mr-2"></i>
                            <span>Créé le {{ \Carbon\Carbon::parse($event->created_at)->format('d/m/Y') }}</span>
                        </div>

                        @if($event->updated_at !== $event->created_at)
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-edit mr-2"></i>
                                <span>Mis à jour le {{ \Carbon\Carbon::parse($event->updated_at)->format('d/m/Y') }}</span>
                            </div>
                        @endif

                        @if($event->registration_deadline)
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-clock mr-2"></i>
                                <span>Date limite d'inscription: {{ \Carbon\Carbon::parse($event->registration_deadline)->format('d/m/Y à H:i') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour la galerie d'images -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 hidden z-50 flex items-center justify-center">
    <div class="max-w-4xl max-h-full p-4">
        <img id="modalImage" src="" alt="" class="max-w-full max-h-full object-contain">
        <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white text-2xl hover:text-gray-300">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<script>
function openImageModal(imageSrc) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('imageModal').classList.remove('hidden');
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
}

// Fermer le modal en cliquant en dehors de l'image
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeImageModal();
    }
});
</script>
@endsection
