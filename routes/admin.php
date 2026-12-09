<?php

use App\Http\Controllers\Admin\AboutSuggestionController;
use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\ApplicationVersionController;
use App\Http\Controllers\Admin\BlockSuggestionController;
use App\Http\Controllers\Admin\BookingClosureController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CacheController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CompanySettingController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExcerptSuggestionController;
use App\Http\Controllers\Admin\GalleryCategoryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\GlassSubCategoryController;
use App\Http\Controllers\Admin\GlassTypeController;
use App\Http\Controllers\Admin\ImageUploadController;
use App\Http\Controllers\Admin\InspectionController;
use App\Http\Controllers\Admin\MediaLibraryController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\NavLayoutController;
use App\Http\Controllers\Admin\NudgeController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PasswordPolicyController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProfileSessionController;
use App\Http\Controllers\Admin\QuoteController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SeoMetaSuggestionController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServiceTypeController;
use App\Http\Controllers\Admin\SortOrderController;
use App\Http\Controllers\Admin\StaffAbsenceController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StatusToggleController;
use App\Http\Controllers\Admin\SystemOverviewController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\TempMediaController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\TitleSuggestionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UsernameSuggestionController;
use App\Http\Controllers\Admin\UserSessionController;
use App\Http\Controllers\Admin\VideoUploadController;
use Illuminate\Support\Facades\Route;
use Lubusin\Decomposer\Controllers\DecomposerController;

