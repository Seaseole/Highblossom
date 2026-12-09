<?php
    $recalculate = $recalculate ?? false;
    $action = $action ?? null;
?>

<section
    id="system-overview-<?php echo e($section->key); ?>"
    class="hb-desk-card"
>
    <header class="hb-desk-card__head">
        <div class="flex min-w-0 items-start gap-2">
            <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => $section->icon,'size' => 'xs','class' => 'mt-1 shrink-0 text-gray-400 dark:text-gray-500']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($section->icon),'size' => 'xs','class' => 'mt-1 shrink-0 text-gray-400 dark:text-gray-500']); ?>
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
            <div class="min-w-0">
                <h2 class="hb-desk-card__title"><?php echo e($section->label); ?></h2>
                <p class="hb-desk-card__desc"><?php echo e($section->description); ?></p>
            </div>
        </div>
        
        <p class="hb-desk-card__verdict hb-desk-card__verdict--<?php echo e($section->status->value); ?>">
            <span class="hb-mark" aria-hidden="true"></span><?php echo e(ucfirst($section->status->value)); ?>

        </p>
    </header>

    <dl>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $section->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            
            <?php $tone = $item->status?->value; ?>
            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'hb-desk-row',
                'hb-desk-row--'.$tone => $tone !== null,
            ]); ?>">
                <dt><?php echo e($item->label); ?></dt>
                <dd>
                    <div class="flex items-center justify-end gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tone !== null): ?>
                            
                            <span class="hb-dot hb-dot--<?php echo e($tone); ?>" aria-hidden="true"></span>
                            <span class="sr-only"><?php echo e(ucfirst($tone)); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->value === null): ?>
                            <span class="hb-muted">&mdash;</span>
                        <?php elseif($item->route !== null && Route::has($item->route)): ?>
                            <a
                                class="hb-link hb-num"
                                href="<?php echo e(route($item->route)); ?>"
                            ><?php echo e($item->value); ?></a>
                        <?php else: ?>
                            
                            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['hb-num' => mb_strlen((string) $item->value) <= 24]); ?>"><?php echo e($item->value); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->hint !== null): ?>
                        <span class="hb-desk-row__hint"><?php echo e($item->hint); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </dd>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </dl>

    <footer class="hb-desk-card__foot">
        <span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section->warmAt === null): ?>
                <?php echo e(__('messages.system_overview_never_measured')); ?>

            <?php else: ?>
                <?php echo e(__('messages.system_overview_measured', [
                    'ms' => $section->elapsedMs,
                    'when' => \Illuminate\Support\Carbon::createFromTimestamp($section->warmAt)->diffForHumans(),
                ])); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </span>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($recalculate)): ?>
            <button
                type="button"
                wire:click="measure"
                wire:loading.attr="disabled"
                wire:target="measure"
                class="hb-btn hb-btn--small"
            >
                <span wire:loading.remove wire:target="measure"><?php echo e(__('messages.system_overview_measure_now')); ?></span>
                <span wire:loading wire:target="measure"><?php echo e(__('messages.system_overview_measuring')); ?></span>
            </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($action !== null): ?>
            <form method="POST" action="<?php echo e(route($action['route'])); ?>" onsubmit="return confirm('<?php echo e($action['confirm']); ?>');">
                <?php echo csrf_field(); ?>
                <button type="submit" class="hb-btn hb-btn--small"><?php echo e($action['label']); ?></button>
            </form>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </footer>
</section>
</section>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/admin/system-overview/card.blade.php ENDPATH**/ ?>