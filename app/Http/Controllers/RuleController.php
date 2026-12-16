<?php

namespace App\Http\Controllers;

use App\Models\Rule;
use Illuminate\View\View;

class RuleController extends Controller
{
    public function index(): View
    {
        $rules = Rule::where('is_published', true)
            ->orderBy('rule_number')
            ->get();

        return view('rules.index', compact('rules'));
    }

    public function show(Rule $rule): View
    {
        abort_unless($rule->is_published, 404);

        return view('rules.show', compact('rule'));
    }
}