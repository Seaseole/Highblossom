
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'size' => 'md',
    'class' => '',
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
    'size' => 'md',
    'class' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $stored = $settings->get('business_logo', '');

    $src = $stored ? media_url($stored) : asset('favicon.svg');

    $sizes = [
        'sm' => 'size-7',
        'md' => 'size-9',
        'lg' => 'size-12',
        'xl' => 'size-14',
    ];
?>

<img
    src="<?php echo e($src); ?>"
    alt=""
    role="presentation"
    width="56"
    height="56"
    class="shrink-0 object-contain <?php echo e($sizes[$size] ?? $sizes['md']); ?> <?php echo e($class); ?>"
    <?php echo e($attributes->except(['size', 'class'])); ?>

/>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/ui/brand-mark.blade.php ENDPATH**/ ?>