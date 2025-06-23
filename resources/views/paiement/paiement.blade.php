<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventHub - Découvrez des événements extraordinaires</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
/* Ajoutez ces variables CSS au début de votre fichier de style */
:root {
    /* Couleurs principales */
    --primary-color: #4F46E5;
    --primary-hover: #4338CA;
    --secondary-color: #6B7280;
    --success-color: #10B981;
    --error-color: #EF4444;

    /* Couleurs de texte */
    --text-primary: #111827;
    --text-secondary: #6B7280;

    /* Couleurs de fond */
    --background-color: #F9FAFB;
    --card-background: #FFFFFF;

    /* Bordures */
    --border-color: #E5E7EB;
    --border-radius: 8px;

    /* Ombres */
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

/* Container principal */

.payment-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0;
    background-color: var(--background-color);
    min-height: 100vh;
}

/* En-tête de paiement */
.payment-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--border-color);
}

.payment-header h1 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
}

.security-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background-color: var(--success-color);
    color: white;
    border-radius: var(--border-radius);
    font-size: 0.875rem;
    font-weight: 500;
}

.security-badge i {
    font-size: 1rem;
}

/* Contenu principal */
.payment-content {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 2rem;
    align-items: start;
}

/* Résumé de commande */
.order-summary {
    background: var(--card-background);
    border-radius: var(--border-radius);
    padding: 1.5rem;
    box-shadow: var(--shadow-md);
    position: sticky;
    top: 2rem;
}

.order-summary h2 {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 1.5rem;
    border-bottom: 1px solid var(--border-color);
    padding-bottom: 0.75rem;
}

/* Informations de l'événement */
.event-info {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid var(--border-color);
}

.event-image {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-sm);
}

.event-details h3 {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
    line-height: 1.4;
}

.event-date, .event-venue {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-bottom: 0.25rem;
}

.event-date i, .event-venue i {
    width: 14px;
    color: var(--primary-color);
}

/* Résumé des billets */
.tickets-summary h4 {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.ticket-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #F3F4F6;
}

.ticket-line:last-child {
    border-bottom: none;
}

.ticket-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.ticket-name {
    font-weight: 500;
    color: var(--text-primary);
}

.ticket-quantity {
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.ticket-price {
    font-weight: 600;
    color: var(--text-primary);
}

/* Section total */
.total-section {
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 2px solid var(--border-color);
}

.subtotal, .fees, .total {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}

.subtotal, .fees {
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.total {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--text-primary);
    padding-top: 0.5rem;
    border-top: 1px solid var(--border-color);
}

/* Formulaire de paiement */
.payment-form {
    background: var(--card-background);
    border-radius: var(--border-radius);
    padding: 2rem;
    box-shadow: var(--shadow-md);
}

.payment-form h2 {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 1.5rem;
}

.payment-form h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 1rem;
    margin-top: 2rem;
}

.payment-form h3:first-of-type {
    margin-top: 0;
}

/* Sections du formulaire */
.billing-section, .payment-methods, .terms-section {
    margin-bottom: 2rem;
}

/* Groupes de formulaire */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid var(--border-color);
    border-radius: var(--border-radius);
    font-size: 0.875rem;
    transition: all 0.2s ease;
    background-color: var(--card-background);
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.form-group input.error,
.form-group textarea.error {
    border-color: var(--error-color);
}

