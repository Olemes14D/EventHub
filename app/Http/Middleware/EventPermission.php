<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Event;

class EventPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $permission
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, string $permission)
    {
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Les admins ont tous les droits
        if ($user->hasRole('admin')) {
            return $next($request);
        }

        // Pour les permissions qui ne nécessitent pas d'événement spécifique
        if ($permission === 'create') {
            if ($user->hasRole('organizer')) {
                return $next($request);
            }
            abort(403, 'Vous n\'avez pas la permission de créer des événements.');
        }

        // Pour les permissions qui nécessitent un événement spécifique
        $event = $this->getEventFromRequest($request);

        if (!$event) {
            abort(404, 'Événement non trouvé.');
        }

        // Vérifier les permissions selon le type
        switch ($permission) {
            case 'view':
                if ($this->canView($user, $event)) {
                    return $next($request);
                }
                break;

            case 'manage':
                if ($this->canManage($user, $event)) {
                    return $next($request);
                }
                break;

            case 'tickets':
                if ($this->canManageTickets($user, $event)) {
                    return $next($request);
                }
                break;

            case 'analytics':
                if ($this->canViewAnalytics($user, $event)) {
                    return $next($request);
                }
                break;

            case 'delete':
                if ($this->canDelete($user, $event)) {
                    return $next($request);
                }
                break;

            case 'moderate':
                if ($this->canModerate($user, $event)) {
                    return $next($request);
                }
                break;

            default:
                abort(403, 'Permission non reconnue.');
        }

        abort(403, 'Vous n\'avez pas la permission d\'effectuer cette action sur cet événement.');
    }

    /**
     * Extraire l'événement de la requête
     */
    private function getEventFromRequest(Request $request): ?Event
    {
        // Essayer d'obtenir l'événement depuis les paramètres de route
        $eventId = $request->route('event');

        if ($eventId instanceof Event) {
            return $eventId;
        }

        if (is_numeric($eventId) || is_string($eventId)) {
            return Event::find($eventId);
        }

        // Essayer d'autres paramètres possibles
        $eventId = $request->route('eventId') ?? $request->input('event_id');

        if ($eventId) {
            return Event::find($eventId);
        }

        return null;
    }

    /**
     * Vérifier si l'utilisateur peut voir l'événement
     */
    private function canView($user, Event $event): bool
    {
        // L'organisateur peut voir ses propres événements
        if ($user->hasRole('organizer') && $event->organizer_id === $user->id) {
            return true;
        }

        // Les membres de l'équipe peuvent voir les événements
        if ($this->isTeamMember($user, $event)) {
            return true;
        }

        // L'événement est public et publié
        if ($event->status === 'published' && $event->is_public) {
            return true;
        }

        return false;
    }

    /**
     * Vérifier si l'utilisateur peut gérer l'événement
     */
    private function canManage($user, Event $event): bool
    {
        // L'organisateur peut gérer ses propres événements
        if ($user->hasRole('organizer') && $event->organizer_id === $user->id) {
            return true;
        }

        // Les membres de l'équipe avec permission de gestion
        if ($this->isTeamMemberWithPermission($user, $event, 'manage')) {
            return true;
        }

        return false;
    }

    /**
     * Vérifier si l'utilisateur peut gérer les billets
     */
    private function canManageTickets($user, Event $event): bool
    {
        // L'organisateur peut gérer les billets de ses événements
        if ($user->hasRole('organizer') && $event->organizer_id === $user->id) {
            return true;
        }

        // Les membres de l'équipe avec permission tickets
        if ($this->isTeamMemberWithPermission($user, $event, 'tickets')) {
            return true;
        }

        return false;
    }

    /**
     * Vérifier si l'utilisateur peut voir les analytics
     */
    private function canViewAnalytics($user, Event $event): bool
    {
        // L'organisateur peut voir les analytics de ses événements
        if ($user->hasRole('organizer') && $event->organizer_id === $user->id) {
            return true;
        }

        // Les membres de l'équipe avec permission analytics
        if ($this->isTeamMemberWithPermission($user, $event, 'analytics')) {
            return true;
        }

        return false;
    }

    /**
     * Vérifier si l'utilisateur peut supprimer l'événement
     */
    private function canDelete($user, Event $event): bool
    {
        // Seul l'organisateur propriétaire peut supprimer
        if ($user->hasRole('organizer') && $event->organizer_id === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Vérifier si l'utilisateur peut modérer l'événement (admin seulement)
     */
    private function canModerate($user, Event $event): bool
    {
        // Seuls les admins peuvent modérer
        return $user->hasRole('admin');
    }

    /**
     * Vérifier si l'utilisateur est membre de l'équipe
     */
    private function isTeamMember($user, Event $event): bool
    {
        // Si vous avez une table team_members ou similar
        // return $event->teamMembers()->where('user_id', $user->id)->exists();

        // Pour l'instant, retourner false si pas de système d'équipe
        return false;
    }

    /**
     * Vérifier si l'utilisateur est membre de l'équipe avec une permission spécifique
     */
    private function isTeamMemberWithPermission($user, Event $event, string $permission): bool
    {
        // Si vous avez une table team_members avec des permissions
        // return $event->teamMembers()
        //     ->where('user_id', $user->id)
        //     ->where('permissions', 'LIKE', "%{$permission}%")
        //     ->exists();

        // Pour l'instant, retourner false si pas de système d'équipe
        return false;
    }
}
