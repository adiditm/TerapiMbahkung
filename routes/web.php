<?php

use App\Http\Controllers\ActivationController;
use App\Http\Controllers\Admin\ActivationCodeController as AdminCodeController;
use App\Http\Controllers\Admin\CmsPageController as AdminCmsController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\RuleConfigController as AdminRuleController;
use App\Http\Controllers\Admin\WaLogController as AdminWaLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Member\BonusController as MemberBonusController;
use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Member\NetworkController as MemberNetworkController;
use App\Http\Controllers\Member\ProfileController as MemberProfileController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PublicCmsController;
use App\Http\Controllers\PublicReplicaController;
use Illuminate\Support\Facades\Route;

// Public Landing, Activation & Replica Routes (2-Menu Structure)
Route::get('/', [PublicReplicaController::class, 'index'])->name('home');
Route::get('/ref/{member_code}', [PublicReplicaController::class, 'replica'])->name('replica.ref');
Route::get('/aktivasi', [PublicReplicaController::class, 'activation'])->name('activation.form');
Route::post('/aktivasi', [ActivationController::class, 'store'])->name('activation.store');
Route::get('/aktivasi/sukses', [ActivationController::class, 'success'])->name('activation.success');

Route::get('/panduan-pdf', [PublicCmsController::class, 'downloadGuide'])->name('pdf.guide');
Route::get('/halaman/{slug}/download', [PublicCmsController::class, 'download'])->name('cms.download');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/lupa-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/lupa-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:10,1')->name('password.update');

// Member Area
Route::prefix('member')
    ->middleware(['auth', 'member'])
    ->name('member.')
    ->group(function (): void {
        Route::get('/', [MemberDashboardController::class, 'index'])->name('dashboard');
        Route::get('/jaringan', [MemberNetworkController::class, 'index'])->name('network');
        Route::get('/jaringan/visual', [MemberNetworkController::class, 'visual'])->name('network.visual');
        Route::get('/bonus', [MemberBonusController::class, 'index'])->name('bonus');
        Route::get('/profil', [MemberProfileController::class, 'edit'])->name('profile');
        Route::put('/profil', [MemberProfileController::class, 'update'])->name('profile.update');
    });

// Admin Area
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/kode-aktivasi', [AdminCodeController::class, 'index'])->name('codes.index');
        Route::post('/kode-aktivasi/generate', [AdminCodeController::class, 'generate'])->name('codes.generate');
        Route::patch('/kode-aktivasi/{activationCode}/revoke', [AdminCodeController::class, 'revoke'])->name('codes.revoke');
        Route::get('/kode-aktivasi/export', [AdminCodeController::class, 'export'])->name('codes.export');

        Route::get('/mitra', [AdminMemberController::class, 'index'])->name('members.index');
        Route::get('/mitra/{user}', [AdminMemberController::class, 'show'])->name('members.show');
        Route::put('/mitra/{user}', [AdminMemberController::class, 'update'])->name('members.update');
        Route::post('/mitra/{user}/reset-password', [AdminMemberController::class, 'resetPassword'])->name('members.reset-password');

        Route::get('/laporan/sponsor', [AdminReportController::class, 'sponsor'])->name('reports.sponsor');
        Route::get('/laporan/sponsor/export', [AdminReportController::class, 'exportSponsor'])->name('reports.sponsor.export');

        Route::get('/laporan/level', [AdminReportController::class, 'level'])->name('reports.level');
        Route::get('/laporan/level/export', [AdminReportController::class, 'exportLevel'])->name('reports.level.export');

        Route::get('/laporan/transfer', [AdminReportController::class, 'transfer'])->name('reports.transfer');
        Route::get('/laporan/transfer/export', [AdminReportController::class, 'exportTransfer'])->name('reports.transfer.export');
        Route::post('/laporan/transfer/mark-paid', [AdminReportController::class, 'markPaid'])->name('reports.transfer.mark-paid');

        Route::get('/cms', [AdminCmsController::class, 'index'])->name('cms.index');
        Route::get('/cms/{cmsPage}/edit', [AdminCmsController::class, 'edit'])->name('cms.edit');
        Route::put('/cms/{cmsPage}', [AdminCmsController::class, 'update'])->name('cms.update');
        Route::delete('/cms/{cmsPage}/attachment', [AdminCmsController::class, 'destroyAttachment'])->name('cms.attachment.destroy');

        Route::get('/rules', [AdminRuleController::class, 'edit'])->name('rules.edit');
        Route::put('/rules', [AdminRuleController::class, 'update'])->name('rules.update');

        Route::get('/wa-logs', [AdminWaLogController::class, 'index'])->name('wa-logs.index');
        Route::post('/wa-logs/{waLog}/resend', [AdminWaLogController::class, 'resend'])->name('wa-logs.resend');
    });

// Short Replica URL (must remain last)
Route::get('/{member_code}', [PublicReplicaController::class, 'shortReplica'])
    ->where('member_code', '^(?!admin|member|login|logout|lupa-password|reset-password|ref|aktivasi|halaman|panduan-pdf|up|storage|build|images|favicon\.ico|robots\.txt)[A-Za-z0-9_-]{3,24}$')
    ->name('replica.short');
