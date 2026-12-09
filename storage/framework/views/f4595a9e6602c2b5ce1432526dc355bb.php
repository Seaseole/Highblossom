<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label' => '',
    'icon' => null,
    'open' => false,
    'hasActive' => false,
    'mobile' => false,
    'urls' => [],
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
    'label' => '',
    'icon' => null,
    'open' => false,
    'hasActive' => false,
    'mobile' => false,
    'urls' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    // The rail collapses to an 80px column, and only the desktop half of the shell ever does:
    // the drawer is a fixed 256px. These two rules are the whole of that difference, applied
    // from the `mobile` prop rather than baked into the shared markup.
    $hideOnRail = $mobile ? '' : 'sidebar-collapsed:lg:hidden';
    $centerOnRail = $mobile ? '' : 'sidebar-collapsed:lg:mx-auto';

    /* A branch is lit when it owns the page. Spelled out per child URL rather than looked up
       through a helper, because a `$store` or `$current` token written into a static attribute
       is compiled as a PHP variable — the same trap that shapes the row component. Bare
       identifiers resolve through Alpine's scope; `this.` depends on how Alpine happened to
       bind the receiver for this particular directive. */
    $litExpression = trim(
        ($urls === [] ? '' : 'serverHasActive || ').
        implode(' || ', array_map(
            fn (string $url) => "litPaths.includes('{$url}')",
            $urls,
        )),
    ) ?: 'serverHasActive';
?>


<div
    class="space-y-1"
    x-data="adminNavGroup({ key: '<?php echo e($label); ?>', open: <?php echo e($open ? 'true' : 'false'); ?>, serverHasActive: <?php echo e($hasActive ? 'true' : 'false'); ?>, rail: <?php echo e($mobile ? 'false' : 'true'); ?> })"
>
    <button
        type="button"
        @click="toggle()"
        :aria-expanded="open.toString()"
        aria-label="<?php echo e($label); ?> section"
        title="<?php echo e($label); ?>"
        class="admin-nav-heading"
        :class="{ 'admin-nav-active': <?php echo e($litExpression); ?>, 'text-gray-900': <?php echo e($litExpression); ?> }"
    >
        
        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => $icon,'size' => 'sm','class' => 'shrink-0 '.e($centerOnRail).'','variant' => 'solid','xShow' => ''.e($litExpression).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon),'size' => 'sm','class' => 'shrink-0 '.e($centerOnRail).'','variant' => 'solid','x-show' => ''.e($litExpression).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $attributes = $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $component = $__componentOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => $icon,'size' => 'sm','class' => 'shrink-0 '.e($centerOnRail).'','variant' => 'outline','xShow' => '! ('.e($litExpression).')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon),'size' => 'sm','class' => 'shrink-0 '.e($centerOnRail).'','variant' => 'outline','x-show' => '! ('.e($litExpression).')']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $attributes = $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $component = $__componentOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>

        <span class="flex-1 text-left <?php echo e($hideOnRail); ?>"><?php echo e($label); ?></span>

        <svg
            class="size-3 shrink-0 transition-transform duration-200 <?php echo e($hideOnRail); ?>"
            :class="open ? 'rotate-180' : ''"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
            aria-hidden="true"
        ><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
    </button>

    
    <div
        x-show="open"
        x-collapse.duration.200ms
        <?php if(! $open): ?> style="display: none" <?php endif; ?>
        class="<?php echo e($hideOnRail); ?>"
    >
        <div class="admin-nav-tree space-y-1 pb-1">
            <?php echo e($slot); ?>

        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/admin/sidebar/group.blade.php ENDPATH**/ ?>