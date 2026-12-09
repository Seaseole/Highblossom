
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'tone' => 'surface',
    'padding' => 'md',
    'as' => 'div',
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
    'tone' => 'surface',
    'padding' => 'md',
    'as' => 'div',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $tones = [
        'surface' => 'bg-ui-surface border-ui-line shadow-ui-card',
        'raised' => 'bg-ui-surface-raised border-ui-line shadow-ui-xs',
        'plain' => 'border-transparent bg-transparent',
    ];

    $paddings = [
        'none' => '',
        'sm' => 'p-5',
        'md' => 'p-6 sm:p-8',
        'lg' => 'p-8 sm:p-10',
    ];
?>

<<?php echo e($as); ?> <?php echo e($attributes->class('rounded-ui-lg border '.($tones[$tone] ?? $tones['surface']).' '.($paddings[$padding] ?? $paddings['md']))); ?>>
    <?php echo e($slot); ?>

</<?php echo e($as); ?>>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/ui/card.blade.php ENDPATH**/ ?>