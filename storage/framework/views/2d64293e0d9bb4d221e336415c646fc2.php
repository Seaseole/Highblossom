<?php if (isset($component)) { $__componentOriginal501803f3e4defcbbeaedee798b98ded4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal501803f3e4defcbbeaedee798b98ded4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'f4ac99e09542ff494432bc959d4fee61::admin','data' => ['title' => ''.e(__('admin-dashboard.title')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts::admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e(__('admin-dashboard.title')).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div
        class="hb-dash mx-auto max-w-[86rem]"
        data-dash
        data-render-minute="<?php echo e($day['render_minute']); ?>"
        data-render-epoch="<?php echo e($day['render_epoch']); ?>"
        <?php if($day['is_open']): ?> data-open-minute="<?php echo e($day['open_minute']); ?>" data-window-minutes="<?php echo e($day['window_minutes']); ?>" <?php endif; ?>
    >
        
        <header class="hb-mast" data-dash-reveal>
            <div class="hb-mast-text">
                <h1 class="hb-h1"><?php echo e(__('admin-dashboard.title')); ?></h1>
                <p class="hb-dayline">
                    <time datetime="<?php echo e($day['iso']); ?>"><?php echo e($day['label']); ?></time>
                    <span class="hb-sep" aria-hidden="true">·</span>
                    <span
                        class="hb-state"
                        data-dash-state
                        <?php if($day['is_open']): ?>
                            data-label-before="<?php echo e($day['label_before']); ?>"
                            data-label-in="<?php echo e($day['label_in']); ?>"
                            data-label-after="<?php echo e($day['label_after']); ?>"
                        <?php endif; ?>
                    ><?php echo e($day['state_label']); ?></span>                </p>
            </div>

            <dl class="hb-day">
                <div class="hb-day-cell hb-day-cell-clock">
                    <dt><?php echo e(__('admin-dashboard.clock_label')); ?></dt>
                    <dd>
                        
                        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('dashboard-clock', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3156845282-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
                    </dd>
                </div>
                <div class="hb-day-cell">
                    <dt><?php echo e(__('admin-dashboard.open_label')); ?></dt>
                    <dd class="hb-num"><?php echo e($day['open'] ?? __('admin-dashboard.closed_day')); ?></dd>
                </div>
                <div class="hb-day-cell">
                    <dt><?php echo e(__('admin-dashboard.close_label')); ?></dt>
                    <dd class="hb-num"><?php echo e($day['close'] ?? '—'); ?></dd>
                </div>
                <div class="hb-day-cell">
                    <dt><?php echo e(__('admin-dashboard.left_label')); ?></dt>
                    <dd class="hb-num">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($day['minutes_left'] === null): ?>
                            —
                        <?php else: ?>
                            <span><?php echo e($day['minutes_left']); ?></span>
                            <span class="hb-unit">m</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </dd>
                </div>
            </dl>
        </header>

        
        <?php
            $railSpans = collect($rail['lanes'])->flatMap(static fn (array $lane): array => $lane['spans']);
            $railStates = $railSpans->pluck('state')->unique()->values();
            $railLegend = collect($rail['legend'])
                ->filter(static fn (array $state): bool => $railStates->contains($state['key']))
                ->values();
        ?>
        <section class="hb-band" aria-labelledby="rail-title" data-dash-reveal>
            <div class="hb-head">
                <div class="hb-head-text">
                    <h2 class="hb-h2" id="rail-title"><?php echo e(__('admin-dashboard.fittings_today')); ?></h2>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($railSpans->isNotEmpty()): ?>
                        <p class="hb-hint"><?php echo e(__('admin-dashboard.rail_hint')); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($railLegend->isNotEmpty()): ?>
                    <ul class="hb-legend" aria-label="<?php echo e(__('admin-dashboard.state_legend')); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $railLegend; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <li class="hb-legend-item hb-legend-item--<?php echo e($state['key']); ?>">
                                <span class="hb-mark" aria-hidden="true"></span><?php echo e($state['label']); ?>

                            </li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($railSpans->isEmpty()): ?>
                <p class="hb-rail-empty">
                    <?php echo e($day['is_open'] ? __('admin-dashboard.rail_empty') : __('admin-dashboard.rail_closed')); ?>

                </p>
            <?php else: ?>
                
                
                <div class="hb-rail-wrap">
                    <div class="hb-daybar" <?php if($day['now_position'] === null): ?> hidden <?php endif; ?>>
                        <div class="hb-daybar-track" data-dash-daybar style="--nowf: <?php echo e((($day['now_position'] ?? 0) / 100)); ?>">
                            <span class="hb-daybar-now" aria-hidden="true"></span>
                        </div>
                        <p class="hb-daybar-meta">
                            <span class="hb-num"><?php echo e($day['open'] ?? '—'); ?></span>
                            <span class="hb-muted"><?php echo e(__('admin-dashboard.window_label')); ?></span>
                            <span class="hb-num"><?php echo e($day['close'] ?? '—'); ?></span>
                        </p>
                    </div>

                    <div class="hb-rail <?php if(! $rail['bounded']): ?> hb-rail--list <?php endif; ?>" data-dash-rail style="--nowf: <?php echo e((($day['now_position'] ?? 0) / 100)); ?>">
                        <div class="hb-scale" aria-hidden="true">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rail['ticks']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tick): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <span class="hb-tick" style="--at: <?php echo e($tick['position']); ?>%"><?php echo e($tick['label']); ?></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>

                        <ol class="hb-lanes">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rail['lanes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lane): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li class="hb-lane">
                                    <div class="hb-lane-side">
                                        <p class="hb-lane-label"><?php echo e($lane['label']); ?></p>
                                        <p class="hb-lane-hint"><?php echo e($lane['hint']); ?></p>
                                        <p class="hb-lane-meta">
                                            <span class="hb-num"><?php echo e($lane['count']); ?></span>
                                            <span class="hb-muted"><?php echo e($lane['count'] === 1 ? __('admin-dashboard.job') : __('admin-dashboard.jobs')); ?></span>
                                            <span class="hb-sep" aria-hidden="true">·</span>
                                            <span class="hb-num"><?php echo e($lane['busy_label']); ?></span>
                                            <span class="hb-muted"><?php echo e(__('admin-dashboard.busy')); ?></span>
                                            <span class="hb-sep" aria-hidden="true">·</span>
                                            <span class="hb-num"><?php echo e($lane['utilisation']); ?>%</span>
                                            <span class="hb-muted"><?php echo e(__('admin-dashboard.utilisation')); ?></span>
                                        </p>
                                    </div>

                                    <div class="hb-track" data-dash-track>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $lane['spans']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $span): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <a
                                                class="hb-span hb-span--<?php echo e($span['state']); ?>"
                                                style="--at: <?php echo e($span['left']); ?>%; --span: <?php echo e($span['width']); ?>%"
                                                <?php if($span['href'] !== null): ?> href="<?php echo e($span['href']); ?>" <?php else: ?> tabindex="-1" aria-disabled="true" <?php endif; ?>
                                                data-dash-span
                                            >
                                                <span class="hb-span-when">
                                                    <span class="hb-num"><?php echo e($span['start_label']); ?></span>
                                                    <span class="hb-muted"><?php echo e($span['end_label']); ?></span>
                                                </span>
                                                <span class="hb-span-who">
                                                    <?php echo e($span['who']); ?>

                                                    <span class="hb-span-service"><?php echo e($span['service']); ?></span>
                                                </span>
                                                <span class="hb-span-cap">
                                                    <span class="hb-num"><?php echo e($span['duration_label']); ?></span>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($span['staff'] !== null): ?>
                                                        <span class="hb-muted"><?php echo e($span['staff']); ?></span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($span['vehicle'] !== ''): ?>
                                                        <span class="hb-plate"><?php echo e($span['vehicle']); ?></span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($span['overrun'] > 0): ?>
                                                        <span class="hb-warn"><?php echo e(__('admin-dashboard.runs_past_close', ['count' => $span['overrun']])); ?></span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($span['starts_early']): ?>
                                                        <span class="hb-warn"><?php echo e(__('admin-dashboard.starts_before_open')); ?></span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </span>
                                                
                                                <span class="sr-only">
                                                    <?php echo e(__('admin-dashboard.state.'.$span['state'])); ?>

                                                    <span class="hb-sep" aria-hidden="true">·</span><?php echo e(__($span['lane'] === 'mobile' ? 'admin-dashboard.lane_mobile' : 'admin-dashboard.lane_workshop')); ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($span['staff'] !== null): ?>
                                                        <span class="hb-sep" aria-hidden="true">·</span><?php echo e($span['staff']); ?>

                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </span>
                                            </a>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            <p class="hb-track-empty"><?php echo e($lane['empty_label']); ?></p>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ol>

                        <div class="hb-now" data-dash-now aria-hidden="true">
                            <span class="hb-now-line"></span>
                        </div>
                    </div>
                </div>

                <div class="hb-rail-foot">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rail['next'] !== null): ?>
                        <p class="hb-next">
                            <span class="hb-muted"><?php echo e(__('admin-dashboard.next_job')); ?></span>
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rail['next']['href'] !== null): ?>
                                <a class="hb-link" href="<?php echo e($rail['next']['href']); ?>">
                            <?php else: ?>
                                <span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span class="hb-num"><?php echo e($rail['next']['start_label']); ?></span>
                                <span class="hb-sep" aria-hidden="true">·</span><?php echo e($rail['next']['who']); ?>

                                <span class="hb-sep" aria-hidden="true">·</span><?php echo e($rail['next']['service']); ?>

                                <span class="hb-sep" aria-hidden="true">·</span><?php echo e($rail['next']['duration_label']); ?>

                                <span class="hb-sep" aria-hidden="true">·</span><?php echo e($rail['next']['lane'] === 'mobile' ? __('admin-dashboard.lane_mobile') : __('admin-dashboard.lane_workshop')); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rail['next']['href'] !== null): ?>
                                </a>
                            <?php else: ?>
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </p>
                    <?php else: ?>
                        <p class="hb-next">
                            <span class="hb-muted"><?php echo e(__('admin-dashboard.next_job')); ?></span>
                            <span><?php echo e(__('admin-dashboard.nothing_next')); ?></span>
                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <p class="hb-rail-counts">
                        <span class="hb-num"><?php echo e($rail['counts']['today']); ?></span>
                        <span class="hb-muted"><?php echo e($rail['counts']['today'] === 1 ? __('admin-dashboard.job') : __('admin-dashboard.jobs')); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rail['counts']['later'] > 0): ?>
                            <span class="hb-sep" aria-hidden="true">·</span>
                            <span class="hb-num"><?php echo e($rail['counts']['later']); ?></span>
                            <span class="hb-muted"><?php echo e(__('admin-dashboard.still_to_start')); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rail['counts']['cancelled'] > 0): ?>
                            <span class="hb-sep" aria-hidden="true">·</span>
                            <span class="hb-num"><?php echo e($rail['counts']['cancelled']); ?></span>
                            <span class="hb-muted"><?php echo e(__('admin-dashboard.cancelled_today')); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>

        
        <section class="hb-band" aria-labelledby="queue-title" data-dash-reveal>
            <div class="hb-head">
                <div class="hb-head-text">
                    <h2 class="hb-h2" id="queue-title"><?php echo e(__('admin-dashboard.waiting_on_you')); ?></h2>
                    <p class="hb-hint"><?php echo e(__('admin-dashboard.waiting_hint')); ?></p>
                </div>
                <p class="hb-count">
                    <span class="hb-num"><?php echo e($attention['count']); ?></span>
                </p>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($attention['rows'] !== []): ?>
                <ol class="hb-queue hb-queue--wide">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $attention['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li class="hb-queue-row hb-tone--<?php echo e($row['tone']); ?>">
                            <a class="hb-queue-link" href="<?php echo e($row['href']); ?>">
                                <span class="hb-queue-kind"><?php echo e(__('admin-dashboard.'.$row['kind'])); ?></span>
                                <span class="hb-queue-title"><?php echo e($row['title']); ?></span>
                                <span class="hb-queue-detail"><?php echo e($row['detail']); ?></span>
                                <span class="hb-queue-age">
                                    <span class="hb-muted"><?php echo e(__('admin-dashboard.aged')); ?></span>
                                    <time class="hb-num" datetime="<?php echo e($row['moment']); ?>"><?php echo e($row['age']); ?></time>
                                </span>
                                <span class="hb-queue-go" aria-hidden="true"></span>
                            </a>
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </ol>
            <?php else: ?>
                <p class="hb-clear"><?php echo e(__('admin-dashboard.waiting_empty')); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($attention['groups'] !== []): ?>
                <ul class="hb-groups">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $attention['groups']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li>
                            <a class="hb-group" href="<?php echo e($group['href']); ?>">
                                <span class="hb-num"><?php echo e($group['value']); ?></span>
                                <span class="hb-muted"><?php echo e($group['label']); ?></span>
                                <span class="hb-queue-go" aria-hidden="true"></span>
                            </a>
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </ul>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>

        
        <section class="hb-band" aria-labelledby="pipeline-title" data-dash-reveal>
            <div class="hb-head">
                <div class="hb-head-text">
                    <h2 class="hb-h2" id="pipeline-title"><?php echo e(__('admin-dashboard.quote_pipeline')); ?></h2>
                    <p class="hb-hint">
                        <span class="hb-num"><?php echo e($pipeline['total']); ?></span>
                        <span class="hb-muted"><?php echo e(__('admin-dashboard.all_quotes')); ?></span>
                        <span class="hb-sep" aria-hidden="true">·</span>
                        <span class="hb-num"><?php echo e($pipeline['open']); ?></span>
                        <span class="hb-muted"><?php echo e(__('admin-dashboard.still_open')); ?></span>
                    </p>
                </div>
            </div>

            <div class="hb-split">
                <div class="hb-split-main">
                    <div class="hb-stack" aria-hidden="true">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pipeline['statuses']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <span
                                class="hb-stack-seg hb-stack-seg--<?php echo e($status['key']); ?>"
                                style="--w: <?php echo e($status['position']); ?>%"
                                title="<?php echo e($status['label']); ?>: <?php echo e($status['value']); ?>"
                            ></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>

                    <ol class="hb-figures" aria-label="<?php echo e(__('admin-dashboard.quote_pipeline')); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pipeline['statuses']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <li class="hb-figure-item hb-figure-item--<?php echo e($status['key']); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($status['href'] !== null): ?>
                                    <a class="hb-figure" href="<?php echo e($status['href']); ?>">
                                        <span class="hb-figure-value hb-num"><?php echo e($status['value']); ?></span>
                                        <span class="hb-muted"><?php echo e($status['label']); ?></span>
                                    </a>
                                <?php else: ?>
                                    <span class="hb-figure">
                                        <span class="hb-figure-value hb-num"><?php echo e($status['value']); ?></span>
                                        <span class="hb-muted"><?php echo e($status['label']); ?></span>
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ol>
                </div>

                <?php $arrivals = $pipeline['arrivals']; ?>
                <div class="hb-arrivals">
                    <p class="hb-subhead"><?php echo e(__('admin-dashboard.arrivals', ['days' => $arrivals['window']])); ?></p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($arrivals['total'] === 0): ?>
                        <p class="hb-arrivals-empty">
                            <?php echo e(__('admin-dashboard.arrivals_empty', ['days' => $arrivals['window']])); ?>

                        </p>
                    <?php else: ?>
                        <p class="hb-arrivals-note">
                            <?php echo e(__('admin-dashboard.arrivals_hint', ['total' => $arrivals['total'], 'days' => $arrivals['window'], 'peak' => $arrivals['peak']])); ?>

                        </p>
                        <ul class="hb-bars hb-bars--14" aria-hidden="true">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $arrivals['days']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $daybar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li class="hb-bar" style="--h: <?php echo e($daybar['position']); ?>%">
                                    <span class="hb-bar-fill"></span>
                                    <span class="hb-bar-foot"><?php echo e($daybar['label']); ?></span>
                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                        <p class="hb-arrivals-meta">
                            <span class="hb-num"><?php echo e($arrivals['average']); ?></span>
                            <span class="hb-muted"><?php echo e(__('admin-dashboard.average_per_day')); ?></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($arrivals['peak_label'] !== null): ?>
                                <span class="hb-sep" aria-hidden="true">·</span>
                                <span class="hb-muted"><?php echo e(__('admin-dashboard.busiest_day')); ?></span>
                                <span><?php echo e($arrivals['peak_label']); ?></span>
                                <span class="hb-muted">(</span><span class="hb-num"><?php echo e($arrivals['peak']); ?></span><span class="hb-muted">)</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <span class="hb-sep" aria-hidden="true">·</span>
                            <span class="hb-num"><?php echo e($arrivals['quiet']); ?></span>
                            <span class="hb-muted"><?php echo e(__('admin-dashboard.quiet_days')); ?></span>
                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </section>

        <?php echo $__env->make('admin.nudges.band', ['nudges' => $nudges], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <section class="hb-band" aria-labelledby="week-title" data-dash-reveal>
            <div class="hb-head">
                <div class="hb-head-text">
                    <h2 class="hb-h2" id="week-title"><?php echo e(__('admin-dashboard.seven_days')); ?></h2>
                    <p class="hb-hint"><?php echo e(__('admin-dashboard.week_hint')); ?></p>
                </div>
            </div>

            <div class="hb-week-half">
                <div class="hb-subhead-row">
                    <p class="hb-subhead"><?php echo e(__('admin-dashboard.week_ahead')); ?></p>
                    <p class="hb-rail-counts">
                        <span class="hb-num"><?php echo e($week['total']); ?></span>
                        <span class="hb-muted"><?php echo e($week['total'] === 1 ? __('admin-dashboard.job') : __('admin-dashboard.jobs')); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($week['busiest'] !== null): ?>
                            <span class="hb-sep" aria-hidden="true">·</span>
                            <span class="hb-muted"><?php echo e(__('admin-dashboard.busiest_day')); ?></span>
                            <span><?php echo e($week['busiest']); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($week['total'] === 0): ?>
                    <p class="hb-week-empty"><?php echo e(__('admin-dashboard.week_empty')); ?></p>
                <?php else: ?>
                    <ul class="hb-bars hb-bars--7">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $week['days']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $daybar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <li
                                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                    'hb-bar',
                                    'hb-bar--today' => $daybar['is_today'],
                                    // The hatch means "the shop is shut", which is worth
                                    // marking on a day with nothing on it. A closed day
                                    // that does have work carries a real bar and the
                                    // CLOSED flag beneath it, because hatching the bar
                                    // hid the only number the column had.
                                    'hb-bar--closed' => $daybar['is_closed'] && $daybar['value'] === 0,
                                ]); ?>"
                                style="--h: <?php echo e($daybar['position']); ?>%"
                            >
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daybar['href'] !== null): ?>
                                    <a class="hb-bar-link" href="<?php echo e($daybar['href']); ?>" aria-label="<?php echo e($daybar['label']); ?>: <?php echo e($daybar['value']); ?> <?php echo e($daybar['value'] === 1 ? __('admin-dashboard.job') : __('admin-dashboard.jobs')); ?><?php if($daybar['is_today']): ?>, today <?php endif; ?> <?php if($daybar['is_closed']): ?>, the shop is closed <?php endif; ?>">
                                <?php else: ?>
                                    <span class="hb-bar-link">
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <span class="hb-bar-fill" aria-hidden="true"></span>
                                        <span class="hb-bar-value hb-num"><?php echo e($daybar['value']); ?></span>
                                        <span class="hb-bar-foot">
                                            <?php echo e($daybar['weekday']); ?>

                                            <span class="hb-bar-day hb-num"><?php echo e($daybar['day']); ?></span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daybar['is_today']): ?>
                                                <span class="hb-flag"><?php echo e(__('admin-dashboard.today_flag')); ?></span>
                                            <?php elseif($daybar['is_closed']): ?>
                                                <span class="hb-flag hb-flag--closed"><?php echo e(__('admin-dashboard.closed_day')); ?></span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daybar['href'] !== null): ?>
                                    </a>
                                <?php else: ?>
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="hb-week-half">
                <p class="hb-subhead"><?php echo e(__('admin-dashboard.week_behind')); ?></p>

                <dl class="hb-ledger">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ledger; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $figure): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="hb-ledger-cell">
                            <dt><?php echo e($figure['label']); ?></dt>
                            <dd>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($figure['href'] !== null): ?>
                                    <a class="hb-link" href="<?php echo e($figure['href']); ?>">
                                        <span class="hb-num hb-ledger-value"><?php echo e($figure['current']); ?></span>
                                    </a>
                                <?php else: ?>
                                    <span class="hb-num hb-ledger-value"><?php echo e($figure['current']); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span class="hb-ledger-delta hb-num hb-trend--<?php echo e($figure['trend']); ?>">
                                    <?php echo e($figure['delta_label']); ?>

                                    <span class="hb-muted"><?php echo e(__('admin-dashboard.per_week')); ?></span>
                                </span>
                                <span class="hb-muted">
                                    <span class="hb-num"><?php echo e($figure['value']); ?></span>
                                    <?php echo e(__('admin-dashboard.all_time')); ?>

                                </span>
                            </dd>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </dl>
            </div>
        </section>

        
        <div class="hb-pair">
            <section class="hb-band" aria-labelledby="mix-title" data-dash-reveal>
                <div class="hb-head">
                    <div class="hb-head-text">
                        <h2 class="hb-h2" id="mix-title"><?php echo e(__('admin-dashboard.what_we_fit')); ?></h2>
                        <p class="hb-hint"><?php echo e(__('admin-dashboard.mix_hint', ['days' => $mix['window']])); ?></p>
                    </div>
                </div>

                <?php $mixHasSpread = count($mix['rows']) > 1; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $mix['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="hb-dist <?php if(! $mixHasSpread): ?> hb-dist--single <?php endif; ?>">
                        <p class="hb-dist-head">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($row['href'] !== null): ?>
                                <a class="hb-link" href="<?php echo e($row['href']); ?>"><?php echo e($row['label']); ?></a>
                            <?php else: ?>
                                <span><?php echo e($row['label']); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <span class="hb-dist-figures">
                                <span class="hb-num"><?php echo e($row['value']); ?></span>
                                <span class="hb-muted"><?php echo e(round($row['position'])); ?>%</span>
                                <span class="hb-sep" aria-hidden="true">·</span>
                                <span class="hb-muted"><?php echo e($row['duration']); ?></span>
                            </span>
                        </p>
                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mixHasSpread): ?>
                            <div class="hb-dist-track" aria-hidden="true" style="--w: <?php echo e($row['position']); ?>%">
                                <span class="hb-dist-fill"></span>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <p class="hb-empty"><?php echo e(__('admin-dashboard.mix_empty', ['days' => $mix['window']])); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mix['rows'] !== []): ?>
                    <p class="hb-dist-total">
                        <span class="hb-num"><?php echo e($mix['total']); ?></span>
                        <span class="hb-muted"><?php echo e(__('admin-dashboard.bookings_window', ['days' => $mix['window']])); ?></span>
                        <span class="hb-sep" aria-hidden="true">·</span>
                        <span class="hb-num"><?php echo e($mix['on_glass']); ?></span>
                        <span class="hb-muted"><?php echo e(__('admin-dashboard.on_glass')); ?></span>
                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </section>

            <section class="hb-band" aria-labelledby="team-title" data-dash-reveal>
                <div class="hb-head">
                    <div class="hb-head-text">
                        <h2 class="hb-h2" id="team-title"><?php echo e(__('admin-dashboard.who_carried_the_week')); ?></h2>
                        <p class="hb-hint"><?php echo e(__('admin-dashboard.team_hint', ['days' => $team['window']])); ?></p>
                    </div>
                    <p class="hb-rail-counts">
                        <span class="hb-num"><?php echo e($team['total']); ?></span>
                        <span class="hb-muted"><?php echo e($team['total'] === 1 ? __('admin-dashboard.job') : __('admin-dashboard.jobs')); ?></span>
                        <span class="hb-sep" aria-hidden="true">·</span>
                        <span class="hb-num"><?php echo e($team['finished']); ?></span>
                        <span class="hb-muted"><?php echo e(__('admin-dashboard.finished')); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($team['open_jobs'] > 0): ?>
                            <span class="hb-sep" aria-hidden="true">·</span>
                            <span class="hb-num"><?php echo e($team['open_jobs']); ?></span>
                            <span class="hb-muted"><?php echo e(__('admin-dashboard.open_jobs')); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                </div>

                <?php $teamHasSpread = count($team['rows']) > 1; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $team['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'hb-dist',
                        'hb-dist--unassigned' => $row['key'] === 'unassigned',
                        'hb-dist--single' => ! $teamHasSpread,
                    ]); ?>">
                        <p class="hb-dist-head">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($row['href'] !== null): ?>
                                <a class="hb-link" href="<?php echo e($row['href']); ?>"><?php echo e($row['label']); ?></a>
                            <?php else: ?>
                                <span><?php echo e($row['label']); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <span class="hb-dist-figures">
                                <span class="hb-num"><?php echo e($row['value']); ?></span>
                                <span class="hb-muted"><?php echo e($row['share']); ?>% <?php echo e(__('admin-dashboard.share')); ?></span>
                            </span>
                        </p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($teamHasSpread): ?>
                            <div class="hb-dist-track" aria-hidden="true" style="--w: <?php echo e($row['position']); ?>%">
                                <span class="hb-dist-fill"></span>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <p class="hb-empty"><?php echo e(__('admin-dashboard.team_empty', ['days' => $team['window']])); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </section>
        </div>

        
        <section class="hb-band" aria-labelledby="milestone-title" data-dash-reveal>
            <div class="hb-head">
                <div class="hb-head-text">
                    <h2 class="hb-h2" id="milestone-title"><?php echo e(__('admin-dashboard.milestones', ['hours' => $milestones['window']])); ?></h2>
                    <p class="hb-hint"><?php echo e(__('admin-dashboard.milestones_hint')); ?></p>
                </div>
                <p class="hb-rail-counts">
                    <span class="hb-muted"><?php echo e(__('admin-dashboard.since')); ?></span>
                    <span class="hb-num"><?php echo e($milestones['from_label']); ?></span>
                </p>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($milestones['rows'] !== []): ?>
                <ol class="hb-timeline">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $milestones['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li class="hb-milestone hb-milestone--<?php echo e($row['kind']); ?>">
                            <span class="hb-milestone-mark" aria-hidden="true"></span>
                            <p class="hb-milestone-when">
                                <time class="hb-num" datetime="<?php echo e($row['moment']); ?>"><?php echo e($row['when']); ?></time>
                                <span class="hb-muted"><?php echo e($row['ago']); ?></span>
                            </p>
                            <p class="hb-milestone-what">
                                <span class="hb-milestone-kind"><?php echo e($row['label']); ?></span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($row['href'] !== null): ?>
                                    <a class="hb-link" href="<?php echo e($row['href']); ?>"><?php echo e($row['reference']); ?></a>
                                <?php else: ?>
                                    <span class="hb-num"><?php echo e($row['reference']); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($row['who'] !== null): ?>
                                    <span class="hb-muted"><?php echo e($row['who']); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($row['summary'] !== null && $row['summary'] !== ''): ?>
                                <p class="hb-milestone-summary"><?php echo e($row['summary']); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($row['actor'] !== null): ?>
                                <p class="hb-milestone-actor"><?php echo e($row['actor']); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </ol>
            <?php else: ?>
                <p class="hb-empty"><?php echo e(__('admin-dashboard.no_milestones', ['hours' => $milestones['window']])); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>

        
        <footer class="hb-colophon" data-dash-reveal>
            <p>
                <span class="hb-muted"><?php echo e(__('admin-dashboard.measured_at')); ?></span>
                <time class="hb-num" datetime="<?php echo e($colophon['measured_iso']); ?>"><?php echo e($colophon['measured_at']); ?></time>
                <span class="hb-sep" aria-hidden="true">·</span>
                <span class="hb-muted"><?php echo e($colophon['timezone']); ?></span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($colophon['window_label'] !== null): ?>
                    <span class="hb-sep" aria-hidden="true">·</span>
                    <span class="hb-muted"><?php echo e(__('admin-dashboard.window_label')); ?></span>
                    <span class="hb-num"><?php echo e($colophon['window_label']); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
            <p class="hb-muted"><?php echo e(__('admin-dashboard.sources', ['sources' => implode(', ', $colophon['references'])])); ?></p>
            <p class="hb-muted"><?php echo e(__('admin-dashboard.not_cached')); ?></p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\Illuminate\Support\Facades\Gate::allows('view system overview')): ?>
                <a class="hb-link hb-link--utility" href="<?php echo e(route('admin.system-overview.index')); ?>">
                    <?php echo e(__('admin-dashboard.system_overview')); ?>

                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </footer>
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
<?php endif; ?>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/dashboard.blade.php ENDPATH**/ ?>