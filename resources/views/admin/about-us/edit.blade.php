@php
    $card = 'rounded-3xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6 lg:p-8 dark:border-white/10 dark:bg-[#0A0A0F]';
    $label = 'text-sm font-medium text-gray-700 dark:text-gray-300';
    $input = 'w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm transition-all outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white';
    $errorText = 'text-sm text-red-600 dark:text-red-400';

    $aiFields = ['title', 'subtitle', 'body', 'mission', 'vision'];

    // The three rich-text fields share one shape; only the copy, height and width differ.
    $editors = [
        [
            'name' => 'body',
            'id' => 'body-editor',
            'label' => 'Body',
            'help' => 'The main story. Headings, lists and links are all fine here.',
            'height' => 260,
            'rows' => 8,
            'wide' => true,
            'suggest' => ['Suggest body with AI', 'Weaving the page…', 'Suggested body text'],
        ],
        [
            'name' => 'mission',
            'id' => 'mission-editor',
            'label' => 'Mission',
            'help' => 'What the business sets out to do, in a sentence or two.',
            'height' => 170,
            'rows' => 3,
            'wide' => false,
            'suggest' => ['Suggest mission with AI', 'Weaving the mission…', 'Suggested mission statements'],
        ],
        [
            'name' => 'vision',
            'id' => 'vision-editor',
            'label' => 'Vision',
            'help' => 'Where the business is heading.',
            'height' => 170,
            'rows' => 3,
            'wide' => false,
            'suggest' => ['Suggest vision with AI', 'Weaving the vision…', 'Suggested vision statements'],
        ],
    ];
@endphp

