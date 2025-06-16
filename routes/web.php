<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventFavoriteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\EventModerationController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\Admin\ContentManagementController;
use App\Http\Controllers\Admin\SystemSettingsController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\Api\DashboardApiController;
use App\Http\Controllers\DashboardController;
use App\Mail\Testmail;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\CheckRoleController;
use App\Http\Middleware\CheckRole;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\PublicEventController;
use Illuminate\Support\Facades\Auth;

Route::get('/', [HomeController::class, 'index']);

// Route::get('/', function () {
//     Mail::
//         to(["olemesakowe01@gmail.com", "odilon akowe"])
//         ->send(new Testmail());
//     return view('events.index');
// });

Route::post('/users', [AuthController::class, 'store'])->name('users.store');

Route::get('/verification-notice', function() {
    return view('auth.verify-email'); // ta vue perso, par exemple resources/views/auth/verify-email.blade.php
})->name('verification.notice')->middleware('auth');
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {



    // Gestion des utilisateurs
    // Route::prefix('users')->name('users.')->group(function () {

    //     Route::get('/', [UserManagementController::class, 'index'])->name('index');
    //     Route::get('/{user}', [UserManagementController::class, 'show'])->name('show');
    //     Route::put('/{user}/status', [UserManagementController::class, 'updateStatus'])->name('update-status');
    //     Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
    // });

    // Modération des événements
    // Route::prefix('events')->name('events.')->group(function () {
    //     Route::get('/', [EventModerationController::class, 'index'])->name('index');
    //     Route::get('/{event}', [EventModerationController::class, 'show'])->name('show');
    //     Route::put('/{event}/approve', [EventModerationController::class, 'approve'])->name('approve');
    //     Route::put('/{event}/reject', [EventModerationController::class, 'reject'])->name('reject');
    //     Route::delete('/{event}', [EventModerationController::class, 'destroy'])->name('destroy');
    // });

    // Statistiques
    // Route::prefix('statistics')->name('statistics.')->group(function () {
    //     Route::get('/', [StatisticsController::class, 'index'])->name('index');
    //     Route::get('/export', [StatisticsController::class, 'export'])->name('export');
    // });

    // Gestion des contenus
    // Route::prefix('content')->name('content.')->group(function () {
    //     Route::get('/', [ContentManagementController::class, 'index'])->name('index');
    //     Route::put('/{content}/moderate', [ContentManagementController::class, 'moderate'])->name('moderate');
    // });

    // Configuration système
    // Route::prefix('settings')->name('settings.')->group(function () {
    //     Route::get('/', [SystemSettingsController::class, 'index'])->name('index');
    //     Route::post('/', [SystemSettingsController::class, 'update'])->name('update');
    // });

    // Signalements
    // Route::prefix('reports')->name('reports.')->group(function () {
    //     Route::get('/', [ReportsController::class, 'index'])->name('index');
    //     Route::get('/{report}', [ReportsController::class, 'show'])->name('show');
    //     Route::put('/{report}/resolve', [ReportsController::class, 'resolve'])->name('resolve');
    // });

    // API pour le dashboard
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/dashboard-stats', [DashboardApiController::class, 'getStats'])->name('dashboard-stats');
        Route::get('/recent-activities', [DashboardApiController::class, 'getRecentActivities'])->name('recent-activities');
        Route::get('/chart-data', [DashboardApiController::class, 'getChartData'])->name('chart-data');
    });
});

// Routes organisateur (avec middleware auth et role)
Route::middleware(['auth', 'role:organizer'])->prefix('organizer')->name('organizer.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Gestion des événements
    Route::resource('events', EventController::class);
    Route::get('/organizer/tickets/manage', [TicketController::class, 'manage'])->name('organizer.tickets.manage');

    // Autres routes organisateur...
    Route::get('/participants', [ParticipantController::class, 'index'])->name('participants');
    Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics');
    Route::get('/messages', [MessageController::class, 'index'])->name('messages');
    // Route::get('/dashboard/organizer', [DashboardController::class, 'organizerDashboard'])->name('dashboard.organizer');
    Route::resource('organizer/events', EventController::class)->names([
    'index' => 'organizer.events.index',
    'create' => 'organizer.events.create',
    'store' => 'organizer.events.store', // C'est celle-ci dont nous avons besoin pour le POST
    'show' => 'organizer.events.show',
    'edit' => 'organizer.events.edit',
    'update' => 'organizer.events.update',
    'destroy' => 'organizer.events.destroy',
]);
});

