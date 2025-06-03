<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\User;
use App\Models\Event;
use App\Models\EventTeam;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckRoleController extends Controller
{
    /**
     * Vérifier le rôle général d'un utilisateur
     */
    public function checkUserRole(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non authentifié',
                    'role' => null
                ], 401);
            }

            return response()->json([
                'success' => true,
                'message' => 'Rôle récupéré avec succès',
                'data' => [
                    'user_id' => $user->id,
                    'role' => $user->role,
                    'status' => $user->status,
                    'permissions' => $this->getUserPermissions($user->role)
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la vérification du rôle: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur interne du serveur'
            ], 500);
        }
    }

    /**
     * Vérifier si un utilisateur a un rôle spécifique
     */
    public function hasRole(Request $request): JsonResponse
    {
        $request->validate([
            'role' => 'required|string|in:participant,organizer,admin'
        ]);

        try {
            $user = Auth::user();
            $requiredRole = $request->input('role');

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non authentifié',
                    'has_role' => false
                ], 401);
            }

            $hasRole = $user->role === $requiredRole;

            return response()->json([
                'success' => true,
                'message' => $hasRole ? 'L\'utilisateur a le rôle requis' : 'L\'utilisateur n\'a pas le rôle requis',
                'data' => [
                    'user_id' => $user->id,
                    'current_role' => $user->role,
                    'required_role' => $requiredRole,
                    'has_role' => $hasRole
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la vérification du rôle spécifique: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur interne du serveur'
            ], 500);
        }
    }

    /**
     * Vérifier les permissions d'un utilisateur sur un événement spécifique
     */
    public function checkEventPermissions(Request $request): JsonResponse
    {
        $request->validate([
            'event_id' => 'required|integer|exists:events,id'
        ]);

        try {
            $user = Auth::user();
            $eventId = $request->input('event_id');

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non authentifié',
                    'permissions' => []
                ], 401);
            }

            $event = Event::find($eventId);
            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Événement non trouvé'
                ], 404);
            }

            $permissions = $this->getEventPermissions($user, $event);

            return response()->json([
                'success' => true,
                'message' => 'Permissions récupérées avec succès',
                'data' => [
                    'user_id' => $user->id,
                    'event_id' => $eventId,
                    'user_role' => $user->role,
                    'is_event_owner' => $event->organizer_id === $user->id,
                    'team_role' => $this->getEventTeamRole($user->id, $eventId),
                    'permissions' => $permissions
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la vérification des permissions d\'événement: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur interne du serveur'
            ], 500);
        }
    }

    /**
     * Vérifier si un utilisateur peut effectuer une action spécifique
     */
    public function canPerformAction(Request $request): JsonResponse
    {
        $request->validate([
            'action' => 'required|string',
            'resource' => 'nullable|string',
            'resource_id' => 'nullable|integer'
        ]);

        try {
            $user = Auth::user();
            $action = $request->input('action');
            $resource = $request->input('resource');
            $resourceId = $request->input('resource_id');

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non authentifié',
                    'can_perform' => false
                ], 401);
            }

            $canPerform = $this->checkActionPermission($user, $action, $resource, $resourceId);

            return response()->json([
                'success' => true,
                'message' => $canPerform ? 'Action autorisée' : 'Action non autorisée',
                'data' => [
                    'user_id' => $user->id,
                    'action' => $action,
                    'resource' => $resource,
                    'resource_id' => $resourceId,
                    'can_perform' => $canPerform
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la vérification de l\'action: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur interne du serveur'
            ], 500);
        }
    }

    /**
     * Obtenir tous les utilisateurs avec un rôle spécifique
     */
    public function getUsersByRole(Request $request): JsonResponse
    {
        $request->validate([
            'role' => 'required|string|in:participant,organizer,admin',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100'
        ]);

        try {
            $currentUser = Auth::user();

            // Seuls les admins peuvent voir tous les utilisateurs par rôle
            if (!$currentUser || $currentUser->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Droits administrateur requis.'
                ], 403);
            }

            $role = $request->input('role');
            $perPage = $request->input('per_page', 15);

            $users = User::where('role', $role)
                        ->where('status', 'active')
                        ->select(['id', 'first_name', 'last_name', 'email', 'role', 'created_at'])
                        ->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Utilisateurs récupérés avec succès',
                'data' => $users
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des utilisateurs par rôle: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur interne du serveur'
            ], 500);
        }
    }

    /**
     * Obtenir les permissions générales selon le rôle
     */
    private function getUserPermissions(string $role): array
    {
        $permissions = [
            'participant' => [
                'view_events',
                'purchase_tickets',
                'view_own_tickets',
                'favorite_events',
                'send_messages'
            ],
            'organizer' => [
                'view_events',
                'create_events',
                'manage_own_events',
                'view_event_analytics',
                'manage_tickets',
                'communicate_participants'
            ],
            'admin' => [
                'manage_all_events',
                'manage_users',
                'view_global_analytics',
                'moderate_content',
                'system_configuration',
                'manage_categories'
            ]
        ];

        return $permissions[$role] ?? [];
    }

    /**
     * Obtenir les permissions spécifiques à un événement
     */
    private function getEventPermissions(User $user, Event $event): array
    {
        $permissions = [];

        // Permissions pour l'administrateur
        if ($user->role === 'admin') {
            return [
                'view', 'edit', 'delete', 'manage_tickets',
                'view_participants', 'moderate', 'analytics'
            ];
        }

        // Permissions pour le propriétaire de l'événement
        if ($event->organizer_id === $user->id) {
            return [
                'view', 'edit', 'delete', 'manage_tickets',
                'view_participants', 'communicate', 'analytics'
            ];
        }

        // Permissions pour les membres de l'équipe
        $teamRole = $this->getEventTeamRole($user->id, $event->id);
        if ($teamRole) {
            $teamPermissions = [
                'organizer' => ['view', 'edit', 'manage_tickets', 'view_participants', 'communicate'],
                'moderator' => ['view', 'moderate', 'communicate'],
                'assistant' => ['view', 'communicate']
            ];

            return $teamPermissions[$teamRole] ?? ['view'];
        }

        // Permissions de base pour les participants
        if ($user->role === 'participant') {
            return ['view'];
        }

        return $permissions;
    }

    /**
     * Obtenir le rôle d'un utilisateur dans l'équipe d'un événement
     */
    private function getEventTeamRole(int $userId, int $eventId): ?string
    {
        $teamMember = EventTeam::where('user_id', $userId)
                              ->where('event_id', $eventId)
                              ->first();

        return $teamMember ? $teamMember->role : null;
    }

    /**
     * Vérifier si un utilisateur peut effectuer une action spécifique
     */
    private function checkActionPermission(User $user, string $action, ?string $resource = null, ?int $resourceId = null): bool
    {
        // Vérifications basées sur le rôle général
        switch ($user->role) {
            case 'admin':
                return true; // Les admins peuvent tout faire

            case 'organizer':
                $organizerActions = [
                    'create_event', 'view_own_events', 'edit_own_events',
                    'manage_own_tickets', 'view_own_analytics'
                ];

                if (in_array($action, $organizerActions)) {
                    return true;
                }

                // Vérifications spécifiques aux ressources
                if ($resource === 'event' && $resourceId) {
                    $event = Event::find($resourceId);
                    return $event && ($event->organizer_id === $user->id ||
                                    $this->getEventTeamRole($user->id, $resourceId));
                }
                break;

            case 'participant':
                $participantActions = [
                    'view_events', 'purchase_tickets', 'view_own_tickets',
                    'favorite_events', 'send_messages'
                ];

                return in_array($action, $participantActions);
        }

        return false;
    }
}
