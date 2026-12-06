<?php

namespace App\Http\Requests\Catalog;

use App\Models\Unit;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Unit|null $unit */
        $unit = $this->route('unit');

        return $unit !== null && ($this->user()?->can('update', $unit) ?? false);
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