// Routes des événements
Route::get('/events', [EventController::class, 'index'])->name('home.index');
Route::get('/events/search', [EventController::class, 'search'])->name('events.search');
Route::get('/events/filter', [EventController::class, 'filter'])->name('events.filter');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// Resource route (si vous en avez besoin)
Route::resource('events', EventController::class)->except(['index', 'show']);

// Routes des favoris
Route::middleware(['auth'])->group(function () {
    Route::post('/events/favorite', [EventFavoriteController::class, 'store'])->name('events.favorite');
    Route::delete('/events/unfavorite', [EventFavoriteController::class, 'destroy'])->name('events.unfavorite');
});

// Routes d'authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
    // Dashboard général
    Route::get('/dashboard', function () {
        return view('participants.dashboard');
    })->name('dashboard');

// Route générique dashboard qui redirige selon le rôle
// Route::get('/dashboard', function () {
//     return redirect()->route('dashboard.redirect');
// })->middleware(['auth', 'dashboard']);

// Route de redirection basée sur le rôle
Route::get('/dashboard/redirect', function () {
    $user = Auth::user();

    switch ($user->role) {
        case 'organizer':
            return redirect()->route('organizer.dashboard');
        case 'participant':
            return redirect()->route('participant.dashboard');
        case 'admin':
            return redirect()->route('admin.dashboard');
        default:
            return redirect()->route('participant.dashboard');
    }
})->name('dashboard.redirect')->middleware(['auth']);

// Routes dans web.php ou api.php
// Route::middleware('auth')->group(function () {
//     Route::get('/check-role', [CheckRoleController::class, 'checkUserRole']);
//     Route::post('/has-role', [CheckRoleController::class, 'hasRole']);
//     Route::post('/check-event-permissions', [CheckRoleController::class, 'checkEventPermissions']);
//     Route::post('/can-perform-action', [CheckRoleController::class, 'canPerformAction']);
// Route::get('/roles', [CheckRoleController::class, 'index']);

//     Route::get('/users-by-role', [CheckRoleController::class, 'getUsersByRole']);
// });
// Alternative pour les routes web (si vous utilisez des sessions)
Route::prefix('dashboard')->middleware(['web', 'auth'])->group(function () {

    // Routes pour tous les utilisateurs authentifiés
    Route::get('/check-role', [CheckRoleController::class, 'checkUserRole'])->name('check.role');
    Route::post('/has-role', [CheckRoleController::class, 'hasRole'])->name('has.role');

    // Routes pour organisateurs et admins
    Route::middleware( ['role:organizer,admin'])->group(function () {
        Route::post('/event-permissions', [CheckRoleController::class, 'checkEventPermissions'])->name('event.permissions');
    });

    // Routes admin uniquement
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/users-by-role', [CheckRoleController::class, 'getUsersByRole'])->name('users.by.role');
    });
});
// Routes pour les organisateurs
// Routes pour l'organisateur
Route::middleware(['auth'])->prefix('organizer')->name('organizer.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [OrganizerController::class, 'dashboard'])->name('dashboard');
    // Gestion des événements
    Route::get('/events', [OrganizerController::class, 'events'])->name('events.index');
    Route::get('/events/create', [OrganizerController::class, 'createEvent'])->name('events.create');
    Route::post('/events', [OrganizerController::class, 'storeEvent'])->name('events.store');
    Route::get('/events/{event}/edit', [OrganizerController::class, 'editEvent'])->name('events.edit');
    Route::put('/events/{event}', [OrganizerController::class, 'updateEvent'])->name('events.update');
    Route::delete('/events/{event}', [OrganizerController::class, 'destroyEvent'])->name('events.destroy');
    // Participants et billets
    Route::get('/events/{event}/participants', [OrganizerController::class, 'participants'])->name('events.participants');
    Route::get('/events/{event}/tickets', [OrganizerController::class, 'manageTickets'])->name('events.tickets');
    // Statistiques
    Route::get('/statistics', [OrganizerController::class, 'statistics'])->name('statistics');
});

// Routes pour les participants
Route::prefix('participant')->name('participant.')->group(function () {
    Route::get('/dashboard', [ParticipantController::class, 'dashboard'])->name('dashboard');
    Route::get('/tickets', [ParticipantController::class, 'myTickets'])->name('tickets');
    Route::get('/orders', [ParticipantController::class, 'myOrders'])->name('orders');
    Route::get('/events', [ParticipantController::class, 'events'])->name('events');
});
    // Dashboard admin
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->middleware(['role:admin'])->name('admin.dashboard');


