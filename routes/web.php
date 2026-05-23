<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\ReceiverController;
use Illuminate\Support\Facades\Route;

// ── Public Routes ─────────────────────────────────────

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');

// Emergency Routes (Guest Login handled in controller)
Route::get('/emergency', [BloodRequestController::class, 'emergency'])->name('emergency');
Route::post('/emergency', [BloodRequestController::class, 'submitEmergency'])->name('emergency.submit');

// ── Auth Routes ───────────────────────────────────────

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── Authenticated Routes ──────────────────────────────

Route::middleware('auth')->group(function () {

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');

    // Ratings
    Route::post('/ratings', [RatingController::class, 'store'])->name('ratings.store');


    // ── Donor Routes ──────────────────────────────────

    Route::prefix('donor')->name('donor.')->middleware('role:donor')->group(function () {
        Route::get('/dashboard', [DonorController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [DonorController::class, 'profile'])->name('profile');
        Route::post('/profile', [DonorController::class, 'updateProfile'])->name('profile.update');
        Route::post('/toggle-availability', [DonorController::class, 'toggleAvailability'])->name('toggleAvailability');
        
        // Health Questionnaire
        Route::get('/questionnaire', [DonorController::class, 'showQuestionnaire'])->name('questionnaire');
        Route::post('/questionnaire', [DonorController::class, 'submitQuestionnaire'])->name('questionnaire.submit');

        // Appointments & Donations
        Route::get('/appointments', [DonorController::class, 'appointments'])->name('appointments');
        Route::post('/appointments', [DonorController::class, 'bookAppointment'])->name('appointments.book');
        Route::post('/appointments/{appointment}/cancel', [DonorController::class, 'cancelAppointment'])->name('appointments.cancel');
        Route::get('/donations', [DonorController::class, 'donationHistory'])->name('donations');
        Route::get('/requests', [DonorController::class, 'requests'])->name('requests');
        
        // Campaigns
        Route::get('/campaigns', [DonorController::class, 'campaigns'])->name('campaigns');
        Route::post('/campaigns/{campaign}/join', [DonorController::class, 'joinCampaign'])->name('campaigns.join');
    });

    // ── Receiver Routes ───────────────────────────────

    Route::prefix('receiver')->name('receiver.')->middleware('role:receiver')->group(function () {
        Route::get('/dashboard', [ReceiverController::class, 'dashboard'])->name('dashboard');
        Route::get('/requests', [BloodRequestController::class, 'index'])->name('requests');
        Route::get('/requests/create', [BloodRequestController::class, 'create'])->name('requests.create');
        Route::post('/requests', [BloodRequestController::class, 'store'])->name('requests.store');
        Route::get('/requests/{bloodRequest}', [BloodRequestController::class, 'show'])->name('requests.show');
        Route::post('/requests/{bloodRequest}/cancel', [BloodRequestController::class, 'cancel'])->name('requests.cancel');
    });

    // ── Hospital Routes ───────────────────────────────

    Route::prefix('hospital')->name('hospital.')->middleware('role:hospital')->group(function () {
        Route::get('/dashboard', [HospitalController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [HospitalController::class, 'profile'])->name('profile');
        Route::post('/profile', [HospitalController::class, 'updateProfile'])->name('profile.update');
        Route::get('/inventory', [HospitalController::class, 'inventory'])->name('inventory');
        Route::post('/inventory', [HospitalController::class, 'updateInventory'])->name('inventory.update');
        Route::get('/requests', [HospitalController::class, 'requests'])->name('requests');
        Route::get('/appointments', [HospitalController::class, 'appointments'])->name('appointments');
        Route::post('/appointments/{appointment}/confirm', [HospitalController::class, 'confirmAppointment'])->name('appointments.confirm');
        Route::post('/appointments/{appointment}/complete', [HospitalController::class, 'completeAppointment'])->name('appointments.complete');
        Route::get('/donations', [HospitalController::class, 'donations'])->name('donations');
        
        // Campaigns
        Route::get('/campaigns', [HospitalController::class, 'campaigns'])->name('campaigns');
        Route::get('/campaigns/create', [HospitalController::class, 'createCampaign'])->name('campaigns.create');
        Route::post('/campaigns', [HospitalController::class, 'storeCampaign'])->name('campaigns.store');
    });

    // ── Admin Routes ──────────────────────────────────

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');
        Route::get('/requests', [AdminController::class, 'requests'])->name('requests');
        Route::post('/requests/{bloodRequest}/status', [AdminController::class, 'updateRequestStatus'])->name('requests.updateStatus');
        Route::get('/donations', [AdminController::class, 'donations'])->name('donations');
        Route::get('/leaderboard', [AdminController::class, 'leaderboard'])->name('leaderboard');

        // Campaigns (Blood Drives)
        Route::get('/campaigns', [AdminController::class, 'campaigns'])->name('campaigns');
        Route::get('/campaigns/create', [AdminController::class, 'createCampaign'])->name('campaigns.create');
        Route::post('/campaigns', [AdminController::class, 'storeCampaign'])->name('campaigns.store');
    });
});
