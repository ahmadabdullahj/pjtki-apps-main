<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\SuccessStoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\SalesTrainingController;
use App\Http\Controllers\AgencyProcessController;
use Illuminate\Support\Facades\Route;

// Auth Routes are loaded from auth.php
require __DIR__.'/auth.php';

// Google Auth Routes
Route::get('auth/google', [\App\Http\Controllers\Auth\GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [\App\Http\Controllers\Auth\GoogleAuthController::class, 'handleGoogleCallback']);

// Phone Verification API (Web Session)
Route::middleware(['auth'])->group(function () {
    Route::post('/api/phone/send', [\App\Http\Controllers\Api\VerificationController::class, 'sendPhoneVerification'])->name('api.phone.send');
    Route::post('/api/phone/verify', [\App\Http\Controllers\Api\VerificationController::class, 'verifyPhone'])->name('api.phone.verify');
    Route::post('/api/email/resend', [\App\Http\Controllers\Api\VerificationController::class, 'resendEmailVerification'])->name('api.email.resend');
});

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Additional Profile/Auth Routes not in auth.php
    Route::get('/password/change', [PasswordController::class, 'edit'])->name('password.change');
    
    // --- PARTNER ROUTES (Mitra) ---
    
    // Agency Partner
    Route::middleware('role:agency_partner')->prefix('agency-partner')->name('agency.')->group(function () {
        Route::get('/candidates', [PartnerController::class, 'agencyCandidates'])->name('candidates.index');
        Route::get('/candidates/training', [PartnerController::class, 'agencyTraining'])->name('candidates.training');
        Route::get('/candidates/flown', [PartnerController::class, 'agencyFlown'])->name('candidates.flown');
        Route::get('/vouchers', [PartnerController::class, 'agencyVouchers'])->name('vouchers');
        Route::get('/promotions', [PartnerController::class, 'agencyPromotions'])->name('promotions');
        Route::get('/reports', [PartnerController::class, 'agencyReports'])->name('reports');
        Route::get('/finance', [PartnerController::class, 'agencyFinance'])->name('finance');
        Route::get('/documents', [PartnerController::class, 'agencyDocuments'])->name('documents');
        
        // Legacy Agency Process Routes (keeping if needed, mapped to new controller if appropriate or kept as is)
        Route::get('/applications', [AgencyProcessController::class, 'index'])->name('applications.index');
        Route::get('/applications/{id}', [AgencyProcessController::class, 'show'])->name('applications.show');
        Route::post('/applications/{id}/update', [AgencyProcessController::class, 'updateStage'])->name('applications.update');
        Route::post('/offer', [AgencyProcessController::class, 'sendOffer'])->name('offer');
    });

    // Sales Partner
    Route::middleware('role:sales_partner')->prefix('sales-partner')->name('sales.')->group(function () {
        Route::get('/candidates', [PartnerController::class, 'salesCandidates'])->name('candidates.index');
        Route::get('/candidates/training', [PartnerController::class, 'salesTraining'])->name('candidates.training');
        Route::get('/candidates/flown', [PartnerController::class, 'salesFlown'])->name('candidates.flown');
        Route::get('/vouchers', [PartnerController::class, 'salesVouchers'])->name('vouchers');
        Route::get('/promotions', [PartnerController::class, 'salesPromotions'])->name('promotions');
        Route::get('/reports', [PartnerController::class, 'salesReports'])->name('reports');
        Route::get('/finance', [PartnerController::class, 'salesFinance'])->name('finance');
        Route::get('/documents', [PartnerController::class, 'salesDocuments'])->name('documents');
    });

    // Training Partner
    Route::middleware('role:training_partner')->prefix('training-partner')->name('training.')->group(function () {
        Route::get('/programs', [PartnerController::class, 'trainingPrograms'])->name('programs');
        Route::get('/programs/create', [PartnerController::class, 'trainingProgramCreate'])->name('programs.create');
        Route::post('/programs', [PartnerController::class, 'trainingProgramStore'])->name('programs.store');
        Route::get('/candidates', [PartnerController::class, 'trainingCandidates'])->name('candidates.index');
        Route::get('/candidates/training', [PartnerController::class, 'trainingTraining'])->name('candidates.training');
        Route::get('/candidates/flown', [PartnerController::class, 'trainingFlown'])->name('candidates.flown');
        Route::get('/vouchers', [PartnerController::class, 'trainingVouchers'])->name('vouchers');
        Route::get('/promotions', [PartnerController::class, 'trainingPromotions'])->name('promotions');
        Route::get('/reports', [PartnerController::class, 'trainingReports'])->name('reports');
        Route::get('/finance', [PartnerController::class, 'trainingFinance'])->name('finance');
    });

    // Management Routes (Admin & Managers)
    Route::prefix('admin')->name('admin.')->group(function () {
        
        // Shared Admin & Agency Manager Routes
        Route::middleware('role:admin,agency')->group(function () {
            Route::resource('agencies', \App\Http\Controllers\Admin\AgencyController::class);
        });

        // Super Admin Specific Routes (Candidates, Jobs, Trainings, Permissions - Full Access)
        Route::middleware('role:admin')->group(function () {
            Route::resource('candidates', \App\Http\Controllers\Admin\CandidateController::class);
            
            // Settings
            Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
            Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

            Route::resource('jobs', \App\Http\Controllers\Admin\JobController::class);
            Route::resource('trainings', \App\Http\Controllers\Admin\TrainingController::class);
            // Agencies moved to shared
            Route::resource('permissions', \App\Http\Controllers\Admin\PermissionController::class);
            
            // Users Custom
            Route::get('/users-custom', [ManagementController::class, 'manageCustomUsers'])->name('custom-users.index');
            Route::get('/users-custom/create', [ManagementController::class, 'createCustomUser'])->name('custom-users.create');
            Route::post('/users-custom', [ManagementController::class, 'storeCustomUser'])->name('custom-users.store');
            Route::get('/users-custom/{id}/edit', [ManagementController::class, 'editCustomUser'])->name('custom-users.edit');
            Route::put('/users-custom/{id}', [ManagementController::class, 'updateCustomUser'])->name('custom-users.update');
            Route::delete('/users-custom/{id}', [ManagementController::class, 'destroyCustomUser'])->name('custom-users.destroy');

            Route::get('/users', [\App\Http\Controllers\Admin\CandidateController::class, 'index'])->name('users.index'); // Alias
            Route::get('/dashboard', [HomeController::class, 'adminDashboard'])->name('dashboard'); // Explicit admin dashboard
        });

        // Sales Management
        Route::prefix('sales')->name('sales.')->middleware('role:sales')->group(function () {
            Route::get('/', [ManagementController::class, 'salesDashboard'])->name('dashboard');
            
            // 1. Management Sales (CRUD)
            Route::get('/users', [ManagementController::class, 'manageSalesUsers'])->name('users');
            Route::get('/users/create', [ManagementController::class, 'createSalesUser'])->name('users.create');
            Route::post('/users', [ManagementController::class, 'storeSalesUser'])->name('users.store');
            Route::get('/users/{id}/edit', [ManagementController::class, 'editSalesUser'])->name('users.edit');
            Route::put('/users/{id}', [ManagementController::class, 'updateSalesUser'])->name('users.update');
            Route::delete('/users/{id}', [ManagementController::class, 'destroySalesUser'])->name('users.destroy');

            // 2. Verifikasi Sales
            Route::get('/verification', [ManagementController::class, 'salesVerification'])->name('verification');
            Route::post('/verification/{id}/approve', [ManagementController::class, 'approveSalesUser'])->name('verification.approve');
            Route::post('/verification/{id}/reject', [ManagementController::class, 'rejectSalesUser'])->name('verification.reject');

            // 3. Sales Banned
            Route::get('/banned', [ManagementController::class, 'salesBanned'])->name('banned');
            Route::post('/banned/{id}/restore', [ManagementController::class, 'restoreSalesUser'])->name('banned.restore');

            // 4. Fee Sales
            Route::get('/fee', [ManagementController::class, 'salesFee'])->name('fee');
            Route::post('/fee', [ManagementController::class, 'updateSalesFee'])->name('fee.update');

            // 5. Custom Persyaratan Sales
            Route::get('/requirements', [ManagementController::class, 'salesRequirements'])->name('requirements');
            Route::post('/requirements', [ManagementController::class, 'storeSalesRequirement'])->name('requirements.store');
            Route::delete('/requirements/{id}', [ManagementController::class, 'destroySalesRequirement'])->name('requirements.destroy');

            // 6. Sistem Payment Sales
            Route::get('/payment-system', [ManagementController::class, 'salesPaymentSystem'])->name('payment_system');
            Route::post('/payment-system', [ManagementController::class, 'updateSalesPaymentSystem'])->name('payment_system.update');

            // 7. Custom Penarikan Harian Sales
            Route::get('/daily-withdrawals', [ManagementController::class, 'salesDailyWithdrawals'])->name('daily_withdrawals');
            Route::post('/daily-withdrawals', [ManagementController::class, 'updateSalesDailyWithdrawals'])->name('daily_withdrawals.update');

            Route::get('/custom-payout', [ManagementController::class, 'salesCustomPayout'])->name('custom-payout');
            Route::get('/payout', [ManagementController::class, 'salesPayout'])->name('payout');
        });

        // Finance Management
        Route::prefix('finance')->name('finance.')->middleware('role:finance')->group(function () {
            Route::get('/', [ManagementController::class, 'financeDashboard'])->name('dashboard');
            Route::get('/revenue', [ManagementController::class, 'financeRevenue'])->name('revenue');
            Route::get('/profit', [ManagementController::class, 'financeProfit'])->name('profit');
            Route::get('/transactions', [ManagementController::class, 'financeTransactions'])->name('transactions');
            Route::get('/cost', [ManagementController::class, 'financeCost'])->name('cost');
            Route::get('/tax', [ManagementController::class, 'financeTax'])->name('tax');
            Route::get('/custom-cost', [ManagementController::class, 'financeCustomCost'])->name('custom-cost');
            Route::get('/custom-fee', [ManagementController::class, 'financeCustomFee'])->name('custom-fee');
            Route::get('/payout', [ManagementController::class, 'financePayout'])->name('payout');
        });

        // Agency Management (Internal)
        Route::prefix('agency')->name('agency.')->middleware('role:agency')->group(function () {
            Route::get('/', [ManagementController::class, 'agencyDashboard'])->name('dashboard');
            Route::get('/list', [ManagementController::class, 'manageAgencies'])->name('list');
            
            Route::get('/verification', [ManagementController::class, 'agencyVerification'])->name('verification');
            
            Route::get('/custom-verification', [ManagementController::class, 'agencyCustomVerification'])->name('custom-verification');
            Route::post('/custom-verification', [ManagementController::class, 'updateCustomVerification'])->name('custom-verification.update');
            
            Route::get('/banned', [ManagementController::class, 'agencyBanned'])->name('banned');
            
            Route::get('/countries', [ManagementController::class, 'agencyCountries'])->name('countries');
            Route::post('/countries', [ManagementController::class, 'storeCountry'])->name('countries.store');
            Route::delete('/countries/{id}', [ManagementController::class, 'destroyCountry'])->name('countries.destroy');
            
            Route::get('/pricing', [ManagementController::class, 'agencyPricing'])->name('pricing');
            Route::post('/pricing', [ManagementController::class, 'updateAgencyPricing'])->name('pricing.update');
            
            Route::get('/requirements', [ManagementController::class, 'agencyRequirements'])->name('requirements');
            Route::post('/requirements', [ManagementController::class, 'updateAgencyRequirements'])->name('requirements.update');
        });

        // Training Management (Internal)
        Route::prefix('training')->name('training.')->middleware('role:training')->group(function () {
            Route::get('/', [ManagementController::class, 'trainingDashboard'])->name('dashboard');
            Route::get('/users', [ManagementController::class, 'trainingUsers'])->name('users'); // New
            Route::get('/list', [ManagementController::class, 'manageTrainings'])->name('list');
            Route::get('/list/{id}/edit', [ManagementController::class, 'editTrainingCenter'])->name('edit');
            Route::put('/list/{id}', [ManagementController::class, 'updateTrainingCenter'])->name('update');
            Route::get('/verification', [ManagementController::class, 'trainingVerification'])->name('verification');
            Route::get('/curriculum', [ManagementController::class, 'trainingCurriculum'])->name('curriculum');
            
            // New Sub-role routes for Training Manager
            Route::get('/valuta', [ManagementController::class, 'trainingValuta'])->name('valuta');
            Route::get('/admin', [ManagementController::class, 'trainingAdmin'])->name('admin');
            Route::get('/sosmed', [ManagementController::class, 'trainingSosmed'])->name('sosmed');
            Route::get('/digital-marketing', [ManagementController::class, 'trainingDigitalMarketing'])->name('digital-marketing');
            Route::get('/it', [ManagementController::class, 'trainingIT'])->name('it');
            Route::get('/logistik', [ManagementController::class, 'trainingLogistik'])->name('logistik');
        });

        // Resources
        Route::resource('success-stories', SuccessStoryController::class)->middleware('role:admin,sales,agency');
        Route::resource('articles', ArticleController::class)->middleware('role:admin,sales,agency');
    });

    // Mitra Routes
    Route::prefix('mitra')->name('mitra.')->middleware('role:mitra,agency_partner,training_partner,sales_partner')->group(function () {
        Route::get('/dashboard', [HomeController::class, 'mitraDashboard'])->name('dashboard');
        Route::get('/profile', [ProfileController::class, 'mitraProfile'])->name('profile');
        Route::post('/profile', [ProfileController::class, 'updateMitraProfile'])->name('profile.update');
        Route::get('/documents', [PartnerController::class, 'trainingDocuments'])->name('documents');
    });
    
    // Candidate Routes
    Route::middleware('role:candidate')->prefix('candidate')->name('candidate.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Candidate\CandidateController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [\App\Http\Controllers\Candidate\CandidateController::class, 'profile'])->name('profile');
        Route::post('/profile', [\App\Http\Controllers\Candidate\CandidateController::class, 'updateProfile'])->name('profile.update');
        Route::get('/jobs', [\App\Http\Controllers\Candidate\CandidateController::class, 'jobs'])->name('jobs');
        Route::get('/independent-jobs', [\App\Http\Controllers\Candidate\CandidateController::class, 'independentJobs'])->name('independent-jobs');
        Route::get('/trainings', [\App\Http\Controllers\Candidate\CandidateController::class, 'trainings'])->name('trainings');
        Route::get('/documents', [\App\Http\Controllers\Candidate\CandidateController::class, 'documents'])->name('documents');
        Route::get('/applications', [\App\Http\Controllers\Candidate\CandidateController::class, 'applications'])->name('applications');
    });

    // Candidate Specific Routes (Legacy - redirect or keep for now)
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
});

