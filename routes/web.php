<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Organizer\EventController;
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
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\CheckRoleController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketTypeController;

use App\Http\Controllers\PublicEventController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Organizer\TeamController;
use App\Http\Controllers\Organizer\SettingController;
use App\Http\Controllers\Organizer\StatisticController;
use App\Http\Controllers\Organizer\MessageController;
use App\Http\Controllers\Organizer\LivestreamingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\FedaPayWebhookController;
use App\Http\Controllers\KycController;
use App\Http\Controllers\HomeEventController;
use App\Http\Controllers\FedaPayController;


// ===== ROUTES PUBLIQUES =====
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', function () {
    return view('home.about');
})->name('about');
Route::get('/contact', function () {
    return view('home.contact');
})->name('contact');
Route::get('/events', [HomeEventController::class, 'index'])->name('events.index');

Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::get('/participant', [ParticipantController::class, 'events'])->name('home.index');
// ==== routr fedapay ====
Route::post('/webhooks/fedapay', [FedaPayWebhookController::class, 'handleWebhook']);
Route::get('/webhooks/fedapay/test', [FedaPayWebhookController::class, 'testWebhook']);

// ==== route kyc ====
// Routes utilisateur (authentification requise)
Route::middleware(['auth'])->group(function () {
    // Afficher le formulaire KYC
    Route::get('/kyc', [KycController::class, 'index'])->name('kyc.index');

    // Soumettre la demande KYC
    Route::post('/kyc/submit', [KycController::class, 'submit'])->name('kyc.submit');
});
// ==== ROUTE PAIEMENT ====
Route::prefix('paiement')->name('paiement.')->group(function () {
    // Affiche le formulaire de paiement
    Route::get('/{event}', [FedaPayController::class, 'showForm'])->name('paiement.fedapay.form');
    // Lance le paiement
    Route::post('/{event}/initiate', [FedaPayController::class, 'initiatePayment'])->name('fedapay.initiate');
    // Callback après paiement
    Route::get('/callback', [FedaPayController::class, 'callback'])->name('fedapay.callback');
    // Annulation de paiement
    Route::get('/cancel', [FedaPayController::class, 'cancel'])->name('fedapay.cancel');
    // Étapes intermédiaires (si tu les utilises)
    Route::post('/prepare', [FedaPayController::class, 'prepare'])->name('prepare');
    // Traitement back du paiement
    Route::post('/{event}/process', [FedaPayController::class, 'process'])->name('process');
    // Vue de traitement (si tu as une page intermédiaire)
    Route::get('/{event}/process', [FedaPayController::class, 'processView'])->name('process.view');
});

// Routes publiques des événements
Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [PublicEventController::class, 'catalog'])->name('catalog');
    Route::get('/search', [PublicEventController::class, 'search'])->name('search');
    Route::get('/upcoming', [PublicEventController::class, 'upcoming'])->name('upcoming');
    Route::get('/popular', [PublicEventController::class, 'popular'])->name('popular');
    Route::get('/trending', [PublicEventController::class, 'trending'])->name('trending');
    Route::get('/city/{city}', [PublicEventController::class, 'byCity'])->name('by-city');
    Route::get('/category/{categorySlug}', [PublicEventController::class, 'byCategory'])->name('by-category');
    Route::get('/{event}', [PublicEventController::class, 'show'])->name('show');

    // Routes pour l'achat de billets (publiques)
    Route::get('/{event}/tickets', [PublicEventController::class, 'tickets'])->name('tickets');
    Route::post('/{event}/tickets/purchase', [PublicEventController::class, 'purchaseTickets'])->name('tickets.purchase');
    Route::get('/{event}/payment/success', [PublicEventController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('/{event}/payment/cancel', [PublicEventController::class, 'paymentCancel'])->name('payment.cancel');
});

// API publique
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/events/autocomplete', [PublicEventController::class, 'autocomplete'])->name('events.autocomplete');
});

// ===== ROUTES D'AUTHENTIFICATION =====

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/users', [AuthController::class, 'store'])->name('users.store');

    // Routes de réinitialisation de mot de passe
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');


// Déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===== ROUTES DE VÉRIFICATION EMAIL =====
Route::middleware('auth')->group(function () {
    Route::get('/verification-notice', function() {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/verify-email', [VerificationController::class, 'showForm'])->name('verification.form');
    Route::post('/verify-email', [VerificationController::class, 'verify'])->name('verification.verify');
});

// ===== DASHBOARD PRINCIPAL AVEC REDIRECTION =====
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/redirect', function () {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('organizer')) {
            return redirect()->route('organizer.dashboard');
        } elseif ($user->hasRole('participant')) {
            return redirect()->route('participant.dashboard');
        }

        return redirect()->route('home');
    })->name('dashboard');
});

// ===== ROUTES UTILISATEURS AUTHENTIFIÉS =====
Route::middleware(['auth'])->group(function () {
    // Favoris d'événements
    Route::post('/events/{eventId}/favorite', [EventFavoriteController::class, 'store'])->name('events.favorite');
    Route::delete('/events/{eventId}/unfavorite', [EventFavoriteController::class, 'destroy'])->name('events.unfavorite');
    Route::post('/events/{eventId}/toggle-favorite', [PublicEventController::class, 'toggleFavorite'])->name('events.toggle-favorite');

    // Commandes et articles
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/{order}/items', [OrderItemController::class, 'index'])->name('items.index');
        Route::post('/{order}/items', [OrderItemController::class, 'store'])->name('items.store');
        Route::get('/{order}/items/summary', [OrderItemController::class, 'summaryByEvent'])->name('items.summary');
        Route::post('/{order}/items/confirm', [OrderItemController::class, 'confirmItems'])->name('items.confirm');
    });

    Route::prefix('order-items')->name('order-items.')->group(function () {
        Route::get('/{item}', [OrderItemController::class, 'show'])->name('show');
        Route::put('/{item}', [OrderItemController::class, 'update'])->name('update');
        Route::delete('/{item}', [OrderItemController::class, 'destroy'])->name('destroy');
    });
});

// ===== ROUTES ADMIN =====
Route::prefix('admin')->middleware(['auth','role:admin'])->name('admin.')->group(function () {
    // Dashboard admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics');
    Route::post('events/{event}/cancel', [EventController::class, 'cancel'])->name('events.cancel');
    Route::post('events/{event}/publish', [EventController::class, 'publish'])->name('events.publish');
    Route::post('admin/events/{event}/cancel', [EventController::class, 'cancel'])
    ->name('admin.events.cancel')
    ->middleware(['auth', 'role:admin']);
    Route::get('/kyc', [KycController::class, 'adminIndex'])->name('admin.kyc.index');
    // Gestion des utilisateurs
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('index');
        Route::get('/{user}', [UserManagementController::class, 'show'])->name('show');
        Route::post('/{user}/suspend', [UserManagementController::class, 'suspend'])->name('suspend');
        Route::post('/{user}/activate', [UserManagementController::class, 'activate'])->name('activate');
        Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
        Route::get('/by-role/{role}', [UserManagementController::class, 'getUsersByRole'])->name('by-role');
    });

    // Modération des événements - Avec permissions spéciales pour admin
    Route::prefix('events')->name('events.')->group(function () {
        Route::get('/', [EventModerationController::class, 'index'])->name('index');

        // Routes avec permissions spécifiques
        Route::middleware('event.permission:view')->group(function () {
            Route::get('/{event}', [EventModerationController::class, 'show'])->name('show');
        });

        Route::middleware('event.permission:moderate')->group(function () {
            Route::post('/{event}/approve', [EventModerationController::class, 'approve'])->name('approve');
            Route::post('/{event}/reject', [EventModerationController::class, 'reject'])->name('reject');
            Route::post('/{event}/restore', [EventModerationController::class, 'restore'])->name('restore');

        });

        Route::middleware('event.permission:delete')->group(function () {
            Route::delete('/{event}', [EventModerationController::class, 'destroy'])->name('destroy');
        });
    });

    // Paramètres système
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SystemSettingsController::class, 'index'])->name('index');
        Route::put('/', [SystemSettingsController::class, 'update'])->name('update');
    });

    // Rapports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('index');
        Route::get('/export', [ReportsController::class, 'export'])->name('export');
    });

    // API Admin
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/dashboard-stats', [DashboardApiController::class, 'stats'])->name('dashboard.stats');
    });
});

