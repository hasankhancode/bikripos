<?php

namespace App\Http\Controllers;

use App\Http\Requests\Branch\SwitchBranchRequest;
use Illuminate\Http\RedirectResponse;

class BranchSwitchController extends Controller
{
    public function __invoke(SwitchBranchRequest $request): RedirectResponse
    {
        $request->session()->put('active_branch_id', (int) $request->validated('branch_id'));

        return back()->with('success', 'Active branch switched.');
    }
}
