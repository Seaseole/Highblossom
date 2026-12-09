
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'items' => [],
    'variant' => 'chips',
    'bind' => null,
    'run' => null,
    'event' => 'ai-suggestion:selected',
    'onSelect' => null,
    'label' => 'AI suggestions',
    'title' => null,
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
    'items' => [],
    'variant' => 'chips',
    'bind' => null,
    'run' => null,
    'event' => 'ai-suggestion:selected',
    'onSelect' => null,
    'label' => 'AI suggestions',
    'title' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $variant = in_array($variant, ['cards', 'chips', 'list'], true) ? $variant : 'chips';

    // A row is a plain label string or the array shape documented above.
    $rows = array_values(array_filter(
        array_map(fn ($item) => is_string($item) ? ['label' => $item] : (array) $item, $items),
        fn ($row) => ($row['label'] ?? '') !== ''
    ));
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($rows) > 0 || $bind): ?>
    <div <?php echo e($attributes->class('ui-ai-sug w-full')); ?><?php if($onSelect): ?> x-on:<?php echo e($event); ?>="<?php echo e($onSelect); ?>" <?php endif; ?>>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($title): ?>
            <p class="mb-2 text-ui-xs font-medium uppercase tracking-[0.08em] text-ui-muted"><?php echo e($title); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php
            // Quote-safe :key — no interior double quotes, no arrow functions.
            // A duplicated label still gets a unique key via the index prefix.
            $xForKey = "index + ':' + (typeof item === 'object' ? (item.label ?? '') : item)";

            // Hosts with a fetch counter pass it here so a repeat batch that
            // returns the same labels remounts the rows and the CSS entrance
            // plays again, exactly like the old run-prefixed keys did.
            if ($run) {
                $xForKey = $run.' + \':\' + '.$xForKey;
            }
            $groupClass = match ($variant) {
                'cards' => 'ui-ai-sug-cards',
                'list' => 'w-full',
                default => 'ui-ai-sug-chips flex flex-wrap gap-2',
            };
        ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($variant === 'list'): ?>
            <ul class="<?php echo e($groupClass); ?>" role="group" aria-label="<?php echo e($label); ?>" data-ai-suggestion-event="<?php echo e($event); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.suggestions.item','data' => ['item' => $row,'variant' => 'list','index' => $index,'bind' => $bind]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.suggestions.item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['item' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($row),'variant' => 'list','index' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($index),'bind' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($bind)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5)): ?>
<?php $attributes = $__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5; ?>
<?php unset($__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5)): ?>
<?php $component = $__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5; ?>
<?php unset($__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5); ?>
<?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bind): ?>
                    <template x-for="(item, index) in <?php echo e($bind); ?>" :key="<?php echo e($xForKey); ?>">
                        <?php if (isset($component)) { $__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.suggestions.item','data' => ['variant' => 'list','reactive' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.suggestions.item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'list','reactive' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5)): ?>
<?php $attributes = $__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5; ?>
<?php unset($__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5)): ?>
<?php $component = $__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5; ?>
<?php unset($__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5); ?>
<?php endif; ?>
                    </template>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </ul>
        <?php else: ?>
            <div class="<?php echo e($groupClass); ?>" role="group" aria-label="<?php echo e($label); ?>" data-ai-suggestion-event="<?php echo e($event); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.suggestions.item','data' => ['item' => $row,'variant' => $variant,'index' => $index,'bind' => $bind]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.suggestions.item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['item' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($row),'variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($variant),'index' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($index),'bind' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($bind)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5)): ?>
<?php $attributes = $__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5; ?>
<?php unset($__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5)): ?>
<?php $component = $__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5; ?>
<?php unset($__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5); ?>
<?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bind): ?>
                    <template x-for="(item, index) in <?php echo e($bind); ?>" :key="<?php echo e($xForKey); ?>">
                        <?php if (isset($component)) { $__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.suggestions.item','data' => ['variant' => $variant,'reactive' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.suggestions.item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($variant),'reactive' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5)): ?>
<?php $attributes = $__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5; ?>
<?php unset($__attributesOriginalb2f4b10a18153fe3f66b5c81c391f6d5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5)): ?>
<?php $component = $__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5; ?>
<?php unset($__componentOriginalb2f4b10a18153fe3f66b5c81c391f6d5); ?>
<?php endif; ?>
                    </template>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/ui/suggestions.blade.php ENDPATH**/ ?>