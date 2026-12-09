@php
    /* Drawn from the rail's own view model, so the navigation is still declared exactly once:
       AdminMenu::groups() writes the entries, AdminMenu::visible() applies the abilities, and
       AdminSidebar::render() resolves the paths, the badge counts and which row owns this page.
       This is a second place those rows are printed — never a second menu to keep in step, which
       is the only reason the two layouts cannot disagree about what an account may open.

       Which branches stand in the row and which wait in the overflow panel is the server's
       answer, taken from the width the browser reported: the row prints exactly the branches
       it can hold and the panel exactly the ones it cannot. Nothing here is measured, nothing
       is hidden after the fact, and no submenu is printed twice.

       Every Alpine expression below is a bare call with an integer key, written on a plain
       element. A `$store` token inside a static attribute on a Blade component tag compiles as
       PHP rather than as Alpine, so the rows stay behind the one component that already solved
       that problem, and this file never reaches into their scope. */
@endphp

<div
    {{-- min-width:0 stays: this element is the one allowed to be narrower than what is inside it,
          which is what gives the row a real budget to compare against. `lg:ml-2 lg:mr-1` sits on
          top of the bar's own gap so the row starts clear of the truncating context chip and,
          when the bar is saturated, ends clear of the search field. --}}
    class="admin-bar-menu min-w-0 flex-1 lg:ml-2 lg:mr-1"
    x-data="adminMenuBar"
    {{-- The branch count the browser needs to know when it may measure: only while every branch
          is in the row can a width be read, because a branch in the panel is not in the document. --}}
    data-bar-groups="{{ $total }}"
    @click.outside="close(false)"
    @keydown.left.prevent="moveTrigger(-1)"
    @keydown.right.prevent="moveTrigger(1)"
    @keydown.home.prevent="moveTrigger('first')"
    @keydown.end.prevent="moveTrigger('last')"
    @keydown.escape.prevent="close(true)"
    role="menubar"
    aria-label="Admin navigation"
