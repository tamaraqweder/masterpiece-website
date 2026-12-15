<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TimeSlotController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\StaffRequestController;
use App\Http\Controllers\Admin\TicketTypeController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\RewardController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CampaignLinkController;
use App\Http\Controllers\Visitor\HomeController as VisitorHomeController;
use App\Http\Controllers\Visitor\BookingController as VisitorBookingController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\Visitor\MyBookingController;
use App\Http\Controllers\Visitor\PassportController;
use App\Http\Controllers\Visitor\ChallengeController;
use App\Http\Controllers\Visitor\MyRewardController;

use App\Http\Controllers\Visitor\MyReviewController;
use App\Http\Controllers\Visitor\NotificationController;
use App\Http\Controllers\Visitor\ProfileController as VisitorProfileController;
use App\Http\Controllers\Staff\QRScannerController;

use App\Http\Controllers\Staff\QueueController;
use App\Http\Controllers\Staff\BookingController as StaffBookingController;
use App\Http\Controllers\Staff\RewardController as StaffRewardController;
use App\Http\Controllers\Staff\ProfileController as StaffProfileController;

// AI Chatbot

Route::post('/chatbot/chat', [ChatbotController::class, 'chat'])
    ->middleware('throttle:10,1')
    ->name('chatbot.chat');

// Landing Page

Route::get('/museum', [LandingController::class, 'index'])
    ->name('landing');

Route::get('/', function () {

    if (auth()->check()) {

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (auth()->user()->role === 'visitor') {
            return redirect()->route('visitor.home');
        }

        if (auth()->user()->role === 'staff') {
            return redirect()->route('staff.dashboard');
        }
    }

    return redirect()->route('landing');
});


// Admin Authentication

Route::middleware('guest')->group(function () {

    Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
        ->name('admin.login');

    Route::post('/admin/login', [AdminAuthController::class, 'login'])
        ->name('admin.login.submit');
});

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware(['auth', 'admin'])
    ->name('admin.logout');


