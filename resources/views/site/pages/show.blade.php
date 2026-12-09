<x-layouts::site>
    @if ($preview ?? false)
        <div class="fixed inset-x-0 top-0 z-50 bg-amber-500 py-2 text-center text-xs font-semibold tracking-wider text-amber-950 uppercase">
            Draft preview — this page is not published
        </div>
    @endif

    <article @class([
        'bg-site pb-24',
        'pt-32' => ! ($preview ?? false),
        'pt-40' => $preview ?? false,
    ])>
        <div @class([
            'mx-auto px-6 lg:px-8',
            'max-w-4xl' => $page->template === 'default',
            'max-w-6xl' => $page->template === 'landing',
            'max-w-none' => $page->template === 'full-width',
        ])>
            @forelse ($page->blocks as $block)
                <div class="{{ $loop->last ? '' : 'mb-10' }}">
                    @block($block->block_type, $block->block_data ?? [])
                </div>
            @empty
                <p class="text-site-muted">This page has no content yet.</p>
            @endforelse
        </div>
    </article>
</x-layouts::site>
