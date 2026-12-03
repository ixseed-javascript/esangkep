<?php

use App\Http\Controllers\Admin\AspirationController as AdminAspirationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DecisionController as AdminDecisionController;
use App\Http\Controllers\Admin\FollowUpController as AdminFollowUpController;
use App\Http\Controllers\Admin\MeetingController as AdminMeetingController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Krama\AspirationController as KramaAspirationController;
use App\Http\Controllers\Krama\DashboardController as KramaDashboardController;
use App\Http\Controllers\Krama\DecisionController as KramaDecisionController;
use App\Http\Controllers\Krama\FollowUpController as KramaFollowUpController;
use App\Http\Controllers\Krama\MeetingController as KramaMeetingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return Auth::user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('krama.dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Profile & Notifications
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Protected Attachments
    Route::get('/attachments/aspirations/{aspiration}', [AttachmentController::class, 'aspiration'])->name('attachments.aspiration');
    Route::get('/attachments/meetings/{meeting}', [AttachmentController::class, 'meeting'])->name('attachments.meeting');
    Route::get('/attachments/progress/{progressUpdate}', [AttachmentController::class, 'progressUpdate'])->name('attachments.progress');

    // Admin Routes (Pengurus Banjar)
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Members (Data Krama)
        Route::get('/members', [AdminMemberController::class, 'index'])->name('members.index');
        Route::get('/members/create', [AdminMemberController::class, 'create'])->name('members.create');
        Route::post('/members', [AdminMemberController::class, 'store'])->name('members.store');
        Route::get('/members/{member}/edit', [AdminMemberController::class, 'edit'])->name('members.edit');
        Route::put('/members/{member}', [AdminMemberController::class, 'update'])->name('members.update');
        Route::patch('/members/{member}/toggle', [AdminMemberController::class, 'toggleStatus'])->name('members.toggle');

        // Aspirations & Categories
        Route::get('/aspirations', [AdminAspirationController::class, 'index'])->name('aspirations.index');
        Route::get('/aspirations/categories', [AdminAspirationController::class, 'categories'])->name('aspirations.categories');
        Route::post('/aspirations/categories', [AdminAspirationController::class, 'storeCategory'])->name('aspirations.categories.store');
        Route::delete('/aspirations/categories/{category}', [AdminAspirationController::class, 'destroyCategory'])->name('aspirations.categories.destroy');
        Route::get('/aspirations/{aspiration}', [AdminAspirationController::class, 'show'])->name('aspirations.show');
        Route::post('/aspirations/{aspiration}/review', [AdminAspirationController::class, 'review'])->name('aspirations.review');

        // Meetings & Agendas
        Route::resource('meetings', AdminMeetingController::class);
        Route::post('/meetings/{meeting}/minutes', [AdminMeetingController::class, 'updateMinutes'])->name('meetings.minutes');
        Route::get('/meetings/{meeting}/agendas', [AdminMeetingController::class, 'agendas'])->name('meetings.agendas');
        Route::post('/meetings/{meeting}/agendas', [AdminMeetingController::class, 'storeAgenda'])->name('meetings.agendas.store');
        Route::put('/meetings/{meeting}/agendas/{agenda}', [AdminMeetingController::class, 'updateAgenda'])->name('meetings.agendas.update');
        Route::post('/meetings/{meeting}/agendas/{agenda}/reorder', [AdminMeetingController::class, 'reorderAgenda'])->name('meetings.agendas.reorder');
        Route::delete('/meetings/{meeting}/agendas/{agenda}', [AdminMeetingController::class, 'destroyAgenda'])->name('meetings.agendas.destroy');

        // Decisions
        Route::resource('decisions', AdminDecisionController::class);

        // Follow-ups
        Route::get('/follow-ups', [AdminFollowUpController::class, 'index'])->name('follow-ups.index');
        Route::post('/follow-ups/items', [AdminFollowUpController::class, 'storeActionItem'])->name('follow-ups.items.store');
        Route::get('/follow-ups/{actionItem}', [AdminFollowUpController::class, 'show'])->name('follow-ups.show');
        Route::put('/follow-ups/{actionItem}', [AdminFollowUpController::class, 'updateActionItem'])->name('follow-ups.update');
        Route::post('/follow-ups/{actionItem}/progress', [AdminFollowUpController::class, 'storeProgress'])->name('follow-ups.progress.store');

        // Reports
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [AdminReportController::class, 'exportCsv'])->name('reports.export');
    });

    // Krama Routes (Community Member)
    Route::prefix('krama')->name('krama.')->middleware('role:krama')->group(function () {
        Route::get('/dashboard', [KramaDashboardController::class, 'index'])->name('dashboard');

        Route::resource('aspirations', KramaAspirationController::class);

        Route::get('/meetings', [KramaMeetingController::class, 'index'])->name('meetings.index');
        Route::get('/meetings/{meeting}', [KramaMeetingController::class, 'show'])->name('meetings.show');

        Route::get('/decisions', [KramaDecisionController::class, 'index'])->name('decisions.index');
        Route::get('/decisions/{decision}', [KramaDecisionController::class, 'show'])->name('decisions.show');

        Route::get('/follow-ups', [KramaFollowUpController::class, 'index'])->name('follow-ups.index');
        Route::get('/follow-ups/{actionItem}', [KramaFollowUpController::class, 'show'])->name('follow-ups.show');
        Route::post('/follow-ups/{actionItem}/progress', [KramaFollowUpController::class, 'storeProgress'])->name('follow-ups.progress.store');
    });
});
