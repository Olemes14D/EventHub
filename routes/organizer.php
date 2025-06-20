<?php
// routes/organizer.php

// use Illuminate\Support\Facades\Route;
// use app\Http\Controllers\DashboardController;
// use App\Http\Controllers\Organizer\{
//     EventController,
//     TicketController,
//     ParticipantController,
//     StatisticController,
//     MessageController,
//     TeamController,
//     SettingController
// };

// // Dashboard
// Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// // Gestion des événements
// Route::resource('events', EventController::class);
// Route::prefix('events/{event}')->name('events.')->group(function () {
//     // Participants
//     Route::get('/participants', [ParticipantController::class, 'index'])->name('participants');
//     Route::get('/participants/export', [ParticipantController::class, 'export'])->name('participants.export');

//     // Billets
//     Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
//     Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
//     Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
//     Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');

//     // Statistiques
//     Route::get('/statistics', [StatisticController::class, 'show'])->name('statistics');
// });

// // Statistiques générales
// Route::get('/statistics', [StatisticController::class, 'index'])->name('statistics');

// // Messages
// Route::resource('messages', MessageController::class)->except(['edit', 'update']);

// // Équipe
// Route::prefix('team')->name('team.')->group(function () {
//     Route::get('/', [TeamController::class, 'index'])->name('index');
//     Route::post('/invite', [TeamController::class, 'invite'])->name('invite');
//     Route::delete('/{member}', [TeamController::class, 'remove'])->name('remove');
//     Route::put('/{member}/role', [TeamController::class, 'updateRole'])->name('update-role');
// });

// // Paramètres
// Route::prefix('settings')->name('settings.')->group(function () {
//     Route::get('/', [SettingController::class, 'index'])->name('index');
//     Route::put('/profile', [SettingController::class, 'updateProfile'])->name('profile');
//     Route::put('/preferences', [SettingController::class, 'updatePreferences'])->name('preferences');
// });

// // API pour AJAX
// Route::prefix('api')->name('api.')->group(function () {
//     Route::get('/statistics/dashboard', [StatisticController::class, 'dashboardApi'])->name('statistics.dashboard');
//     Route::get('/events/{event}/stats', [EventController::class, 'statsApi'])->name('events.stats');
// });
