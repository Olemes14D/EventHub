<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventHub - Découvrez des événements extraordinaires</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9fafb;
        }

        .min-h-screen {
            min-height: 100vh;
        }

        .bg-gray-50 {
            background-color: #f9fafb;
        }

        /* Header avec bouton retour */
        .header-nav {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            background: rgba(255,255,255,0.1);
            border-radius: 50px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .back-button:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .back-button i {
            margin-right: 0.5rem;
            font-size: 1.1rem;
        }

        /* Hero Section */
        .relative {
            position: relative;
        }

        .h-96 {
            height: 24rem;
        }

        .overflow-hidden {
            overflow: hidden;
        }

        .w-full {
            width: 100%;
        }

        .h-full {
            height: 100%;
        }

        .object-cover {
            object-fit: cover;
        }

        .bg-gradient-to-r {
            background: linear-gradient(to right, #8b5cf6, #ec4899);
        }

        .absolute {
            position: absolute;
        }

        .inset-0 {
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
        }

        .bg-black {
            background-color: #000;
        }

        .bg-opacity-40 {
            background-color: rgba(0, 0, 0, 0.4);
        }

        .flex {
            display: flex;
        }

        .items-end {
            align-items: flex-end;
        }

        .items-center {
            align-items: center;
        }

        .justify-center {
            justify-content: center;
        }

        .justify-between {
            justify-content: space-between;
        }

        .items-start {
            align-items: flex-start;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .mx-auto {
            margin-left: auto;
            margin-right: auto;
        }

        .px-4 {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .pb-8 {
            padding-bottom: 2rem;
        }

        .py-8 {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        .text-white {
            color: white;
        }

        .inline-block {
            display: inline-block;
        }

        .px-3 {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }

        .py-1 {
            padding-top: 0.25rem;
            padding-bottom: 0.25rem;
        }

        .py-2 {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }

        .px-4 {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .bg-blue-500 {
            background-color: #3b82f6;
        }

        .bg-purple-500 {
            background-color: #8b5cf6;
        }

        .bg-green-500 {
            background-color: #10b981;
        }

        .bg-red-500 {
            background-color: #ef4444;
        }

        .bg-yellow-500 {
            background-color: #f59e0b;
        }

        .rounded-full {
            border-radius: 9999px;
        }

        .rounded-lg {
            border-radius: 0.5rem;
        }

        .text-sm {
            font-size: 0.875rem;
        }

        .font-medium {
            font-weight: 500;
        }

        .font-semibold {
            font-weight: 600;
        }

        .font-bold {
            font-weight: 700;
        }

        .mb-2 {
            margin-bottom: 0.5rem;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .mb-6 {
            margin-bottom: 1.5rem;
        }

        .mr-2 {
            margin-right: 0.5rem;
        }

        .text-4xl {
            font-size: 2.25rem;
        }

        .text-xl {
            font-size: 1.25rem;
        }

        .text-2xl {
            font-size: 1.5rem;
        }

        .text-lg {
            font-size: 1.125rem;
        }

        .text-gray-200 {
            color: #e5e7eb;
        }

        .text-gray-500 {
            color: #6b7280;
        }

        .text-gray-600 {
            color: #4b5563;
        }

        .text-gray-700 {
            color: #374151;
        }

        .text-gray-900 {
            color: #111827;
        }

        .text-blue-600 {
            color: #2563eb;
        }

        .text-blue-800 {
            color: #1e40af;
        }

        .text-green-600 {
            color: #059669;
        }

        .text-red-700 {
            color: #b91c1c;
        }

        .text-yellow-800 {
            color: #92400e;
        }

        .text-red-800 {
            color: #991b1b;
        }

        .text-green-800 {
            color: #065f46;
        }

        .flex-wrap {
            flex-wrap: wrap;
        }

        .gap-4 {
            gap: 1rem;
        }

        .gap-6 {
            gap: 1.5rem;
        }

        .gap-8 {
            gap: 2rem;
        }

        .gap-2 {
            gap: 0.5rem;
        }

        .gap-3 {
            gap: 0.75rem;
        }

        /* Grid System */
        .grid {
            display: grid;
        }

        .grid-cols-1 {
            grid-template-columns: repeat(1, minmax(0, 1fr));
        }

        .grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .grid-cols-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        /* Cards */
        .bg-white {
            background-color: white;
        }

        .shadow-sm {
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        .p-6 {
            padding: 1.5rem;
        }

        .p-4 {
            padding: 1rem;
        }

        .border {
            border-width: 1px;
            border-color: #e5e7eb;
        }

        .border-gray-300 {
            border-color: #d1d5db;
        }

        .border-yellow-200 {
            border-color: #fef3c7;
        }

        .border-red-200 {
            border-color: #fecaca;
        }

        .border-green-200 {
            border-color: #bbf7d0;
        }

        /* Status Backgrounds */
        .bg-yellow-100 {
            background-color: #fef3c7;
        }

        .bg-red-100 {
            background-color: #fee2e2;
        }

        .bg-green-100 {
            background-color: #dcfce7;
        }

        .bg-gray-100 {
            background-color: #f3f4f6;
        }

        .bg-gray-300 {
            background-color: #d1d5db;
        }

        .bg-red-300 {
            background-color: #fca5a5;
        }

        /* Prose */
        .prose {
            max-width: 65ch;
        }

        .max-w-none {
            max-width: none;
        }

        /* Buttons */
        .bg-blue-600 {
            background-color: #2563eb;
        }

        .hover\:bg-blue-700:hover {
            background-color: #1d4ed8;
        }

        .hover\:bg-gray-50:hover {
            background-color: #f9fafb;
        }

        .hover\:text-blue-800:hover {
            color: #1e40af;
        }

        .hover\:text-gray-300:hover {
            color: #d1d5db;
        }

        .transition-colors {
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
        }

        .transition-opacity {
            transition-property: opacity;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
        }

        .cursor-not-allowed {
            cursor: not-allowed;
        }

        .cursor-pointer {
            cursor: pointer;
        }

        .hover\:opacity-90:hover {
            opacity: 0.9;
        }

        /* Spaces */
        .space-y-3 > * + * {
            margin-top: 0.75rem;
        }

        .last\:mb-0:last-child {
            margin-bottom: 0;
        }

        /* Images */
        .w-8 {
            width: 2rem;
        }

        .h-8 {
            height: 2rem;
        }

        .h-32 {
            height: 8rem;
        }

        .rounded-full {
            border-radius: 9999px;
        }

        .text-right {
            text-align: right;
        }

        /* Modal */
        .fixed {
            position: fixed;
        }

        .bg-opacity-75 {
            background-color: rgba(0, 0, 0, 0.75);
        }

        .hidden {
            display: none;
        }

        .z-50 {
            z-index: 50;
        }

        .max-w-4xl {
            max-width: 56rem;
        }

        .max-h-full {
            max-height: 100%;
        }

        .max-w-full {
            max-width: 100%;
        }

        .object-contain {
            object-fit: contain;
        }

        .top-4 {
            top: 1rem;
        }

        .right-4 {
            right: 1rem;
        }

        .text-2xl {
            font-size: 1.5rem;
        }

        /* Icon Colors */
        .text-blue-500 {
            color: #3b82f6;
        }

        .text-red-500 {
            color: #ef4444;
        }

        .text-green-500 {
            color: #10b981;
        }

        .text-purple-500 {
            color: #8b5cf6;
        }

        /* Responsive */
        @media (min-width: 768px) {
            .md\:text-5xl {
                font-size: 3rem;
            }

            .md\:grid-cols-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .md\:grid-cols-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (min-width: 1024px) {
            .lg\:col-span-2 {
                grid-column: span 2 / span 2;
            }

            .lg\:col-span-1 {
                grid-column: span 1 / span 1;
            }

            .lg\:grid-cols-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        /* Custom Enhancements */
        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .event-hero {
            position: relative;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            overflow: hidden;
        }

        .event-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.3);
            z-index: 1;
        }

        .event-hero-content {
            position: relative;
            z-index: 2;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: white;
            color: #374151;
            border: 1px solid #d1d5db;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-secondary:hover {
            background: #f9fafb;
            border-color: #9ca3af;
            transform: translateY(-1px);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .info-icon {
            width: 1.25rem;
            height: 1.25rem;
            margin-right: 0.5rem;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .stagger-3 { animation-delay: 0.3s; }
    </style>
</head>
<body>
    <!-- Header avec bouton retour -->
    <div class="header-nav">
        <div class="container mx-auto px-4">
            <a href="/" class="back-button">
                <i class="fas fa-arrow-left"></i>
                Retour aux événements
            </a>
        </div>
    </div>

    <div class="min-h-screen bg-gray-50">
    <!-- Hero Section avec Image de Couverture -->
    <div class="relative h-96 overflow-hidden event-hero">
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
                <div class="text-white event-hero-content fade-in">
                    <!-- Catégorie -->
                    @if($event->category)
                        <span class="inline-block px-3 py-1 bg-{{ $event->category->color ?? 'blue' }}-500 rounded-full text-sm font-medium mb-2 stagger-1">
                            {{ $event->category->name }}
                        </span>
                    @endif

                    <!-- Titre -->
                    <h1 class="text-4xl md:text-5xl font-bold mb-2 stagger-2">{{ $event->title }}</h1>

                    <!-- Description courte -->
                    @if($event->short_description)
                        <p class="text-xl text-gray-200 mb-4 stagger-3">{{ $event->short_description }}</p>
                    @endif

                    <!-- Informations rapides -->
                    <div class="flex flex-wrap gap-4 text-sm stagger-3">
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
                    <div class="mb-6 p-4 rounded-lg card-hover fade-in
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
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6 card-hover fade-in stagger-1">
                    <h2 class="text-2xl font-bold mb-4">À propos de cet événement</h2>
                    <div class="prose max-w-none">
                        {!! nl2br(e($event->description)) !!}
                    </div>
                </div>

                <!-- Informations Pratiques -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6 card-hover fade-in stagger-2">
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
                    <div class="bg-white rounded-lg shadow-sm p-6 mb-6 card-hover fade-in stagger-3">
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
                    <div class="bg-white rounded-lg shadow-sm p-6 card-hover fade-in stagger-3">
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
                    <div class="bg-white rounded-lg shadow-sm p-6 mb-6 card-hover fade-in stagger-1">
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
                            </div>
                        </div>
                        </div>

                                <!-- Bouton d'achat -->
                                @if($ticketType->status === 'active' && $ticketType->quantity_sold < $ticketType->quantity_available)
                                    @if($event->registration_deadline && \Carbon\Carbon::now()->gt($event->registration_deadline))
                                        <button class="w-full bg-gray-300 text-gray-500 py-2 px-4 rounded-lg cursor-not-allowed" disabled>
                                            Inscriptions fermées
                                        </button>
                                    @else
                                        <button class="w-full btn-primary">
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
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6 card-hover fade-in stagger-2">
                    <h3 class="text-xl font-bold mb-4">Actions</h3>

                    <div class="space-y-3">
                        <!-- Ajouter aux favoris -->
                        <button class="w-full btn-secondary">
                            <i class="far fa-heart mr-2"></i>
                            Ajouter aux favoris
                        </button>

                        <!-- Partager -->
                        <button class="w-full btn-secondary">
                            <i class="fas fa-share-alt mr-2"></i>
                            Partager
                        </button>

                        <!-- Contacter l'organisateur -->
                        <button class="w-full btn-secondary">
                            <i class="fas fa-envelope mr-2"></i>
                            Contacter l'organisateur
                        </button>
                    </div>
                </div>

                <!-- Informations complémentaires -->
                <div class="bg-white rounded-lg shadow-sm p-6 card-hover fade-in stagger-3">
                    <h3 class="text-xl font-bold mb-4">Informations</h3>

                    <div class="space-y-3 text-sm">
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-eye mr-2 info-icon text-blue-500"></i>
                            <span>{{ optional($event->views)->count() ?? 0 }} vues</span>
                        </div>

                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-calendar-plus mr-2 info-icon text-green-500"></i>
                            <span>Créé le {{ \Carbon\Carbon::parse($event->created_at)->format('d/m/Y') }}</span>
                        </div>

                        @if($event->updated_at !== $event->created_at)
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-edit mr-2 info-icon text-purple-500"></i>
                                <span>Mis à jour le {{ \Carbon\Carbon::parse($event->updated_at)->format('d/m/Y') }}</span>
                            </div>
                        @endif

                        @if($event->registration_deadline)
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-clock mr-2 info-icon text-red-500"></i>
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
    <div class="max-w-4xl max-h-full p-4 relative">
        <img id="modalImage" src="" alt="" class="max-w-full max-h-full object-contain rounded-lg">
        <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white text-2xl hover:text-gray-300 bg-black bg-opacity-50 w-10 h-10 rounded-full flex items-center justify-center transition-colors">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<!-- Toast notification -->
<div id="toast" class="fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg transform translate-x-full transition-transforms duration-300 z-50">
    <div class="flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        <span id="toastMessage">Action effectuée avec succès</span>
    </div>
</div>

<script>
function openImageModal(imageSrc) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('imageModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Fermer le modal en cliquant en dehors de l'image
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeImageModal();
    }
});

// Fermer le modal avec la touche Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeImageModal();
    }
});

// Animation des éléments au scroll
function animateOnScroll() {
    const elements = document.querySelectorAll('.fade-in');
    elements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }
    });
}

// Initialiser les animations
document.addEventListener('DOMContentLoaded', function() {
    // Définir l'état initial des éléments fade-in
    const fadeElements = document.querySelectorAll('.fade-in');
    fadeElements.forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
    });

    // Lancer l'animation initiale
    setTimeout(animateOnScroll, 100);

    // Animation au scroll
    window.addEventListener('scroll', animateOnScroll);
});

