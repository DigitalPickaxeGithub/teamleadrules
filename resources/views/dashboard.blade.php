<x-handbook-layout>
    @php
        $completedCount = $completedRules->count();
        $lateCount = $lateRules->count();
        $today = now()->startOfDay();
    @endphp

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        {{-- Header & Quick Stats --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Shift Dashboard</h1>
                <div class="flex flex-wrap items-center gap-3 mt-2 text-sm">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                        {{ $completedCount }} of {{ $totalRules }} Completed
                    </span>

                    @if($lateCount > 0)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold bg-red-100 text-red-800 border border-red-200">
                            {{ $lateCount }} of {{ $totalRules }} Late
                        </span>
                    @endif
                </div>
            </div>

            @if(auth()->user()->is_admin ?? false)
                <a href="{{ route('rules.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800 transition">
                    + New Guideline
                </a>
            @endif
        </div>

        @if(session('status'))
            <div class="mb-6 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="space-y-6">
            {{-- Section 1: Late / Uncomplied Guidelines --}}
            <details open class="group bg-white border border-red-200 rounded-xl shadow-sm overflow-hidden">
                <summary class="flex items-center justify-between px-5 py-4 bg-red-50/70 cursor-pointer select-none list-none">
                    <div class="flex items-center gap-3">
                        <span class="text-base font-bold text-red-900">
                            Late Guidelines ({{ $lateCount }} of {{ $totalRules }})
                        </span>
                        <span class="text-xs text-red-700 hidden sm:inline">
                            Default due date: {{ $defaultLateDueDate->format('M j, Y') }} (1 day before sign-up)
                        </span>
                    </div>
                    <span class="text-xs font-semibold text-red-800 group-open:rotate-180 transition-transform">
                        &#9660;
                    </span>
                </summary>

                <div class="p-5 divide-y divide-slate-100">
                    @forelse($lateRules as $rule)
                        @php
                            $daysLate = abs($today->diffInDays($defaultLateDueDate, false));
                        @endphp
                        <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span class="text-xs font-mono uppercase tracking-wider text-slate-500">
                                        Guideline #{{ $rule->rule_number }}
                                    </span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 border border-red-200">
                                        Due {{ $defaultLateDueDate->format('M j, Y') }} ({{ $daysLate }} {{ \Illuminate\Support\Str::plural('day', $daysLate) }} overdue)
                                    </span>
                                </div>
                                <h2 class="text-base font-semibold text-slate-900">
                                    <a href="{{ route('rules.show', $rule->rule_number) }}" class="hover:underline">
                                        {{ $rule->title }}
                                    </a>
                                </h2>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('rules.show', $rule->rule_number) }}"
                                   class="px-3 py-1.5 text-xs font-medium text-slate-700 bg-slate-100 rounded-lg hover:bg-slate-200 transition">
                                    Review
                                </a>
                                <form method="POST" action="{{ route('rules.comply', $rule->rule_number) }}">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-1.5 text-xs font-semibold text-white bg-slate-900 rounded-lg hover:bg-slate-800 transition">
                                        Mark Completed
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-600 py-2">
                            All handbook guidelines are completed—nothing is late!
                        </p>
                    @endforelse
                </div>
            </details>

            {{-- Section 2: Completed Guidelines --}}
            <details open class="group bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                <summary class="flex items-center justify-between px-5 py-4 bg-slate-50 cursor-pointer select-none list-none">
                    <div class="flex items-center gap-3">
                        <span class="text-base font-bold text-slate-900">
                            Completed Guidelines ({{ $completedCount }} of {{ $totalRules }})
                        </span>
                        <span class="text-xs text-slate-500 hidden sm:inline">
                            Add private shift notes or set custom follow-up dates
                        </span>
                    </div>
                    <span class="text-xs font-semibold text-slate-600 group-open:rotate-180 transition-transform">
                        &#9660;
                    </span>
                </summary>

                <div class="p-5 divide-y divide-slate-100">
                    @forelse($completedRules as $rule)
                        @php
                            $tz = config('app.timezone');
                            $today = now($tz)->startOfDay();
                            $completedAt = $rule->pivot->created_at
                                ? $rule->pivot->created_at->timezone($tz)->format('M j, Y g:i A')
                                : null;

                            $dueDate = $rule->pivot->due_date
                                ? \Carbon\Carbon::parse($rule->pivot->due_date, $tz)->startOfDay()
                                : null;
                            $days = $dueDate ? (int) $today->diffInDays($dueDate, false) : null;
                        @endphp

                        <div class="py-4 first:pt-0 last:pb-0 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span class="text-xs font-mono uppercase tracking-wider text-slate-500">
                                        Guideline #{{ $rule->rule_number }}
                                    </span>

                                    {{-- Primary Completed Badge with Timestamp --}}
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Completed{{ $completedAt ? ' · ' . $completedAt : '' }}
                                    </span>

                                    {{-- Optional Follow-Up Reminder Badge (only if due_date is set) --}}
                                    @if(!is_null($days))
                                        @if($days < 0)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 border border-red-200">
                                                Follow-up {{ abs($days) }} {{ \Illuminate\Support\Str::plural('day', abs($days)) }} overdue
                                            </span>
                                        @elseif($days === 0)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                                Follow-up Today
                                            </span>
                                        @elseif($days <= 3)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                                Follow-up in {{ $days }} {{ \Illuminate\Support\Str::plural('day', $days) }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                                Follow-up in {{ $days }} days
                                            </span>
                                        @endif
                                    @endif
                                </div>

                                <h2 class="text-base font-semibold text-slate-900">
                                    <a href="{{ route('rules.show', $rule->rule_number) }}" class="hover:underline">
                                        {{ $rule->title }}
                                    </a>
                                </h2>
                            </div>

                            <form method="POST" action="{{ route('dashboard.rules.update', $rule->rule_number) }}"
                                class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                @csrf
                                @method('PATCH')

                                <input
                                    type="text"
                                    name="notes"
                                    value="{{ $rule->pivot->notes }}"
                                    placeholder="Quick shift note..."
                                    class="text-sm rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500"
                                />

                                <input
                                    type="date"
                                    name="due_date"
                                    value="{{ $rule->pivot->due_date }}"
                                    title="Optional follow-up date"
                                    class="text-sm rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500"
                                />

                                <button
                                    type="submit"
                                    class="px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg hover:bg-slate-800 transition shrink-0"
                                >
                                    Save
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-slate-600 py-2">
                            No guidelines completed yet. Click <span class="font-semibold">Mark Completed</span> on any late guideline above to move it here.
                        </p>
                    @endforelse
                </div>
            </details>
        </div>
    </div>
</x-handbook-layout>