<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventTeam;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    /**
     * Display team management interface
     */
    public function index()
    {
        $organizer = Auth::user();

        // Get all events where user is organizer
        $events = Event::where('organizer_id', $organizer->id)->get();

        // Get all team members across all events
        $teamMembers = EventTeam::with(['user', 'event'])
            ->whereHas('event', function($query) use ($organizer) {
                $query->where('organizer_id', $organizer->id);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Statistics
        $stats = [
            'total_members' => EventTeam::whereHas('event', function($query) use ($organizer) {
                $query->where('organizer_id', $organizer->id);
            })->distinct('user_id')->count(),
            'total_events_with_team' => Event::where('organizer_id', $organizer->id)
                ->whereHas('teamMembers')->count(),
            'active_collaborations' => EventTeam::whereHas('event', function($query) use ($organizer) {
                $query->where('organizer_id', $organizer->id)
                      ->where('status', 'published');
            })->count()
        ];

        return view('organizer.team.index', compact('teamMembers', 'events', 'stats'));
    }

    /**
     * Show form to add team member
     */
    public function create()
    {
        $organizer = Auth::user();

        // Get events where user can add team members
        $events = Event::where('organizer_id', $organizer->id)
            ->whereIn('status', ['draft', 'published'])
            ->get();

        return view('organizer.team.create', compact('events'));
    }

    /**
     * Store new team member
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'email' => 'required|email|exists:users,email',
            'role' => 'required|in:organizer,moderator,assistant',
            'permissions' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $organizer = Auth::user();

        // Verify event belongs to organizer
        $event = Event::where('id', $request->event_id)
            ->where('organizer_id', $organizer->id)
            ->firstOrFail();

        // Find user by email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()
                ->withErrors(['email' => 'Utilisateur non trouvé avec cette adresse email.'])
                ->withInput();
        }

        // Check if user is already in team for this event
        $existingMember = EventTeam::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingMember) {
            return redirect()->back()
                ->withErrors(['email' => 'Cet utilisateur fait déjà partie de l\'équipe de cet événement.'])
                ->withInput();
        }

        // Default permissions based on role
        $defaultPermissions = $this->getDefaultPermissions($request->role);
        $permissions = $request->permissions ?? $defaultPermissions;

        // Create team member
        EventTeam::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'role' => $request->role,
            'permissions' => json_encode($permissions)
        ]);

        // Send notification to user (you can implement this)
        // $this->sendTeamInvitationNotification($user, $event, $request->role);

        return redirect()->route('organizer.team.manage')
            ->with('success', 'Membre d\'équipe ajouté avec succès.');
    }

    /**
     * Show edit form for team member
     */
    public function edit($id)
    {
        $organizer = Auth::user();

        $teamMember = EventTeam::with(['user', 'event'])
            ->whereHas('event', function($query) use ($organizer) {
                $query->where('organizer_id', $organizer->id);
            })
            ->findOrFail($id);

        $permissions = json_decode($teamMember->permissions, true) ?? [];

        return view('organizer.team.edit', compact('teamMember', 'permissions'));
    }

    /**
     * Update team member
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'role' => 'required|in:organizer,moderator,assistant',
            'permissions' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $organizer = Auth::user();

        $teamMember = EventTeam::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })->findOrFail($id);

        $permissions = $request->permissions ?? $this->getDefaultPermissions($request->role);

        $teamMember->update([
            'role' => $request->role,
            'permissions' => json_encode($permissions)
        ]);

        return redirect()->route('organizer.team.manage')
            ->with('success', 'Membre d\'équipe mis à jour avec succès.');
    }

    /**
     * Remove team member
     */
    public function destroy($id)
    {
        $organizer = Auth::user();

        $teamMember = EventTeam::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })->findOrFail($id);

        $teamMember->delete();

        return redirect()->route('organizer.team.manage')
            ->with('success', 'Membre d\'équipe supprimé avec succès.');
    }

    /**
     * Show team members for specific event
     */
    public function showEventTeam($eventId)
    {
        $organizer = Auth::user();

        $event = Event::where('id', $eventId)
            ->where('organizer_id', $organizer->id)
            ->firstOrFail();

        $teamMembers = EventTeam::with('user')
            ->where('event_id', $event->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('organizer.team.event-team', compact('event', 'teamMembers'));
    }

    /**
     * Bulk actions for team management
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:delete,change_role',
            'team_member_ids' => 'required|array',
            'team_member_ids.*' => 'exists:event_team,id',
            'new_role' => 'required_if:action,change_role|in:organizer,moderator,assistant'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $organizer = Auth::user();

        $teamMembers = EventTeam::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })->whereIn('id', $request->team_member_ids)->get();

        switch ($request->action) {
            case 'delete':
                foreach ($teamMembers as $member) {
                    $member->delete();
                }
                $message = 'Membres d\'équipe supprimés avec succès.';
                break;

            case 'change_role':
                $permissions = $this->getDefaultPermissions($request->new_role);
                foreach ($teamMembers as $member) {
                    $member->update([
                        'role' => $request->new_role,
                        'permissions' => json_encode($permissions)
                    ]);
                }
                $message = 'Rôles mis à jour avec succès.';
                break;
        }

        return redirect()->route('organizer.team.manage')
            ->with('success', $message);
    }

    /**
     * Get default permissions based on role
     */
    private function getDefaultPermissions($role)
    {
        $permissions = [
            'organizer' => [
                'manage_event' => true,
                'manage_tickets' => true,
                'manage_participants' => true,
                'view_statistics' => true,
                'manage_team' => true,
                'send_messages' => true,
                'manage_livestream' => true
            ],
            'moderator' => [
                'manage_event' => false,
                'manage_tickets' => true,
                'manage_participants' => true,
                'view_statistics' => true,
                'manage_team' => false,
                'send_messages' => true,
                'manage_livestream' => true
            ],
            'assistant' => [
                'manage_event' => false,
                'manage_tickets' => false,
                'manage_participants' => true,
                'view_statistics' => false,
                'manage_team' => false,
                'send_messages' => true,
                'manage_livestream' => false
            ]
        ];

        return $permissions[$role] ?? $permissions['assistant'];
    }

    /**
     * Send team invitation notification
     */
    private function sendTeamInvitationNotification($user, $event, $role)
    {
        // Implement notification logic here
        // You can use Laravel's notification system
        // $user->notify(new TeamInvitationNotification($event, $role));
    }
}
