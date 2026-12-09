<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\GalleryCategoryRequest;
use App\Models\GalleryCategory;
use App\Services\GalleryCategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Manage CRUD operations for gallery categories.
 */
final class GalleryCategoryController
{
    public function __construct(
        private readonly GalleryCategoryService $categoryService,
    ) {}

    /**
     * Display the gallery-category table.
     *
     * The filtering, searching and paging all happen inside the
     * `admin.record-table` component, so the controller only has to hand it the
     * page.
     */
    public function index(): View
    {
        return view('admin.gallery-categories.index');
    }

    /**
     * Show the form for creating a new gallery category.
     */
    public function create(): View
    {
        return view('admin.gallery-categories.create');
    }

    /**
     * Store a newly created gallery category in storage.
     */
    public function store(GalleryCategoryRequest $request): RedirectResponse
    {
        $this->categoryService->create($request->validated());

        return redirect()
            ->route('admin.gallery-categories.index')
            ->with('success', __('messages.gallery_category_created'));
    }

    /**
     * Show the form for editing the specified gallery category.
     */
    public function edit(GalleryCategory $galleryCategory): View
    {
        return view('admin.gallery-categories.edit', compact('galleryCategory'));
    }

    /**
     * Update the specified gallery category in storage.
     */
    public function update(GalleryCategoryRequest $request, GalleryCategory $galleryCategory): RedirectResponse
    {
        $this->categoryService->update($galleryCategory, $request->validated());

        return redirect()
            ->route('admin.gallery-categories.index')
            ->with('success', __('messages.gallery_category_updated'));
    }

    /**
     * Remove the specified gallery category from storage.
     */
    public function destroy(GalleryCategory $galleryCategory): RedirectResponse
    {
        $this->categoryService->delete($galleryCategory);

        return redirect()
            ->route('admin.gallery-categories.index')
            ->with('success', __('messages.gallery_category_deleted'));
    }
}
