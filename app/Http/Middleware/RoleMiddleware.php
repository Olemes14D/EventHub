<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;


class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */


    public function handle(Request $request, Closure $next, ...$roles): Response
    {

        Log::info('RoleMiddleware appelé', [
            'url' => $request->url(),
            'roles_requis' => $roles,
            'user_id' => Auth::id(),
            'user_role' => Auth::check() ? Auth::user()->role : 'non_connecté'
        ]);
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non authentifié'
            ], 401);
        }

        $user = Auth::user();

        // Vérifier si l'utilisateur est actif
        if ($user->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Compte utilisateur inactif'
            ], 403);
        }

        // Si aucun rôle spécifique n'est requis, laisser passer
        if (empty($roles)) {
            return $next($request);
        }

        // Vérifier si l'utilisateur a l'un des rôles requis
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Accès refusé
        return response()->json([
            'success' => false,
            'message' => 'Accès refusé. Rôle insuffisant.',
            'required_roles' => $roles,
            'user_role' => $user->role
        ], 403);
    }
}