// ===== ROUTES ORGANISATEUR =====
Route::prefix('organizer')->middleware(['auth', 'role:organizer'])->name('organizer.')->group(function () {
    // Dashboard organisateur
    Route::get('/', [OrganizerController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [OrganizerController::class, 'dashboard'])->name('dashboard.index');
    Route::get('/orders/manage', [OrderController::class, 'manageAll'])->name('orders.index');
    Route::get('/events/{event}/participants', [ParticipantController::class, 'index'])->name('participants.index');
    // ===== GESTION DES ÉVÉNEMENTS =====
    // Routes de listing des événements (accessible sans middleware de permission)
    Route::get('/events', [OrganizerController::class, 'index'])->name('organizer.events.index');
    Route::get('/events/index', [OrganizerController::class, 'index'])->name('events.index.explicit');
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::resource('ticket-types', TicketTypeController::class);
    // Routes de création d'événements
    Route::middleware('event.permission:create')->group(function () {
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
    });

    // Routes avec permissions spécifiques par événement
    Route::middleware('event.permission:view')->group(function () {
        Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
    });


        Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');


    // Routes spécifiques pour les événements avec permissions
    Route::prefix('events/{event}')->name('events.')->group(function () {
        // Participants - Permission de visualisation
        Route::middleware('event.permission:view')->group(function () {
            Route::get('/participants', [ParticipantController::class, 'index'])->name('participants');
            Route::get('/participants/index', [ParticipantController::class, 'index'])->name('participants.index');
            Route::get('/participants/count', [ParticipantController::class, 'count'])->name('participants.count');
        });

        Route::middleware('event.permission:manage')->group(function () {
            Route::get('/participants/export', [ParticipantController::class, 'export'])->name('participants.export');
        });

        // Gestion des billets - Permission tickets
        Route::middleware('event.permission:tickets')->group(function () {
            Route::get('/tickets', [TicketController::class, 'manage'])->name('tickets');
            Route::get('/tickets/manage', [TicketController::class, 'manageAll'])->name('tickets.manage');
            Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
            Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
            Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
        });

        // Statistiques par événement - Permission analytics
        Route::middleware('event.permission:analytics')->group(function () {
            Route::get('/statistics', [StatisticController::class, 'eventStats'])->name('statistics');
            Route::get('/statistics/index', [StatisticController::class, 'eventStats'])->name('statistics.index');
            Route::get('/stats', [EventController::class, 'realTimeStats'])->name('stats');
        });

        // Livestreaming - Permission manage
        Route::middleware('event.permission:manage')->group(function () {
            Route::post('/livestreaming/start', [LivestreamingController::class, 'start'])->name('livestreaming.start');
            Route::post('/livestreaming/stop', [LivestreamingController::class, 'stop'])->name('livestreaming.stop');
        });
    });

    // Gestion globale des billets
    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/manage', [TicketController::class, 'manageAll'])->name('manage');
        Route::get('/manage/index', [TicketController::class, 'manageAll'])->name('manage.index');
    });

    // ===== STATISTIQUES GÉNÉRALES =====
    Route::prefix('statistics')->name('statistics.')->group(function () {
        Route::get('/', [StatisticController::class, 'index'])->name('index');
        Route::get('/index', [StatisticController::class, 'index'])->name('index.explicit');
        Route::get('/export', [StatisticController::class, 'export'])->name('export');
    });

    // ===== MESSAGES =====
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::get('/index', [MessageController::class, 'index'])->name('index.explicit');
        Route::get('/create', [MessageController::class, 'create'])->name('create');
        Route::post('/', [MessageController::class, 'store'])->name('store');
        Route::get('/{message}', [MessageController::class, 'show'])->name('show');
        Route::delete('/{message}', [MessageController::class, 'destroy'])->name('destroy');
        Route::post('/mark-read', [MessageController::class, 'markAsRead'])->name('mark-read');
    });

    // ===== LIVESTREAMING =====
    Route::prefix('livestreaming')->name('livestreaming.')->group(function () {
        Route::get('/', [LivestreamingController::class, 'index'])->name('index');
        Route::get('/index', [LivestreamingController::class, 'index'])->name('index.explicit');
        Route::get('/settings', [LivestreamingController::class, 'settings'])->name('settings');
    });

    // ===== GESTION D'ÉQUIPE =====
    Route::prefix('team')->name('team.')->group(function () {
        Route::get('/', [TeamController::class, 'index'])->name('index');
        Route::get('/index', [TeamController::class, 'index'])->name('index.explicit');
        Route::get('/manage', [TeamController::class, 'manage'])->name('manage');
        Route::post('/invite', [TeamController::class, 'invite'])->name('invite');
        Route::delete('/{member}', [TeamController::class, 'remove'])->name('remove');
        Route::put('/{member}/role', [TeamController::class, 'updateRole'])->name('update-role');
    });

    // ===== PARAMÈTRES =====
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::get('/index', [SettingController::class, 'index'])->name('index.explicit');
        Route::put('/profile', [SettingController::class, 'updateProfile'])->name('profile.update');
        Route::put('/preferences', [SettingController::class, 'updatePreferences'])->name('preferences.update');
        Route::put('/notifications', [SettingController::class, 'updateNotifications'])->name('notifications.update');
    });

    // ===== API ORGANISATEUR =====
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/events/search', [EventController::class, 'search'])->name('events.search');

        // API avec permissions
        Route::middleware('event.permission:analytics')->group(function () {
            Route::get('/events/stats', [StatisticController::class, 'eventStatsApi'])->name('events.stats');
            Route::get('/tickets/sales', [StatisticController::class, 'ticketSalesApi'])->name('tickets.sales');
            Route::get('/participants/growth', [StatisticController::class, 'participantsGrowthApi'])->name('participants.growth');
        });

        Route::middleware('event.permission:tickets')->group(function () {
            Route::post('/tickets/validate', [TicketController::class, 'validateTicketData'])->name('tickets.validate');
        });

        Route::middleware('event.permission:manage')->group(function () {
            Route::post('/events/upload-image', [EventController::class, 'uploadImage'])->name('events.upload-image');
        });
    });
});

