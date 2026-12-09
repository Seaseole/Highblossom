<?php
    /* Decided on the server and published below as a class on <html> before the first byte
       paints, which is the only way a chosen layout is never visible as the other one. The two
       shells are not two templates: the rail and the bar both print, and this class decides
       which of the two is standing — so nothing about a mode switch asks the server for a new
       page, and a `wire:navigate` cannot leave the shell disagreeing with the content. */
    $navLayout = \App\Support\AdminNav::layout();
    $navTop = $navLayout === \App\Enums\AdminNavLayout::Top;

    // What the shell can reach, what each row answers to, the counts beside them and which row
    // owns this page — published once here, in the layout, rather than by the rail. See the
    // script below for why that distinction turned out to matter.
    $client = \App\Support\AdminSidebar::clientData(request());
?>
<!DOCTYPE html>

<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" dir="<?php echo e(\App\Support\Locale::direction()); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['admin-nav-top' => $navTop]); ?>">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
    
    <meta name="robots" content="noindex, nofollow" />
    
    <title><?php echo e(filled($title ?? null) ? $title.' - '.config('app.name', 'Laravel') : config('app.name', 'Laravel')); ?></title>
    <?php echo $__env->make('partials.favicons', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <link rel="preload" href="/fonts/geist-400-normal.woff2" as="font" type="font/woff2" crossorigin />
    <link rel="preload" href="/fonts/geist-mono-500-normal.woff2" as="font" type="font/woff2" crossorigin />

    
    <style>
        .safe-area-top {
            padding-top: env(safe-area-inset-top, 0px);
        }
        .safe-area-bottom {
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }
        .safe-area-left {
            padding-left: env(safe-area-inset-left, 0px);
        }
        .safe-area-right {
            padding-right: env(safe-area-inset-right, 0px);
        }
    </style>

    
    <script>
        (function () {
            /* Every class the shell puts on <html> before paint, in one function that both ends of
               the document can call — because a `wire:navigate` takes those classes away with the
               body it replaces, and only <head> survives to be re-run, which it never is. So after
               the first navigation in a session the panel came back light under a dark theme and
               the rail came back wide. The body twin below calls this again on every navigation:
               the same arithmetic, not a second rule to keep in step.

               `theme` and the layout are passed in rather than captured, because the body script
               re-runs with the values of the page that has just arrived. */
            window.adminShellSeed = function (theme, navTop) {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                // Apply class immediately to prevent FOUT
                document.documentElement.classList.toggle(
                    'dark',
                    theme === 'dark' || (theme === 'auto' && prefersDark)
                );

                // Restore the desktop sidebar rail width before paint, so the rail
                // does not re-widen on every full-page admin navigation.
                document.documentElement.classList.toggle(
                    'sidebar-collapsed',
                    localStorage.getItem('sidebarCollapsed') === 'true'
                );

                // Same reason, different key: the keyboard badge has to know whether it is
                // writing ⌘ or Ctrl before the first frame, or every Mac user watches the
                // wrong glyph swap itself out a beat after the bar appears.
                document.documentElement.classList.toggle(
                    'os-mac',
                    /Mac|iPhone|iPad|iPod/.test(navigator.userAgentData?.platform || navigator.platform || '')
                );

                // Which navigation the wide screen wears. Absent means the sidebar, so the default
                // layout needs no class of its own and nothing here has to know how many layouts
                // exist.
                document.documentElement.classList.toggle('admin-nav-top', navTop === true);
            };

            const theme = <?php echo json_encode($theme, 15, 512) ?>;

            window.adminShellSeed(theme, <?php echo json_encode($navTop, 15, 512) ?>);

            // Sync both our key and Flux's key so they stay in agreement
            localStorage.setItem('theme', theme);
            localStorage.setItem('flux.appearance', theme === 'auto' ? 'system' : theme);
        })();
    </script>

    <?php echo $__env->make('partials.cloak', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/admin.js']); ?>

    <noscript>
        
        <style>
            html.admin-nav-top #desktop-sidebar {
                display: flex;
            }

            html.admin-nav-top .admin-bar-menu {
                display: none;
            }

            @media (min-width: 1024px) {
                html.admin-nav-top #mobile-menu-btn {
                    display: inline-flex;
                }
            }
        </style>
    </noscript>
    <script src="<?php echo e(asset('vendor/ckeditor/ckeditor.js')); ?>"></script>

    <style>
        /* Base background colors to prevent flash */
        html {
            background-color: #ffffff; /* White */
        }
        html.dark {
            background-color: #0a0a0f; /* Dark Background */
        }
    </style>
