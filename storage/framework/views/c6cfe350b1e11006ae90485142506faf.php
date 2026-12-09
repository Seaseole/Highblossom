
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'href' => null,
    'size' => 'sm',
    'tone' => 'accent',
    'underline' => false,
    'external' => false,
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
    'size' => 'sm',
    'tone' => 'accent',
    'underline' => false,
    'external' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $sizes = [
        'xs' => 'text-ui-xs',
        'sm' => 'text-ui-sm',
        'md' => 'text-ui-md',
    ];

    $tones = [
        'accent' => 'text-ui-link hover:text-ui-link-hover',
        'muted' => 'text-ui-muted hover:text-ui-text',
        'strong' => 'text-ui-text hover:text-ui-link',
    ];

    $classes = 'inline-flex items-center gap-1.5 rounded-ui-xs font-medium transition-colors '
        .($sizes[$size] ?? $sizes['sm']).' '
        .($tones[$tone] ?? $tones['accent']).' '
        .($underline ? 'underline decoration-ui-line underline-offset-4 hover:decoration-current' : '');
?>

<a
    <?php if($href): ?> href="<?php echo e($href); ?>" <?php endif; ?>
    <?php if($external): ?> target="_blank" rel="noopener noreferrer" <?php endif; ?>
    <?php echo e($attributes->class($classes)); ?>

><?php echo e($slot); ?></a>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/ui/link.blade.php ENDPATH**/ ?>