@php
    // $b: JS expression referring to the block object in the surrounding Alpine scope.
    // $nesting: render depth-one sub-builders for columns/tabs/carousel editors.
    $b ??= 'block';
    $nesting ??= true;

    $labelCls = 'mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300';
    $inputCls = 'w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:focus:ring-white';
    $selectCls = 'w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm transition-all outline-none focus:ring-1 focus:ring-gray-900 dark:border-white/10 dark:bg-white/5 dark:text-gray-100 dark:focus:ring-[var(--color-admin-accent)]';
    $btnCls = 'rounded-xl bg-gray-100 px-3 py-2 text-sm font-medium transition-colors hover:bg-gray-200 dark:bg-white/5 dark:hover:bg-white/10';
    $entryCls = 'space-y-2 rounded-xl border border-gray-200 p-3 dark:border-white/10';
    $addEntryCls = 'text-sm font-medium underline text-gray-700 dark:text-gray-300';
    $removeIconCls = 'p-2 text-red-500 hover:bg-red-50 rounded-lg disabled:opacity-30 dark:hover:bg-red-900/20';
    $noNestingNote = 'This block nests other blocks, and nested editing stops here. Its inner blocks can only be edited at the top level.';
@endphp

<template x-if="{{ $b }}.type === 'paragraph'">
    <div
        x-data="{
            editorId: 'paragraph-editor-' + {{ $b }}.id,
            initEditor() {
                this.$nextTick(() => {
                    if (CKEDITOR.instances[this.editorId]) CKEDITOR.instances[this.editorId].destroy(true);
                    const instance = CKEDITOR.replace(this.editorId, { height: 200 });
                    if ({{ $b }}.attributes.content) {
                        instance.setData({{ $b }}.attributes.content);
                    }
                    const push = () => {
                        {{ $b }}.attributes.content = instance.getData();
                    };
                    instance.on('change', push);
                    instance.on('blur', push);
                });
            },
        }"
        x-init="initEditor()"
    >
        <label class="{{ $labelCls }}">Content</label>
        <textarea :id="editorId" x-model="{{ $b }}.attributes.content" class="{{ $inputCls }}"></textarea>

        <x-admin.copy-suggestions
            endpoint="admin.posts.block-suggestions"
            :block="$b"
            :block-fields="['content']"
            label="Suggest paragraph with AI"
            busy-label="Weaving paragraphs…"
            list-label="Suggested paragraphs"
        />
    </div>
</template>

<template x-if="{{ $b }}.type === 'heading'">
    <div class="space-y-4">
        <div>
            <label class="{{ $labelCls }}">Heading Text</label>
            <input type="text" x-model="{{ $b }}.attributes.content" class="{{ $inputCls }}" />
        </div>
        <div>
            <label class="{{ $labelCls }}">Level</label>
            <select x-model="{{ $b }}.attributes.level" class="{{ $selectCls }}">
                @for ($level = 1; $level <= 6; $level++)
                    <option value="h{{ $level }}">H{{ $level }}</option>
                @endfor
            </select>
        </div>

        <x-admin.copy-suggestions
            endpoint="admin.posts.block-suggestions"
            :block="$b"
            :block-fields="['content']"
            label="Suggest headings with AI"
            busy-label="Weaving headings…"
            list-label="Suggested headings"
        />
    </div>
</template>

