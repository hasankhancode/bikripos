<?php

namespace App\Actions\Fortify;

use App\Http\Requests\Auth\RegisterShopRequest;
use App\Models\User;
use App\Services\ShopSetupService;
use App\Support\PhoneNormalizer;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    public function __construct(
        private readonly ShopSetupService $shopSetup,
    ) {}

    /**
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): User
    {
        $request = new RegisterShopRequest;

        $normalized = [
            ...$input,
            'phone' => PhoneNormalizer::normalize(isset($input['phone']) ? (string) $input['phone'] : null),
            'email' => strtolower(trim((string) ($input['email'] ?? ''))),
        ];

        $validated = Validator::make(
            $normalized,
            $request->rules(),
            $request->messages(),
        )->validate();

        return $this->shopSetup->provision($validated);
    }
}
