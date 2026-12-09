<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Locale metadata the layouts need before first paint.
 *
 * The application ships with English only. An RTL language is added by dropping
 * a `lang/<code>/` translation pack beside `lang/en/` and pointing the locale at
 * it — `APP_LOCALE` in `.env` for a single-locale site, or a locale-switching
 * middleware calling `app()->setLocale()` when per-request locales exist.
 * The direction list already covers the common RTL languages, and both layouts
 * publish the answer as `dir` on `<html>`, which flips the logical-property
 * surfaces such as form rows and flex ordering.
 *
 * Note: the toaster is intentionally excluded. It is pinned to the top-right
 * and always slides in from the right, whatever the document direction.
 */
final class Locale
{
    /**
     * Locale codes (primary subtags) written right to left.
     *
     * @var list<string>
     */
    private const RTL = ['ar', 'arc', 'dv', 'fa', 'ha', 'he', 'khw', 'ks', 'ku', 'ps', 'ur', 'yi'];

    /**
     * The direction the active locale reads in.
     *
     * @param string|null $locale A locale code to test; defaults to the active application locale
     *
     * @return string 'rtl' or 'ltr'
     */
    public static function direction(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        // Primary subtag only: "ar", "ar-SA", "ar_SA" and "arc" all resolve correctly.
        $primary = strtolower(strtok($locale, '-_') ?: '');

        return in_array($primary, self::RTL, true) ? 'rtl' : 'ltr';
    }
}