<template x-if="{{ $b }}.type === 'image'">
    <div class="space-y-4">
        <div>
            <label class="{{ $labelCls }}">Single Image</label>
            <p class="mb-2 text-xs text-gray-400">Used when the image set below is empty.</p>
            <div class="flex items-center gap-2">
                <input type="text" x-model="{{ $b }}.attributes.src" class="{{ $inputCls }}" placeholder="Image URL" />
                <button type="button" @click="openPicker({{ $b }}, 'src')" class="{{ $btnCls }}">Library</button>
                <label class="{{ $btnCls }} cursor-pointer">
                    Upload
                    <input
                        type="file"
                        class="hidden"
                        accept="image/*"
                        @change="$wire.setActiveImageUpload({{ $b }}.id, 'src').then(() => $wire.upload('imageUpload', $event.target.files[0]))"
                    />
                </label>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="{{ $labelCls }}">Alt Text</label>
                <input type="text" x-model="{{ $b }}.attributes.alt" class="{{ $inputCls }}" />
            </div>
            <div>
                <label class="{{ $labelCls }}">Caption</label>
                <input type="text" x-model="{{ $b }}.attributes.caption" class="{{ $inputCls }}" />
            </div>
        </div>

        <div class="border-t border-gray-200 pt-4 dark:border-white/10">
            <div class="mb-2 flex items-center justify-between">
                <div>
                    <label class="{{ $labelCls }} mb-0">Image Set</label>
                    <p class="text-xs text-gray-400">Shown as a grid with a full-screen viewer. Up to 24 images.</p>
                </div>
                <button
                    type="button"
                    @click="openPicker({{ $b }}, 'images', { multiple: true })"
                    :disabled="{{ $b }}.attributes.images.length >= 24"
                    class="{{ $btnCls }} shrink-0 disabled:opacity-40"
                >
                    Select from Library
                </button>
            </div>
            <div class="space-y-3">
                <template x-for="(img, ii) in {{ $b }}.attributes.images" :key="ii">
                    <div class="{{ $entryCls }}">
                        <div class="flex items-center gap-2">
                            <img :src="mediaSrc(img.src)" alt="" class="h-12 w-12 shrink-0 rounded-lg border border-gray-200 object-cover dark:border-white/10" />
                            <input type="text" x-model="{{ $b }}.attributes.images[ii].src" class="{{ $inputCls }}" placeholder="Image URL" />
                            <button type="button" @click="openPicker({{ $b }}, 'images.' + ii + '.src')" class="{{ $btnCls }}">Library</button>
                            <label class="{{ $btnCls }} cursor-pointer">
                                Upload
                                <input
                                    type="file"
                                    class="hidden"
                                    accept="image/*"
                                    @change="$wire.setActiveImageUpload({{ $b }}.id, 'images.' + ii + '.src').then(() => $wire.upload('imageUpload', $event.target.files[0]))"
                                />
                            </label>
                            <button type="button" @click="moveImageSetEntry({{ $b }}, ii, -1)" :disabled="ii === 0" class="{{ $removeIconCls }}" title="Move up" aria-label="Move image up">
                                ↑
                            </button>
                            <button type="button" @click="moveImageSetEntry({{ $b }}, ii, 1)" :disabled="ii === {{ $b }}.attributes.images.length - 1" class="{{ $removeIconCls }}" title="Move down" aria-label="Move image down">
                                ↓
                            </button>
                            <button type="button" @click="removeImageSetEntry({{ $b }}, ii)" class="{{ $removeIconCls }}" title="Remove image" aria-label="Remove image">
                                X
                            </button>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" x-model="{{ $b }}.attributes.images[ii].alt" class="{{ $inputCls }}" placeholder="Alt text" />
                            <input type="text" x-model="{{ $b }}.attributes.images[ii].caption" class="{{ $inputCls }}" placeholder="Caption" />
                        </div>
                        <p x-show="! img.alt" class="text-xs text-amber-600 dark:text-amber-400">
                            No alt text — this image will score poorly on accessibility and search.
                        </p>
                    </div>
                </template>
                <div class="flex items-center justify-between">
                    <button type="button" @click="addImageSetEntry({{ $b }})" class="{{ $addEntryCls }}">Add Image</button>
                    <span class="text-xs text-gray-400" x-text="{{ $b }}.attributes.images.length + ' / 24'"></span>
                </div>
            </div>
        </div>
    </div>
</template>

<template x-if="{{ $b }}.type === 'quote'">
    <div class="space-y-4">
        <div>
            <label class="{{ $labelCls }}">Quote</label>
            <textarea x-model="{{ $b }}.attributes.content" class="{{ $inputCls }}" rows="3"></textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="{{ $labelCls }}">Author</label>
                <input type="text" x-model="{{ $b }}.attributes.author" class="{{ $inputCls }}" />
            </div>
            <div>
                <label class="{{ $labelCls }}">Citation</label>
                <input type="text" x-model="{{ $b }}.attributes.cite" class="{{ $inputCls }}" />
            </div>
        </div>
    </div>
</template>

<template x-if="{{ $b }}.type === 'cta'">
    <div class="space-y-4">
        <div>
            <label class="{{ $labelCls }}">Title</label>
            <input type="text" x-model="{{ $b }}.attributes.title" class="{{ $inputCls }}" />
        </div>
        <div>
            <label class="{{ $labelCls }}">Description</label>
            <textarea x-model="{{ $b }}.attributes.description" class="{{ $inputCls }}" rows="2"></textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="{{ $labelCls }}">Button Text</label>
                <input type="text" x-model="{{ $b }}.attributes.button_text" class="{{ $inputCls }}" />
            </div>
            <div>
                <label class="{{ $labelCls }}">Button URL</label>
                <input type="text" x-model="{{ $b }}.attributes.button_url" class="{{ $inputCls }}" />
            </div>
        </div>

        <x-admin.copy-suggestions
            endpoint="admin.posts.block-suggestions"
            :block="$b"
            :block-fields="['title', 'description', 'button_text']"
            label="Suggest with AI"
            busy-label="Weaving copy…"
            list-label="Suggested copy"
        />
    </div>
</template>

