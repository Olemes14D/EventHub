<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

// class AuthController extends Controller
// {
//     /**
//      * Afficher le formulaire de connexion
//      *
//      * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
//      */
//     public function showLoginForm()
//     {
//         // Si c'est une requête API (JSON), retourner une réponse JSON
//         if (request()->expectsJson()) {
//             return response()->json([
//                 'success' => true,
//                 'message' => 'Formulaire de connexion',
//                 'data' => [
//                     'login_url' => route('login'),
//                     'register_url' => route('register'),
//                     'forgot_password_url' => route('password.request')
//                 ]
//             ]);
//         }

//         // Sinon, retourner la vue du formulaire de connexion
//         return view('auth.login');
//     }

//     /**
//      * Afficher le formulaire d'inscription
//      *
//      * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
//      */
//     public function showRegisterForm()
//     {
//         if (request()->expectsJson()) {
//             return response()->json([
//                 'success' => true,
//                 'message' => 'Formulaire d\'inscription',
//                 'data' => [
//                     'register_url' => route('register'),
//                     'login_url' => route('login')
//                 ]
//             ]);
//         }

//         return view('auth.register');
//     }

//     /**
//      * Inscription d'un nouvel utilisateur
//      *
//      * @param Request $request
//      * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
//      */
//     public function register(Request $request)
//     {
//         try {
//             // Validation des données
//             $validator = Validator::make($request->all(), [
//                 'first_name' => 'required|string|max:255',
//                 'last_name' => 'required|string|max:255',
//                 'email' => 'required|string|email|max:255|unique:users',
//                 'password' => 'required|string|min:8|confirmed',
//                 'phone' => 'nullable|string|max:20',
//                 'date_of_birth' => 'nullable|date|before:today',
//                 'bio' => 'nullable|string|max:1000',
//                 'role' => 'required|in:participant,organizer',
//                 'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
//             ], [
//                 'first_name.required' => 'Le prénom est obligatoire',
//                 'last_name.required' => 'Le nom est obligatoire',
//                 'email.required' => 'L\'email est obligatoire',
//                 'email.unique' => 'Cet email est déjà utilisé',
//                 'password.required' => 'Le mot de passe est obligatoire',
//                 'password.min' => 'Le mot de passe doit contenir au moins 8 caractères',
//                 'password.confirmed' => 'La confirmation du mot de passe ne correspond pas',
//                 'date_of_birth.before' => 'La date de naissance doit être antérieure à aujourd\'hui',
//                 'role.in' => 'Le rôle doit être participant ou organisateur'
//             ]);

//             if ($validator->fails()) {
//                 if ($request->expectsJson()) {
//                     return response()->json([
//                         'success' => false,
//                         'message' => 'Erreurs de validation',
//                         'errors' => $validator->errors()
//                     ], 422);
//                 }
//                 return back()->withErrors($validator)->withInput();
//             }

//             DB::beginTransaction();

//             // Gestion de l'upload de la photo de profil
//             $profilePicturePath = null;
//             if ($request->hasFile('profile_picture')) {
//                 $profilePicturePath = $request->file('profile_picture')
//                     ->store('profile_pictures', 'public');
//             }

//             // Création de l'utilisateur
//             $user = User::create([
//                 'first_name' => $request->first_name,
//                 'last_name' => $request->last_name,
//                 'email' => $request->email,
//                 'password_hash' => Hash::make($request->password),
//                 'phone' => $request->phone,
//                 'date_of_birth' => $request->date_of_birth,
//                 'bio' => $request->bio,
//                 'profile_picture' => $profilePicturePath,
//                 'role' => $request->role,
//                 'status' => 'active',
//                 'email_verified' => false,
//                 'created_at' => Carbon::now(),
//                 'updated_at' => Carbon::now()
//             ]);

//             // Initialisation des points de fidélité pour les nouveaux utilisateurs
//             DB::table('loyalty_points')->insert([
//                 'user_id' => $user->id,
//                 'points' => 100, // Points de bienvenue
//                 'action_type' => 'registration_bonus',
//                 'reference_id' => $user->id,
//                 'description' => 'Points de bienvenue pour l\'inscription',
//                 'created_at' => Carbon::now()
//             ]);

//             DB::commit();

//             // Réponse de succès
//             if ($request->expectsJson()) {
//                 return response()->json([
//                     'success' => true,
//                     'message' => 'Inscription réussie ! Votre compte a été créé avec succès.',
//                     'data' => [
//                         'user' => [
//                             'id' => $user->id,
//                             'first_name' => $user->first_name,
//                             'last_name' => $user->last_name,
//                             'email' => $user->email,
//                             'role' => $user->role,
//                             'status' => $user->status,
//                             'profile_picture' => $user->profile_picture ? asset('storage/' . $user->profile_picture) : null
//                         ]
//                     ]
//                 ], 201);
//             }