// Visitor and Staff Authentication

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// Admin Routes

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // Users

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/{id}', [UserController::class, 'show'])
            ->name('users.show');

        Route::delete('/users/{id}', [UserController::class, 'destroy'])
            ->name('users.destroy');


        // Staff Requests

        Route::get('/staff-requests', [StaffRequestController::class, 'index'])
            ->name('staff.index');

        Route::get('/staff-requests/{id}', [StaffRequestController::class, 'show'])
            ->name('staff.show');

        Route::patch('/staff-requests/{id}/approve', [StaffRequestController::class, 'approve'])
            ->name('staff.approve');

        Route::patch('/staff-requests/{id}/reject', [StaffRequestController::class, 'reject'])
            ->name('staff.reject');


        // Ticket Types

        Route::get('/ticket-types', [TicketTypeController::class, 'index'])
            ->name('ticket-types.index');

        Route::get('/ticket-types/{id}', [TicketTypeController::class, 'show'])
            ->name('ticket-types.show');

        Route::post('/ticket-types', [TicketTypeController::class, 'store'])
            ->name('ticket-types.store');

        Route::put('/ticket-types/{id}', [TicketTypeController::class, 'update'])
            ->name('ticket-types.update');

        Route::patch('/ticket-types/{id}/status', [TicketTypeController::class, 'toggleStatus'])
            ->name('ticket-types.status');

        Route::delete('/ticket-types/{id}', [TicketTypeController::class, 'destroy'])
            ->name('ticket-types.destroy');


        // Time Slots

        Route::get('/time-slots', [TimeSlotController::class, 'index'])
            ->name('time-slots.index');

        Route::post('/time-slots', [TimeSlotController::class, 'store'])
            ->name('time-slots.store');

        Route::post('/time-slots/generate', [TimeSlotController::class, 'generate'])
            ->name('time-slots.generate');

        Route::put('/time-slots/{id}', [TimeSlotController::class, 'update'])
            ->name('time-slots.update');

        Route::delete('/time-slots/{id}', [TimeSlotController::class, 'destroy'])
            ->name('time-slots.destroy');


        // Bookings

        Route::get('/bookings', [BookingController::class, 'index'])
            ->name('bookings.index');

        Route::get('/bookings/{id}', [BookingController::class, 'show'])
            ->name('bookings.show');

        Route::patch('/bookings/{id}/cancel', [BookingController::class, 'cancel'])
            ->name('bookings.cancel');


        // Payments

        Route::get('/payments', [PaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/payments/{id}', [PaymentController::class, 'show'])
            ->name('payments.show');


        // Reviews

        Route::get('/reviews', [ReviewController::class, 'index'])
            ->name('reviews.index');

        Route::patch('/reviews/{id}/approve', [ReviewController::class, 'approve'])
            ->name('reviews.approve');

        Route::patch('/reviews/{id}/reject', [ReviewController::class, 'reject'])
            ->name('reviews.reject');


            Route::get('/reviews/{id}', [ReviewController::class, 'show'])
    ->name('reviews.show');

        // Rewards

        Route::get('/rewards', [RewardController::class, 'index'])
            ->name('rewards.index');

        Route::get('/rewards/{id}', [RewardController::class, 'show'])
            ->name('rewards.show');

        Route::post('/rewards', [RewardController::class, 'store'])
            ->name('rewards.store');

        Route::put('/rewards/{id}', [RewardController::class, 'update'])
            ->name('rewards.update');

        Route::patch('/rewards/{id}/status', [RewardController::class, 'changeStatus'])
            ->name('rewards.status');

        Route::delete('/rewards/{id}', [RewardController::class, 'destroy'])
            ->name('rewards.destroy');


        // AI Campaign Studio

        Route::get('/campaigns', [CampaignController::class, 'index'])
            ->name('campaigns.index');

        Route::post('/campaigns', [CampaignController::class, 'store'])
            ->name('campaigns.store');

        Route::get('/campaigns/{id}', [CampaignController::class, 'show'])
            ->name('campaigns.show');

        Route::put('/campaigns/{id}', [CampaignController::class, 'update'])
            ->name('campaigns.update');

        Route::delete('/campaigns/{id}', [CampaignController::class, 'destroy'])
            ->name('campaigns.destroy');

        Route::post('/campaigns/{id}/generate-caption', [CampaignController::class, 'generateCaption'])
            ->name('campaigns.caption');

        Route::post('/campaigns/{id}/generate-poster', [CampaignController::class, 'generatePoster'])
            ->name('campaigns.poster');

        Route::post('/campaigns/{id}/generate-plan', [CampaignController::class, 'generatePlan'])
            ->name('campaigns.plan');

        Route::patch('/campaigns/{id}/generations/{generationId}/approve', [CampaignController::class, 'approveGeneration'])
            ->name('campaigns.approve');

        Route::patch('/campaigns/{id}/status', [CampaignController::class, 'changeStatus'])
            ->name('campaigns.status');

        Route::patch('/campaigns/{id}/publish', [CampaignController::class, 'publish'])
            ->name('campaigns.publish');

        Route::patch('/campaigns/{id}/unpublish', [CampaignController::class, 'unpublish'])
            ->name('campaigns.unpublish');


        // Profile

        Route::get('/profile', [ProfileController::class, 'index'])
            ->name('profile.index');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])
            ->name('profile.password');

    });


// Visitor Routes