<template x-if="{{ $b }}.type === 'video'">
    <div
        class="space-y-4"
        x-data="{
            videoMode: (() => {
                const src = {{ $b }}.attributes.src || '';
                if (src.startsWith('http')) return 'url';
                return src ? 'upload' : 'url';
            })(),
            previewData: null,
            uploadState: {{ $b }}.attributes.src && ! {{ $b }}.attributes.src.startsWith('http') ? 'done' : 'idle',
            uploadProgress: 0,
            uploadError: null,
            uploadFileName: '',
            uploadFileSize: 0,
            justUploaded: false,
            isDragging: false,
            maxBytes: 60 * 1024 * 1024,
            get isTempSrc() {
                return ({{ $b }}.attributes.src || '').startsWith('temp://');
            },
            get attachedName() {
                if (this.uploadFileName) return this.uploadFileName;
                const src = {{ $b }}.attributes.src || '';
                return src ? src.split('/').pop() : '';
            },
            async detectVideo() {
                if (! {{ $b }}.attributes.src) {
                    this.previewData = null;

                    return;
                }
                this.previewData = await $wire.detectVideoUrl({{ $b }}.attributes.src);
            },
            formatBytes(bytes) {
                if (! bytes) return '0 MB';
                const mb = bytes / (1024 * 1024);
                return mb >= 1 ? mb.toFixed(1) + ' MB' : Math.max(1, Math.round(bytes / 1024)) + ' KB';
            },
            pickFile(file) {
                if (! file) return;
                this.justUploaded = false;
                this.uploadError = null;
                const ext = (file.name.split('.').pop() || '').toLowerCase();
                const types = ['video/mp4', 'video/webm', 'video/quicktime', 'video/x-msvideo'];
                if (! ['mp4', 'webm', 'mov', 'avi'].includes(ext) && ! types.includes(file.type)) {
                    this.uploadState = 'error';
                    this.uploadError = 'That file type is not supported. Use MP4, WebM, MOV or AVI.';
                    return;
                }
                if (file.size > this.maxBytes) {
                    this.uploadState = 'error';
                    this.uploadError = 'That video is ' + this.formatBytes(file.size) + '. The limit is 60 MB.';
                    return;
                }
                this.uploadFileName = file.name;
                this.uploadFileSize = file.size;
                this.uploadProgress = 0;
                this.uploadState = 'uploading';
                this.$refs.videoInput.value = '';
                $wire.startVideoUpload({{ $b }}.id).then(() => {
                    $wire.upload(
                        'videoUpload',
                        file,
                        () => { if (this.uploadState === 'uploading') this.uploadState = 'processing'; },
                        () => {
                            this.uploadState = 'error';
                            this.uploadError = 'The upload failed. Check your connection and try again.';
                        },
                        (event) => {
                            this.uploadProgress = event.detail.progress;
                            if (this.uploadProgress >= 100 && this.uploadState === 'uploading') this.uploadState = 'processing';
                        },
                        () => { this.uploadProgress = 0; this.uploadState = {{ $b }}.attributes.src ? 'done' : 'idle'; },
                    );
                });
            },
            cancelUpload() {
                $wire.cancelUpload('videoUpload');
                this.uploadProgress = 0;
                this.uploadState = {{ $b }}.attributes.src ? 'done' : 'idle';
            },
            removeVideo() {
                {{ $b }}.attributes.src = '';
                {{ $b }}.attributes.poster = '';
                this.previewData = null;
                this.uploadState = 'idle';
                this.uploadFileName = '';
                this.uploadFileSize = 0;
                this.justUploaded = false;
                this.uploadError = null;
            },
        }"
        x-init="detectVideo()"
        @video-uploaded.window="if (($event.detail[0] || $event.detail).id === {{ $b }}.id) { uploadState = 'done'; justUploaded = true; uploadError = null; detectVideo(); }"
    >
        <div class="inline-flex rounded-xl border border-gray-200 bg-gray-50 p-1 dark:border-white/10 dark:bg-white/5" role="group" aria-label="Video source">
            <button
                type="button"
                @click="videoMode = 'url'"
                :aria-pressed="videoMode === 'url'"
                class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-sm font-medium transition-all duration-200"
                :class="videoMode === 'url' ? 'bg-white text-gray-900 shadow-sm dark:bg-white/10 dark:text-white' : 'text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'"
            >
                <svg class="h-4 w-4" :class="videoMode === 'url' ? 'text-admin-accent' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" /></svg>
                External URL
            </button>
            <button
                type="button"
                @click="videoMode = 'upload'"
                :aria-pressed="videoMode === 'upload'"
                class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-sm font-medium transition-all duration-200"
                :class="videoMode === 'upload' ? 'bg-white text-gray-900 shadow-sm dark:bg-white/10 dark:text-white' : 'text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'"
            >
                <svg class="h-4 w-4" :class="videoMode === 'upload' ? 'text-admin-accent' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                Upload File
            </button>
        </div>

        <div x-show="videoMode === 'url'" x-transition.opacity.duration.200ms>
            <template x-if="isTempSrc">
                <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm dark:border-white/10 dark:bg-white/5">
                    <span class="text-gray-600 dark:text-gray-300">An uploaded file is attached to this block.</span>
                    <button type="button" @click="removeVideo()" class="shrink-0 font-medium text-admin-accent hover:underline">Clear it and use a URL</button>
                </div>
            </template>
            <input
                x-show="! isTempSrc"
                type="url"
                x-model="{{ $b }}.attributes.src"
                @input.debounce="detectVideo()"
                class="{{ $inputCls }}"
                placeholder="https://youtube.com/..."
            />
        </div>

        <div x-show="videoMode === 'upload'" x-transition.opacity.duration.200ms class="space-y-3">
            <input
                type="file"
                x-ref="videoInput"
                class="hidden"
                accept="video/mp4,video/webm,video/quicktime,video/x-msvideo,.mp4,.webm,.mov,.avi"
                @change="pickFile($event.target.files[0])"
            />

            <div
                x-show="uploadState === 'error' && uploadError"
                x-transition:enter="hb-vu-shake"
                class="flex items-start gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600 dark:border-red-500/30 dark:bg-red-900/20 dark:text-red-300"
                role="alert"
            >
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                <span x-text="uploadError"></span>
            </div>

            <div
                x-show="uploadState === 'idle' || uploadState === 'error'"
                @dragover.prevent="isDragging = true"
                @dragleave.prevent="if (! $event.currentTarget.contains($event.relatedTarget)) isDragging = false"
                @drop.prevent="isDragging = false; pickFile($event.dataTransfer.files[0])"
            >
                <div
                    role="button"
                    tabindex="0"
                    aria-label="Upload video file"
                    @click="$refs.videoInput.click()"
                    @keydown.enter.prevent="$refs.videoInput.click()"
                    @keydown.space.prevent="$refs.videoInput.click()"
                    class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed px-6 py-10 text-center outline-none transition-all duration-300 focus-visible:ring-2 focus-visible:ring-admin-accent/60"
                    :class="isDragging
                        ? 'scale-[1.01] border-admin-accent bg-admin-accent/5'
                        : 'border-gray-300 bg-gray-50 hover:border-admin-accent/60 hover:bg-admin-accent/[0.03] dark:border-white/15 dark:bg-white/5 dark:hover:border-admin-accent/60'"
                >
                    <div
                        class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-admin-accent/10 transition-transform duration-300"
                        :class="isDragging ? 'hb-vu-float scale-110' : ''"
                    >
                        <svg class="h-8 w-8 text-admin-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>
                    </div>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white" x-text="isDragging ? 'Drop it to upload' : 'Drag & drop your video here'"></p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">or click to browse. MP4, WebM, MOV or AVI, up to 60 MB.</p>
                </div>
            </div>

            <div x-show="uploadState === 'uploading'" x-transition:enter="hb-vu-rise" class="rounded-2xl border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-white/5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-admin-accent/10">
                        <svg class="h-5 w-5 text-admin-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-gray-900 dark:text-white" x-text="uploadFileName"></p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            <span x-text="formatBytes(uploadFileSize * uploadProgress / 100)"></span> of <span x-text="formatBytes(uploadFileSize)"></span>
                        </p>
                    </div>
                    <button type="button" @click="cancelUpload()" class="shrink-0 rounded-lg px-2.5 py-1.5 text-xs font-medium text-gray-500 transition-colors hover:bg-gray-200 hover:text-gray-900 dark:hover:bg-white/10 dark:hover:text-white">Cancel</button>
                </div>
                <div class="mt-3 flex items-center gap-3">
                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-gray-200 dark:bg-white/10">
                        <div class="relative h-full overflow-hidden rounded-full bg-admin-accent transition-[width] duration-300 ease-out" :style="'width: ' + uploadProgress + '%'">
                            <span class="hb-vu-shimmer absolute inset-y-0 w-1/3 bg-white/30"></span>
                        </div>
                    </div>
                    <span class="w-10 shrink-0 text-right text-xs font-semibold tabular-nums text-gray-700 dark:text-gray-300" x-text="uploadProgress + '%'"></span>
                </div>
                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Uploading. Keep this tab open until it finishes.</p>
            </div>

            <div x-show="uploadState === 'processing'" x-transition:enter="hb-vu-rise" class="rounded-2xl border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-white/5">
                <div class="flex items-center gap-3">
                    <span class="hb-vu-spinner h-5 w-5 shrink-0 rounded-full border-2 border-admin-accent/25 border-t-admin-accent"></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                            Generating preview
                            <span class="hb-vu-dots"><i class="inline-block">.</i><i class="inline-block">.</i><i class="inline-block">.</i></span>
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Extracting a poster frame. Large videos can take a moment.</p>
                    </div>
                </div>
                <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-200 dark:bg-white/10">
                    <div class="hb-vu-indeterminate h-full w-1/3 rounded-full bg-admin-accent/70"></div>
                </div>
            </div>

            <div x-show="uploadState === 'done' && {{ $b }}.attributes.src" x-transition:enter="hb-vu-rise" class="flex items-center gap-3 rounded-2xl border border-gray-200 bg-gray-50 p-3 dark:border-white/10 dark:bg-white/5">
                <template x-if="{{ $b }}.attributes.poster">
                    <img :src="mediaSrc({{ $b }}.attributes.poster)" alt="" class="h-12 w-20 shrink-0 rounded-lg border border-gray-200 object-cover dark:border-white/10" />
                </template>
                <template x-if="! {{ $b }}.attributes.poster">
                    <div class="flex h-12 w-20 shrink-0 items-center justify-center rounded-lg bg-admin-accent/10">
                        <svg class="h-5 w-5 text-admin-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>
                    </div>
                </template>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-gray-900 dark:text-white" x-text="attachedName"></p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        <span x-show="uploadFileSize" x-text="formatBytes(uploadFileSize)"></span>
                        <span x-show="justUploaded" x-transition:enter="hb-vu-pop" class="ml-1 inline-flex items-center gap-1 font-medium text-green-600 dark:text-green-400">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                            Uploaded
                        </span>
                    </p>
                </div>
                <div class="flex shrink-0 items-center gap-1">
                    <button type="button" @click="$refs.videoInput.click()" class="{{ $btnCls }}">Replace</button>
                    <button type="button" @click="removeVideo()" class="rounded-xl px-3 py-2 text-sm font-medium text-red-500 transition-colors hover:bg-red-50 dark:hover:bg-red-900/20">Remove</button>
                </div>
            </div>
        </div>

        <div x-show="previewData && previewData.valid" class="mt-4">
            <template x-if="previewData && previewData.uses_iframe">
                <div class="aspect-video w-full">
                    <iframe :src="previewData.embed_url" referrerpolicy="strict-origin-when-cross-origin" class="h-full w-full rounded-lg" frameborder="0" allowfullscreen></iframe>
                </div>
            </template>
            <template x-if="previewData && ! previewData.uses_iframe">
                <div wire:ignore>
                    <div
                        class="hb-player"
                        data-hb-player
                        data-hb-player-eager
                        x-bind:data-hb-src="mediaSrc({{ $b }}.attributes.src)"
                        x-bind:data-hb-kind="previewData.source_type === 'hls' ? 'hls' : previewData.source_type === 'dash' ? 'dash' : 'file'"
                        x-bind:data-hb-poster="{{ $b }}.attributes.poster ? mediaSrc({{ $b }}.attributes.poster) : null"
                    >
                        <div class="hb-player-facade" data-hb-player-facade>
                            <img class="hb-player-poster" x-show="{{ $b }}.attributes.poster" x-bind:src="{{ $b }}.attributes.poster ? mediaSrc({{ $b }}.attributes.poster) : null" alt="" />
                            <button type="button" class="hb-player-play" data-hb-player-play aria-label="{{ __('Play video') }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5.5v13l11-6.5z" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
            <p class="mt-2 text-xs text-green-500" x-text="'Source detected: ' + (previewData ? previewData.source_label : '')"></p>
        </div>
        <div
            x-show="previewData && ! previewData.valid"
            class="mt-2 rounded-lg bg-red-50 p-2 text-xs text-red-500 dark:bg-red-900/20"
            x-text="previewData ? previewData.error : ''"
        ></div>
    </div>
