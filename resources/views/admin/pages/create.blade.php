<x-layouts::admin title="New Page">
    <div class="mx-auto w-full max-w-[1400px] space-y-8 py-6 sm:py-10">
        <div class="flex items-center justify-between">
            <div class="space-y-1">
                <h1 class="font-headline text-3xl font-semibold text-gray-900 dark:text-white">New Page</h1>
                <p class="text-gray-500 dark:text-gray-400">Compose the body from blocks. It stays a draft until you publish it.</p>
            </div>
            <a
                href="{{ route('admin.pages.index') }}"
                class="text-sm font-medium text-gray-500 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
            >
                Back to Pages
            </a>
        </div>

        @include('admin.pages._form', [
            'action' => route('admin.pages.store'),
            'method' => 'POST',
            'submitLabel' => 'Create Page',
        ])
    </div>
</x-layouts::admin>
