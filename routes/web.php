<?php

use App\Http\Controllers\Admin\AgencyController as AdminAgencyController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\PropertyController as AdminPropertyController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AgencyPublicController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Dashboard\AgencyController;
use App\Http\Controllers\Dashboard\ConversationController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\FavoriteController;
use App\Http\Controllers\Dashboard\InquiryController;
use App\Http\Controllers\Dashboard\NotificationController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\PropertyController;
use App\Http\Controllers\Dashboard\SavedSearchController;
use App\Http\Controllers\Dashboard\SubscriptionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\PropertyBrowseController;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/language/{locale}', function (Request $request, string $locale) {
    abort_unless(in_array($locale, SetLocale::SUPPORTED, true), 404);

    $request->session()->put('locale', $locale);
    app()->setLocale($locale);

    return redirect()->back(fallback: route('home'));
})->name('locale.switch');

Route::get('/properties', [PropertyBrowseController::class, 'index'])->name('properties.index');
Route::get('/properties/{property}', [PropertyBrowseController::class, 'show'])->name('properties.show');
Route::post('/properties/{property}/inquire', [PropertyBrowseController::class, 'inquire'])->name('properties.inquiries.store');

Route::get('/agencies', [AgencyPublicController::class, 'index'])->name('agencies.index');
Route::get('/agencies/{agency}', [AgencyPublicController::class, 'show'])->name('agencies.show');

Route::get('/pricing', PricingController::class)->name('pricing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

Route::middleware(['auth', 'verified'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', DashboardController::class)->name('index');

    Route::get('favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('favorites/{property}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    Route::get('searches', [SavedSearchController::class, 'index'])->name('searches.index');
    Route::post('searches', [SavedSearchController::class, 'store'])->name('searches.store');
    Route::delete('searches/{savedSearch}', [SavedSearchController::class, 'destroy'])->name('searches.destroy');

    Route::get('messages', [ConversationController::class, 'index'])->name('conversations.index');
    Route::get('messages/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');
    Route::post('messages/{conversation}', [ConversationController::class, 'store'])->name('conversations.store');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'password'])->name('profile.password');

    Route::middleware('role:owner,agency,admin')->group(function () {
        Route::resource('properties', PropertyController::class)->except(['show']);
        Route::post('properties/{property}/images/{image}/primary', [PropertyController::class, 'makePrimary'])
            ->name('properties.images.primary');
        Route::delete('properties/{property}/images/{image}', [PropertyController::class, 'destroyImage'])
            ->name('properties.images.destroy');

        Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::patch('inquiries/{inquiry}', [InquiryController::class, 'update'])->name('inquiries.update');
    });

    Route::middleware('role:owner,agency')->group(function () {
        Route::get('subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
        Route::post('subscription', [SubscriptionController::class, 'subscribe'])->name('subscription.subscribe');
        Route::post('subscription/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');
    });

    Route::middleware('role:owner,agency')->prefix('agency')->name('agency.')->group(function () {
        Route::get('/', [AgencyController::class, 'edit'])->name('edit');
        Route::put('/', [AgencyController::class, 'update'])->name('update');
        Route::get('team', [AgencyController::class, 'team'])->name('team');
        Route::post('team', [AgencyController::class, 'storeMember'])->name('team.store');
        Route::delete('team/{user}', [AgencyController::class, 'destroyMember'])->name('team.destroy');
    });

    Route::post('properties/{property}/message', [ConversationController::class, 'start'])
        ->name('conversations.start');
});

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}', [AdminUserController::class, 'update'])->name('users.update');

    Route::get('properties', [AdminPropertyController::class, 'index'])->name('properties.index');
    Route::patch('properties/{property}', [AdminPropertyController::class, 'update'])->name('properties.update');

    Route::get('agencies', [AdminAgencyController::class, 'index'])->name('agencies.index');
    Route::post('agencies/{agency}/verify', [AdminAgencyController::class, 'toggleVerification'])->name('agencies.verify');

    Route::get('plans', [AdminPlanController::class, 'index'])->name('plans.index');
    Route::patch('plans/{plan}', [AdminPlanController::class, 'update'])->name('plans.update');

    Route::get('subscriptions', [AdminSubscriptionController::class, 'index'])->name('subscriptions.index');
});
