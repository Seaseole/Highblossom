<?php
    $logoUrl = \App\Support\AdminSidebar::logoUrl();
    $companyName = \App\Support\AdminSidebar::companyName();
?>


<div class="lg:h-full lg:shrink-0">
    
    <div
        id="sidebar-panel"
        x-data="adminFocusTrap"
        x-show="$store.mobileMenu.open"
        x-transition:enter="transition-transform ease-out duration-200"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition-transform ease-in duration-150"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="fixed inset-y-0 left-0 z-50 h-dvh w-64 lg:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Site menu"
        @click.outside="$store.mobileMenu.close()"
        @keydown.tab="trap($event)"
    >
        <div class="safe-area-top safe-area-bottom flex h-full flex-col border-r border-gray-200 bg-white shadow-2xl dark:border-white/5 dark:bg-[#0A0A0F]">
            <?php if (isset($component)) { $__componentOriginalbe6c1d9a5f525e5c5c025dc19d298e5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbe6c1d9a5f525e5c5c025dc19d298e5c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.sidebar.brand','data' => ['logoUrl' => $logoUrl,'companyName' => $companyName,'mobile' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidebar.brand'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['logo-url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logoUrl),'company-name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($companyName),'mobile' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbe6c1d9a5f525e5c5c025dc19d298e5c)): ?>
<?php $attributes = $__attributesOriginalbe6c1d9a5f525e5c5c025dc19d298e5c; ?>
<?php unset($__attributesOriginalbe6c1d9a5f525e5c5c025dc19d298e5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbe6c1d9a5f525e5c5c025dc19d298e5c)): ?>
<?php $component = $__componentOriginalbe6c1d9a5f525e5c5c025dc19d298e5c; ?>
<?php unset($__componentOriginalbe6c1d9a5f525e5c5c025dc19d298e5c); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginala7d5177630351e79fc4222da9e96eee7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7d5177630351e79fc4222da9e96eee7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.sidebar.nav','data' => ['mobile' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidebar.nav'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['mobile' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala7d5177630351e79fc4222da9e96eee7)): ?>
<?php $attributes = $__attributesOriginala7d5177630351e79fc4222da9e96eee7; ?>
<?php unset($__attributesOriginala7d5177630351e79fc4222da9e96eee7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala7d5177630351e79fc4222da9e96eee7)): ?>
<?php $component = $__componentOriginala7d5177630351e79fc4222da9e96eee7; ?>
<?php unset($__componentOriginala7d5177630351e79fc4222da9e96eee7); ?>
<?php endif; ?>
        </div>
    </div>

    <div id="desktop-sidebar" class="relative hidden border-r border-gray-200 bg-white transition-[width] duration-200 ease-out lg:flex lg:h-full lg:w-64 lg:shrink-0 lg:flex-col sidebar-collapsed:lg:w-20 dark:border-white/5 dark:bg-[#0A0A0F]">
        
        <?php if (isset($component)) { $__componentOriginalbe6c1d9a5f525e5c5c025dc19d298e5c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbe6c1d9a5f525e5c5c025dc19d298e5c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.sidebar.brand','data' => ['logoUrl' => $logoUrl,'companyName' => $companyName]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidebar.brand'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['logo-url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logoUrl),'company-name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($companyName)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbe6c1d9a5f525e5c5c025dc19d298e5c)): ?>
<?php $attributes = $__attributesOriginalbe6c1d9a5f525e5c5c025dc19d298e5c; ?>
<?php unset($__attributesOriginalbe6c1d9a5f525e5c5c025dc19d298e5c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbe6c1d9a5f525e5c5c025dc19d298e5c)): ?>
<?php $component = $__componentOriginalbe6c1d9a5f525e5c5c025dc19d298e5c; ?>
<?php unset($__componentOriginalbe6c1d9a5f525e5c5c025dc19d298e5c); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginala7d5177630351e79fc4222da9e96eee7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7d5177630351e79fc4222da9e96eee7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.sidebar.nav','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidebar.nav'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala7d5177630351e79fc4222da9e96eee7)): ?>
<?php $attributes = $__attributesOriginala7d5177630351e79fc4222da9e96eee7; ?>
<?php unset($__attributesOriginala7d5177630351e79fc4222da9e96eee7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala7d5177630351e79fc4222da9e96eee7)): ?>
<?php $component = $__componentOriginala7d5177630351e79fc4222da9e96eee7; ?>
<?php unset($__componentOriginala7d5177630351e79fc4222da9e96eee7); ?>
<?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/admin/sidebar.blade.php ENDPATH**/ ?>