// Admin Portal
Route::middleware(['auth', 'consent.required', 'verified.if_required', 'can:access admin panel'])->prefix('admin')->name('admin.')->group(function () {
    // Visitor analytics dashboard
    Route::get('analytics', [AnalyticsController::class, 'index'])->middleware('can:view analytics')->name('analytics.index');

    Route::get('bookings', [BookingController::class, 'index'])->middleware('can:view bookings')->name('bookings.index');

    // Registered ahead of bookings/{booking} so the literal is not swallowed by the wildcard.
    Route::get('bookings/closures', [BookingClosureController::class, 'index'])->middleware('can:update bookings')->name('bookings.closures.index');
    Route::post('bookings/closures', [BookingClosureController::class, 'store'])->middleware('can:update bookings')->name('bookings.closures.store');
    Route::delete('bookings/closures/{closure}', [BookingClosureController::class, 'destroy'])->middleware('can:update bookings')->name('bookings.closures.destroy');

    Route::get('bookings/{booking}', [BookingController::class, 'show'])->middleware('can:view bookings')->name('bookings.show');
    Route::patch('bookings/{booking}', [BookingController::class, 'update'])->middleware('can:update bookings')->name('bookings.update');
    Route::patch('bookings/{booking}/update-status', [BookingController::class, 'updateStatus'])->middleware('can:update bookings')->name('bookings.update-status');
    Route::delete('bookings/{booking}', [BookingController::class, 'destroy'])->middleware('can:update bookings')->name('bookings.destroy');

    Route::get('inspections', [InspectionController::class, 'index'])->middleware('can:view inspections')->name('inspections.index');
    Route::get('inspections/{inspection}', [InspectionController::class, 'show'])->middleware('can:view inspections')->name('inspections.show');
    Route::post('inspections', [InspectionController::class, 'store'])->middleware('can:update inspections')->name('inspections.store');
    Route::put('inspections/{inspection}', [InspectionController::class, 'update'])->middleware('can:update inspections')->name('inspections.update');
    Route::delete('inspections/{inspection}', [InspectionController::class, 'destroy'])->middleware('can:update inspections')->name('inspections.destroy');

    Route::post('inspections/{inspection}/notes', [InspectionController::class, 'storeNote'])->middleware('can:update inspections')->name('inspections.notes.store');
    Route::patch('inspections/{inspection}/notes/{note}/done', [InspectionController::class, 'toggleNoteDone'])->middleware('can:update inspections')->name('inspections.notes.done');
    Route::delete('inspections/{inspection}/notes/{note}', [InspectionController::class, 'destroyNote'])->middleware('can:update inspections')->name('inspections.notes.destroy');

    Route::get('absences', [StaffAbsenceController::class, 'index'])->middleware('can:manage absences')->name('absences.index');
    Route::get('absences/{absence}', [StaffAbsenceController::class, 'show'])->middleware('can:manage absences')->name('absences.show');

    // Settings
    Route::get('settings', [CompanySettingController::class, 'index'])->middleware('can:view settings')->name('settings.index');
    Route::put('settings', [CompanySettingController::class, 'update'])->middleware('can:update settings')->name('settings.update');

    // Security: the password rules every password form is held to
    Route::get('security', [PasswordPolicyController::class, 'index'])->middleware('can:view settings')->name('password-policy.index');
    Route::put('security', [PasswordPolicyController::class, 'update'])->middleware('can:update settings')->name('password-policy.update');

    // Application versions
    Route::get('versions', [ApplicationVersionController::class, 'index'])->middleware('can:manage versions')->name('versions.index');
    Route::get('versions/history', [ApplicationVersionController::class, 'history'])->middleware('can:manage versions')->name('versions.history');
    Route::post('versions', [ApplicationVersionController::class, 'store'])->middleware('can:manage versions')->name('versions.store');

    // Shared by the staff create/edit forms and the profile username field. The
    // group already requires authentication; ai.throttle caps the cost of a call.
    Route::post('username-suggestions', UsernameSuggestionController::class)
        ->middleware('ai.throttle')
        ->name('username-suggestions');

    // About Us
    Route::get('about-us', [AboutUsController::class, 'edit'])->middleware('can:manage pages')->name('about-us.edit');
    Route::put('about-us', [AboutUsController::class, 'update'])->middleware('can:manage pages')->name('about-us.update');
    // Same shape as the other AI endpoints: explicit click only, ai.throttle caps the cost.
    Route::post('about-us/suggestions', AboutSuggestionController::class)
        ->middleware(['can:manage pages', 'ai.throttle'])
        ->name('about-us.suggestions');

    // CMS pages. `pages/create` is registered before the bound routes so the
    // literal is not swallowed by `{page}`.
    Route::get('pages', [PageController::class, 'index'])->middleware('can:view pages')->name('pages.index');
    Route::get('pages/create', [PageController::class, 'create'])->middleware('can:create pages')->name('pages.create');
    Route::post('pages', [PageController::class, 'store'])->middleware('can:create pages')->name('pages.store');
    Route::get('pages/{page}/edit', [PageController::class, 'edit'])->middleware('can:update pages')->name('pages.edit');
    Route::put('pages/{page}', [PageController::class, 'update'])->middleware('can:update pages')->name('pages.update');
    Route::delete('pages/{page}', [PageController::class, 'destroy'])->middleware('can:delete pages')->name('pages.destroy');
    Route::post('pages/{page}/publish', [PageController::class, 'publish'])->middleware('can:publish pages')->name('pages.publish');
    Route::post('pages/{page}/archive', [PageController::class, 'archive'])->middleware('can:publish pages')->name('pages.archive');
    Route::get('pages/{page}/preview', [PageController::class, 'preview'])->middleware('can:update pages')->name('pages.preview');
    Route::post('pages/{page}/revisions/{revision}/restore', [PageController::class, 'restoreRevision'])
        ->middleware('can:update pages')
        ->name('pages.revisions.restore');

    // Frontend navigation. Literal item routes are registered before the
    // `{menu}` wildcard so `navigation/items/...` is not read as a menu name.
    Route::get('navigation', [NavigationController::class, 'index'])->middleware('can:manage navigation')->name('navigation.index');
    Route::post('navigation', [NavigationController::class, 'storeMenu'])->middleware('can:manage navigation')->name('navigation.store');
    Route::put('navigation/items/{item}', [NavigationController::class, 'updateItem'])->middleware('can:manage navigation')->name('navigation.items.update');
    Route::delete('navigation/items/{item}', [NavigationController::class, 'destroyItem'])->middleware('can:manage navigation')->name('navigation.items.destroy');
    Route::post('navigation/items/{item}/move', [NavigationController::class, 'moveItem'])->middleware('can:manage navigation')->name('navigation.items.move');
    Route::get('navigation/{menu}/edit', [NavigationController::class, 'edit'])->middleware('can:manage navigation')->name('navigation.edit');
    Route::delete('navigation/{menu}', [NavigationController::class, 'destroyMenu'])->middleware('can:manage navigation')->name('navigation.destroy');
    Route::post('navigation/{menu}/items', [NavigationController::class, 'storeItem'])->middleware('can:manage navigation')->name('navigation.items.store');

    // Shared by every admin sort-order field. Reports only - the module's own
    // ability is checked in the controller and nothing here writes a row.
    Route::get('sort-order/availability', [SortOrderController::class, 'availability'])->name('sort-order.availability');

    // Content Management
    Route::get('testimonials', [TestimonialController::class, 'index'])->middleware('can:manage testimonials')->name('testimonials.index');
    Route::get('testimonials/create', [TestimonialController::class, 'create'])->middleware('can:manage testimonials')->name('testimonials.create');
    Route::post('testimonials', [TestimonialController::class, 'store'])->middleware('can:manage testimonials')->name('testimonials.store');
    Route::get('testimonials/{testimonial}/edit', [TestimonialController::class, 'edit'])->middleware('can:manage testimonials')->name('testimonials.edit');
    Route::put('testimonials/{testimonial}', [TestimonialController::class, 'update'])->middleware('can:manage testimonials')->name('testimonials.update');
    Route::delete('testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->middleware('can:manage testimonials')->name('testimonials.destroy');

    Route::get('services', [ServiceController::class, 'index'])->middleware('can:view services')->name('services.index');
    Route::get('services/create', [ServiceController::class, 'create'])->middleware('can:manage services')->name('services.create');
    Route::post('services', [ServiceController::class, 'store'])->middleware('can:manage services')->name('services.store');
    Route::get('services/{service}/edit', [ServiceController::class, 'edit'])->middleware('can:manage services')->name('services.edit');
    Route::put('services/{service}', [ServiceController::class, 'update'])->middleware('can:manage services')->name('services.update');
    Route::delete('services/{service}', [ServiceController::class, 'destroy'])->middleware('can:manage services')->name('services.destroy');

    // Blog Management
    Route::get('posts', [PostController::class, 'index'])->middleware('can:view blog')->name('posts.index');
    Route::get('posts/create', [PostController::class, 'create'])->middleware('can:create blog')->name('posts.create');
    Route::post('posts', [PostController::class, 'store'])->middleware('can:create blog')->name('posts.store');
    // Also ahead of the wildcard: a literal two-segment POST that must not be read
    // as a post slug. Cost and draft-text exposure are capped by ai.throttle.
    Route::post('posts/title-suggestions', TitleSuggestionController::class)
        ->middleware(['can:create blog', 'ai.throttle'])
        ->name('posts.title-suggestions');
    // Same wildcard guard as the title route; ai.throttle caps the cost of a call.
    Route::post('posts/excerpt-suggestions', ExcerptSuggestionController::class)
        ->middleware(['can:create blog', 'ai.throttle'])
        ->name('posts.excerpt-suggestions');
    // Block-level copy for the builder; same wildcard guard and throttle as above.
    Route::post('posts/block-suggestions', BlockSuggestionController::class)
        ->middleware(['can:create blog', 'ai.throttle'])
        ->name('posts.block-suggestions');
    // Registered before the {post} wildcard so "bulk-status" is not read as a slug.
    Route::put('posts/bulk-status', [PostController::class, 'bulkStatus'])->middleware('can:update blog')->name('posts.bulk-status');
    Route::patch('posts/{post}/status', [PostController::class, 'updateStatus'])->middleware('can:update blog')->name('posts.status');
    Route::get('posts/{post}/edit', [PostController::class, 'edit'])->middleware('can:update blog')->name('posts.edit');
    Route::put('posts/{post}', [PostController::class, 'update'])->middleware('can:update blog')->name('posts.update');
    Route::delete('posts/{post}', [PostController::class, 'destroy'])->middleware('can:delete blog')->name('posts.destroy');

    Route::get('categories', [CategoryController::class, 'index'])->middleware('can:view blog')->name('categories.index');
    Route::get('categories/create', [CategoryController::class, 'create'])->middleware('can:create blog')->name('categories.create');
    Route::post('categories', [CategoryController::class, 'store'])->middleware('can:create blog')->name('categories.store');
    Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->middleware('can:update blog')->name('categories.edit');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->middleware('can:update blog')->name('categories.update');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->middleware('can:delete blog')->name('categories.destroy');

    Route::get('tags', [TagController::class, 'index'])->middleware('can:view blog')->name('tags.index');
    Route::get('tags/create', [TagController::class, 'create'])->middleware('can:create blog')->name('tags.create');
    Route::post('tags', [TagController::class, 'store'])->middleware('can:create blog')->name('tags.store');
    Route::get('tags/{tag}/edit', [TagController::class, 'edit'])->middleware('can:update blog')->name('tags.edit');
    Route::put('tags/{tag}', [TagController::class, 'update'])->middleware('can:update blog')->name('tags.update');
    Route::delete('tags/{tag}', [TagController::class, 'destroy'])->middleware('can:delete blog')->name('tags.destroy');

    Route::get('staff', [StaffController::class, 'index'])->middleware('can:manage settings')->name('staff.index');
    Route::get('staff/create', [StaffController::class, 'create'])->middleware('can:manage settings')->name('staff.create');
    Route::post('staff', [StaffController::class, 'store'])->middleware('can:manage settings')->name('staff.store');
    Route::get('staff/{staff}/edit', [StaffController::class, 'edit'])->middleware('can:manage settings')->name('staff.edit');
    Route::put('staff/{staff}', [StaffController::class, 'update'])->middleware('can:manage settings')->name('staff.update');
    Route::delete('staff/{staff}', [StaffController::class, 'destroy'])->middleware('can:manage settings')->name('staff.destroy');

    Route::get('partners', [PartnerController::class, 'index'])->middleware('can:manage settings')->name('partners.index');
    Route::get('partners/create', [PartnerController::class, 'create'])->middleware('can:manage settings')->name('partners.create');
    Route::post('partners', [PartnerController::class, 'store'])->middleware('can:manage settings')->name('partners.store');
    Route::get('partners/{partner}/edit', [PartnerController::class, 'edit'])->middleware('can:manage settings')->name('partners.edit');
    Route::put('partners/{partner}', [PartnerController::class, 'update'])->middleware('can:manage settings')->name('partners.update');
    Route::delete('partners/{partner}', [PartnerController::class, 'destroy'])->middleware('can:manage settings')->name('partners.destroy');

    Route::get('gallery', [GalleryController::class, 'index'])->middleware('can:view gallery')->name('gallery.index');
    Route::get('gallery/settings', [CompanySettingController::class, 'gallerySettings'])->middleware('can:manage gallery')->name('gallery-settings.index');
    Route::put('gallery/settings', [CompanySettingController::class, 'updateGallerySettings'])->middleware('can:manage gallery')->name('gallery-settings.update');
    Route::get('gallery/create', [GalleryController::class, 'create'])->middleware('can:manage gallery')->name('gallery.create');
    Route::post('gallery', [GalleryController::class, 'store'])->middleware('can:manage gallery')->name('gallery.store');
    Route::get('gallery/{item}/edit', [GalleryController::class, 'edit'])->middleware('can:manage gallery')->name('gallery.edit');
    Route::put('gallery/{item}', [GalleryController::class, 'update'])->middleware('can:manage gallery')->name('gallery.update');
    Route::delete('gallery/{item}', [GalleryController::class, 'destroy'])->middleware('can:manage gallery')->name('gallery.destroy');

    Route::get('gallery-categories', [GalleryCategoryController::class, 'index'])->middleware('can:view gallery')->name('gallery-categories.index');
    Route::get('gallery-categories/create', [GalleryCategoryController::class, 'create'])->middleware('can:manage gallery')->name('gallery-categories.create');
    Route::post('gallery-categories', [GalleryCategoryController::class, 'store'])->middleware('can:manage gallery')->name('gallery-categories.store');
    Route::get('gallery-categories/{galleryCategory}/edit', [GalleryCategoryController::class, 'edit'])->middleware('can:manage gallery')->name('gallery-categories.edit');
    Route::put('gallery-categories/{galleryCategory}', [GalleryCategoryController::class, 'update'])->middleware('can:manage gallery')->name('gallery-categories.update');
    Route::delete('gallery-categories/{galleryCategory}', [GalleryCategoryController::class, 'destroy'])->middleware('can:manage gallery')->name('gallery-categories.destroy');

    Route::get('glass-types', [GlassTypeController::class, 'index'])->middleware('can:view services')->name('glass-types.index');
    Route::get('glass-types/create', [GlassTypeController::class, 'create'])->middleware('can:manage services')->name('glass-types.create');
    Route::post('glass-types', [GlassTypeController::class, 'store'])->middleware('can:manage services')->name('glass-types.store');
    Route::get('glass-types/{glassType}/edit', [GlassTypeController::class, 'edit'])->middleware('can:manage services')->name('glass-types.edit');
    Route::put('glass-types/{glassType}', [GlassTypeController::class, 'update'])->middleware('can:manage services')->name('glass-types.update');
    Route::delete('glass-types/{glassType}', [GlassTypeController::class, 'destroy'])->middleware('can:manage services')->name('glass-types.destroy');

    // Glass Sub-Categories
    Route::get('glass-sub-categories', [GlassSubCategoryController::class, 'index'])->middleware('can:manage services')->name('glass-sub-categories.index');
    Route::get('glass-sub-categories/create', [GlassSubCategoryController::class, 'create'])->middleware('can:manage services')->name('glass-sub-categories.create');
    Route::post('glass-sub-categories', [GlassSubCategoryController::class, 'store'])->middleware('can:manage services')->name('glass-sub-categories.store');
    Route::get('glass-sub-categories/{glassSubCategory}/edit', [GlassSubCategoryController::class, 'edit'])->middleware('can:manage services')->name('glass-sub-categories.edit');
    Route::put('glass-sub-categories/{glassSubCategory}', [GlassSubCategoryController::class, 'update'])->middleware('can:manage services')->name('glass-sub-categories.update');
    Route::delete('glass-sub-categories/{glassSubCategory}', [GlassSubCategoryController::class, 'destroy'])->middleware('can:manage services')->name('glass-sub-categories.destroy');
    Route::get('glass-sub-categories/by-glass-type/{glassTypeId}', [GlassSubCategoryController::class, 'getByGlassType'])->name('glass-sub-categories.by-glass-type');

    Route::get('service-types', [ServiceTypeController::class, 'index'])->middleware('can:view services')->name('service-types.index');
    Route::get('service-types/create', [ServiceTypeController::class, 'create'])->middleware('can:manage services')->name('service-types.create');
    Route::post('service-types', [ServiceTypeController::class, 'store'])->middleware('can:manage services')->name('service-types.store');
    Route::get('service-types/{serviceType}/edit', [ServiceTypeController::class, 'edit'])->middleware('can:manage services')->name('service-types.edit');
    Route::put('service-types/{serviceType}', [ServiceTypeController::class, 'update'])->middleware('can:manage services')->name('service-types.update');
    Route::delete('service-types/{serviceType}', [ServiceTypeController::class, 'destroy'])->middleware('can:manage services')->name('service-types.destroy');

    // One endpoint for every activation pill in the admin tables; the resource key is
    // checked against StatusToggleController::RESOURCES, which carries its ability.
    Route::patch('status/{resource}/{id}', [StatusToggleController::class, 'update'])
        ->whereNumber('id')
        ->name('status.toggle');

    Route::get('contact-messages', [ContactMessageController::class, 'index'])->middleware('can:view contact messages')->name('contact-messages.index');
    Route::get('contact-messages/{message}', [ContactMessageController::class, 'show'])->middleware('can:view contact messages')->name('contact-messages.show');
    Route::patch('contact-messages/{message}/mark-read', [ContactMessageController::class, 'markAsRead'])->middleware('can:view contact messages')->name('contact-messages.mark-read');
    Route::delete('contact-messages/{message}', [ContactMessageController::class, 'destroy'])->middleware('can:view contact messages')->name('contact-messages.destroy');

    // Quotes Management
    Route::get('quotes', [QuoteController::class, 'index'])->middleware('can:view bookings')->name('quotes.index');
    Route::get('quotes/{quote}', [QuoteController::class, 'show'])->middleware('can:view bookings')->name('quotes.show');
    Route::put('quotes/{quote}/status', [QuoteController::class, 'updateStatus'])->middleware('can:update bookings')->name('quotes.updateStatus');
    Route::delete('quotes/{quote}', [QuoteController::class, 'destroy'])->middleware('can:update bookings')->name('quotes.destroy');

    // SEO Management
    Route::post('seo/meta-suggestions', SeoMetaSuggestionController::class)
        ->middleware(['can:manage seo', 'ai.throttle'])
        ->name('seo.meta-suggestions');
    Route::get('seo/settings', [SeoController::class, 'settings'])->middleware('can:manage seo')->name('seo.settings');
    Route::put('seo/settings', [SeoController::class, 'updateSettings'])->middleware('can:manage seo')->name('seo.settings.update');
    Route::get('seo/static-routes', [SeoController::class, 'index'])->middleware('can:manage seo')->name('seo.static-routes');
    Route::get('seo/create', [SeoController::class, 'create'])->middleware('can:manage seo')->name('seo.create');
    Route::post('seo', [SeoController::class, 'store'])->middleware('can:manage seo')->name('seo.store');
    Route::get('seo/{id}/edit', [SeoController::class, 'edit'])->middleware('can:manage seo')->name('seo.edit');
    Route::put('seo/{id}', [SeoController::class, 'update'])->middleware('can:manage seo')->name('seo.update');

    // Cache Management
    Route::prefix('cache')->name('cache.')->middleware('can:manage cache')->group(function () {
        Route::get('/', [CacheController::class, 'index'])->name('index');
        Route::post('clear-all', [CacheController::class, 'clearAll'])->middleware('throttle:5,1')->name('clear-all');
        Route::post('optimize-all', [CacheController::class, 'optimizeAll'])->middleware('throttle:5,1')->name('optimize-all');
        Route::post('{group}/clear', [CacheController::class, 'clear'])->where('group', 'settings|seo|versions|app|framework')->middleware('throttle:10,1')->name('clear');
        Route::post('{group}/optimize', [CacheController::class, 'optimize'])->where('group', 'settings|seo|versions|framework')->middleware('throttle:10,1')->name('optimize');
    });

    // System Overview
    Route::prefix('system-overview')->name('system-overview.')->middleware('can:view system overview')->group(function () {
        Route::get('/', [SystemOverviewController::class, 'index'])->name('index');
        Route::post('refresh', [SystemOverviewController::class, 'refresh'])->middleware('throttle:10,1')->name('refresh');
        Route::post('export', [SystemOverviewController::class, 'export'])->middleware(['can:export system overview', 'throttle:6,1'])->name('export');
    });

    // Access Control
    Route::get('users', [UserController::class, 'index'])->middleware('can:manage users')->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->middleware('can:manage users')->name('users.create');
    Route::post('users', [UserController::class, 'store'])->middleware('can:manage users')->name('users.store');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->middleware('can:manage users')->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->middleware('can:manage users')->name('users.update');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->middleware('can:manage users')->name('users.destroy');

    // Sessions
    Route::get('sessions', [UserSessionController::class, 'index'])->middleware('can:manage user sessions')->name('sessions.index');
    Route::get('users/{user}/sessions', [UserSessionController::class, 'user'])->middleware('can:manage user sessions')->name('sessions.user');
    // Registered before the {session} wildcard so "prune" is not read as a ledger row id.
    Route::post('sessions/prune', [UserSessionController::class, 'prune'])->middleware('can:manage user sessions')->name('sessions.prune');
    Route::post('sessions/{session}/revoke', [UserSessionController::class, 'revoke'])->middleware('can:manage user sessions')->name('sessions.revoke');
    Route::post('users/{user}/sessions/revoke', [UserSessionController::class, 'revokeForUser'])->middleware('can:manage user sessions')->name('sessions.user.revoke');

    Route::get('roles', [RoleController::class, 'index'])->middleware('can:manage roles')->name('roles.index');
    Route::get('roles/create', [RoleController::class, 'create'])->middleware('can:manage roles')->name('roles.create');
    Route::post('roles', [RoleController::class, 'store'])->middleware('can:manage roles')->name('roles.store');
    Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->middleware('can:manage roles')->name('roles.edit');
    Route::put('roles/{role}', [RoleController::class, 'update'])->middleware('can:manage roles')->name('roles.update');
    Route::delete('roles/{role}', [RoleController::class, 'destroy'])->middleware('can:manage roles')->name('roles.destroy');

    // Media Library
    Route::get('media-library', [MediaLibraryController::class, 'index'])->name('media-library.index');
    Route::post('media-library/upload', [MediaLibraryController::class, 'upload'])->name('media-library.upload');
    Route::get('media-library/{image}', [MediaLibraryController::class, 'show'])->name('media-library.show');
    Route::delete('media-library/{image}', [MediaLibraryController::class, 'destroy'])->name('media-library.destroy');

    // Image Upload (AJAX)
    Route::post('image-upload', [ImageUploadController::class, 'upload'])->name('image-upload');

    // Video Upload (AJAX)
    Route::post('video-upload', [VideoUploadController::class, 'upload'])->name('video-upload');

    // Draft uploads from the temp disk, for block-builder previews before save.
    Route::get('media/temp/{path}', TempMediaController::class)->where('path', '.*')->name('media.temp');

    // Profile
    Route::get('profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('profile/appearance', [ProfileController::class, 'updateAppearance'])->name('profile.appearance.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('profile/two-factor/confirm-password', [ProfileController::class, 'confirmPassword'])->middleware('throttle:6,1')->name('profile.two-factor.confirm-password');
    Route::post('profile/two-factor/enable', [ProfileController::class, 'enableTwoFactor'])->middleware('password.confirm')->name('profile.two-factor.enable');
    Route::post('profile/two-factor/confirm', [ProfileController::class, 'confirmTwoFactor'])->name('profile.two-factor.confirm');
    Route::post('profile/two-factor/cancel', [ProfileController::class, 'cancelTwoFactor'])->middleware('password.confirm')->name('profile.two-factor.cancel');
    Route::post('profile/two-factor/disable', [ProfileController::class, 'disableTwoFactor'])->middleware('password.confirm')->name('profile.two-factor.disable');
    Route::get('profile/two-factor/recovery-codes', [ProfileController::class, 'showRecoveryCodes'])->name('profile.two-factor.recovery-codes');
    Route::post('profile/two-factor/recovery-codes', [ProfileController::class, 'regenerateRecoveryCodes'])->name('profile.two-factor.regenerate-recovery-codes');
    Route::delete('profile/sessions/revoke-others', [ProfileSessionController::class, 'revokeOthers'])->name('profile.sessions.revoke-others');
    Route::delete('profile/sessions/{session}', [ProfileSessionController::class, 'destroy'])->name('profile.sessions.destroy');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Theme
    Route::post('theme', [ThemeController::class, 'store'])->name('theme.store');

    // Desktop navigation layout. Same shape as the theme POST: it writes one account's own
    // preference and answers in JSON, so the control can swap the panel without a navigation.
    Route::post('nav-layout', [NavLayoutController::class, 'store'])->name('nav-layout.store');

    // Top bar command palette. Read-only, and gated per module inside the controller rather than
    // by one ability here, because "may search" is six different questions. The throttle is the
    // only reason it exists: each hit costs up to six LIKE queries, and the box re-queries as
    // you type.
    Route::get('search', SearchController::class)->middleware('throttle:30,1')->name('search');

    // Rule-based nudges. No route-level permission: each row carries the
    // permission its action needs, re-checked in the controller.
    Route::post('nudges/{nudge}/dismiss', [NudgeController::class, 'dismiss'])->name('nudges.dismiss');
    Route::post('nudges/{nudge}/snooze', [NudgeController::class, 'snooze'])->name('nudges.snooze');

    Route::get('decompose', [DecomposerController::class, 'index'])->middleware('can:manage environment')->name('decompose');
});

Route::middleware(['auth', 'consent.required', 'verified.if_required', 'can:access admin panel'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
});