</template>

<template x-if="{{ $b }}.type === 'code'">
    <div class="space-y-4">
        <div>
            <label class="{{ $labelCls }}">Language</label>
            <input type="text" x-model="{{ $b }}.attributes.language" class="{{ $inputCls }}" placeholder="php, javascript, bash…" />
        </div>
        <div>
            <label class="{{ $labelCls }}">Code</label>
            <textarea
                x-model="{{ $b }}.attributes.content"
                rows="8"
                spellcheck="false"
                class="{{ $inputCls }} font-mono"
            ></textarea>
        </div>
    </div>
</template>

<template x-if="{{ $b }}.type === 'list'">
    <div class="space-y-4">
        <div class="flex gap-4">
            <label class="flex items-center gap-2">
                <input type="radio" x-model="{{ $b }}.attributes.type" value="unordered" /><span class="text-sm">Unordered</span>
            </label>
            <label class="flex items-center gap-2">
                <input type="radio" x-model="{{ $b }}.attributes.type" value="ordered" /><span class="text-sm">Ordered</span>
            </label>
        </div>
        <textarea
            x-model="{{ $b }}.attributes.itemsRaw"
            @input="{{ $b }}.attributes.items = $event.target.value.split('\n')"
            class="{{ $inputCls }}"
            rows="4"
            placeholder="Items (one per line)"
        ></textarea>
    </div>
