<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SocialLogin;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;


class SocialAuthController extends Controller
{
    // Rediriger vers le provider social
    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    // Callback après authentification sociale
    public function callback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();

            // Vérifier si l'utilisateur existe déjà avec ce provider
            $socialLogin = SocialLogin::where('provider', $provider)
                ->where('provider_id', $socialUser->getId())
                ->first();

            if ($socialLogin) {
                // Connecter l'utilisateur existant
                Auth::login($socialLogin->user);
                return redirect()->intended('/dashboard');
            }

            // Vérifier si un utilisateur existe avec cet email
            $user = User::where('email', $socialUser->getEmail())->first();

            if (!$user) {
                // Créer un nouveau utilisateur
                $names = explode(' ', $socialUser->getName(), 2);
                $user = User::create([
                    'first_name' => $names[0] ?? '',
                    'last_name' => $names[1] ?? '',
                    'email' => $socialUser->getEmail(),
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'participant',
                    'email_verified' => true,
                    'email_verified_at' => now(),
                ]);
            }

            // Créer l'entrée social_login
            SocialLogin::create([
                'user_id' => $user->id,
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
                'access_token' => $socialUser->token,
            ]);

            Auth::login($user);
            return redirect()->intended('/dashboard');

        } catch (\Exception $e) {
            return redirect('/auth')->with('error', 'Erreur lors de la connexion sociale.');
        }
    }
}
