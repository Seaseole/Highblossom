<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\DeviceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validate the query-string filters the session screens are listed by.
 */
final class SessionFilterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize legacy scalar selections before applying array validation.
     */
    public function prepareForValidation(): void
    {
        foreach (['status', 'device'] as $key) {
            $value = $this->input($key);

            if (is_string($value)) {
                $this->merge([$key => [$value]]);
            }
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'array'],
            'status.*' => ['required', 'string', Rule::in(['active', 'ended'])],
            'device' => ['nullable', 'array'],
            'device.*' => ['required', 'string', Rule::in(array_column(DeviceType::cases(), 'value'))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ];
    }

    /**
     * The filters worth passing to the ledger query, blanks removed.
     *
     * @return array<string, mixed>
     */
    public function filters(): array
    {
        return array_filter($this->validated(), fn ($value) => filled($value));
    }
}
