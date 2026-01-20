<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminHomeController;
use App\Http\Controllers\HomeHeaderController;
use App\Http\Controllers\HomeBannerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeServiceController;
use App\Http\Controllers\HomeFeatureController;
use App\Http\Controllers\WhyChooseController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProcessController;
use App\Http\Controllers\CaseStudyController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CtaController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ServiceItemDetailController;
use App\Http\Middleware\IsAdmin;

use App\Http\Controllers\SiteController;
use App\Http\Controllers\FundingApplicationController;
use App\Http\Controllers\DropboxController;
use Illuminate\Support\Facades\Route;

use App\Models\HomeBanner;
use App\Models\HomeHeader;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificationMail;



Route::get('/', [SiteController::class, 'index'])->name('sites.index');
Route::get('/nex_era', [SiteController::class, 'nexera'])->name('sites.nexera');
Route::get('/contact-us', [SiteController::class, 'contact'])->name('sites.contact');
Route::get('/privacy-policy', [SiteController::class, 'privacy'])->name('sites.privacy');
Route::get('/about-us', [SiteController::class, 'about'])->name('sites.about');
Route::get('/service-details/{id}', [SiteController::class, 'serviceDetails'])->name('sites.details');
Route::post('/store', [SiteController::class, 'store'])->name('sites.store');
Route::post('/store-application', [FundingApplicationController::class, 'store'])->name('applications.store');

Route::middleware(['auth'])->group(function () {
    Route::get('/dropbox/connect', [DropboxController::class, 'connect'])->name('dropbox.connect');
    Route::get('/dropbox/callback', [DropboxController::class, 'callback'])->name('dropbox.callback');
    Route::get('/dropbox/list-files', [DropboxController::class, 'listFiles'])->name('dropbox.list');
});


Route::resource('dashboards', DashboardController::class)->middleware(['auth', 'verified']);
Route::middleware('auth')->group(function () {

    Route::middleware(IsAdmin::class)->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::resource('users', UserController::class);
    });
    // Custom Routes    
    Route::resource('headers', HomeHeaderController::class);
    Route::resource('banners', HomeBannerController::class);
    Route::resource('services', HomeServiceController::class);
    Route::resource('features', HomeFeatureController::class);
    Route::resource('chooses', WhyChooseController::class);
    Route::resource('partners', PartnerController::class);
    Route::resource('processes', ProcessController::class);
    Route::resource('studies', CaseStudyController::class);
    Route::resource('teams', TeamController::class);
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('blogs', BlogController::class);
    Route::resource('ctas', CtaController::class);
    Route::resource('contacts', ContactController::class);
    Route::resource('abouts', AboutController::class);
    Route::resource('details', ServiceController::class);
    Route::resource('itemdetails', ServiceItemDetailController::class);
    Route::get('/applications', [AdminHomeController::class, 'index'])->name('delete.applications');
    Route::delete('/applications/{id}', [AdminHomeController::class, 'destroy'])->name('applications.destroy');
    Route::post('/applications/deleteall', [AdminHomeController::class, 'deleteAll'])->name('applications.destroyAll');
    Route::get('/add-bg', [AdminHomeController::class, 'nexEra'])->name('nex.era');
    Route::post('/store-nex', [AdminHomeController::class, 'store'])->name('nex.store');

});

require __DIR__.'/auth.php';