</template>

<template x-if="{{ $b }}.type === 'alert'">
    <div class="space-y-4">
        <select x-model="{{ $b }}.attributes.type" class="{{ $selectCls }}">
            <option value="info">Info</option>
            <option value="warning">Warning</option>
            <option value="danger">Danger</option>
            <option value="success">Success</option>
        </select>
        <input type="text" x-model="{{ $b }}.attributes.title" class="{{ $inputCls }}" placeholder="Title" />
        <textarea x-model="{{ $b }}.attributes.content" class="{{ $inputCls }}" placeholder="Message"></textarea>
        <x-ui.checkbox x-model="{{ $b }}.attributes.dismissible" label="Dismissible" />

        <x-admin.copy-suggestions
            endpoint="admin.posts.block-suggestions"
            :block="$b"
            :block-fields="['title', 'content']"
            label="Suggest with AI"
            busy-label="Weaving copy…"
            list-label="Suggested copy"
        />
    </div>
</template>

<template x-if="{{ $b }}.type === 'html'">
    <div>
        <textarea x-model="{{ $b }}.attributes.content" class="{{ $inputCls }} font-mono" rows="6"></textarea>
    </div>
</template>

<template x-if="{{ $b }}.type === 'embed'">
    <div class="space-y-4">
        <input type="url" x-model="{{ $b }}.attributes.url" class="{{ $inputCls }}" placeholder="URL" />
        <input type="text" x-model="{{ $b }}.attributes.title" class="{{ $inputCls }}" placeholder="Title" />
    </div>