// Fonction pour afficher les toasts
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');

    toastMessage.textContent = message;

    // Changer la couleur selon le type
    toast.className = `fixed top-4 right-4 px-4 py-2 rounded-lg shadow-lg transform transition-transform duration-300 z-50 text-white`;

    if (type === 'success') {
        toast.classList.add('bg-green-500');
    } else if (type === 'error') {
        toast.classList.add('bg-red-500');
    } else if (type === 'info') {
        toast.classList.add('bg-blue-500');
    }

    // Afficher le toast
    toast.classList.remove('translate-x-full');

    // Masquer après 3 secondes
    setTimeout(() => {
        toast.classList.add('translate-x-full');
    }, 3000);
}

// Gestion des boutons d'action
document.querySelectorAll('button').forEach(button => {
    button.addEventListener('click', function(e) {
        const buttonText = this.textContent.trim();

        if (buttonText.includes('Ajouter aux favoris')) {
            showToast('Événement ajouté aux favoris', 'success');
        } else if (buttonText.includes('Partager')) {
            if (navigator.share) {
                navigator.share({
                    title: document.title,
                    url: window.location.href
                });
            } else {
                navigator.clipboard.writeText(window.location.href);
                showToast('Lien copié dans le presse-papiers', 'info');
            }
        } else if (buttonText.includes('Contacter')) {
            showToast('Redirection vers la messagerie...', 'info');
        } else if (buttonText.includes('Acheter')) {
            showToast('Redirection vers la page de paiement...', 'info');
        }
    });
});

// Smooth scroll pour les liens d'ancrage
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Animation de hover pour les cartes
document.querySelectorAll('.card-hover').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-2px)';
        this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.1)';
    });

    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = '0 1px 2px 0 rgba(0, 0, 0, 0.05)';
    });
});
</script>

</body>
</html>
