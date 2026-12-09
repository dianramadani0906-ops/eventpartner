<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AgreementController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\FileDownloadController;
use App\Http\Controllers\NegotiationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Organizer\EventController as OrganizerEventController;
use App\Http\Controllers\Organizer\OrganizerDashboardController;
use App\Http\Controllers\Organizer\RealizationController as OrganizerRealizationController;
use App\Http\Controllers\Organizer\SubmissionController as OrganizerSubmissionController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Sponsor\SponsorDashboardController;
use App\Http\Controllers\Sponsor\SubmissionController as SponsorSubmissionController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/events', [PublicController::class, 'events'])->name('events.index');
Route::get('/events/{event:slug}', [PublicController::class, 'showEvent'])->name('events.show');

// Public Storage Media Route (compatible with shared hosting like InfinityFree without symlink support)
Route::get('/media/{path}', function (string $path) {
    $baseDir = realpath(storage_path('app/public'));
    $fullPath = $baseDir ? realpath($baseDir.DIRECTORY_SEPARATOR.$path) : false;

    if (! $baseDir || ! $fullPath || ! str_starts_with($fullPath, $baseDir.DIRECTORY_SEPARATOR) || ! is_file($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);
})->where('path', '.*')->name('media.public');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated Shared Routes
Route::middleware('auth')->group(function () {
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Authorized File Downloads
    Route::get('/files/submissions/{document}', [FileDownloadController::class, 'submissionDocument'])->name('files.submission');
    Route::get('/files/negotiations/{message}', [FileDownloadController::class, 'negotiationAttachment'])->name('files.negotiation');
    Route::get('/files/agreements/{document}', [FileDownloadController::class, 'agreementDocument'])->name('files.agreement');
    Route::get('/files/realizations/{document}', [FileDownloadController::class, 'realizationDocument'])->name('files.realization');

    // Negotiation Workspace (desain/04)
    Route::get('/negotiations/{submission}', [NegotiationController::class, 'show'])->name('negotiations.show');
    Route::post('/negotiations/{negotiation}/messages', [NegotiationController::class, 'sendMessage'])->name('negotiations.messages.store');
    Route::post('/negotiations/{negotiation}/deal', [NegotiationController::class, 'markDeal'])->name('negotiations.deal');

    // MoU Agreement Workspace (desain/05)
    Route::get('/agreements/create/{submission}', [AgreementController::class, 'create'])->name('agreements.create');
    Route::post('/agreements/create/{submission}', [AgreementController::class, 'store'])->name('agreements.store');
    Route::get('/agreements/{agreement}', [AgreementController::class, 'show'])->name('agreements.show');
    Route::post('/agreements/{agreement}/sign', [AgreementController::class, 'sign'])->name('agreements.sign');
    Route::post('/agreements/{agreement}/revision', [AgreementController::class, 'requestRevision'])->name('agreements.revision');
    Route::post('/agreements/{agreement}/documents', [AgreementController::class, 'uploadDocument'])->name('agreements.documents.store');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', AdminUserController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/events', [AdminManagementController::class, 'events'])->name('events.index');
    Route::post('/events/{event}/toggle-featured', [AdminManagementController::class, 'toggleEventFeatured'])->name('events.toggle-featured');
    Route::patch('/events/{event}/status', [AdminManagementController::class, 'updateEventStatus'])->name('events.status');
    Route::get('/submissions', [AdminManagementController::class, 'submissions'])->name('submissions.index');
    Route::get('/negotiations', [AdminManagementController::class, 'negotiations'])->name('negotiations.index');
    Route::get('/agreements', [AdminManagementController::class, 'agreements'])->name('agreements.index');
    Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports.index');
    Route::get('/logs', [AdminDashboardController::class, 'logs'])->name('logs.index');
    Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings.index');
    Route::put('/settings', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');
});

// Organizer Routes
Route::middleware(['auth', 'role:organizer'])->prefix('organizer')->name('organizer.')->group(function () {
    Route::get('/dashboard', [OrganizerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [OrganizerDashboardController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [OrganizerDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::resource('events', OrganizerEventController::class);
    Route::post('/events/{event}/packages', [OrganizerEventController::class, 'storePackage'])->name('events.packages.store');
    Route::put('/events/{event}/packages/{package}', [OrganizerEventController::class, 'updatePackage'])->name('events.packages.update');
    Route::delete('/events/{event}/packages/{package}', [OrganizerEventController::class, 'destroyPackage'])->name('events.packages.destroy');
    Route::get('/submissions', [OrganizerSubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{submission}', [OrganizerSubmissionController::class, 'show'])->name('submissions.show');
    Route::patch('/submissions/{submission}/status', [OrganizerSubmissionController::class, 'updateStatus'])->name('submissions.status');
    Route::get('/negotiations', [OrganizerDashboardController::class, 'negotiations'])->name('negotiations.index');
    Route::get('/agreements', [OrganizerDashboardController::class, 'agreements'])->name('agreements.index');
    Route::get('/realizations', [OrganizerRealizationController::class, 'index'])->name('realizations.index');
    Route::patch('/realizations/{realization}', [OrganizerRealizationController::class, 'update'])->name('realizations.update');
    Route::get('/reports', [OrganizerDashboardController::class, 'reports'])->name('reports.index');
});

// Sponsor Routes
Route::middleware(['auth', 'role:sponsor'])->prefix('sponsor')->name('sponsor.')->group(function () {
    Route::get('/dashboard', [SponsorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [SponsorDashboardController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [SponsorDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/events/{event:slug}/apply', [SponsorSubmissionController::class, 'create'])->name('submissions.create');
    Route::post('/events/{event:slug}/apply', [SponsorSubmissionController::class, 'store'])->name('submissions.store');
    Route::get('/submissions', [SponsorSubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{submission}', [SponsorSubmissionController::class, 'show'])->name('submissions.show');
    Route::post('/submissions/{submission}/cancel', [SponsorSubmissionController::class, 'cancel'])->name('submissions.cancel');
    Route::get('/negotiations', [SponsorDashboardController::class, 'negotiations'])->name('negotiations.index');
    Route::get('/agreements', [SponsorDashboardController::class, 'agreements'])->name('agreements.index');
    Route::get('/realizations', [SponsorDashboardController::class, 'realizations'])->name('realizations.index');
});