</template>

<template x-if="{{ $b }}.type === 'divider'">
    <div class="space-y-4">
        <select x-model="{{ $b }}.attributes.style" class="{{ $selectCls }}">
            <option value="line">Line</option>
            <option value="dots">Dots</option>
            <option value="space">Space</option>
        </select>
        <select x-model="{{ $b }}.attributes.size" class="{{ $selectCls }}">
            <option value="sm">Small</option>
            <option value="md">Medium</option>
            <option value="lg">Large</option>
        </select>
    </div>
</template>

<template x-if="{{ $b }}.type === 'countdown'">
    <div class="space-y-4">
        <input type="datetime-local" x-model="{{ $b }}.attributes.target_date" class="{{ $inputCls }}" />
        <input type="text" x-model="{{ $b }}.attributes.label" class="{{ $inputCls }}" placeholder="Label" />
    </div>
</template>

<template x-if="{{ $b }}.type === 'poll'">
    <div class="space-y-4">
        <input type="text" x-model="{{ $b }}.attributes.question" class="{{ $inputCls }}" placeholder="Question" />
        <div class="space-y-2">
            <template x-if="Array.isArray({{ $b }}.attributes.options)">
                <template x-for="(opt, optIdx) in {{ $b }}.attributes.options" :key="optIdx">
                    <div class="flex items-center gap-2">
                        <input type="text" x-model="{{ $b }}.attributes.options[optIdx]" class="{{ $inputCls }}" />
                        <button
                            type="button"
                            @click="{{ $b }}.attributes.options.splice(optIdx, 1)"
                            :disabled="{{ $b }}.attributes.options.length <= 2"
                            class="{{ $removeIconCls }}"
                            title="Polls need at least two options"
                        >
                            X
                        </button>
                    </div>
                </template>
            </template>
            <button
                type="button"
                @click="
                    if (! Array.isArray({{ $b }}.attributes.options)) {{ $b }}.attributes.options = [];
                    {{ $b }}.attributes.options.push('New Option');
                "
                class="{{ $addEntryCls }}"
            >
                Add Option
            </button>
        </div>
        <div class="flex flex-col gap-2">
            <x-ui.checkbox x-model="{{ $b }}.attributes.allow_multiple" label="Allow multiple" />
            <x-ui.checkbox x-model="{{ $b }}.attributes.show_results" label="Show results" />
        </div>
    </div>
</template>

<template x-if="{{ $b }}.type === 'gallery'">
    <div class="space-y-4">
        <div>
            <label class="{{ $labelCls }}">Columns</label>
            <select x-model.number="{{ $b }}.attributes.columns" class="{{ $selectCls }}">
                @for ($columns = 1; $columns <= 6; $columns++)
                    <option value="{{ $columns }}">{{ $columns }}</option>
                @endfor
            </select>
        </div>
        <div class="space-y-3">
            <template x-for="(img, gi) in {{ $b }}.attributes.images" :key="gi">
                <div class="{{ $entryCls }}">
                    <div class="flex items-center gap-2">
                        <input type="text" x-model="{{ $b }}.attributes.images[gi].src" class="{{ $inputCls }}" placeholder="Image URL" />
                        <button type="button" @click="openPicker({{ $b }}, 'images.' + gi + '.src')" class="{{ $btnCls }}">Library</button>
                        <label class="{{ $btnCls }} cursor-pointer">
                            Upload
                            <input
                                type="file"
                                class="hidden"
                                accept="image/*"
                                @change="$wire.setActiveImageUpload({{ $b }}.id, 'images.' + gi + '.src').then(() => $wire.upload('imageUpload', $event.target.files[0]))"
                            />
                        </label>
                        <button type="button" @click="removeGalleryImage({{ $b }}, gi)" class="{{ $removeIconCls }}" title="Remove image" aria-label="Remove image">
                            X
                        </button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="{{ $b }}.attributes.images[gi].alt" class="{{ $inputCls }}" placeholder="Alt text" />
                        <input type="text" x-model="{{ $b }}.attributes.images[gi].caption" class="{{ $inputCls }}" placeholder="Caption" />
                    </div>
                </div>
            </template>
            <button type="button" @click="addGalleryImage({{ $b }})" class="{{ $addEntryCls }}">Add Image</button>
        </div>
    </div>
