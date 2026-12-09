<?php
    $showOwner = $account === null;
?>

<!-- Filters -->
<?php if (isset($component)) { $__componentOriginal14f469cfc51ebc3cb5d7fb0ffa2702ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal14f469cfc51ebc3cb5d7fb0ffa2702ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.filter-bar','data' => ['action' => $showOwner ? route('admin.sessions.index') : route('admin.sessions.user', $account),'filters' => $filterDefinitions,'showSearch' => $showOwner,'searchPlaceholder' => ''.e(__('admin-sessions.search_placeholder')).'','noun' => 'sessions','resultCount' => $resultCount,'totalCount' => $totalCount,'extraControlNames' => ['from', 'to']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.filter-bar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($showOwner ? route('admin.sessions.index') : route('admin.sessions.user', $account)),'filters' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($filterDefinitions),'show-search' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($showOwner),'search-placeholder' => ''.e(__('admin-sessions.search_placeholder')).'','noun' => 'sessions','result-count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($resultCount),'total-count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalCount),'extra-control-names' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['from', 'to'])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

     <?php $__env->slot('extraControls', null, []); ?> 
        <div class="flex flex-wrap items-end gap-3">
            <div class="space-y-1">
                <label for="from" class="text-xs font-medium text-gray-500 uppercase dark:text-gray-400"><?php echo e(__('admin-sessions.from_label')); ?></label>
                <input type="date" id="from" name="from" value="<?php echo e(request('from')); ?>" @change="submit()" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm outline-none transition-all focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-[#0A0A0F] dark:focus:ring-white" />
            </div>

            <div class="space-y-1">
                <label for="to" class="text-xs font-medium text-gray-500 uppercase dark:text-gray-400"><?php echo e(__('admin-sessions.to_label')); ?></label>
                <input type="date" id="to" name="to" value="<?php echo e(request('to')); ?>" @change="submit()" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm outline-none transition-all focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-[#0A0A0F] dark:focus:ring-white" />
            </div>
        </div>
     <?php $__env->endSlot(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal14f469cfc51ebc3cb5d7fb0ffa2702ed)): ?>
<?php $attributes = $__attributesOriginal14f469cfc51ebc3cb5d7fb0ffa2702ed; ?>
<?php unset($__attributesOriginal14f469cfc51ebc3cb5d7fb0ffa2702ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal14f469cfc51ebc3cb5d7fb0ffa2702ed)): ?>
<?php $component = $__componentOriginal14f469cfc51ebc3cb5d7fb0ffa2702ed; ?>
<?php unset($__componentOriginal14f469cfc51ebc3cb5d7fb0ffa2702ed); ?>
<?php endif; ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['session'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <p class="rounded-xl bg-red-50 px-4 py-2 text-sm text-red-700 dark:bg-red-500/10 dark:text-red-300"><?php echo e($message); ?></p>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- Sessions -->
<div class="overflow-x-auto rounded-3xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-[#0A0A0F]">
    <table class="w-full min-w-[920px]">
        <thead>
            <tr class="border-b border-gray-100 dark:border-white/10">
                <th class="px-6 py-4 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase"><?php echo e(__('admin-sessions.device')); ?></th>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showOwner): ?>
                    <th class="px-6 py-4 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase"><?php echo e(__('admin-sessions.user')); ?></th>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <th class="px-6 py-4 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase"><?php echo e(__('admin-sessions.method')); ?></th>
                <th class="px-6 py-4 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase"><?php echo e(__('admin-sessions.signed_in')); ?></th>
                <th class="px-6 py-4 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase"><?php echo e(__('admin-sessions.last_seen')); ?></th>
                <th class="px-6 py-4 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase"><?php echo e(__('admin-sessions.status')); ?></th>
                <th class="px-6 py-4 text-right text-xs font-semibold tracking-wider text-gray-500 uppercase"><?php echo e(__('admin-sessions.actions')); ?></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-white/10">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php $isCurrent = $session->isCurrent(); ?>
                <tr class="transition-colors duration-200 hover:bg-gray-50 dark:hover:bg-white/5">
                    <td class="px-6 py-4">
                        <?php if (isset($component)) { $__componentOriginal2260f4fb8ba6562f166810e094831d11 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2260f4fb8ba6562f166810e094831d11 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.session-device','data' => ['session' => $session]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.session-device'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['session' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($session)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2260f4fb8ba6562f166810e094831d11)): ?>
<?php $attributes = $__attributesOriginal2260f4fb8ba6562f166810e094831d11; ?>
<?php unset($__attributesOriginal2260f4fb8ba6562f166810e094831d11); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2260f4fb8ba6562f166810e094831d11)): ?>
<?php $component = $__componentOriginal2260f4fb8ba6562f166810e094831d11; ?>
<?php unset($__componentOriginal2260f4fb8ba6562f166810e094831d11); ?>
<?php endif; ?>
                    </td>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showOwner): ?>
                        <td class="px-6 py-4">
                            <a href="<?php echo e(route('admin.sessions.user', $session->user)); ?>" class="text-sm font-medium text-gray-900 transition-opacity hover:opacity-75 dark:text-white">
                                <?php echo e($session->user->name); ?>

                            </a>
                            <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($session->user->email); ?></p>
                        </td>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300"><?php echo e($session->login_method?->label()); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300"><?php echo e($session->login_at->format('M j, Y')); ?><span class="block text-xs text-gray-400"><?php echo e($session->login_at->format('H:i')); ?></span></td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($session->isActive()): ?>
                            <?php echo e($session->last_seen_at->diffForHumans()); ?>

                        <?php else: ?>
                            <?php echo e($session->ended_at?->diffForHumans() ?? '—'); ?>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <?php if (isset($component)) { $__componentOriginal3065ea7daa6656ebd1af913dea943f55 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3065ea7daa6656ebd1af913dea943f55 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.session-status','data' => ['session' => $session,'isCurrent' => $isCurrent]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.session-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['session' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($session),'is-current' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isCurrent)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3065ea7daa6656ebd1af913dea943f55)): ?>
<?php $attributes = $__attributesOriginal3065ea7daa6656ebd1af913dea943f55; ?>
<?php unset($__attributesOriginal3065ea7daa6656ebd1af913dea943f55); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3065ea7daa6656ebd1af913dea943f55)): ?>
<?php $component = $__componentOriginal3065ea7daa6656ebd1af913dea943f55; ?>
<?php unset($__componentOriginal3065ea7daa6656ebd1af913dea943f55); ?>
<?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($session->isActive() && ! $isCurrent): ?>
                            <form method="POST" action="<?php echo e(route('admin.sessions.revoke', $session)); ?>">
                                <?php echo csrf_field(); ?>
                                <button
                                    type="submit"
                                    class="text-sm font-medium text-red-600 transition-opacity hover:opacity-75 dark:text-red-400"
                                >
                                    <?php echo e(__('admin-sessions.revoke')); ?>

                                </button>
                            </form>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <tr>
                    <td colspan="<?php echo e($showOwner ? 8 : 7); ?>" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                        <?php echo e($account ? __('admin-sessions.no_user_sessions') : __('admin-sessions.no_sessions_found')); ?>

                    </td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-4"><?php echo e($sessions->links()); ?></div>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/admin/sessions/partials/list.blade.php ENDPATH**/ ?>