// ===== ROUTES PUBLIQUES ORGANISATEUR =====
Route::prefix('organizer')->name('organizer.')->group(function () {
    Route::get('/{organizer}/profile', [OrganizerController::class, 'publicProfile'])->name('profile.public');
    Route::get('/{organizer}/events', [OrganizerController::class, 'publicEvents'])->name('events.public');
});

// ===== ROUTES PARTICIPANT =====
Route::prefix('participant')->middleware(['auth'])->name('participant.')->group(function () {
    Route::get('/dashboard', [ParticipantController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ParticipantController::class, 'profile'])->name('profile');
    Route::get('/tickets', [ParticipantController::class, 'myTickets'])->name('tickets');
    Route::get('/orders', [ParticipantController::class, 'myOrders'])->name('orders');
    Route::get('/events', [ParticipantController::class, 'events'])->name('events');

});

// ===== ROUTES DE VÉRIFICATION DES RÔLES =====
Route::prefix('dashboard')->middleware(['auth'])->name('dashboard.')->group(function () {
    // Routes pour tous les utilisateurs authentifiés
    Route::get('/check-role', [CheckRoleController::class, 'checkUserRole'])->name('check-role');
    Route::post('/has-role', [CheckRoleController::class, 'hasRole'])->name('has-role');

    // Routes pour organisateurs et admins
    Route::middleware(['role:organizer|admin'])->group(function () {
        Route::post('/event-permissions', [CheckRoleController::class, 'checkEventPermissions'])->name('event-permissions');
    });

    // Routes admin uniquement
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/users-by-role', [CheckRoleController::class, 'getUsersByRole'])->name('users-by-role');
    });
});

// ===== ROUTES AVEC PERMISSIONS SPÉCIALES =====
Route::middleware(['auth', 'role:organizer|admin'])->group(function () {
    Route::middleware('event.permission:delete')->group(function () {
        Route::delete('/organizer/events/{event}/force-delete', [EventController::class, 'forceDelete'])
            ->name('organizer.events.force-delete');
    });

    Route::middleware('event.permission:manage')->group(function () {
        Route::post('/organizer/events/{event}/restore', [EventController::class, 'restore'])
            ->name('organizer.events.restore');
    });
});

// ===== MIDDLEWARE DE PROTECTION DES ÉVÉNEMENTS =====
Route::bind('event', function ($value) {
    return App\Models\Event::findOrFail($value);
});

// ===== ROUTES DE FALLBACK =====
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