//             return redirect()->route('login')->with('success', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');

//         } catch (\Exception $e) {
//             DB::rollBack();

//             if ($request->expectsJson()) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Une erreur est survenue lors de l\'inscription',
//                     'error' => $e->getMessage()
//                 ], 500);
//             }

//             return back()->withErrors(['error' => 'Une erreur est survenue lors de l\'inscription'])->withInput();
//         }
//     }

//     /**
//      * Connexion d'un utilisateur
//      *
//      * @param Request $request
//      * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
//      */
//     public function login(Request $request)
//     {
//         try {
//             // Validation des données
//             $validator = Validator::make($request->all(), [
//                 'email' => 'required|email',
//                 'password' => 'required|string',
//                 'remember' => 'boolean'
//             ], [
//                 'email.required' => 'L\'email est obligatoire',
//                 'email.email' => 'Format d\'email invalide',
//                 'password.required' => 'Le mot de passe est obligatoire'
//             ]);

//             if ($validator->fails()) {
//                 if ($request->expectsJson()) {
//                     return response()->json([
//                         'success' => false,
//                         'message' => 'Erreurs de validation',
//                         'errors' => $validator->errors()
//                     ], 422);
//                 }
//                 return back()->withErrors($validator)->withInput();
//             }

//             // Vérifier si l'utilisateur existe
//             $user = User::where('email', $request->email)->first();

//             if (!$user) {
//                 $error = ['email' => ['Aucun compte associé à cet email']];
//                 if ($request->expectsJson()) {
//                     return response()->json([
//                         'success' => false,
//                         'message' => 'Identifiants incorrects',
//                         'errors' => $error
//                     ], 401);
//                 }
//                 return back()->withErrors($error)->withInput();
//             }

//             // Vérifier le mot de passe
//             if (!Hash::check($request->password, $user->password_hash)) {
//                 $error = ['password' => ['Mot de passe incorrect']];
//                 if ($request->expectsJson()) {
//                     return response()->json([
//                         'success' => false,
//                         'message' => 'Identifiants incorrects',
//                         'errors' => $error
//                     ], 401);
//                 }
//                 return back()->withErrors($error)->withInput();
//             }

//             // Vérifier le statut du compte
//             if ($user->status !== 'active') {
//                 $error = ['email' => ['Votre compte est suspendu ou inactif']];
//                 if ($request->expectsJson()) {
//                     return response()->json([
//                         'success' => false,
//                         'message' => 'Compte non actif',
//                         'errors' => $error
//                     ], 403);
//                 }
//                 return back()->withErrors($error)->withInput();
//             }

//             // Connexion réussie - Créer une session
//             auth()->login($user, $request->boolean('remember'));

//             // Mettre à jour la dernière connexion
//             $user->update(['updated_at' => Carbon::now()]);

//             if ($request->expectsJson()) {
//                 return response()->json([
//                     'success' => true,
//                     'message' => 'Connexion réussie',
//                     'data' => [
//                         'user' => [
//                             'id' => $user->id,
//                             'first_name' => $user->first_name,
//                             'last_name' => $user->last_name,
//                             'email' => $user->email,
//                             'role' => $user->role,
//                             'status' => $user->status,
//                             'email_verified' => $user->email_verified,
//                             'profile_picture' => $user->profile_picture ? asset('storage/' . $user->profile_picture) : null
//                         ],
//                         'redirect_url' => $this->getRedirectUrl($user->role)
//                     ]
//                 ]);
//             }

//             // Redirection selon le rôle
//             return redirect()->intended($this->getRedirectUrl($user->role));

//         } catch (\Exception $e) {
//             if ($request->expectsJson()) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Une erreur est survenue lors de la connexion',
//                     'error' => $e->getMessage()
//                 ], 500);
//             }
//             return back()->withErrors(['error' => 'Une erreur est survenue'])->withInput();
//         }
//     }

//     /**
//      * Déconnexion de l'utilisateur
//      *
//      * @param Request $request
//      * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
//      */
//     public function logout(Request $request)
//     {
//         auth()->logout();
//         $request->session()->invalidate();
//         $request->session()->regenerateToken();

//         if ($request->expectsJson()) {
//             return response()->json([
//                 'success' => true,
//                 'message' => 'Déconnexion réussie'
//             ]);
//         }

//         return redirect('/');
//     }

//     /**
//      * Obtenir l'URL de redirection selon le rôle
//      *
//      * @param string $role
//      * @return string
//      */
//     private function getRedirectUrl($role)
//     {
//         switch ($role) {
//             case 'admin':
//                 return '/admin/dashboard';
//             case 'organizer':
//                 return '/organizer/dashboard';
//             case 'participant':
//             default:
//                 return '/dashboard';
//         }
//     }
// }
