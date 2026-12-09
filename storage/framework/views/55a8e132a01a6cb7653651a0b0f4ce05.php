<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'href' => null,
    'prefetch' => false,
    'spa' => true,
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
    'href' => null,
    'prefetch' => false,
    'spa' => true,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    // Livewire already refuses cross-origin, non-http and target/downloaded links
    // natively, so the only thing that has to be filtered here is a hand-typed href
    // that was never meant to be swapped in place: a bare fragment, or a tel:/mailto:.
    $scheme = $href !== null && $href !== '' ? parse_url($href, PHP_URL_SCHEME) : null;
    $host = $href !== null && $href !== '' ? parse_url($href, PHP_URL_HOST) : null;

    $navigable = $spa
        && filled($href)
        && !str_starts_with($href, '#')
        && ($scheme === null || in_array(strtolower($scheme), ['http', 'https'], true))
        && ($host === null || $host === parse_url((string) config('app.url'), PHP_URL_HOST))
        && !$attributes->has('target')
        && !$attributes->has('download');
?>

<a
    href="<?php echo e($href); ?>"
    <?php if($navigable): ?> wire:navigate<?php echo e($prefetch ? '.hover' : ''); ?> <?php endif; ?>
    <?php echo e($attributes); ?>

><?php echo e($slot); ?></a>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/site/link.blade.php ENDPATH**/ ?>