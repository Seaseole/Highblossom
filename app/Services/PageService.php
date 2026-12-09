<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Page;
use App\Models\PageRevision;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Write-side rules for CMS pages: slugs, block synchronisation, publishing and
 * the revision snapshots that make an edit reversible.
 *
 * Reads stay on the models and controllers; everything here changes state and
 * therefore runs inside a transaction, so a page never ends up with half a body
 * or a snapshot that describes a state the page was never in.
 */
final class PageService
{
    /**
     * Create a page and its blocks.
     *
     * @param array<string, mixed>       $attributes Page columns.
     * @param list<array<string, mixed>> $blocks     Block list in render order.
     */
    public function create(array $attributes, array $blocks): Page
    {
        return DB::transaction(function () use ($attributes, $blocks): Page {
            $page = Page::create($this->normalise($attributes));
            $this->syncBlocks($page, $blocks);

            return $page->refresh()->load('blocks');
        });
    }

    /**
     * Update a page, snapshotting its previous state first.
     *
     * @param array<string, mixed>       $attributes Page columns.
     * @param list<array<string, mixed>> $blocks     Block list in render order.
     */
    public function update(Page $page, array $attributes, array $blocks): Page
    {
        return DB::transaction(function () use ($page, $attributes, $blocks): Page {
            $this->snapshot($page);
            $page->update($this->normalise($attributes, $page));
            $this->syncBlocks($page, $blocks);

            return $page->refresh()->load('blocks');
        });
    }

    /**
     * Publish a page now, or schedule it for a future moment.
     *
     * @param CarbonInterface|null $at When the page should go live; null means now.
     */
    public function publish(Page $page, ?CarbonInterface $at = null): Page
    {
        $page->update([
            'status' => 'published',
            'published_at' => $at ?? $page->published_at ?? now(),
        ]);

        return $page;
    }

    /**
     * Take a page off the public site without deleting it.
     */
    public function archive(Page $page): Page
    {
        $page->update(['status' => 'archived']);

        return $page;
    }

    /**
     * Replace the page body with the given block list.
     *
     * Blocks are rewritten rather than diffed: the list arrives from the builder
     * as a complete ordered body, and rewriting it is what keeps `sort_order`
     * dense and gap-free after arbitrary reordering.
     *
     * @param list<array<string, mixed>> $blocks Block list in render order.
     */
    public function syncBlocks(Page $page, array $blocks): void
    {
        $page->blocks()->delete();

        foreach (array_values($blocks) as $index => $block) {
            if (! isset($block['type']) || ! is_string($block['type'])) {
                continue;
            }

            $page->blocks()->create([
                'block_type' => $block['type'],
                'block_data' => is_array($block['attributes'] ?? null) ? $block['attributes'] : [],
                'sort_order' => $index,
            ]);
        }
    }

    /**
     * The block list in the shape the builder and the renderer both consume.
     *
     * @return list<array{type: string, attributes: array<string, mixed>}>
     */
    public function blocksFor(Page $page): array
    {
        return $page->blocks
            ->map(fn ($block): array => $block->toBlock())
            ->values()
            ->all();
    }

    /**
     * Record the page's current state as a revision.
     */
    public function snapshot(Page $page): PageRevision
    {
        return $page->revisions()->create([
            'snapshot' => [
                'page' => Arr::only($page->getAttributes(), [
                    'title', 'slug', 'template', 'status', 'published_at', 'seo_metadata',
                ]),
                'blocks' => $this->blocksFor($page->loadMissing('blocks')),
            ],
            'created_by' => Auth::id(),
        ]);
    }

    /**
     * Restore a previous snapshot, keeping the state being replaced as a revision.
     *
     * @throws ModelNotFoundException
     */
    public function restore(PageRevision $revision): Page
    {
        $page = $revision->page()->firstOrFail();

        return DB::transaction(function () use ($page, $revision): Page {
            $this->snapshot($page);

            $snapshot = $revision->snapshot;

            $page->update(Arr::only($snapshot['page'] ?? [], [
                'title', 'slug', 'template', 'status', 'published_at', 'seo_metadata',
            ]));

            $this->syncBlocks($page, is_array($snapshot['blocks'] ?? null) ? $snapshot['blocks'] : []);

            return $page->refresh()->load('blocks');
        });
    }

    /**
     * Resolve a published page by slug, with its blocks eager loaded.
     *
     * @throws ModelNotFoundException
     */
    public function publishedBySlug(string $slug): Page
    {
        return Page::query()
            ->published()
            ->with('blocks')
            ->where('slug', $slug)
            ->firstOrFail();
    }

    /**
     * Decode the builder's JSON payload into a block list.
     *
     * Anything that is not a block with a string `type` is dropped rather than
     * trusted, because the payload round-trips through the browser.
     *
     * @return list<array<string, mixed>>
     */
    public function decodeBlocks(?string $json): array
    {
        if ($json === null || trim($json) === '') {
            return [];
        }

        $decoded = json_decode($json, true);

        if (! is_array($decoded)) {
            return [];
        }

        return array_values(array_filter($decoded, static fn ($block): bool => is_array($block)
            && isset($block['type'])
            && is_string($block['type'])));
    }

    /**
     * Fill in the columns a page cannot be saved without.
     *
     * @param array<string, mixed> $attributes
     *
     * @return array<string, mixed>
     */
    private function normalise(array $attributes, ?Page $page = null): array
    {
        $title = trim((string) ($attributes['title'] ?? $page?->title ?? ''));
        $slug = trim((string) ($attributes['slug'] ?? ''));

        $attributes['title'] = $title;
        $attributes['slug'] = $this->uniqueSlug($slug !== '' ? $slug : $title, $page);
        $attributes['template'] = in_array($attributes['template'] ?? null, Page::TEMPLATES, true)
            ? $attributes['template']
            : 'default';
        $attributes['status'] = in_array($attributes['status'] ?? null, Page::STATUSES, true)
            ? $attributes['status']
            : 'draft';

        if ($attributes['status'] === 'published' && empty($attributes['published_at'])) {
            $attributes['published_at'] = $page?->published_at ?? now();
        }

        return Arr::only($attributes, [
            'title', 'slug', 'template', 'status', 'published_at', 'seo_metadata',
        ]);
    }

    /**
     * Produce a slug that no other page already owns.
     *
     * @param Page|null $ignore The page being updated, whose own slug is allowed.
     */
    private function uniqueSlug(string $source, ?Page $ignore = null): string
    {
        $base = Str::slug($source);

        if ($base === '') {
            $base = 'page';
        }

        $slug = $base;
        $suffix = 2;

        while (Page::query()
            ->where('slug', $slug)
            ->when($ignore !== null, fn ($query) => $query->whereKeyNot($ignore->getKey()))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