</template>

<template x-if="{{ $b }}.type === 'table'">
    <div class="space-y-4">
        <div>
            <label class="{{ $labelCls }}">Caption</label>
            <input type="text" x-model="{{ $b }}.attributes.caption" class="{{ $inputCls }}" />
        </div>
        <div class="space-y-2">
            <label class="{{ $labelCls }}">Columns</label>
            <template x-for="(header, ci) in {{ $b }}.attributes.headers" :key="ci">
                <div class="flex items-center gap-2">
                    <input type="text" x-model="{{ $b }}.attributes.headers[ci]" class="{{ $inputCls }}" placeholder="Column name" />
                    <button
                        type="button"
                        @click="removeTableColumn({{ $b }}, ci)"
                        :disabled="{{ $b }}.attributes.headers.length <= 1"
                        class="{{ $removeIconCls }}"
                        title="Remove column"
                        aria-label="Remove column"
                    >
                        X
                    </button>
                </div>
            </template>
            <div class="flex gap-4">
                <button type="button" @click="addTableColumn({{ $b }})" class="{{ $addEntryCls }}">Add Column</button>
            </div>
        </div>
        <div class="space-y-2">
            <label class="{{ $labelCls }}">Rows</label>
            <template x-for="(row, ri) in {{ $b }}.attributes.rows" :key="ri">
                <div class="{{ $entryCls }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="grid flex-1 gap-2" :style="'grid-template-columns: repeat(' + {{ $b }}.attributes.headers.length + ', minmax(0, 1fr))'">
                            <template x-for="(cell, ci) in row" :key="ci">
                                <input type="text" x-model="{{ $b }}.attributes.rows[ri][ci]" class="{{ $inputCls }}" placeholder="Cell" />
                            </template>
                        </div>
                        <button type="button" @click="removeTableRow({{ $b }}, ri)" class="{{ $removeIconCls }}" title="Remove row" aria-label="Remove row">
                            X
                        </button>
                    </div>
                </div>
            </template>
            <button type="button" @click="addTableRow({{ $b }})" class="{{ $addEntryCls }}">Add Row</button>
        </div>
    </div>
</template>

<template x-if="{{ $b }}.type === 'accordion'">
    <div class="space-y-4">
        <x-ui.checkbox x-model="{{ $b }}.attributes.multiple_open" label="Allow multiple open items" />
        <div class="space-y-3">
            <template x-for="(item, ai) in {{ $b }}.attributes.items" :key="ai">
                <div class="{{ $entryCls }}">
                    <div class="flex items-center gap-2">
                        <input type="text" x-model="{{ $b }}.attributes.items[ai].title" class="{{ $inputCls }}" placeholder="Question / title" />
                        <button type="button" @click="removeAccordionItem({{ $b }}, ai)" class="{{ $removeIconCls }}" title="Remove item" aria-label="Remove item">
                            X
                        </button>
                    </div>
                    <textarea x-model="{{ $b }}.attributes.items[ai].content" class="{{ $inputCls }}" rows="3" placeholder="Answer / content"></textarea>
                </div>
            </template>
            <button type="button" @click="addAccordionItem({{ $b }})" class="{{ $addEntryCls }}">Add Item</button>
        </div>
    </div>
</template>

<template x-if="{{ $b }}.type === 'form'">
    <div class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="{{ $labelCls }}">Submit Button Text</label>
                <input type="text" x-model="{{ $b }}.attributes.submit_text" class="{{ $inputCls }}" />
            </div>
            <div>
                <label class="{{ $labelCls }}">Action URL</label>
                <input type="url" x-model="{{ $b }}.attributes.action_url" class="{{ $inputCls }}" placeholder="https://…" />
            </div>
        </div>
        <div class="space-y-3">
            <label class="{{ $labelCls }}">Fields</label>
            <template x-for="(field, fi) in {{ $b }}.attributes.fields" :key="fi">
                <div class="{{ $entryCls }}">
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="{{ $b }}.attributes.fields[fi].name" class="{{ $inputCls }}" placeholder="Field name" />
                        <input type="text" x-model="{{ $b }}.attributes.fields[fi].label" class="{{ $inputCls }}" placeholder="Label" />
                    </div>
                    <div class="flex items-center gap-2">
                        <select x-model="{{ $b }}.attributes.fields[fi].type" class="{{ $selectCls }}">
                            <option value="text">Text</option>
                            <option value="email">Email</option>
                            <option value="textarea">Textarea</option>
                            <option value="select">Select</option>
                            <option value="checkbox">Checkbox</option>
                            <option value="radio">Radio</option>
                        </select>
                        <x-ui.checkbox x-model="{{ $b }}.attributes.fields[fi].required" label="Required" />
                        <button type="button" @click="removeFormField({{ $b }}, fi)" class="{{ $removeIconCls }}" title="Remove field" aria-label="Remove field">
                            X
                        </button>
                    </div>
                    <input
                        type="text"
                        x-show="[ 'select', 'radio' ].includes({{ $b }}.attributes.fields[fi].type)"
                        x-model="{{ $b }}.attributes.fields[fi].optionsRaw"
                        @blur="syncFieldOptions({{ $b }}, fi)"
                        class="{{ $inputCls }}"
                        placeholder="Options, comma separated"
                    />
                </div>
            </template>
            <button type="button" @click="addFormField({{ $b }})" class="{{ $addEntryCls }}">Add Field</button>
        </div>
    </div>
