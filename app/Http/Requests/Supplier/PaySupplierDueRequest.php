<?php

namespace App\Http\Requests\Supplier;

use App\Models\Supplier;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaySupplierDueRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Supplier|null $supplier */
        $supplier = $this->route('supplier');

        return $supplier !== null && ($this->user()?->can('pay', $supplier) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Supplier $supplier */
        $supplier = $this->route('supplier');
        $tenantId = $this->user()?->tenant_id;

        return [
            'branch_id' => [
                'required',
                'integer',
                Rule::exists('branches', 'id')->where('tenant_id', $tenantId)->whereNull('deleted_at'),
            ],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:'.max(0.01, (float) $supplier->due_balance)],
            'method' => ['required', 'string', Rule::in(['cash', 'bkash', 'nagad', 'rocket', 'bank'])],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }
}