// Routes de réinitialisation de mot de passe
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// Routes de vérification d'email
Route::get('/verify-email', [VerificationController::class, 'showForm'])->name('verification.form');
Route::post('/verify-email', [VerificationController::class, 'verify'])->name('verification.verify');
// Route::get('/email/verify', [VerificationController::class, 'show'])->name('verification.notice');
// Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
// Route::post('/email/resend', [VerificationController::class, 'resend'])->name('verification.send');


Route::middleware(['auth'])->group(function () {
    Route::get('/orders/{order}/items', [OrderItemController::class, 'index']);
    Route::post('/order-items', [OrderItemController::class, 'store']);
    Route::get('/order-items/{item}', [OrderItemController::class, 'show']);
    Route::put('/order-items/{item}', [OrderItemController::class, 'update']);
    Route::delete('/order-items/{item}', [OrderItemController::class, 'destroy']);
    Route::post('/orders/{order}/items/confirm', [OrderItemController::class, 'confirmItems']);
    Route::get('/orders/{order}/items/summary', [OrderItemController::class, 'summaryByEvent']);
});
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
     ->middleware(['guest'])
     ->name('password.email');

// _____________________________________________________________________________

// Routes pour les événements
    Route::prefix('events')->group(function () {

        // Liste des événements de l'organisateur
Route::get('/organizer/events/index', [EventController::class, 'index'])
      ->name('organizer.events.index');
        // Créer un nouvel événement
        Route::get('/create', [EventController::class, 'create'])->name('organizer.events.create');
        Route::post('/create', [EventController::class, 'store'])->name('organizer.events.store');

        // Modifier un événement
        Route::get('/{event}/edit', [EventController::class, 'edit'])->name('organizer.events.edit');
        Route::put('/{event}', [EventController::class, 'update'])->name('organizer.events.update');
        Route::patch('/{event}', [EventController::class, 'update'])->name('organizer.events.patch');

        // Supprimer un événement
        Route::delete('/{event}', [EventController::class, 'destroy'])->name('organizer.events.destroy');

        // Voir les détails d'un événement
        Route::get('/{event}', [EventController::class, 'show'])->name('organizer.events.show');

        // Gérer les participants d'un événement
        Route::get('/participants', [EventController::class, 'participants'])->name('organizer.events.participants');
        Route::get('/{event}/participants', [EventController::class, 'participants'])->name('organizer.events.participants');
        Route::post('/{event}/participants/export', [EventController::class, 'exportParticipants'])->name('organizer.events.participants.export');
        Route::delete('/{event}/participants/{participant}', [EventController::class, 'removeParticipant'])->name('organizer.events.participants.remove');

        // Gérer les billets d'un événement
        Route::get('/{event}/tickets', [TicketController::class, 'index'])->name('organizer.events.tickets');
        Route::get('/{event}/tickets/create', [TicketController::class, 'create'])->name('organizer.events.tickets.create');
        Route::post('/{event}/tickets', [TicketController::class, 'store'])->name('organizer.events.tickets.store');
        Route::get('/{event}/tickets/{ticket}/edit', [TicketController::class, 'edit'])->name('organizer.events.tickets.edit');
        Route::put('/{event}/tickets/{ticket}', [TicketController::class, 'update'])->name('organizer.events.tickets.update');
        Route::delete('/{event}/tickets/{ticket}', [TicketController::class, 'destroy'])->name('organizer.events.tickets.destroy');

        // Statistiques et rapports
        Route::get('/{event}/statistics', [EventController::class, 'statistics'])->name('organizer.events.statistics');
        Route::get('/{event}/sales-report', [EventController::class, 'salesReport'])->name('organizer.events.sales-report');

        // Publier/Dépublier un événement
        Route::patch('/{event}/publish', [EventController::class, 'publish'])->name('organizer.events.publish');
        Route::patch('/{event}/unpublish', [EventController::class, 'unpublish'])->name('organizer.events.unpublish');

        // Dupliquer un événement
        Route::post('/{event}/duplicate', [EventController::class, 'duplicate'])->name('organizer.events.duplicate');


    // Routes pour la gestion du profil organisateur
    Route::get('/profile', [OrganizerController::class, 'profile'])->name('organizer.profile');
    Route::put('/profile', [OrganizerController::class, 'updateProfile'])->name('organizer.profile.update');

    // Routes pour les notifications
    Route::get('/notifications', [OrganizerController::class, 'notifications'])->name('organizer.notifications');
    Route::patch('/notifications/{notification}/read', [OrganizerController::class, 'markAsRead'])->name('organizer.notifications.read');

    // Routes pour les paramètres
    Route::get('/settings', [OrganizerController::class, 'settings'])->name('organizer.settings');
    Route::put('/settings', [OrganizerController::class, 'updateSettings'])->name('organizer.settings.update');
});

