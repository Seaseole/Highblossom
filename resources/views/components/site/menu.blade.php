@props(['name' => 'main', 'label' => null])

@php
    $menu = \App\Models\NavigationMenu::query()->where('name', $name)->first();
    $items = $menu === null ? collect() : app(\App\Services\NavigationService::class)->visibleTree($menu);
@endphp

@if ($items->isNotEmpty())
    <nav {{ $attributes->merge(['aria-label' => $label ?? $menu->label]) }}>
        <ul class="flex flex-wrap items-center gap-x-6 gap-y-2">
            @foreach ($items as $item)
                <li>
                    <a
                        href="{{ $item->href() }}"
                        class="text-sm font-medium text-site-muted transition-colors hover:text-site-text"
                        @if (url()->current() === $item->href()) aria-current="page" @endif
                    >
                        {{ $item->label }}
                    </a>

                    @if ($item->children->isNotEmpty())
                        <ul class="mt-2 space-y-1 border-l border-site-line-strong pl-3">
                            @foreach ($item->children as $child)
                                <li>
                                    <a
                                        href="{{ $child->href() }}"
                                        class="text-sm text-site-muted transition-colors hover:text-site-text"
                                        @if (url()->current() === $child->href()) aria-current="page" @endif
                                    >
                                        {{ $child->label }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>
@endif
