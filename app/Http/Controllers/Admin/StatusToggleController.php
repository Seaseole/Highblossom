<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use App\Models\GlassSubCategory;
use App\Models\GlassType;
use App\Models\Partner;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Staff;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

/**
 * Flip the active state of an admin list row without leaving the table.
 */
final class StatusToggleController
{
    /**
     * Resource key => model and the ability that lets it be edited. Keys match the
     * admin route prefixes so the shared status pill needs no per-module wiring.
     *
     * @var array<string, array{0: class-string, 1: string}>
     */
    private const RESOURCES = [
        'services' => [Service::class, 'manage services'],
        'service-types' => [ServiceType::class, 'manage services'],
        'glass-types' => [GlassType::class, 'manage services'],
        'glass-sub-categories' => [GlassSubCategory::class, 'manage services'],
        'gallery' => [GalleryImage::class, 'manage gallery'],
        'gallery-categories' => [GalleryCategory::class, 'manage gallery'],
        'staff' => [Staff::class, 'manage settings'],
        'partners' => [Partner::class, 'manage settings'],
    ];

    /**
     * Toggle a row and report the state the table should repaint.
     */
    public function update(string $resource, int $id): JsonResponse
    {
        if (! isset(self::RESOURCES[$resource])) {
            abort(404);
        }

        [$modelClass, $ability] = self::RESOURCES[$resource];

        abort_unless(Gate::allows($ability), 403);

        $record = $modelClass::query()->findOrFail($id);
        $record->toggle();

        return response()->json([
            'success' => true,
            'is_active' => $record->is_active,
        ]);
    }
}
