@props([
    'view' => null,
    'viewLabel' => null,
    'viewAbility' => null,
    'viewTarget' => null,
    'edit' => null,
    'editLabel' => null,
    'editAbility' => null,
    'delete' => null,
    'deleteLabel' => null,
    'deleteAbility' => null,
    'confirmTitle' => null,
    'confirmNote' => null,
    'id' => null,
])

@php
    /* The pill this row wears, shared by every index table in the panel: an
       outlined control with its own glyph, and a destructive twin that goes
       through the same `<dialog>` the partners table already uses rather than
       a native confirm(). Ability names are checked here, once, so a page can
       no longer gate one action and forget the other.

       `view` is the read-mostly action: bookings, appointments, quotes and
       messages are inspected and deleted, never edited in place, so those
       tables pass only `view` and `delete`. */
    $mayView = $view !== null && ($viewAbility === null || \Illuminate\Support\Facades\Gate::allows($viewAbility));
    $mayEdit = $edit !== null && ($editAbility === null || \Illuminate\Support\Facades\Gate::allows($editAbility));
    $mayDelete = $delete !== null && ($deleteAbility === null || \Illuminate\Support\Facades\Gate::allows($deleteAbility));

    $dialogId = 'row-delete-'.\Illuminate\Support\Str::slug((string) ($id ?? 'item'));

    $title = $confirmTitle ?? __('admin-actions.delete_prompt');
    $note = $confirmNote ?? __('admin-actions.cannot_be_undone');
    $viewText = $viewLabel ?? __('admin-actions.view');
    $editText = $editLabel ?? __('admin-actions.edit');
    $deleteText = $deleteLabel ?? __('admin-actions.delete');

    $quiet = 'rounded-full border border-gray-200 px-4 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-white/10 dark:text-gray-300 dark:hover:bg-white/5';
    $solid = 'rounded-full bg-red-600 px-4 py-1.5 text-sm font-medium text-white hover:bg-red-700';
@endphp

<div class="flex flex-nowrap items-center justify-end gap-2">
    @if ($mayView)
        <x-admin.row-action
            :href="$view"
            icon="eye"
            :target="$viewTarget"
            :rel="$viewTarget === '_blank' ? 'noopener' : null"
        >{{ $viewText }}</x-admin.row-action>
    @endif

    @if ($mayEdit)
        <x-admin.row-action :href="$edit" icon="pencil">{{ $editText }}</x-admin.row-action>
    @endif

    {{-- A page with one more action than view/edit/delete — pages' Publish,
         for instance — hands it in here, so the row keeps one author and the
         extra control does not need its own copy of this markup. --}}
    {{ $slot }}

    @if ($mayDelete)
        <x-admin.row-action
            tone="danger"
            icon="trash"
            commandfor="{{ $dialogId }}"
            command="show-modal"
        >{{ $deleteText }}</x-admin.row-action>

        <dialog
            id="{{ $dialogId }}"
            closedby="any"
            aria-labelledby="{{ $dialogId }}-title"
            class="m-auto w-full max-w-sm rounded-2xl border border-gray-200 bg-white p-6 text-left shadow-xl backdrop:bg-black/40 backdrop:backdrop-blur-xs dark:border-white/10 dark:bg-[#0A0A0F] dark:text-white"
        >
            <h2 id="{{ $dialogId }}-title" class="text-base font-semibold text-gray-900 dark:text-white">
                {{ $title }}
            </h2>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                {{ $note }}
            </p>
            <div class="mt-5 flex justify-end gap-2">
                <button
                    type="button"
                    commandfor="{{ $dialogId }}"
                    command="close"
                    class="{{ $quiet }}"
                >
                    {{ __('admin-actions.cancel') }}
                </button>
                <form action="{{ $delete }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="{{ $solid }}">
                        {{ __('admin-actions.delete') }}
                    </button>
                </form>
            </div>
        </dialog>
    @endif
</div>
