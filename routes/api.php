<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ApplicationAwardController;
use App\Http\Controllers\CostCategoryController;
use App\Http\Controllers\ScholarshipBudgetController;
use App\Http\Controllers\DisbursementController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ReviewLogController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Authentication routes
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);

// Public scholarship routes
Route::get('/scholarships', [ScholarshipController::class, 'index']);
Route::get('/scholarships/{scholarship}', [ScholarshipController::class, 'show']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // User profile routes
    Route::get('/profile', [App\Http\Controllers\AuthController::class, 'profile']);
    Route::put('/profile', [UserController::class, 'updateProfile']);
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout']);

    // Application routes
    Route::get('/applications', [ApplicationController::class, 'index']);
    Route::post('/applications', [ApplicationController::class, 'store']);
    Route::get('/applications/{application}', [ApplicationController::class, 'show']);
    Route::put('/applications/{application}', [ApplicationController::class, 'update']);
    
    // Student-specific routes
    Route::get('/my-applications', [ApplicationController::class, 'myApplications']);
    Route::get('/my-awards', [ApplicationAwardController::class, 'myAwards']);
    Route::get('/awards/{award}/disbursements', [DisbursementController::class, 'awardDisbursements']);
    Route::get('/disbursements/{disbursement}', [DisbursementController::class, 'show']);
    
    // Document routes
    Route::post('/applications/{application}/documents', [DocumentController::class, 'store']);
    Route::get('/applications/{application}/documents', [ApplicationController::class, 'index']);
    
    // Receipt routes (students can upload)
    Route::post('/disbursements/{disbursement}/receipts', [ReceiptController::class, 'store']);
    
    // Review logs (students can view their own)
    Route::get('/applications/{application}/logs', [ReviewLogController::class, 'applicationLogs']);

    // Admin only routes
    Route::middleware('admin')->group(function () {
        // Scholarship management
        Route::post('/scholarships', [ScholarshipController::class, 'store']);
        Route::put('/scholarships/{scholarship}', [ScholarshipController::class, 'update']);
        Route::delete('/scholarships/{scholarship}', [ScholarshipController::class, 'destroy']);

        // Application management
        Route::delete('/applications/{application}', [ApplicationController::class, 'destroy']);
        Route::get('/admin/applications', [ApplicationController::class, 'adminIndex']);
        Route::get('/admin/applications/{application}', [ApplicationController::class, 'adminShow']);
        Route::post('/admin/applications/{application}/review', [ApplicationController::class, 'review']);
        Route::post('/admin/applications/{application}/award', [ApplicationAwardController::class, 'createAward']);

        // User management
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::get('/users/{user}', [UserController::class, 'show']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);

        // Cost category management
        Route::post('/admin/cost-categories', [CostCategoryController::class, 'store']);
        Route::get('/admin/cost-categories', [CostCategoryController::class, 'index']);

        // Budget management
        Route::post('/admin/scholarships/{scholarship}/budgets', [ScholarshipBudgetController::class, 'store']);
        Route::get('/admin/scholarships/{scholarship}/budgets', [ScholarshipBudgetController::class, 'index']);

        // Disbursement management
        Route::post('/admin/awards/{award}/schedules', [DisbursementController::class, 'createSchedule']);
        Route::post('/admin/disbursements/{disbursement}/pay', [DisbursementController::class, 'markAsPaid']);
        Route::get('/admin/disbursements', [DisbursementController::class, 'adminIndex']);

        // Receipt verification
        Route::post('/admin/receipts/{receipt}/verify', [ReceiptController::class, 'verify']);

        // Reports
        Route::get('/admin/reports/scholarships/{scholarship}', [ReportController::class, 'scholarshipReport']);
        Route::get('/admin/reports/awards/{award}', [ReportController::class, 'awardReport']);
    });
}); 