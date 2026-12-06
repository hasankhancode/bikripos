<?php

namespace App\Http\Requests\Register;

use App\Models\CashRegister;
use Illuminate\Foundation\Http\FormRequest;

class CloseRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var CashRegister|null $register */
        $register = $this->route('register');

        return $register !== null && ($this->user()?->can('close', $register) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'closing_cash' => ['required', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
