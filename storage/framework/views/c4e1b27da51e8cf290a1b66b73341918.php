<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'heading' => null,
    'text' => null,
    'size' => 'md',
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
    'heading' => null,
    'text' => null,
    'size' => 'md',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $heading = trim((string) $heading);
    $text = trim((string) $text);
?>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($heading !== '' || $text !== ''): ?>
    <section class="bg-site py-14 lg:py-20" aria-label="<?php echo e($heading !== '' ? $heading : __('site.home.cta_band_quote')); ?>">
        <div class="mx-auto max-w-[1400px] px-6 lg:px-8">
            <div class="glass-card relative overflow-hidden rounded-2xl border border-site-line px-6 py-12 text-center shadow-sm sm:px-10 lg:rounded-3xl lg:px-16 lg:py-16">
                <!-- Subtle ambient glow -->
                <div class="pointer-events-none absolute -top-24 left-1/2 h-[340px] w-[520px] -translate-x-1/2 rounded-full bg-site-accent-soft/80 blur-[110px]" aria-hidden="true"></div>

                <div class="relative z-10 mx-auto flex max-w-3xl flex-col items-center">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($heading !== ''): ?>
                        <h2 class="font-headline text-2xl font-semibold leading-[1.15] tracking-[-0.02em] text-site-text sm:text-3xl lg:text-4xl">
                            <?php echo e($heading); ?>

                        </h2>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($text !== ''): ?>
                        <p class="mt-4 max-w-2xl text-base leading-relaxed text-site-muted sm:text-lg">
                            <?php echo e($text); ?>

                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="mt-8 w-full flex justify-center">
                        <?php if (isset($component)) { $__componentOriginal1346536acca2f562295db5577845269d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1346536acca2f562295db5577845269d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site.contact-buttons','data' => ['size' => $size]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site.contact-buttons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['size' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($size)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1346536acca2f562295db5577845269d)): ?>
<?php $attributes = $__attributesOriginal1346536acca2f562295db5577845269d; ?>
<?php unset($__attributesOriginal1346536acca2f562295db5577845269d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1346536acca2f562295db5577845269d)): ?>
<?php $component = $__componentOriginal1346536acca2f562295db5577845269d; ?>
<?php unset($__componentOriginal1346536acca2f562295db5577845269d); ?>
<?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/site/cta-band.blade.php ENDPATH**/ ?>