</template>

<template x-if="{{ $b }}.type === 'columns'">
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <p class="text-xs text-gray-400">Widths use a 12-column grid.</p>
            <button type="button" @click="addLayoutColumn({{ $b }})" class="{{ $addEntryCls }}">Add Column</button>
        </div>
        <template x-for="(col, ci) in {{ $b }}.attributes.columns" :key="ci">
            <div class="{{ $entryCls }}">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300" x-text="'Column ' + (ci + 1)"></span>
                    <select x-model.number="{{ $b }}.attributes.column_widths[ci]" class="{{ $selectCls }} max-w-32">
                        @for ($width = 1; $width <= 12; $width++)
                            <option value="{{ $width }}">{{ $width }}/12</option>
                        @endfor
                    </select>
                    <button
                        type="button"
                        @click="removeLayoutColumn({{ $b }}, ci)"
                        :disabled="{{ $b }}.attributes.columns.length <= 1"
                        class="{{ $removeIconCls }}"
                        title="Remove column"
                        aria-label="Remove column"
                    >
                        X
                    </button>
                </div>
                @if ($nesting)
                    @include('livewire.block-builder.nested-list', ['list' => $b.'.attributes.columns[ci]'])
                @else
                    <p class="text-xs italic text-gray-400">{{ $noNestingNote }}</p>
                @endif
            </div>
        </template>
    </div>
</template>

<template x-if="{{ $b }}.type === 'tabs'">
    <div class="space-y-4">
        <div class="flex justify-end">
            <button type="button" @click="addTab({{ $b }})" class="{{ $addEntryCls }}">Add Tab</button>
        </div>
        <template x-for="(tab, ti) in {{ $b }}.attributes.tabs" :key="ti">
            <div class="{{ $entryCls }}">
                <div class="flex items-center gap-2">
                    <input type="text" x-model="{{ $b }}.attributes.tabs[ti].label" class="{{ $inputCls }}" placeholder="Tab label" />
                    <button
                        type="button"
                        @click="removeTab({{ $b }}, ti)"
                        :disabled="{{ $b }}.attributes.tabs.length <= 1"
                        class="{{ $removeIconCls }}"
                        title="Remove tab"
                        aria-label="Remove tab"
                    >
                        X
                    </button>
                </div>
                @if ($nesting)
                    @include('livewire.block-builder.nested-list', ['list' => $b.'.attributes.tabs[ti].content'])
                @else
                    <p class="text-xs italic text-gray-400">{{ $noNestingNote }}</p>
                @endif
            </div>
        </template>
    </div>
</template>

<template x-if="{{ $b }}.type === 'carousel'">
    <div class="space-y-4">
        <div class="grid grid-cols-2 items-end gap-4">
            <div>
                <label class="{{ $labelCls }}">Interval (seconds)</label>
                <input type="number" min="1" max="60" x-model.number="{{ $b }}.attributes.interval" class="{{ $inputCls }}" />
            </div>
            <x-ui.checkbox x-model="{{ $b }}.attributes.autoplay" label="Autoplay" />
        </div>
        <div class="flex justify-end">
            <button type="button" @click="addSlide({{ $b }})" class="{{ $addEntryCls }}">Add Slide</button>
        </div>
        <template x-for="(slide, si) in {{ $b }}.attributes.slides" :key="si">
            <div class="{{ $entryCls }}">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300" x-text="'Slide ' + (si + 1)"></span>
                    <button type="button" @click="removeSlide({{ $b }}, si)" class="{{ $removeIconCls }}" title="Remove slide" aria-label="Remove slide">
                        X
                    </button>
                </div>
                @if ($nesting)
                    @include('livewire.block-builder.nested-list', ['list' => $b.'.attributes.slides[si]'])
                @else
                    <p class="text-xs italic text-gray-400">{{ $noNestingNote }}</p>
                @endif
            </div>
        </template>
    </div>
</template>
