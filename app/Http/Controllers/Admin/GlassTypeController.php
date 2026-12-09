<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\GlassTypeRequest;
use App\Models\GlassSubCategory;
use App\Models\GlassType;
use App\Services\GlassSubCategoryService;
use App\Services\GlassTypeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Manage CRUD operations for glass types.
 */
final readonly class GlassTypeController
{
    public function __construct(
        private GlassTypeService $glassTypeService,
        private GlassSubCategoryService $glassSubCategoryService,
    ) {}

    /**
     * Display the glass-type table.
     *
     * The filtering, searching and paging all happen inside the
     * `admin.record-table` component, so the controller only has to hand it the
     * page.
     */
    public function index(): View
    {
        return view('admin.glass-types.index');
    }

    /**
     * Show the form for creating a new glass type.
     */
    public function create(): View
    {
        return view('admin.glass-types.create');
    }

    /**
     * Store a newly created glass type in storage.
     */
    public function store(GlassTypeRequest $request): RedirectResponse
    {
        $this->glassTypeService->create($request->validated());

        return redirect()
            ->route('admin.glass-types.index')
            ->with('success', __('messages.glass_type_created'));
    }

    /**
     * Show the form for editing the specified glass type.
     */
    public function edit(GlassType $glassType): View
    {
        $glassSubCategories = $this->glassSubCategoryService->getAllByGlassType($glassType);
        $nextSortOrder = GlassSubCategory::nextSortOrder(['glass_type_id' => $glassType->id]);

        return view('admin.glass-types.edit', compact('glassType', 'glassSubCategories', 'nextSortOrder'));
    }

    /**
     * Update the specified glass type in storage.
     */
    public function update(GlassTypeRequest $request, GlassType $glassType): RedirectResponse
    {
        $this->glassTypeService->update($glassType, $request->validated());

        return redirect()
            ->route('admin.glass-types.index')
            ->with('success', __('messages.glass_type_updated'));
    }

    /**
     * Remove the specified glass type from storage.
     */
    public function destroy(GlassType $glassType): RedirectResponse
    {
        $this->glassTypeService->delete($glassType);

        return redirect()
            ->route('admin.glass-types.index')
            ->with('success', __('messages.glass_type_deleted'));
    }

    /**
     * Get sub-categories for a glass type (AJAX endpoint).
     */
    public function getSubCategories(GlassType $glassType): JsonResponse
    {
        $subCategories = $this->glassSubCategoryService->getByGlassType($glassType);

        return response()->json([
            'sub_categories' => $subCategories,
        ]);
    }
}
