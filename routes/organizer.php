<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\Organizer\EventController;
use App\Http\Controllers\Organizer\TicketController;
use App\Http\Controllers\Organizer\ParticipantController;
use App\Http\Controllers\Organizer\StatisticController;
use App\Http\Controllers\Organizer\MessageController;
use App\Http\Controllers\Organizer\LivestreamingController;
use App\Http\Controllers\Organizer\TeamController;
use App\Http\Controllers\Organizer\SettingController;

/*
|--------------------------------------------------------------------------
| Organizer Routes
|--------------------------------------------------------------------------
|
| Routes spécifiques pour le dashboard organisateur
| Toutes ces routes nécessitent une authentification et le rôle organisateur
|
*/

Route::middleware(['auth', 'organizer'])->prefix('organizer')->name('organizer.')->group(function () {

    // Dashboard principal
    Route::get('/', [OrganizerController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [OrganizerController::class, 'dashboard'])->name('dashboard.index');

    // Statistiques générales du dashboard
    Route::get('/stats/overview', [OrganizerController::class, 'getOverviewStats'])->name('stats.overview');
    Route::get('/stats/recent-activities', [OrganizerController::class, 'getRecentActivities'])->name('stats.activities');

    // ===========================================
    // GESTION DES ÉVÉNEMENTS
    // ===========================================
    Route::prefix('events')->name('events.')->group(function () {
        // Routes principales des événements
        Route::get('/', [EventController::class, 'index'])->name('index');
        Route::get('/create', [EventController::class, 'create'])->name('create');
        Route::post('/', [EventController::class, 'store'])->name('store');
        Route::get('/{event}', [EventController::class, 'show'])->name('show');
        Route::get('/{event}/edit', [EventController::class, 'edit'])->name('edit');
        Route::put('/{event}', [EventController::class, 'update'])->name('update');
        Route::delete('/{event}', [EventController::class, 'destroy'])->name('destroy');

        // Actions spécifiques aux événements
        Route::post('/{event}/duplicate', [EventController::class, 'duplicate'])->name('duplicate');
        Route::patch('/{event}/toggle-status', [EventController::class, 'toggleStatus'])->name('toggle-status');
        Route::patch('/{event}/publish', [EventController::class, 'publish'])->name('publish');
        Route::patch('/{event}/unpublish', [EventController::class, 'unpublish'])->name('unpublish');

        // Gestion des images
        Route::post('/{event}/upload-image', [EventController::class, 'uploadImage'])->name('upload-image');
        Route::post('/{event}/upload-gallery', [EventController::class, 'uploadGallery'])->name('upload-gallery');
        Route::delete('/{event}/delete-image/{imageId}', [EventController::class, 'deleteImage'])->name('delete-image');

        // Gestion de l'équipe de l'événement
        Route::get('/{event}/team', [EventController::class, 'teamManagement'])->name('team');
        Route::post('/{event}/team/add', [EventController::class, 'addTeamMember'])->name('team.add');
        Route::delete('/{event}/team/{userId}', [EventController::class, 'removeTeamMember'])->name('team.remove');
        Route::patch('/{event}/team/{userId}/role', [EventController::class, 'updateTeamRole'])->name('team.update-role');

        // Prévisualisations et exports
        Route::get('/{event}/preview', [EventController::class, 'preview'])->name('preview');
        Route::get('/{event}/export-pdf', [EventController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/{event}/export-excel', [EventController::class, 'exportExcel'])->name('export-excel');
    });

    // ===========================================
    // GESTION DES BILLETS
    // ===========================================
    Route::prefix('tickets')->name('tickets.')->group(function () {
        // Vue d'ensemble des billets
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::get('/all-events', [TicketController::class, 'allEvents'])->name('all-events');
        Route::get('/organizer/tickets/manage', [TicketController::class, 'manage'])->name('organizer.tickets.manage');
        Route::get('/organizer/events/{event}/tickets', [OrganizerController::class, 'manageTickets'])
            ->name('organizer.tickets.manage')
            ->middleware(['auth']);
        // Gestion par événement
        Route::get('/event/{event}', [TicketController::class, 'manageForEvent'])->name('manage-event');

        // Types de billets
        Route::get('/event/{event}/types', [TicketController::class, 'ticketTypes'])->name('types');
        Route::post('/event/{event}/types', [TicketController::class, 'storeTicketType'])->name('types.store');
        Route::get('/types/{ticketType}/edit', [TicketController::class, 'editTicketType'])->name('types.edit');
        Route::put('/types/{ticketType}', [TicketController::class, 'updateTicketType'])->name('types.update');
        Route::delete('/types/{ticketType}', [TicketController::class, 'destroyTicketType'])->name('types.destroy');
        Route::patch('/types/{ticketType}/toggle-status', [TicketController::class, 'toggleTicketTypeStatus'])->name('types.toggle-status');

        // Gestion des billets individuels
        Route::get('/{ticket}', [TicketController::class, 'show'])->name('show');
        Route::patch('/{ticket}/validate', [TicketController::class, 'validateTicket'])->name('validate');
        Route::patch('/{ticket}/invalidate', [TicketController::class, 'invalidateTicket'])->name('invalidate');
        Route::post('/{ticket}/resend-email', [TicketController::class, 'resendEmail'])->name('resend-email');
        Route::get('/manage', [TicketController::class, 'manage'])->name('manage');
        // Génération et téléchargement
        Route::get('/{ticket}/download-pdf', [TicketController::class, 'downloadPdf'])->name('download-pdf');
        Route::get('/{ticket}/qr-code', [TicketController::class, 'generateQrCode'])->name('qr-code');

        // Validation en masse
        Route::post('/bulk-validate', [TicketController::class, 'bulkValidate'])->name('bulk-validate');
        Route::post('/bulk-invalidate', [TicketController::class, 'bulkInvalidate'])->name('bulk-invalidate');
        Route::post('/bulk-resend', [TicketController::class, 'bulkResendEmail'])->name('bulk-resend');

        // Scanner QR Code
        Route::get('/scanner', [TicketController::class, 'scanner'])->name('scanner');
        Route::post('/scan-ticket', [TicketController::class, 'scanTicket'])->name('scan');
    });

    // ===========================================
    // GESTION DES PARTICIPANTS
    // ===========================================
    Route::prefix('participants')->name('participants.')->group(function () {
        // Vue d'ensemble
        Route::get('/', [ParticipantController::class, 'index'])->name('index');
        Route::get('/all-events', [ParticipantController::class, 'allEvents'])->name('all-events');
        Route::get('/organizer/participants', [OrganizerController::class, 'participants'])->name('organizer.participants.index');
        // Par événement
        Route::get('/event/{event}', [ParticipantController::class, 'forEvent'])->name('for-event');
        Route::get('/event/{event}/export', [ParticipantController::class, 'exportForEvent'])->name('export-event');

        // Détails participant
        Route::get('/{user}', [ParticipantController::class, 'show'])->name('show');
        Route::get('/{user}/events', [ParticipantController::class, 'participantEvents'])->name('events');
        Route::get('/{user}/tickets', [ParticipantController::class, 'participantTickets'])->name('tickets');

        // Communications
        Route::post('/{user}/send-message', [ParticipantController::class, 'sendMessage'])->name('send-message');
        Route::post('/event/{event}/send-bulk-message', [ParticipantController::class, 'sendBulkMessage'])->name('send-bulk-message');

        // Exports
        Route::get('/export/all', [ParticipantController::class, 'exportAll'])->name('export-all');
        Route::get('/export/event/{event}/pdf', [ParticipantController::class, 'exportEventPdf'])->name('export-event-pdf');
        Route::get('/export/event/{event}/excel', [ParticipantController::class, 'exportEventExcel'])->name('export-event-excel');

        // Gestion des badges et récompenses
        Route::post('/{user}/award-points', [ParticipantController::class, 'awardLoyaltyPoints'])->name('award-points');
        Route::post('/{user}/assign-reward', [ParticipantController::class, 'assignReward'])->name('assign-reward');
    });

    // ===========================================
    // STATISTIQUES ET RAPPORTS
    // ===========================================
    Route::prefix('statistics')->name('statistics.')->group(function () {
        // Dashboard statistiques
        Route::get('/', [StatisticController::class, 'index'])->name('index');
        Route::get('/overview', [StatisticController::class, 'overview'])->name('overview');

        // Statistiques par événement
        Route::get('/event/{event}', [StatisticController::class, 'eventStats'])->name('event');

        // Statistiques des ventes
        Route::get('/sales', [StatisticController::class, 'salesStats'])->name('sales');
        Route::get('/sales/chart-data', [StatisticController::class, 'salesChartData'])->name('sales.chart-data');
        Route::get('/sales/event/{event}', [StatisticController::class, 'eventSalesStats'])->name('sales.event');

        // Statistiques des participants
        Route::get('/participants', [StatisticController::class, 'participantStats'])->name('participants');
        Route::get('/participants/demographics', [StatisticController::class, 'demographicsData'])->name('participants.demographics');
        Route::get('/participants/chart-data', [StatisticController::class, 'participantChartData'])->name('participants.chart-data');

        // Statistiques de performance
        Route::get('/performance', [StatisticController::class, 'performanceStats'])->name('performance');
        Route::get('/performance/event/{event}', [StatisticController::class, 'eventPerformance'])->name('performance.event');

        // Comparaisons
        Route::get('/compare-events', [StatisticController::class, 'compareEvents'])->name('compare-events');
        Route::post('/compare-events/data', [StatisticController::class, 'compareEventsData'])->name('compare-events.data');

        // Rapports
        Route::get('/reports', [StatisticController::class, 'reports'])->name('reports');
        Route::get('/reports/generate/{type}', [StatisticController::class, 'generateReport'])->name('reports.generate');
        Route::get('/reports/download/{reportId}', [StatisticController::class, 'downloadReport'])->name('reports.download');

        // Exports
        Route::get('/export/sales-report', [StatisticController::class, 'exportSalesReport'])->name('export.sales');
        Route::get('/export/participant-report', [StatisticController::class, 'exportParticipantReport'])->name('export.participants');
        Route::get('/export/performance-report', [StatisticController::class, 'exportPerformanceReport'])->name('export.performance');
    });

    // ===========================================
    // MESSAGERIE ET NOTIFICATIONS
    // ===========================================
    Route::prefix('messages')->name('messages.')->group(function () {
        // Vue d'ensemble
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::get('/inbox', [MessageController::class, 'inbox'])->name('inbox');
        Route::get('/sent', [MessageController::class, 'sent'])->name('sent');
        Route::get('/templates', [MessageController::class, 'templates'])->name('templates');

        // Création et envoi
        Route::get('/create', [MessageController::class, 'create'])->name('create');
        Route::post('/', [MessageController::class, 'store'])->name('store');
        Route::get('/compose', [MessageController::class, 'compose'])->name('compose');
        Route::post('/send', [MessageController::class, 'send'])->name('send');

        // Messages individuels
        Route::get('/{message}', [MessageController::class, 'show'])->name('show');
        Route::delete('/{message}', [MessageController::class, 'destroy'])->name('destroy');
        Route::patch('/{message}/mark-read', [MessageController::class, 'markAsRead'])->name('mark-read');
        Route::patch('/{message}/mark-unread', [MessageController::class, 'markAsUnread'])->name('mark-unread');

        // Messages en masse
        Route::get('/bulk/create', [MessageController::class, 'createBulk'])->name('bulk.create');
        Route::post('/bulk/send', [MessageController::class, 'sendBulk'])->name('bulk.send');
        Route::get('/bulk/participants/{event}', [MessageController::class, 'getEventParticipants'])->name('bulk.participants');

        // Templates
        Route::get('/templates/create', [MessageController::class, 'createTemplate'])->name('templates.create');
        Route::post('/templates', [MessageController::class, 'storeTemplate'])->name('templates.store');
        Route::get('/templates/{template}/edit', [MessageController::class, 'editTemplate'])->name('templates.edit');
        Route::put('/templates/{template}', [MessageController::class, 'updateTemplate'])->name('templates.update');
        Route::delete('/templates/{template}', [MessageController::class, 'destroyTemplate'])->name('templates.destroy');

        // Notifications système
        Route::get('/notifications', [MessageController::class, 'notifications'])->name('notifications');
        Route::patch('/notifications/mark-all-read', [MessageController::class, 'markAllNotificationsRead'])->name('notifications.mark-all-read');
        Route::delete('/notifications/{notification}', [MessageController::class, 'deleteNotification'])->name('notifications.delete');
    });

    // ===========================================
    // LIVESTREAMING
    // ===========================================
    Route::prefix('livestreaming')->name('livestreaming.')->group(function () {
        // Vue d'ensemble
        Route::get('/', [LivestreamingController::class, 'index'])->name('index');
        Route::get('/dashboard', [LivestreamingController::class, 'dashboard'])->name('dashboard');

        // Configuration par événement
        Route::get('/event/{event}', [LivestreamingController::class, 'eventStreaming'])->name('event');
        Route::post('/event/{event}/setup', [LivestreamingController::class, 'setupStreaming'])->name('setup');
        Route::patch('/event/{event}/update-config', [LivestreamingController::class, 'updateConfig'])->name('update-config');

        // Contrôles du stream
        Route::post('/event/{event}/start', [LivestreamingController::class, 'startStream'])->name('start');
        Route::post('/event/{event}/stop', [LivestreamingController::class, 'stopStream'])->name('stop');
        Route::post('/event/{event}/pause', [LivestreamingController::class, 'pauseStream'])->name('pause');
        Route::post('/event/{event}/resume', [LivestreamingController::class, 'resumeStream'])->name('resume');

        // Gestion du contenu
        Route::get('/event/{event}/chat', [LivestreamingController::class, 'chatManagement'])->name('chat');
        Route::post('/event/{event}/send-message', [LivestreamingController::class, 'sendChatMessage'])->name('send-message');
        Route::delete('/event/{event}/message/{messageId}', [LivestreamingController::class, 'deleteChatMessage'])->name('delete-message');
        Route::patch('/event/{event}/moderate-chat', [LivestreamingController::class, 'moderateChat'])->name('moderate-chat');

        // Analytics du streaming
        Route::get('/event/{event}/analytics', [LivestreamingController::class, 'streamingAnalytics'])->name('analytics');
        Route::get('/event/{event}/viewers', [LivestreamingController::class, 'getViewers'])->name('viewers');
        Route::get('/event/{event}/stats', [LivestreamingController::class, 'getStreamStats'])->name('stats');

        // Enregistrements
        Route::get('/recordings', [LivestreamingController::class, 'recordings'])->name('recordings');
        Route::get('/recordings/{recordingId}', [LivestreamingController::class, 'showRecording'])->name('recordings.show');
        Route::delete('/recordings/{recordingId}', [LivestreamingController::class, 'deleteRecording'])->name('recordings.delete');
        Route::get('/recordings/{recordingId}/download', [LivestreamingController::class, 'downloadRecording'])->name('recordings.download');
    });

    // ===========================================
    // GESTION D'ÉQUIPE
    // ===========================================
    Route::prefix('team')->name('team.')->group(function () {
        // Vue d'ensemble de l'équipe
        Route::get('/', [TeamController::class, 'index'])->name('index');
        Route::get('/manage', [TeamController::class, 'manage'])->name('manage');

        // Membres de l'équipe
        Route::get('/members', [TeamController::class, 'members'])->name('members');
        Route::get('/members/create', [TeamController::class, 'createMember'])->name('members.create');
        Route::post('/members', [TeamController::class, 'storeMember'])->name('members.store');
        Route::get('/members/{user}', [TeamController::class, 'showMember'])->name('members.show');
        Route::get('/members/{user}/edit', [TeamController::class, 'editMember'])->name('members.edit');
        Route::put('/members/{user}', [TeamController::class, 'updateMember'])->name('members.update');
        Route::delete('/members/{user}', [TeamController::class, 'removeMember'])->name('members.remove');

        // Rôles et permissions
        Route::get('/roles', [TeamController::class, 'roles'])->name('roles');
        Route::post('/members/{user}/assign-role', [TeamController::class, 'assignRole'])->name('members.assign-role');
        Route::post('/members/{user}/revoke-role', [TeamController::class, 'revokeRole'])->name('members.revoke-role');
        Route::patch('/members/{user}/update-permissions', [TeamController::class, 'updatePermissions'])->name('members.update-permissions');

        // Invitations
        Route::get('/invitations', [TeamController::class, 'invitations'])->name('invitations');
        Route::post('/invite', [TeamController::class, 'sendInvitation'])->name('invite');
        Route::get('/invitations/{invitation}', [TeamController::class, 'showInvitation'])->name('invitations.show');
        Route::delete('/invitations/{invitation}', [TeamController::class, 'cancelInvitation'])->name('invitations.cancel');
        Route::post('/invitations/{invitation}/resend', [TeamController::class, 'resendInvitation'])->name('invitations.resend');

        // Activités de l'équipe
        Route::get('/activities', [TeamController::class, 'activities'])->name('activities');
        Route::get('/activities/member/{user}', [TeamController::class, 'memberActivities'])->name('activities.member');

        // Permissions par événement
        Route::get('/event-permissions/{event}', [TeamController::class, 'eventPermissions'])->name('event-permissions');
        Route::post('/event-permissions/{event}', [TeamController::class, 'updateEventPermissions'])->name('event-permissions.update');
    });

    // ===========================================
    // PARAMÈTRES
    // ===========================================
    Route::prefix('settings')->name('settings.')->group(function () {
        // Paramètres généraux
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::get('/general', [SettingController::class, 'general'])->name('general');
        Route::put('/general', [SettingController::class, 'updateGeneral'])->name('general.update');

        // Profil organisateur
        Route::get('/profile', [SettingController::class, 'profile'])->name('profile');
        Route::put('/profile', [SettingController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/avatar', [SettingController::class, 'updateAvatar'])->name('profile.avatar');
        Route::delete('/profile/avatar', [SettingController::class, 'deleteAvatar'])->name('profile.avatar.delete');

        // Notifications
        Route::get('/notifications', [SettingController::class, 'notifications'])->name('notifications');
        Route::put('/notifications', [SettingController::class, 'updateNotifications'])->name('notifications.update');

        // Sécurité
        Route::get('/security', [SettingController::class, 'security'])->name('security');
        Route::put('/security/password', [SettingController::class, 'updatePassword'])->name('security.password');
        Route::post('/security/two-factor', [SettingController::class, 'enableTwoFactor'])->name('security.two-factor.enable');
        Route::delete('/security/two-factor', [SettingController::class, 'disableTwoFactor'])->name('security.two-factor.disable');

        // API et intégrations
        Route::get('/api', [SettingController::class, 'api'])->name('api');
        Route::get('/api-keys', [SettingController::class, 'apiKeys'])->name('api-keys');
        Route::post('/api-keys', [SettingController::class, 'createApiKey'])->name('api-keys.create');
        Route::delete('/api-keys/{apiKey}', [SettingController::class, 'deleteApiKey'])->name('api-keys.delete');
        Route::patch('/api-keys/{apiKey}/regenerate', [SettingController::class, 'regenerateApiKey'])->name('api-keys.regenerate');

        // Intégrations
        Route::get('/integrations', [SettingController::class, 'integrations'])->name('integrations');
        Route::post('/integrations/{service}', [SettingController::class, 'connectIntegration'])->name('integrations.connect');
        Route::delete('/integrations/{service}', [SettingController::class, 'disconnectIntegration'])->name('integrations.disconnect');

        // Paiements
        Route::get('/payments', [SettingController::class, 'payments'])->name('payments');
        Route::put('/payments', [SettingController::class, 'updatePayments'])->name('payments.update');
        Route::post('/payments/test-connection', [SettingController::class, 'testPaymentConnection'])->name('payments.test');

        // Préférences
        Route::get('/preferences', [SettingController::class, 'preferences'])->name('preferences');
        Route::put('/preferences', [SettingController::class, 'updatePreferences'])->name('preferences.update');

        // Sauvegarde et restauration
        Route::get('/backup', [SettingController::class, 'backup'])->name('backup');
        Route::post('/backup/create', [SettingController::class, 'createBackup'])->name('backup.create');
        Route::get('/backup/download/{backupId}', [SettingController::class, 'downloadBackup'])->name('backup.download');
        Route::delete('/backup/{backupId}', [SettingController::class, 'deleteBackup'])->name('backup.delete');
    });

    // ===========================================
    // ROUTES AJAX/API INTERNES
    // ===========================================
    Route::prefix('ajax')->name('ajax.')->group(function () {
        // Recherche et suggestions
        Route::get('/search/participants', [OrganizerController::class, 'searchParticipants'])->name('search.participants');
        Route::get('/search/events', [OrganizerController::class, 'searchEvents'])->name('search.events');
        Route::get('/suggestions/categories', [OrganizerController::class, 'getCategorySuggestions'])->name('suggestions.categories');

        // Données pour les graphiques
        Route::get('/charts/sales-overview', [StatisticController::class, 'salesOverviewChart'])->name('charts.sales-overview');
        Route::get('/charts/participant-growth', [StatisticController::class, 'participantGrowthChart'])->name('charts.participant-growth');
        Route::get('/charts/event-performance/{event}', [StatisticController::class, 'eventPerformanceChart'])->name('charts.event-performance');

        // Notifications temps réel
        Route::get('/notifications/unread-count', [MessageController::class, 'getUnreadCount'])->name('notifications.unread-count');
        Route::get('/notifications/recent', [MessageController::class, 'getRecentNotifications'])->name('notifications.recent');

        // Validation en temps réel
        Route::post('/validate/event-slug', [EventController::class, 'validateSlug'])->name('validate.event-slug');
        Route::post('/validate/ticket-type-name', [TicketController::class, 'validateTicketTypeName'])->name('validate.ticket-type-name');

        // Upload de fichiers
        Route::post('/upload/image', [OrganizerController::class, 'uploadImage'])->name('upload.image');
        Route::post('/upload/document', [OrganizerController::class, 'uploadDocument'])->name('upload.document');
        Route::delete('/delete/file/{fileId}', [OrganizerController::class, 'deleteFile'])->name('delete.file');
    });

    // ===========================================
    // ROUTES DE RACCOURCIS ET ACTIONS RAPIDES
    // ===========================================
    Route::prefix('quick')->name('quick.')->group(function () {
        // Actions rapides
        Route::post('/create-event', [EventController::class, 'quickCreate'])->name('create-event');
        Route::post('/add-ticket-type/{event}', [TicketController::class, 'quickAddTicketType'])->name('add-ticket-type');
        Route::post('/send-notification', [MessageController::class, 'quickSendNotification'])->name('send-notification');

        // Raccourcis de navigation
        Route::get('/latest-stats', [StatisticController::class, 'getLatestStats'])->name('latest-stats');
        Route::get('/pending-tasks', [OrganizerController::class, 'getPendingTasks'])->name('pending-tasks');
        Route::get('/recent-orders', [OrganizerController::class, 'getRecentOrders'])->name('recent-orders');
    });
});
