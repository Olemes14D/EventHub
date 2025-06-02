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
use App\Http\Controllers\Organizer\DashboardController;
use App\Mail\Testmail;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\OrderItemController;



Route::get('/', [HomeController::class, 'index'])->name('home');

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

    // Autres routes organisateur...
    Route::get('/participants', [ParticipantController::class, 'index'])->name('participants');
    Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics');
    Route::get('/messages', [MessageController::class, 'index'])->name('messages');
});

// Routes des événements
Route::get('/events', [EventController::class, 'index'])->name('home.index');
Route::get('/events/search', [EventController::class, 'search'])->name('events.search');
Route::get('/events/filter', [EventController::class, 'filter'])->name('events.filter');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// Resource route (si vous en avez besoin)
Route::resource('events', EventController::class)->except(['index', 'show']);

// Routes des favoris
Route::middleware('auth')->group(function () {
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

// Routes pour les organisateurs
Route::middleware(['auth', 'role:organizer'])->prefix('organizer')->name('organizer.')->group(function () {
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


    // Dashboard admin
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->middleware('role:admin')->name('admin.dashboard');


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


Route::middleware('auth')->group(function () {
    Route::get('/orders/{order}/items', [OrderItemController::class, 'index']);
    Route::post('/order-items', [OrderItemController::class, 'store']);
    Route::get('/order-items/{item}', [OrderItemController::class, 'show']);
    Route::put('/order-items/{item}', [OrderItemController::class, 'update']);
    Route::delete('/order-items/{item}', [OrderItemController::class, 'destroy']);
    Route::post('/orders/{order}/items/confirm', [OrderItemController::class, 'confirmItems']);
    Route::get('/orders/{order}/items/summary', [OrderItemController::class, 'summaryByEvent']);
});
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
     ->middleware('guest')
     ->name('password.email');



