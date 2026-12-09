<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'companyName' => '',
    'group' => null,
    'label' => null,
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
    'companyName' => '',
    'group' => null,
    'label' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>


<p class="admin-bar-context flex min-w-0 items-center gap-2 pl-1 sm:pl-2">
    <span class="sr-only">Current page</span>

    <span class="hidden min-w-0 shrink items-center gap-2 lg:flex dark:text-gray-100">
        <span class="truncate text-sm font-semibold text-gray-900 dark:text-white"><?php echo e($companyName); ?></span>
        <span class="admin-bar-sep" aria-hidden="true"></span>
    </span>

    <span
        x-show="$store.adminNav.context.group"
        class="hidden shrink-0 items-center gap-2 text-sm text-gray-500 md:flex dark:text-gray-400"
    >
        
        <span class="admin-bar-context-group admin-bar-context-page" x-text="$store.adminNav.context.group"><?php echo e($group); ?></span>
        <span aria-hidden="true" class="admin-bar-context-page">/</span>
    </span>

    <span class="truncate text-sm font-semibold text-gray-900 dark:text-white" aria-current="page" x-text="$store.adminNav.context.label"><?php echo e($label); ?></span>
</p>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/admin/topbar/context.blade.php ENDPATH**/ ?>