Route::middleware(['auth', 'visitor', 'locale'])
    ->prefix('visitor')
    ->name('visitor.')
    ->group(function () {

        // Home

        Route::get('/home', [VisitorHomeController::class, 'index'])
            ->name('home');


        // Book a Visit

        Route::get('/booking', [VisitorBookingController::class, 'index'])
            ->name('booking.index');

        Route::post('/booking/summary', [VisitorBookingController::class, 'summary'])
            ->name('booking.summary');

        Route::post('/booking', [VisitorBookingController::class, 'store'])
            ->name('booking.store');

        Route::get('/booking/{id}/checkout', [VisitorBookingController::class, 'checkout'])
            ->name('booking.checkout');

        Route::post('/booking/{id}/pay', [VisitorBookingController::class, 'pay'])
            ->name('booking.pay');

        Route::get('/booking/{id}/success', [VisitorBookingController::class, 'success'])
            ->name('booking.success');

        Route::get('/booking/{id}/qr-code', [VisitorBookingController::class, 'generateQrCode'])
            ->name('booking.qr-code');


        // My Bookings

        Route::get('/my-bookings', [MyBookingController::class, 'index'])
            ->name('my-bookings.index');

        Route::get('/my-bookings/{id}', [MyBookingController::class, 'show'])
            ->name('my-bookings.show');

        Route::patch('/my-bookings/{id}/cancel', [MyBookingController::class, 'cancel'])
            ->name('my-bookings.cancel');


        // Adventure Passport

        Route::get('/passports', [PassportController::class, 'index'])
            ->name('passports.index');

        Route::post('/passports', [PassportController::class, 'store'])
            ->name('passports.store');

        Route::get('/passports/{id}', [PassportController::class, 'show'])
            ->name('passports.show');

        Route::put('/passports/{id}', [PassportController::class, 'update'])
            ->name('passports.update');

        Route::delete('/passports/{id}', [PassportController::class, 'destroy'])
            ->name('passports.destroy');


        // AI Challenges

        Route::post('/passports/{id}/challenges', [ChallengeController::class, 'generate'])
            ->name('challenges.generate');

        Route::post('/passports/{id}/challenges/{challengeId}/answer', [ChallengeController::class, 'answer'])
            ->name('challenges.answer');


        // My Rewards

        Route::get('/rewards', [MyRewardController::class, 'index'])
            ->name('rewards.index');

            // My Reviews

Route::get('/reviews', [MyReviewController::class, 'index'])
    ->name('reviews.index');

Route::post('/reviews', [MyReviewController::class, 'store'])
    ->name('reviews.store');

    // Notifications

Route::get('/notifications', [NotificationController::class, 'index'])
    ->name('notifications.index');

Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
    ->name('notifications.readAll');

Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
    ->name('notifications.read');
    // Visitor Profile

Route::get('/profile', [VisitorProfileController::class, 'index'])
    ->name('profile.index');

Route::put('/profile', [VisitorProfileController::class, 'update'])
    ->name('profile.update');

Route::put('/profile/password', [VisitorProfileController::class, 'updatePassword'])
    ->name('profile.password');

    });


// Staff Routes

Route::middleware(['auth', 'staff', 'locale'])    ->prefix('staff')
    ->name('staff.')
    ->group(function () {

        // Dashboard

        Route::get('/dashboard', [StaffDashboardController::class, 'index'])
            ->name('dashboard');

            Route::get('/scanner', [QRScannerController::class, 'index'])
    ->name('scanner.index');


    Route::post('/scanner/verify', [QRScannerController::class, 'verify'])
    ->name('scanner.verify');
    Route::patch('/scanner/{id}/check-in',
    [QRScannerController::class, 'checkIn'])
    ->name('scanner.checkIn');

    Route::get('/queue', [QueueController::class, 'index'])
    ->name('queue.index');

    Route::patch('/queue/{id}/allow-entry',
    [QueueController::class, 'allowEntry'])
    ->name('queue.allowEntry');

    Route::patch('/queue/{id}/complete-visit',
    [QueueController::class, 'completeVisit'])
    ->name('queue.completeVisit');

    Route::get('/bookings', [StaffBookingController::class, 'index'])
    ->name('bookings.index');

    Route::get('/bookings/{id}', [StaffBookingController::class, 'show'])
    ->name('bookings.show');

    Route::get('/rewards', [StaffRewardController::class, 'index'])
    ->name('rewards.index');

Route::get('/rewards/search', [StaffRewardController::class, 'search'])
    ->name('rewards.search');

    Route::patch('/rewards/{id}/receive', [StaffRewardController::class, 'markAsReceived'])
        ->name('rewards.receive');


        Route::get('/profile', [StaffProfileController::class, 'index'])
    ->name('profile.index');

Route::put('/profile', [StaffProfileController::class, 'update'])
    ->name('profile.update');

Route::put('/profile/password', [StaffProfileController::class, 'updatePassword'])
    ->name('profile.password');

    });




// Public Campaign Link

Route::get('/campaign/{code}', [CampaignLinkController::class, 'show'])
    ->name('campaign.public');


// Stripe Webhook

Route::post('/stripe/webhook', [StripeWebhookController::class, 'webhook'])
    ->name('stripe.webhook');