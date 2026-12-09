@php
    $user = auth()->user();
    $companyName = \App\Support\AdminSidebar::companyName();
    $context = \App\Support\AdminTopbar::context(request());
    $quickActions = \App\Support\AdminTopbar::permittedQuickActions();
    $notifications = \App\Support\AdminTopbar::notifications();
    $theme = \App\Support\AdminSidebar::theme(request());
@endphp

<header
    class="admin-bar safe-area-top relative z-30 flex h-14 shrink-0 items-center gap-1 border-b border-gray-200 bg-white px-2 sm:gap-2 sm:px-4 lg:h-16 dark:border-white/10 dark:bg-[#0A0A0F]"
>
    {{-- The bar is persisted so a `wire:navigate` between admin pages swaps the content and leaves
          it standing. It is plain Blade rather than a Livewire component for the same reason: a
          persisted component keeps answering to the snapshot of the page that created it, and
          every later page has since replaced those bindings. Nothing here needs to talk to the
          server — it needs to stop talking to it.

          The bar is therefore persisted in the pieces that hold still: the column before the
          navigation, the tools cluster after it, and the two dialogs under the row. The wrappers
          are transparent to the flex line — see `.admin-bar > [x-persist]` in admin.css — so the
          bar is laid out exactly as it was when it was one island. --}}
    @persist('admin-topbar')
        <x-admin.topbar.toggle />
        <x-admin.topbar.context
            :company-name="$companyName"
            :group="$context['group']"
            :label="$context['label']"
        />
    @endpersist

    {{-- The navigation joins the bar in top mode and is display:none in the sidebar mode, so it
          costs the original layout nothing but a class it never reads.

          It is the one part of the row with something to ask the server — how many branches fit
          the width this browser is actually looking at — so it is the one part that lives
          outside the persist. A component inside a persisted region never receives an update;
          this one is the update. Everything interactive stays in the browser, so opening a
          branch is still instant. --}}
    <livewire:admin-bar-menu />

    @persist('admin-topbar-tools')
        {{-- ml-auto rather than justify-between on the header: the context area truncates, and a
              flex child that is allowed to shrink has to be separated from the fixed cluster it is
              pushing against. --}}
        <div class="ml-auto flex shrink-0 items-center gap-1">
            <x-admin.topbar.search />

            @if ($quickActions !== [])
                <x-admin.topbar.quick-actions :actions="$quickActions" />
            @endif

            @if ($notifications !== [])
                <x-admin.topbar.notifications :rows="$notifications" />
            @endif

            <x-admin.topbar.fullscreen />
            <x-admin.topbar.theme-toggle :theme="$theme" />
            <x-admin.topbar.view-site />
            <x-admin.topbar.user-menu :user="$user" :quick-actions="$quickActions" />
        </div>
    @endpersist
</header>

@persist('admin-topbar-dialogs')
    <x-admin.command-palette />

    @if ($quickActions !== [])
        <x-admin.create-dialog :actions="$quickActions" />
    @endif
@endpersist
