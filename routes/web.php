<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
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
use App\Http\Controllers\Admin\AdminTrainingPartnerController;
use App\Http\Controllers\Admin\AdminSalesPartnerController;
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
Route::get('/partners', function () {
    return view('applications.partner');
})->name('partners');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Additional Profile/Auth Routes not in auth.php
    Route::get('/password/change', [PasswordController::class, 'edit'])->name('password.change');
    Route::post('/password/change', [PasswordController::class, 'update'])->name('password.update');
    
    // --- PARTNER ROUTES (Mitra) ---
    
    // Common Mitra Routes
    Route::post('/mitra/claim-referral', [PartnerController::class, 'claimReferral'])->name('mitra.claim-referral');
    Route::post('/mitra/claim-fee', [PartnerController::class, 'claimFee'])->name('mitra.claim-fee');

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
        
        // New Features
        // Fees
        Route::get('/fees', [PartnerController::class, 'agencyFees'])->name('fees.index');
        Route::post('/fees', [PartnerController::class, 'agencyFeesStore'])->name('fees.store');
        Route::delete('/fees/{id}', [PartnerController::class, 'agencyFeesDestroy'])->name('fees.destroy');

        // Countries
        Route::get('/countries', [PartnerController::class, 'agencyCountries'])->name('countries.index');

        // Jobs
        Route::get('/jobs', [PartnerController::class, 'agencyJobs'])->name('jobs.index');
        Route::get('/jobs/create', [PartnerController::class, 'agencyJobsCreate'])->name('jobs.create');
        Route::post('/jobs', [PartnerController::class, 'agencyJobsStore'])->name('jobs.store');
        
        // Candidate Actions
        Route::put('/candidates/{id}/status', [PartnerController::class, 'agencyCandidateUpdateStatus'])->name('candidates.update-status');
        Route::post('/candidates/{id}/interview', [PartnerController::class, 'agencyCandidateScheduleInterview'])->name('candidates.schedule-interview');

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
        Route::get('/partners', [PartnerController::class, 'salesPartners'])->name('partners.index');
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
        Route::get('/programs/{id}/edit', [PartnerController::class, 'trainingProgramEdit'])->name('programs.edit');
        Route::put('/programs/{id}', [PartnerController::class, 'trainingProgramUpdate'])->name('programs.update');
        Route::delete('/programs/{id}', [PartnerController::class, 'trainingProgramDestroy'])->name('programs.destroy');
        Route::get('/candidates', [PartnerController::class, 'trainingCandidates'])->name('candidates.index');
        Route::put('/candidates/{id}', [PartnerController::class, 'updateCandidateEnrollment'])->name('candidates.update');
        Route::delete('/candidates/{id}', [PartnerController::class, 'destroyCandidateEnrollment'])->name('candidates.destroy');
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
            
            // New Partner Routes
            Route::resource('training-partners', \App\Http\Controllers\Admin\AdminTrainingPartnerController::class);
            Route::resource('sales-partners', \App\Http\Controllers\Admin\AdminSalesPartnerController::class);
            Route::resource('agency-partners', \App\Http\Controllers\Admin\AdminAgencyPartnerController::class);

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
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); // Explicit admin dashboard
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
            Route::get('/', [\App\Http\Controllers\Admin\AdminFinanceController::class, 'index'])->name('index'); // Unified Dashboard
            Route::post('/settings', [\App\Http\Controllers\Admin\AdminFinanceController::class, 'updateSettings'])->name('settings.update');
            
            // Legacy/Individual routes mapped to report (detailed view)
            Route::get('/revenue', [\App\Http\Controllers\Admin\AdminFinanceController::class, 'report'])->name('revenue');
            Route::get('/profit', [\App\Http\Controllers\Admin\AdminFinanceController::class, 'report'])->name('profit');
            Route::get('/transactions', [\App\Http\Controllers\Admin\AdminFinanceController::class, 'report'])->name('transactions');
            Route::get('/cost', [\App\Http\Controllers\Admin\AdminFinanceController::class, 'report'])->name('cost');
            Route::get('/tax', [\App\Http\Controllers\Admin\AdminFinanceController::class, 'report'])->name('tax');
            Route::get('/payout', [\App\Http\Controllers\Admin\AdminFinanceController::class, 'report'])->name('payout');
            Route::get('/custom-cost', [\App\Http\Controllers\Admin\AdminFinanceController::class, 'report'])->name('custom-cost');
            Route::get('/custom-fee', [\App\Http\Controllers\Admin\AdminFinanceController::class, 'report'])->name('custom-fee');

            Route::post('/menu/add', [\App\Http\Controllers\Admin\AdminFinanceController::class, 'addMenuItem'])->name('menu.add');
            Route::post('/menu/update', [\App\Http\Controllers\Admin\AdminFinanceController::class, 'updateMenuItem'])->name('menu.update');
            Route::post('/menu/delete', [\App\Http\Controllers\Admin\AdminFinanceController::class, 'deleteMenuItem'])->name('menu.delete');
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
            Route::post('/valuta/country', [ManagementController::class, 'storeValutaCountry'])->name('valuta.country.store');
            Route::get('/valuta/transaction/{id}/{action}', [ManagementController::class, 'confirmTransaction'])->name('valuta.transaction.confirm');

            Route::get('/admin', [ManagementController::class, 'trainingAdmin'])->name('admin');
            Route::get('/sosmed', [ManagementController::class, 'trainingSosmed'])->name('sosmed');
            
            Route::get('/digital-marketing', [ManagementController::class, 'trainingDigitalMarketing'])->name('digital-marketing');
            Route::post('/dm/operator', [ManagementController::class, 'storeDmOperator'])->name('dm.operator.store');
            Route::post('/dm/account', [ManagementController::class, 'storeDmAccount'])->name('dm.account.store');
            Route::post('/dm/budget', [ManagementController::class, 'storeDmBudget'])->name('dm.budget.store');
            Route::post('/dm/sosmed', [ManagementController::class, 'storeDmSosmed'])->name('dm.sosmed.store');
            Route::post('/dm/sosmed/report', [ManagementController::class, 'storeSosmedReport'])->name('dm.sosmed.report.store');
            Route::get('/it', [ManagementController::class, 'trainingIT'])->name('it');
            Route::get('/logistik', [ManagementController::class, 'trainingLogistik'])->name('logistik');
        });

        // Resources
        Route::resource('success-stories', SuccessStoryController::class)->middleware('role:admin,sales,agency');
        Route::resource('articles', ArticleController::class)->middleware('role:admin,sales,agency');
    });

    // Mitra Routes
    Route::prefix('mitra')->name('mitra.')->middleware('role:mitra,agency_partner,training_partner,sales_partner,company_partner')->group(function () {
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
        Route::post('/skills', [\App\Http\Controllers\Candidate\CandidateController::class, 'updateSkills'])->name('skills.update');

        // Experience
        Route::get('/experience', function() { return redirect()->route('candidate.profile'); });
        Route::post('/experience', [\App\Http\Controllers\Candidate\CandidateController::class, 'storeExperience'])->name('experience.store');
        Route::put('/experience/{id}', [\App\Http\Controllers\Candidate\CandidateController::class, 'updateExperience'])->name('experience.update');
        Route::delete('/experience/{id}', [\App\Http\Controllers\Candidate\CandidateController::class, 'destroyExperience'])->name('experience.destroy');

        // Education
        Route::get('/education', function() { return redirect()->route('candidate.profile'); });
        Route::post('/education', [\App\Http\Controllers\Candidate\CandidateController::class, 'storeEducation'])->name('education.store');
        Route::put('/education/{id}', [\App\Http\Controllers\Candidate\CandidateController::class, 'updateEducation'])->name('education.update');
        Route::delete('/education/{id}', [\App\Http\Controllers\Candidate\CandidateController::class, 'destroyEducation'])->name('education.destroy');
        
        Route::get('/jobs', [\App\Http\Controllers\Candidate\CandidateController::class, 'jobs'])->name('jobs');
        Route::get('/jobs/{id}', [\App\Http\Controllers\Candidate\CandidateController::class, 'showJob'])->name('jobs.show');
        Route::get('/jobs/{id}/apply', [\App\Http\Controllers\Candidate\CandidateController::class, 'applyJob'])->name('jobs.apply');
        Route::post('/jobs/{id}/apply', [\App\Http\Controllers\Candidate\CandidateController::class, 'storeApplication'])->name('jobs.store');

        // Training Flow
        Route::post('/applications/{id}/start-training', [\App\Http\Controllers\Candidate\CandidateController::class, 'startTraining'])->name('training.start');
        Route::get('/training/{enrollment}/level', [\App\Http\Controllers\Candidate\CandidateController::class, 'trainingLevel'])->name('training.level');
        Route::post('/training/{enrollment}/pay', [\App\Http\Controllers\Candidate\CandidateController::class, 'processLevelPayment'])->name('training.pay');
        Route::get('/interview/{enrollment}', [\App\Http\Controllers\Candidate\CandidateController::class, 'startInterview'])->name('interview.start');

        Route::get('/independent-jobs', [\App\Http\Controllers\Candidate\CandidateController::class, 'independentJobs'])->name('independent-jobs');
        Route::get('/trainings', [\App\Http\Controllers\Candidate\CandidateController::class, 'trainings'])->name('trainings');
        Route::post('/trainings/{id}/buy', [\App\Http\Controllers\Candidate\CandidateController::class, 'buyTraining'])->name('trainings.buy');
        Route::post('/claim-referral', [\App\Http\Controllers\Candidate\CandidateController::class, 'claimReferral'])->name('claim.referral');
        Route::get('/upskill', [\App\Http\Controllers\Candidate\CandidateController::class, 'upskillSearch'])->name('upskill.search');
        Route::get('/documents', [\App\Http\Controllers\Candidate\CandidateController::class, 'documents'])->name('documents');
        Route::post('/documents', [\App\Http\Controllers\Candidate\CandidateController::class, 'storeDocument'])->name('documents.store');
        Route::put('/documents/{id}', [\App\Http\Controllers\Candidate\CandidateController::class, 'updateDocument'])->name('documents.update');
        Route::delete('/documents/{id}', [\App\Http\Controllers\Candidate\CandidateController::class, 'destroyDocument'])->name('documents.destroy');
        Route::get('/applications', [\App\Http\Controllers\Candidate\CandidateController::class, 'applications'])->name('applications');
    });

    // Candidate Specific Routes (Legacy - redirect or keep for now)
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
});

// Public Resource Routes
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/select-country', [JobController::class, 'selectCountry'])->name('jobs.select-country');
Route::get('/jobs/country/{country}', [JobController::class, 'index'])->name('jobs.country');

// Public Article Routes
Route::get('/articles', [ArticleController::class, 'publicIndex'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/jobs/independent', [JobController::class, 'independent'])->name('jobs.independent.index');
Route::post('/jobs/{job}/apply', [JobController::class, 'apply'])->name('jobs.apply')->middleware('auth');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

Route::get('/trainings', [TrainingController::class, 'index'])->name('trainings.index');
Route::get('/trainings/{training}', [TrainingController::class, 'show'])->name('trainings.show');
Route::post('/trainings/{training}/enroll', [TrainingController::class, 'enroll'])->name('trainings.enroll')->middleware('auth');

Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
Route::get('/currency-exchanges', function() { return view('currency-exchange'); })->name('currency-exchanges.index');
Route::get('/seminars', function() { return view('seminar-info'); })->name('seminars.index');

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
