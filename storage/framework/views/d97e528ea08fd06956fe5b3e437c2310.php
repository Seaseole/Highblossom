<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'rows' => [],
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
    'rows' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $total = array_sum(array_column($rows, 'count'));
?>


<div class="relative shrink-0" x-data="adminPopover">
    <button
        type="button"
        x-ref="trigger"
        @click="toggle()"
        @keydown.down.prevent="show()"
        @keydown.up.prevent="show(true)"
        :aria-expanded="open.toString()"
        aria-haspopup="menu"
        aria-controls="notifications-menu"
        :aria-label="open ? 'Waiting queues, close' : 'Waiting queues, <?php echo e($total); ?> waiting'"
        title="Waiting for someone"
        class="admin-bar-btn relative inline-flex"
    >
        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'bell','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'bell','size' => 'sm']); ?>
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

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($total > 0): ?>
            
            <span class="admin-bar-count" aria-hidden="true"><?php echo e($total > 99 ? '99+' : $total); ?></span>
            <span class="sr-only"><?php echo e($total); ?> waiting</span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </button>

    
    <div
        id="notifications-menu"
        x-data="{
            width: 256,
            right: 0,
            place() {
                const gutter = 12;
                const bell = this.$el.parentElement.getBoundingClientRect();
                const viewport = document.documentElement.clientWidth;

                this.width = Math.min(256, viewport - gutter * 2);

                // 'right' is how far the panel's right edge sits left of the bell's right edge.
                let right = Math.max(bell.right - (viewport - gutter), 0);

                // If that pushes the left edge past the gutter, slide the panel back to the right.
                const left = bell.right - right - this.width;
                if (left < gutter) {
                    right -= gutter - left;
                }

                this.right = right;
            }
        }"
        x-init="$watch('open', (isOpen) => isOpen && place())"
        @resize.window.debounce.100ms="open && place()"
        @orientationchange.window="open && $nextTick(() => place())"
        :style="{ width: width + 'px', right: right + 'px', minWidth: '0px' }"
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 translate-y-1"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click.outside="close(false)"
        @keydown.escape.window="close()"
        @keydown.down.prevent="move(1)"
        @keydown.up.prevent="move(-1)"
        x-on:livewire:navigated.document="close(false)"
        role="menu"
        aria-label="Waiting queues"
        class="admin-nav-pop admin-bar-pop absolute top-full z-40 mt-2 max-h-[calc(100dvh-5rem)] w-64 space-y-1 overflow-y-auto overscroll-contain"
    >
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <a
                href="<?php echo e($row['url']); ?>"
                wire:navigate.hover
                @click="close(false)"
                role="menuitem"
                class="admin-nav-item"
            >
                <span class="min-w-0 flex-1 truncate"><?php echo e($row['label']); ?></span>
                <span class="admin-nav-badge" aria-hidden="true"><?php echo e($row['count'] > 99 ? '99+' : $row['count']); ?></span>
                <span class="sr-only">(<?php echo e($row['count']); ?> waiting)</span>
            </a>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
</div><?php /**PATH C:\laragon\www\Highblossom\resources\views/components/admin/topbar/notifications.blade.php ENDPATH**/ ?>