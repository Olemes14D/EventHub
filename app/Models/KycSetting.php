<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class KycSetting extends Model
{
    /**
     * Nom de la table
     */
    protected $table = 'kyc_settings';

    /**
     * Les attributs qui peuvent être assignés en masse
     */
    protected $fillable = [
        'key_name',
        'value',
        'description',
    ];

    /**
     * Les attributs qui doivent être castés
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Constantes pour les clés de paramètres
     */
    const MAX_FILE_SIZE = 'max_file_size';
    const ALLOWED_DOCUMENT_TYPES = 'allowed_document_types';
    const AUTO_APPROVE_INDIVIDUAL = 'auto_approve_individual';
    const AUTO_APPROVE_BUSINESS = 'auto_approve_business';
    const REQUIRE_SELFIE = 'require_selfie';

    /**
     * Méthodes statiques pour récupérer les paramètres
     */
    public static function getValue(string $key, $default = null)
    {
        $cacheKey = "kyc_setting_{$key}";

        return Cache::remember($cacheKey, 3600, function () use ($key, $default) {
            $setting = self::where('key_name', $key)->first();

            if (!$setting) {
                return $default;
            }

            // Conversion automatique des types
            return self::castValue($setting->value);
        });
    }

    public static function setValue(string $key, $value, string $description = null): void
    {
        $setting = self::updateOrCreate(
            ['key_name' => $key],
            [
                'value' => is_bool($value) ? (int)$value : $value,
                'description' => $description,
            ]
        );

        // Vider le cache
        Cache::forget("kyc_setting_{$key}");
    }

    public static function getMaxFileSize(): int
    {
        return (int) self::getValue(self::MAX_FILE_SIZE, 5242880); // 5MB par défaut
    }

    public static function getAllowedDocumentTypes(): array
    {
        $types = self::getValue(self::ALLOWED_DOCUMENT_TYPES, 'jpg,jpeg,png,pdf');
        return explode(',', $types);
    }

    public static function isAutoApprovalEnabled(string $type): bool
    {
        $key = $type === 'individual' ? self::AUTO_APPROVE_INDIVIDUAL : self::AUTO_APPROVE_BUSINESS;
        return (bool) self::getValue($key, false);
    }

    public static function isSelfieRequired(): bool
    {
        return (bool) self::getValue(self::REQUIRE_SELFIE, true);
    }

    /**
     * Récupérer tous les paramètres
     */
    public static function getAll(): array
    {
        return Cache::remember('kyc_settings_all', 3600, function () {
            return self::pluck('value', 'key_name')->toArray();
        });
    }

    /**
     * Vider tout le cache des paramètres
     */
    public static function clearCache(): void
    {
        $keys = self::pluck('key_name');

        foreach ($keys as $key) {
            Cache::forget("kyc_setting_{$key}");
        }

        Cache::forget('kyc_settings_all');
    }

    /**
     * Conversion automatique des types
     */
    private static function castValue($value)
    {
        // Booléens
        if (in_array($value, ['0', '1'])) {
            return (bool) $value;
        }

        // Nombres
        if (is_numeric($value)) {
            return str_contains($value, '.') ? (float) $value : (int) $value;
        }

        // JSON
        if (is_string($value) && (str_starts_with($value, '{') || str_starts_with($value, '['))) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }

        return $value;
    }

    /**
     * Méthodes d'instance
     */
    public function getValueAttribute($value)
    {
        return self::castValue($value);
    }

    public function setValueAttribute($value)
    {
        $this->attributes['value'] = is_bool($value) ? (int)$value : $value;
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        // Vider le cache quand un paramètre est modifié
        static::saved(function ($setting) {
            Cache::forget("kyc_setting_{$setting->key_name}");
            Cache::forget('kyc_settings_all');
        });

        static::deleted(function ($setting) {
            Cache::forget("kyc_setting_{$setting->key_name}");
            Cache::forget('kyc_settings_all');
        });
    }

    /**
     * Méthodes de validation
     */
    public static function getValidationRules(): array
    {
        return [
            'key_name' => 'required|string|max:100|unique:kyc_settings,key_name',
            'value' => 'nullable',
            'description' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Paramètres par défaut
     */
    public static function getDefaultSettings(): array
    {
        return [
            self::MAX_FILE_SIZE => [
                'value' => 5242880,
                'description' => 'Taille maximale des fichiers en bytes (5MB)'
            ],
            self::ALLOWED_DOCUMENT_TYPES => [
                'value' => 'jpg,jpeg,png,pdf',
                'description' => 'Types de fichiers autorisés'
            ],
            self::AUTO_APPROVE_INDIVIDUAL => [
                'value' => 0,
                'description' => 'Approbation automatique pour les particuliers'
            ],
            self::AUTO_APPROVE_BUSINESS => [
                'value' => 0,
                'description' => 'Approbation automatique pour les entreprises'
            ],
            self::REQUIRE_SELFIE => [
                'value' => 1,
                'description' => 'Selfie obligatoire pour la vérification'
            ],
        ];
    }
}
