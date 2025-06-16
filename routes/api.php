<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\TicketController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\StatisticController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Routes API pour l'application mobile et les intégrations tierces
|
*/

// Routes publiques (sans authentification)
Route::prefix('v1')->name('api.v1.')->group(function () {

    // ===========================================
    // AUTHENTIFICATION
    // ===========================================
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('register');
        Route::post('/login', [AuthController::class, 'login'])->name('login');
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password');
        Route::post('/verify-email', [AuthController::class, 'verifyEmail'])->name('verify-email');
        Route::post('/resend-verification', [AuthController::class, 'resendVerification'])->name('resend-verification');

        // Authentification sociale
        Route::post('/social/google', [AuthController::class, 'socialLogin'])->name('social.google');
        Route::post('/social/facebook', [AuthController::class, 'socialLogin'])->name('social.facebook');
        Route::post('/social/apple', [AuthController::class, 'socialLogin'])->name('social.apple');
    });

    // ===========================================
    // ÉVÉNEMENTS PUBLICS
    // ===========================================
    Route::prefix('events')->name('events.')->group(function () {
        Route::get('/', [EventController::class, 'index'])->name('index');
        Route::get('/featured', [EventController::class, 'featured'])->name('featured');
        Route::get('/upcoming', [EventController::class, 'upcoming'])->name('upcoming');
        Route::get('/popular', [EventController::class, 'popular'])->name('popular');
        Route::get('/search', [EventController::class, 'search'])->name('search');
        Route::get('/category/{category}', [EventController::class, 'byCategory'])->name('category');
        Route::get('/{event:slug}', [EventController::class, 'show'])->name('show');
        Route::get('/{event}/tickets', [EventController::class, 'tickets'])->name('tickets');
        Route::get('/{event}/similar', [EventController::class, 'similar'])->name('similar');
        Route::post('/{event}/view', [EventController::class, 'recordView'])->name('view');
    });

    // ===========================================
    // CATÉGORIES
    // ===========================================
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/{category}', [CategoryController::class, 'show'])->name('show');
        Route::get('/{category}/events', [CategoryController::class, 'events'])->name('events');
    });

    // ===========================================
    // VÉRIFICATION DES BILLETS
    // ===========================================
    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/verify/{ticket:uuid}', [TicketController::class, 'verify'])->name('verify');
        Route::post('/scan', [TicketController::class, 'scan'])->name('scan');
    });

    // ===========================================
    // ROUTES GÉNÉRALES
    // ===========================================
    Route::get('/config', function () {
        return response()->json([
            'app_name' => config('app.name'),
            'app_version' => config('app.version', '1.0.0'),
            'currencies' => config('app.supported_currencies', ['EUR', 'USD', 'XOF']),
            'languages' => config('app.supported_languages', ['fr', 'en']),
            'social_login' => [
                'google' => config('services.google.client_id') ? true : false,
                'facebook' => config('services.facebook.client_id') ? true : false,
                'apple' => config('services.apple.client_id') ? true : false,
            ]
        ]);
    })->name('config');
});

