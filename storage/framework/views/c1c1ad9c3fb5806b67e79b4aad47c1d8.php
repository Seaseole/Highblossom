<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'logoUrl' => null,
    'companyName' => '',
    'mobile' => false,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'logoUrl' => null,
    'companyName' => '',
    'mobile' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>


<div
    class="flex h-16 shrink-0 items-center border-b border-gray-100 px-6 <?php echo e($mobile ? '' : 'sidebar-collapsed:lg:px-4'); ?> dark:border-white/5"
    <?php if(! $mobile): ?> role="region" aria-label="Company" <?php endif; ?>
>
    <a href="/" class="flex items-center gap-3" aria-label="<?php echo e($companyName); ?>, go to homepage">
        
        <div class="relative flex aspect-square size-8 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-gray-900 text-white dark:bg-white dark:text-gray-900">
            <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
            </svg>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logoUrl): ?>
                <img src="<?php echo e($logoUrl); ?>" alt="" role="presentation" class="absolute inset-0 size-full object-cover" onerror="this.remove()" />
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <span class="font-semibold text-gray-900 <?php echo e($mobile ? '' : 'sidebar-collapsed:lg:hidden'); ?> dark:text-white"><?php echo e($companyName); ?></span>
    </a>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mobile): ?>
        
        <button
            id="sidebar-close-btn"
            @click="$store.mobileMenu.close()"
            x-ref="closeBtn"
            class="ml-auto flex size-9 items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 hover:text-gray-700 lg:hidden dark:hover:bg-white/5 dark:hover:text-white"
            aria-label="Close navigation"
        >
            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/admin/sidebar/brand.blade.php ENDPATH**/ ?>