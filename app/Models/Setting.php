<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Setting extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'settings';

    /**
     * Indicates if the model should be timestamped.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'key',
        'value',
        'type',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'updated_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->updated_at = now();
        });
    }

    /**
     * Accessor pour la valeur avec cast automatique selon le type
     */
    protected function value(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                return match($this->type) {
                    'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
                    'number' => is_numeric($value) ? (float) $value : $value,
                    'json' => json_decode($value, true),
                    default => $value,
                };
            },
            set: function ($value) {
                return match($this->type) {
                    'boolean' => $value ? '1' : '0',
                    'number' => (string) $value,
                    'json' => json_encode($value),
                    default => (string) $value,
                };
            }
        );
    }

    /**
     * Scope pour récupérer une configuration par clé
     */
    public function scopeByKey($query, string $key)
    {
        return $query->where('key', $key);
    }

    /**
     * Méthode statique pour récupérer une valeur de configuration
     */
    public static function get(string $key, $default = null)
    {
        $setting = static::byKey($key)->first();

        return $setting ? $setting->value : $default;
    }

    /**
     * Méthode statique pour définir une valeur de configuration
     */
    public static function set(string $key, $value, string $type = 'string'): self
    {
        return static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'type' => $type,
            ]
        );
    }

    /**
     * Méthode pour vérifier si une clé existe
     */
    public static function has(string $key): bool
    {
        return static::byKey($key)->exists();
    }

    /**
     * Méthode pour supprimer une configuration
     */
    public static function forget(string $key): bool
    {
        return static::byKey($key)->delete();
    }

    /**
     * Méthode pour récupérer toutes les configurations sous forme de tableau
     */
    public static function allAsKeyValue(): array
    {
        return static::query()
            ->get()
            ->pluck('value', 'key')
            ->toArray();
    }


}
