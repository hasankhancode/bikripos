<?php

namespace App\Http\Requests\Catalog;

use App\Models\Unit;
use Illuminate\Foundation\Http\FormRequest;

class StoreUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Unit::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60'],
            'short_name' => ['required', 'string', 'max:20'],
            'allow_decimal' => ['boolean'],
        ];
    }
}
