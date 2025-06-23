<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventHub - Découvrez des événements extraordinaires</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #fff;
            min-height: 100vh;
        }

        .payment-method-card:hover::before {
            left: 100%;
        }

        .payment-method-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .payment-method-card.selected {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 25px 50px -12px rgba(102, 126, 234, 0.5);
        }

        .summary-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.85));
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.1), transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .pay-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .pay-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s;
        }

        .pay-button:hover::before {
            left: 100%;
        }

        .pay-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 25px 50px -12px rgba(102, 126, 234, 0.5);
        }

        .pay-button:active {
            transform: translateY(0);
        }

        .success-message, .error-message {
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .success-message {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.9), rgba(5, 150, 105, 0.9));
        }

        .error-message {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.9), rgba(220, 38, 38, 0.9));
        }

        .icon-bounce {
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 53%, 80%, 100% { transform: translate3d(0,0,0); }
            40%, 43% { transform: translate3d(0,-20px,0); }
            70% { transform: translate3d(0,-10px,0); }
            90% { transform: translate3d(0,-4px,0); }
        }

        .title-glow {
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(102, 126, 234, 0.3);
        }

        .security-badge {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.9), rgba(5, 150, 105, 0.9));
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: pulse 3s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

    </style>
</head>
<body>
    <!-- Floating background shapes -->
    <div class="floating-shapes">
        <div class="shape shape1"></div>
        <div class="shape shape2"></div>
        <div class="shape shape3"></div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- En-tête avec animation -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold title-glow mb-4 floating-animation">
                    <i class="fas fa-ticket-alt mr-3 icon-bounce"></i>
                    Finaliser votre commande
                </h1>
                <div class="gradient-border inline-block floating-animation-delayed">
                    <div class="gradient-border-inner px-6 py-2">
                        <p class="text-gray-700 font-medium">Événement: {{ $event->titre }}</p>
                    </div>
                </div>
            </div>

            <!-- Affichage des erreurs avec style moderne -->
            @if ($errors->any())
                <div class="error-message rounded-xl p-6 mb-6 text-white">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold mb-2">Erreurs détectées :</h3>
                            <div class="text-white/90">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Messages de succès avec style moderne -->
            @if (session('success'))
                <div class="success-message rounded-xl p-6 mb-6 text-white">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-lg font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Colonne principale - Formulaire -->
                <div class="lg:col-span-2 space-y-6">
                    <form action="{{ route('paiement.process', ['event' => $event->id]) }}" method="POST" id="payment-form">
                        @csrf

                        <!-- Champs cachés -->
                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                        <input type="hidden" name="total_amount" value="{{ $totalAmount + $serviceFees }}">
                        <input type="hidden" name="currency" value="{{ $currency }}">

                        <!-- Informations personnelles -->
                        <div class="glass-effect rounded-xl p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-user-circle mr-3 text-blue-500"></i>
                                Informations personnelles
                            </h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="holder_name" class="block text-sm font-semibold text-gray-700 mb-3">
                                        <i class="fas fa-user mr-2"></i>Nom complet *
                                    </label>
                                    <input type="text"
                                           id="holder_name"
                                           name="holder_name"
                                           value="{{ old('holder_name') }}"
                                           required
                                           placeholder="Votre nom complet"
                                           class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 @error('holder_name') border-red-500 @enderror">
                                    @error('holder_name')
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="holder_email" class="block text-sm font-semibold text-gray-700 mb-3">
                                        <i class="fas fa-envelope mr-2"></i>Email *
                                    </label>
                                    <input type="email"
                                           id="holder_email"
                                           name="holder_email"
                                           value="{{ old('holder_email') }}"
                                           required
                                           placeholder="votre@email.com"
                                           class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 @error('holder_email') border-red-500 @enderror">
                                    @error('holder_email')
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label for="holder_phone" class="block text-sm font-semibold text-gray-700 mb-3">
                                        <i class="fas fa-phone mr-2"></i>Téléphone *
                                    </label>
                                    <input type="tel"
                                           id="holder_phone"
                                           name="holder_phone"
                                           value="{{ old('holder_phone') }}"
                                           placeholder="+229 XX XX XX XX"
                                           required
                                           class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 @error('holder_phone') border-red-500 @enderror">
                                    @error('holder_phone')
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Méthode de paiement -->
                        <div class="glass-effect rounded-xl p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-credit-card mr-3 text-green-500"></i>
                                Méthode de paiement
                            </h2>

                            <div class="space-y-4">
                                <!-- Mobile Money MTN -->
                                <div class="payment-method-card glass-effect rounded-xl p-4 border-2 border-transparent hover:border-blue-300">
                                    <label class="flex items-center cursor-pointer">
                                        <input id="mtn_money"
                                               name="payment_method"
                                               type="radio"
                                               value="mtn_money"
                                               {{ old('payment_method') == 'mtn_money' ? 'checked' : '' }}
                                               class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-2 border-gray-300">
                                        <div class="ml-4 flex items-center justify-between w-full">
                                            <div class="flex items-center">
                                                <span class="text-lg font-semibold text-gray-800">MTN Mobile Money</span>
                                                <img src="/images/mtn-logo.png" alt="MTN" class="ml-3 h-8 w-auto">
                                            </div>
                                            <i class="fas fa-mobile-alt text-2xl text-yellow-500"></i>
                                        </div>
                                    </label>
                                </div>

                                <!-- Moov Money -->
                                <div class="payment-method-card glass-effect rounded-xl p-4 border-2 border-transparent hover:border-blue-300">
                                    <label class="flex items-center cursor-pointer">
                                        <input id="moov_money"
                                               name="payment_method"
                                               type="radio"
                                               value="moov_money"
                                               {{ old('payment_method') == 'moov_money' ? 'checked' : '' }}
                                               class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-2 border-gray-300">
                                        <div class="ml-4 flex items-center justify-between w-full">
                                            <div class="flex items-center">
                                                <span class="text-lg font-semibold text-gray-800">Moov Money</span>
                                                <img src="/images/moov-logo.png" alt="Moov" class="ml-3 h-8 w-auto">
                                            </div>
                                            <i class="fas fa-mobile-alt text-2xl text-blue-500"></i>
                                        </div>
                                    </label>
                                </div>

                                <!-- Carte bancaire -->
                                <div class="payment-method-card glass-effect rounded-xl p-4 border-2 border-transparent hover:border-blue-300">
                                    <label class="flex items-center cursor-pointer">
                                        <input id="card"
                                               name="payment_method"
                                               type="radio"
                                               value="card"
                                               {{ old('payment_method') == 'card' ? 'checked' : '' }}
                                               class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-2 border-gray-300">
                                        <div class="ml-4 flex items-center justify-between w-full">
                                            <div class="flex items-center">
                                                <span class="text-lg font-semibold text-gray-800">Carte bancaire</span>
                                                <div class="ml-3 flex space-x-2">
                                                    <img src="/images/visa.png" alt="Visa" class="h-6 w-auto">
                                                    <img src="/images/mastercard.png" alt="MasterCard" class="h-6 w-auto">
                                                </div>
                                            </div>
                                            <i class="fas fa-credit-card text-2xl text-green-500"></i>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            @error('payment_method')
                                <p class="mt-4 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Conditions générales -->
                        <div class="glass-effect rounded-xl p-6">
                            <div class="flex items-start">
                                <div class="flex items-center h-6">
                                    <input id="accept_terms"
                                           name="accept_terms"
                                           type="checkbox"
                                           value="1"
                                           {{ old('accept_terms') ? 'checked' : '' }}
                                           required
                                           class="h-5 w-5 text-blue-600 focus:ring-blue-500 border-2 border-gray-300 rounded-md @error('accept_terms') border-red-500 @enderror">
                                </div>
                                <div class="ml-4 text-sm">
                                    <label for="accept_terms" class="font-medium text-gray-700 leading-relaxed">
                                        <i class="fas fa-shield-alt mr-2 text-green-500"></i>
                                        J'accepte les <a href="#" class="text-blue-600 hover:text-blue-500 font-semibold underline">conditions générales de vente</a>
                                        et la <a href="#" class="text-blue-600 hover:text-blue-500 font-semibold underline">politique de confidentialité</a> *
                                    </label>
                                    @error('accept_terms')
                                        <p class="mt-2 text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Bouton de paiement -->
                        <div class="text-center">
                            <button type="submit"
                                    id="pay-button"
                                    class="pay-button w-full text-white py-4 px-8 rounded-xl font-bold text-xl focus:outline-none focus:ring-4 focus:ring-blue-500/50 disabled:opacity-50 disabled:cursor-not-allowed pulse-glow">
                                <span id="pay-button-text" class="flex items-center justify-center">
                                    <i class="fas fa-lock mr-3"></i>
                                    Procéder au paiement
                                </span>
                                <span id="pay-button-loader" class="hidden flex items-center justify-center">
                                    <svg class="animate-spin -ml-1 mr-3 h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Traitement en cours...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Colonne latérale - Récapitulatif -->
                <div class="lg:col-span-1">
                    <div class="summary-card rounded-xl p-8 sticky top-6 relative">
                        <div class="relative z-10">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-receipt mr-3 text-purple-500"></i>
                                Récapitulatif
                            </h2>

                            <!-- Détails de l'événement -->
                            <div class="mb-6 pb-6 border-b-2 border-gray-200">
                                <h3 class="font-bold text-xl text-gray-900 mb-4">{{ $event->titre }}</h3>
                                <div class="space-y-3">
                                    <p class="text-gray-700 flex items-center">
                                        <i class="fas fa-calendar-alt mr-3 text-blue-500"></i>
                                        {{ \Carbon\Carbon::parse($event->date_debut)->format('d/m/Y à H:i') }}
                                    </p>
                                    <p class="text-gray-700 flex items-center">
                                        <i class="fas fa-map-marker-alt mr-3 text-red-500"></i>
                                        {{ $event->lieu }}
                                    </p>
                                </div>
                            </div>

                            <!-- Détails des billets -->
                            <div class="mb-6 pb-6 border-b-2 border-gray-200">
                                <h4 class="font-bold text-lg text-gray-900 mb-4 flex items-center">
                                    <i class="fas fa-tickets mr-2 text-green-500"></i>
                                    Billets sélectionnés
                                </h4>
                                @foreach($ticketTypes as $ticket)
                                    @if($ticket->quantity > 0)
                                        <div class="flex justify-between items-center mb-3 p-3 bg-gray-50 rounded-lg">
                                            <div>
                                                <p class="font-semibold text-gray-900">{{ $ticket->name }}</p>
                                                <p class="text-sm text-gray-600">
                                                    <i class="fas fa-times mr-1"></i>{{ $ticket->quantity }}
                                                </p>
                                            </div>
                                            <p class="font-bold text-gray-900 text-lg">
                                                {{ number_format($ticket->price * $ticket->quantity, 0, ',', ' ') }} {{ $ticket->currency }}
                                            </p>
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            <!-- Calcul des montants -->
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between text-lg">
                                    <span class="text-gray-600">Sous-total</span>
                                    <span class="font-semibold text-gray-900">{{ number_format($totalAmount, 0, ',', ' ') }} {{ $currency }}</span>
                                </div>
                                <div class="flex justify-between text-lg">
                                    <span class="text-gray-600">Frais de service</span>
                                    <span class="font-semibold text-gray-900">{{ number_format($serviceFees, 0, ',', ' ') }} {{ $currency }}</span>
                                </div>
                                <div class="border-t-2 border-gray-300 pt-4">
                                    <div class="flex justify-between items-center p-4 bg-gradient-to-r from-purple-100 to-blue-100 rounded-lg">
                                        <span class="text-2xl font-bold text-gray-900">Total</span>
                                        <span class="text-2xl font-bold text-purple-600">
                                            {{ number_format($totalAmount + $serviceFees, 0, ',', ' ') }} {{ $currency }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Badge de sécurité -->
                            <div class="security-badge rounded-lg p-4 text-white">
                                <div class="flex items-center justify-center">
                                    <i class="fas fa-shield-check text-2xl mr-3"></i>
                                    <div class="text-center">
                                        <p class="font-bold text-lg">Paiement 100% sécurisé</p>
                                        <p class="text-sm opacity-90">Propulsé par FedaPay</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Éléments du DOM
    const form = document.querySelector('form[action*="paiement.process"]');
    const payButton = document.getElementById('pay-button');
    const payButtonText = document.getElementById('pay-button-text');
    const payButtonLoader = document.getElementById('pay-button-loader');

    // Champs du formulaire
    const holderName = document.getElementById('holder_name');
    const holderEmail = document.getElementById('holder_email');
    const holderPhone = document.getElementById('holder_phone');
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    const acceptTerms = document.getElementById('accept_terms');

    // Variables de validation
    let isFormValid = false;

    // Fonction de validation du nom
    function validateName(name) {
        return name.trim().length >= 2 && /^[a-zA-ZÀ-ÿ\s-']+$/.test(name.trim());
    }

    // Fonction de validation de l'email
    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email.trim());
    }

    // Fonction de validation du téléphone (format Bénin)
    function validatePhone(phone) {
        const cleanPhone = phone.replace(/\D/g, '');
        // Accepte les formats: +22900000000, 22900000000, 00000000
        return cleanPhone.length === 8 || (cleanPhone.length === 11 && cleanPhone.startsWith('229'));
    }

    // Fonction pour formater le numéro de téléphone
    function formatPhone(phone) {
        let cleanPhone = phone.replace(/\D/g, '');

        if (cleanPhone.length === 8) {
            cleanPhone = '229' + cleanPhone;
        }

        if (cleanPhone.startsWith('229') && cleanPhone.length === 11) {
            return '+' + cleanPhone;
        }

        return phone;
    }

    // Fonction pour afficher les erreurs
    function showFieldError(field, message) {
        field.classList.add('border-red-500');
        field.classList.remove('border-green-500');

        // Supprimer l'ancien message d'erreur
        const existingError = field.parentNode.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }

        // Ajouter le nouveau message d'erreur
        const errorDiv = document.createElement('p');
        errorDiv.className = 'mt-1 text-sm text-red-600 error-message';
        errorDiv.textContent = message;
        field.parentNode.appendChild(errorDiv);
    }

    // Fonction pour supprimer les erreurs
    function clearFieldError(field) {
        field.classList.remove('border-red-500');
        field.classList.add('border-green-500');

        const existingError = field.parentNode.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }
    }

    // Validation en temps réel pour le nom
    holderName.addEventListener('blur', function() {
        if (!this.value.trim()) {
            showFieldError(this, 'Le nom est requis');
        } else if (!validateName(this.value)) {
            showFieldError(this, 'Veuillez entrer un nom valide');
        } else {
            clearFieldError(this);
        }
        updateFormValidation();
    });

    // Validation en temps réel pour l'email
    holderEmail.addEventListener('blur', function() {
        if (!this.value.trim()) {
            showFieldError(this, 'L\'email est requis');
        } else if (!validateEmail(this.value)) {
            showFieldError(this, 'Veuillez entrer un email valide');
        } else {
            clearFieldError(this);
        }
        updateFormValidation();
    });

    // Formatage et validation du téléphone
    holderPhone.addEventListener('input', function() {
        this.value = formatPhone(this.value);
    });

    holderPhone.addEventListener('blur', function() {
        if (!this.value.trim()) {
            showFieldError(this, 'Le téléphone est requis');
        } else if (!validatePhone(this.value)) {
            showFieldError(this, 'Veuillez entrer un numéro de téléphone valide');
        } else {
            clearFieldError(this);
        }
        updateFormValidation();
    });

    // Validation pour les méthodes de paiement
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            const errorContainer = document.querySelector('input[name="payment_method"]').closest('.space-y-3').parentNode;
            const existingError = errorContainer.querySelector('.error-message');
            if (existingError) {
                existingError.remove();
            }
            updateFormValidation();
        });
    });

    // Validation pour les conditions générales
    acceptTerms.addEventListener('change', function() {
        const errorContainer = this.closest('.bg-white');
        const existingError = errorContainer.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }
        updateFormValidation();
    });

    // Fonction pour vérifier la validité globale du formulaire
    function updateFormValidation() {
        const nameValid = validateName(holderName.value);
        const emailValid = validateEmail(holderEmail.value);
        const phoneValid = validatePhone(holderPhone.value);
        const paymentMethodSelected = Array.from(paymentMethods).some(method => method.checked);
        const termsAccepted = acceptTerms.checked;

        isFormValid = nameValid && emailValid && phoneValid && paymentMethodSelected && termsAccepted;

        // Activer/désactiver le bouton de paiement
        payButton.disabled = !isFormValid;

        if (isFormValid) {
            payButton.classList.remove('opacity-50', 'cursor-not-allowed');
        } else {
            payButton.classList.add('opacity-50', 'cursor-not-allowed');
        }
    }

    // Fonction pour traiter le paiement
    function processPayment(formData) {
        return new Promise((resolve, reject) => {
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur réseau');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    resolve(data);
                } else {
                    reject(data.message || 'Erreur lors du traitement du paiement');
                }
            })
            .catch(error => {
                reject(error.message || 'Erreur de connexion');
            });
        });
    }

    // Fonction pour gérer les paiements mobile money
    function handleMobileMoneyPayment(paymentData) {
        return new Promise((resolve, reject) => {
            // Simulation d'une popup de confirmation pour Mobile Money
            const confirmPayment = confirm(
                `Confirmer le paiement de ${paymentData.amount} ${paymentData.currency} via ${paymentData.method}?\n\n` +
                `Un code de confirmation sera envoyé au ${paymentData.phone}`
            );

            if (confirmPayment) {
                // Ici vous intégreriez l'API de paiement mobile money (MTN, Moov)
                setTimeout(() => {
                    // Simulation de succès
                    resolve({
                        success: true,
                        transaction_id: 'MM_' + Date.now(),
                        message: 'Paiement Mobile Money initié avec succès'
                    });
                }, 2000);
            } else {
                reject('Paiement annulé par l\'utilisateur');
            }
        });
    }

    // Fonction pour gérer les paiements par carte
    function handleCardPayment(paymentData) {
        return new Promise((resolve, reject) => {
            // Ici vous intégreriez FedaPay ou un autre processeur de cartes
            // Pour la démonstration, on simule le processus

            setTimeout(() => {
                // Simulation d'un paiement réussi
                resolve({
                    success: true,
                    transaction_id: 'CARD_' + Date.now(),
                    message: 'Paiement par carte traité avec succès'
                });
            }, 3000);
        });
    }

    // Gestionnaire de soumission du formulaire
    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        // Validation finale
        updateFormValidation();

        if (!isFormValid) {
            alert('Veuillez corriger les erreurs dans le formulaire');
            return;
        }

        // Désactiver le bouton et afficher le loader
        payButton.disabled = true;
        payButtonText.classList.add('hidden');
        payButtonLoader.classList.remove('hidden');

        try {
            // Préparer les données du formulaire
            const formData = new FormData(form);
            const selectedPaymentMethod = document.querySelector('input[name="payment_method"]:checked').value;

            const paymentData = {
                method: selectedPaymentMethod,
                amount: formData.get('total_amount'),
                currency: formData.get('currency'),
                phone: formData.get('holder_phone'),
                email: formData.get('holder_email'),
                name: formData.get('holder_name')
            };

            let paymentResult;

            // Traiter selon la méthode de paiement
            switch (selectedPaymentMethod) {
                case 'mtn_money':
                case 'moov_money':
                    paymentResult = await handleMobileMoneyPayment(paymentData);
                    break;
                case 'card':
                    paymentResult = await handleCardPayment(paymentData);
                    break;
                default:
                    throw new Error('Méthode de paiement non supportée');
            }

            // Si le paiement est réussi, soumettre le formulaire au serveur
            if (paymentResult.success) {
                // Ajouter l'ID de transaction au formulaire
                const transactionInput = document.createElement('input');
                transactionInput.type = 'hidden';
                transactionInput.name = 'transaction_id';
                transactionInput.value = paymentResult.transaction_id;
                form.appendChild(transactionInput);

                // Soumettre le formulaire normalement pour la confirmation côté serveur
                form.submit();
            } else {
                throw new Error(paymentResult.message || 'Erreur lors du paiement');
            }

        } catch (error) {
            console.error('Erreur de paiement:', error);

            // Afficher l'erreur à l'utilisateur
            showPaymentError(error.toString());

            // Réactiver le bouton
            payButton.disabled = false;
            payButtonText.classList.remove('hidden');
            payButtonLoader.classList.add('hidden');
        }
    });

    // Fonction pour afficher les erreurs de paiement
    function showPaymentError(message) {
        // Supprimer les anciennes erreurs
        const existingError = document.querySelector('.payment-error');
        if (existingError) {
            existingError.remove();
        }

        // Créer et afficher la nouvelle erreur
        const errorDiv = document.createElement('div');
        errorDiv.className = 'payment-error bg-red-50 border border-red-200 rounded-lg p-4 mb-6';
        errorDiv.innerHTML = `
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Erreur de paiement</h3>
                    <p class="mt-1 text-sm text-red-700">${message}</p>
                </div>
            </div>
        `;

        // Insérer l'erreur au début du formulaire
        const formContainer = document.querySelector('.max-w-4xl');
        formContainer.insertBefore(errorDiv, formContainer.querySelector('.grid'));

        // Faire défiler vers l'erreur
        errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Fonction pour nettoyer les messages lors du changement de méthode de paiement
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            const existingError = document.querySelector('.payment-error');
            if (existingError) {
                existingError.remove();
            }
        });
    });

    // Auto-complétion intelligente pour l'email
    holderEmail.addEventListener('input', function() {
        const value = this.value;
        const atIndex = value.indexOf('@');

        if (atIndex > 0 && atIndex === value.length - 1) {
            // Suggestions de domaines populaires
            const suggestions = ['gmail.com', 'yahoo.fr', 'hotmail.com', 'outlook.com'];
            // Ici vous pourriez implémenter une liste déroulante de suggestions
        }
    });

    // Validation initiale au chargement de la page
    updateFormValidation();

    // Protection contre la soumission multiple
    let isSubmitting = false;
    form.addEventListener('submit', function(e) {
        if (isSubmitting) {
            e.preventDefault();
            return false;
        }
        isSubmitting = true;
    });

    // Réinitialiser le flag de soumission si la page n'est pas rechargée
    window.addEventListener('beforeunload', function() {
        isSubmitting = false;
    });

    // Gestion de la navigation arrière
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            // Page chargée depuis le cache, réinitialiser l'état
            payButton.disabled = false;
            payButtonText.classList.remove('hidden');
            payButtonLoader.classList.add('hidden');
            isSubmitting = false;
        }
    });

    console.log('Système de paiement EventHub initialisé avec succès');
});
</script>
</body>
</html>
