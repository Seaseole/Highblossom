
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('ai.enabled') && $nudges->isNotEmpty()): ?>
    <section class="hb-band" aria-labelledby="nudges-title" data-dash-reveal>
        <div class="hb-head">
            <div class="hb-head-text">
                <h2 class="hb-h2" id="nudges-title"><?php echo e(__('admin-nudges.title')); ?></h2>
                <p class="hb-hint"><?php echo e(__('admin-nudges.hint')); ?></p>
            </div>
            <p class="hb-count">
                <span class="hb-num"><?php echo e($nudges->count()); ?></span>
            </p>
        </div>

        <ol class="hb-queue hb-nudges">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $nudges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nudge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <li class="hb-queue-row hb-tone--<?php echo e($nudge->severity === \App\Models\Nudge::SEVERITY_WARN ? 'late' : 'waiting'); ?>">
                    <div class="hb-nudge-main">
                        <a class="hb-nudge-link" href="<?php echo e($nudge->action_url); ?>">
                            <span class="hb-nudge-message"><?php echo e($nudge->message); ?></span>
                            <span class="hb-nudge-action">
                                <?php echo e($nudge->action_label); ?>

                                <span class="hb-queue-go" aria-hidden="true"></span>
                            </span>
                        </a>
                        <div class="hb-nudge-actions">
                            <form method="POST" action="<?php echo e(route('admin.nudges.snooze', $nudge)); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="hb-nudge-btn"><?php echo e(__('admin-nudges.snooze')); ?></button>
                            </form>
                            <form method="POST" action="<?php echo e(route('admin.nudges.dismiss', $nudge)); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="hb-nudge-btn"><?php echo e(__('admin-nudges.dismiss')); ?></button>
                            </form>
                        </div>
                    </div>
                </li>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </ol>
    </section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php /**PATH C:\laragon\www\Highblossom\resources\views/admin/nudges/band.blade.php ENDPATH**/ ?>