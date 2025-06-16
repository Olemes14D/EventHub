<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Setting;
use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    /**
     * Display organizer settings dashboard
     */
    public function index()
    {
        $user = Auth::user();

        // Get user's API keys
        $apiKeys = ApiKey::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Get user's notification preferences (from settings table)
        $notificationSettings = $this->getUserNotificationSettings($user->id);

        // Get account statistics
        $stats = [
            'events_created' => $user->events()->count(),
            'total_tickets_sold' => $user->events()->withCount('tickets')->get()->sum('tickets_count'),
            'account_created' => $user->created_at->diffForHumans(),
            'last_login' => $user->last_login_at ? $user->last_login_at->diffForHumans() : 'N/A'
        ];

        return view('organizer.settings.index', compact('user', 'apiKeys', 'notificationSettings', 'stats'));
    }

    /**
     * Show profile settings form
     */
    public function profile()
    {
        $user = Auth::user();
        return view('organizer.settings.profile', compact('user'));
    }

    /**
     * Update profile information
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id)
            ],
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'bio' => 'nullable|string|max:1000',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $updateData = $request->only([
            'first_name', 'last_name', 'email', 'phone', 'date_of_birth', 'bio'
        ]);

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $updateData['profile_picture'] = $path;
        }

        $user->update($updateData);

        return redirect()->route('organizer.settings.profile')
            ->with('success', 'Profil mis à jour avec succès.');
    }

    /**
     * Show security settings
     */
    public function security()
    {
        $user = Auth::user();

        // Get user's social logins
        $socialLogins = $user->socialLogins()->get();

        return view('organizer.settings.security', compact('user', 'socialLogins'));
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $user = Auth::user();

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password_hash)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        // Update password
        $user->update([
            'password_hash' => Hash::make($request->new_password)
        ]);

        return redirect()->route('organizer.settings.security')
            ->with('success', 'Mot de passe mis à jour avec succès.');
    }

    /**
     * Show notification settings
     */
    public function notifications()
    {
        $user = Auth::user();
        $settings = $this->getUserNotificationSettings($user->id);

        return view('organizer.settings.notifications', compact('settings'));
    }

    /**
     * Update notification settings
     */
    public function updateNotifications(Request $request)
    {
        $user = Auth::user();

        $settings = [
            'email_new_registration' => $request->has('email_new_registration'),
            'email_ticket_sale' => $request->has('email_ticket_sale'),
            'email_event_reminder' => $request->has('email_event_reminder'),
            'email_team_invitation' => $request->has('email_team_invitation'),
            'email_marketing' => $request->has('email_marketing'),
            'sms_important_updates' => $request->has('sms_important_updates'),
            'sms_event_reminders' => $request->has('sms_event_reminders'),
            'push_new_messages' => $request->has('push_new_messages'),
            'push_event_updates' => $request->has('push_event_updates'),
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => "user_{$user->id}_{$key}"],
                [
                    'value' => $value ? '1' : '0',
                    'type' => 'boolean'
                ]
            );
        }

        return redirect()->route('organizer.settings.notifications')
            ->with('success', 'Préférences de notification mises à jour.');
    }

    /**
     * Show API keys management
     */
    public function apiKeys()
    {
        $user = Auth::user();
        $apiKeys = ApiKey::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('organizer.settings.api-keys', compact('apiKeys'));
    }

    /**
     * Create new API key
     */
    public function createApiKey(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'permissions' => 'required|array',
            'permissions.*' => 'in:read_events,write_events,read_tickets,write_tickets,read_users,write_users'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();

        // Generate unique API key
        do {
            $key = 'ew_' . Str::random(32);
        } while (ApiKey::where('key', $key)->exists());

        ApiKey::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'key' => $key,
            'permissions' => json_encode($request->permissions),
            'status' => 'active'
        ]);

        return redirect()->route('organizer.settings.api-keys')
            ->with('success', 'Clé API créée avec succès.')
            ->with('new_api_key', $key);
    }

    /**
     * Revoke API key
     */
    public function revokeApiKey($id)
    {
        $user = Auth::user();

        $apiKey = ApiKey::where('user_id', $user->id)
            ->where('id', $id)
            ->firstOrFail();

        $apiKey->update(['status' => 'inactive']);

        return redirect()->route('organizer.settings.api-keys')
            ->with('success', 'Clé API révoquée avec succès.');
    }

    /**
     * Delete API key
     */
    public function deleteApiKey($id)
    {
        $user = Auth::user();

        $apiKey = ApiKey::where('user_id', $user->id)
            ->where('id', $id)
            ->firstOrFail();

        $apiKey->delete();

        return redirect()->route('organizer.settings.api-keys')
            ->with('success', 'Clé API supprimée avec succès.');
    }

    /**
     * Show account settings
     */
    public function account()
    {
        $user = Auth::user();

        // Get account activity statistics
        $stats = [
            'total_events' => $user->events()->count(),
            'active_events' => $user->events()->where('status', 'published')->count(),
            'total_revenue' => $user->events()->withSum('tickets', 'price_paid')->get()->sum('tickets_sum_price_paid') ?? 0,
            'total_participants' => $user->events()->withCount('tickets')->get()->sum('tickets_count'),
            'account_age_days' => $user->created_at->diffInDays(now()),
        ];

        return view('organizer.settings.account', compact('user', 'stats'));
    }

    /**
     * Update account status
     */
    public function updateAccountStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:active,inactive'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        $user = Auth::user();
        $user->update(['status' => $request->status]);

        $message = $request->status === 'active'
            ? 'Compte activé avec succès.'
            : 'Compte désactivé. Vous pouvez le réactiver à tout moment.';

        return redirect()->route('organizer.settings.account')
            ->with('success', $message);
    }

    /**
     * Show account deletion confirmation
     */
    public function deleteAccount()
    {
        $user = Auth::user();

        // Check if user has active events
        $activeEvents = $user->events()->whereIn('status', ['published', 'draft'])->count();

        return view('organizer.settings.delete-account', compact('activeEvents'));
    }

    /**
     * Process account deletion
     */
    public function processAccountDeletion(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required',
            'confirmation' => 'required|in:DELETE_MY_ACCOUNT'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        $user = Auth::user();

        // Verify password
        if (!Hash::check($request->password, $user->password_hash)) {
            return redirect()->back()
                ->withErrors(['password' => 'Mot de passe incorrect.']);
        }

        // Check for active events
        $activeEvents = $user->events()->whereIn('status', ['published', 'draft'])->count();
        if ($activeEvents > 0) {
            return redirect()->back()
                ->withErrors(['general' => 'Vous ne pouvez pas supprimer votre compte tant que vous avez des événements actifs.']);
        }

        // Anonymize user data instead of hard delete
        $user->update([
            'email' => 'deleted_' . $user->id . '@deleted.com',
            'first_name' => 'Utilisateur',
            'last_name' => 'Supprimé',
            'phone' => null,
            'bio' => null,
            'profile_picture' => null,
            'status' => 'suspended'
        ]);

        // Logout user
        Auth::logout();

        return redirect()->route('login')
            ->with('success', 'Votre compte a été supprimé avec succès.');
    }

    /**
     * Export user data (GDPR compliance)
     */
    public function exportData()
    {
        $user = Auth::user();

        $data = [
            'user_info' => $user->toArray(),
            'events' => $user->events()->with(['tickets', 'teamMembers'])->get()->toArray(),
            'api_keys' => $user->apiKeys()->get()->toArray(),
            'notifications' => $this->getUserNotificationSettings($user->id),
            'exported_at' => now()->toISOString()
        ];

        $filename = 'user_data_' . $user->id . '_' . now()->format('Y_m_d_H_i_s') . '.json';

        return response()->json($data)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Get user notification settings
     */
    private function getUserNotificationSettings($userId)
    {
        $defaultSettings = [
            'email_new_registration' => true,
            'email_ticket_sale' => true,
            'email_event_reminder' => true,
            'email_team_invitation' => true,
            'email_marketing' => false,
            'sms_important_updates' => true,
            'sms_event_reminders' => false,
            'push_new_messages' => true,
            'push_event_updates' => true,
        ];

        $settings = Setting::where('key', 'LIKE', "user_{$userId}_%")->get();

        $userSettings = [];
        foreach ($settings as $setting) {
            $key = str_replace("user_{$userId}_", '', $setting->key);
            $userSettings[$key] = $setting->value === '1';
        }

        return array_merge($defaultSettings, $userSettings);
    }
}
