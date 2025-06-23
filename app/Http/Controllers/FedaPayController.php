<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use FedaPay\Transaction;
use FedaPay\FedaPay;
use App\Models\Event;
use App\Models\TicketType;
use FedaPay\Error\ApiConnection;
use FedaPay\Error\InvalidRequest;

class FedaPayController extends Controller
{
public function initiatePayment(Request $request, Event $event)
{
    try {
        // Configuration FedaPay
        FedaPay::setEnvironment(config('services.fedapay.env'));
        FedaPay::setApiKey(config('services.fedapay.secret_key'));
        FedaPay::setApiVersion('v1');

        // Données par défaut pour les tests (vous pouvez les récupérer du formulaire plus tard)
        $customerData = [
            'firstname' => $request->input('firstname', 'Test'),
            'lastname' => $request->input('lastname', 'User'),
            'email' => $request->input('email', 'test@example.com'),
            'phone' => $request->input('phone', '22961234567'),
        ];

        $transaction = Transaction::create([
            'description' => 'Paiement billet pour ' . $event->title,
            'amount' => 5500, // en centimes (55.00 XOF)
            'currency' => [
                'iso' => 'XOF'
            ],
            'callback_url' => route('paiement.fedapay.callback'),
            'customer' => [
                'firstname' => $customerData['firstname'],
                'lastname' => $customerData['lastname'],
                'email' => $customerData['email'],
                'phone_number' => [
                    'number' => preg_replace('/[^0-9]/', '', $customerData['phone']),
                    'country' => 'BJ',
                ],
            ],
        ]);

        $token = $transaction->generateToken();

        // Redirection vers la page de paiement FedaPay
        return redirect($token->url);

    } catch (InvalidRequest $e) {
        return response()->json([
            'error' => 'Données invalides',
            'message' => $e->getMessage(),
            'details' => $e->getErrors() ?? [],
            'code' => 400
        ], 400);

    } catch (ApiConnection $e) {
        return response()->json([
            'error' => 'Erreur de connexion API FedaPay',
            'message' => $e->getMessage(),
            'code' => $e->getHttpStatus()
        ], 500);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Erreur générale',
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ], 500);
    }
}

    public function callback(Request $request)
    {
        // Traitement du callback
        return response()->json(['message' => 'Paiement terminé']);
    }

    public function showForm($event)
{
    // Exemple: calcul simple du montant total, ici à adapter selon ta logique
    $ticketTypes = TicketType::where('event_id', $event->id)->get();

    $totalAmount = 0;
    foreach ($ticketTypes as $type) {
        // Exemple : somme des prix (ou autre calcul selon ta logique)
        $totalAmount += $type->price;
    }

    $serviceFees = 100; // par exemple, ou calcule aussi dynamiquement
    $currency = 'XOF';  // devise utilisée

    return view('paiement.paiement', compact('event', 'totalAmount', 'serviceFees', 'currency', 'ticketTypes'));
}
}
