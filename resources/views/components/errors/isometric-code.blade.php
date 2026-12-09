@props([
    'code' => '404',
    'echo' => true,
])

@php
    /*
     * The status code as a drafted isometric block: real 30-degree projection, digits built
     * from a 3x5 grid of extruded cells, so the glyphs are geometry rather than text and
     * never depend on a font having loaded. Only the visible faces of each cell are drawn,
     * back to front, with creases, an inset contour on the top face, a floating hover with a
     * flat ground shadow, plumb lines to the ground, and a dashed ghost echo up and to the right.
     */
    $digits = preg_replace('/\D/', '', (string) $code);
    $digits = $digits === '' ? '500' : substr($digits, 0, 4);

    $font = [
        '0' => ['111', '101', '101', '101', '111'],
        '1' => ['010', '110', '010', '010', '111'],
        '2' => ['111', '001', '111', '100', '111'],
        '3' => ['111', '001', '111', '001', '111'],
        '4' => ['101', '101', '111', '001', '001'],
        '5' => ['111', '100', '111', '001', '111'],
        '6' => ['111', '100', '111', '101', '111'],
        '7' => ['111', '001', '001', '001', '001'],
        '8' => ['111', '101', '111', '101', '111'],
        '9' => ['111', '101', '111', '001', '111'],
    ];

    /* Footprint: one entry per filled cell, digits one empty column apart. */
    $cells = [];
    $col = 0;
    foreach (str_split($digits) as $digit) {
        foreach ($font[$digit] as $row => $bits) {
            foreach (str_split($bits) as $i => $bit) {
                if ($bit === '1') {
                    $cells[($col + $i) . ',' . $row] = [$col + $i, $row];
                }
            }
        }
        $col += 4;
    }
    $cols = $col - 1;
    $rows = 5;

    /* Painter's order: back to front along the view direction. */
    uasort($cells, fn ($a, $b) => [$a[0] + $a[1], $a[0]] <=> [$b[0] + $b[1], $b[0]]);

    $has = fn ($x, $y) => isset($cells[$x . ',' . $y]);

    $bb = [INF, INF, -INF, -INF];
    $n = fn ($v) => rtrim(rtrim(number_format($v, 1, '.', ''), '0'), '.');

    /* Isometric projection of a lattice point, recorded into the bounding box. */
    $P = function ($x, $y, $z, $o) use (&$bb, $n) {
        $px = $o['ox'] + ($x - $y) * 0.8660254 * $o['u'];
        $py = $o['oy'] + ($x + $y) * 0.5 * $o['u'] - $z * $o['u'];
        $bb = [min($bb[0], $px), min($bb[1], $py), max($bb[2], $px), max($bb[3], $py)];

        return $n($px) . ' ' . $n($py);
    };

    $height = 1.4;
    $lift = 2.4;
    $zb = $lift;
    $zt = $lift + $height;

    $main = ['ox' => $rows * 0.8660254 * 22 + 12, 'oy' => 118, 'u' => 22];
    $ghost = ['ox' => $main['ox'] + $cols * 0.8660254 * 22 * 0.5 + 4, 'oy' => $main['oy'] - 84, 'u' => 11];

    /* Solid (or dashed ghost) block: returns [fills-and-creases, top outline segments, top quads]. */
    $block = function ($o, $dash) use ($cells, $has, $P, $zb, $zt) {
        $fills = '';
        $outline = '';
        $quads = '';
        $dashAttr = $dash ? ' stroke-dasharray="3 4"' : '';

        foreach ($cells as [$x, $y]) {
            $right = ! $has($x + 1, $y);
            $left = ! $has($x, $y + 1);
            $creases = '';

            if ($right) {
                $fills .= '<path class="fill-error-block-right stroke-error-block-right" stroke-width=".6" stroke-linejoin="round" d="M' . $P($x + 1, $y, $zt, $o) . 'L' . $P($x + 1, $y + 1, $zt, $o) . 'L' . $P($x + 1, $y + 1, $zb, $o) . 'L' . $P($x + 1, $y, $zb, $o) . 'Z"/>';
                $creases .= 'M' . $P($x + 1, $y, $zb, $o) . 'L' . $P($x + 1, $y + 1, $zb, $o);

                if (! ($has($x, $y - 1) && ! $has($x + 1, $y - 1))) {
                    $creases .= 'M' . $P($x + 1, $y, $zt, $o) . 'L' . $P($x + 1, $y, $zb, $o);
                }
                if (! ($has($x, $y + 1) && ! $has($x + 1, $y + 1))) {
                    $creases .= 'M' . $P($x + 1, $y + 1, $zt, $o) . 'L' . $P($x + 1, $y + 1, $zb, $o);
                }
            }

            if ($left) {
                $fills .= '<path class="fill-error-block-left stroke-error-block-left" stroke-width=".6" stroke-linejoin="round" d="M' . $P($x, $y + 1, $zt, $o) . 'L' . $P($x + 1, $y + 1, $zt, $o) . 'L' . $P($x + 1, $y + 1, $zb, $o) . 'L' . $P($x, $y + 1, $zb, $o) . 'Z"/>';
                $creases .= 'M' . $P($x, $y + 1, $zb, $o) . 'L' . $P($x + 1, $y + 1, $zb, $o);

                if (! ($has($x - 1, $y) && ! $has($x - 1, $y + 1))) {
                    $creases .= 'M' . $P($x, $y + 1, $zt, $o) . 'L' . $P($x, $y + 1, $zb, $o);
                }
                if (! $right && ! ($has($x + 1, $y) && ! $has($x + 1, $y + 1))) {
                    $creases .= 'M' . $P($x + 1, $y + 1, $zt, $o) . 'L' . $P($x + 1, $y + 1, $zb, $o);
                }
            }

            $top = 'M' . $P($x, $y, $zt, $o) . 'L' . $P($x + 1, $y, $zt, $o) . 'L' . $P($x + 1, $y + 1, $zt, $o) . 'L' . $P($x, $y + 1, $zt, $o) . 'Z';
            $quads .= $top;
            $fills .= '<path class="fill-error-block-top stroke-error-block-top" stroke-width=".6" stroke-linejoin="round" d="' . $top . '"/>';

            if ($creases !== '') {
                $fills .= '<path class="stroke-error-ink-faint" fill="none" stroke-width="1" stroke-linecap="round" vector-effect="non-scaling-stroke"' . $dashAttr . ' d="' . $creases . '"/>';
            }

            if (! $has($x - 1, $y)) {
                $outline .= 'M' . $P($x, $y, $zt, $o) . 'L' . $P($x, $y + 1, $zt, $o);
            }
            if (! $has($x + 1, $y)) {
                $outline .= 'M' . $P($x + 1, $y, $zt, $o) . 'L' . $P($x + 1, $y + 1, $zt, $o);
            }
            if (! $has($x, $y - 1)) {
                $outline .= 'M' . $P($x, $y, $zt, $o) . 'L' . $P($x + 1, $y, $zt, $o);
            }
            if (! $has($x, $y + 1)) {
                $outline .= 'M' . $P($x, $y + 1, $zt, $o) . 'L' . $P($x + 1, $y + 1, $zt, $o);
            }
        }

        return [$fills, $outline, $quads];
    };

    /* Footprint corners the plumb lines hang from: the silhouette extremes. */
    $vertices = [];
    foreach ($cells as [$x, $y]) {
        foreach ([[$x, $y], [$x + 1, $y], [$x, $y + 1], [$x + 1, $y + 1]] as $v) {
            $vertices[$v[0] . ',' . $v[1]] = $v;
        }
    }
    $pick = function (callable $score) use ($vertices) {
        $best = null;
        $bestScore = null;
        foreach ($vertices as $v) {
            $s = $score($v);
            if ($bestScore === null || $s > $bestScore) {
                $bestScore = $s;
                $best = $v;
            }
        }

        return $best;
    };
    $plumbs = [
        $pick(fn ($v) => [-($v[0] - $v[1]), $v[1]]),
        $pick(fn ($v) => [$v[0] - $v[1], -$v[1]]),
        $pick(fn ($v) => [$v[0] + $v[1], $v[0]]),
        $pick(fn ($v) => $v[0] <= $cols / 2 ? [$v[0] + $v[1], -$v[0]] : [-INF, 0]),
    ];
    $plumbs = array_values(array_unique(array_map(fn ($v) => $v[0] . ',' . $v[1], $plumbs)));

    $uid = 'iso-' . substr(md5($digits . $cols), 0, 8);
    $body = '';

    /* 1. The distant echo, dashed and quiet, with its own leader. */
    if ($echo) {
        [$gFills, , ] = $block($ghost, true);
        $body .= '<g class="error-float error-float-echo" opacity=".55">' . $gFills . '</g>';
        $body .= '<path class="stroke-error-ink-faint" fill="none" stroke-width="1" stroke-dasharray="3 4" stroke-linecap="round" vector-effect="non-scaling-stroke" d="M' . $P($cols, 0, $zt, $main) . 'L' . $P(0, $rows, $zb, $ghost) . '"/>';
    }

    /* 2. Ground shadow: the footprint dropped straight down, flat. */
    $shadow = '';
    foreach ($cells as [$x, $y]) {
        $shadow .= 'M' . $P($x, $y, 0, $main) . 'L' . $P($x + 1, $y, 0, $main) . 'L' . $P($x + 1, $y + 1, 0, $main) . 'L' . $P($x, $y + 1, 0, $main) . 'Z';
    }
    $body .= '<path class="fill-error-block-shadow stroke-error-block-shadow" stroke-width=".6" stroke-linejoin="round" d="' . $shadow . '"/>';

    /* 3. Plumb lines and ground markers. The block is drawn over their upper ends. */
    $plumbPath = '';
    $markPath = '';
    foreach ($plumbs as $key) {
        [$vx, $vy] = array_map('intval', explode(',', $key));
        $plumbPath .= 'M' . $P($vx, $vy, $zb + 0.5, $main) . 'L' . $P($vx, $vy, 0, $main);

        $gx = $main['ox'] + ($vx - $vy) * 0.8660254 * $main['u'];
        $gy = $main['oy'] + ($vx + $vy) * 0.5 * $main['u'];
        $markPath .= 'M' . $n($gx - 4) . ' ' . $n($gy) . 'h8M' . $n($gx) . ' ' . $n($gy - 3) . 'v6';
    }
    $body .= '<path class="stroke-error-ink-faint" fill="none" stroke-width="1" stroke-dasharray="3 4" stroke-linecap="round" vector-effect="non-scaling-stroke" d="' . $plumbPath . '"/>';
    $body .= '<path class="stroke-error-ink" fill="none" stroke-width="1" stroke-linecap="round" vector-effect="non-scaling-stroke" d="' . $markPath . '"/>';

    /* 4. The block itself, with the inset contour clipped to the top face. */
    [$fills, $outline, $quads] = $block($main, false);
    $body .= '<defs><clipPath id="' . $uid . '"><path d="' . $quads . '"/></clipPath></defs>';
    $body .= '<g class="error-float">' . $fills;
    $body .= '<g clip-path="url(#' . $uid . ')" fill="none" stroke-linecap="round" stroke-linejoin="round">'
        . '<path class="stroke-error-ink-faint" stroke-width="9" d="' . $outline . '"/>'
        . '<path class="stroke-error-block-top" stroke-width="7.4" d="' . $outline . '"/></g>';
    $body .= '<path class="stroke-error-ink" fill="none" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" d="' . $outline . '"/></g>';

    $pad = 10;
    $viewBox = $n($bb[0] - $pad) . ' ' . $n($bb[1] - $pad) . ' ' . $n($bb[2] - $bb[0] + 2 * $pad) . ' ' . $n($bb[3] - $bb[1] + 2 * $pad);
@endphp

<svg
    {{ $attributes->merge(['class' => 'h-auto w-full']) }}
    viewBox="{{ $viewBox }}"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    aria-hidden="true"
    focusable="false"
>
    {!! $body !!}
</svg>