<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Order;
use App\Models\TicketType;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class OrderItemController extends Controller
{
    /**
     * Afficher tous les articles d'une commande
     */
    public function index($orderId)
    {
        $order = Order::where('user_id', Auth::id())
                     ->findOrFail($orderId);

        $orderItems = OrderItem::with(['ticketType', 'event'])
                              ->where('order_id', $orderId)
                              ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'order' => $order,
                'items' => $orderItems
            ]
        ]);
    }

    /**
     * Afficher un article spécifique
     */
    public function show($id)
    {
        $orderItem = OrderItem::with(['order', 'ticketType', 'event'])
                             ->findOrFail($id);

        // Vérifier que l'utilisateur a accès à cet article
        if ($orderItem->order->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $orderItem
        ]);
    }

    /**
     * Créer un nouvel article de commande
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'ticket_type_id' => 'required|exists:ticket_types,id',
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Vérifier que l'ordre appartient à l'utilisateur connecté
        $order = Order::where('id', $request->order_id)
                     ->where('user_id', Auth::id())
                     ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Commande non trouvée ou accès non autorisé'
            ], 404);
        }

        // Vérifier que la commande est encore modifiable
        if ($order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Cette commande ne peut plus être modifiée'
            ], 400);
        }

        $ticketType = TicketType::findOrFail($request->ticket_type_id);

        // Vérifications de disponibilité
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

        try {
            DB::beginTransaction();

            // Calculer les prix
            $unitPrice = $ticketType->price;
            $totalPrice = $unitPrice * $request->quantity;

            // Créer l'article de commande
            $orderItem = OrderItem::create([
                'order_id' => $request->order_id,
                'ticket_type_id' => $request->ticket_type_id,
                'event_id' => $ticketType->event_id,
                'item_name' => $ticketType->name,
                'item_description' => $ticketType->description,
                'quantity' => $request->quantity,
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,
                'currency' => $ticketType->currency,
                'ticket_type_snapshot' => $ticketType->toArray(),
                'status' => 'pending'
            ]);

            // Mettre à jour le total de la commande
            $this->updateOrderTotal($request->order_id);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Article ajouté à la commande',
                'data' => $orderItem->load(['ticketType', 'event'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout de l\'article'
            ], 500);
        }
    }

    /**
     * Mettre à jour un article de commande
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $orderItem = OrderItem::with('order', 'ticketType')
                             ->findOrFail($id);

        // Vérifier les permissions
        if ($orderItem->order->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        // Vérifier que la commande est modifiable
        if ($orderItem->order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Cette commande ne peut plus être modifiée'
            ], 400);
        }

        // Vérifier la disponibilité
        $currentQuantityUsed = $orderItem->quantity;
        $newQuantityNeeded = $request->quantity;
        $quantityDifference = $newQuantityNeeded - $currentQuantityUsed;

        if ($quantityDifference > 0) {
            $availableQuantity = $orderItem->ticketType->quantity_available -
                               $orderItem->ticketType->quantity_sold;

            if ($quantityDifference > $availableQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => "Seulement {$availableQuantity} billets supplémentaires disponibles"
                ], 400);
            }
        }

        try {
            DB::beginTransaction();

            // Mettre à jour l'article
            $orderItem->update([
                'quantity' => $request->quantity,
                'total_price' => $orderItem->unit_price * $request->quantity
            ]);

            // Mettre à jour le total de la commande
            $this->updateOrderTotal($orderItem->order_id);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Article mis à jour',
                'data' => $orderItem->load(['ticketType', 'event'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour'
            ], 500);
        }
    }

    /**
     * Supprimer un article de commande
     */
    public function destroy($id)
    {
        $orderItem = OrderItem::with('order')->findOrFail($id);

        // Vérifier les permissions
        if ($orderItem->order->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        // Vérifier que la commande est modifiable
        if ($orderItem->order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Cette commande ne peut plus être modifiée'
            ], 400);
        }

        try {
            DB::beginTransaction();

            $orderId = $orderItem->order_id;
            $orderItem->delete();

            // Mettre à jour le total de la commande
            $this->updateOrderTotal($orderId);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Article supprimé de la commande'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression'
            ], 500);
        }
    }

    /**
     * Confirmer tous les articles d'une commande
     */
    public function confirmItems($orderId)
    {
        $order = Order::where('user_id', Auth::id())
                     ->findOrFail($orderId);

        if ($order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Cette commande ne peut plus être modifiée'
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Confirmer tous les articles
            OrderItem::where('order_id', $orderId)
                    ->update(['status' => 'confirmed']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tous les articles ont été confirmés'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la confirmation'
            ], 500);
        }
    }

    /**
     * Obtenir le résumé des articles par événement
     */
    public function summaryByEvent($orderId)
    {
        $order = Order::where('user_id', Auth::id())
                     ->findOrFail($orderId);

        $summary = OrderItem::with(['event', 'ticketType'])
                           ->where('order_id', $orderId)
                           ->get()
                           ->groupBy('event_id')
                           ->map(function ($items, $eventId) {
                               $event = $items->first()->event;
                               return [
                                   'event' => $event,
                                   'items' => $items,
                                   'total_quantity' => $items->sum('quantity'),
                                   'total_amount' => $items->sum('total_price')
                               ];
                           });

        return response()->json([
            'success' => true,
            'data' => $summary
        ]);
    }

    /**
     * Méthode privée pour mettre à jour le total de la commande
     */
    private function updateOrderTotal($orderId)
    {
        $totalAmount = OrderItem::where('order_id', $orderId)
                               ->sum('total_price');

        Order::where('id', $orderId)
             ->update(['total_amount' => $totalAmount]);
    }
}
