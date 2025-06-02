<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'role',
        'password_hash',  // ← Utiliser password_hash au lieu de password
        'bio',
        'profile_picture',
        'status',
        'email_verified'
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected $casts = [
        'email_verified' => 'boolean',
        'date_of_birth' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ← SOLUTION 1 : Mutateur pour password
    public function setPasswordAttribute($value)
    {
        $this->attributes['password_hash'] = Hash::make($value);
    }

    // ← SOLUTION 2 : Accessor pour l'authentification
    public function getPasswordAttribute()
    {
        return $this->password_hash;
    }

    // ← SOLUTION 3 : Surcharger la méthode d'authentification
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    // Relations basées sur votre structure
    public function organizedEvents()
    {
        return $this->hasMany(\App\Models\Event::class, 'organizer_id');
    }

    // public function orders()
    // {
    //     return $this->hasMany(\App\Models\Order::class);
    // }

    // public function tickets()
    // {
    //     return $this->hasMany(\App\Models\Ticket::class);
    // }

    // public function sentMessages()
    // {
    //     return $this->hasMany(\App\Models\Message::class, 'sender_id');
    // }

    // public function receivedMessages()
    // {
    //     return $this->hasMany(\App\Models\Message::class, 'recipient_id');
    // }

    // public function notifications()
    // {
    //     return $this->hasMany(\App\Models\Notification::class);
    // }

    public function loyaltyPoints()
    {
        return $this->hasMany(\App\Models\LoyaltyPoint::class);
    }

    public function userRewards()
    {
        return $this->hasMany(\App\Models\UserReward::class);
    }

    public function favoriteEvents()
    {
        return $this->belongsToMany(\App\Models\Event::class, 'event_favorites');
    }

    public function socialLogins()
    {
        return $this->hasMany(\App\Models\SocialLogin::class);
    }

    // public function eventTeams()
    // {
    //     return $this->hasMany(\App\Models\EventTeam::class);
    // }

    // public function reports()
    // {
    //     return $this->hasMany(\App\Models\Report::class, 'reporter_id');
    // }

    // Scopes utiles
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeVerified($query)
    {
        return $query->where('email_verified', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // Méthodes utiles
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isOrganizer()
    {
        return $this->role === 'organizer';
    }

    public function isParticipant()
    {
        return $this->role === 'participant';
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isVerified()
    {
        return $this->email_verified;
    }
}
