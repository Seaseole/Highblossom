<?php

use App\Http\Controllers\Admin\GlassTypeController;
use App\Http\Controllers\Api\BlogSearchController;
use App\Http\Controllers\Api\BookingAvailabilityController;
use App\Http\Controllers\Api\TrackVisitorEventController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ConsentController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Public SEO endpoints
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/site.webmanifest', [SeoController::class, 'manifest'])->name('manifest');

Route::get('/', [SiteController::class, 'home'])->name('home');

// Public Pages
Route::get('/about-us', [SiteController::class, 'aboutUs'])->name('about-us');
Route::get('/services', [SiteController::class, 'services'])->name('services');
Route::get('/gallery', [SiteController::class, 'gallery'])->name('gallery');
Route::get('/gallery/{galleryImage}', [SiteController::class, 'galleryShow'])->name('gallery.show');
Route::get('/quote', [SiteController::class, 'quote'])->name('quote');
Route::post('/quote', [SiteController::class, 'submitQuote'])->middleware('throttle:3,1')->name('quote.submit');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [SiteController::class, 'submitContact'])->middleware('throttle:3,1')->name('contact.submit');
Route::get('/terms', [SiteController::class, 'terms'])->name('terms');
Route::get('/privacy', [SiteController::class, 'privacy'])->name('privacy');

// Post-login consent capture (auth only, never gated itself)
Route::middleware('auth')->group(function () {
    Route::get('/consent', [ConsentController::class, 'show'])->name('consent');
    Route::post('/consent', [ConsentController::class, 'store'])->name('consent.store');
});

// Blog
Route::get('/blog', [SiteController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [SiteController::class, 'blogShow'])->name('blog.show');

// Type-ahead for the blog command palette. Throttled per visitor because every
// keystroke that clears the debounce is a request.
Route::get('/api/blog/search', [BlogSearchController::class, 'search'])
    ->middleware('throttle:60,1')
    ->name('api.blog.search');

// Bookings
Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/bookings', [BookingController::class, 'store'])->middleware('throttle:3,1')->name('bookings.store');
Route::get('/bookings/{booking}/confirmation', [BookingController::class, 'confirmation'])
    ->middleware('signed')
    ->name('bookings.confirmation');

// Signed so a diary entry cannot be pulled by guessing the next booking id.
Route::get('/bookings/{booking}/calendar.ics', [BookingController::class, 'calendar'])
    ->middleware('signed')
    ->name('bookings.calendar');

Route::get('/api/bookings/availability', [BookingAvailabilityController::class, 'availability'])
    ->middleware('throttle:30,1')
    ->name('api.bookings.availability');

Route::get('/api/bookings/calendar', [BookingAvailabilityController::class, 'calendar'])
    ->middleware('throttle:30,1')
    ->name('api.bookings.calendar');

// Poll API
Route::post('/api/content-blocks/poll/{poll}', [PollController::class, 'vote'])
    ->name('poll.vote')
    ->middleware('throttle:10,1');
Route::get('/api/content-blocks/poll/{poll}/results', [PollController::class, 'results'])->name('poll.results');

// Visitor analytics beacon (unauthenticated, consent-gated client-side).
// Throttled per IP to prevent abuse; returns 204 on success.
Route::post('/api/analytics/track', TrackVisitorEventController::class)
    ->middleware('throttle:60,1')
    ->name('api.analytics.track');

require __DIR__.'/settings.php';

Route::get('api/glass-types/{glassType}/sub-categories', [GlassTypeController::class, 'getSubCategories'])->name('api.glass-types.sub-categories');

// Developer showcase for the <x-ui.suggestions> kit (all three variants).
// Environment-guarded: local/testing, or debug mode (this repo's Laragon site
// runs APP_ENV=production with APP_DEBUG=true), so it never ships as a public page.
Route::get('/dev/suggestions-demo', function () {
    abort_unless(app()->environment(['local', 'testing']) || config('app.debug'), 404);

    return view('dev.suggestions-demo');
})->name('dev.suggestions-demo');

// Developer showcase for the <x-ui.pii-*> masked-data chips (detail-card and
// table modes). Same environment guard as the suggestions demo above.
Route::get('/dev/pii-demo', function () {
    abort_unless(app()->environment(['local', 'testing']) || config('app.debug'), 404);

    return view('dev.pii-demo');
})->name('dev.pii-demo');
