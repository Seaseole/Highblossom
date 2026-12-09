<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'service',
    'featured' => false,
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
    'service',
    'featured' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $image = $service->full_image_url ?? asset('placeholder.gif');
    $link = route('services').'#service-'.$service->slug;
    $anchor = $featured ? 'text-2xl lg:text-3xl' : 'text-lg';
?>

<article class="glass-card glass-card-hover group relative flex flex-col overflow-hidden rounded-2xl">
    <div class="<?php echo e($featured ? 'aspect-[16/10]' : 'aspect-[4/3]'); ?> w-full overflow-hidden bg-site-surface">
        <img
            src="<?php echo e($image); ?>"
            alt="<?php echo e($service->title); ?>"
            width="800"
            height="600"
            loading="lazy"
            decoding="async"
            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.04]"
        />
    </div>

    <div class="flex flex-1 flex-col p-6">
        <h3 class="font-headline mb-2 <?php echo e($anchor); ?> font-bold tracking-tight text-site-text">
            <?php echo e($service->title); ?>

        </h3>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($service->short_description)): ?>
            <p class="mb-5 line-clamp-2 text-sm leading-relaxed text-site-muted">
                <?php echo e($service->short_description); ?>

            </p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <?php if (isset($component)) { $__componentOriginal0d567c5e9118c1776559e3b359ff05e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d567c5e9118c1776559e3b359ff05e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site.link','data' => ['href' => $link,'prefetch' => true,'class' => 'mt-auto inline-flex min-h-[44px] items-center gap-2 self-start text-sm font-semibold text-site-link transition-all hover:text-site-link-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-site-accent/60','ariaLabel' => ''.e(__('site.learn_more')).' — '.e($service->title).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site.link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($link),'prefetch' => true,'class' => 'mt-auto inline-flex min-h-[44px] items-center gap-2 self-start text-sm font-semibold text-site-link transition-all hover:text-site-link-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-site-accent/60','aria-label' => ''.e(__('site.learn_more')).' — '.e($service->title).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <span><?php echo e(__('site.learn_more')); ?></span>
            <svg class="h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0d567c5e9118c1776559e3b359ff05e0)): ?>
<?php $attributes = $__attributesOriginal0d567c5e9118c1776559e3b359ff05e0; ?>
<?php unset($__attributesOriginal0d567c5e9118c1776559e3b359ff05e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0d567c5e9118c1776559e3b359ff05e0)): ?>
<?php $component = $__componentOriginal0d567c5e9118c1776559e3b359ff05e0; ?>
<?php unset($__componentOriginal0d567c5e9118c1776559e3b359ff05e0); ?>
<?php endif; ?>
    </div>
</article>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/site/service-tile.blade.php ENDPATH**/ ?>