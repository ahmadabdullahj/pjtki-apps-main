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
use App\Http\Controllers\AgencyProcessController;
use Illuminate\Support\Facades\Route;

// Auth Routes are loaded from auth.php
require __DIR__.'/auth.php';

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
    
    // Agency Partner Routes (Mitra Agensi Workflow)
    Route::middleware('role:agency_partner')->prefix('agency-partner')->name('agency.partner.')->group(function () {
        Route::get('/applications', [AgencyProcessController::class, 'index'])->name('applications.index');
        Route::get('/applications/{id}', [AgencyProcessController::class, 'show'])->name('applications.show');
        Route::post('/applications/{id}/update', [AgencyProcessController::class, 'updateStage'])->name('applications.update');
        Route::post('/offer', [AgencyProcessController::class, 'sendOffer'])->name('offer');
    });

    // Management Routes (Admin & Managers)
    Route::prefix('admin')->name('admin.')->group(function () {
        
        // Super Admin Specific Routes (Candidates, Jobs, Trainings, Agencies, Permissions - Full Access)
        Route::middleware('role:admin')->group(function () {
            Route::resource('candidates', \App\Http\Controllers\Admin\CandidateController::class);
            Route::resource('jobs', \App\Http\Controllers\Admin\JobController::class);
            Route::resource('trainings', \App\Http\Controllers\Admin\TrainingController::class);
            Route::resource('agencies', \App\Http\Controllers\Admin\AgencyController::class);
            Route::resource('permissions', \App\Http\Controllers\Admin\PermissionController::class);
            
            Route::get('/users', [\App\Http\Controllers\Admin\CandidateController::class, 'index'])->name('users.index'); // Alias
            Route::get('/dashboard', [HomeController::class, 'adminDashboard'])->name('dashboard'); // Explicit admin dashboard
        });

        // Sales Management
        Route::prefix('sales')->name('sales.')->middleware('role:sales')->group(function () {
            Route::get('/', [ManagementController::class, 'salesDashboard'])->name('dashboard');
            Route::get('/users', [ManagementController::class, 'manageSalesUsers'])->name('users');
            Route::get('/verification', [ManagementController::class, 'salesVerification'])->name('verification');
            Route::get('/banned', [ManagementController::class, 'salesBanned'])->name('banned'); // New
            Route::get('/fee', [ManagementController::class, 'salesFee'])->name('fee');
            Route::get('/requirements', [ManagementController::class, 'salesRequirements'])->name('requirements');
            Route::get('/custom-payout', [ManagementController::class, 'salesCustomPayout'])->name('custom-payout'); // New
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
            Route::get('/custom-verification', [ManagementController::class, 'agencyCustomVerification'])->name('custom-verification'); // New
            Route::get('/banned', [ManagementController::class, 'agencyBanned'])->name('banned'); // New
            Route::get('/countries', [ManagementController::class, 'agencyCountries'])->name('countries');
            Route::get('/pricing', [ManagementController::class, 'agencyPricing'])->name('pricing');
            Route::get('/requirements', [ManagementController::class, 'agencyRequirements'])->name('requirements'); // New
        });

        // Training Management (Internal)
        Route::prefix('training')->name('training.')->middleware('role:training')->group(function () {
            Route::get('/', [ManagementController::class, 'trainingDashboard'])->name('dashboard');
            Route::get('/list', [ManagementController::class, 'manageTrainings'])->name('list');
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
    Route::prefix('mitra')->name('mitra.')->middleware('role:mitra')->group(function () {
        Route::get('/dashboard', [HomeController::class, 'mitraDashboard'])->name('dashboard');
        Route::get('/profile', [ProfileController::class, 'mitraProfile'])->name('profile');
    });
    
    // Candidate Specific Routes
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
});

// Public Resource Routes
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/select-country', [JobController::class, 'selectCountry'])->name('jobs.select-country');
Route::get('/jobs/independent', [JobController::class, 'independent'])->name('jobs.independent.index');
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

