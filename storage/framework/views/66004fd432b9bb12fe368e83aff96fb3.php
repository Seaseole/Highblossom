<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['session', 'isCurrent' => false]));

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

foreach (array_filter((['session', 'isCurrent' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $active = $session->isActive();

    $label = match (true) {
        $isCurrent => 'This device',
        $active => 'Active',
        default => $session->end_reason?->label() ?? 'Ended',
    };

    /* A state is a shape and a word, never a colour. `current` carries a rule as
       well as a tint because it is the one row a person is standing in. */
    $tone = match (true) {
        $isCurrent => 'hb-tag hb-tag--current',
        $active => 'hb-tag hb-tag--active',
        default => 'hb-tag hb-tag--ended',
    };
?>

<span <?php echo e($attributes->merge(['class' => $tone])); ?>>
    <span class="hb-tag__dot" aria-hidden="true"></span><?php echo e($label); ?>

</span>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/admin/session-status.blade.php ENDPATH**/ ?>