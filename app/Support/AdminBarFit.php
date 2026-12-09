<?php

declare(strict_types=1);

namespace App\Support;

/**
 * How many of the admin bar's branches the row it stands in can hold.
 *
 * The top bar used to work this out in the browser: an Alpine root read every branch's
 * width, hid whatever did not fit and printed the rest a second time inside an overflow
 * panel — a forced-reflow pass over a row holding every submenu twice, re-run on every
 * resize, font swap and `wire:navigate`, which is why the bar felt slow to settle.
 *
 * The row width is the browser's fact, but the branches are the server's, so the question
 * is now asked once, here: the browser says how wide the row is, and this answers which
 * branches belong in it. The rule is the one it replaces — show everything when everything
 * fits, pay for the overflow pill before choosing it, never wrap and never scroll — it is
 * simply no longer written twice, and no longer re-measured to answer.
 */
final class AdminBarFit
{
    /**
     * The seam between two branches. Mirrors `--admin-bar-item-gap` in admin.css.
     */
    public const GAP = 8;

    /**
     * The width reserved for the overflow pill. Mirrors the `min-width` on its row in
     * admin.css: the pill is never narrower than what was reserved for it, so a split can
     * never choose a row that has no room left for the way out.
     */
    public const MORE_WIDTH = 84;

    /**
     * How many of the measured branches fit in the room the row has.
     *
     * An empty list, or no room at all, answers with every branch: that is the
     * no-measurement state, where the honest rendering is the whole navigation rather than
     * a row that quietly dropped its tail while waiting to be measured.
     *
     * @param array<int, int> $widths    each branch's natural width, in declaration order
     * @param int             $room      the width the row has to hand, everything else already taken
     * @param int             $moreWidth what the overflow pill costs, reserved before it is chosen
     * @param int             $gap       the seam that would sit between two branches
     *
     * @return int the count of branches that stand in the row
     */
    public static function split(array $widths, int $room, int $moreWidth = self::MORE_WIDTH, int $gap = self::GAP): int
    {
        $count = count($widths);

        if ($count === 0 || $room <= 0) {
            return $count;
        }

        $natural = array_sum($widths) + $gap * ($count - 1);

        if ($natural <= $room) {
            return $count;
        }

        /* Something has to move, so More has to be affordable before it is chosen: its own
           width plus the seam in front of it. Fitting first and discovering afterwards that
           there was no room left for the pill is the one way this row can hide navigation
           entirely. */
        $budget = $room - $moreWidth - $gap;

        $used = 0;
        $fit = 0;

        foreach ($widths as $width) {
            $step = $used + $width + ($used > 0 ? $gap : 0);

            if ($step > $budget) {
                break;
            }

            $used = $step;
            $fit++;
        }

        return $fit;
    }
}