// ===========================================
// ROUTES AUTHENTIFIÉES
// ===========================================
Route::middleware(['auth:sanctum'])->prefix('v1')->name('api.v1.')->group(function () {

    // ===========================================
    // UTILISATEUR AUTHENTIFIÉ
    // ===========================================
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/profile', [UserController::class, 'profile'])->name('profile');
        Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
        Route::post('/avatar', [UserController::class, 'updateAvatar'])->name('avatar');
        Route::delete('/avatar', [UserController::class, 'deleteAvatar'])->name('avatar.delete');
        Route::put('/password', [UserController::class, 'updatePassword'])->name('password');
        Route::delete('/account', [UserController::class, 'deleteAccount'])->name('account.delete');

        // Préférences
        Route::get('/preferences', [UserController::class, 'preferences'])->name('preferences');
        Route::put('/preferences', [UserController::class, 'updatePreferences'])->name('preferences.update');

        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
        Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::patch('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        Route::delete('/notifications/{notification}', [NotificationController::class, 'delete'])->name('notifications.delete');
        Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');

        // Événements de l'utilisateur
        Route::get('/events', [UserController::class, 'events'])->name('events');
        Route::get('/events/upcoming', [UserController::class, 'upcomingEvents'])->name('events.upcoming');
        Route::get('/events/past', [UserController::class, 'pastEvents'])->name('events.past');
        Route::get('/favorites', [UserController::class, 'favorites'])->name('favorites');
        Route::post('/events/{event}/favorite', [UserController::class, 'toggleFavorite'])->name('events.favorite');

        // Billets et commandes
        Route::get('/tickets', [UserController::class, 'tickets'])->name('tickets');
        Route::get('/orders', [UserController::class, 'orders'])->name('orders');
        Route::get('/orders/{order}', [UserController::class, 'showOrder'])->name('orders.show');

        // Points de fidélité et récompenses
        Route::get('/loyalty-points', [UserController::class, 'loyaltyPoints'])->name('loyalty-points');
        Route::get('/rewards', [UserController::class, 'rewards'])->name('rewards');
        Route::post('/rewards/{reward}/claim', [UserController::class, 'claimReward'])->name('rewards.claim');
    });

    // ===========================================
    // ACHAT DE BILLETS
    // ===========================================
    Route::prefix('purchase')->name('purchase.')->group(function () {
        Route::post('/tickets', [OrderController::class, 'createOrder'])->name('tickets');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('order.show');
        Route::post('/orders/{order}/payment', [OrderController::class, 'processPayment'])->name('order.payment');
        Route::get('/orders/{order}/status', [OrderController::class, 'status'])->name('order.status');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('order.cancel');
    });

    // ===========================================
    // DÉCONNEXION
    // ===========================================
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
    Route::post('/auth/refresh', [AuthController::class, 'refresh'])->name('auth.refresh');
});

