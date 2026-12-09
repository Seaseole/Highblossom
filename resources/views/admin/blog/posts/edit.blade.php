<x-layouts::admin title="Edit Blog Post">
    <div class="min-h-screen bg-[#f6f7f7] text-gray-900 dark:bg-transparent dark:text-gray-900 dark:text-white">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <!-- Top Navigation / Breadcrumb Bar -->
            <div class="flex flex-col gap-4 border-b border-gray-200 dark:border-white/10 pb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-xs font-medium tracking-[0.04em] text-gray-500 dark:text-gray-400">
                        <a
                            href="{{ route('admin.posts.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-gray-500 dark:text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M10 12L6 8l4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Posts
                        </a>
                        <span class="text-gray-400 dark:text-gray-500">/</span>
                        <span class="text-gray-700 dark:text-gray-300">Edit</span>
                        <span class="ml-1 inline-flex items-center rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2 py-0.5 font-mono text-[11px] text-gray-500 dark:text-gray-400">
                            #{{ $post->id }}
                        </span>
                    </div>

                    <h1 class="text-[28px] font-semibold leading-[1.2] tracking-[-0.02em] text-gray-900 dark:text-white">
                        {{ $post->title ?: 'Edit Blog Post' }}
                    </h1>
                    <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                        {{ $post->author ? 'Authored by '.$post->author->name.' · ' : '' }}
                        Created {{ $post->created_at?->format('M j, Y') }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @if ($post->isLive())
                        <a
                            href="{{ route('blog.show', $post) }}"
                            target="_blank"
                            class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] px-3.5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-gray-300 dark:hover:border-white/20 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                            Preview
                        </a>
                    @endif
                    <a
                        href="{{ route('admin.posts.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] px-3.5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 transition-colors hover:border-gray-300 dark:hover:border-white/20 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:text-white"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        form="edit-blog-post-form"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[var(--accent)] px-4 py-2 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                    >
                        Update Post
                    </button>
                </div>
            </div>

            <form
                id="edit-blog-post-form"
                method="POST"
                action="{{ route('admin.posts.update', $post) }}"
                enctype="multipart/form-data"
                novalidate
                x-data="postEditor"
                x-on:submit="guardSubmit($event)"
                x-on:input="refreshCounts()"
                x-on:change="refreshCounts()"
                class="grid grid-cols-1 gap-6 lg:grid-cols-12"
            >
                @csrf
                @method('PUT')

                <input type="hidden" name="content" id="content-input" value="{{ old('content', json_encode($post->content)) }}" />

                <div class="space-y-6 lg:col-span-8">
                    @include('admin.blog.posts.partials.basic-info')

                    <!-- Content Blocks -->
                    <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-200 dark:border-white/10 dark:bg-[#0A0A0F] p-5 sm:p-6">
                        <div class="mb-5 flex items-center justify-between border-b border-gray-200 dark:border-white/10 pb-4">
                            <h2 class="text-base font-medium tracking-[-0.01em] text-gray-900 dark:text-white">Content</h2>
                            <span class="rounded-full border border-gray-200 bg-[#f5f6f6] dark:border-gray-200 dark:border-white/10 dark:bg-white/5 px-2.5 py-0.5 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                Blocks
                            </span>
                        </div>
                        <livewire:block-builder name="content" :value="old('content', $post->content)" />
                    </section>

                    @include('admin.blog.posts.partials.taxonomy')
                </div>

                <div class="space-y-6 lg:col-span-4">
                    @include('admin.blog.posts.partials.publish-settings')

                    <x-blog.featured-image :existing-path="$post->featured_image_path" :deleteable="true" />

                    <button
                        type="submit"
                        class="w-full rounded-lg bg-[var(--accent)] px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-[var(--accent-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--accent)]/50"
                    >
                        Update Post
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::admin>
