<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Which hero the homepage opens with.
 *
 * Six layouts share one slot. `static` is the hero the site has always drawn: one background
 * photograph, the animated headline, and the trust copy under it. The other five are
 * arrangements of the same material — the tagline, the audience line, the quote button, the
 * hero photograph and (for `cinematic`) the slide deck:
 *
 * - `split`       copy on one side, photograph on the other, balanced.
 * - `typography`  the words are the artwork; the photograph overlaps them as an inset.
 * - `cinematic`   the layered card — a display word behind the subject, slides and counters.
 * - `editorial`   a magazine spread: serif headline, hairline rules, a portrait plate.
 * - `interactive` a panel that answers the pointer — a spotlight, a live chip, a tilt.
 *
 * None of them owns the sections below the fold; the switch swaps the contents of
 * `<header id="page-hero">` and nothing else.
 *
 * The default is `static` so that turning another hero on is a deliberate act in the admin,
 * never a side effect of a deploy. A style whose material is missing resolves back to the
 * classic hero rather than rendering an empty card — see {@see self::requiresPhoto()} and
 * {@see self::requiresSlides()}.
 */
enum HeroStyle: string
{
    case Static = 'static';
    case Split = 'split';
    case Typography = 'typography';
    case Cinematic = 'cinematic';
    case Editorial = 'editorial';
    case Interactive = 'interactive';

    /**
     * The word a person reads on the control that chooses this hero.
     */
    public function label(): string
    {
        return match ($this) {
            self::Static => 'Classic',
            self::Split => 'Split',
            self::Typography => 'Typography',
            self::Cinematic => 'Cinematic',
            self::Editorial => 'Editorial',
            self::Interactive => 'Interactive',
        };
    }

    /**
     * One line under that word, written for someone who has never seen the other heroes.
     */
    public function description(): string
    {
        return match ($this) {
            self::Static => 'One photograph, the animated headline and the trust copy. Nothing to maintain.',
            self::Split => 'Copy on one side, the hero photograph on the other. The most readable of the six.',
            self::Typography => 'The words are the artwork, with the photograph inset over them.',
            self::Cinematic => 'Full-bleed card with a display word behind the subject, auto-playing slides and stat counters.',
            self::Editorial => 'A magazine spread: serif headline, hairline rules and a portrait plate.',
            self::Interactive => 'A panel that answers the pointer, with a spotlight, a live chip and a tilt.',
        };
    }

    /**
     * The reference thumbnail the settings chooser paints on this style's tile.
     *
     * `null` means there is no supplied reference for the style and the tile draws its own
     * line-art face instead.
     */
    public function reference(): ?string
    {
        return match ($this) {
            self::Static => null,
            self::Split => 'images/hero-styles/split.webp',
            self::Typography => 'images/hero-styles/typography.webp',
            self::Cinematic => 'images/hero-styles/cinematic.webp',
            self::Editorial => 'images/hero-styles/editorial.webp',
            self::Interactive => 'images/hero-styles/interactive.webp',
        };
    }

    /**
     * Whether this layout is built around a photograph and cannot carry its message without one.
     *
     * Typography and interactive are not on the list: both are complete without a picture, so
     * they are allowed to run on a gradient. Split and editorial are a picture and a column of
     * copy by definition, so an installation with no hero photograph falls back rather than
     * showing half a layout.
     */
    public function requiresPhoto(): bool
    {
        return match ($this) {
            self::Split, self::Editorial => true,
            default => false,
        };
    }

    /**
     * Whether this layout needs the slide deck the admin repeater builds.
     */
    public function requiresSlides(): bool
    {
        return $this === self::Cinematic;
    }

    /**
     * Whether the admin repeater is worth showing for this style.
     *
     * Only cinematic reads `home_hero_slides`; every other layout uses the single hero
     * photograph, so the slide, counter and autoplay blocks stay folded away for them.
     */
    public function usesSlides(): bool
    {
        return $this === self::Cinematic;
    }

    /**
     * The homepage opens here until someone chooses otherwise, and again if a stored value
     * is not one of ours.
     */
    public static function default(): self
    {
        return self::Static;
    }

    /**
     * Every hero, in the order a person should be offered them.
     *
     * The order is the one the reference set reads in — classic first because it is what the
     * site already has, then the two most legible alternatives, then the three that lean on
     * motion and photography.
     *
     * @return list<self>
     */
    public static function options(): array
    {
        return [self::Static, self::Split, self::Typography, self::Cinematic, self::Editorial, self::Interactive];
    }

    /**
     * Read a stored setting without throwing: anything unrecognised is the default hero, so a
     * stray row in `company_settings` cannot take the homepage down.
     */
    public static function normalize(mixed $value): self
    {
        if (! is_string($value)) {
            return self::default();
        }

        return self::tryFrom($value) ?? self::default();
    }
}
