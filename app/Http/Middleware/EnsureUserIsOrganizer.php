<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsOrganizer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Si pas d'utilisateur connecté, rediriger vers login
        if (!$user) {
            return $this->handleUnauthenticated($request);
        }

        // Vérifier le rôle
        if ($user->role !== 'organizer' && $user->role !== 'admin') {
            return $this->handleUnauthorized($request);
        }

        // Vérifier le statut du compte
        if ($user->status !== 'active') {
            Auth::logout();
            return $this->handleInactiveAccount($request, $user->status);
        }

        // Vérifier la vérification email
        if (!$user->email_verified) {
            return $this->handleUnverifiedEmail($request);
        }

        return $next($request);
    }

    /**
     * Handle unauthenticated user
     */
    private function handleUnauthenticated(Request $request): Response
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Authentification requise',
                'message' => 'Vous devez être connecté pour accéder à cette ressource.',
                'redirect' => route('login')
            ], 401);
        }

        return redirect()->guest(route('login'))
            ->with('info', 'Connectez-vous pour accéder à votre espace organisateur.');
    }

    /**
     * Handle unauthorized user
     */
    private function handleUnauthorized(Request $request): Response
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Accès refusé',
                'message' => 'Vous n\'avez pas les permissions nécessaires pour accéder à cette ressource.',
                'required_role' => 'organizer'
            ], 403);
        }

        return redirect()->route('home')
            ->with('warning', 'Vous devez être organisateur pour accéder à cette fonctionnalité.');
    }

    /**
     * Handle inactive account
     */
    private function handleInactiveAccount(Request $request, string $status): Response
    {
        $message = $this->getStatusMessage($status);

        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Compte ' . $status,
                'message' => $message,
                'status' => $status
            ], 403);
        }

        return redirect()->route('login')
            ->with('error', $message);
    }

    /**
     * Handle unverified email
     */
    private function handleUnverifiedEmail(Request $request): Response
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Email non vérifié',
                'message' => 'Veuillez vérifier votre adresse email pour continuer.',
                'redirect' => route('verification.notice')
            ], 403);
        }

        return redirect()->route('verification.notice')
            ->with('info', 'Veuillez vérifier votre adresse email pour accéder à votre espace organisateur.');
    }

    /**
     * Get status message based on user status
     */
    private function getStatusMessage(string $status): string
    {
        return match($status) {
            'inactive' => 'Votre compte est temporairement inactif. Contactez le support.',
            'suspended' => 'Votre compte a été suspendu. Contactez le support pour plus d\'informations.',
            default => 'Votre compte n\'est pas accessible actuellement. Contactez le support.'
        };
    }
}
