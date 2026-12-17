<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RuleController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RuleComplianceController;

Route::post('/rules/{rule:rule_number}/comply', RuleComplianceController::class)
    ->middleware('auth')
    ->name('rules.comply');

Route::get('/', [RuleController::class, 'index'])->name('rules.index');
Route::get('/rules/{rule:rule_number}', [RuleController::class, 'show'])->name('rules.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::view('/about', 'about')->name('about');

require __DIR__.'/auth.php';
