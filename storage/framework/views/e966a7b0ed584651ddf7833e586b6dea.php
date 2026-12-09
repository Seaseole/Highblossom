<?php if (isset($component)) { $__componentOriginal501803f3e4defcbbeaedee798b98ded4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal501803f3e4defcbbeaedee798b98ded4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'f4ac99e09542ff494432bc959d4fee61::admin','data' => ['title' => 'SEO Settings']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts::admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'SEO Settings']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php
        $siteHost = parse_url(config('app.url'), PHP_URL_HOST) ?: config('app.name');
        $storedImage = (string) $seo['meta_image'];
        $metaImageUrl = media_url($storedImage) ?: null;
    ?>

    <div class="mx-auto w-full max-w-[1600px] space-y-6 py-6 sm:space-y-8 sm:py-10">
        
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0 space-y-1">
                <div class="flex items-center gap-2">
                    <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'magnifying-glass','size' => 'sm','class' => 'shrink-0 text-gray-500 dark:text-gray-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'magnifying-glass','size' => 'sm','class' => 'shrink-0 text-gray-500 dark:text-gray-400']); ?>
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
                    <h1 class="font-headline text-2xl font-semibold text-gray-900 dark:text-white sm:text-3xl">SEO Settings</h1>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 sm:text-base">Configure site-wide SEO defaults to improve your website's search engine visibility.</p>
            </div>
            <button
                type="submit"
                form="seo-settings-form"
                class="hidden shrink-0 items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 lg:inline-flex"
            >
                <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'check','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','size' => 'sm']); ?>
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
                Save Changes
            </button>
        </div>

        <?php echo $__env->make('admin.seo._tabs', ['seoTab' => 'settings'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div
            x-data="{
                appName: '',
                metaTitle: '',
                metaDescription: '',
                metaKeywords: '',
                previewImage: '',
                previewImageName: '',
                storedImage: '',
                imageRemoved: false,
                init() {
                    const d = this.$el.dataset;
                    this.appName = d.appName || '';
                    this.metaTitle = d.metaTitle || '';
                    this.metaDescription = d.metaDescription || '';
                    this.metaKeywords = d.metaKeywords || '';
                    this.storedImage = d.storedImage || '';
                },
                get titleLength() { return this.metaTitle.length },
                get descriptionLength() { return this.metaDescription.length },
                get keywordCount() { return this.metaKeywords.split(',').map(s => s.trim()).filter(Boolean).length },
                get displayImage() { return this.previewImage || (this.imageRemoved ? '' : this.storedImage) },
                get displayImageName() { return this.previewImageName || (this.imageRemoved ? '' : (this.storedImage ? this.storedImage.split('/').pop() : '')) },
                get serpTitle() { return this.metaTitle || this.appName },
                get serpDescription() { return this.metaDescription || 'Add a meta description to control how your page appears in search results.' },
                pickImage($event) {
                    const file = $event.target.files[0];
                    if (file) {
                        this.previewImage = URL.createObjectURL(file);
                        this.previewImageName = file.name;
                        this.imageRemoved = false;
                    }
                },
                removeImage() {
                    this.previewImage = '';
                    this.previewImageName = '';
                    this.imageRemoved = true;
                    if (this.$refs.imageInput) this.$refs.imageInput.value = '';
                },
            }"
            data-app-name="<?php echo e(config('app.name')); ?>"
            data-meta-title="<?php echo e(old('meta_title', $seo['meta_title'])); ?>"
            data-meta-description="<?php echo e(old('meta_description', $seo['meta_description'])); ?>"
            data-meta-keywords="<?php echo e(old('meta_keywords', $seo['meta_keywords'])); ?>"
            data-stored-image="<?php echo e($metaImageUrl); ?>"
            class="grid grid-cols-1 gap-6 sm:gap-8 lg:grid-cols-3"
        >
            
            <div class="min-w-0 lg:hidden">
                <div class="rounded-3xl border border-gray-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-[#0A0A0F] sm:p-5">
                    <div class="mb-3 flex items-center gap-2">
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'globe-alt','size' => 'sm','class' => 'shrink-0 text-blue-600 dark:text-blue-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'globe-alt','size' => 'sm','class' => 'shrink-0 text-blue-600 dark:text-blue-400']); ?>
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
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Live preview</h2>
                    </div>
                    <div class="min-w-0 rounded-2xl border border-gray-100 p-3 dark:border-white/5 sm:p-4">
                        <p class="truncate text-sm text-emerald-700 dark:text-emerald-400"><?php echo e($siteHost); ?></p>
                        <p class="mt-1 truncate text-base font-medium text-blue-700 dark:text-blue-400" x-text="serpTitle"></p>
                        <p class="mt-1 line-clamp-2 break-words text-sm text-gray-600 dark:text-gray-300" x-text="serpDescription"></p>
                    </div>
                </div>
            </div>

            
            <form id="seo-settings-form" method="POST" action="<?php echo e(route('admin.seo.settings.update')); ?>" enctype="multipart/form-data" class="min-w-0 space-y-6 lg:col-span-2">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div class="min-w-0">
                    <div class="mb-2 flex items-center justify-between gap-3">
                        <label for="meta_title" class="text-sm font-semibold text-gray-900 dark:text-white">Meta Title</label>
                        <span
                            class="shrink-0 text-sm font-medium"
                            :class="titleLength > 60 ? 'text-orange-500' : 'text-emerald-600 dark:text-emerald-400'"
                            x-text="titleLength + '/60'"
                        ></span>
                    </div>
                    <input
                        type="text"
                        id="meta_title"
                        name="meta_title"
                        x-model="metaTitle"
                        class="w-full min-w-0 rounded-xl border border-gray-200 bg-white px-4 py-3 text-base text-gray-900 shadow-sm transition-colors focus:border-gray-900 focus:outline-none dark:border-white/10 dark:bg-[#0A0A0F] dark:text-white dark:focus:border-white sm:text-sm"
                        placeholder="Page title shown in search results"
                    />
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['meta_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Appears as the clickable headline in search results. Used on pages without their own SEO title.</p>

                    <?php if (isset($component)) { $__componentOriginale5a4af2eeff780866a55b3443c05901a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5a4af2eeff780866a55b3443c05901a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.copy-suggestions','data' => ['endpoint' => 'admin.seo.meta-suggestions','target' => '#meta_title','field' => 'meta_title','fields' => ['meta_title', 'meta_description', 'meta_keywords'],'label' => 'Suggest meta titles with AI','busyLabel' => 'Weaving titles…','listLabel' => 'Suggested meta titles']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.copy-suggestions'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['endpoint' => 'admin.seo.meta-suggestions','target' => '#meta_title','field' => 'meta_title','fields' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['meta_title', 'meta_description', 'meta_keywords']),'label' => 'Suggest meta titles with AI','busy-label' => 'Weaving titles…','list-label' => 'Suggested meta titles']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5a4af2eeff780866a55b3443c05901a)): ?>
<?php $attributes = $__attributesOriginale5a4af2eeff780866a55b3443c05901a; ?>
<?php unset($__attributesOriginale5a4af2eeff780866a55b3443c05901a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5a4af2eeff780866a55b3443c05901a)): ?>
<?php $component = $__componentOriginale5a4af2eeff780866a55b3443c05901a; ?>
<?php unset($__componentOriginale5a4af2eeff780866a55b3443c05901a); ?>
<?php endif; ?>
                </div>

                
                <div class="min-w-0">
                    <div class="mb-2 flex items-center justify-between gap-3">
                        <label for="meta_description" class="text-sm font-semibold text-gray-900 dark:text-white">Meta Description</label>
                        <span
                            class="flex shrink-0 items-center gap-1 text-sm font-medium"
                            :class="descriptionLength > 160 ? 'text-orange-500' : 'text-emerald-600 dark:text-emerald-400'"
                        >
                            <template x-if="descriptionLength > 160">
                                <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'exclamation-triangle','size' => 'xs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'exclamation-triangle','size' => 'xs']); ?>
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
                            </template>
                            <span x-text="descriptionLength + '/160'"></span>
                        </span>
                    </div>
                    <textarea
                        id="meta_description"
                        name="meta_description"
                        rows="3"
                        x-model="metaDescription"
                        class="w-full min-w-0 rounded-xl border border-gray-200 bg-white px-4 py-3 text-base text-gray-900 shadow-sm transition-colors focus:border-gray-900 focus:outline-none dark:border-white/10 dark:bg-[#0A0A0F] dark:text-white dark:focus:border-white sm:text-sm"
                        placeholder="Short summary of your site shown under the title in search results"
                    ></textarea>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['meta_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Appears below the title in search results. Optimal length: 120-160 characters.</p>

                    <?php if (isset($component)) { $__componentOriginale5a4af2eeff780866a55b3443c05901a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5a4af2eeff780866a55b3443c05901a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.copy-suggestions','data' => ['endpoint' => 'admin.seo.meta-suggestions','target' => '#meta_description','field' => 'meta_description','fields' => ['meta_title', 'meta_description', 'meta_keywords'],'label' => 'Suggest meta descriptions with AI','busyLabel' => 'Weaving descriptions…','listLabel' => 'Suggested meta descriptions']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.copy-suggestions'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['endpoint' => 'admin.seo.meta-suggestions','target' => '#meta_description','field' => 'meta_description','fields' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['meta_title', 'meta_description', 'meta_keywords']),'label' => 'Suggest meta descriptions with AI','busy-label' => 'Weaving descriptions…','list-label' => 'Suggested meta descriptions']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5a4af2eeff780866a55b3443c05901a)): ?>
<?php $attributes = $__attributesOriginale5a4af2eeff780866a55b3443c05901a; ?>
<?php unset($__attributesOriginale5a4af2eeff780866a55b3443c05901a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5a4af2eeff780866a55b3443c05901a)): ?>
<?php $component = $__componentOriginale5a4af2eeff780866a55b3443c05901a; ?>
<?php unset($__componentOriginale5a4af2eeff780866a55b3443c05901a); ?>
<?php endif; ?>
                </div>

                
                <div class="min-w-0">
                    <div class="mb-2 flex items-center justify-between gap-3">
                        <label for="meta_keywords" class="text-sm font-semibold text-gray-900 dark:text-white">Meta Keywords</label>
                        <span class="shrink-0 rounded-full border border-gray-200 px-3 py-0.5 text-xs font-medium text-gray-600 dark:border-white/10 dark:text-gray-300" x-text="keywordCount + ' keywords'"></span>
                    </div>
                    <input
                        type="text"
                        id="meta_keywords"
                        name="meta_keywords"
                        x-model="metaKeywords"
                        autocapitalize="off"
                        autocorrect="off"
                        spellcheck="false"
                        class="w-full min-w-0 rounded-xl border border-gray-200 bg-white px-4 py-3 text-base text-gray-900 shadow-sm transition-colors focus:border-gray-900 focus:outline-none dark:border-white/10 dark:bg-[#0A0A0F] dark:text-white dark:focus:border-white sm:text-sm"
                        placeholder="keyword one, keyword two, keyword three"
                    />
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['meta_keywords'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Comma-separated keywords relevant to your content.</p>
                </div>

                
                <div class="min-w-0">
                    <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Meta Image</label>
                    <div class="flex items-center gap-3">
                        <label class="relative flex min-w-0 flex-1 cursor-pointer items-center rounded-xl border border-gray-200 bg-white px-4 py-3 text-base shadow-sm transition-colors hover:bg-gray-50 dark:border-white/10 dark:bg-[#0A0A0F] dark:hover:bg-white/5 sm:text-sm">
                            <input type="file" name="meta_image" accept="image/jpeg,image/png,image/webp" class="sr-only" x-ref="imageInput" @change="pickImage($event)" />
                            <span class="min-w-0 truncate text-gray-500 dark:text-gray-400" x-text="displayImageName || 'No image selected'"></span>
                        </label>
                        <button
                            type="button"
                            @click="removeImage()"
                            x-show="storedImage || previewImage"
                            x-cloak
                            class="inline-flex min-h-[44px] min-w-[44px] shrink-0 items-center justify-center rounded-xl border border-gray-200 px-3 py-2.5 text-gray-500 shadow-sm transition-colors hover:bg-gray-50 hover:text-gray-900 dark:border-white/10 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-white"
                            aria-label="Remove meta image"
                        >
                            <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'x-mark','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'x-mark','size' => 'sm']); ?>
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
                        </button>
                    </div>
                    <input type="hidden" name="remove_meta_image" :value="imageRemoved ? '1' : '0'" />
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['meta_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="mt-3" x-show="displayImage" x-cloak>
                        <img :src="displayImage" alt="Meta image preview" class="h-24 w-auto max-w-full rounded-xl border border-gray-200 object-cover dark:border-white/10" />
                    </div>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Image displayed when sharing on social media. Recommended: 1200x630px.</p>
                </div>

                
                <div class="min-w-0">
                    <label for="google_site_verification" class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Google Search Console Verification</label>
                    <input
                        type="text"
                        id="google_site_verification"
                        name="google_site_verification"
                        autocapitalize="off"
                        autocorrect="off"
                        spellcheck="false"
                        value="<?php echo e(old('google_site_verification', $seo['google_site_verification'])); ?>"
                        class="w-full min-w-0 rounded-xl border border-gray-200 bg-white px-4 py-3 font-mono text-base text-gray-900 shadow-sm transition-colors focus:border-gray-900 focus:outline-none dark:border-white/10 dark:bg-[#0A0A0F] dark:text-white dark:focus:border-white sm:text-sm"
                        placeholder="Google verification token"
                    />
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['google_site_verification'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Paste the token from Google Search Console's HTML tag verification method. Leave empty if verifying via DNS.</p>
                </div>
            </form>

            
            <div class="min-w-0 space-y-6">
                
                <div class="hidden rounded-3xl border border-gray-200 bg-white p-6 shadow-sm lg:block dark:border-white/10 dark:bg-[#0A0A0F]">
                    <div class="mb-4 flex items-center gap-2">
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'globe-alt','size' => 'sm','class' => 'shrink-0 text-blue-600 dark:text-blue-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'globe-alt','size' => 'sm','class' => 'shrink-0 text-blue-600 dark:text-blue-400']); ?>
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
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">SEO Preview</h2>
                    </div>
                    <div class="min-w-0 rounded-2xl border border-gray-100 p-4 dark:border-white/5">
                        <p class="truncate text-sm text-emerald-700 dark:text-emerald-400"><?php echo e($siteHost); ?></p>
                        <p class="mt-1 truncate text-lg font-medium text-blue-700 dark:text-blue-400" x-text="serpTitle"></p>
                        <p class="mt-1 line-clamp-2 break-words text-sm text-gray-600 dark:text-gray-300" x-text="serpDescription"></p>
                    </div>
                </div>

                
                <div class="rounded-3xl border border-gray-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-[#0A0A0F] sm:p-6">
                    <h2 class="mb-4 text-lg font-semibold text-gray-500 dark:text-gray-400">Social Media Preview</h2>
                    <div class="overflow-hidden rounded-2xl border border-gray-100 dark:border-white/5">
                        <div x-show="displayImage" x-cloak>
                            <img :src="displayImage" alt="" class="aspect-[1200/630] w-full object-cover" />
                        </div>
                        <div x-show="! displayImage" class="flex aspect-[1200/630] w-full items-center justify-center bg-gray-50 dark:bg-white/5">
                            <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'photo','size' => 'lg','class' => 'text-gray-300 dark:text-gray-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'photo','size' => 'lg','class' => 'text-gray-300 dark:text-gray-600']); ?>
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
                        </div>
                        <div class="min-w-0 p-4">
                            <p class="truncate text-sm font-semibold text-gray-900 dark:text-white" x-text="serpTitle"></p>
                            <p class="mt-1 line-clamp-2 break-words text-sm text-gray-600 dark:text-gray-300" x-text="serpDescription"></p>
                        </div>
                    </div>
                </div>

                
                <div class="rounded-3xl border border-blue-100 bg-blue-50/50 p-4 dark:border-blue-900/40 dark:bg-blue-950/20 sm:p-6">
                    <h2 class="mb-3 text-lg font-semibold text-gray-900 dark:text-white">SEO Tips</h2>
                    <ul class="space-y-2 text-sm text-blue-800 dark:text-blue-300">
                        <li>&bull; Title: 50-60 characters optimal</li>
                        <li>&bull; Description: 150-160 characters</li>
                        <li>&bull; Include target keywords early</li>
                        <li>&bull; Image: 1200x630px works best</li>
                    </ul>
                </div>
            </div>
        </div>

        
        <div class="sticky bottom-0 z-20 safe-area-bottom lg:hidden">
            <div class="flex items-center justify-end gap-3 rounded-t-2xl border border-b-0 border-gray-200 bg-white/95 px-4 py-3 shadow-[0_-2px_10px_rgba(0,0,0,0.08)] backdrop-blur dark:border-white/10 dark:bg-[#0A0A0F]/95">
                <span class="mr-auto hidden text-xs text-gray-500 dark:text-gray-400 sm:inline">Saves site-wide SEO defaults</span>
                <button
                    type="submit"
                    form="seo-settings-form"
                    class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 sm:w-auto"
                >
                    <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'check','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','size' => 'sm']); ?>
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
                    Save Changes
                </button>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal501803f3e4defcbbeaedee798b98ded4)): ?>
<?php $attributes = $__attributesOriginal501803f3e4defcbbeaedee798b98ded4; ?>
<?php unset($__attributesOriginal501803f3e4defcbbeaedee798b98ded4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal501803f3e4defcbbeaedee798b98ded4)): ?>
<?php $component = $__componentOriginal501803f3e4defcbbeaedee798b98ded4; ?>
<?php unset($__componentOriginal501803f3e4defcbbeaedee798b98ded4); ?>
<?php endif; ?><?php /**PATH C:\laragon\www\Highblossom\resources\views/admin/seo/settings.blade.php ENDPATH**/ ?>