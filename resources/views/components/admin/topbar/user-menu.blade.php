@props([
    'user' => null,
    'quickActions' => [],
])

@php
    $role = \App\Support\AdminSidebar::roleLabel();
    $profilePath = \App\Support\AdminSidebar::path('admin.profile.index');$sessionsPath = \App\Support\AdminSidebar::path('admin.sessions.index');
    $canSessions =$user !== null && $user->can('manage user sessions');$lastSignIn = \App\Support\AdminTopbar::lastSignIn($user);$environment = \App\Support\AdminTopbar::environment();
    $version =$environment === null ? null : \App\Support\AdminTopbar::version();
    $twoFactor =$user?->hasEnabledTwoFactorAuthentication() ?? false;
    $navLayout = \App\Support\AdminNav::for($user);
@endphp

<div class="relative ml-1 shrink-0 sm:ml-2" x-data="adminPopover">
    <button
        type="button"
        x-ref="trigger"
        @click="toggle()"
        @keydown.down.prevent="show()"
        @keydown.up.prevent="show(true)"
        :aria-expanded="open.toString()"
        aria-haspopup="menu"
        aria-controls="account-menu"
        class="admin-account-menu-trigger group flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800/60"
    >
        <div class="relative">
            <x-user-avatar :user="$user" size="sm" />
            <span class="absolute -bottom-0.5 -right-0.5 h-2 w-2 rounded-full ring-2 ring-white dark:ring-gray-900 {{ $twoFactor ? 'bg-emerald-500' : 'bg-amber-500' }}" title="{{ $twoFactor ? '2FA Active' : '2FA Inactive' }}"></span>
        </div>

        <span class="hidden min-w-0 flex-1 text-left lg:block">
            <span class="block truncate text-xs font-semibold tracking-wide text-gray-800 dark:text-gray-100">{{ $user?->name ?? 'Guest' }}<span class="sr-only">, account menu</span></span>
        </span>

        <span class="hidden shrink-0 text-gray-400 transition-transform duration-200 lg:inline-flex group-hover:text-gray-600 dark:group-hover:text-gray-300" :class="open ? 'rotate-180' : ''">
            <x-ui.icon name="chevron-down" size="xs" />
        </span>
    </button>

    <div
        id="account-menu"
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-200 motion-reduce:transition-opacity"
        x-transition:enter-start="opacity-0 translate-y-1.5 scale-[0.98] motion-reduce:translate-y-0 motion-reduce:scale-100"
        x-transition:leave="transition ease-in duration-150 motion-reduce:transition-opacity"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 translate-y-1 scale-[0.98] motion-reduce:translate-y-0 motion-reduce:scale-100"
        @click.outside="close(false)"
        @keydown.escape.window="close()"
        @keydown.down.prevent="move(1)"
        @keydown.up.prevent="move(-1)"
        x-on:livewire:navigated.document="close(false)"
        role="menu"
        aria-label="Account"
        class="admin-bar-pop absolute right-0 top-full z-40 mt-2.5 w-80 max-w-[calc(100vw-1.5rem)] rounded-xl border border-gray-200/80 bg-white/95 p-1.5 shadow-2xl backdrop-blur-xl dark:border-gray-800/80 dark:bg-gray-900/95 space-y-0.5"
    >
        {{-- Header: Account Telemetry Identity --}}
        <div class="flex items-start gap-3 rounded-lg px-3 py-3 bg-gray-50/70 dark:bg-gray-800/40 border border-gray-100 dark:border-gray-800/60 mb-1">
            <div class="relative shrink-0 pt-0.5">
                <x-user-avatar :user="$user" size="md" />
                <span class="absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full ring-2 ring-white dark:ring-gray-900 {{ $twoFactor ? 'bg-emerald-500 shadow-sm shadow-emerald-500/50' : 'bg-amber-500 shadow-sm shadow-amber-500/50' }}"></span>
            </div>

            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-bold tracking-tight text-gray-900 dark:text-white">{{ $user?->name ?? 'Guest' }}</p>
                <p class="truncate text-[11px] font-medium text-gray-500 dark:text-gray-400 font-mono">{{ $user?->email }}</p>

                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                    @if ($role)
                        <span class="inline-flex items-center rounded-md bg-indigo-50 px-1.5 py-0.5 text-[10px] font-semibold text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300 border border-indigo-200/50 dark:border-indigo-800/40">{{ $role }}</span>
                    @endif

                    @if (filled($user?->username))
                        <span class="inline-flex items-center rounded-md bg-gray-100 px-1.5 py-0.5 text-[10px] font-mono font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-400">{{ '@'.$user->username }}</span>
                    @endif

                    <span class="inline-flex items-center gap-1 rounded-md px-1.5 py-0.5 text-[10px] font-semibold {{ $twoFactor ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300 border border-emerald-200/50 dark:border-emerald-800/40' : 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300 border border-amber-200/50 dark:border-amber-800/40' }}">
                        <span class="h-1 w-1 rounded-full {{ $twoFactor ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                        {{ $twoFactor ? '2FA Enabled' : '2FA Disabled' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="my-1 h-px bg-gray-100 dark:bg-gray-800" role="separator"></div>

        {{-- Profile Navigation Links --}}
        <div class="space-y-0.5">
            <a href="{{ $profilePath }}" wire:navigate.hover @click="close(false)" role="menuitem" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-100/80 dark:text-gray-300 dark:hover:bg-gray-800/60">
                <x-ui.icon name="identification" size="xs" class="shrink-0 text-gray-400 dark:text-gray-500" />
                <span class="flex-1">My profile</span>
            </a>

            <a href="{{ $profilePath }}?tab=appearance" wire:navigate.hover @click="close(false)" role="menuitem" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-100/80 dark:text-gray-300 dark:hover:bg-gray-800/60">
                <x-ui.icon name="computer-desktop" size="xs" class="shrink-0 text-gray-400 dark:text-gray-500" />
                <span class="flex-1">Appearance</span>
            </a>

            <a href="{{ $profilePath }}?tab=security" wire:navigate.hover @click="close(false)" role="menuitem" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-100/80 dark:text-gray-300 dark:hover:bg-gray-800/60">
                <x-ui.icon name="lock-closed" size="xs" class="shrink-0 text-gray-400 dark:text-gray-500" />
                <span class="flex-1">Password &amp; two-factor</span>
            </a>

            <a href="{{ $profilePath }}?tab=passkeys" wire:navigate.hover @click="close(false)" role="menuitem" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-100/80 dark:text-gray-300 dark:hover:bg-gray-800/60">
                <x-ui.icon name="key" size="xs" class="shrink-0 text-gray-400 dark:text-gray-500" />
                <span class="flex-1">Passkeys</span>
            </a>

            <a href="{{ $profilePath }}?tab=sessions" wire:navigate.hover @click="close(false)" role="menuitem" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-100/80 dark:text-gray-300 dark:hover:bg-gray-800/60">
                <x-ui.icon name="circle-stack" size="xs" class="shrink-0 text-gray-400 dark:text-gray-500" />
                <span class="flex-1">Your devices</span>
            </a>

            @if ($canSessions)
                <a href="{{ $sessionsPath }}" wire:navigate.hover @click="close(false)" role="menuitem" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-100/80 dark:text-gray-300 dark:hover:bg-gray-800/60">
                    <x-ui.icon name="shield-check" size="xs" class="shrink-0 text-gray-400 dark:text-gray-500" />
                    <span class="flex-1">All sessions</span>
                </a>
            @endif
        </div>

        <div class="my-1 h-px bg-gray-100 dark:bg-gray-800" role="separator"></div>

        {{-- Desktop Navigation Configuration --}}
        <div class="px-3 pt-1 pb-1">
            <p class="text-[10px] font-semibold tracking-wider uppercase text-gray-400 dark:text-gray-500">Desktop navigation</p>
        </div>

        <div class="space-y-0.5">
            @foreach (\App\Enums\AdminNavLayout::options() as $layout)
                <button
                    type="button"
                    @click="$store.adminNav.setNavLayout('{{$layout->value }}'); close(false)"
                    role="menuitemradio"
                    aria-checked="{{ $navLayout ===$layout ? 'true' : 'false' }}"
                    :aria-checked="($store.adminNav.navLayout === '{{$layout->value }}').toString()"
                    class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-100/80 dark:text-gray-300 dark:hover:bg-gray-800/60"
                >
                    <x-ui.icon :name="$layout === \App\Enums\AdminNavLayout::Top ? 'computer-desktop' : 'bars-3'" size="xs" class="shrink-0 text-gray-400 dark:text-gray-500" />
                    <span class="flex-1 text-left">{{ $layout->label() }}</span>
                    <x-ui.icon name="check" size="xs" class="shrink-0 text-indigo-600 dark:text-indigo-400" x-show="$store.adminNav.navLayout === '{{$layout->value }}'" />
                </button>
            @endforeach
        </div>

        {{-- Quick Actions & Fullscreen Controls --}}
        <div class="my-1 h-px bg-gray-100 dark:bg-gray-800" role="separator"></div>

        <div class="space-y-0.5">
            @if ($quickActions !== [])
                <button
                    type="button"
                    @click="close(false); $store.adminCreate.show($refs.trigger)"
                    role="menuitem"
                    aria-haspopup="dialog"
                    aria-controls="admin-create-dialog"
                    class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-100/80 dark:text-gray-300 dark:hover:bg-gray-800/60"
                >
                    <x-ui.icon name="plus" size="xs" class="shrink-0 text-gray-400 dark:text-gray-500" />
                    <span class="flex-1 text-left">Create…</span>
                </button>
            @endif

            <button
                type="button"
                @click="$store.fullscreen.toggle(); close(false)"
                role="menuitem"
                class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-100/80 dark:text-gray-300 dark:hover:bg-gray-800/60"
            >
                <x-ui.icon name="arrows-pointing-out" size="xs" class="shrink-0 text-gray-400 dark:text-gray-500" />
                <span class="flex-1 text-left">Full screen</span>
            </button>
        </div>

        <div class="my-1 h-px bg-gray-100 dark:bg-gray-800" role="separator"></div>

        {{-- Logout Action --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" role="menuitem" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-rose-600 transition-colors hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/40">
                <x-ui.icon name="power" size="xs" class="shrink-0 text-rose-500 dark:text-rose-400" />
                <span class="flex-1 text-left">Log out</span>
            </button>
        </form>

        {{-- Footer Telemetry Metadata --}}
        @if ($lastSignIn||$environment)
            <div class="mt-1.5 rounded-lg bg-gray-50/70 px-3 py-2 text-[11px] text-gray-500 dark:bg-gray-800/40 border border-gray-100 dark:border-gray-800/60 space-y-1">
                @if ($lastSignIn)
                    <p class="flex items-center gap-1.5 text-gray-500 dark:text-gray-400">
                        <x-ui.icon name="clock" size="xs" class="shrink-0 text-gray-400" />
                        <span>Last signed in {{ $lastSignIn->diffForHumans() }}</span>
                    </p>
                @endif

                @if ($environment)
                    <p class="flex items-center gap-1.5 font-mono">
                        <span class="inline-block h-1.5 w-1.5 rounded-full {{ $environment === 'production' ? 'bg-emerald-500' : 'bg-amber-500' }}" aria-hidden="true"></span>
                        <span class="uppercase tracking-wider font-semibold text-gray-700 dark:text-gray-300">{{ $environment }}</span>
                        @if ($version)
                            <span class="text-gray-400 dark:text-gray-500">v{{ $version }}</span>
                        @endif
                    </p>
                @endif
            </div>
        @endif
    </div>
</div>