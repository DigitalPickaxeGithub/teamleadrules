<x-handbook-layout>
     {{-- Top Orientation Briefing Carousel --}}
    <section
        x-data="{
            ruleIds: @js($rules->pluck('id')->values()),
            total: {{ $rules->count() }},
            current: Math.floor(Math.random() * {{ max($rules->count(), 1) }}),
            track(action) {
                if (!this.total || !window._paq) return;
                const ruleId = this.ruleIds[this.current];
                const policyCode = 'POLICY #' + String(ruleId).padStart(3, '0');
                window._paq.push(['trackEvent', 'Carousel', action, policyCode, Number(ruleId)]);
            },
            next() {
                if (!this.total) return;
                this.current = (this.current + 1) % this.total;
                this.track('Next');
            },
            prev() {
                if (!this.total) return;
                this.current = (this.current - 1 + this.total) % this.total;
                this.track('Back');
            }
        }"
        @keydown.right.window="next()"
        @keydown.left.window="prev()"
        class="mb-12"
    >
        <div class="flex items-center justify-between mb-3">
            <span class="font-mono text-xs uppercase tracking-widest text-slate-500">
                Orientation Briefing // Slide <span x-text="current + 1"></span> of <span x-text="total"></span>
            </span>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="prev()"
                    class="px-3 py-1 rounded border border-slate-300 bg-white text-slate-700 text-xs font-mono hover:bg-slate-900 hover:text-amber-400 transition"
                >
                    &larr; Prev
                </button>
                <button
                    type="button"
                    @click="next()"
                    class="px-3 py-1 rounded border border-slate-300 bg-white text-slate-700 text-xs font-mono hover:bg-slate-900 hover:text-amber-400 transition"
                >
                    Next &rarr;
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden">
            @foreach($rules as $index => $rule)
                @php
                    $policyCode = 'POLICY #' . str_pad($rule->id, 3, '0', STR_PAD_LEFT);
                    $noteLabel = $rule->note_label ?? 'Field Note';
                @endphp

                <article x-show="current === {{ $index }}" x-cloak>
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                        <a
                            href="{{ route('rules.show', $rule) }}"
                            class="font-mono text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded bg-slate-900 text-amber-400 hover:bg-slate-800"
                        >
                            {{ $policyCode }}
                        </a>

                        <div class="flex items-center gap-3">
                            <span class="font-mono text-xs uppercase tracking-wider text-slate-500">
                                DEPT: {{ $rule->department }}
                            </span>

                            <div
                                x-data="{
                                    copied: false,
                                    canNativeShare: !!navigator.share,
                                    shareUrl: '{{ route('rules.show', $rule) }}',
                                    shareTitle: @js($policyCode . ' — ' . $rule->title),
                                    shareText: @js($rule->body),
                                    async share() {
                                        if (window._paq) {
                                            _paq.push(['trackEvent', 'Share', 'Carousel Share', '{{ $policyCode }}']);
                                        }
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
                                        await navigator.clipboard.writeText(this.shareUrl);
                                        this.copied = true;
                                        setTimeout(() => this.copied = false, 2000);
                                    }
                                }"
                            >
                                <button
                                    type="button"
                                    @click="share()"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded border border-slate-300 bg-white text-slate-700 font-mono text-[11px] font-semibold uppercase tracking-wider hover:bg-slate-900 hover:text-amber-400 transition"
                                >
                                    <span x-text="copied ? '✓ Copied' : (canNativeShare ? 'Share' : 'Copy Link')"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    @if($rule->photo_path)
                        <div
                            x-data="{ showNote: false }"
                            class="relative bg-slate-950 flex justify-center overflow-hidden"
                        >
                            <a href="{{ route('rules.show', $rule) }}" class="block flex justify-center">
                                <img
                                    src="{{ asset('storage/' . $rule->photo_path) }}"
                                    alt="Field evidence for Rule {{ $rule->id }}"
                                    class="h-80 sm:h-96 w-auto object-contain"
                                >
                            </a>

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
                    @endif

                    <div class="p-6">
                        <h2 class="text-xl font-bold text-slate-900">
                            <a href="{{ route('rules.show', $rule) }}" class="hover:text-amber-700 transition">
                                Rule {{ $rule->id }} — {{ $rule->title }}
                            </a>
                        </h2>
                        <p class="mt-3 text-slate-700 leading-relaxed">
                            {{ $rule->body }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Bottom Rule Archive Grid with Alpine "Load More" --}}
    <section x-data="{ limit: 6, total: {{ $rules->count() }} }">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            @foreach($rules as $index => $rule)
                <a
                    href="{{ route('rules.show', $rule) }}"
                    x-show="{{ $index }} < limit"
                    x-transition.opacity.duration.200ms
                    class="group bg-white rounded-lg border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col"
                >
                    @if($rule->photo_path)
                        <div class="bg-slate-950 h-44 overflow-hidden flex justify-center">
                            <img
                                src="{{ asset('storage/' . $rule->photo_path) }}"
                                alt="Rule {{ $rule->id }}"
                                class="h-full w-full object-cover group-hover:scale-105 transition duration-300"
                            >
                        </div>
                    @endif

                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 mb-1">
                                <span class="font-bold text-slate-900">
                                    POLICY #{{ str_pad($rule->id, 3, '0', STR_PAD_LEFT) }}
                                </span>
                                <span>{{ $rule->department }}</span>
                            </div>
                            <h4 class="font-bold text-slate-900 group-hover:text-amber-700 transition">
                                {{ $rule->title }}
                            </h4>
                            <p class="mt-2 text-sm text-slate-600 line-clamp-2">
                           <p class="mt-2 text-sm text-slate-600 line-clamp-2">
                                {{ $rule->body }}
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div x-show="limit < total" x-cloak class="mt-8 text-center">
            <button
                type="button"
                @click="limit += 6"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-slate-900 text-amber-400 font-mono text-xs font-bold uppercase tracking-wider hover:bg-slate-800 transition shadow-sm"
            >
                <span>Load More Guidelines (<span x-text="total - limit"></span> remaining)</span>
            </button>
        </div>
    </section>
</x-handbook-layout>