>
    @foreach ($visible as $index => $group)
        @php $items = $group['items']; @endphp

        {{-- The group's own label, and nothing else: the bar decides which branch holds the page
              by asking the shell which section the lit row belongs to, so this row and the rail
              cannot answer that question with two different rules. The index is the one the menu
              declared, never a renumbered one, because `holdsPage()` and the store's context both
              speak it. --}}
        <div class="admin-bar-menu-slot" wire:key="bar-slot-{{ $index }}" data-menu-slot="{{ $index }}" data-menu-group="{{ $group['label'] }}">
            @if (count($items) === 1)
                {{-- A group with one destination is a link, not a menu. Opening a dropdown to
                      show the single row inside it would be a click for nothing. It is still a top
                      level item, so it carries the trigger marker: Left and Right have to stop at
                      every item in the bar, not only at the ones that open something. --}}
                {{-- The group's icon travels with it: a row that loses its drawing while every
                      neighbour keeps one makes the bar look like two lists joined together. `xs`
                      matches the branches, which are the only other thing in this row. --}}
                <x-admin.sidebar.item
                    :label="$items[0]['label']"
                    :url="$items[0]['url']"
                    :icon="$group['icon']"
                    icon-size="xs"
                    :server-active="$items[0]['active']"
                    :badge-count="$items[0]['badge']"
                    data-menu-trigger="{{ $index }}"
                    role="menuitem"
                />
            @else
                {{-- Hover is claimed by the branch, not the trigger: the panel below is the
                      trigger's sibling, so a leave read off the trigger fired on the way down into
                      the submenu and closed it under the pointer. See `hoverIn` in admin.js. --}}
                <div
                    class="admin-bar-menu-branch"
                    wire:key="bar-branch-{{ $index }}"
                    @pointerenter="hoverIn({{ $index }}, $event)"
                    @pointerleave="hoverOut($event)"
                >
                    <button
                        type="button"
                        role="menuitem"
                        aria-haspopup="menu"
                        class="admin-bar-menu-item"
                        data-menu-trigger="{{ $index }}"
                        :aria-expanded="isOpen({{ $index }}).toString()"
                        :class="{ 'admin-bar-menu-lit': holdsPage({{ $index }}) }"
                        @click="toggle({{ $index }})"
                        @keydown.down.prevent="openAndEnter({{ $index }})"
                        @keydown.up.prevent="openAndEnter({{ $index }})"
                    >
                        <x-ui.icon :name="$group['icon']" size="xs" class="shrink-0" />

                        <span class="truncate">{{ $group['label'] }}</span>

                        @if (collect($items)->contains(fn (array $item) => filled($item['badge']) && $item['badge'] > 0))
                            {{-- A closed branch would hide its waiting work entirely. The dot says
                                  "there is something in here"; the number itself is printed on the
                                  row, so it is never stated twice and never stale by a second. --}}
                            <span class="admin-bar-menu-flag" aria-hidden="true"></span>
                        @endif

                        {{-- Rotation on a plain span: :class written on a component tag is compiled
                              as PHP, not read by Alpine. --}}
                        <span class="admin-bar-menu-caret" :class="isOpen({{ $index }}) ? 'rotate-180' : ''">
                            <x-ui.icon name="chevron-down" size="xs" />
                        </span>
                    </button>

                    <div
                        class="admin-nav-pop admin-bar-pop admin-bar-branch-pop absolute left-0 top-full z-40 mt-2"
                        wire:key="bar-panel-{{ $index }}"
                        data-menu-panel="{{ $index }}"
                        x-cloak
                        x-show="isOpen({{ $index }})"
                        @click="close(false)"
                        @keydown.down.prevent="walk(1)"
                        @keydown.up.prevent="walk(-1)"
                        role="menu"
                        aria-label="{{ $group['label'] }}"
                    >
                        <div class="admin-bar-section">
                            <div class="admin-bar-section-heading">
                                <x-ui.icon :name="$group['icon']" size="xs" />
                                <span>{{ $group['label'] }}</span>
                            </div>

                            <div class="admin-bar-link-grid">
                                @foreach ($items as $item)
                                    <x-admin.sidebar.item
                                        :label="$item['label']"
                                        :url="$item['url']"
                                        :server-active="$item['active']"
                                        :badge-count="$item['badge']"
                                        role="menuitem"
                                    />
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endforeach

    @if ($overflow !== [])
        {{-- The overflow. One pill holds every group the row could not, so the row never wraps and
              never scrolls: the two failures a bar of fixed height cannot survive. It is printed
              only when there is something in it, and what it holds is the server's answer rather
              than a second copy of every submenu in the row. --}}
        <div class="admin-bar-menu-slot" wire:key="bar-more" data-menu-more>
            <div
                class="admin-bar-menu-branch"
                @pointerenter="hoverIn('more', $event)"
                @pointerleave="hoverOut($event)"
            >
                <button type="button" role="menuitem" aria-haspopup="menu" class="admin-bar-menu-item"
                        data-menu-trigger="more" :aria-expanded="isOpen('more').toString()"
                        @click="toggle('more')" @keydown.down.prevent="openAndEnter('more')" @keydown.up.prevent="openAndEnter('more')">
                    <span class="px-0.5">More</span>

                    <span class="admin-bar-menu-caret" :class="isOpen('more') ? 'rotate-180' : ''">
                        <x-ui.icon name="chevron-down" size="xs" />
                    </span>
                </button>

                <div
                    class="admin-nav-pop admin-bar-pop admin-bar-more-pop absolute right-0 top-full z-40 mt-2"
                    wire:key="bar-more-panel"
                    data-menu-panel="more"
                    x-cloak
                    x-show="isOpen('more')"
                    @click="close(false)"
                    @keydown.down.prevent="walk(1)"
                    @keydown.up.prevent="walk(-1)"
                    role="menu"
                    aria-label="More sections"
                >
                    <div class="admin-bar-more-grid">
                        @foreach ($overflow as $index => $group)
                            {{-- The group's name travels with it here too: the bar reads which
                                  branch owns the page from the label, and a copy of the group that
                                  forgot to carry it would answer that question in only one of the
                                  two places it can be asked. --}}
                            <div class="admin-bar-section" wire:key="bar-more-section-{{ $index }}" data-menu-group="{{ $group['label'] }}">
                                <div class="admin-bar-section-heading">
                                    <x-ui.icon :name="$group['icon']" size="xs" />
                                    <span>{{ $group['label'] }}</span>
                                </div>

                                <div class="admin-bar-link-grid">
                                    @foreach ($group['items'] as $item)
                                        <x-admin.sidebar.item
                                            :label="$item['label']"
                                            :url="$item['url']"
                                            :server-active="$item['active']"
                                            :badge-count="$item['badge']"
                                            role="menuitem"
                                        />
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>