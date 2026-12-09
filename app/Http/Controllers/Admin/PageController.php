<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Models\PageRevision;
use App\Services\PageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Manage CMS pages: the list, the block-composed body, publishing and rollback.
 *
 * Controllers stay thin — every state change goes through PageService, which is
 * where the snapshotting and block synchronisation live.
 */
final class PageController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(private readonly PageService $pages) {}

    /**
     * Display the page table.
     *
     * The filtering, searching and paging all happen inside the
     * `admin.record-table` component, so the controller only has to hand it the
     * page.
     */
    public function index(): View
    {
        return view('admin.pages.index');
    }

    /**
     * Show the form for creating a page.
     */
    public function create(): View
    {
        return view('admin.pages.create', [
            'page' => null,
            'blocks' => [],
        ]);
    }

    /**
     * Store a newly created page.
     */
    public function store(PageRequest $request): RedirectResponse
    {
        $page = $this->pages->create(
            $request->pageAttributes(),
            $this->pages->decodeBlocks($request->input('content')),
        );

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Page created. Publish it when the copy is ready.');
    }

    /**
     * Show the form for editing a page.
     */
    public function edit(Page $page): View
    {
        return view('admin.pages.edit', [
            'page' => $page,
            'blocks' => $this->pages->blocksFor($page->load('blocks')),
        ]);
    }

    /**
     * Update a page, keeping the previous state as a revision.
     */
    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $this->pages->update(
            $page,
            $request->pageAttributes(),
            $this->pages->decodeBlocks($request->input('content')),
        );

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Page saved.');
    }

    /**
     * Delete a page and its blocks.
     */
    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page deleted.');
    }

    /**
     * Publish a page, or schedule it when the form supplied a future date.
     */
    public function publish(Page $page): RedirectResponse
    {
        $this->pages->publish($page);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', $page->isScheduled() ? 'Page scheduled.' : 'Page published.');
    }

    /**
     * Archive a page so it leaves the public site without being deleted.
     */
    public function archive(Page $page): RedirectResponse
    {
        $this->pages->archive($page);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page archived.');
    }

    /**
     * Render the page exactly as a visitor would see it, without publishing.
     */
    public function preview(Page $page): View
    {
        return view('site.pages.show', [
            'page' => $page->load('blocks'),
            'preview' => true,
        ]);
    }

    /**
     * Roll the page back to a previous snapshot.
     */
    public function restoreRevision(Page $page, PageRevision $revision): RedirectResponse
    {
        abort_unless($revision->page_id === $page->getKey(), 404);

        $page = $this->pages->restore($revision);

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Revision restored. The state it replaced is in the history.');
    }
}
