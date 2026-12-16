<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\Admin\AssignmentQuestionController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\OnboardingTaskController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\JobApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\LoanApplicationController;
use App\Http\Controllers\Admin\SettingController;

// Frontend
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/enquiry', [EnquiryController::class, 'store'])->name('enquiry.store');
Route::get('/careers', [CareerController::class, 'index'])->name('careers');
Route::get('/assignment/{token}', [AssignmentController::class, 'show'])->name('assignment.show');
Route::post('/assignment/{token}', [AssignmentController::class, 'submit'])->name('assignment.submit');
Route::get('/onboarding/{token}', [OnboardingController::class, 'show'])->name('onboarding.show');
Route::post('/onboarding/{token}', [OnboardingController::class, 'submit'])->name('onboarding.submit');
Route::get('/careers/apply/{job}', [JobApplicationController::class, 'create'])->name('careers.apply');
Route::post('/careers/apply/{job}', [JobApplicationController::class, 'store'])->name('careers.apply.store');
// User Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile Routes
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:super-admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Loans
        Route::resource('loans', LoanController::class);
        Route::resource('assignment-questions', AssignmentQuestionController::class)
        ->parameters(['assignment-questions' => 'assignmentQuestion']);
        Route::resource('onboarding-tasks', OnboardingTaskController::class)
        ->parameters(['onboarding-tasks' => 'onboardingTask']);
        Route::post('applications/{application}/send-assignment', [AdminApplicationController::class, 'sendAssignment'])
        ->name('applications.send-assignment');
Route::post('applications/{application}/hire', [AdminApplicationController::class, 'hire'])
    ->name('applications.hire');
Route::get('applications/{application}/onboarding', [AdminApplicationController::class, 'viewOnboarding'])
    ->name('applications.view-onboarding');
Route::post('applications/{application}/reject', [AdminApplicationController::class, 'reject'])
    ->name('applications.reject');
        Route::get('applications/{application}/assignment', [AdminApplicationController::class, 'viewAssignment'])
        ->name('applications.view-assignment');

        // Properties
        Route::resource('properties', PropertyController::class);

        // Lending Partners
        Route::resource('partners', PartnerController::class);

        // Jobs
        Route::resource('jobs', JobController::class);

        // Job Applications  as AdminApplicationController
        Route::resource('applications', AdminApplicationController::class)
            ->only(['index', 'show', 'update', 'destroy']);

        // Branches
        Route::resource('branches', BranchController::class);

        // FAQs
        Route::resource('faqs', FaqController::class);

        // Enquiries
        Route::resource('enquiries', AdminEnquiryController::class)
            ->only(['index', 'show', 'update', 'destroy']);

        // Loan Applications
        Route::resource('loan-applications', LoanApplicationController::class)
            ->only(['index', 'show', 'update', 'destroy']);

        // Settings
        Route::get('/settings', [SettingController::class, 'index'])
            ->name('settings.index');

        Route::post('/settings', [SettingController::class, 'update'])
            ->name('settings.update');
    });

require __DIR__.'/auth.php';
