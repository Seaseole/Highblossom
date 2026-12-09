<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\TagRequest;
use App\Models\Tag;
use App\Services\TagService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Manage CRUD operations for blog tags.
 */
final class TagController
{
    public function __construct(
        private readonly TagService $tagService,
    ) {}

    /**
     * Display the tag table.
     *
     * The filtering, searching and paging all happen inside the
     * `admin.record-table` component, so the controller only has to hand it the
     * page.
     */
    public function index(): View
    {
        return view('admin.blog.tags.index');
    }

    /**
     * Show the form for creating a new tag.
     */
    public function create(): View
    {
        return view('admin.blog.tags.create');
    }

    /**
     * Store a newly created tag in storage.
     *
     * @return RedirectResponse|JsonResponse
     */
    public function store(TagRequest $request)
    {
        $tag = $this->tagService->create($request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'id' => $tag->getKey(),
                'name' => $tag->name,
                'slug' => $tag->slug,
            ], 201);
        }

        return redirect()
            ->route('admin.tags.index')
            ->with('success', __('messages.tag_created'));
    }

    /**
     * Show the form for editing the specified tag.
     */
    public function edit(Tag $tag): View
    {
        return view('admin.blog.tags.edit', compact('tag'));
    }

    /**
     * Update the specified tag in storage.
     *
     * @return RedirectResponse
     */
    public function update(TagRequest $request, Tag $tag)
    {
        $this->tagService->update($tag, $request->validated());

        return redirect()
            ->route('admin.tags.index')
            ->with('success', __('messages.tag_updated'));
    }

    /**
     * Remove the specified tag from storage.
     *
     * @return RedirectResponse
     */
    public function destroy(Tag $tag)
    {
        $this->tagService->delete($tag);

        return redirect()
            ->route('admin.tags.index')
            ->with('success', __('messages.tag_deleted'));
    }
}
