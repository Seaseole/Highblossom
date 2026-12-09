<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validate a navigation item, whichever screen is editing it.
 *
 * The route already carries the `manage navigation` ability; `authorize()`
 * repeats it so the request is not a hole if a future route forgets it.
 */
final class NavigationItemRequest extends FormRequest
{
    /**
     * Determine whether the user may manage navigation.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage navigation') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:120'],
            'url' => ['nullable', 'string', 'max:512', 'url'],
            'page_id' => ['nullable', 'integer', 'exists:pages,id'],
            'parent_id' => ['nullable', 'integer', 'exists:navigation_items,id'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * The item attributes the controller should persist.
     *
     * @return array<string, mixed>
     */
    public function itemAttributes(): array
    {
        $validated = $this->validated();

        return [
            'label' => $validated['label'],
            'url' => $validated['url'] ?? null,
            'page_id' => $validated['page_id'] ?? null,
            'parent_id' => $validated['parent_id'] ?? null,
            'is_active' => $this->boolean('is_active'),
        ];
    }
}
