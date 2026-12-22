<?php

use App\Http\Controllers\Admin\AnalyticsController as AdminAnalyticsController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\MediaController as AdminMediaController;
use App\Http\Controllers\Admin\NavigationController as AdminNavigationController;
use App\Http\Controllers\Admin\OfferCategoryController as AdminOfferCategoryController;
use App\Http\Controllers\Admin\OfferController as AdminOfferController;
use App\Http\Controllers\Admin\OfferEnquiryController as AdminOfferEnquiryController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\QaCategoryController as AdminQaCategoryController;
use App\Http\Controllers\Admin\QuestionController as AdminQuestionController;
use App\Http\Controllers\Admin\RedirectController as AdminRedirectController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Blog\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HostingController;
use App\Http\Controllers\Offers\OfferController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Qa\QaController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');
Route::get('/services', ServicesController::class)->name('services');
Route::get('/hosting', HostingController::class)->name('hosting');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::post('/analytics/collect', [AnalyticsController::class, 'collect'])
    ->middleware('throttle:analytics')
    ->name('analytics.collect');

Route::get('/articles', [BlogController::class, 'index'])->name('blog.index');
Route::get('/articles/category/{category}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/articles/tag/{tag}', [BlogController::class, 'tag'])->name('blog.tag');
Route::get('/articles/author/{author}', [BlogController::class, 'author'])->name('blog.author');
Route::get('/articles/{post}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/offers', [OfferController::class, 'index'])->name('offers.index');
Route::get('/offers/{offer}', [OfferController::class, 'show'])->name('offers.show');
Route::redirect('/promotions', '/offers', 301);

Route::get('/questions', [QaController::class, 'index'])->name('qa.index');
Route::get('/questions/category/{category}', [QaController::class, 'category'])->name('qa.category');
Route::get('/questions/{question}', [QaController::class, 'show'])->name('qa.show');

/*
|--------------------------------------------------------------------------
| Legacy URL redirects
|--------------------------------------------------------------------------
*/

Route::redirect('/index.php', '/', 301);
Route::redirect('/hosting.php', '/hosting', 301);
Route::redirect('/send-inquiry.php', '/#audit', 301);
Route::redirect('/hosting-inquiry.php', '/hosting', 301);
Route::redirect('/popup.php', '/', 301);

/*
|--------------------------------------------------------------------------
| Admin authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('login');
    Route::post('/admin/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
    Route::get('/admin/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/admin/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:login')->name('password.email');
    Route::get('/admin/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/admin/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::post('/admin/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Admin dashboard
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('analytics', AdminAnalyticsController::class)->middleware('owner')->name('analytics');

    Route::post('posts/{post}/toggle', [AdminPostController::class, 'toggle'])->name('posts.toggle');
    Route::resource('posts', AdminPostController::class)->except(['show']);

    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('tags', AdminTagController::class)->except(['show']);
    Route::resource('pages', AdminPageController::class)->except(['show']);

    Route::get('media', [AdminMediaController::class, 'index'])->name('media.index');
    Route::post('media', [AdminMediaController::class, 'store'])->name('media.store');
    Route::delete('media/{media}', [AdminMediaController::class, 'destroy'])->name('media.destroy');

    Route::get('inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
    Route::get('inquiries/{inquiry}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
    Route::put('inquiries/{inquiry}', [AdminInquiryController::class, 'update'])->name('inquiries.update');
    Route::delete('inquiries/{inquiry}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');

    Route::middleware('owner')->group(function () {
        Route::post('offers/{offer}/toggle', [AdminOfferController::class, 'toggle'])->name('offers.toggle');
        Route::resource('offers', AdminOfferController::class)->except(['show']);
        Route::resource('offer-categories', AdminOfferCategoryController::class)
            ->parameters(['offer-categories' => 'offerCategory'])
            ->except(['show']);

        Route::post('questions/{question}/toggle', [AdminQuestionController::class, 'toggle'])->name('questions.toggle');
        Route::resource('questions', AdminQuestionController::class)->except(['show']);
        Route::resource('qa-categories', AdminQaCategoryController::class)
            ->parameters(['qa-categories' => 'qaCategory'])
            ->except(['show']);

        Route::get('offer-enquiries', [AdminOfferEnquiryController::class, 'index'])->name('offer-enquiries.index');
        Route::get('offer-enquiries/{offerEnquiry}', [AdminOfferEnquiryController::class, 'show'])->name('offer-enquiries.show');
        Route::put('offer-enquiries/{offerEnquiry}', [AdminOfferEnquiryController::class, 'update'])->name('offer-enquiries.update');
        Route::delete('offer-enquiries/{offerEnquiry}', [AdminOfferEnquiryController::class, 'destroy'])->name('offer-enquiries.destroy');

        Route::get('settings/{group}', [AdminSettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings/{group}', [AdminSettingsController::class, 'update'])->name('settings.update');

        Route::get('navigation', [AdminNavigationController::class, 'index'])->name('navigation.index');
        Route::post('navigation', [AdminNavigationController::class, 'store'])->name('navigation.store');
        Route::put('navigation/{navigation}', [AdminNavigationController::class, 'update'])->name('navigation.update');
        Route::delete('navigation/{navigation}', [AdminNavigationController::class, 'destroy'])->name('navigation.destroy');

        Route::get('redirects', [AdminRedirectController::class, 'index'])->name('redirects.index');
        Route::post('redirects', [AdminRedirectController::class, 'store'])->name('redirects.store');
        Route::put('redirects/{redirect}', [AdminRedirectController::class, 'update'])->name('redirects.update');
        Route::delete('redirects/{redirect}', [AdminRedirectController::class, 'destroy'])->name('redirects.destroy');

        Route::resource('users', AdminUserController::class)->except(['show']);
    });
});

/*
|--------------------------------------------------------------------------
| CMS pages + fallback
|--------------------------------------------------------------------------
*/

Route::get('/{page}', [PageController::class, 'show'])
    ->where('page', '[a-z0-9-]+')
    ->name('page.show');

Route::fallback(function () {
    abort(404);
});
