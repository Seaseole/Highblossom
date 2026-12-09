<?php
    $user = auth()->user();
    $companyName = \App\Support\AdminSidebar::companyName();
    $context = \App\Support\AdminTopbar::context(request());
    $quickActions = \App\Support\AdminTopbar::permittedQuickActions();
    $notifications = \App\Support\AdminTopbar::notifications();
    $theme = \App\Support\AdminSidebar::theme(request());
?>

<header
    class="admin-bar safe-area-top relative z-30 flex h-14 shrink-0 items-center gap-1 border-b border-gray-200 bg-white px-2 sm:gap-2 sm:px-4 lg:h-16 dark:border-white/10 dark:bg-[#0A0A0F]"
>
    
    <?php app("livewire")->forceAssetInjection(); ?><div x-persist="<?php echo e('admin-topbar'); ?>">
        <?php if (isset($component)) { $__componentOriginal6b9f17be76583657480cf7025eb22a33 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6b9f17be76583657480cf7025eb22a33 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.topbar.toggle','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.topbar.toggle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6b9f17be76583657480cf7025eb22a33)): ?>
<?php $attributes = $__attributesOriginal6b9f17be76583657480cf7025eb22a33; ?>
<?php unset($__attributesOriginal6b9f17be76583657480cf7025eb22a33); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6b9f17be76583657480cf7025eb22a33)): ?>
<?php $component = $__componentOriginal6b9f17be76583657480cf7025eb22a33; ?>
<?php unset($__componentOriginal6b9f17be76583657480cf7025eb22a33); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal7d48237afa692b1fe03c88ff5361868c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7d48237afa692b1fe03c88ff5361868c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.topbar.context','data' => ['companyName' => $companyName,'group' => $context['group'],'label' => $context['label']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.topbar.context'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['company-name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($companyName),'group' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($context['group']),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($context['label'])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7d48237afa692b1fe03c88ff5361868c)): ?>
<?php $attributes = $__attributesOriginal7d48237afa692b1fe03c88ff5361868c; ?>
<?php unset($__attributesOriginal7d48237afa692b1fe03c88ff5361868c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7d48237afa692b1fe03c88ff5361868c)): ?>
<?php $component = $__componentOriginal7d48237afa692b1fe03c88ff5361868c; ?>
<?php unset($__componentOriginal7d48237afa692b1fe03c88ff5361868c); ?>
<?php endif; ?>
    </div>

    
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('admin-bar-menu', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-4166480414-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>

    <?php app("livewire")->forceAssetInjection(); ?><div x-persist="<?php echo e('admin-topbar-tools'); ?>">
        
        <div class="ml-auto flex shrink-0 items-center gap-1">
            <?php if (isset($component)) { $__componentOriginal0e0e55a928256d232b33460b9ff7fdf8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0e0e55a928256d232b33460b9ff7fdf8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.topbar.search','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.topbar.search'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0e0e55a928256d232b33460b9ff7fdf8)): ?>
<?php $attributes = $__attributesOriginal0e0e55a928256d232b33460b9ff7fdf8; ?>
<?php unset($__attributesOriginal0e0e55a928256d232b33460b9ff7fdf8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0e0e55a928256d232b33460b9ff7fdf8)): ?>
<?php $component = $__componentOriginal0e0e55a928256d232b33460b9ff7fdf8; ?>
<?php unset($__componentOriginal0e0e55a928256d232b33460b9ff7fdf8); ?>
<?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($quickActions !== []): ?>
                <?php if (isset($component)) { $__componentOriginala4a6a5502315aaad5e04fb8a8ac1385f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala4a6a5502315aaad5e04fb8a8ac1385f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.topbar.quick-actions','data' => ['actions' => $quickActions]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.topbar.quick-actions'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['actions' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($quickActions)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala4a6a5502315aaad5e04fb8a8ac1385f)): ?>
<?php $attributes = $__attributesOriginala4a6a5502315aaad5e04fb8a8ac1385f; ?>
<?php unset($__attributesOriginala4a6a5502315aaad5e04fb8a8ac1385f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala4a6a5502315aaad5e04fb8a8ac1385f)): ?>
<?php $component = $__componentOriginala4a6a5502315aaad5e04fb8a8ac1385f; ?>
<?php unset($__componentOriginala4a6a5502315aaad5e04fb8a8ac1385f); ?>
<?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notifications !== []): ?>
                <?php if (isset($component)) { $__componentOriginalbdf048477cb1fa792e8952de36a1a05d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbdf048477cb1fa792e8952de36a1a05d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.topbar.notifications','data' => ['rows' => $notifications]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.topbar.notifications'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($notifications)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbdf048477cb1fa792e8952de36a1a05d)): ?>
