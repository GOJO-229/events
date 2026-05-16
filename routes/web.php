<?php

use App\Http\Controllers\Dashboard\CategorieController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\EvenementController;
use App\Http\Controllers\Dashboard\UtilisateurController;
use App\Http\Controllers\Dashboard\AuditLogController;
use App\Http\Controllers\Dashboard\SSOController;
use App\Http\Controllers\Dashboard\StatisticsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\site\AssistantController;
use App\Http\Controllers\site\EvenementsController;
use App\Http\Controllers\site\HomeController;
use App\Http\Controllers\site\InscriptionController;
use App\Http\Controllers\site\MessageController;
use App\Http\Controllers\site\NotificationController;
use Illuminate\Support\Facades\Route;

// Site public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/site/about', [HomeController::class, 'about'])->name('site.about');
Route::get('/site/evenements', [EvenementsController::class, 'index'])->name('site.evenements');
Route::get('/site/evenements/search', [EvenementsController::class, 'search'])->name('site.evenements.search');
Route::get('/site/evenements/{id}', [EvenementsController::class, 'show'])->name('site.evenements.show');

// Utilisateur connecté (profil + inscriptions)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Inscriptions aux événements
    Route::post('/evenements/{id}/inscription', [InscriptionController::class, 'store'])->name('inscriptions.store');
    Route::delete('/evenements/{id}/inscription', [InscriptionController::class, 'destroy'])->name('inscriptions.destroy');
    Route::get('/mes-inscriptions', [InscriptionController::class, 'mesInscriptions'])->name('inscriptions.mes');
    Route::get('/inscriptions/{id}/qr', [InscriptionController::class, 'downloadQR'])->name('inscriptions.qr');
    Route::get('/evenements/{id}/network', [InscriptionController::class, 'network'])->name('inscriptions.network');

    // Messagerie
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/create', [MessageController::class, 'create'])->name('messages.create');
    Route::get('/messages/create/{userId}', [MessageController::class, 'create'])->name('messages.create.to');
    Route::get('/messages/create/event/{eventId}', [MessageController::class, 'create'])->name('messages.create.event');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/{userId}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{userId}/reply', [MessageController::class, 'reply'])->name('messages.reply');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::patch('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unreadCount');

    // Assistant création événement
    Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant.index');
});

// Dashboard (admin + organisateur)
Route::middleware(['auth', 'verified', 'dashboard'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('dashboard')->name('dashboard.')->group(function () {

        // Événements : admin voit tout, organisateur voit les siens (géré dans le controller)
        Route::resource('evenements', EvenementController::class)
            ->parameters(['evenements' => 'evenement']);

        // Envoyer email aux inscrits (organisateur)
        Route::post('evenements/{evenement}/send-email', [EvenementController::class, 'sendEmail'])
            ->name('evenements.send-email');

        // Valider / rejeter un événement (admin seulement)
        Route::middleware('admin')->group(function () {
            Route::post('evenements/{evenement}/confirm', [EvenementController::class, 'confirm'])
                ->name('evenements.confirm');
            Route::post('evenements/{evenement}/reject', [EvenementController::class, 'reject'])
                ->name('evenements.reject');
            Route::patch('evenements/{evenement}/status', [EvenementController::class, 'updateStatus'])
                ->name('evenements.updateStatus');

            // Catégories et utilisateurs : admin seulement
            Route::resource('categories', CategorieController::class)
                ->parameters(['categories' => 'categorie']);
            Route::resource('utilisateurs', UtilisateurController::class)
                ->parameters(['utilisateurs' => 'utilisateur'])
                ->only(['index', 'show', 'edit', 'update', 'destroy']);

            // Logs d'audit
            Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

            // Configuration SSO
            Route::get('sso', [SSOController::class, 'index'])->name('sso.index');
            Route::post('sso', [SSOController::class, 'update'])->name('sso.update');
        });

        // Statistiques : admin et organisateur
        Route::get('statistics', [StatisticsController::class, 'index'])->name('statistics.index');
    });
});

require __DIR__ . '/auth.php';