/* Options de paiement */
.payment-options {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.payment-option {
    position: relative;
}

.payment-option input[type="radio"] {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.payment-label {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    border: 2px solid var(--border-color);
    border-radius: var(--border-radius);
    cursor: pointer;
    transition: all 0.2s ease;
    background-color: var(--card-background);
}

.payment-label:hover {
    border-color: var(--primary-color);
    box-shadow: var(--shadow-sm);
}

.payment-option input[type="radio"]:checked + .payment-label {
    border-color: var(--primary-color);
    background-color: rgba(79, 70, 229, 0.05);
    box-shadow: var(--shadow-sm);
}

.payment-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: var(--primary-color);
    color: white;
    border-radius: 50%;
    font-size: 1.125rem;
}

.payment-text {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.payment-text strong {
    font-weight: 600;
    color: var(--text-primary);
}

.payment-text span {
    font-size: 0.875rem;
    color: var(--text-secondary);
}

/* Checkbox personnalisé */
.checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    cursor: pointer;
    font-size: 0.875rem;
    line-height: 1.5;
}

.checkbox-label input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.checkmark {
    width: 20px;
    height: 20px;
    border: 2px solid var(--border-color);
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    flex-shrink: 0;
    margin-top: 2px;
}

.checkbox-label input[type="checkbox"]:checked + .checkmark {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.checkbox-label input[type="checkbox"]:checked + .checkmark::after {
    content: '✓';
    color: white;
    font-size: 12px;
    font-weight: bold;
}

.checkbox-label a {
    color: var(--primary-color);
    text-decoration: underline;
}

.checkbox-label a:hover {
    color: var(--primary-hover);
}

/* Boutons d'action */
.payment-actions {
    display: flex;
    gap: 1rem;
    justify-content: space-between;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--border-color);
}

.btn-primary, .btn-secondary {
    padding: 0.875rem 1.5rem;
    border-radius: var(--border-radius);
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    border: none;
    text-decoration: none;
}

.btn-primary {
    background-color: var(--primary-color);
    color: white;
    flex: 1;
    justify-content: center;
}

.btn-primary:hover:not(:disabled) {
    background-color: var(--primary-hover);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-primary:disabled {
    background-color: var(--secondary-color);
    cursor: not-allowed;
    transform: none;
}

.btn-secondary {
    background-color: transparent;
    color: var(--text-secondary);
    border: 2px solid var(--border-color);
}

.btn-secondary:hover {
    background-color: var(--background-color);
    color: var(--text-primary);
}

/* Informations de sécurité */
.security-info {
    margin-top: 2rem;
    padding: 1.5rem;
    background: var(--card-background);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-sm);
}

.security-items {
    display: flex;
    justify-content: center;
    gap: 2rem;
}

.security-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.security-item i {
    color: var(--success-color);
}

/* Modal de chargement */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.modal-content {
    background: var(--card-background);
    padding: 2rem;
    border-radius: var(--border-radius);
    text-align: center;
    max-width: 400px;
    box-shadow: var(--shadow-lg);
}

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

.loading-spinner {
    width: 40px;
    height: 40px;
    border: 4px solid var(--border-color);
    border-top: 4px solid var(--primary-color);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 1rem;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.loading-text {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-top: 0.5rem;
}

/* Animations */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Animation pour le spinner */
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Style de base pour le body */
body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background-color: var(--background-color);
    color: var(--text-primary);
    line-height: 1.6;
    margin: 0;
    padding: 20px;
}

/* Container principal */
.payment-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

/* Responsive */
@media (max-width: 768px) {
    .payment-content {
        grid-template-columns: 1fr !important;
        gap: 1rem;
    }

    .form-row {
        grid-template-columns: 1fr !important;
    }

    .payment-actions {
        flex-direction: column;
    }

    .payment-container {
        padding: 1rem;
    }
}

</style>
</head>
<div class="header-nav">
        <div class="container mx-auto px-4">
            <a href="/" class="back-button">
                <i class="fas fa-arrow-left"></i>
                Retour aux événements
            </a>
        </div>
    </div>
<div class="payment-container">
    <div class="payment-header">
        <h1>Finaliser votre commande</h1>
        <div class="security-badge">
            <i class="fas fa-shield-alt"></i>
            <span>Paiement sécurisé</span>
        </div>
    </div>

    <div class="payment-content">
        <!-- Résumé de la commande -->
        <div class="order-summary">
            <h2>Résumé de votre commande</h2>

            <div class="event-info">
                <img src="{{ $event->cover_image ? asset('storage/' . $event->cover_image) : asset('images/default-event.jpg') }}"
                     alt="{{ $event->title }}" class="event-image">
                <div class="event-details">
                    <h3>{{ $event->title }}</h3>
                    <p class="event-date">
                        <i class="fas fa-calendar"></i>
                        {{ \Carbon\Carbon::parse($event->start_date)->format('d/m/Y à H:i') }}
                    </p>
                    <p class="event-venue">
                        <i class="fas fa-map-marker-alt"></i>
                        @if($event->venue_type === 'physical')
                            {{ $event->venue_name }}, {{ $event->venue_city }}
                        @elseif($event->venue_type === 'virtual')
                            Événement en ligne
                        @else
                            Événement hybride
                        @endif
                    </p>
                </div>
            </div>

            <!-- Sélection des billets -->
    <div class="ticket-selection">
        <h3>Choisissez vos billets</h3>

        @if($event->ticketTypes->count() > 0)
            <div class="ticket-types">
                @foreach($event->ticketTypes as $ticketType)
                    @if($ticketType->status === 'active' && $ticketType->quantity_available > 0)
                        <div class="ticket-type-card" data-ticket-id="{{ $ticketType->id }}">
                            <div class="ticket-type-info">
                                <h4 class="ticket-name">{{ $ticketType->name }}</h4>
                                @if($ticketType->description)
                                    <p class="ticket-description">{{ $ticketType->description }}</p>
                                @endif
                                <div class="ticket-details">
                                    <span class="ticket-price">{{ number_format($ticketType->price, 0, ',', ' ') }} {{ $ticketType->currency }}</span>
                                    <span class="ticket-available">{{ $ticketType->quantity_available }} disponible(s)</span>
                                </div>

                                @if($ticketType->sale_start_date && now() < $ticketType->sale_start_date)
                                    <div class="ticket-status sale-not-started">
                                        <i class="fas fa-clock"></i>
                                        Vente commence le {{ \Carbon\Carbon::parse($ticketType->sale_start_date)->format('d/m/Y à H:i') }}
                                    </div>

                                            <div class="ticket-quantity-selector">
                                            <label for="quantity_{{ $ticketType->id }}">Quantité :</label>
                                            <div class="quantity-controls">
                                                <button type="button" class="quantity-btn decrease" data-ticket-id="{{ $ticketType->id }}">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number"
                                                       id="quantity_{{ $ticketType->id }}"
                                                       class="quantity-input"
                                                       data-ticket-id="{{ $ticketType->id }}"
                                                       data-price="{{ $ticketType->price }}"
                                                       data-currency="{{ $ticketType->currency }}"
                                                       data-max="{{ $ticketType->quantity_available }}"
                                                       min="0"
                                                       max="{{ $ticketType->quantity_available }}"
                                                       value="0"
                                                       readonly>
                                                <button type="button" class="quantity-btn increase" data-ticket-id="{{ $ticketType->id }}">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>

                                @endif
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="no-tickets">
                <i class="fas fa-ticket-alt"></i>
                <p>Aucun billet disponible pour cet événement.</p>
            </div>
        @endif
    </div>

    <!-- Résumé de la commande -->
    <div class="order-summary" id="order-summary" style="display: none;">
        <h3>Résumé de votre commande</h3>

        <div class="selected-tickets" id="selected-tickets">
            <!-- Les billets sélectionnés seront ajoutés ici dynamiquement -->
        </div>

        <div class="total-section">
            <div class="subtotal">
                <span>Sous-total</span>
                <span id="subtotal-amount">0 FCFA</span>
            </div>
            <div class="fees">
                <span>Frais de service (5%)</span>
                <span id="service-fees">0 FCFA</span>
            </div>
            <div class="total">
                <span>Total</span>
                <span id="total-amount">0 FCFA</span>
            </div>
        </div>

    </div>

            <div class="total-section">

            </div>
        </div>

        <!-- Formulaire de paiement -->
        <div class="payment-form">
            <h2>Informations de paiement</h2>

            <form action="{{ route('paiement.process', ['event' => $event->id]) }}" method="POST">
                @csrf

                <!-- Champs cachés pour les données de commande -->
                <input type="hidden" name="event_id" value="{{ $event->id }}">
                <input type="hidden" name="total_amount" value="{{ $totalAmount + $serviceFees }}">
                <input type="hidden" name="currency" value="{{ $currency }}">
                <input type="hidden" name="ticket_types" value="{{ json_encode($ticketTypes) }}">

                <!-- Informations du porteur de billet -->
                <div class="billing-section">
                    <h3>Informations de facturation</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="holder_name">Nom complet *</label>
                            <input type="text" id="holder_name" name="holder_name"
                                   value="{{ auth()->user()->first_name ?? '' }} {{ auth()->user()->last_name ?? '' }}"
                                   required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="holder_email">Email *</label>
                            <input type="email" id="holder_email" name="holder_email"
                                   value="{{ auth()->user()->email ?? '' }}" required>
                        </div>
                        <div class="form-group">
                            <label for="holder_phone">Téléphone *</label>
                            <input type="tel" id="holder_phone" name="holder_phone"
                                   value="{{ auth()->user()->phone ?? '' }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="billing_address">Adresse de facturation *</label>
                        <textarea id="billing_address" name="billing_address" rows="3" required></textarea>
                    </div>
                </div>

                <!-- Méthodes de paiement FedaPay -->
                <div class="payment-methods">
                    <h3>Choisir votre méthode de paiement</h3>

                    <div class="payment-options">
                        <div class="payment-option">
                            <input type="radio" id="mobile_money" name="payment_method" value="mobile_money" checked>
                            <label for="mobile_money" class="payment-label">
                                <div class="payment-icon">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <div class="payment-text">
                                    <strong>Mobile Money</strong>
                                    <span>MTN Mobile Money, Moov Money, Orange Money</span>
                                </div>
                            </label>
                        </div>

                        <div class="payment-option">
                            <input type="radio" id="card" name="payment_method" value="card">
                            <label for="card" class="payment-label">
                                <div class="payment-icon">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <div class="payment-text">
                                    <strong>Carte bancaire</strong>
                                    <span>Visa, MasterCard</span>
                                </div>
                            </label>
                        </div>

                        <div class="payment-option">
                            <input type="radio" id="bank_transfer" name="payment_method" value="bank_transfer">
                            <label for="bank_transfer" class="payment-label">
                                <div class="payment-icon">
                                    <i class="fas fa-university"></i>
                                </div>
                                <div class="payment-text">
                                    <strong>Virement bancaire</strong>
                                    <span>Transfert direct depuis votre banque</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Conditions générales -->
                <div class="terms-section">
                    <label class="checkbox-label">
                        <input type="checkbox" id="accept_terms" name="accept_terms" required>
                        <span class="checkmark"></span>
                        J'accepte les <a href="#" target="_blank">conditions générales</a>
                        et la <a href="#" target="_blank">politique de confidentialité</a>
                    </label>
                </div>

                <!-- Bouton de paiement -->
                <div class="payment-actions">
                    <button type="button" class="btn-secondary" onclick="history.back()">
                        <i class="fas fa-arrow-left"></i>
                        Retour
                    </button>
                    <button type="submit" class="btn-primary" id="pay-button">
                        <i class="fas fa-lock"></i>
                        Payer {{ number_format($totalAmount + $serviceFees, 0, ',', ' ') }} {{ $currency }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Indicateurs de sécurité -->
    <div class="security-info">
        <div class="security-items">
            <div class="security-item">
                <i class="fas fa-shield-alt"></i>
                <span>Paiement sécurisé SSL</span>
            </div>
            <div class="security-item">
                <i class="fas fa-lock"></i>
                <span>Données cryptées</span>
            </div>
            <div class="security-item">
                <i class="fas fa-check-circle"></i>
                <span>Certifié PCI DSS</span>
            </div>
        </div>
    </div>
</div>

<!-- Modal de loading -->
<div id="loading-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="loading-spinner"></div>
        <p>Traitement de votre paiement en cours...</p>
        <p class="loading-text">Veuillez ne pas fermer cette page</p>
    </div>
</div>

@push('scripts')
<script src="https://js.fedapay.com/v1/fedapay.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityInputs = document.querySelectorAll('.quantity-input');
    const decreaseButtons = document.querySelectorAll('.quantity-btn.decrease');
    const increaseButtons = document.querySelectorAll('.quantity-btn.increase');
    const orderSummary = document.getElementById('order-summary');
    const selectedTicketsContainer = document.getElementById('selected-tickets');
    const proceedButton = document.getElementById('proceed-to-payment');
    const paymentFormSection = document.getElementById('payment-form-section');
    const backToSelectionButton = document.getElementById('back-to-selection');

    let selectedTickets = {};
    const serviceFeeRate = 0.05; // 5%

    // Gestion des boutons de quantité
    decreaseButtons.forEach(button => {
        button.addEventListener('click', function() {
            const ticketId = this.dataset.ticketId;
            const input = document.getElementById(`quantity_${ticketId}`);
            const currentValue = parseInt(input.value);

            if (currentValue > 0) {
                input.value = currentValue - 1;
                updateSelectedTickets();
            }
        });
    });

    increaseButtons.forEach(button => {
        button.addEventListener('click', function() {
            const ticketId = this.dataset.ticketId;
            const input = document.getElementById(`quantity_${ticketId}`);
            const currentValue = parseInt(input.value);
            const maxValue = parseInt(input.dataset.max);

            if (currentValue < maxValue) {
                input.value = currentValue + 1;
                updateSelectedTickets();
            }
        });
    });

    // Gestion des changements directs dans les inputs
    quantityInputs.forEach(input => {
        input.addEventListener('change', function() {
            const maxValue = parseInt(this.dataset.max);
            let value = parseInt(this.value);

            if (isNaN(value) || value < 0) {
                value = 0;
            } else if (value > maxValue) {
                value = maxValue;
            }

            this.value = value;
            updateSelectedTickets();
        });
    });

    function updateSelectedTickets() {
        selectedTickets = {};
        let subtotal = 0;
        let hasTickets = false;

        quantityInputs.forEach(input => {
            const quantity = parseInt(input.value);
            if (quantity > 0) {
                const ticketId = input.dataset.ticketId;
                const price = parseFloat(input.dataset.price);
                const currency = input.dataset.currency;
                const ticketName = document.querySelector(`[data-ticket-id="${ticketId}"] .ticket-name`).textContent;

                selectedTickets[ticketId] = {
                    name: ticketName,
                    price: price,
                    currency: currency,
                    quantity: quantity,
                    total: price * quantity
                };

                subtotal += price * quantity;
                hasTickets = true;
            }
        });

        // Mettre à jour l'affichage
        if (hasTickets) {
            displayOrderSummary(subtotal);
            orderSummary.style.display = 'block';
        } else {
            orderSummary.style.display = 'none';
        }
    }

    function displayOrderSummary(subtotal) {
        // Afficher les billets sélectionnés
        selectedTicketsContainer.innerHTML = '';
        Object.entries(selectedTickets).forEach(([ticketId, ticket]) => {
            const ticketElement = document.createElement('div');
            ticketElement.className = 'ticket-line';
            ticketElement.innerHTML = `
                <div class="ticket-info">
                    <span class="ticket-name">${ticket.name}</span>
                    <span class="ticket-quantity">× ${ticket.quantity}</span>
                </div>
                <div class="ticket-price">
                    ${formatCurrency(ticket.total)} ${ticket.currency}
                </div>
            `;
            selectedTicketsContainer.appendChild(ticketElement);
        });

        // Calculer les totaux
        const serviceFees = subtotal * serviceFeeRate;
        const total = subtotal + serviceFees;

        // Mettre à jour les montants
        document.getElementById('subtotal-amount').textContent = `${formatCurrency(subtotal)} FCFA`;
        document.getElementById('service-fees').textContent = `${formatCurrency(serviceFees)} FCFA`;
        document.getElementById('total-amount').textContent = `${formatCurrency(total)} FCFA`;
    }

    function formatCurrency(amount) {
        return new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(amount);
    }
document.addEventListener('DOMContentLoaded', function() {
    // Configuration FedaPay
    FedaPay.setApiKey('{{ config("fedapay.public_key") }}');
    FedaPay.setEnvironment('{{ config("fedapay.environment", "sandbox") }}');

    const paymentForm = document.getElementById('payment-form');
    const payButton = document.getElementById('pay-button');
    const loadingModal = document.getElementById('loading-modal');

    paymentForm.addEventListener('submit', function(e) {
        e.preventDefault();

        if (!validateForm()) {
            return;
        }

        // Afficher le modal de chargement
        showLoadingModal();

        // Désactiver le bouton de paiement
        payButton.disabled = true;
        payButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement...';

        // Préparer les données de paiement
        const formData = new FormData(paymentForm);
        const paymentData = {
            amount: {{ ($totalAmount + $serviceFees) * 100 }}, // Montant en centimes
            currency: '{{ $currency }}',
            description: 'Achat de billets pour {{ addslashes($event->title) }}',
            customer: {
                firstname: formData.get('holder_name').split(' ')[0],
                lastname: formData.get('holder_name').split(' ').slice(1).join(' '),
                email: formData.get('holder_email'),
                phone_number: formData.get('holder_phone')
            },
            callback_url: '{{ route("paiement.callback") }}',
            cancel_url: '{{ route("paiement.cancel") }}'
        };

        // Créer la transaction FedaPay
        FedaPay.Transaction.create(paymentData)
            .then(function(transaction) {
                // Sauvegarder les données de la commande
                return fetch('{{ route("paiement.prepare") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        transaction_id: transaction.id,
                        event_id: {{ $event->id }},
                        total_amount: {{ $totalAmount + $serviceFees }},
                        currency: '{{ $currency }}',
                        ticket_types: {!! json_encode($ticketTypes) !!},
                        holder_name: formData.get('holder_name'),
                        holder_email: formData.get('holder_email'),
                        holder_phone: formData.get('holder_phone'),
                        billing_address: formData.get('billing_address'),
                        payment_method: formData.get('payment_method')
                    })
                });
            })
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                if (data.success) {
                    // Rediriger vers la page de paiement FedaPay
                    window.location.href = data.payment_url;
                } else {
                    throw new Error(data.message || 'Erreur lors de la préparation du paiement');
                }
            })
            .catch(function(error) {
                console.error('Erreur:', error);
                hideLoadingModal();
                payButton.disabled = false;
                payButton.innerHTML = '<i class="fas fa-lock"></i> Payer {{ number_format($totalAmount + $serviceFees, 0, ",", " ") }} {{ $currency }}';

                alert('Une erreur est survenue lors du traitement de votre paiement. Veuillez réessayer.');
            });
    });

    function validateForm() {
        const requiredFields = ['holder_name', 'holder_email', 'holder_phone', 'billing_address'];
        let isValid = true;

        requiredFields.forEach(function(fieldName) {
            const field = document.getElementById(fieldName);
            if (!field.value.trim()) {
                field.classList.add('error');
                isValid = false;
            } else {
                field.classList.remove('error');
            }
        });

        const acceptTerms = document.getElementById('accept_terms');
        if (!acceptTerms.checked) {
            alert('Veuillez accepter les conditions générales pour continuer.');
            isValid = false;
        }

        return isValid;
    }

    function showLoadingModal() {
        loadingModal.style.display = 'flex';
    }

    function hideLoadingModal() {
        loadingModal.style.display = 'none';
    }

    // Validation en temps réel
    document.querySelectorAll('input[required], textarea[required]').forEach(function(field) {
        field.addEventListener('blur', function() {
            if (this.value.trim()) {
                this.classList.remove('error');
            }
        });
    });
});
// Procéder au paiement
    proceedButton.addEventListener('click', function() {
        // Vérifier si l'utilisateur est connecté
        @guest
            alert('Vous devez être connecté pour effectuer un achat.');
            window.location.href = '{{ route("login") }}';
            return;
        @endguest

        // Calculer les totaux
        let subtotal = 0;
        Object.values(selectedTickets).forEach(ticket => {
            subtotal += ticket.total;
        });

        const serviceFees = subtotal * serviceFeeRate;
        const total = subtotal + serviceFees;

        // Mettre à jour les champs cachés
        document.getElementById('hidden_total_amount').value = total;
        document.getElementById('hidden_selected_tickets').value = JSON.stringify(selectedTickets);
        document.getElementById('pay-button-text').textContent = `Payer ${formatCurrency(total)} FCFA`;

        // Afficher le formulaire de paiement
        document.querySelector('.ticket-selection').style.display = 'none';
        orderSummary.style.display = 'none';
        paymentFormSection.style.display = 'block';

        // Scroll vers le haut
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Retour à la sélection
    backToSelectionButton.addEventListener('click', function() {
        paymentFormSection.style.display = 'none';
        document.querySelector('.ticket-selection').style.display = 'block';

        // Réafficher le résumé s'il y a des billets sélectionnés
        if (Object.keys(selectedTickets).length > 0) {
            orderSummary.style.display = 'block';
        }

        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Validation du formulaire
    document.getElementById('payment-form').addEventListener('submit', function(e) {
        if (Object.keys(selectedTickets).length === 0) {
            e.preventDefault();
            alert('Veuillez sélectionner au moins un billet.');
            return false;
        }

        // Désactiver le bouton pour éviter les doubles clics
        const payButton = document.getElementById('pay-button');
        payButton.disabled = true;
        payButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement en cours...';
    });
});
</script>
</body>
</html>
