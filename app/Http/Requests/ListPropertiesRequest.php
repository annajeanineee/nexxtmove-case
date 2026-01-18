<?php

namespace App\Http\Requests;

use App\Enums\PropertyStatus;
use Illuminate\Foundation\Http\FormRequest;

class ListPropertiesRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Auth  out of scope for this case.
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],

            'city' => ['nullable', 'string', 'max:100'],

            'status' => [
                'nullable',
                'string',
                'in:'.implode(',', PropertyStatus::values()),
            ],

            'min_price' => ['nullable', 'integer', 'min:0'],
            'max_price' => ['nullable', 'integer', 'min:0'],

            'sort' => ['nullable', 'string', 'in:price_cents,city'],
            'dir' => ['nullable', 'string', 'in:asc,desc'],

            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
