<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use FedaPay\FedaPay;
use FedaPay\Transaction;
use Exception;

class PaiementController extends Controller
{
    public function __construct()
    {
        // Configuration FedaPay
        FedaPay::setApiKey(config('fedapay.private_key'));
        FedaPay::setEnvironment(config('fedapay.environment'));
    }

    public function index(Event $event)
    {
        // Simulation des types de billets
        $ticketTypes = collect([
            (object)[
                'name' => 'Billet Standard',
                'quantity' => 2,
                'price' => 5000,
                'currency' => 'XOF'
            ],
            (object)[
                'name' => 'Billet VIP',
                'quantity' => 1,
                'price' => 10000,
                'currency' => 'XOF'
            ],
        ]);

        // Calcul du montant total
        $totalAmount = $ticketTypes->sum(function ($ticket) {
            return $ticket->price * $ticket->quantity;
        });

        // Frais de service
        $serviceFees = 1000;

        // Devise
        $currency = config('fedapay.default_currency', 'XOF');

        return view('paiement.paiement', compact(
            'event', 'ticketTypes', 'totalAmount', 'serviceFees', 'currency'
        ));
    }

    public function processView(Request $request, Event $event)
{
    // Simulation des types de billets
    $ticketTypes = collect([
        (object)[
            'name' => 'Billet Standard',
            'quantity' => 2,
            'price' => 5000,
            'currency' => 'XOF'
        ],
        (object)[
            'name' => 'Billet VIP',
            'quantity' => 1,
            'price' => 10000,
            'currency' => 'XOF'
        ],
    ]);

    $totalAmount = $ticketTypes->sum(fn($ticket) => $ticket->price * $ticket->quantity);
    $serviceFees = 1000;
    $currency = config('fedapay.default_currency', 'XOF');

    return view('paiement.process', compact(
        'event', 'ticketTypes', 'totalAmount', 'serviceFees', 'currency'
    ));
}


    public function prepare(Request $request)
    {
        try {
            // Validation des données
            $validated = $request->validate([
                'transaction_id' => 'required',
                'event_id' => 'required|exists:events,id',
                'total_amount' => 'required|numeric|min:1',
                'currency' => 'required|string',
                'holder_name' => 'required|string',
                'holder_email' => 'required|email',
                'holder_phone' => 'required|string',
                'payment_method' => 'required|string',
            ]);

            // Récupérer la transaction FedaPay
            $transaction = Transaction::retrieve($validated['transaction_id']);

            // Ici vous pouvez sauvegarder les données en base de données
            // Par exemple, créer une commande, sauvegarder les billets, etc.

            return response()->json([
                'success' => true,
                'payment_url' => $transaction->generateToken()->url
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la préparation du paiement: ' . $e->getMessage()
            ], 400);
        }
    }

    public function process(Request $request)
    {
        try {
            // Valider les données reçues
            $validated = $request->validate([
                'event_id' => 'required|exists:events,id',
                'total_amount' => 'required|numeric|min:1',
                'currency' => 'required|string',
                'holder_name' => 'required|string',
                'holder_email' => 'required|email',
                'holder_phone' => 'required|string',
                'payment_method' => 'required|string',
                'accept_terms' => 'required',
            ]);

            // Récupérer l'événement
            $event = Event::findOrFail($validated['event_id']);

            // Traitement du paiement ici
            // ... votre logique de paiement ...

            // CORRECTION: Rediriger avec le paramètre event requis
            return redirect()->route('paiement.index', ['event' => $event->id])
                ->with('success', 'Paiement traité avec succès.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Erreur de validation - retourner au formulaire avec les erreurs
            return back()->withErrors($e->errors())->withInput();

        } catch (Exception $e) {
            // Autre erreur - retourner avec message d'erreur
            return back()->withErrors(['error' => 'Erreur lors du traitement du paiement: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function callback(Request $request)
    {
        try {
            // Vérifier la signature du webhook (recommandé)
            $signature = $request->header('X-FedaPay-Signature');

            // Traitement du callback
            $transactionId = $request->input('id');
            $status = $request->input('status');

            if ($status === 'approved') {
                // Paiement réussi
                return view('paiement.success');
            } else {
                // Paiement échoué
                return view('paiement.failed');
            }

        } catch (Exception $e) {
            return view('paiement.error')->with('error', $e->getMessage());
        }
    }

    public function cancel()
    {
        return view('paiement.cancel');
    }

    // Méthodes supplémentaires pour une meilleure gestion

    public function success()
    {
        return view('paiement.success');
    }

    public function failed()
    {
        return view('paiement.failed');
    }

    public function confirmation(Event $event)
    {
        return view('paiement.confirmation', compact('event'));
    }


}