// Routes AJAX pour les fonctionnalités dynamiques
Route::prefix('api/organizer')->middleware(['auth', 'verified'])->group(function () {

    // Recherche d'événements
    Route::get('/events/search', [EventController::class, 'search'])->name('api.organizer.events.search');

    // Statistiques en temps réel
    Route::get('/events/{event}/stats', [EventController::class, 'realTimeStats'])->name('api.organizer.events.stats');

    // Validation des données de billets
    Route::post('/tickets/validate', [TicketController::class, 'validateTicketData'])->name('api.organizer.tickets.validate');

    // Upload d'images
    Route::post('/events/upload-image', [EventController::class, 'uploadImage'])->name('api.organizer.events.upload-image');

    // Participants en temps réel
    Route::get('/events/{event}/participants/count', [EventController::class, 'participantsCount'])->name('organizer.events.participants.count');
});

// Routes publiques pour les événements (sans authentification)
Route::prefix('events')->group(function () {

    // Page publique d'un événement
    Route::get('/{event}', [PublicEventController::class, 'show'])->name('events.show');

    // Inscription à un événement
    Route::post('/{event}/register', [PublicEventController::class, 'register'])->name('events.register');

    // Achat de billets
    Route::get('/{event}/tickets', [PublicEventController::class, 'tickets'])->name('events.tickets');
    Route::post('/{event}/tickets/purchase', [PublicEventController::class, 'purchaseTickets'])->name('events.tickets.purchase');

    // Confirmation de paiement
    Route::get('/{event}/payment/success', [PublicEventController::class, 'paymentSuccess'])->name('events.payment.success');
    Route::get('/{event}/payment/cancel', [PublicEventController::class, 'paymentCancel'])->name('events.payment.cancel');
});
    Route::get('/organizer/tickets/manage', [OrganizerController::class, 'manageAllTickets'])
        ->name('organizer.tickets.manage')
        ->middleware(['auth']);

// Middleware personnalisé pour vérifier si l'utilisateur est propriétaire de l'événement
Route::bind('event', function ($value) {
    $event = App\Models\Event::findOrFail($value);

    // Vérifier si l'utilisateur connecté est le propriétaire de l'événement
    if (auth()->check() && $event->organizer_id !== auth()->id()) {
        abort(403, 'Accès non autorisé à cet événement.');
    }

    return $event;
});

// ____________________________________________________________

// Routes publiques
Route::get('/', [PublicEventController::class, 'index'])->name('home');
Route::get('/events', [PublicEventController::class, 'catalog'])->name('public.events.catalog');
Route::get('/events/search', [PublicEventController::class, 'search'])->name('public.events.search');
Route::get('/events/upcoming', [PublicEventController::class, 'upcoming'])->name('public.events.upcoming');
Route::get('/events/city/{city}', [PublicEventController::class, 'byCity'])->name('public.events.by-city');
Route::get('/events/category/{categorySlug}', [PublicEventController::class, 'byCategory'])->name('public.events.by-category');
Route::get('/events/{id}', [PublicEventController::class, 'show'])->name('public.events.show');
Route::get('/api/events/autocomplete', [PublicEventController::class, 'autocomplete'])->name('api.events.autocomplete');
// Routes authentifiées
Route::middleware('auth')->group(function () {
    Route::post('/events/{eventId}/favorite', [PublicEventController::class, 'toggleFavorite'])->name('events.toggle-favorite');
});
// Routes pour les événements
Route::get('/events', [EventController::class, 'index'])->name('organizer.events.index');
Route::get('/events/popular', [EventController::class, 'popular'])->name('events.popular');
Route::get('/events/trending', [EventController::class, 'trending'])->name('events.trending');
Route::get('/events/search', [EventController::class, 'search'])->name('events.search');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
// Dans app/Http/Controllers/OrganizerController.php
Route::get('/organizer/participants', [OrganizerController::class, 'participants'])->name('organizer.participants.index');
Route::get('/organizer/statistics', [OrganizerController::class, 'statistics'])->name('organizer.statistics.index');
Route::get('/organizer/messages', [OrganizerController::class, 'messages'])->name('organizer.messages.index');
Route::get('/organizer/livestreaming', [OrganizerController::class, 'livestreaming'])->name('organizer.livestreaming.index');
Route::get('/organizer/team', [OrganizerController::class, 'team'])->name('organizer.team.manage');
Route::get('/organizer/settings', [OrganizerController::class, 'settings'])->name('organizer.settings.index');
Route::get('/organizer/messages/create', [OrganizerController::class, 'create'])->name('organizer.messages.create');

