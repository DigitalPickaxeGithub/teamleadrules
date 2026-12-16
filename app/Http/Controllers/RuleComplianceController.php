<?php

namespace App\Http\Controllers;

use App\Models\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RuleComplianceController extends Controller
{
    public function __invoke(Request $request, Rule $rule): RedirectResponse
    {
        $request->user()->compliedRules()->toggle($rule->id);

        return back();
    }
}