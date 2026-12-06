<?php

namespace App\Http\Requests\Billing;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isOwner();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'plan_id' => ['required', 'integer', Rule::exists('plans', 'id')->where('is_active', true)],
            'billing_cycle' => ['required', 'string', Rule::in(['monthly', 'yearly'])],
            'payment_method' => ['required', 'string', Rule::in(['bkash', 'nagad', 'rocket', 'bank'])],
            'transaction_ref' => ['required', 'string', 'max:120'],
        ];
    }
}
