<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CVController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\InternshipController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| Protected Routes (require authentication)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // ==================== SKILLS ====================
    Route::get('/skills', function() { 
        return \App\Models\Skill::all(); 
    });

    // ==================== STUDENT PROFILE & CV ====================
    Route::get('/profile/me', [CVController::class, 'show']);
    Route::post('/profile/update', [CVController::class, 'store']);
    
    // ==================== INTERNSHIP OFFERS ====================
    Route::get('/all-offers', [InternshipController::class, 'index']);

    // ==================== STUDENT APPLICATIONS ====================
    Route::get('/student/applications', [ApplicationController::class, 'index']);
    Route::post('/applications/apply', [ApplicationController::class, 'store']);
    Route::get('/student/download-convention/{applicationId}', [ApplicationController::class, 'downloadConvention']);

    // ==================== COMPANY SECTION ====================
    Route::prefix('company')->group(function () {
        Route::get('/profile', [CompanyController::class, 'getProfile']); 
        Route::post('/profile', [CompanyController::class, 'updateProfile']);
        Route::get('/stats', [CompanyController::class, 'getStats']);
        Route::get('/applicants', [CompanyController::class, 'getApplicants']);
        Route::get('/offers', [CompanyController::class, 'myOffers']);
        Route::post('/offers', [CompanyController::class, 'storeOffer']);
        Route::put('/offers/{id}', [CompanyController::class, 'updateOffer']);
        Route::delete('/offers/{id}', [CompanyController::class, 'deleteOffer']);
        
        // Update application status by company
        Route::post('/applications/{id}/status', [CompanyController::class, 'updateApplicationStatus']);
    });

    // ==================== ADMIN SECTION ====================
    Route::prefix('admin')->group(function () {
        Route::get('/stats', [AdminController::class, 'getStats']);
        Route::get('/pending-placements', [AdminController::class, 'getPendingPlacements']);
        Route::post('/validate-and-generate/{applicationId}', [AdminController::class, 'validateAndGenerate']);
        Route::get('/download-convention/{internshipId}', [AdminController::class, 'downloadConvention']);
        Route::get('/validated-internships', [AdminController::class, 'getValidatedInternships']);
        
        // Rejection routes
        Route::post('/reject-application/{applicationId}', [AdminController::class, 'rejectApplication']);
        Route::get('/rejected-applications', [AdminController::class, 'getRejectedApplications']);
    });
});