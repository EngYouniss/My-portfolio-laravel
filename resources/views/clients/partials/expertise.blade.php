@php
    $groupCount = count($skillGroups);
@endphp

{{-- High-Contrast Architectural Porcelain Section (Exact 1px Hairline Bento Matrix) --}}
<section id="expertise" class="bg-zinc-50 text-zinc-950 border-y border-zinc-200 bg-architectural-grid-light" aria-labelledby="expertise-heading">
    <div class="relative max-w-[1400px] mx-auto border-x border-zinc-200 bg-zinc-50/95">
        {{-- Section Header --}}
        <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-6 px-6 sm:px-10 lg:px-14 pt-16 sm:pt-20 pb-10 sm:pb-12 border-b border-zinc-200" data-gsap-reveal>
            <div class="lg:col-span-7">
                <p class="font-mono text-xs uppercase tracking-[0.16em] text-blue-700">
                    02 / Technical Expertise
                </p>
                <h2 id="expertise-heading" class="mt-3.5 font-display font-bold text-3xl sm:text-4xl lg:text-[3.05rem] leading-[1.06] tracking-tighter text-zinc-950">
                    Structured across every layer of the stack.
                </h2>
            </div>
            <div class="lg:col-span-5 lg:self-end">
                <p class="text-sm sm:text-base leading-relaxed text-zinc-600">
                    Dynamic skills loaded directly from my portfolio database—organized by architectural domain with core strengths highlighted by priority instead of arbitrary percentage bars.
                </p>
            </div>

            <span class="grid-crosshair grid-crosshair--light -bottom-[6px] -left-[6px]" aria-hidden="true"></span>
            <span class="grid-crosshair grid-crosshair--light -bottom-[6px] -right-[6px]" aria-hidden="true"></span>
        </div>

        {{-- Exact 1px Hairline Bento Matrix (Zero Double Borders) --}}
        @if ($groupCount > 0)
            <div data-gsap-stagger-group class="grid grid-cols-1 md:grid-cols-6 gap-px bg-zinc-200 border-b border-zinc-200">
                @foreach ($skillGroups as $index => $group)
                    @php
                        $colSpan = 'md:col-span-3';
                        if ($groupCount === 1) {
                            $colSpan = 'md:col-span-6';
                        } elseif ($groupCount === 3 || ($groupCount === 5 && $index >= 2)) {
                            $colSpan = 'md:col-span-2';
                        }
                    @endphp
                    <article
                        data-gsap-stagger-item
                        data-spotlight
                        class="spotlight-surface-light {{ $colSpan }} p-6 sm:p-8 bg-white hover:bg-zinc-50/70 transition-colors flex flex-col justify-between gap-6">
                        <div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-zinc-500">
                                    {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }} / {{ $group['short'] }}
                                </span>
                                <span class="w-9 h-9 rounded-lg bg-zinc-100 border border-zinc-200/90 grid place-items-center text-blue-700" aria-hidden="true">
                                    @if ($group['key'] === 'backend')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="7" rx="1.5" /><rect x="2" y="14" width="20" height="7" rx="1.5" /><line x1="6" y1="6.5" x2="6.01" y2="6.5" /><line x1="6" y1="17.5" x2="6.01" y2="17.5" /></svg>
                                    @elseif ($group['key'] === 'frontend')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="1.5" /><line x1="3" y1="9" x2="21" y2="9" /><line x1="9" y1="20" x2="9" y2="9" /></svg>
                                    @elseif ($group['key'] === 'mobile')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="2" width="12" height="20" rx="2" /><line x1="12" y1="18" x2="12.01" y2="18" /></svg>
                                    @elseif ($group['key'] === 'data')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="8" ry="3" /><path d="M4 5v14c0 1.66 3.58 3 8 3s8-1.34 8-3V5" /><path d="M4 12c0 1.66 3.58 3 8 3s8-1.34 8-3" /></svg>
                                    @else
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6" /><polyline points="8 6 2 12 8 18" /></svg>
                                    @endif
                                </span>
                            </div>

                            <h3 class="mt-4 font-display font-bold text-lg sm:text-xl tracking-tight text-zinc-950">
                                {{ $group['title'] }}
                            </h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-zinc-600">
                                {{ $group['note'] }}
                            </p>
                        </div>

                        <ul class="flex flex-wrap gap-2 pt-5 border-t border-zinc-100" aria-label="{{ $group['title'] }} technologies">
                            @foreach ($group['items'] as $item)
                                @if ($item['primary'])
                                    <li class="inline-flex items-center gap-2 px-3.5 py-2 rounded-md bg-zinc-950 text-white text-xs font-medium tracking-tight shadow-sm">
                                        <span>{{ $item['name'] }}</span>
                                        <span class="font-mono text-[10px] uppercase tracking-wider text-blue-400 pl-2 border-l border-white/15">Core</span>
                                    </li>
                                @else
                                    <li class="inline-flex items-center gap-2 px-3.5 py-2 rounded-md bg-zinc-100/90 border border-zinc-200/90 text-zinc-900 text-xs font-medium tracking-tight">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600" aria-hidden="true"></span>
                                        <span>{{ $item['name'] }}</span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        @endif

        {{-- Continuous Architectural Technology Strip --}}
        @if (count($allSkillNames) > 0)
            <div class="marquee-wrap overflow-hidden py-3.5 bg-zinc-100/90" aria-label="Technology overview">
                <div class="marquee-track items-center gap-8 font-mono text-[11px] uppercase tracking-[0.15em] text-zinc-500">
                    @for ($rep = 0; $rep < 4; $rep++)
                        @foreach ($allSkillNames as $sName)
                            <span class="inline-flex items-center gap-8">
                                <span class="text-zinc-800 font-medium">{{ $sName }}</span>
                                <span class="text-blue-600" aria-hidden="true">&diams;</span>
                            </span>
                        @endforeach
                    @endfor
                </div>
            </div>
        @endif
    </div>
</section>
