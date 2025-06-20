<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class StoreEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var \Illuminate\Contracts\Auth\StatefulGuard $auth */
        $auth = auth();

        return $auth->check() &&
            ($auth->user()->role === 'organizer' || $auth->user()->role === 'admin');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Informations de base
            'title' => [
                'required',
                'string',
                'max:255',
                'min:3'
            ],
            'description' => [
                'required',
                'string',
                'min:10'
            ],
            'short_description' => [
                'nullable',
                'string',
                'max:500'
            ],
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id'
            ],

            // Dates et horaires
            'start_date' => [
                'required',
                'date',
                'after:now'
            ],
            'end_date' => [
                'required',
                'date',
                'after:start_date'
            ],
            'timezone' => [
                'required',
                'string',
                'in:' . implode(',', timezone_identifiers_list())
            ],
            'registration_deadline' => [
                'nullable',
                'date',
                'before:start_date'
            ],

            // Lieu et type
            'venue_type' => [
                'required',
                Rule::in(['physical', 'virtual', 'hybrid'])
            ],
            'venue_name' => [
                'required_if:venue_type,physical,hybrid',
                'nullable',
                'string',
                'max:255'
            ],
            'venue_address' => [
                'required_if:venue_type,physical,hybrid',
                'nullable',
                'string'
            ],
            'venue_city' => [
                'required_if:venue_type,physical,hybrid',
                'nullable',
                'string',
                'max:100'
            ],
            'venue_country' => [
                'required_if:venue_type,physical,hybrid',
                'nullable',
                'string',
                'max:100'
            ],
            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90'
            ],
            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180'
            ],
            'livestream_url' => [
                'required_if:venue_type,virtual,hybrid',
                'nullable',
                'url'
            ],

            // Capacité et statut
            'max_capacity' => [
                'nullable',
                'integer',
                'min:1',
                'max:1000000'
            ],
            'status' => [
                'nullable',
                Rule::in(['draft', 'published'])
            ],
            'visibility' => [
                'nullable',
                Rule::in(['public', 'private', 'unlisted'])
            ],
            'featured' => [
                'nullable',
                'boolean'
            ],

            // Récurrence
            'is_recurring' => [
                'nullable',
                'boolean'
            ],
            'recurrence_pattern' => [
                'nullable',
                'array',
                'required_if:is_recurring,true'
            ],
            'recurrence_pattern.frequency' => [
                'required_if:is_recurring,true',
                Rule::in(['daily', 'weekly', 'monthly', 'yearly'])
            ],
            'recurrence_pattern.interval' => [
                'required_if:is_recurring,true',
                'integer',
                'min:1',
                'max:365'
            ],
            'recurrence_pattern.end_date' => [
                'nullable',
                'date',
                'after:start_date'
            ],
            'recurrence_pattern.occurrences' => [
                'nullable',
                'integer',
                'min:1',
                'max:100'
            ],

            // Médias
            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:5120' // 5MB
            ],
            'gallery' => [
                'nullable',
                'array',
                'max:10'
            ],
            'gallery.*' => [
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:5120'
            ],

            // Tags
            'tags' => [
                'nullable',
                'array',
                'max:10'
            ],
            'tags.*' => [
                'string',
                'max:50',
                'min:2'
            ],

            // Types de billets (si fournis lors de la création)
            'ticket_types' => [
                'nullable',
                'array',
                'min:1',
                'max:10'
            ],
            'ticket_types.*.name' => [
                'required_with:ticket_types',
                'string',
                'max:100'
            ],
            'ticket_types.*.description' => [
                'nullable',
                'string',
                'max:500'
            ],
            'ticket_types.*.price' => [
                'required_with:ticket_types',
                'numeric',
                'min:0',
                'max:999999.99'
            ],
            'ticket_types.*.currency' => [
                'required_with:ticket_types',
                'string',
                'size:3',
                'in:EUR,USD,GBP,CAD,AUD,JPY,CHF,CNY,SEK,NOK,DKK,PLN,CZK,HUF,RON,BGN,HRK,RUB,TRY,BRL,MXN,INR,SGD,HKD,NZD,ZAR,THB,MYR,IDR,PHP,VND,KRW,TWD,ILS,EGP,MAD,TND,DZD,LYD,AOA,BWP,SZL,LSL,MZN,ZMW,MWK,RWF,BIF,KES,UGX,TZS,ETB,SOS,DJF,SCR,MUR,KMF,MGA,XOF,XAF,GMD,SLE,GHS,NGN,LRD,SLL,GNF,CDF,XDR,SDG,SSP,ERN'
            ],
            'ticket_types.*.quantity_available' => [
                'nullable',
                'integer',
                'min:1'
            ],
            'ticket_types.*.sale_start_date' => [
                'nullable',
                'date',
                'before:start_date'
            ],
            'ticket_types.*.sale_end_date' => [
                'nullable',
                'date',
                'after:ticket_types.*.sale_start_date',
                'before:start_date'
            ],
            'ticket_types.*.min_quantity_per_order' => [
                'nullable',
                'integer',
                'min:1'
            ],
            'ticket_types.*.max_quantity_per_order' => [
                'nullable',
                'integer',
                'min:1',
                'gte:ticket_types.*.min_quantity_per_order'
            ],
            'ticket_types.*.access_type' => [
                'nullable',
                Rule::in(['physical', 'virtual', 'both'])
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            // Messages généraux
            'title.required' => 'Le titre de l\'événement est obligatoire.',
            'title.min' => 'Le titre doit contenir au moins 3 caractères.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'description.required' => 'La description de l\'événement est obligatoire.',
            'description.min' => 'La description doit contenir au moins 10 caractères.',
            'category_id.required' => 'Veuillez sélectionner une catégorie.',
            'category_id.exists' => 'La catégorie sélectionnée n\'existe pas.',

            // Messages pour les dates
            'start_date.required' => 'La date de début est obligatoire.',
            'start_date.after' => 'La date de début doit être dans le futur.',
            'end_date.required' => 'La date de fin est obligatoire.',
            'end_date.after' => 'La date de fin doit être après la date de début.',
            'timezone.required' => 'Le fuseau horaire est obligatoire.',
            'registration_deadline.before' => 'La date limite d\'inscription doit être avant le début de l\'événement.',

            // Messages pour le lieu
            'venue_type.required' => 'Le type de lieu est obligatoire.',
            'venue_name.required_if' => 'Le nom du lieu est obligatoire pour les événements physiques.',
            'venue_address.required_if' => 'L\'adresse est obligatoire pour les événements physiques.',
            'venue_city.required_if' => 'La ville est obligatoire pour les événements physiques.',
            'venue_country.required_if' => 'Le pays est obligatoire pour les événements physiques.',
            'livestream_url.required_if' => 'L\'URL de diffusion est obligatoire pour les événements virtuels.',
            'livestream_url.url' => 'L\'URL de diffusion doit être une URL valide.',

            // Messages pour la capacité
            'max_capacity.min' => 'La capacité maximale doit être d\'au moins 1 personne.',
            'max_capacity.max' => 'La capacité maximale ne peut pas dépasser 1 000 000.',

            // Messages pour les médias
            'cover_image.image' => 'L\'image de couverture doit être un fichier image.',
            'cover_image.mimes' => 'L\'image de couverture doit être au format JPEG, PNG, JPG ou WebP.',
            'cover_image.max' => 'L\'image de couverture ne peut pas dépasser 5 MB.',
            'gallery.max' => 'Vous ne pouvez pas ajouter plus de 10 images à la galerie.',
            'gallery.*.image' => 'Chaque fichier de la galerie doit être une image.',
            'gallery.*.max' => 'Chaque image de la galerie ne peut pas dépasser 5 MB.',

            // Messages pour les tags
            'tags.max' => 'Vous ne pouvez pas ajouter plus de 10 tags.',
            'tags.*.min' => 'Chaque tag doit contenir au moins 2 caractères.',
            'tags.*.max' => 'Chaque tag ne peut pas dépasser 50 caractères.',

            // Messages pour les types de billets
            'ticket_types.min' => 'Au moins un type de billet est requis.',
            'ticket_types.max' => 'Vous ne pouvez pas créer plus de 10 types de billets.',
            'ticket_types.*.name.required_with' => 'Le nom du type de billet est obligatoire.',
            'ticket_types.*.price.required_with' => 'Le prix du billet est obligatoire.',
            'ticket_types.*.price.min' => 'Le prix ne peut pas être négatif.',
            'ticket_types.*.currency.required_with' => 'La devise est obligatoire.',
            'ticket_types.*.currency.size' => 'La devise doit être un code à 3 lettres (ex: EUR).',
            'ticket_types.*.quantity_available.min' => 'La quantité disponible doit être d\'au moins 1.',
            'ticket_types.*.min_quantity_per_order.min' => 'La quantité minimum par commande doit être d\'au moins 1.',
            'ticket_types.*.max_quantity_per_order.gte' => 'La quantité maximum doit être supérieure ou égale à la quantité minimum.'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title' => 'titre',
            'description' => 'description',
            'short_description' => 'description courte',
            'category_id' => 'catégorie',
            'start_date' => 'date de début',
            'end_date' => 'date de fin',
            'timezone' => 'fuseau horaire',
            'venue_type' => 'type de lieu',
            'venue_name' => 'nom du lieu',
            'venue_address' => 'adresse',
            'venue_city' => 'ville',
            'venue_country' => 'pays',
            'max_capacity' => 'capacité maximale',
            'cover_image' => 'image de couverture',
            'livestream_url' => 'URL de diffusion',
            'registration_deadline' => 'date limite d\'inscription'
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Validation personnalisée pour les coordonnées GPS
            if ($this->filled(['latitude', 'longitude'])) {
                if (!$this->filled('latitude') || !$this->filled('longitude')) {
                    $validator->errors()->add('coordinates', 'Si vous fournissez des coordonnées GPS, la latitude et la longitude sont toutes deux requises.');
                }
            }

            // Validation pour la récurrence
            if ($this->boolean('is_recurring')) {
                $pattern = $this->input('recurrence_pattern', []);

                if (!isset($pattern['end_date']) && !isset($pattern['occurrences'])) {
                    $validator->errors()->add('recurrence_pattern', 'Pour un événement récurrent, vous devez spécifier soit une date de fin soit un nombre d\'occurrences.');
                }
            }

            // Validation de la cohérence des types de billets
            if ($this->has('ticket_types')) {
                foreach ($this->input('ticket_types', []) as $index => $ticketType) {
                    // Vérifier que le type d'accès est compatible avec le type de lieu
                    if (isset($ticketType['access_type'])) {
                        $venueType = $this->input('venue_type');
                        $accessType = $ticketType['access_type'];

                        if ($venueType === 'physical' && $accessType === 'virtual') {
                            $validator->errors()->add("ticket_types.{$index}.access_type", 'Un billet virtuel ne peut pas être créé pour un événement uniquement physique.');
                        }

                        if ($venueType === 'virtual' && $accessType === 'physical') {
                            $validator->errors()->add("ticket_types.{$index}.access_type", 'Un billet physique ne peut pas être créé pour un événement uniquement virtuel.');
                        }
                    }
                }
            }
        });
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Nettoyer et formater les données avant validation
        if ($this->has('tags') && is_string($this->tags)) {
            $this->merge([
                'tags' => array_filter(array_map('trim', explode(',', $this->tags)))
            ]);
        }

        // Convertir les booléens
        if ($this->has('is_recurring')) {
            $this->merge([
                'is_recurring' => filter_var($this->is_recurring, FILTER_VALIDATE_BOOLEAN)
            ]);
        }

        if ($this->has('featured')) {
            $this->merge([
                'featured' => filter_var($this->featured, FILTER_VALIDATE_BOOLEAN)
            ]);
        }

        // Définir des valeurs par défaut
        $this->merge([
            'status' => $this->input('status', 'draft'),
            'visibility' => $this->input('visibility', 'public'),
            'timezone' => $this->input('timezone', config('app.timezone', 'UTC'))
        ]);
    }
}
