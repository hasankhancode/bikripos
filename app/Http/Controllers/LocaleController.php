<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateLocaleRequest;
use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    public function __invoke(UpdateLocaleRequest $request): RedirectResponse
    {
        $locale = $request->validated('locale');

        if ($request->user()) {
            $request->user()->forceFill(['locale' => $locale])->save();
        }

        return back()->withCookie(
            cookie(
                name: 'app_locale',
                value: $locale,
                minutes: 60 * 24 * 365,
                httpOnly: true,
                sameSite: 'lax',
            )
        );
    }
}
