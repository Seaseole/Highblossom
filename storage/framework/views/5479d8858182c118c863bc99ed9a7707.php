<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'filters' => [],
    'action' => null,
    'id' => 'filter-bar',
    'searchName' => 'search',
    'searchPlaceholder' => 'Search…',
    'noun' => 'results',
    'resultCount' => null,
    'totalCount' => null,
    'showSearch' => true,
    'showResultCount' => true,
    'extraControlNames' => [],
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
    'filters' => [],
    'action' => null,
    'id' => 'filter-bar',
    'searchName' => 'search',
    'searchPlaceholder' => 'Search…',
    'noun' => 'results',
    'resultCount' => null,
    'totalCount' => null,
    'showSearch' => true,
    'showResultCount' => true,
    'extraControlNames' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $action ??= request()->url();
    $componentId = $id.'-'.substr(str_replace('.', '', (string) str()->uuid()), 0, 8);
    $query = request($searchName, '');
    $query = is_string($query) ? $query : '';

    $iconPaths = [
        'calendar' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5a2.25 2.25 0 0 0 2.25-2.25V7.5a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 7.5m4.5 12.75h6',
        'user' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.9 17.9 0 0 1 12 21.75a17.9 17.9 0 0 1-7.499-1.632Z',
        'currency-dollar' => 'M12 6v12m-3-2.598.46.092a4.5 4.5 0 0 0 5.08-1.63 4.5 4.5 0 0 0-1.54-6.01l-2.4-1.2a4.5 4.5 0 0 1-1.54-6.01 4.5 4.5 0 0 1 5.08-1.63l.46.092',
        'tag' => 'M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.182 9.182a2.25 2.25 0 0 0 3.182 0l4.318-4.318a2.25 2.25 0 0 0 0-3.182L11.16 3.659A2.25 2.25 0 0 0 9.568 3Z',
    ];

    $filters = collect($filters)->map(function (array $filter) use ($iconPaths): array {
        $options = collect($filter['options'] ?? [])->map(fn (array $option): array => [
            'value' => (string) $option['value'],
            'label' => (string) $option['label'],
            'count' => isset($option['count']) ? (int) $option['count'] : null,
        ])->values();

        $selected = request($filter['id'], []);
        $selected = is_array($selected) ? $selected : [$selected];
        $selected = array_values(array_intersect(
            array_filter($selected, fn ($value) => filled($value)),
            $options->pluck('value')->all(),
        ));

        $icon = $filter['icon'] ?? null;

        return [
            'id' => (string) $filter['id'],
            'label' => (string) $filter['label'],
            'icon' => isset($iconPaths[$icon])
                ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'.$iconPaths[$icon].'"></path></svg>'
                : null,
            'options' => $options->all(),
            'optional' => (bool) ($filter['optional'] ?? false),
            'searchPlaceholder' => $filter['searchPlaceholder'] ?? ('Filter '.strtolower($filter['label']).'…'),
            'selected' => $selected,
        ];
    })->values();

    $config = [
        'componentId' => $componentId,
        'filters' => $filters->map(fn (array $filter): array => [
            'id' => $filter['id'],
            'label' => $filter['label'],
            'icon' => $filter['icon'],
            'options' => $filter['options'],
            'optional' => $filter['optional'],
            'searchPlaceholder' => $filter['searchPlaceholder'],
            'selected' => $filter['selected'],
        ])->all(),
        'query' => $query,
        'resultSummary' => null,
        'extraControlNames' => $extraControlNames,
    ];

    if ($resultCount !== null || $totalCount !== null) {
        $count = $resultCount ?? $totalCount;
        $config['resultSummary'] = ($resultCount !== null && $totalCount !== null && $resultCount !== $totalCount
            ? number_format($resultCount).' of '.number_format($totalCount)
            : number_format($count)).' '.$noun;
    }

    $hasActiveFilters = $query !== '' || $filters->contains(fn (array $filter): bool => $filter['selected'] !== []);
    $managedKeys = $filters->pluck('id')->push($searchName)->push('page')->merge($extraControlNames)->all();
    $preservedQuery = collect(request()->except($managedKeys))
        ->filter(fn ($value) => is_scalar($value));
?>

<form
    x-data="filterBar(<?php echo \Illuminate\Support\Js::from($config)->toHtml() ?>)"
    x-ref="form"
    action="<?php echo e($action); ?>"
    method="GET"
    role="search"
    data-filter-bar
    class="filter-bar mb-6"
    @click.outside="closeMenu(false)"
>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $preservedQuery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($value); ?>" />
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showSearch): ?>
        <div class="fb-search">
            <svg class="fb-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="m21 21-6-6m2-5a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"></path>
            </svg>
            <input
                type="search"
                name="<?php echo e($searchName); ?>"
                value="<?php echo e($query); ?>"
                placeholder="<?php echo e($searchPlaceholder); ?>"
                aria-label="<?php echo e($searchPlaceholder); ?>"
                x-model="search"
                @input.debounce.400ms="submit()"
                @keydown.escape.prevent="clearSearch()"
            />
            <button type="button" class="fb-search-clear" x-show="search.length" @click="clearSearch()" aria-label="Clear search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 18 12-12M6 6l12 12"></path></svg>
            </button>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="fb-chips" role="group" aria-label="Filters">
        <template x-for="filter in filters" :key="filter.id">
            <div x-show="!filter.optional || applied[filter.id].length || open === filter.id" class="fb-chip-wrap">
                <?php echo $__env->make('components.ui.filter-bar.chip', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </template>

        <template x-if="hasAvailableOptionalFilters">
            <div class="fb-chip-wrap">
                <button type="button" class="fb-chip" @click="moreOpen = !moreOpen" :aria-expanded="moreOpen" aria-haspopup="menu" @keydown.down.prevent="moreOpen = true" @keydown.escape.prevent="moreOpen = false">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 4v16m8-8H4"></path></svg>
                    <span>Filter</span>
                </button>
                <div x-show="moreOpen" x-cloak x-transition.opacity class="fb-popover fb-popover-right fb-more-menu" role="menu" @keydown.escape.prevent="moreOpen = false">
                    <template x-for="filter in availableOptionalFilters()" :key="filter.id">
                        <button type="button" role="menuitem" class="fb-more-option" @click="openMenu(filter.id)">
                            <span x-text="filter.label"></span>
                            <span class="fb-more-count" x-text="filter.options.length"></span>
                        </button>
                    </template>
                </div>
            </div>
        </template>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($extraControls)): ?>
        <div class="fb-extra-controls">
            <?php echo e($extraControls); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="fb-summary">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showResultCount && $config['resultSummary'] !== null): ?>
            <span role="status" aria-live="polite" x-text="resultSummary"><?php echo e($config['resultSummary']); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <button type="button" x-show="hasActive" @click="clearAll()">Clear all</button>
    </div>

    <template x-for="filter in filters" :key="`inputs-${filter.id}`">
        <template x-for="value in applied[filter.id]" :key="`${filter.id}-${value}`">
            <input type="hidden" :name="`${filter.id}[]`" :value="value" />
        </template>
    </template>
</form>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/ui/filter-bar.blade.php ENDPATH**/ ?>