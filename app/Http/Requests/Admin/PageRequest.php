<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validate the create/edit form for a CMS page.
 *
 * The route already carries the Spatie ability; `authorize()` repeats it so the
 * request is not a hole if a future route forgets the middleware.
 */
final class PageRequest extends FormRequest
{
    /**
     * Determine whether the user may save this page.
     */
    public function authorize(): bool
    {
        $ability = $this->isMethod('post') && ! $this->route('page') ? 'create pages' : 'update pages';

        return $this->user()?->can($ability) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Page|null $page */
        $page = $this->route('page');

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'nullable', 'string', 'max:200', 'alpha_dash',
                Rule::unique('pages', 'slug')->ignore($page?->getKey()),
            ],
            'template' => ['required', Rule::in(Page::TEMPLATES)],
            'status' => ['required', Rule::in(Page::STATUSES)],
            'published_at' => ['nullable', 'date'],
            'content' => ['nullable', 'string', 'max:1000000'],
            'seo_meta_title' => ['nullable', 'string', 'max:255'],
            'seo_meta_description' => ['nullable', 'string', 'max:500'],
            'seo_no_index' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * The page attributes the controller should persist.
     *
     * SEO values are folded into the `seo_metadata` JSON column so the model's
     * HasSeo trait reads them exactly as it does for posts and services.
     *
     * @return array<string, mixed>
     */
    public function pageAttributes(): array
    {
        $validated = $this->validated();

        return [
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? null,
            'template' => $validated['template'],
            'status' => $validated['status'],
            'published_at' => $validated['published_at'] ?? null,
            'seo_metadata' => [
                'meta_title' => $validated['seo_meta_title'] ?? null,
                'meta_description' => $validated['seo_meta_description'] ?? null,
                'no_index' => $this->boolean('seo_no_index'),
            ],
        ];
    }
}
