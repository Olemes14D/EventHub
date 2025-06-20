<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class OrganizerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Non authentifié. Veuillez vous connecter.'
                ], 401);
            }

            return redirect()->route('login')->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }

        $user = Auth::user();

        // Vérifier si le compte est vérifié
        if (!$user->email_verified) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Votre compte doit être vérifié pour accéder à cette fonctionnalité.'
                ], 403);
            }

            return redirect()->route('verification.notice')
                ->with('error', 'Veuillez vérifier votre adresse email avant de continuer.');
        }

        // Vérifier le statut du compte
        if ($user->status !== 'active') {
            Auth::logout();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Votre compte est ' . $user->status . '. Contactez le support pour plus d\'informations.'
                ], 403);
            }

            return redirect()->route('login')
                ->with('error', 'Votre compte est ' . $user->status . '. Contactez le support pour plus d\'informations.');
        }

        // Vérifier si l'utilisateur a le rôle d'organisateur ou d'admin
        if (!in_array($user->role, ['organizer', 'admin'])) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Accès refusé. Vous devez être organisateur pour accéder à cette fonctionnalité.'
                ], 403);
            }

            return redirect()->route('home')
                ->with('error', 'Accès refusé. Vous devez être organisateur pour accéder à cette page.');
        }

        // Ajouter des informations utilisateur au request pour un accès facile
        $request->merge([
            'current_organizer' => $user
        ]);

        return $next($request);
    }
}
