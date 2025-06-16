@extends('layouts.organizer')

@section('title', 'Nouveau Message')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Nouveau Message</h1>
            <p class="mb-0 text-muted">Envoyez un message à vos participants</p>
        </div>
        <a href="{{ route('organizer.messages.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Formulaire de message -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Composer un Message</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('organizer.messages.store') }}" id="messageForm">
                        @csrf

                        <!-- Type de message -->
                        <div class="form-group mb-3">
                            <label for="message_type" class="form-label">Type de message <span class="text-danger">*</span></label>
                            <select name="message_type" id="message_type" class="form-select @error('message_type') is-invalid @enderror" required onchange="updateRecipientOptions()">
                                <option value="">Sélectionnez un type</option>
                                <option value="direct" {{ old('message_type') == 'direct' ? 'selected' : '' }}>Message direct</option>
                                <option value="event_inquiry" {{ old('message_type') == 'event_inquiry' ? 'selected' : '' }}>Réponse à une demande</option>
                                <option value="support" {{ old('message_type') == 'support' ? 'selected' : '' }}>Support</option>
                            </select>
                            @error('message_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Événement associé -->
                        <div class="form-group mb-3" id="event_selection" style="display: none;">
                            <label for="event_id" class="form-label">Événement associé</label>
                            <select name="event_id" id="event_id" class="form-select @error('event_id') is-invalid @enderror" onchange="loadEventParticipants()">
                                <option value="">Sélectionnez un événement</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->title }} - {{ $event->start_date->format('d/m/Y') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('event_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Sélectionnez un événement pour filtrer les destinataires</small>
                        </div>

                        <!-- Destinataire -->
                        <div class="form-group mb-3">
                            <label for="recipient_type" class="form-label">Destinataires <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="col-md-4">
                                    <select name="recipient_type" id="recipient_type" class="form-select @error('recipient_type') is-invalid @enderror" onchange="updateRecipientSelection()">
                                        <option value="single">Un utilisateur</option>
                                        <option value="multiple">Plusieurs utilisateurs</option>
                                        <option value="event_participants">Participants d'un événement</option>
                                        <option value="all_participants">Tous mes participants</option>
                                    </select>
                                </div>
                                <div class="col-md-8" id="recipient_selection">
                                    <select name="recipient_id" id="recipient_id" class="form-select @error('recipient_id') is-invalid @enderror">
                                        <option value="">Sélectionnez un destinataire</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('recipient_id') == $user->id ? 'selected' : '' }}>
                                                {{ $user->first_name }} {{ $user->last_name }} ({{ $user->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @error('recipient_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @error('recipient_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Sélection multiple (caché par défaut) -->
                        <div class="form-group mb-3" id="multiple_recipients" style="display: none;">
                            <label class="form-label">Sélectionnez les destinataires</label>
                            <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="select_all_recipients">
                                    <label class="form-check-label font-weight-bold" for="select_all_recipients">
                                        Sélectionner tout
                                    </label>
                                </div>
                                <hr>
                                <div id="recipients_list">
                                    @foreach($users as $user)
                                        <div class="form-check mb-1">
                                            <input class="form-check-input recipient-checkbox" type="checkbox"
                                                   name="recipient_ids[]" value="{{ $user->id }}" id="user_{{ $user->id }}">
                                            <label class="form-check-label" for="user_{{ $user->id }}">
                                                {{ $user->first_name }} {{ $user->last_name }}
                                                <small class="text-muted">({{ $user->email }})</small>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Sujet -->
                        <div class="form-group mb-3">
                            <label for="subject" class="form-label">Sujet <span class="text-danger">*</span></label>
                            <input type="text" name="subject" id="subject"
                                   class="form-control @error('subject') is-invalid @enderror"
                                   value="{{ old('subject', request('reply_to') ? 'Re: ' : '') }}"
                                   placeholder="Entrez le sujet du message" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Contenu -->
                        <div class="form-group mb-3">
                            <label for="content" class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea name="content" id="content"
                                      class="form-control @error('content') is-invalid @enderror"
                                      rows="10" placeholder="Tapez votre message ici..." required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                <span id="char_count">0</span> caractères
                            </small>
                        </div>

                        <!-- Options avancées -->
                        <div class="card border-light mb-3">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <a data-toggle="collapse" href="#advanced_options" class="text-decoration-none">
                                        <i class="fas fa-cog"></i> Options avancées
                                    </a>
                                </h6>
                            </div>
                            <div class="collapse" id="advanced_options">
                                <div class="card-body">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="send_email_notification"
                                               id="send_email_notification" value="1" {{ old('send_email_notification') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="send_email_notification">
                                            Envoyer une notification par email
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="save_template"
                                               id="save_template" value="1">
                                        <label class="form-check-label" for="save_template">
                                            Sauvegarder comme modèle
                                        </label>
                                    </div>
                                    <div class="form-group" id="template_name_group" style="display: none;">
                                        <label for="template_name" class="form-label">Nom du modèle</label>
                                        <input type="text" name="template_name" id="template_name"
                                               class="form-control" placeholder="Nom du modèle">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Envoyer le Message
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="saveDraft()">
                                <i class="fas fa-save"></i> Sauvegarder comme brouillon
                            </button>
                            <button type="button" class="btn btn-outline-info" onclick="previewMessage()">
                                <i class="fas fa-eye"></i> Aperçu
                            </button>
                        </div>

                        <!-- Champs cachés pour la réponse -->
                        @if(request('reply_to'))
                            <input type="hidden" name="reply_to" value="{{ request('reply_to') }}">
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Modèles de messages -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Modèles de Messages</h6>
                </div>
                <div class="card-body">
                    @if($templates && $templates->count() > 0)
                        <div class="list-group">
                            @foreach($templates as $template)
                                <a href="#" class="list-group-item list-group-item-action"
                                   onclick="loadTemplate('{{ $template->id }}')">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $template->name }}</h6>
                                        <small>{{ $template->created_at->format('d/m/Y') }}</small>
                                    </div>
                                    <p class="mb-1">{{ Str::limit($template->content, 100) }}</p>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">Aucun modèle disponible</p>
                    @endif
                </div>
            </div>

            <!-- Statistiques -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-right">
                                <div class="h4 font-weight-bold text-primary">{{ $totalSent }}</div>
                                <div class="small text-muted">Messages envoyés</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="h4 font-weight-bold text-info">{{ $totalReceived }}</div>
                            <div class="small text-muted">Messages reçus</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Conseils -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Conseils</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-lightbulb text-warning me-2"></i>
                            <small>Personnalisez vos messages pour améliorer l'engagement</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-clock text-info me-2"></i>
                            <small>Les messages envoyés le matin ont un meilleur taux d'ouverture</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-users text-success me-2"></i>
                            <small>Segmentez vos destinataires par événement pour plus de pertinence</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'aperçu -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Aperçu du Message</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="previewContent">
                <!-- Contenu de l'aperçu -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="sendFromPreview()">Envoyer</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Compteur de caractères
    $('#content').on('input', function() {
        $('#char_count').text($(this).val().length);
    });

    // Afficher/masquer le nom du modèle
    $('#save_template').change(function() {
        if ($(this).is(':checked')) {
            $('#template_name_group').show();
        } else {
            $('#template_name_group').hide();
        }
    });

    // Sélection multiple des destinataires
    $('#select_all_recipients').change(function() {
        $('.recipient-checkbox').prop('checked', this.checked);
    });

    // Charger les données de réponse si applicable
    @if(request('reply_to'))
        loadReplyData({{ request('reply_to') }});
    @endif
});

function updateRecipientOptions() {
    const messageType = $('#message_type').val();

    if (messageType === 'event_inquiry') {
        $('#event_selection').show();
    } else {
        $('#event_selection').hide();
        $('#event_id').val('');
    }

    updateRecipientSelection();
}

function updateRecipientSelection() {
    const recipientType = $('#recipient_type').val();

    if (recipientType === 'multiple') {
        $('#recipient_selection').hide();
        $('#multiple_recipients').show();
    } else if (recipientType === 'event_participants') {
        $('#recipient_selection').hide();
        $('#multiple_recipients').hide();
        loadEventParticipants();
    } else if (recipientType === 'all_participants') {
        $('#recipient_selection').hide();
        $('#multiple_recipients').hide();
    } else {
        $('#recipient_selection').show();
        $('#multiple_recipients').hide();
    }
}

function loadEventParticipants() {
    const eventId = $('#event_id').val();
    if (!eventId) return;

    $.get(`/organizer/events/${eventId}/participants`, function(data) {
        let options = '<option value="">Sélectionnez un participant</option>';
        let checkboxes = '';

        data.forEach(function(participant) {
            options += `<option value="${participant.id}">${participant.first_name} ${participant.last_name} (${participant.email})</option>`;
            checkboxes += `
                <div class="form-check mb-1">
                    <input class="form-check-input recipient-checkbox" type="checkbox"
                           name="recipient_ids[]" value="${participant.id}" id="participant_${participant.id}">
                    <label class="form-check-label" for="participant_${participant.id}">
                        ${participant.first_name} ${participant.last_name}
                        <small class="text-muted">(${participant.email})</small>
                    </label>
                </div>
            `;
        });

        $('#recipient_id').html(options);
        $('#recipients_list').html(checkboxes);
    });
}

function loadTemplate(templateId) {
    $.get(`/organizer/messages/templates/${templateId}`, function(data) {
        $('#subject').val(data.subject);
        $('#content').val(data.content);
        $('#char_count').text(data.content.length);
    });
}

function loadReplyData(messageId) {
    $.get(`/organizer/messages/${messageId}`, function(data) {
        $('#message_type').val('direct');
        $('#recipient_id').val(data.sender_id);
        if (data.event_id) {
            $('#event_id').val(data.event_id);
            $('#event_selection').show();
        }
    });
}

function previewMessage() {
    const formData = {
        message_type: $('#message_type').val(),
        recipient_type: $('#recipient_type').val(),
        subject: $('#subject').val(),
        content: $('#content').val(),
        event_id: $('#event_id').val()
    };

    if (formData.recipient_type === 'multiple') {
        formData.recipient_ids = [];
        $('.recipient-checkbox:checked').each(function() {
            formData.recipient_ids.push($(this).val());
        });
    } else {
        formData.recipient_id = $('#recipient_id').val();
    }

    let previewHtml = `
        <div class="card">
            <div class="card-header">
                <strong>Sujet:</strong> ${formData.subject || 'Aucun sujet'}
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Type:</strong> ${$('#message_type option:selected').text()}<br>
                    <strong>Destinataires:</strong> ${getRecipientPreview(formData)}<br>
                    ${formData.event_id ? `<strong>Événement:</strong> ${$('#event_id option:selected').text()}<br>` : ''}
                </div>
                <div class="border-top pt-3">
                    ${formData.content.replace(/\n/g, '<br>') || 'Aucun contenu'}
                </div>
            </div>
        </div>
    `;

    $('#previewContent').html(previewHtml);
    $('#previewModal').modal('show');
}

function getRecipientPreview(formData) {
    if (formData.recipient_type === 'single') {
        return $('#recipient_id option:selected').text();
    } else if (formData.recipient_type === 'multiple') {
        return `${formData.recipient_ids ? formData.recipient_ids.length : 0} destinataires sélectionnés`;
    } else if (formData.recipient_type === 'event_participants') {
        return 'Tous les participants de l\'événement';
    } else if (formData.recipient_type === 'all_participants') {
        return 'Tous mes participants';
    }
    return 'Aucun destinataire';
}

function sendFromPreview() {
    $('#previewModal').modal('hide');
    $('#messageForm').submit();
}

function saveDraft() {
    const formData = new FormData($('#messageForm')[0]);
    formData.append('is_draft', '1');

    $.ajax({
        url: $('#messageForm').attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            alert('Brouillon sauvegardé avec succès !');
        },
        error: function(xhr) {
            alert('Erreur lors de la sauvegarde du brouillon');
        }
    });
}

// Validation du formulaire
$('#messageForm').on('submit', function(e) {
    const recipientType = $('#recipient_type').val();
    let hasRecipients = false;

    if (recipientType === 'single') {
        hasRecipients = $('#recipient_id').val() !== '';
    } else if (recipientType === 'multiple') {
        hasRecipients = $('.recipient-checkbox:checked').length > 0;
    } else {
        hasRecipients = true; // event_participants et all_participants sont toujours valides
    }

    if (!hasRecipients) {
        e.preventDefault();
        alert('Veuillez sélectionner au moins un destinataire.');
        return false;
    }
});
</script>
@endpush