<?php $attributes = $__attributesOriginalbdf048477cb1fa792e8952de36a1a05d; ?>
<?php unset($__attributesOriginalbdf048477cb1fa792e8952de36a1a05d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbdf048477cb1fa792e8952de36a1a05d)): ?>
<?php $component = $__componentOriginalbdf048477cb1fa792e8952de36a1a05d; ?>
<?php unset($__componentOriginalbdf048477cb1fa792e8952de36a1a05d); ?>
<?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal038f0cf904e646a96ba071c4e0511ab0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal038f0cf904e646a96ba071c4e0511ab0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.topbar.fullscreen','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.topbar.fullscreen'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal038f0cf904e646a96ba071c4e0511ab0)): ?>
<?php $attributes = $__attributesOriginal038f0cf904e646a96ba071c4e0511ab0; ?>
<?php unset($__attributesOriginal038f0cf904e646a96ba071c4e0511ab0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal038f0cf904e646a96ba071c4e0511ab0)): ?>
<?php $component = $__componentOriginal038f0cf904e646a96ba071c4e0511ab0; ?>
<?php unset($__componentOriginal038f0cf904e646a96ba071c4e0511ab0); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal1203da9a654f8904a11e5d8d54aecc8d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1203da9a654f8904a11e5d8d54aecc8d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.topbar.theme-toggle','data' => ['theme' => $theme]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.topbar.theme-toggle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['theme' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($theme)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1203da9a654f8904a11e5d8d54aecc8d)): ?>
<?php $attributes = $__attributesOriginal1203da9a654f8904a11e5d8d54aecc8d; ?>
<?php unset($__attributesOriginal1203da9a654f8904a11e5d8d54aecc8d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1203da9a654f8904a11e5d8d54aecc8d)): ?>
<?php $component = $__componentOriginal1203da9a654f8904a11e5d8d54aecc8d; ?>
<?php unset($__componentOriginal1203da9a654f8904a11e5d8d54aecc8d); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal69b6d043442bd0ae3298c5da07c484e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69b6d043442bd0ae3298c5da07c484e3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.topbar.view-site','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.topbar.view-site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69b6d043442bd0ae3298c5da07c484e3)): ?>
<?php $attributes = $__attributesOriginal69b6d043442bd0ae3298c5da07c484e3; ?>
<?php unset($__attributesOriginal69b6d043442bd0ae3298c5da07c484e3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69b6d043442bd0ae3298c5da07c484e3)): ?>
<?php $component = $__componentOriginal69b6d043442bd0ae3298c5da07c484e3; ?>
<?php unset($__componentOriginal69b6d043442bd0ae3298c5da07c484e3); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal0d060fad10d9621c1ceccf75fffa6010 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d060fad10d9621c1ceccf75fffa6010 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.topbar.user-menu','data' => ['user' => $user,'quickActions' => $quickActions]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.topbar.user-menu'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user),'quick-actions' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($quickActions)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0d060fad10d9621c1ceccf75fffa6010)): ?>
<?php $attributes = $__attributesOriginal0d060fad10d9621c1ceccf75fffa6010; ?>
<?php unset($__attributesOriginal0d060fad10d9621c1ceccf75fffa6010); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0d060fad10d9621c1ceccf75fffa6010)): ?>
<?php $component = $__componentOriginal0d060fad10d9621c1ceccf75fffa6010; ?>
<?php unset($__componentOriginal0d060fad10d9621c1ceccf75fffa6010); ?>
<?php endif; ?>
        </div>
    </div>
</header>

<?php app("livewire")->forceAssetInjection(); ?><div x-persist="<?php echo e('admin-topbar-dialogs'); ?>">
    <?php if (isset($component)) { $__componentOriginalb774badd5a25171b3116df46663b1b78 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb774badd5a25171b3116df46663b1b78 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.command-palette','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.command-palette'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb774badd5a25171b3116df46663b1b78)): ?>
<?php $attributes = $__attributesOriginalb774badd5a25171b3116df46663b1b78; ?>
<?php unset($__attributesOriginalb774badd5a25171b3116df46663b1b78); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb774badd5a25171b3116df46663b1b78)): ?>
<?php $component = $__componentOriginalb774badd5a25171b3116df46663b1b78; ?>
<?php unset($__componentOriginalb774badd5a25171b3116df46663b1b78); ?>
<?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($quickActions !== []): ?>
        <?php if (isset($component)) { $__componentOriginal5b9855ed21c803bfd22fe74eb7ef9584 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b9855ed21c803bfd22fe74eb7ef9584 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.create-dialog','data' => ['actions' => $quickActions]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.create-dialog'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['actions' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($quickActions)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5b9855ed21c803bfd22fe74eb7ef9584)): ?>
<?php $attributes = $__attributesOriginal5b9855ed21c803bfd22fe74eb7ef9584; ?>
<?php unset($__attributesOriginal5b9855ed21c803bfd22fe74eb7ef9584); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5b9855ed21c803bfd22fe74eb7ef9584)): ?>
<?php $component = $__componentOriginal5b9855ed21c803bfd22fe74eb7ef9584; ?>
<?php unset($__componentOriginal5b9855ed21c803bfd22fe74eb7ef9584); ?>
<?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/admin/topbar.blade.php ENDPATH**/ ?>