<?php
    /* Drawn from the rail's own view model, so the navigation is still declared exactly once:
       AdminMenu::groups() writes the entries, AdminMenu::visible() applies the abilities, and
       AdminSidebar::render() resolves the paths, the badge counts and which row owns this page.
       This is a second place those rows are printed — never a second menu to keep in step, which
       is the only reason the two layouts cannot disagree about what an account may open.

       Which branches stand in the row and which wait in the overflow panel is the server's
       answer, taken from the width the browser reported: the row prints exactly the branches
       it can hold and the panel exactly the ones it cannot. Nothing here is measured, nothing
       is hidden after the fact, and no submenu is printed twice.

       Every Alpine expression below is a bare call with an integer key, written on a plain
       element. A `$store` token inside a static attribute on a Blade component tag compiles as
       PHP rather than as Alpine, so the rows stay behind the one component that already solved
       that problem, and this file never reaches into their scope. */
?>

<div
    
    class="admin-bar-menu min-w-0 flex-1 lg:ml-2 lg:mr-1"
    x-data="adminMenuBar"
    
    data-bar-groups="<?php echo e($total); ?>"
    @click.outside="close(false)"
    @keydown.left.prevent="moveTrigger(-1)"
    @keydown.right.prevent="moveTrigger(1)"
    @keydown.home.prevent="moveTrigger('first')"
    @keydown.end.prevent="moveTrigger('last')"
    @keydown.escape.prevent="close(true)"
    role="menubar"
    aria-label="Admin navigation"
