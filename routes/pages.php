<?php

declare(strict_types=1);

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

/**
 * CMS pages, served by slug from the `pages` table.
 *
 * This file is loaded last (see `bootstrap/app.php`) because the route is a
 * single-segment catch-all: registered any earlier it would answer for
 * `/dashboard` and every future top-level path. Being one segment deep, it can
 * never shadow the `/admin/*` or `/api/*` trees.
 */
Route::get('/{slug}', [SiteController::class, 'page'])->name('page.show');
