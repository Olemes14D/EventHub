<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\Event;
use App\Models\User;
use App\Services\PaymentService;
use App\Services\QRCodeService;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OrderController extends Controller
{
    protected $paymentService;
    protected $qrCodeService;
    protected $emailService;

    public function __construct(
        PaymentService $paymentService,
        QRCodeService $qrCodeService,
        EmailService $emailService
    ) {
        $this->paymentService = $paymentService;
        $this->qrCodeService = $qrCodeService;
        $this->emailService = $emailService;
    }

    /**
     * Afficher le panier de l'utilisateur
     */
    public function cart()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        $cartItems = [];

        foreach ($cart as $eventId => $tickets) {
            $event = Event::find($eventId);
            if (!$event) continue;

            foreach ($tickets as $ticketTypeId => $quantity) {
                $ticketType = TicketType::find($ticketTypeId);
                if (!$ticketType) continue;

                $subtotal = $ticketType->price * $quantity;
                $total += $subtotal;

                $cartItems[] = [
                    'event' => $event,
                    'ticket_type' => $ticketType,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal
                ];
            }
        }

        return view('orders.cart', compact('cartItems', 'total'));
    }

    /**
     * Ajouter un billet au panier
     */
    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'ticket_type_id' => 'required|exists:ticket_types,id',
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $ticketType = TicketType::find($request->ticket_type_id);
        $event = Event::find($request->event_id);

        // Vérifications
        if ($ticketType->event_id != $request->event_id) {
            return response()->json([
                'success' => false,
                'message' => 'Type de billet invalide pour cet événement'
            ], 400);
        }

        if ($ticketType->status != 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Ce type de billet n\'est plus disponible'
            ], 400);
        }

        // Vérifier la disponibilité
        $availableQuantity = $ticketType->quantity_available - $ticketType->quantity_sold;
        if ($request->quantity > $availableQuantity) {
            return response()->json([
                'success' => false,
                'message' => "Seulement {$availableQuantity} billets disponibles"
            ], 400);
        }

        // Vérifier les limites de quantité
        if ($request->quantity < $ticketType->min_quantity_per_order ||
            $request->quantity > $ticketType->max_quantity_per_order) {
            return response()->json([
                'success' => false,
                'message' => "Quantité autorisée: {$ticketType->min_quantity_per_order} à {$ticketType->max_quantity_per_order}"
            ], 400);
        }

        // Ajouter au panier
        $cart = session()->get('cart', []);
        $cart[$request->event_id][$request->ticket_type_id] =
            ($cart[$request->event_id][$request->ticket_type_id] ?? 0) + $request->quantity;

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Billet ajouté au panier',
            'cart_count' => $this->getCartCount()
        ]);
    }

    /**
     * Supprimer un élément du panier
     */
    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$request->event_id][$request->ticket_type_id])) {
            unset($cart[$request->event_id][$request->ticket_type_id]);

            if (empty($cart[$request->event_id])) {
                unset($cart[$request->event_id]);
            }

            session()->put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'message' => 'Élément supprimé du panier'
        ]);
    }

    /**
     * Afficher le récapitulatif de commande
     */
    public function summary()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('events.index')
                ->with('error', 'Votre panier est vide');
        }

        $orderItems = [];
        $total = 0;

        foreach ($cart as $eventId => $tickets) {
            $event = Event::find($eventId);

            foreach ($tickets as $ticketTypeId => $quantity) {
                $ticketType = TicketType::find($ticketTypeId);
                $subtotal = $ticketType->price * $quantity;
                $total += $subtotal;

                $orderItems[] = [
                    'event' => $event,
                    'ticket_type' => $ticketType,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal
                ];
            }
        }

        return view('orders.summary', compact('orderItems', 'total'));
    }

    /**
     * Créer une nouvelle commande
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'billing_address' => 'required|array',
            'billing_address.first_name' => 'required|string|max:255',
            'billing_address.last_name' => 'required|string|max:255',
            'billing_address.email' => 'required|email',
            'billing_address.address' => 'required|string',
            'billing_address.city' => 'required|string',
            'billing_address.country' => 'required|string',
            'payment_method' => 'required|string|in:card,paypal,mobile_money'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Panier vide'
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Calculer le total et vérifier la disponibilité
            $total = 0;
            $orderData = [];

            foreach ($cart as $eventId => $tickets) {
                foreach ($tickets as $ticketTypeId => $quantity) {
                    $ticketType = TicketType::lockForUpdate()->find($ticketTypeId);

                    if (!$ticketType || $ticketType->status != 'active') {
                        throw new \Exception("Type de billet non disponible");
                    }

                    $availableQuantity = $ticketType->quantity_available - $ticketType->quantity_sold;
                    if ($quantity > $availableQuantity) {
                        throw new \Exception("Stock insuffisant pour {$ticketType->name}");
                    }

                    $subtotal = $ticketType->price * $quantity;
                    $total += $subtotal;

                    $orderData[] = [
                        'event_id' => $eventId,
                        'ticket_type' => $ticketType,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal
                    ];
                }
            }

            // Créer la commande
            $order = Order::create([
                'user_id' => auth()->id(),
                'event_id' => $orderData[0]['event_id'], // Premier événement comme référence
                'order_number' => $this->generateOrderNumber(),
                'total_amount' => $total,
                'currency' => 'XOF', // À adapter selon votre devise
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'billing_address' => $request->billing_address
            ]);
            foreach ($orderData as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'ticket_type_id' => $item['ticket_type']->id,
                'event_id' => $item['event_id'],
                'item_name' => $item['ticket_type']->name,
                'item_description' => $item['ticket_type']->description,
                'quantity' => $item['quantity'],
                'unit_price' => $item['ticket_type']->price,
                'total_price' => $item['subtotal'],
                'currency' => 'XOF',
                'ticket_type_snapshot' => $item['ticket_type']->toArray()
            ]);
        }

            // Traiter le paiement
            $paymentResult = $this->paymentService->processPayment([
                'order_id' => $order->id,
                'amount' => $total,
                'currency' => 'XOF',
                'payment_method' => $request->payment_method,
                'billing_address' => $request->billing_address
            ]);

            if (!$paymentResult['success']) {
                throw new \Exception($paymentResult['message']);
            }

            // Mettre à jour la commande avec l'ID de paiement
            $order->update([
                'payment_id' => $paymentResult['payment_id'],
                'status' => 'completed'
            ]);

            // Créer les billets
            foreach ($orderData as $item) {
                for ($i = 0; $i < $item['quantity']; $i++) {
                    $ticket = Ticket::create([
                        'order_id' => $order->id,
                        'ticket_type_id' => $item['ticket_type']->id,
                        'user_id' => auth()->id(),
                        'event_id' => $item['event_id'],
                        'ticket_number' => $this->generateTicketNumber(),
                        'price_paid' => $item['ticket_type']->price,
                        'holder_name' => $request->billing_address['first_name'] . ' ' . $request->billing_address['last_name'],
                        'holder_email' => $request->billing_address['email'],
                        'status' => 'valid'
                    ]);

                    // Générer le QR code
                    $qrCode = $this->qrCodeService->generate([
                        'ticket_id' => $ticket->id,
                        'ticket_number' => $ticket->ticket_number,
                        'event_id' => $item['event_id']
                    ]);

                    $ticket->update(['qr_code' => $qrCode]);
                }

                // Mettre à jour la quantité vendue
                $item['ticket_type']->increment('quantity_sold', $item['quantity']);
            }

            // Vider le panier
            session()->forget('cart');

            // Envoyer l'email de confirmation
            $this->emailService->sendOrderConfirmation($order);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Commande créée avec succès',
                'order_id' => $order->id,
                'redirect_url' => route('orders.confirmation', $order->id)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Afficher la confirmation de commande
     */
    public function confirmation($orderId)
    {
        $order = Order::with(['tickets.ticketType', 'tickets.event'])
            ->where('user_id', auth()->id())
            ->findOrFail($orderId);

        return view('orders.confirmation', compact('order'));
    }

    /**
     * Afficher les commandes de l'utilisateur
     */
    public function index()
    {
        $orders = Order::with(['tickets.event', 'tickets.ticketType'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Afficher le détail d'une commande
     */
    public function show($id)
    {
        $order = Order::with(['tickets.ticketType', 'tickets.event'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    /**
     * Télécharger la facture
     */
    public function downloadInvoice($id)
    {
        $order = Order::with(['tickets.ticketType', 'tickets.event'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        // Générer le PDF de la facture
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('orders.invoice', compact('order'));

        return $pdf->download("facture-{$order->order_number}.pdf");
    }

    /**
     * Demander un remboursement
     */
    public function requestRefund(Request $request, $id)
    {
        $order = Order::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Logique de remboursement à implémenter
        // Pour l'instant, on marque juste la demande

        return response()->json([
            'success' => true,
            'message' => 'Demande de remboursement envoyée'
        ]);
    }

    /**
     * Méthodes utilitaires privées
     */
    private function generateOrderNumber()
    {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6));
    }

    private function generateTicketNumber()
    {
        return 'TKT-' . date('Ymd') . '-' . strtoupper(Str::random(8));
    }

    private function getCartCount()
    {
        $cart = session()->get('cart', []);
        $count = 0;

        foreach ($cart as $tickets) {
            foreach ($tickets as $quantity) {
                $count += $quantity;
            }
        }

        return $count;
    }

    public function manageAll(Request $request)
    {
        $eventId = $request->input('event');

        $event = Event::findOrFail($eventId);

        $ticketTypes = TicketType::where('event_id', $eventId)->get();

        $tickets = Ticket::where('event_id', $eventId)->get();
        $totalTicketsSold = $tickets->count();

        $totalRevenue = $tickets->sum('price_paid');

        $totalTicketsAvailable = TicketType::where('event_id', $eventId)->sum('quantity_available');

        $pendingOrders = Order::where('status', 'pending')->get();

        // ✅ Ajoute ceci : les commandes récentes liées à l’événement
        $recentOrders = Order::with('user')
            ->where('event_id', $eventId)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('organizer.tickets.manage', compact(
            'event',
            'ticketTypes',
            'totalTicketsSold',
            'totalRevenue',
            'totalTicketsAvailable',
            'pendingOrders',
            'recentOrders'
        ));
    }

}