// ===========================================
// ROUTES ORGANISATEUR
// ===========================================
Route::middleware(['auth:sanctum', 'organizer'])->prefix('v1/organizer')->name('api.v1.organizer.')->group(function () {

    // ===========================================
    // DASHBOARD
    // ===========================================
    Route::get('/dashboard', [StatisticController::class, 'dashboard'])->name('dashboard');
    Route::get('/overview', [StatisticController::class, 'overview'])->name('overview');
    Route::get('/recent-activities', [StatisticController::class, 'recentActivities'])->name('recent-activities');

    // ===========================================
    // GESTION DES ÉVÉNEMENTS
    // ===========================================
    Route::prefix('events')->name('events.')->group(function () {
        Route::get('/', [EventController::class, 'organizerEvents'])->name('index');
        Route::post('/', [EventController::class, 'store'])->name('store');
        Route::get('/{event}', [EventController::class, 'organizerShow'])->name('show');
        Route::put('/{event}', [EventController::class, 'update'])->name('update');
        Route::delete('/{event}', [EventController::class, 'destroy'])->name('destroy');
        Route::post('/{event}/duplicate', [EventController::class, 'duplicate'])->name('duplicate');
        Route::patch('/{event}/publish', [EventController::class, 'publish'])->name('publish');
        Route::patch('/{event}/unpublish', [EventController::class, 'unpublish'])->name('unpublish');

        // Statistiques de l'événement
        Route::get('/{event}/statistics', [StatisticController::class, 'eventStatistics'])->name('statistics');
        Route::get('/{event}/sales-chart', [StatisticController::class, 'eventSalesChart'])->name('sales-chart');
        Route::get('/{event}/participants', [EventController::class, 'eventParticipants'])->name('participants');

        // Upload d'images
        Route::post('/{event}/images', [EventController::class, 'uploadImages'])->name('upload-images');
        Route::delete('/{event}/images/{imageId}', [EventController::class, 'deleteImage'])->name('delete-image');
    });

    // ===========================================
    // GESTION DES BILLETS
    // ===========================================
    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/event/{event}', [TicketController::class, 'forEvent'])->name('for-event');
        Route::post('/types', [TicketController::class, 'storeTicketType'])->name('types.store');
        Route::put('/types/{ticketType}', [TicketController::class, 'updateTicketType'])->name('types.update');
        Route::delete('/types/{ticketType}', [TicketController::class, 'destroyTicketType'])->name('types.destroy');
        Route::patch('/types/{ticketType}/toggle-status', [TicketController::class, 'toggleTicketTypeStatus'])->name('types.toggle-status');

        // Validation des billets
        Route::get('/{ticket}', [TicketController::class, 'show'])->name('show');
        Route::patch('/{ticket}/validate', [TicketController::class, 'validate'])->name('validate');
        Route::patch('/{ticket}/invalidate', [TicketController::class, 'invalidate'])->name('invalidate');
        Route::post('/bulk-validate', [TicketController::class, 'bulkValidate'])->name('bulk-validate');

        // Scanner de billets
        Route::post('/scan', [TicketController::class, 'scanTicket'])->name('scan');
        Route::get('/scan/event/{event}', [TicketController::class, 'scannerForEvent'])->name('scanner-event');
    });

    // ===========================================
    // COMMANDES
    // ===========================================
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'organizerOrders'])->name('index');
        Route::get('/event/{event}', [OrderController::class, 'forEvent'])->name('for-event');
        Route::get('/{order}', [OrderController::class, 'organizerShow'])->name('show');
        Route::patch('/{order}/status', [OrderController::class, 'updateStatus'])->name('update-status');
        Route::post('/{order}/refund', [OrderController::class, 'refund'])->name('refund');
        Route::get('/export/event/{event}', [OrderController::class, 'exportForEvent'])->name('export-event');
    });

    // ===========================================
    // PARTICIPANTS
    // ===========================================
    Route::prefix('participants')->name('participants.')->group(function () {
        Route::get('/', [UserController::class, 'organizerParticipants'])->name('index');
        Route::get('/event/{event}', [UserController::class, 'eventParticipants'])->name('for-event');
        Route::get('/{user}', [UserController::class, 'participantDetails'])->name('show');
        Route::post('/{user}/message', [UserController::class, 'sendMessage'])->name('send-message');
        Route::post('/bulk-message', [UserController::class, 'sendBulkMessage'])->name('bulk-message');
        Route::get('/export/event/{event}', [UserController::class, 'exportParticipants'])->name('export-event');
    });

    // ===========================================
    // STATISTIQUES
    // ===========================================
    Route::prefix('statistics')->name('statistics.')->group(function () {
        Route::get('/sales', [StatisticController::class, 'salesStatistics'])->name('sales');
        Route::get('/sales/chart-data', [StatisticController::class, 'salesChartData'])->name('sales.chart-data');
        Route::get('/participants', [StatisticController::class, 'participantStatistics'])->name('participants');
        Route::get('/participants/demographics', [StatisticController::class, 'demographics'])->name('participants.demographics');
        Route::get('/performance', [StatisticController::class, 'performanceStatistics'])->name('performance');
        Route::get('/compare-events', [StatisticController::class, 'compareEvents'])->name('compare-events');
        Route::post('/reports/generate', [StatisticController::class, 'generateReport'])->name('reports.generate');
        Route::get('/reports/{reportId}', [StatisticController::class, 'getReport'])->name('reports.show');
    });

    // ===========================================
    // NOTIFICATIONS ET MESSAGES
    // ===========================================
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [NotificationController::class, 'organizerMessages'])->name('index');
        Route::post('/', [NotificationController::class, 'send'])->name('send');
        Route::get('/{message}', [NotificationController::class, 'showMessage'])->name('show');
        Route::delete('/{message}', [NotificationController::class, 'deleteMessage'])->name('delete');

        // Templates
        Route::get('/templates', [NotificationController::class, 'templates'])->name('templates');
        Route::post('/templates', [NotificationController::class, 'storeTemplate'])->name('templates.store');
        Route::put('/templates/{template}', [NotificationController::class, 'updateTemplate'])->name('templates.update');
        Route::delete('/templates/{template}', [NotificationController::class, 'deleteTemplate'])->name('templates.delete');

        // Envoi en masse
        Route::post('/bulk-send', [NotificationController::class, 'bulkSend'])->name('bulk-send');
        Route::get('/participants/event/{event}', [NotificationController::class, 'getEventParticipants'])->name('event-participants');
    });

    // ===========================================
    // LIVESTREAMING
    // ===========================================
    Route::prefix('livestreaming')->name('livestreaming.')->group(function () {
        Route::get('/event/{event}', [App\Http\Controllers\Api\V1\LivestreamController::class, 'eventStream'])->name('event');
        Route::post('/event/{event}/start', [App\Http\Controllers\Api\V1\LivestreamController::class, 'startStream'])->name('start');
        Route::post('/event/{event}/stop', [App\Http\Controllers\Api\V1\LivestreamController::class, 'stopStream'])->name('stop');
        Route::get('/event/{event}/status', [App\Http\Controllers\Api\V1\LivestreamController::class, 'streamStatus'])->name('status');
        Route::get('/event/{event}/analytics', [App\Http\Controllers\Api\V1\LivestreamController::class, 'streamAnalytics'])->name('analytics');
        Route::post('/event/{event}/chat-message', [App\Http\Controllers\Api\V1\LivestreamController::class, 'sendChatMessage'])->name('chat-message');
        Route::get('/event/{event}/chat-messages', [App\Http\Controllers\Api\V1\LivestreamController::class, 'getChatMessages'])->name('chat-messages');
    });

    // ===========================================
    // ÉQUIPE
    // ===========================================
    Route::prefix('team')->name('team.')->group(function () {
        Route::get('/', [UserController::class, 'teamMembers'])->name('index');
        Route::post('/invite', [UserController::class, 'inviteTeamMember'])->name('invite');
        Route::get('/invitations', [UserController::class, 'teamInvitations'])->name('invitations');
        Route::delete('/invitations/{invitation}', [UserController::class, 'cancelInvitation'])->name('invitations.cancel');
        Route::post('/members/{user}/assign-role', [UserController::class, 'assignRole'])->name('assign-role');
        Route::delete('/members/{user}', [UserController::class, 'removeTeamMember'])->name('remove-member');
        Route::get('/activities', [UserController::class, 'teamActivities'])->name('activities');
    });

    // ===========================================
    // PARAMÈTRES
    // ===========================================
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [UserController::class, 'organizerSettings'])->name('index');
        Route::put('/profile', [UserController::class, 'updateOrganizerProfile'])->name('profile');
        Route::put('/notifications', [UserController::class, 'updateNotificationSettings'])->name('notifications');
        Route::get('/api-keys', [UserController::class, 'apiKeys'])->name('api-keys');
        Route::post('/api-keys', [UserController::class, 'createApiKey'])->name('api-keys.create');
        Route::delete('/api-keys/{apiKey}', [UserController::class, 'deleteApiKey'])->name('api-keys.delete');
        Route::patch('/api-keys/{apiKey}/regenerate', [UserController::class, 'regenerateApiKey'])->name('api-keys.regenerate');
    });
});

