<x-handbook-layout
    :title="$rule->policy_code . ' — ' . $rule->title"
    :description="$rule->body"
    :image="$rule->photo_path ? asset('storage/' . $rule->photo_path) : asset('storage/rules/rule-001.jpg')"
    :url="route('rules.show', $rule)"
>
    <div class="mb-6">
        <a href="{{ route('rules.index') }}" class="inline-flex items-center text-sm font-mono text-slate-600 hover:text-slate-900">
            &larr; Back to All Guidelines
        </a>
    </div>

    <article class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
            <span class="font-mono text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded bg-slate-900 text-amber-400">
                {{ $rule->policy_code }}
            </span>
            <span class="font-mono text-xs uppercase tracking-wider text-slate-500">
                DEPT: {{ $rule->department }}
            </span>
        </div>

        @if ($rule->photo_path && file_exists(public_path('storage/' . $rule->photo_path)))
            <div
                x-data="{ showNote: false }"
                class="relative bg-slate-950 flex justify-center overflow-hidden group"
            >
                <img
                    src="{{ asset('storage/' . $rule->photo_path) }}"
                    alt="Field evidence for Rule {{ $rule->rule_number }}"
                    class="max-h-[42rem] w-auto object-contain"
                >

                @if ($rule->field_note)
                    @php
                        $customLabel = filled($rule->field_note_label)
                            ? trim($rule->field_note_label)
                            : null;

                        $buttonOpenLabel = '+ ' . ($customLabel ?? 'QA Calibration Note');
                        $buttonHideLabel = '− Hide ' . ($customLabel ?? 'QA Note');
                        $logPrefix = '[' . strtoupper($customLabel ?? 'QA LOG') . ']:';
                    @endphp

                    <button
                        type="button"
                        @click="showNote = !showNote"
                        class="absolute top-3 right-3 px-2.5 py-1 rounded bg-slate-900/90 border border-amber-400/60 text-amber-300 font-mono text-[11px] uppercase tracking-wider hover:bg-slate-900 transition"
                    >
                        <span x-text="showNote ? @js($buttonHideLabel) : @js($buttonOpenLabel)"></span>
                    </button>

                    <div
                        x-show="showNote"
                        x-transition.opacity.duration.200ms
                        x-cloak
                        class="absolute inset-x-0 bottom-0 bg-slate-950/90 border-t border-amber-400/50 px-5 py-3 text-amber-300 font-mono text-xs sm:text-sm"
                    >
                        <span class="text-slate-400 uppercase mr-2">{{ $logPrefix }}</span>{{ $rule->field_note }}
                    </div>
                @endif
            </div>
        @else
            <div class="bg-slate-100 border-b border-slate-200 px-6 py-12 text-center font-mono text-xs text-slate-500">
                [ FIELD EVIDENCE PENDING: place {{ $rule->photo_path }} in storage/app/public/ ]
            </div>
        @endif

        <div class="p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-slate-900">
                Rule {{ $rule->rule_number }} — {{ $rule->title }}
            </h1>
            <p class="mt-4 text-slate-700 leading-relaxed text-lg">
                {{ $rule->body }}
            </p>

            <div class="mt-6 pt-6 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-3">
                    <form method="POST" action="{{ route('rules.comply', $rule) }}">
                        @csrf
                        @php
                            $complied = $rule->isCompliedBy(auth()->user());
                        @endphp
                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded font-mono text-xs font-bold uppercase tracking-wider transition {{ $complied ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-slate-900 text-amber-400 hover:bg-slate-800' }}"
                        >
                            <span>{{ $complied ? '✓ Compliance Logged' : 'Acknowledge & Comply' }}</span>
                        </button>
                    </form>

                    {{-- Native Web Share + Copy Link Fallback --}}
                    <div
                        x-data="{
                            copied: false,
                            canNativeShare: !!navigator.share,
                            shareUrl: '{{ route('rules.show', $rule) }}',
                            shareTitle: @js($rule->policy_code . ' — ' . $rule->title),
                            shareText: @js($rule->body),
                            async copyLink() {
                                await navigator.clipboard.writeText(this.shareUrl);
                                this.copied = true;
                                if (window._paq) { _paq.push(['trackEvent', 'Share', 'Copy Link', '{{ $rule->policy_code }}']); }
                                setTimeout(() => this.copied = false, 2000);
                            },
                            async share() {
                                if (window._paq) { _paq.push(['trackEvent', 'Share', 'Share Rule', '{{ $rule->policy_code }}']); }
                                if (this.canNativeShare) {
                                    try {
                                        await navigator.share({
                                            title: this.shareTitle,
                                            text: this.shareText,
                                            url: this.shareUrl,
                                        });
                                        return;
                                    } catch (err) {
                                        if (err.name === 'AbortError') return;
                                    }
                                }
                                await this.copyLink();
                            }
                        }"
                        class="flex items-center gap-2"
                    >
                        <button
                            type="button"
                            @click="share()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded border border-slate-300 bg-white text-slate-700 font-mono text-xs font-semibold uppercase tracking-wider hover:bg-slate-900 hover:text-amber-400 transition"
                        >
                            <span x-text="copied ? '✓ Link Copied' : (canNativeShare ? 'Share Rule' : 'Copy Link')"></span>
                        </button>

                        <button
                            x-show="canNativeShare"
                            x-cloak
                            type="button"
                            @click="copyLink()"
                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded border border-slate-200 bg-slate-50 text-slate-600 font-mono text-xs uppercase tracking-wider hover:bg-slate-100 transition"
                        >
                            <span x-text="copied ? '✓ Copied' : 'Copy Link'"></span>
                        </button>
                    </div>
                </div>

                <span class="font-mono text-xs text-slate-500">
                    {{ $rule->compliers()->count() }} {{ Str::plural('Shopper', $rule->compliers()->count()) }} in Compliance
                </span>
            </div>
        </div>
    </article>
</x-handbook-layout>