<x-layouts::admin title="About Us Content">
    {{-- Fluid on purpose. A fixed max-w-5xl centred inside whatever the shell leaves over is what
         stranded the content in the middle of a wide top-bar layout and nudged it off-centre
         beside the sidebar. This fills the space it is given and only stops growing on very wide
         screens, where line length starts to hurt. --}}
    <div class="mx-auto w-full max-w-[1600px] space-y-6 py-6 sm:space-y-8 sm:py-10">
        <!-- Header -->
        <header class="flex flex-wrap items-end justify-between gap-x-6 gap-y-2">
            <div class="space-y-1">
                <h1 class="font-headline text-3xl font-semibold text-gray-900 dark:text-white">About Us</h1>
                <p class="text-gray-500 dark:text-gray-400">Manage what visitors read on your About Us page.</p>
            </div>
            @if ($content->updated_at)
                <p class="text-xs text-gray-400 dark:text-gray-500">Last saved {{ $content->updated_at->diffForHumans() }}</p>
            @endif
        </header>

        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300">
                <p class="font-medium">Some changes could not be saved.</p>
                <ul class="mt-1 list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.about-us.update') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6 sm:space-y-8"
            id="aboutUsForm"
        >
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_20rem] lg:gap-8 2xl:grid-cols-[minmax(0,1fr)_24rem]">
                <!-- Content -->
                <div class="min-w-0 space-y-6 lg:space-y-8">
                    <section class="{{ $card }} space-y-6" aria-labelledby="heading-title">
                        <div class="space-y-1">
                            <h2 id="heading-title" class="text-lg font-semibold text-gray-900 dark:text-white">Page heading</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">The first thing visitors read.</p>
                        </div>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="space-y-2">
                                <label for="title" class="{{ $label }}">Title <span class="text-red-500" aria-hidden="true">*</span></label>
                                <input
                                    type="text"
                                    id="title"
                                    name="title"
                                    value="{{ old('title', $content->title) }}"
                                    required
                                    @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
                                    class="{{ $input }} @error('title') border-red-400 dark:border-red-400/60 @enderror"
                                />
                                @error('title')
                                    <p id="title-error" class="{{ $errorText }}">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="subtitle" class="{{ $label }}">Subtitle</label>
                                <input
                                    type="text"
                                    id="subtitle"
                                    name="subtitle"
                                    value="{{ old('subtitle', $content->subtitle) }}"
                                    @error('subtitle') aria-invalid="true" aria-describedby="subtitle-error" @enderror
                                    class="{{ $input }} @error('subtitle') border-red-400 dark:border-red-400/60 @enderror"
                                />
                                @error('subtitle')
                                    <p id="subtitle-error" class="{{ $errorText }}">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>

                    <section class="{{ $card }} space-y-6" aria-labelledby="story-title">
                        <div class="space-y-1">
                            <h2 id="story-title" class="text-lg font-semibold text-gray-900 dark:text-white">Story and purpose</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Who you are, what you do and where you are going.</p>
                        </div>

                        <div class="grid grid-cols-1 gap-8 xl:grid-cols-2">
                            @foreach ($editors as $editor)
                                <div
                                    @class(['min-w-0 space-y-2', 'xl:col-span-2' => $editor['wide']])
                                    x-data="{
                                        editorId: '{{ $editor['id'] }}',
                                        initEditor() {
                                            this.$nextTick(() => {
                                                if (CKEDITOR.instances[this.editorId])
                                                    CKEDITOR.instances[this.editorId].destroy(true);
                                                const instance = CKEDITOR.replace(this.editorId, { height: {{ $editor['height'] }} });
                                                instance.on('change', () => {
                                                    document.querySelector('textarea[name={{ $editor['name'] }}]').value = instance.getData();
                                                    window.dispatchEvent(new CustomEvent('about-dirty'));
                                                });
                                            });
                                        },
                                    }"
                                    x-init="initEditor()"
                                >
                                    <div class="space-y-0.5">
                                        <label for="{{ $editor['id'] }}" class="{{ $label }}">{{ $editor['label'] }}</label>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $editor['help'] }}</p>
                                    </div>

                                    {{-- No `required` here: CKEditor hides this textarea, and a browser cannot focus a
                                         hidden required control, so an empty body blocked the submit with no message.
                                         The server rule still applies and its error shows below. --}}
                                    <textarea
                                        name="{{ $editor['name'] }}"
                                        id="{{ $editor['id'] }}"
                                        rows="{{ $editor['rows'] }}"
                                    >{{ old($editor['name'], $content->{$editor['name']}) }}</textarea>

                                    @error($editor['name'])
                                        <p class="{{ $errorText }}">{{ $message }}</p>
                                    @enderror

                                    <x-admin.copy-suggestions
                                        endpoint="admin.about-us.suggestions"
                                        :target="'#'.$editor['id']"
                                        :field="$editor['name']"
                                        :editor="$editor['id']"
                                        :fields="$aiFields"
                                        :label="$editor['suggest'][0]"
                                        :busy-label="$editor['suggest'][1]"
                                        :list-label="$editor['suggest'][2]"
                                    />
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                <!-- Settings: stays in view beside long content on wide screens -->
                <aside class="min-w-0 space-y-6 lg:sticky lg:top-24 lg:self-start">
                    <section class="{{ $card }} space-y-4" aria-labelledby="visibility-title">
                        <h2 id="visibility-title" class="text-lg font-semibold text-gray-900 dark:text-white">Visibility</h2>
                        <x-ui.checkbox name="is_active" value="1" :checked="old('is_active', $content->is_active)" label="Active (visible on site)" />
                        <p class="text-xs text-gray-500 dark:text-gray-400">Switch this off to hide the About Us page from visitors without losing its content.</p>
                    </section>

                    <section class="{{ $card }} space-y-4" aria-labelledby="hero-title">
                        <div class="space-y-1">
                            <h2 id="hero-title" class="text-lg font-semibold text-gray-900 dark:text-white">Hero image</h2>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Shown across the top of the page.</p>
                        </div>

                        <input
                            type="hidden"
                            name="hero_image_path"
                            id="hero-image-path"
                            value="{{ $content->hero_image ?? '' }}"
                        />
                        <input type="hidden" name="remove_hero_image" id="remove-hero-image" value="0" />

                        <div id="hero-image-preview" class="space-y-4">
                            @if ($content->hero_image)
                                <div class="relative aspect-[16/5] w-full overflow-hidden rounded-2xl border border-gray-200 dark:border-white/10">
                                    <img
                                        src="{{ media_url($content->hero_image) }}"
                                        alt="Current hero image"
                                        class="h-full w-full object-cover"
                                    />
                                </div>
                            @endif
                        </div>

                        <div id="hero-image-progress"></div>

                        {{-- Removal is staged, not instant: it used to confirm() and then submit the whole form,
                             saving every other edit as a side effect. Now it waits for Save and can be undone. --}}
                        <div
                            id="hero-image-removed"
                            hidden
                            role="status"
                            class="flex items-center justify-between gap-3 rounded-2xl bg-amber-50 px-4 py-3 text-xs text-amber-900 dark:bg-amber-400/10 dark:text-amber-200"
                        >
                            <span>The hero image will be removed when you save.</span>
                            <button type="button" id="undo-remove-hero-image" class="shrink-0 rounded font-semibold underline underline-offset-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current">Undo</button>
                        </div>

                        <div class="relative flex w-full cursor-pointer flex-col items-center justify-center gap-1 rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50 p-6 text-center transition-all focus-within:border-gray-900 focus-within:ring-2 focus-within:ring-gray-900 hover:border-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus-within:border-white dark:focus-within:ring-white dark:hover:border-white">
                            <svg class="size-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" /></svg>
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Click to upload or drop an image</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">JPG, PNG or WebP · 1920×600 · up to 2MB</span>
                            <input
                                type="file"
                                name="hero_image"
                                accept="image/jpeg,image/png,image/webp"
                                aria-label="Upload hero image"
                                class="absolute inset-0 size-full cursor-pointer opacity-0"
                            />
                        </div>

                        <button
                            type="button"
                            id="remove-hero-image-btn"
                            @unless ($content->hero_image) hidden @endunless
                            class="w-full rounded-lg py-1 text-xs font-medium text-gray-500 transition-colors hover:text-red-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-900 dark:text-gray-400 dark:hover:text-red-400 dark:focus-visible:outline-white"
                        >
                            Remove image
                        </button>
                    </section>
                </aside>
            </div>

            {{-- The one primary action, always in reach however long the editors make the page. --}}
            <div class="sticky bottom-4 z-20 flex items-center justify-between gap-3 rounded-2xl border border-gray-200 bg-white/90 p-3 pl-5 shadow-lg backdrop-blur dark:border-white/10 dark:bg-[#0A0A0F]/90">
                <p id="save-status" role="status" aria-live="polite" class="flex min-w-0 items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                    <span id="save-dot" class="size-2 shrink-0 rounded-full bg-gray-300 transition-colors dark:bg-gray-600" aria-hidden="true"></span>
                    <span id="save-status-text" class="truncate">No unsaved changes</span>
                </p>
                <button
                    type="submit"
                    id="save-btn"
                    class="shrink-0 rounded-full bg-gray-900 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-gray-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-900 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-60 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100 dark:focus-visible:outline-white"
                >
                    Save changes
                </button>
            </div>
        </form>
    </div>

    <script src="{{ asset('js/image-upload.js') }}"></script>
    <script>
        (function () {
            const initAboutUs = function () {
                const byId = (id) => document.getElementById(id);
                const form = byId('aboutUsForm');
                if (!form) return;

                const saveBtn = byId('save-btn');
                const saveDot = byId('save-dot');
                const saveText = byId('save-status-text');
                let dirty = false;

                function setDirty(value) {
                    dirty = value;
                    saveText.textContent = value ? 'Unsaved changes' : 'No unsaved changes';
                    saveDot.classList.toggle('bg-amber-400', value);
                    saveDot.classList.toggle('bg-gray-300', !value);
                    saveDot.classList.toggle('dark:bg-gray-600', !value);
                }

                /* Dirty tracking: plain fields bubble `input`/`change`, CKEditor announces itself, and the
                   uploader reports through onUploadComplete below. */
                const markDirty = () => setDirty(true);
                form.addEventListener('input', markDirty);
                form.addEventListener('change', markDirty);
                window.addEventListener('about-dirty', markDirty);

                form.addEventListener('submit', function () {
                    dirty = false;
                    saveBtn.disabled = true;
                    saveBtn.textContent = 'Saving…';
                });

                const resetSaveButton = function () {
                    saveBtn.disabled = false;
                    saveBtn.textContent = 'Save changes';
                };
                window.addEventListener('pageshow', resetSaveButton);

                /* Leaving with edits: a full unload gets the browser prompt, a wire:navigate visit gets a
                   confirm. Both listeners are dropped as soon as the next page is in. */
                const guardUnload = function (event) {
                    if (!dirty) return;
                    event.preventDefault();
                    event.returnValue = '';
                };
                const guardNavigate = function (event) {
                    if (dirty && !confirm('You have unsaved changes. Leave this page?')) {
                        event.preventDefault();
                    }
                };
                window.addEventListener('beforeunload', guardUnload);
                document.addEventListener('livewire:navigate', guardNavigate);
                document.addEventListener(
                    'livewire:navigated',
                    function () {
                        window.removeEventListener('beforeunload', guardUnload);
                        window.removeEventListener('pageshow', resetSaveButton);
                        window.removeEventListener('about-dirty', markDirty);
                        document.removeEventListener('livewire:navigate', guardNavigate);
                    },
                    { once: true },
                );

                /* Hero image: removal is staged until Save, and can be taken back. */
                const removeInput = byId('remove-hero-image');
                const pathInput = byId('hero-image-path');
                const preview = byId('hero-image-preview');
                const progress = byId('hero-image-progress');
                const removeBtn = byId('remove-hero-image-btn');
                const notice = byId('hero-image-removed');
                const undoBtn = byId('undo-remove-hero-image');
                let stash = null;

                removeBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    stash = { path: pathInput.value, html: preview.innerHTML };
                    removeInput.value = '1';
                    pathInput.value = '';
                    preview.innerHTML = '';
                    progress.innerHTML = '';
                    removeBtn.hidden = true;
                    notice.hidden = false;
                    setDirty(true);
                });

                undoBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (stash) {
                        pathInput.value = stash.path;
                        preview.innerHTML = stash.html;
                        stash = null;
                    }
                    removeInput.value = '0';
                    notice.hidden = true;
                    removeBtn.hidden = false;
                });

                if (typeof ImageUploader !== 'undefined') {
                    new ImageUploader({
                        fileInput: document.querySelector('input[name="hero_image"]'),
                        previewContainer: preview,
                        progressContainer: progress,
                        hiddenInput: pathInput,
                        uploadUrl: '{{ route("admin.image-upload") }}',
                        csrfToken: '{{ csrf_token() }}',
                        folder: 'about-us',
                        maxSize: 2 * 1024 * 1024,
                        acceptedTypes: ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'],
                        onUploadComplete: function () {
                            removeInput.value = '0';
                            stash = null;
                            notice.hidden = true;
                            removeBtn.hidden = false;
                            setDirty(true);
                        },
                    });
                }
            };
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initAboutUs);
            } else {
                initAboutUs();
            }
        })();
    </script>
    <style>
        .cke_chrome {
            border-color: #e5e7eb !important;
            border-radius: 12px !important;
            max-width: 100%;
        }
        .dark .cke_chrome {
            border-color: rgba(255, 255, 255, 0.1) !important;
        }
        .cke_top {
            background-color: #f9fafb !important;
            border-bottom-color: #e5e7eb !important;
            border-radius: 12px 12px 0 0 !important;
        }
        .dark .cke_top {
            background-color: rgba(255, 255, 255, 0.05) !important;
            border-bottom-color: rgba(255, 255, 255, 0.1) !important;
        }
        .cke_contents {
            background-color: #ffffff !important;
            border-radius: 0 0 12px 12px !important;
        }
        .dark .cke_contents {
            background-color: #0a0a0f !important;
        }
        .cke_editable {
            color: #111827 !important;
            padding: 15px !important;
        }
        .dark .cke_editable {
            color: #f9fafb !important;
        }
    </style>
</x-layouts::admin>