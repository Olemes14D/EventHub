<?php
// routes/admin.php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\DashboardController;
// use App\Http\Controllers\AuthController;
// use App\Http\Controllers\EventController;
// use App\Http\Controllers\Organizer\StatisticController;
// use App\Http\Controllers\SettingController;
// use App\Http\Controllers\Admin\{
//     UserController,
// };

// // Dashboard
// Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// // Gestion des utilisateurs
// Route::resource('users', AuthController::class);
// Route::post('/users/{user}/suspend', [AuthController::class, 'suspend'])->name('users.suspend');
// Route::post('/users/{user}/activate', [AuthController::class, 'activate'])->name('users.activate');

// // Modération des événements
// Route::resource('events', EventController::class)->only(['index', 'show', 'destroy']);
// Route::post('/events/{event}/approve', [EventController::class, 'approve'])->name('events.approve');
// Route::post('/events/{event}/reject', [EventController::class, 'reject'])->name('events.reject');

// // Statistiques
// Route::get('/statistics', [StatisticController::class, 'index'])->name('statistics');

// // Paramètres système
// Route::resource('settings', SettingController::class)->only(['index', 'update']);
