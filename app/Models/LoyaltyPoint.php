<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class LoyaltyPoint extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'loyalty_points';

    /**
     * Indicates if the model should be timestamped.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'points',
        'action_type',
        'reference_id',
        'description',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = now();
        });
    }

    /**
     * Relation avec le modèle User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope pour les points positifs (gains)
     */
    public function scopeEarned($query): Builder
    {
        return $query->where('points', '>', 0);
    }

    /**
     * Scope pour les points négatifs (dépenses)
     */
    public function scopeSpent($query): Builder
    {
        return $query->where('points', '<', 0);
    }

    /**
     * Scope pour filtrer par type d'action
     */
    public function scopeByActionType($query, string $actionType): Builder
    {
        return $query->where('action_type', $actionType);
    }

    /**
     * Scope pour filtrer par utilisateur
     */
    public function scopeForUser($query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope pour les transactions récentes
     */
    public function scopeRecent($query, int $days = 30): Builder
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Ajouter des points pour un utilisateur
     */
    public static function addPoints(
        int $userId,
        int $points,
        string $actionType,
        ?int $referenceId = null,
        ?string $description = null
    ): self {
        return static::create([
            'user_id' => $userId,
            'points' => abs($points), // Toujours positif pour les gains
            'action_type' => $actionType,
            'reference_id' => $referenceId,
            'description' => $description ?? static::getDefaultDescription($actionType, $points),
        ]);
    }

    /**
     * Déduire des points pour un utilisateur
     */
    public static function deductPoints(
        int $userId,
        int $points,
        string $actionType,
        ?int $referenceId = null,
        ?string $description = null
    ): self {
        return static::create([
            'user_id' => $userId,
            'points' => -abs($points), // Toujours négatif pour les dépenses
            'action_type' => $actionType,
            'reference_id' => $referenceId,
            'description' => $description ?? static::getDefaultDescription($actionType, -$points),
        ]);
    }

    /**
     * Calculer le total des points pour un utilisateur
     */
    public static function getTotalPointsForUser(int $userId): int
    {
        return static::forUser($userId)->sum('points');
    }

    /**
     * Obtenir l'historique des points pour un utilisateur
     */
    public static function getHistoryForUser(int $userId, int $limit = 50)
    {
        return static::forUser($userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Vérifier si un utilisateur a suffisamment de points
     */
    public static function userHasEnoughPoints(int $userId, int $requiredPoints): bool
    {
        return static::getTotalPointsForUser($userId) >= $requiredPoints;
    }

    /**
     * Types d'actions par défaut et leurs descriptions
     */
    public static function getActionTypes(): array
    {
        return [
            'ticket_purchase' => 'Achat de billet',
            'event_creation' => 'Création d\'événement',
            'event_attendance' => 'Participation à un événement',
            'referral' => 'Parrainage',
            'review' => 'Avis laissé',
            'social_share' => 'Partage sur les réseaux sociaux',
            'reward_redemption' => 'Échange de récompense',
            'bonus' => 'Bonus administrateur',
            'penalty' => 'Pénalité',
        ];
    }

    /**
     * Obtenir la description par défaut pour un type d'action
     */
    private static function getDefaultDescription(string $actionType, int $points): string
    {
        $actionTypes = static::getActionTypes();
        $actionName = $actionTypes[$actionType] ?? $actionType;

        if ($points > 0) {
            return "Gain de {$points} points pour : {$actionName}";
        } else {
            return "Dépense de " . abs($points) . " points pour : {$actionName}";
        }
    }

    /**
     * Obtenir les statistiques des points pour un utilisateur
     */
    public static function getStatsForUser(int $userId): array
    {
        $totalPoints = static::getTotalPointsForUser($userId);
        $totalEarned = static::forUser($userId)->earned()->sum('points');
        $totalSpent = abs(static::forUser($userId)->spent()->sum('points'));

        return [
            'current_balance' => $totalPoints,
            'total_earned' => $totalEarned,
            'total_spent' => $totalSpent,
            'transactions_count' => static::forUser($userId)->count(),
        ];
    }

    /**
     * Points gagnés ce mois
     */
    public static function getMonthlyEarnedForUser(int $userId): int
    {
        return static::forUser($userId)
            ->earned()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('points');
    }

    /**
     * Points dépensés ce mois
     */
    public static function getMonthlySpentForUser(int $userId): int
    {
        return abs(static::forUser($userId)
            ->spent()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('points'));
    }

    /**
     * Obtenir le rang de l'utilisateur basé sur ses points
     */
    public static function getUserRank(int $userId): array
    {
        $userPoints = static::getTotalPointsForUser($userId);
        $rank = static::selectRaw('user_id, SUM(points) as total_points')
            ->groupBy('user_id')
            ->havingRaw('SUM(points) > ?', [$userPoints])
            ->count() + 1;

        return [
            'rank' => $rank,
            'points' => $userPoints,
        ];
    }
}