// Public Resource Routes
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/select-country', [JobController::class, 'selectCountry'])->name('jobs.select-country');
Route::get('/jobs/country/{country}', [JobController::class, 'index'])->name('jobs.country');
Route::get('/jobs/independent', [JobController::class, 'independent'])->name('jobs.independent.index');
Route::post('/jobs/{job}/apply', [JobController::class, 'apply'])->name('jobs.apply')->middleware('auth');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

Route::get('/trainings', [TrainingController::class, 'index'])->name('trainings.index');
Route::get('/trainings/{training}', [TrainingController::class, 'show'])->name('trainings.show');
Route::post('/trainings/{training}/enroll', [TrainingController::class, 'enroll'])->name('trainings.enroll')->middleware('auth');

Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
Route::get('/currency-exchanges', function() { return view('currency-exchange'); })->name('currency-exchanges.index');
Route::get('/seminars', function() { return view('seminar-info'); })->name('seminars.index');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/kisah-sukses', [HomeController::class, 'successStories'])->name('success-stories.index');

// Static Pages Routes
Route::view('/document-processing', 'document-processing')->name('document-processing');
Route::view('/job-bidder', 'job-bidder')->name('job-bidder');
Route::view('/sales', 'sales')->name('sales');
Route::view('/other', 'other')->name('other');
Route::view('/currency-exchange', 'currency-exchange')->name('currency-exchange');
Route::view('/seminar-info', 'seminar-info')->name('seminar-info');

// Registration Routes (Custom overrides or additions to auth.php)
Route::middleware('guest')->group(function () {
    Route::get('/register/user', [RegisterController::class, 'showUserRegistrationForm'])->name('register.user');
    Route::post('/register/user', [RegisterController::class, 'registerUser']);
    Route::get('/register/mitra', [RegisterController::class, 'showMitraRegistrationForm'])->name('register.mitra');
    Route::post('/register/mitra', [RegisterController::class, 'registerMitra']);
});

