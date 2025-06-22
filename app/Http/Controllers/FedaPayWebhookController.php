<?php

// =====================================
// CONTRÔLEUR WEBHOOK FEDAPAY
// =====================================
// Fichier: app/Http/Controllers/FedaPayWebhookController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;

class FedaPayWebhookController extends Controller
{
    /**
     * Endpoint principal pour recevoir les webhooks FedaPay
     * Route: POST /webhooks/fedapay
     */
    public function handleWebhook(Request $request)
    {
        try {
            // 1. Log de la requête entrante
            Log::info('Webhook FedaPay reçu', [
                'headers' => $request->headers->all(),
                'body' => $request->all(),
                'ip' => $request->ip(),
                'timestamp' => now()
            ]);

            // 2. Validation de la signature (optionnel mais recommandé)
            if (!$this->verifierSignature($request)) {
                Log::warning('Signature webhook invalide', [
                    'ip' => $request->ip(),
                    'body' => $request->all()
                ]);
                return response('Signature invalide', 401);
            }

            // 3. Récupération des données du webhook
            $evenement = $request->input('event');
            $donnees = $request->input('data');
            $type_evenement = $request->input('type');

            if (!$evenement || !$donnees) {
                Log::warning('Données webhook manquantes', $request->all());
                return response('Données manquantes', 400);
            }

            // 4. Traitement selon le type d'événement
            $resultat = $this->traiterEvenement($type_evenement, $evenement, $donnees);

            if ($resultat) {
                Log::info('Webhook traité avec succès', [
                    'type' => $type_evenement,
                    'event_id' => $evenement['id'] ?? 'N/A'
                ]);

                // IMPORTANT: Retourner HTTP 200 pour confirmer la réception
                return response()->json([
                    'status' => 'success',
                    'message' => 'Webhook traité avec succès',
                    'timestamp' => now()
                ], 200);
            } else {
                Log::error('Échec du traitement du webhook', [
                    'type' => $type_evenement,
                    'event' => $evenement
                ]);
                return response('Erreur de traitement', 500);
            }

        } catch (Exception $e) {
            Log::error('Erreur webhook FedaPay', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'request_data' => $request->all()
            ]);

            // Même en cas d'erreur, retourner 200 pour éviter les retry
            // Vous pouvez changer ceci selon votre logique métier
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur interne',
                'timestamp' => now()
            ], 200);
        }
    }

    /**
     * Traiter les différents types d'événements FedaPay
     */
    private function traiterEvenement($type, $evenement, $donnees)
    {
        switch ($type) {
            case 'transaction.created':
                return $this->gererTransactionCreee($donnees);

            case 'transaction.updated':
                return $this->gererTransactionMiseAJour($donnees);

            case 'transaction.approved':
            case 'transaction.completed':
                return $this->gererTransactionApprouvee($donnees);

            case 'transaction.canceled':
            case 'transaction.failed':
                return $this->gererTransactionEchouee($donnees);

            default:
                Log::info('Type d\'événement non géré', [
                    'type' => $type,
                    'data' => $donnees
                ]);
                return true; // Considérer comme traité pour éviter les retry
        }
    }

    /**
     * Gérer la création d'une transaction
     */
    private function gererTransactionCreee($donnees)
    {
        try {
            $transaction_id = $donnees['id'] ?? null;
            $montant = ($donnees['amount'] ?? 0) / 100; // Convertir de centimes
            $devise = $donnees['currency'] ?? 'XOF';
            $statut = $donnees['status'] ?? 'pending';

            // Sauvegarder dans votre base de données
            DB::table('fedapay_transactions')->updateOrInsert(
                ['fedapay_id' => $transaction_id],
                [
                    'fedapay_id' => $transaction_id,
                    'montant' => $montant,
                    'devise' => $devise,
                    'statut' => $statut,
                    'donnees_brutes' => json_encode($donnees),
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );

            Log::info('Transaction créée enregistrée', [
                'fedapay_id' => $transaction_id,
                'montant' => $montant
            ]);

            return true;

        } catch (Exception $e) {
            Log::error('Erreur création transaction', [
                'error' => $e->getMessage(),
                'data' => $donnees
            ]);
            return false;
        }
    }

    /**
     * Gérer la mise à jour d'une transaction
     */
    private function gererTransactionMiseAJour($donnees)
    {
        try {
            $transaction_id = $donnees['id'] ?? null;
            $nouveau_statut = $donnees['status'] ?? 'pending';

            DB::table('fedapay_transactions')
                ->where('fedapay_id', $transaction_id)
                ->update([
                    'statut' => $nouveau_statut,
                    'donnees_brutes' => json_encode($donnees),
                    'updated_at' => now()
                ]);

            Log::info('Transaction mise à jour', [
                'fedapay_id' => $transaction_id,
                'nouveau_statut' => $nouveau_statut
            ]);

            return true;

        } catch (Exception $e) {
            Log::error('Erreur mise à jour transaction', [
                'error' => $e->getMessage(),
                'data' => $donnees
            ]);
            return false;
        }
    }

    /**
     * Gérer l'approbation d'une transaction (paiement réussi)
     */
    private function gererTransactionApprouvee($donnees)
    {
        try {
            $transaction_id = $donnees['id'] ?? null;
            $montant = ($donnees['amount'] ?? 0) / 100;

            // Mettre à jour le statut
            DB::table('fedapay_transactions')
                ->where('fedapay_id', $transaction_id)
                ->update([
                    'statut' => 'completed',
                    'date_completion' => now(),
                    'donnees_brutes' => json_encode($donnees),
                    'updated_at' => now()
                ]);

            // Ici, vous pouvez déclencher d'autres actions :
            // - Confirmer la réservation d'événement
            // - Envoyer un email de confirmation
            // - Mettre à jour le statut de la commande
            $this->confirmerCommande($transaction_id, $donnees);

            Log::info('Transaction approuvée', [
                'fedapay_id' => $transaction_id,
                'montant' => $montant
            ]);

            return true;

        } catch (Exception $e) {
            Log::error('Erreur approbation transaction', [
                'error' => $e->getMessage(),
                'data' => $donnees
            ]);
            return false;
        }
    }

    /**
     * Gérer l'échec d'une transaction
     */
    private function gererTransactionEchouee($donnees)
    {
        try {
            $transaction_id = $donnees['id'] ?? null;
            $raison = $donnees['failure_reason'] ?? 'Inconnue';

            DB::table('fedapay_transactions')
                ->where('fedapay_id', $transaction_id)
                ->update([
                    'statut' => 'failed',
                    'raison_echec' => $raison,
                    'donnees_brutes' => json_encode($donnees),
                    'updated_at' => now()
                ]);

            // Actions en cas d'échec :
            // - Libérer les places réservées
            // - Notifier l'utilisateur
            $this->gererEchecCommande($transaction_id, $donnees);

            Log::warning('Transaction échouée', [
                'fedapay_id' => $transaction_id,
                'raison' => $raison
            ]);

            return true;

        } catch (Exception $e) {
            Log::error('Erreur gestion échec transaction', [
                'error' => $e->getMessage(),
                'data' => $donnees
            ]);
            return false;
        }
    }

    /**
     * Vérifier la signature du webhook (sécurité)
     */
    private function verifierSignature(Request $request)
    {
        // Récupérer la signature depuis les headers
        $signature = $request->header('X-FedaPay-Signature');

        if (!$signature) {
            return true; // Si pas de signature, on accepte (mode développement)
        }

        // Votre secret webhook (à définir dans .env)
        $secret_webhook = env('FEDAPAY_WEBHOOK_SECRET');

        if (!$secret_webhook) {
            return true; // Si pas de secret configuré, on accepte
        }

        // Calculer la signature attendue
        $payload = $request->getContent();
        $signature_attendue = hash_hmac('sha256', $payload, $secret_webhook);

        // Comparer les signatures
        return hash_equals($signature_attendue, $signature);
    }

    /**
     * Confirmer une commande après paiement réussi
     */
    private function confirmerCommande($transaction_id, $donnees)
    {
        // Logique spécifique à votre application EventHub
        // Par exemple :
        // - Marquer les billets comme payés
        // - Envoyer un email de confirmation
        // - Mettre à jour le statut de la réservation

        Log::info('Commande confirmée', [
            'transaction_id' => $transaction_id
        ]);
    }

    /**
     * Gérer l'échec d'une commande
     */
    private function gererEchecCommande($transaction_id, $donnees)
    {
        // Logique en cas d'échec :
        // - Libérer les places réservées
        // - Notifier l'utilisateur
        // - Annuler la réservation temporaire

        Log::info('Gestion échec commande', [
            'transaction_id' => $transaction_id
        ]);
    }

    /**
     * Endpoint de test pour vérifier que le webhook fonctionne
     * Route: GET /webhooks/fedapay/test
     */
    public function testWebhook()
    {
        return response()->json([
            'status' => 'ok',
            'message' => 'Webhook FedaPay opérationnel',
            'timestamp' => now(),
            'server' => [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version()
            ]
        ], 200);
    }
}
