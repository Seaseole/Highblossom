@props([
    'cycle' => 9,
])

{{--
    Advanced 3D perspective wave particle field: a flowing harmonic surface of particles with
    multi-octave wave interference, smooth depth-based scaling, crest accent highlights, and
    gentle pointer-reactive ripples. Colours come from the site tokens and are re-read when
    the theme changes. Reduced motion paints a single still frame.
--}}
<canvas
    data-error-field
    data-cycle="{{ (float) $cycle }}"
    aria-hidden="true"
    {{ $attributes->merge(['class' => 'error-field absolute inset-0 h-full w-full']) }}
></canvas>

<script>
    (function () {
        var canvas = document.querySelector('[data-error-field]');
        var ctx = canvas && canvas.getContext ? canvas.getContext('2d') : null;

        if (!ctx) {
            return;
        }

        var root = document.documentElement;
        var reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
        var W = 0, H = 0, dpr = 1;
        var ink = '#1a1414', accent = '#dc2626', dark = false, raf = 0;

        // Smooth time & pointer state
        var simTime = 0;
        var lastNow = 0;
        var pointer = { x: 0, y: 0, tx: 0, ty: 0, active: 0, tActive: 0 };

        function smooth(a, b, v) {
            var t = Math.min(1, Math.max(0, (v - a) / (b - a)));
            return t * t * (3 - 2 * t);
        }

        function readColours() {
            var style = getComputedStyle(root);
            ink = style.getPropertyValue('--color-site-text').trim() || ink;
            accent = style.getPropertyValue('--color-site-accent').trim() || accent;
            dark = root.classList.contains('dark');
        }

        function resize() {
            dpr = Math.min(window.devicePixelRatio || 1, 2);
            W = canvas.clientWidth;
            H = canvas.clientHeight;
            canvas.width = Math.round(W * dpr);
            canvas.height = Math.round(H * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        }

        // Gentle pointer tracking (window-level since canvas is pointer-events-none)
        window.addEventListener('pointermove', function (e) {
            if (!W || !H) {
                return;
            }
            pointer.tx = (e.clientX / W) * 2 - 1;
            pointer.ty = (e.clientY / H) * 2 - 1;
            pointer.tActive = 1;
        }, { passive: true });

        window.addEventListener('pointerleave', function () {
            pointer.tActive = 0;
        }, { passive: true });

        var LEVELS = 10;

        function draw(t) {
            if (!W || !H) {
                return;
            }

            // Smoothly interpolate pointer state
            pointer.x += (pointer.tx - pointer.x) * 0.06;
            pointer.y += (pointer.ty - pointer.y) * 0.06;
            pointer.active += (pointer.tActive - pointer.active) * 0.04;

            ctx.clearRect(0, 0, W, H);

            // Responsive micro-dot matrix spacing
            var spacing = W < 640 ? 15 : 18;
            var cols = Math.ceil(W / spacing) + 2;
            var rows = Math.ceil(H / spacing) + 2;
            var offsetX = (W - (cols - 1) * spacing) * 0.5;
            var offsetY = (H - (rows - 1) * spacing) * 0.5;

            var cx = W * 0.5;
            var cy = H * 0.46;
            var maxAlpha = dark ? 0.48 : 0.44;

            // Pre-allocate Path2D buckets for smooth alpha gradations (ink + accent crests)
            var inkPaths = [];
            var accentPaths = [];
            var i;
            for (i = 0; i < LEVELS; i++) {
                inkPaths.push(new Path2D());
                accentPaths.push(new Path2D());
            }

            for (var r = 0; r < rows; r++) {
                var baseY = offsetY + r * spacing;

                for (var c = 0; c < cols; c++) {
                    var baseX = offsetX + c * spacing;

                    // Multi-octave harmonic wave interference for smooth, flowing matrix motion
                    var w1 = Math.sin(baseX * 0.012 - t * 1.15) * Math.cos(baseY * 0.011 + t * 0.75);
                    var w2 = Math.sin((baseX * 0.008 + baseY * 0.009) - t * 0.95) * 0.6;
                    var dist = Math.hypot(baseX - cx, baseY - cy);
                    var w3 = Math.sin(dist * 0.014 - t * 1.45) * 0.45;
                    var w4 = Math.cos(baseX * 0.018 - baseY * 0.014 + t * 0.6) * 0.25;

                    // Gentle pointer-reactive ripple
                    var px = (pointer.x * 0.5 + 0.5) * W;
                    var py = (pointer.y * 0.5 + 0.5) * H;
                    var pDist = Math.hypot(baseX - px, baseY - py);
                    var pRipple = pointer.active * Math.exp(-pDist * 0.0045) * Math.sin(pDist * 0.035 - t * 4.2) * 0.55;

                    var wave = (w1 + w2 + w3 + w4) / 2.3 + pRipple; // roughly -1 .. 1
                    var h01 = Math.min(1, Math.max(0, (wave + 1) * 0.5));

                    // Subtle vertical wave displacement while preserving the crisp micro-dot matrix
                    var sx = baseX;
                    var sy = baseY - wave * 6.5;

                    // Radial vignette
                    var nx = (sx - cx) / (W * 0.5);
                    var ny = (sy - cy) / (H * 0.5);
                    var radial = Math.hypot(nx, ny);
                    var edgeFade = 1 - smooth(0.88, 1.45, radial);

                    var alpha = (0.16 + 0.84 * h01) * edgeFade;
                    if (alpha < 0.03) {
                        continue;
                    }

                    // Micro-dot radius: fine and crisp, pulsing gently on wave crests
                    var radius = 0.75 + 0.95 * h01;
                    var lvl = Math.min(LEVELS - 1, Math.floor(alpha * LEVELS));

                    if (h01 > 0.74) {
                        accentPaths[lvl].moveTo(sx + radius, sy);
                        accentPaths[lvl].arc(sx, sy, radius, 0, 6.2831853);
                    } else {
                        inkPaths[lvl].moveTo(sx + radius, sy);
                        inkPaths[lvl].arc(sx, sy, radius, 0, 6.2831853);
                    }
                }
            }

            ctx.fillStyle = ink;
            for (i = 0; i < LEVELS; i++) {
                ctx.globalAlpha = ((i + 0.5) / LEVELS) * maxAlpha;
                ctx.fill(inkPaths[i]);
            }

            ctx.fillStyle = accent;
            for (i = 0; i < LEVELS; i++) {
                ctx.globalAlpha = ((i + 0.5) / LEVELS) * maxAlpha * 1.25;
                ctx.fill(accentPaths[i]);
            }

            ctx.globalAlpha = 1;
        }

        function loop(now) {
            if (!lastNow) {
                lastNow = now;
            }
            // Clamp delta time so tab-switching never causes a jump
            var dt = Math.min(0.05, Math.max(0, (now - lastNow) / 1000));
            lastNow = now;
            simTime += dt;

            draw(simTime);
            raf = requestAnimationFrame(loop);
        }

        function start() {
            cancelAnimationFrame(raf);
            lastNow = 0;
            readColours();
            resize();

            if (reduced.matches) {
                draw(2.4);
            } else {
                raf = requestAnimationFrame(loop);
            }
        }

        var timer;
        window.addEventListener('resize', function () {
            clearTimeout(timer);
            timer = setTimeout(start, 120);
        });

        if (window.MutationObserver) {
            new MutationObserver(function () {
                readColours();

                if (reduced.matches) {
                    draw(2.4);
                }
            }).observe(root, { attributes: true, attributeFilter: ['class', 'data-theme', 'data-mode'] });
        }

        if (reduced.addEventListener) {
            reduced.addEventListener('change', start);
        }

        start();
    })();
</script>
