<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RuleComplianceController;
use App\Http\Controllers\RuleController;
use App\Models\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;

Route::get('/feed', function () {
    $rules = Rule::query()
        ->where('is_published', true)
        ->orderByDesc('rule_number')
        ->take(20)
        ->get();

    $content = view('feed.rss', compact('rules'));

    return Response::make($content, 200, [
        'Content-Type' => 'application/rss+xml; charset=UTF-8',
    ]);
})->name('feed');

Route::post('/rules/{rule:rule_number}/comply', RuleComplianceController::class)
    ->middleware('auth')
    ->name('rules.comply');

Route::get('/', [RuleController::class, 'index'])->name('rules.index');
Route::get('/rules/{rule:rule_number}', [RuleController::class, 'show'])->name('rules.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $completedRules = $user->rules()->get();
        $completedIds = $completedRules->pluck('id');

        $lateRules = Rule::whereNotIn('id', $completedIds)
            ->orderBy('rule_number')
            ->get();

        $totalRules = $completedRules->count() + $lateRules->count();
        $defaultLateDueDate = $user->created_at->copy()->subDay()->startOfDay();

        return view('dashboard', compact(
            'completedRules',
            'lateRules',
            'totalRules',
            'defaultLateDueDate'
        ));
    })->name('dashboard');

    Route::patch('/dashboard/rules/{rule:rule_number}', function (Request $request, Rule $rule) {
        $validated = $request->validate([
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        auth()->user()->rules()->updateExistingPivot($rule->id, $validated);

        return back()->with('status', 'Shift tracker updated.');
    })->name('dashboard.rules.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::view('/about', 'about')->name('about');

require __DIR__.'/auth.php';