<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Frontend\SiteController;
use Illuminate\Support\Facades\Route;

// Frontend Public Routes (5 Core Pages + Dynamic Individual Service Pages)
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/services', [SiteController::class, 'services'])->name('services');
Route::get('/services/{slug}', [SiteController::class, 'serviceDetail'])->name('services.show');
Route::get('/gallery', [SiteController::class, 'gallery'])->name('gallery');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [SiteController::class, 'submitInquiry'])->name('contact.submit');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Protected Admin Panel Routes
    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Global Site Settings (Brand, Header, Footer, Contact, Theme, SEO)
        Route::get('/settings/{group?}', [SiteSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings/{group}', [SiteSettingController::class, 'update'])->name('settings.update');

        // Header & Footer Navigation Menus
        Route::get('/navigation', [NavigationController::class, 'index'])->name('navigation.index');
        Route::post('/navigation', [NavigationController::class, 'store'])->name('navigation.store');
        Route::put('/navigation/{navigation}', [NavigationController::class, 'update'])->name('navigation.update');
        Route::delete('/navigation/{navigation}', [NavigationController::class, 'destroy'])->name('navigation.destroy');

        // 5 Core Pages CMS
        Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
        Route::get('/pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [PageController::class, 'update'])->name('pages.update');

        // Dynamic Services & Individual Service Views
        Route::resource('services', ServiceController::class)->except(['show']);

        // Gallery Items
        Route::resource('gallery', GalleryController::class)->except(['show']);

        // Team Members (About Us)
        Route::resource('team', TeamMemberController::class)->except(['show']);

        // Client Testimonials
        Route::resource('testimonials', TestimonialController::class)->except(['show']);

        // Inquiries / Leads
        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
        Route::put('/inquiries/{inquiry}', [InquiryController::class, 'update'])->name('inquiries.update');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');

        // Admin Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });
});