</head>
<body
    class="admin-panel h-dvh overflow-hidden bg-white font-sans text-gray-900 antialiased dark:bg-[#0A0A0F] dark:text-gray-100"
    x-data
    @keydown.escape.window="$store.mobileMenu.close()"
>
    
    
    
    <a href="#admin-content" class="admin-skip">Skip to content</a>

    <div class="flex h-dvh">
        
        <?php app("livewire")->forceAssetInjection(); ?><div x-persist="<?php echo e('admin-sidebar'); ?>">
            <?php if (isset($component)) { $__componentOriginalbebe114f3ccde4b38d7462a3136be045 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbebe114f3ccde4b38d7462a3136be045 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.sidebar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbebe114f3ccde4b38d7462a3136be045)): ?>
<?php $attributes = $__attributesOriginalbebe114f3ccde4b38d7462a3136be045; ?>
<?php unset($__attributesOriginalbebe114f3ccde4b38d7462a3136be045); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbebe114f3ccde4b38d7462a3136be045)): ?>
<?php $component = $__componentOriginalbebe114f3ccde4b38d7462a3136be045; ?>
<?php unset($__componentOriginalbebe114f3ccde4b38d7462a3136be045); ?>
<?php endif; ?>
        </div>

        
        <div class="flex min-w-0 flex-1 flex-col">
            <?php if (isset($component)) { $__componentOriginal232f012cda936a4eb249de3234ccfddd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal232f012cda936a4eb249de3234ccfddd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.topbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.topbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal232f012cda936a4eb249de3234ccfddd)): ?>
