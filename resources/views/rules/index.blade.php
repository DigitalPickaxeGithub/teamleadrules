<x-handbook-layout>
    {{-- Featured Policy Carousel (Powered by Alpine.js) --}}
    <section
        x-data="{
            total: {{ $rules->count() }},
            current: {{ $rules->count() > 0 ? 'Math.floor(Math.random() * ' . $rules->count() . ')' : 0 }},
            next() { this.current = (this.current + 1) % this.total },
            prev() { this.current = (this.current - 1 + this.total) % this.total }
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
            @foreach ($rules as $index => $rule)
                <article x-show="current === {{ $index }}" x-cloak>
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                        <a href="{{ route('rules.show', $rule) }}" class="font-mono text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded bg-slate-900 text-amber-400 hover:bg-slate-800">
                            {{ $rule->policy_code }}
                        </a>

                        <div class="flex items-center gap-3">
                            <span class="font-mono text-xs uppercase tracking-wider text-slate-500">
                                DEPT: {{ $rule->department }}
                            </span>

                            {{-- Quick Share / Copy Link Button --}}
                            <div
                                x-data="{
                                    copied: false,
                                    canNativeShare: !!navigator.share,
                                    shareUrl: '{{ route('rules.show', $rule) }}',
                                    shareTitle: @js($rule->policy_code . ' — ' . $rule->title),
                                    shareText: @js($rule->body),
                                    async share() {
                                        if (window._paq) {
                                            _paq.push(['trackEvent', 'Share', 'Carousel Share', '{{ $rule->policy_code }}']);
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

                    @if ($rule->photo_path && file_exists(public_path('storage/' . $rule->photo_path)))
                        <div
                            x-data="{ showNote: false }"
                            class="relative bg-slate-950 flex justify-center overflow-hidden"
                        >
                            <a href="{{ route('rules.show', $rule) }}" class="block flex justify-center">
                                <img
                                    src="{{ asset('storage/' . $rule->photo_path) }}"
                                    alt="Field evidence for Rule {{ $rule->rule_number }}"
                                    class="h-80 sm:h-96 w-auto object-contain"
                                >
                            </a>

                            @if ($rule->field_note)
                                @php
                                    $noteLabel = $rule->field_note_label ?? 'Field Note';
                                @endphp
                                <button
                                    type="button"
                                    @click.stop="showNote = !showNote"
                                    class="absolute top-3 right-3 px-2.5 py-1 rounded bg-slate-900/90 border border-amber-400/60 text-amber-300 font-mono text-[11px] uppercase tracking-wider hover:bg-slate-900 transition"
                                >
                                    <span x-text="showNote ? '− Hide {{ $noteLabel }}' : '+ {{ $noteLabel }}'"></span>
                                </button>

                                <div
                                    x-show="showNote"
                                    x-transition.opacity.duration.150ms
                                    x-cloak
                                    class="absolute inset-x-0 bottom-0 z-20 bg-slate-950 border-t-2 border-amber-400 px-5 py-3.5 shadow-2xl"
                                >
                                    <p class="font-mono text-xs sm:text-sm font-semibold text-amber-300 tracking-wide">
                                        <span class="inline-block bg-amber-400 text-slate-950 font-bold px-1.5 py-0.5 rounded mr-2 text-[10px] uppercase">
                                            {{ $noteLabel }}
                                        </span>{{ $rule->field_note }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="p-6">
                        <h2 class="text-xl font-bold text-slate-900">
                            <a href="{{ route('rules.show', $rule) }}" class="hover:text-amber-700 transition">
                                Rule {{ $rule->rule_number }} — {{ $rule->title }}
                            </a>
                        </h2>
                        <p class="mt-3 text-slate-700 leading-relaxed">
                            {{ $rule->body }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Quick Policy Jump Pills --}}
        <div class="flex flex-wrap justify-center gap-2 mt-4">
            @foreach ($rules as $index => $rule)
                <button
                    type="button"
                    @click="current = {{ $index }}"
                    :class="current === {{ $index }} ? 'bg-slate-900 text-amber-400 border-slate-900' : 'bg-white text-slate-600 border-slate-300 hover:border-slate-400'"
                    class="px-2.5 py-1 rounded border font-mono text-xs font-semibold transition"
                >
                    #{{ str_pad((string) $rule->rule_number, 3, '0', STR_PAD_LEFT) }}
                </button>
            @endforeach
        </div>
    </section>

    {{-- Full Index Grid Below --}}
    <section>
        <h3 class="font-mono text-xs uppercase tracking-widest text-slate-500 mb-4 border-b border-slate-200 pb-2">
            Complete Policy Directory ({{ $rules->count() }} Active Directives)
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            @foreach ($rules as $rule)
                <a href="{{ route('rules.show', $rule) }}" class="group bg-white rounded-lg border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    @if ($rule->photo_path && file_exists(public_path('storage/' . $rule->photo_path)))
                        <div class="bg-slate-950 h-44 overflow-hidden flex justify-center">
                            <img
                                src="{{ asset('storage/' . $rule->photo_path) }}"
                                alt="Rule {{ $rule->rule_number }}"
                                class="h-full w-full object-cover group-hover:scale-105 transition duration-300"
                            >
                        </div>
                                            @endif
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 mb-1">
                                <span class="font-bold text-slate-900">{{ $rule->policy_code }}</span>
                                <span>{{ $rule->department }}</span>
                            </div>
                            <h4 class="font-bold text-slate-900 group-hover:text-amber-700 transition">
                                {{ $rule->title }}
                            </h4>
                            <p class="mt-2 text-sm text-slate-600 line-clamp-2">
                                {{ $rule->body }}
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
</x-handbook-layout>