>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $visible; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <?php $items = $group['items']; ?>

        
        <div class="admin-bar-menu-slot" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'bar-slot-'.e($index).''; ?>wire:key="bar-slot-<?php echo e($index); ?>" data-menu-slot="<?php echo e($index); ?>" data-menu-group="<?php echo e($group['label']); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($items) === 1): ?>
                
                
                <?php if (isset($component)) { $__componentOriginalcd8aa5ebe30df6fb633c4acbc247f961 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd8aa5ebe30df6fb633c4acbc247f961 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.sidebar.item','data' => ['label' => $items[0]['label'],'url' => $items[0]['url'],'icon' => $group['icon'],'iconSize' => 'xs','serverActive' => $items[0]['active'],'badgeCount' => $items[0]['badge'],'dataMenuTrigger' => ''.e($index).'','role' => 'menuitem']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidebar.item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($items[0]['label']),'url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($items[0]['url']),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($group['icon']),'icon-size' => 'xs','server-active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($items[0]['active']),'badge-count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($items[0]['badge']),'data-menu-trigger' => ''.e($index).'','role' => 'menuitem']); ?>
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
            <?php else: ?>
                
                <div
                    class="admin-bar-menu-branch"
                    <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'bar-branch-'.e($index).''; ?>wire:key="bar-branch-<?php echo e($index); ?>"
                    @pointerenter="hoverIn(<?php echo e($index); ?>, $event)"
                    @pointerleave="hoverOut($event)"
                >
                    <button
                        type="button"
                        role="menuitem"
                        aria-haspopup="menu"
                        class="admin-bar-menu-item"
                        data-menu-trigger="<?php echo e($index); ?>"
                        :aria-expanded="isOpen(<?php echo e($index); ?>).toString()"
                        :class="{ 'admin-bar-menu-lit': holdsPage(<?php echo e($index); ?>) }"
                        @click="toggle(<?php echo e($index); ?>)"
                        @keydown.down.prevent="openAndEnter(<?php echo e($index); ?>)"
                        @keydown.up.prevent="openAndEnter(<?php echo e($index); ?>)"
                    >
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => $group['icon'],'size' => 'xs','class' => 'shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($group['icon']),'size' => 'xs','class' => 'shrink-0']); ?>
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

                        <span class="truncate"><?php echo e($group['label']); ?></span>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(collect($items)->contains(fn (array $item) => filled($item['badge']) && $item['badge'] > 0)): ?>
                            
                            <span class="admin-bar-menu-flag" aria-hidden="true"></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        
                        <span class="admin-bar-menu-caret" :class="isOpen(<?php echo e($index); ?>) ? 'rotate-180' : ''">
                            <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'chevron-down','size' => 'xs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-down','size' => 'xs']); ?>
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
                        </span>
                    </button>

                    <div
                        class="admin-nav-pop admin-bar-pop admin-bar-branch-pop absolute left-0 top-full z-40 mt-2"
                        <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'bar-panel-'.e($index).''; ?>wire:key="bar-panel-<?php echo e($index); ?>"
                        data-menu-panel="<?php echo e($index); ?>"
                        x-cloak
                        x-show="isOpen(<?php echo e($index); ?>)"
                        @click="close(false)"
                        @keydown.down.prevent="walk(1)"
                        @keydown.up.prevent="walk(-1)"
                        role="menu"
                        aria-label="<?php echo e($group['label']); ?>"
                    >
                        <div class="admin-bar-section">
                            <div class="admin-bar-section-heading">
                                <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => $group['icon'],'size' => 'xs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($group['icon']),'size' => 'xs']); ?>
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
                                <span><?php echo e($group['label']); ?></span>
                            </div>

                            <div class="admin-bar-link-grid">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php if (isset($component)) { $__componentOriginalcd8aa5ebe30df6fb633c4acbc247f961 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd8aa5ebe30df6fb633c4acbc247f961 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.sidebar.item','data' => ['label' => $item['label'],'url' => $item['url'],'serverActive' => $item['active'],'badgeCount' => $item['badge'],'role' => 'menuitem']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidebar.item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['label']),'url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['url']),'server-active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['active']),'badge-count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['badge']),'role' => 'menuitem']); ?>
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
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($overflow !== []): ?>
        
        <div class="admin-bar-menu-slot" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'bar-more'; ?>wire:key="bar-more" data-menu-more>
            <div
                class="admin-bar-menu-branch"
                @pointerenter="hoverIn('more', $event)"
                @pointerleave="hoverOut($event)"
            >
                <button type="button" role="menuitem" aria-haspopup="menu" class="admin-bar-menu-item"
                        data-menu-trigger="more" :aria-expanded="isOpen('more').toString()"
                        @click="toggle('more')" @keydown.down.prevent="openAndEnter('more')" @keydown.up.prevent="openAndEnter('more')">
                    <span class="px-0.5">More</span>

                    <span class="admin-bar-menu-caret" :class="isOpen('more') ? 'rotate-180' : ''">
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'chevron-down','size' => 'xs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-down','size' => 'xs']); ?>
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
                    </span>
                </button>

                <div
                    class="admin-nav-pop admin-bar-pop admin-bar-more-pop absolute right-0 top-full z-40 mt-2"
                    <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'bar-more-panel'; ?>wire:key="bar-more-panel"
                    data-menu-panel="more"
                    x-cloak
                    x-show="isOpen('more')"
                    @click="close(false)"
                    @keydown.down.prevent="walk(1)"
                    @keydown.up.prevent="walk(-1)"
                    role="menu"
                    aria-label="More sections"
                >
                    <div class="admin-bar-more-grid">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $overflow; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            
                            <div class="admin-bar-section" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'bar-more-section-'.e($index).''; ?>wire:key="bar-more-section-<?php echo e($index); ?>" data-menu-group="<?php echo e($group['label']); ?>">
                                <div class="admin-bar-section-heading">
                                    <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => $group['icon'],'size' => 'xs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($group['icon']),'size' => 'xs']); ?>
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
                                    <span><?php echo e($group['label']); ?></span>
                                </div>

                                <div class="admin-bar-link-grid">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $group['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <?php if (isset($component)) { $__componentOriginalcd8aa5ebe30df6fb633c4acbc247f961 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd8aa5ebe30df6fb633c4acbc247f961 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.sidebar.item','data' => ['label' => $item['label'],'url' => $item['url'],'serverActive' => $item['active'],'badgeCount' => $item['badge'],'role' => 'menuitem']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidebar.item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['label']),'url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['url']),'server-active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['active']),'badge-count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['badge']),'role' => 'menuitem']); ?>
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
                                </div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div><?php /**PATH C:\laragon\www\Highblossom\resources\views/livewire/admin-bar-menu.blade.php ENDPATH**/ ?>