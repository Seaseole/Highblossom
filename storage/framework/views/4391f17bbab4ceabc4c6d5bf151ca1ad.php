<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'endpoint',
    'target' => '',
    'resultKey' => 'suggestions',
    'fields' => [],
    'label' => 'Suggest with AI',
    'busyLabel' => 'Suggesting…',
    'listLabel' => 'Suggestions',
    'field' => null,
    'seoRouteId' => null,
    'seoRouteName' => null,
    'block' => null,
    'blockFields' => [],
    'editor' => null,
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
    'endpoint',
    'target' => '',
    'resultKey' => 'suggestions',
    'fields' => [],
    'label' => 'Suggest with AI',
    'busyLabel' => 'Suggesting…',
    'listLabel' => 'Suggestions',
    'field' => null,
    'seoRouteId' => null,
    'seoRouteName' => null,
    'block' => null,
    'blockFields' => [],
    'editor' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('ai.enabled')): ?>
    <?php
        $tones = (array) config('ai.tones', []);
        $defaultTone = (string) app(\App\Services\Settings\SettingsManager::class)->get('ai_tone', 'professional');

        if (! isset($tones[$defaultTone])) {
            $defaultTone = array_key_first($tones) ?? '';
        }
    ?>
    
    <div
        x-data="copySuggestions"
        x-on:ai-suggestion:selected="apply($event.detail.label, <?php echo e($block ?? 'null'); ?>)"
        data-endpoint="<?php echo e(route($endpoint)); ?>"
        data-target="<?php echo e($target); ?>"
        data-key="<?php echo e($resultKey); ?>"
        data-fields="<?php echo e(implode(',', $fields)); ?>"
        data-label="<?php echo e($listLabel); ?>"
        data-block-fields="<?php echo e(implode(',', $blockFields)); ?>"
        data-tone="<?php echo e($defaultTone); ?>"
        <?php if($field): ?> data-field="<?php echo e($field); ?>" <?php endif; ?>
        <?php if($seoRouteId): ?> data-route-id="<?php echo e((int) $seoRouteId); ?>" <?php endif; ?>
        <?php if($seoRouteName): ?> data-route-name="<?php echo e($seoRouteName); ?>" <?php endif; ?>
        <?php if($editor): ?> data-editor="<?php echo e($editor); ?>" <?php endif; ?>
        :aria-busy="loading ? 'true' : 'false'"
        class="ai-title-suggestions mt-3"
    >
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($block && count($blockFields) > 1): ?>
            <label class="mb-2 block text-xs font-medium text-gray-500 dark:text-gray-400">
                Field to suggest
                <select
                    x-model="blockField"
                    class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:ring-1 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:text-gray-100 dark:focus:ring-white"
                >
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $blockFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blockField): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($blockField); ?>"><?php echo e(ucfirst(str_replace('_', ' ', $blockField))); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </label>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="flex flex-wrap items-center gap-2">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($tones) > 1): ?>
                <select
                    x-model="tone"
                    aria-label="Suggestion voice"
                    title="Suggestion voice"
                    class="min-h-[44px] rounded-full border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none focus:ring-1 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:text-gray-300 dark:focus:ring-white"
                >
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $tones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $toneKey => $tone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($toneKey); ?>" <?php if($toneKey === $defaultTone): echo 'selected'; endif; ?>><?php echo e($tone['label']); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <button
                type="button"
                x-on:click="suggest(<?php echo e($block ?? 'null'); ?>)"
                :disabled="loading"
                :class="{ 'is-loading': loading }"
                class="ai-title-trigger inline-flex min-h-[44px] items-center gap-1.5 rounded-full border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:border-gray-900 disabled:opacity-50 dark:border-white/10 dark:bg-white/5 dark:text-gray-300 dark:hover:border-white"
            >
                <svg class="ai-title-trigger-spark h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3z" />
                </svg>
                <span x-show="! loading"><?php echo e($label); ?></span>
                <span x-show="loading" x-cloak class="ai-title-trigger-busy">
                    <span class="ai-title-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                    <?php echo e($busyLabel); ?>

                </span>
            </button>
        </div>

        <div
            x-show="loading"
            x-cloak
            x-transition.opacity.duration.200ms
            class="ai-title-loading mt-3"
            role="status"
            aria-live="polite"
        >
            <div class="ai-title-loading-track" aria-hidden="true">
                <div class="ai-title-loading-sweep"></div>
            </div>
            <p class="ai-title-loading-copy">
                <?php if (isset($component)) { $__componentOriginal8fb99493c41d8fdfb86de26215ea3748 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8fb99493c41d8fdfb86de26215ea3748 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.ai-thinking','data' => ['lines' => [
                    'Reading the form…',
                    'Trying phrasings on for size…',
                    'Checking against the selected tone…',
                    'Cutting the flattest options…',
                    'Polishing the shortlist…',
                ]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.ai-thinking'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['lines' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
                    'Reading the form…',
                    'Trying phrasings on for size…',
                    'Checking against the selected tone…',
                    'Cutting the flattest options…',
                    'Polishing the shortlist…',
                ])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8fb99493c41d8fdfb86de26215ea3748)): ?>
<?php $attributes = $__attributesOriginal8fb99493c41d8fdfb86de26215ea3748; ?>
<?php unset($__attributesOriginal8fb99493c41d8fdfb86de26215ea3748); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8fb99493c41d8fdfb86de26215ea3748)): ?>
<?php $component = $__componentOriginal8fb99493c41d8fdfb86de26215ea3748; ?>
<?php unset($__componentOriginal8fb99493c41d8fdfb86de26215ea3748); ?>
<?php endif; ?>
            </p>
        </div>

        <p
            x-show="message"
            x-cloak
            x-text="message"
            role="status"
            aria-live="polite"
            class="ai-title-message mt-2 text-xs font-medium text-amber-600 dark:text-amber-400"
        ></p>

        <div x-show="suggestions.length" x-cloak class="ai-title-list mt-3">
            <?php if (isset($component)) { $__componentOriginal2c1832f0c52bca3e0dcc37281d7a7b17 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2c1832f0c52bca3e0dcc37281d7a7b17 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.suggestions','data' => ['variant' => 'list','bind' => 'suggestions','run' => 'run','label' => $listLabel]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.suggestions'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'list','bind' => 'suggestions','run' => 'run','label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listLabel)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2c1832f0c52bca3e0dcc37281d7a7b17)): ?>
<?php $attributes = $__attributesOriginal2c1832f0c52bca3e0dcc37281d7a7b17; ?>
<?php unset($__attributesOriginal2c1832f0c52bca3e0dcc37281d7a7b17); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2c1832f0c52bca3e0dcc37281d7a7b17)): ?>
<?php $component = $__componentOriginal2c1832f0c52bca3e0dcc37281d7a7b17; ?>
<?php unset($__componentOriginal2c1832f0c52bca3e0dcc37281d7a7b17); ?>
<?php endif; ?>
        </div>

        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
            Suggestions come from a third-party AI service. A redacted summary of this form is sent for processing.
        </p>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php /**PATH C:\laragon\www\Highblossom\resources\views/components/admin/copy-suggestions.blade.php ENDPATH**/ ?>