
<div
    x-data="adminPaletteDialog"
    x-show="$store.adminPalette.open"
    x-cloak
    @keydown.tab="trap($event)"
    @keydown.escape.window="$store.adminPalette.hide()"
    x-effect="$store.adminPalette.open && $nextTick(() => $refs.input?.focus())"
>
    
    <div
        class="fixed inset-0 z-[9990] bg-gray-900/40 backdrop-blur-sm dark:bg-black/70"
        @click="$store.adminPalette.hide()"
        aria-hidden="true"
    ></div>

    
    <div
        role="dialog"
        aria-modal="true"
        aria-labelledby="admin-palette-title"
        class="fixed inset-0 z-[9991] overflow-y-auto p-4"
        @click.self="$store.adminPalette.hide()"
    >
        <div class="mx-auto flex min-h-full items-start justify-center">
            <div class="admin-palette-panel w-full max-w-xl">
                <h2 id="admin-palette-title" class="sr-only">Search the admin panel</h2>

                <div class="admin-palette-field">
                    <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'magnifying-glass','size' => 'sm','class' => 'shrink-0 text-gray-400','ariaHidden' => 'true']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'magnifying-glass','size' => 'sm','class' => 'shrink-0 text-gray-400','aria-hidden' => 'true']); ?>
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

                    <input
                        type="text"
                        x-ref="input"
                        x-model="$store.adminPalette.query"
                        @keydown.down.prevent="$store.adminPalette.move(1)"
                        @keydown.up.prevent="$store.adminPalette.move(-1)"
                        @keydown.enter.prevent="$store.adminPalette.select()"
                        autocomplete="off"
                        autocorrect="off"
                        spellcheck="false"
                        role="combobox"
                        aria-expanded="true"
                        aria-controls="admin-palette-results"
                        aria-label="Search pages and records"
                        placeholder="Search pages, bookings, messages, posts…"
                        class="admin-palette-input"
                    />

                    <?php if (isset($component)) { $__componentOriginal4a37cd1000516094a9f8c99880f39652 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4a37cd1000516094a9f8c99880f39652 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.topbar.kbd','data' => ['class' => 'hidden sm:inline-flex']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.topbar.kbd'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'hidden sm:inline-flex']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4a37cd1000516094a9f8c99880f39652)): ?>
<?php $attributes = $__attributesOriginal4a37cd1000516094a9f8c99880f39652; ?>
<?php unset($__attributesOriginal4a37cd1000516094a9f8c99880f39652); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4a37cd1000516094a9f8c99880f39652)): ?>
<?php $component = $__componentOriginal4a37cd1000516094a9f8c99880f39652; ?>
<?php unset($__componentOriginal4a37cd1000516094a9f8c99880f39652); ?>
<?php endif; ?>

                    <button
                        type="button"
                        @click="$store.adminPalette.hide()"
                        class="admin-bar-btn inline-flex size-8 shrink-0"
                        aria-label="Close search"
                    >
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'x-mark','size' => 'xs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'x-mark','size' => 'xs']); ?>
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

                <p class="sr-only" role="status" aria-live="polite">
                    <span x-text="$store.adminPalette.status()"></span>
                </p>

                <div id="admin-palette-results" class="admin-palette-scroll">
                    
                    <template x-if="$store.adminPalette.isEmpty()">
                        <div>
                            <template x-if="$store.adminPalette.recent.length > 0">
                                <div class="admin-palette-group">
                                    <p class="admin-palette-heading">Recent</p>
                                    <template x-for="term in $store.adminPalette.recent" :key="term">
                                        <button type="button" @click="$store.adminPalette.query = term" class="admin-palette-row">
                                            <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'arrow-path','size' => 'xs','class' => 'shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-path','size' => 'xs','class' => 'shrink-0']); ?>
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
                                            <span class="flex-1 truncate text-left" x-text="term"></span>
                                        </button>
                                    </template>
                                </div>
                            </template>

                            <p class="admin-palette-empty" x-show="$store.adminPalette.recent.length === 0">
                                Type to search the screens you can open, and the records in them.
                            </p>
                        </div>
                    </template>

                    
                    <template x-if="! $store.adminPalette.isEmpty()">
                        <div>
                            <template x-for="group in $store.adminPalette.groups()" :key="group.label">
                                <div class="admin-palette-group">
                                    <p class="admin-palette-heading" x-text="group.label"></p>

                                    <template x-for="item in group.items" :key="item.url">
                                        <a
                                            :href="item.url"
                                            wire:navigate.hover
                                            @click="$store.adminPalette.choose(item)"
                                            @mouseenter="$store.adminPalette.cursor = item.idx"
                                            :class="{ 'admin-palette-row-active': $store.adminPalette.cursor === item.idx }"
                                            class="admin-palette-row"
                                        >
                                            <span class="min-w-0 flex-1">
                                                <span class="block truncate text-sm" x-text="item.label"></span>
                                                <span
                                                    x-show="item.sub"
                                                    x-text="item.sub"
                                                    class="block truncate text-xs text-[var(--admin-nav-label)]"
                                                ></span>
                                            </span>

                                            <span class="admin-nav-badge" x-show="item.badge" x-text="item.badge" aria-hidden="true"></span>
                                            <span class="sr-only" x-show="item.badge" x-text="'(' + item.badge + ' waiting)'"></span>
                                        </a>
                                    </template>
                                </div>
                            </template>

                            <p class="admin-palette-empty" x-show="$store.adminPalette.groups().length === 0">
                                Nothing matches “<span x-text="$store.adminPalette.query"></span>”.
                            </p>

                            <p class="admin-palette-empty" x-show="$store.adminPalette.loading">
                                Searching records…
                            </p>
                        </div>
                    </template>
                </div>

                <div class="admin-palette-foot">
                    <span><span class="admin-palette-keys">↑</span><span class="admin-palette-keys">↓</span> to move</span>
                    <span><span class="admin-palette-keys">Enter</span> to open</span>
                    <span><span class="admin-palette-keys">Esc</span> to close</span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/admin/command-palette.blade.php ENDPATH**/ ?>