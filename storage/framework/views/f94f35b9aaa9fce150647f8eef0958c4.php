<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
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
    class="admin-nav-scroll flex-1 space-y-2 overflow-y-auto overscroll-contain p-4"
    role="navigation"
    aria-label="Admin navigation"
>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = \App\Support\AdminSidebar::render(request()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal03a2a880402cffc95e39cc3fa40a3bc0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal03a2a880402cffc95e39cc3fa40a3bc0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.sidebar.group','data' => ['label' => $groupData['label'],'icon' => $groupData['icon'],'open' => $groupData['open'],'hasActive' => $groupData['hasActive'],'mobile' => $mobile,'urls' => collect($groupData['items'])->pluck('url')->all()]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidebar.group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($groupData['label']),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($groupData['icon']),'open' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($groupData['open']),'has-active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($groupData['hasActive']),'mobile' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($mobile),'urls' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(collect($groupData['items'])->pluck('url')->all())]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $groupData['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalcd8aa5ebe30df6fb633c4acbc247f961 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd8aa5ebe30df6fb633c4acbc247f961 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.sidebar.item','data' => ['label' => $item['label'],'url' => $item['url'],'icon' => $item['icon'],'child' => count($groupData['items']) > 1,'serverActive' => $item['active'],'badgeCount' => $item['badge']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidebar.item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['label']),'url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['url']),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['icon']),'child' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(count($groupData['items']) > 1),'server-active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['active']),'badge-count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['badge'])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd8aa5ebe30df6fb633c4acbc247f961)): ?>
<?php $attributes = $__attributesOriginalcd8aa5ebe30df6fb633c4acbc247f961; ?>
<?php unset($__attributesOriginalcd8aa5ebe30df6fb633c4acbc247f961); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd8aa5ebe30df6fb633c4acbc247f961)): ?>
<?php $component = $__componentOriginalcd8aa5ebe30df6fb633c4acbc247f961; ?>
<?php unset($__componentOriginalcd8aa5ebe30df6fb633c4acbc247f961); ?>
<?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal03a2a880402cffc95e39cc3fa40a3bc0)): ?>
<?php $attributes = $__attributesOriginal03a2a880402cffc95e39cc3fa40a3bc0; ?>
<?php unset($__attributesOriginal03a2a880402cffc95e39cc3fa40a3bc0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal03a2a880402cffc95e39cc3fa40a3bc0)): ?>
<?php $component = $__componentOriginal03a2a880402cffc95e39cc3fa40a3bc0; ?>
<?php unset($__componentOriginal03a2a880402cffc95e39cc3fa40a3bc0); ?>
<?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <p class="px-3 py-6 text-center text-sm text-gray-400 dark:text-gray-500">
            No navigation items available.
        </p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/admin/sidebar/nav.blade.php ENDPATH**/ ?>