@extends('layouts.organizer')

@section('title', 'Modifier l\'événement')

@section('content')
<style>
/* Reset et global */
body {
    margin: 0;
    padding: 0;
}

/* Container général */
.container-fluid {
    width: 100%;
    padding: 0 0.5rem;
}

/* Carte principale */
.card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgb(0 0 0 / 0.07);
    padding: 2rem 2.5rem;
    margin-bottom: 2rem;
}

/* Entête de la carte */
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #e2e8f0;
}

.card-title {
    font-weight: 700;
    font-size: 1.5rem;
    color: #111827;
}

/* Boutons */
.btn {
    border-radius: 8px;
    font-weight: 600;
    padding: 0.5rem 1.25rem;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-primary {
    background-color: #2563eb;
    color: white;
}

.btn-primary:hover {
    background-color: #1d4ed8;
}

.btn-secondary {
    background-color: #6b7280;
    color: white;
}

.btn-secondary:hover {
    background-color: #4b5563;
}

.btn-info {
    background-color: #14b8a6;
    color: white;
}

.btn-info:hover {
    background-color: #0d9488;
}

/* Form Groups - structure verticale claire */
.form-group {
    margin-bottom: 1.5rem;
    width: 100%;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 0.6rem;
    color: #374151;
    font-size: 1rem;
}

/* Champs de saisie */
.form-control,
.form-control-file,
.form-select,
textarea {
    width: 100%;
    padding: 0.65rem 0.85rem;
    font-size: 1rem;
    border: 1.8px solid #d1d5db;
    border-radius: 8px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    font-family: inherit;
    color: #111827;
    resize: vertical;
}

.form-control:focus,
.form-select:focus,
textarea:focus {
    border-color: #2563eb;
    outline: none;
    box-shadow: 0 0 0 3px rgb(37 99 235 / 0.3);
}

/* Texte d’erreur */
.invalid-feedback {
    color: #dc2626;
    font-size: 0.875rem;
    margin-top: 0.3rem;
}

/* Image miniature */
.img-thumbnail {
    border-radius: 8px;
    max-width: 100%;
    max-height: 150px;
    object-fit: cover;
    margin-top: 0.5rem;
    border: 1.5px solid #d1d5db;
}

/* Checkbox */
.custom-control {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
    cursor: pointer;
    user-select: none;
    font-weight: 600;
    color: #374151;
}

.custom-control-input {
    width: 20px;
    height: 20px;
    cursor: pointer;
}

/* Sections multiples */
.row {
    display: flex;
    gap: 2rem;
    flex-wrap: wrap;
    margin-bottom: 1rem;
}

.col-md-4,
.col-md-6,
.col-md-8 {
    flex-grow: 1;
    min-width: 280px;
}

.col-md-8 {
    flex: 0 0 66.6666%;
}

.col-md-6 {
    flex: 0 0 50%;
}

.col-md-4 {
    flex: 0 0 33.3333%;
}

/* Sections visibles selon sélection */
.venue-section {
    padding: 1rem;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: #f9fafb;
    margin-top: 1rem;
}

/* Footer des boutons */
.card-footer {
    border-top: 1px solid #e2e8f0;
    padding-top: 1.5rem;
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
}

/* Responsive */
@media (max-width: 768px) {
    .row {
        flex-direction: column;
    }
    .card-footer {
        flex-direction: column;
        align-items: stretch;
    }
    .card-footer .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Modifier l'événement: {{ $event->title }}</h3>
                    <a href="{{ route('organizer.events.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>

                <form action="{{ route('organizer.events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        <!-- Informations de base -->
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="title">Titre de l'événement *</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                           id="title" name="title" value="{{ old('title', $event->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="short_description">Description courte</label>
                                    <input type="text" class="form-control @error('short_description') is-invalid @enderror"
                                           id="short_description" name="short_description"
                                           value="{{ old('short_description', $event->short_description) }}" maxlength="255">
                                    @error('short_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="description">Description complète</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                              id="description" name="description" rows="6">{{ old('description', $event->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="category_id">Catégorie *</label>
                                    <select class="form-control @error('category_id') is-invalid @enderror"
                                            id="category_id" name="category_id" required>
                                        <option value="">Sélectionner une catégorie</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}"
                                                    {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="cover_image">Image de couverture</label>
                                    <input type="file" class="form-control-file @error('cover_image') is-invalid @enderror"
                                           id="cover_image" name="cover_image" accept="image/*">
                                    @if($event->cover_image)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $event->cover_image) }}"
                                                 alt="Image actuelle" class="img-thumbnail" style="max-width: 200px;">
                                        </div>
                                    @endif
                                    @error('cover_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="status">Statut</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="draft" {{ old('status', $event->status) == 'draft' ? 'selected' : '' }}>Brouillon</option>
                                        <option value="published" {{ old('status', $event->status) == 'published' ? 'selected' : '' }}>Publié</option>
                                        <option value="cancelled" {{ old('status', $event->status) == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                                        <option value="completed" {{ old('status', $event->status) == 'completed' ? 'selected' : '' }}>Terminé</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="visibility">Visibilité</label>
                                    <select class="form-control" id="visibility" name="visibility">
                                        <option value="public" {{ old('visibility', $event->visibility) == 'public' ? 'selected' : '' }}>Public</option>
                                        <option value="private" {{ old('visibility', $event->visibility) == 'private' ? 'selected' : '' }}>Privé</option>
                                        <option value="unlisted" {{ old('visibility', $event->visibility) == 'unlisted' ? 'selected' : '' }}>Non listé</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Dates et horaires -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date">Date et heure de début *</label>
                                    <input type="datetime-local" class="form-control @error('start_date') is-invalid @enderror"
                                           id="start_date" name="start_date"
                                           value="{{ old('start_date', $event->start_date ? $event->start_date->format('Y-m-d\TH:i') : '') }}" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_date">Date et heure de fin</label>
                                    <input type="datetime-local" class="form-control @error('end_date') is-invalid @enderror"
                                           id="end_date" name="end_date"
                                           value="{{ old('end_date', $event->end_date ? $event->end_date->format('Y-m-d\TH:i') : '') }}">
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="registration_deadline">Date limite d'inscription</label>
                                    <input type="datetime-local" class="form-control"
                                           id="registration_deadline" name="registration_deadline"
                                           value="{{ old('registration_deadline', $event->registration_deadline ? $event->registration_deadline->format('Y-m-d\TH:i') : '') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="timezone">Fuseau horaire</label>
                                    <select class="form-control" id="timezone" name="timezone">
                                        <option value="UTC" {{ old('timezone', $event->timezone) == 'UTC' ? 'selected' : '' }}>UTC</option>
                                        <option value="Europe/Paris" {{ old('timezone', $event->timezone) == 'Europe/Paris' ? 'selected' : '' }}>Europe/Paris</option>
                                        <option value="America/New_York" {{ old('timezone', $event->timezone) == 'America/New_York' ? 'selected' : '' }}>America/New_York</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Lieu -->
                        <div class="form-group">
                            <label for="venue_type">Type de lieu *</label>
                            <select class="form-control @error('venue_type') is-invalid @enderror"
                                    id="venue_type" name="venue_type" required>
                                <option value="physical" {{ old('venue_type', $event->venue_type) == 'physical' ? 'selected' : '' }}>Physique</option>
                                <option value="virtual" {{ old('venue_type', $event->venue_type) == 'virtual' ? 'selected' : '' }}>Virtuel</option>
                                <option value="hybrid" {{ old('venue_type', $event->venue_type) == 'hybrid' ? 'selected' : '' }}>Hybride</option>
                            </select>
                            @error('venue_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="physical-venue" class="venue-section">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="venue_name">Nom du lieu</label>
                                        <input type="text" class="form-control" id="venue_name" name="venue_name"
                                               value="{{ old('venue_name', $event->venue_name) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="max_capacity">Capacité maximale</label>
                                        <input type="number" class="form-control" id="max_capacity" name="max_capacity"
                                               value="{{ old('max_capacity', $event->max_capacity) }}" min="1">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="venue_address">Adresse</label>
                                <textarea class="form-control" id="venue_address" name="venue_address" rows="2">{{ old('venue_address', $event->venue_address) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="venue_city">Ville</label>
                                        <input type="text" class="form-control" id="venue_city" name="venue_city"
                                               value="{{ old('venue_city', $event->venue_city) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="venue_country">Pays</label>
                                        <input type="text" class="form-control" id="venue_country" name="venue_country"
                                               value="{{ old('venue_country', $event->venue_country) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="virtual-venue" class="venue-section">
                            <div class="form-group">
                                <label for="livestream_url">URL de diffusion</label>
                                <input type="url" class="form-control" id="livestream_url" name="livestream_url"
                                       value="{{ old('livestream_url', $event->livestream_url) }}">
                            </div>
                        </div>

                        <!-- Options avancées -->
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="is_recurring"
                                       name="is_recurring" value="1" {{ old('is_recurring', $event->is_recurring) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_recurring">Événement récurrent</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="featured"
                                       name="featured" value="1" {{ old('featured', $event->featured) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="featured">Événement mis en avant</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="tags">Tags (séparés par des virgules)</label>
                            <input type="text" class="form-control" id="tags" name="tags"
                                   value="{{ old('tags', is_array($event->tags) ? implode(', ', $event->tags) : '') }}"
                                   placeholder="musique, concert, live">
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Mettre à jour l'événement
                        </button>
                        <a href="{{ route('organizer.events.show', $event->id) }}" class="btn btn-info">
                            <i class="fas fa-eye"></i> Voir l'événement
                        </a>
                        <a href="{{ route('organizer.events.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const venueTypeSelect = document.getElementById('venue_type');
    const physicalVenue = document.getElementById('physical-venue');
    const virtualVenue = document.getElementById('virtual-venue');

    function toggleVenueFields() {
        const selectedType = venueTypeSelect.value;

        if (selectedType === 'physical') {
            physicalVenue.style.display = 'block';
            virtualVenue.style.display = 'none';
        } else if (selectedType === 'virtual') {
            physicalVenue.style.display = 'none';
            virtualVenue.style.display = 'block';
        } else if (selectedType === 'hybrid') {
            physicalVenue.style.display = 'block';
            virtualVenue.style.display = 'block';
        }
    }

    venueTypeSelect.addEventListener('change', toggleVenueFields);
    toggleVenueFields(); // Initial call
});
</script>
@endsection