<?php $attributes = $__attributesOriginal232f012cda936a4eb249de3234ccfddd; ?>
<?php unset($__attributesOriginal232f012cda936a4eb249de3234ccfddd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal232f012cda936a4eb249de3234ccfddd)): ?>
<?php $component = $__componentOriginal232f012cda936a4eb249de3234ccfddd; ?>
<?php unset($__componentOriginal232f012cda936a4eb249de3234ccfddd); ?>
<?php endif; ?>

            <!-- Main Content -->
            <main id="admin-content" class="admin-main min-h-0 flex-1 overflow-y-auto bg-white dark:bg-[#0A0A0F]">
                <div class="p-4 sm:p-8">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                        <div
                            class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300"
                            role="alert"
                        >
                            <p class="font-medium">
                                The form could not be saved — <?php echo e($errors->count()); ?>

                                <?php echo e(Str::plural('issue', $errors->count())); ?>

                                need<?php echo e($errors->count() === 1 ? 's' : ''); ?> attention:
                            </p>
                            <ul class="mt-2 list-disc space-y-1 pl-5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = array_slice($errors->all(), 0, 10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <li><?php echo e($message); ?></li>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </ul>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->count() > 10): ?>
                                <p class="mt-2"><?php echo e($errors->count() - 10); ?> more not shown.</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('passkey-recovery-banner');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2879916342-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>

                    <?php echo e($slot); ?>

                </div>
            </main>
        </div>
    </div>

    
    <?php if (isset($component)) { $__componentOriginal9cfc3beab136e34fee0ad082864e0174 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9cfc3beab136e34fee0ad082864e0174 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.toaster','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.toaster'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9cfc3beab136e34fee0ad082864e0174)): ?>
<?php $attributes = $__attributesOriginal9cfc3beab136e34fee0ad082864e0174; ?>
<?php unset($__attributesOriginal9cfc3beab136e34fee0ad082864e0174); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9cfc3beab136e34fee0ad082864e0174)): ?>
<?php $component = $__componentOriginal9cfc3beab136e34fee0ad082864e0174; ?>
<?php unset($__componentOriginal9cfc3beab136e34fee0ad082864e0174); ?>
<?php endif; ?>

    
    <?php if (isset($component)) { $__componentOriginalf67e4f2ec7aa47f36308d85b5a29ef69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf67e4f2ec7aa47f36308d85b5a29ef69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.confirm-dialog','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.confirm-dialog'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf67e4f2ec7aa47f36308d85b5a29ef69)): ?>
<?php $attributes = $__attributesOriginalf67e4f2ec7aa47f36308d85b5a29ef69; ?>
<?php unset($__attributesOriginalf67e4f2ec7aa47f36308d85b5a29ef69); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf67e4f2ec7aa47f36308d85b5a29ef69)): ?>
<?php $component = $__componentOriginalf67e4f2ec7aa47f36308d85b5a29ef69; ?>
<?php unset($__componentOriginalf67e4f2ec7aa47f36308d85b5a29ef69); ?>
<?php endif; ?>

    
    <script>
        window.__ADMIN_NAV_BOOT__ = {
            path: <?php echo json_encode(request()->getPathInfo(), 15, 512) ?>,
            active: <?php echo json_encode($client['active'], 15, 512) ?>,
            theme: <?php echo json_encode($client['theme'], 15, 512) ?>,
            themeUrl: <?php echo json_encode(route('admin.theme.store'), 15, 512) ?>,
            navUrl: <?php echo json_encode(route('admin.nav-layout.store'), 15, 512) ?>,
            searchUrl: <?php echo json_encode(route('admin.search'), 15, 512) ?>,
            text: <?php echo json_encode($client['text'], JSON_HEX_TAG | JSON_HEX_AMP, 512) ?>,
            labels: <?php echo json_encode($client['labels'], JSON_HEX_TAG | JSON_HEX_AMP, 512) ?>,
            badges: <?php echo json_encode($client['badges'], JSON_HEX_TAG | JSON_HEX_AMP, 512) ?>,
        };

        window.initAdminNav?.(window.__ADMIN_NAV_BOOT__);
    </script>

    
    <script>
        (function () {
            window.adminShellSeed?.(<?php echo json_encode($theme, 15, 512) ?>, <?php echo json_encode($navTop, 15, 512) ?>);

            // On a first load the store has not been registered yet, and it seeds itself from the
            // class above. On a navigation it is already standing, so it is told to re-read it.
            if (window.Alpine?.store('adminNav')?.syncLayout) {
                window.Alpine.store('adminNav').syncLayout();
            }
        })();
    </script>

    
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('mobileMenu', {
                open: false,

                toggle() {
                    this.open ? this.close() : this.show();
                },

                show() {
                    this.open = true;
                    this.lock();
                    document.getElementById('sidebar-close-btn')?.focus();
                },

                close() {
                    if (! this.open) {
                        return;
                    }

                    this.open = false;
                    this.lock(false);

                    // Hand focus back to the control that opened the drawer, so Tab does
                    // not restart at the top of the document.
                    document.getElementById('mobile-menu-btn')?.focus();
                },

                // Content scrolls inside .admin-main, not the window, so the backdrop has
                // to suspend that scroller — locking <body> would do nothing at all.
                lock(locked = true) {
                    document.querySelector('.admin-main')?.classList.toggle('is-scroll-locked', locked);
                },
            });

            Alpine.store('sidebar', {
                // Seeded from the <html> class applied before paint, so the two
                // can never disagree on first render.
                collapsed: document.documentElement.classList.contains('sidebar-collapsed'),
                toggle() {
                    this.collapsed = !this.collapsed;
                    document.documentElement.classList.toggle('sidebar-collapsed', this.collapsed);
                    localStorage.setItem('sidebarCollapsed', String(this.collapsed));
                },
            });
        });
    </script>

    <?php if (isset($component)) { $__componentOriginal17241dfc9b38bca5242bfc2326a1a5c9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal17241dfc9b38bca5242bfc2326a1a5c9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.media-picker','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('media-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal17241dfc9b38bca5242bfc2326a1a5c9)): ?>
<?php $attributes = $__attributesOriginal17241dfc9b38bca5242bfc2326a1a5c9; ?>
<?php unset($__attributesOriginal17241dfc9b38bca5242bfc2326a1a5c9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal17241dfc9b38bca5242bfc2326a1a5c9)): ?>
<?php $component = $__componentOriginal17241dfc9b38bca5242bfc2326a1a5c9; ?>
<?php unset($__componentOriginal17241dfc9b38bca5242bfc2326a1a5c9); ?>
<?php endif; ?>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <?php app('livewire')->forceAssetInjection(); ?>
<?php echo app('flux')->scripts(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\Highblossom\resources\views\layouts/admin.blade.php ENDPATH**/ ?>