// ===========================================
// ROUTES WEBHOOK API
// ===========================================
Route::prefix('v1/webhooks')->name('api.v1.webhooks.')->group(function () {
    Route::post('/payment/stripe', [App\Http\Controllers\Api\V1\WebhookController::class, 'stripeWebhook'])->name('stripe');
    Route::post('/payment/paypal', [App\Http\Controllers\Api\V1\WebhookController::class, 'paypalWebhook'])->name('paypal');
    Route::post('/payment/wave', [App\Http\Controllers\Api\V1\WebhookController::class, 'waveWebhook'])->name('wave');
    Route::post('/email/mailgun', [App\Http\Controllers\Api\V1\WebhookController::class, 'mailgunWebhook'])->name('mailgun');
    Route::post('/sms/twilio', [App\Http\Controllers\Api\V1\WebhookController::class, 'twilioWebhook'])->name('twilio');
});

// ===========================================
// ROUTES DE DÉVELOPPEMENT
// ===========================================
if (app()->environment(['local', 'staging'])) {
    Route::prefix('v1/dev')->name('api.v1.dev.')->group(function () {
        Route::get('/test-auth', function (Request $request) {
            return response()->json([
                'authenticated' => $request->user() ? true : false,
                'user' => $request->user(),
                'token' => $request->bearerToken()
            ]);
        })->middleware('auth:sanctum')->name('test-auth');

        Route::get('/test-organizer', function (Request $request) {
            return response()->json([
                'is_organizer' => $request->user()->hasRole('organizer'),
                'roles' => $request->user()->getRoleNames(),
                'permissions' => $request->user()->getAllPermissions()->pluck('name')
            ]);
        })->middleware(['auth:sanctum', 'organizer'])->name('test-organizer');

        Route::post('/generate-test-data', [App\Http\Controllers\Api\V1\TestController::class, 'generateTestData'])->name('generate-test-data');
        Route::post('/clear-test-data', [App\Http\Controllers\Api\V1\TestController::class, 'clearTestData'])->name('clear-test-data');
    });
}
