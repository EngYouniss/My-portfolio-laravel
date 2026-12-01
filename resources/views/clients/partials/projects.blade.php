<section id="projects" class="bg-obsidian text-white" aria-labelledby="projects-heading">
    <div class="max-w-[1400px] mx-auto border-x border-white/[0.08]">
        {{-- Header & Interactive Category Filters --}}
        <div class="px-6 sm:px-10 lg:px-14 pt-16 sm:pt-24 pb-10 sm:pb-12 border-b border-white/[0.08]" data-gsap-reveal>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
                <div class="lg:col-span-7">
                    <p class="font-mono text-xs uppercase tracking-[0.16em] text-blue-400">
                        03 / Selected Engineering Work
                    </p>
                    <h2 id="projects-heading" class="mt-3.5 font-display font-bold text-3xl sm:text-4xl lg:text-[3.25rem] leading-[1.03] tracking-tighter text-white">
                        Software systems &amp; shipped builds.
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-sm sm:text-base leading-relaxed text-zinc-400">
                        Real software products built across backend services, databases, and client applications—showing architecture, capabilities, and technology stack without fabricated mockups.
                    </p>
                </div>
            </div>

            @if (count($projectCategories) > 1)
                <div class="mt-8 flex flex-wrap items-center gap-2" role="group" aria-label="Filter projects by category">
                    <button
                        type="button"
                        data-project-filter="all"
                        aria-pressed="true"
                        class="px-4 py-2 rounded-full border border-white bg-white text-zinc-950 font-mono text-xs uppercase tracking-wider font-medium transition-colors">
                        All ({{ count($formattedProjects) }})
                    </button>
                    @foreach ($projectCategories as $cat)
                        <button
                            type="button"
                            data-project-filter="{{ $cat['slug'] }}"
                            aria-pressed="false"
                            class="px-4 py-2 rounded-full border border-white/10 bg-transparent text-zinc-400 hover:text-white hover:border-white/25 font-mono text-xs uppercase tracking-wider font-medium transition-colors">
                            {{ $cat['label'] }}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        @if (count($formattedProjects) > 0)
            <div class="divide-y divide-white/[0.08]">
                @foreach ($formattedProjects as $idx => $project)
                    @php
                        $isFeatured = $idx === 0;
                        $isReversed = $idx % 2 === 1;
                        $caseNum = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                    @endphp

                    @if ($isFeatured)
                        {{-- Featured Editorial Case Study (12-Column Asymmetric Split) --}}
                        <article
                            data-project-item
                            data-project-category="{{ $project['type_slug'] }}"
                            data-spotlight
                            data-gsap-reveal
                            class="spotlight-surface grid grid-cols-1 lg:grid-cols-12 bg-zinc-950/50">
                            {{-- Left 6 Cols: Architectural Spec & Stack Topology Plate --}}
                            <div class="lg:col-span-6 p-6 sm:p-10 lg:p-12 bg-obsidian-surface bg-dot-matrix border-b lg:border-b-0 lg:border-r border-white/[0.08] flex flex-col justify-between gap-10">
                                <div class="flex items-center justify-between gap-4">
                                    <span class="inline-flex items-center gap-2 font-mono text-xs uppercase tracking-[0.14em] text-blue-400">
                                        <span>CASE {{ $caseNum }}</span>
                                        <span class="text-zinc-600" aria-hidden="true">/</span>
                                        <span class="text-zinc-400">FEATURED</span>
                                    </span>

                                    @if ($project['status'])
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-zinc-900 border border-white/10 font-mono text-[11px] uppercase tracking-wider text-zinc-300">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                                            {{ $project['status'] }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Real Stack Topology Matrix (No Fake Screenshots) --}}
                                <div class="rounded-xl bg-zinc-950/90 border border-white/10 p-5 sm:p-6 shadow-2xl">
                                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-white/[0.08] font-mono text-[11px] uppercase tracking-[0.14em] text-zinc-500">
                                        <span>Architecture Stack</span>
                                        <span class="text-zinc-300">{{ $project['type'] }}</span>
                                    </div>

                                    @if (count($project['technologies']) > 0)
                                        <div class="space-y-2.5">
                                            @foreach ($project['technologies'] as $tIdx => $tech)
                                                <div class="flex items-center justify-between gap-4 px-3.5 py-2.5 rounded-lg bg-zinc-900/90 border border-white/[0.07] hover:border-blue-500/40 hover:translate-x-1 transition-all duration-200 font-mono text-xs text-zinc-200">
                                                    <span class="inline-flex items-center gap-2.5">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500" aria-hidden="true"></span>
                                                        <span>{{ $tech }}</span>
                                                    </span>
                                                    <span class="text-[10px] text-zinc-500">LAYER {{ str_pad((string) ($tIdx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="mt-5 pt-4 border-t border-white/[0.08] flex flex-wrap items-center justify-between gap-2 font-mono text-[11px] text-zinc-500">
                                        <span>{{ $project['timeline'] ?: 'Completed Build' }}</span>
                                        <span>{{ count($project['features']) }} Capabilities Documented</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Right 6 Cols: Editorial Product Description & Capabilities --}}
                            <div class="lg:col-span-6 p-6 sm:p-10 lg:p-12 flex flex-col justify-between gap-8 min-w-0">
                                <div>
                                    <div class="font-mono text-xs uppercase tracking-[0.14em] text-zinc-500">
                                        {{ $project['type'] }}@if ($project['timeline']) &middot; {{ $project['timeline'] }}@endif
                                    </div>

                                    <h3 class="mt-3 font-display font-bold text-2xl sm:text-3xl lg:text-4xl tracking-tight text-white break-words">
                                        {{ $project['name'] }}
                                    </h3>

                                    @if ($project['description'])
                                        <p class="mt-4 text-base leading-relaxed text-zinc-300 break-words">
                                            {{ $project['description'] }}
                                        </p>
                                    @endif

                                    @if (count($project['features']) > 0)
                                        <div class="mt-7 pt-6 border-t border-white/[0.08]">
                                            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-zinc-500 mb-3.5">
                                                Key Capabilities
                                            </p>
                                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5">
                                                @foreach ($project['features'] as $feature)
                                                    <li class="flex items-start gap-2.5 text-sm text-zinc-300 break-words">
                                                        <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-blue-400 shrink-0" aria-hidden="true"></span>
                                                        <span>{{ $feature }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-6 border-t border-white/[0.08] flex flex-wrap items-center justify-between gap-4">
                                    @if (count($project['technologies']) > 0)
                                        <ul class="flex flex-wrap gap-1.5" aria-label="Technologies used">
                                            @foreach ($project['technologies'] as $tech)
                                                <li class="px-2.5 py-1 rounded bg-white/[0.05] border border-white/10 font-mono text-[11px] text-zinc-300">
                                                    {{ $tech }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif

                                    @if ($project['url'] || $project['github'])
                                        <div class="flex flex-wrap items-center gap-2.5">
                                            @if ($project['url'])
                                                <a
                                                    href="{{ $project['url'] }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    data-magnetic
                                                    class="kinetic-btn inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white text-zinc-950 text-xs font-semibold hover:bg-blue-500 hover:text-white transition-colors">
                                                    <span>Live Project</span>
                                                    <span class="arrow-track" aria-hidden="true">
                                                        <svg class="arrow-primary w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7" /><polyline points="7 7 17 7 17 17" /></svg>
                                                        <svg class="arrow-secondary w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7" /><polyline points="7 7 17 7 17 17" /></svg>
                                                    </span>
                                                </a>
                                            @endif
                                            @if ($project['github'])
                                                <a
                                                    href="{{ $project['github'] }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full border border-white/15 text-xs font-medium text-zinc-200 hover:text-white hover:border-white/35 transition-colors">
                                                    <span>Source Code &#8599;</span>
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @else
                        {{-- Supporting Projects — Alternating Full-Width Editorial Rows --}}
                        <article
                            data-project-item
                            data-project-category="{{ $project['type_slug'] }}"
                            data-spotlight
                            data-gsap-reveal
                            class="spotlight-surface grid grid-cols-1 lg:grid-cols-12 hover:bg-zinc-950/70 transition-colors">
                            {{-- Index & Metadata Column --}}
                            <div class="lg:col-span-4 {{ $isReversed ? 'lg:order-2 lg:border-l' : 'lg:border-r' }} p-6 sm:p-10 border-b lg:border-b-0 border-white/[0.08] flex flex-col justify-between gap-6 bg-obsidian-surface/60">
                                <div class="flex items-start justify-between gap-4">
                                    <span class="font-display font-bold text-4xl sm:text-5xl tracking-tightest text-zinc-700">
                                        {{ $caseNum }}
                                    </span>
                                    @if ($project['status'])
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-zinc-900 border border-white/10 font-mono text-[10px] uppercase tracking-wider text-zinc-300">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                                            {{ $project['status'] }}
                                        </span>
                                    @endif
                                </div>

                                <div class="space-y-3">
                                    <div>
                                        <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-zinc-500">Category &amp; Timeline</p>
                                        <p class="mt-1 font-mono text-xs text-zinc-300">
                                            {{ $project['type'] }}@if ($project['timeline']) &mdash; {{ $project['timeline'] }}@endif
                                        </p>
                                    </div>

                                    @if (count($project['technologies']) > 0)
                                        <ul class="flex flex-wrap gap-1.5 pt-2" aria-label="Technologies used">
                                            @foreach ($project['technologies'] as $tech)
                                                <li class="px-2.5 py-1 rounded bg-white/[0.05] border border-white/10 font-mono text-[11px] text-blue-300">
                                                    {{ $tech }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>

                            {{-- Project Narrative & Actions Column --}}
                            <div class="lg:col-span-8 {{ $isReversed ? 'lg:order-1' : '' }} p-6 sm:p-10 flex flex-col justify-between gap-6 min-w-0">
                                <div>
                                    <h3 class="font-display font-bold text-2xl sm:text-3xl tracking-tight text-white break-words">
                                        {{ $project['name'] }}
                                    </h3>

                                    @if ($project['description'])
                                        <p class="mt-3 text-sm sm:text-base leading-relaxed text-zinc-400 break-words">
                                            {{ $project['description'] }}
                                        </p>
                                    @endif

                                    @if (count($project['features']) > 0)
                                        <ul class="mt-5 pt-5 border-t border-white/[0.08] grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2">
                                            @foreach ($project['features'] as $feature)
                                                <li class="flex items-start gap-2 text-sm text-zinc-300 break-words">
                                                    <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-blue-400 shrink-0" aria-hidden="true"></span>
                                                    <span>{{ $feature }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                @if ($project['url'] || $project['github'])
                                    <div class="flex flex-wrap items-center gap-3 pt-2">
                                        @if ($project['url'])
                                            <a
                                                href="{{ $project['url'] }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="kinetic-btn inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-white/15 bg-zinc-900 text-xs font-semibold text-white hover:bg-white hover:text-zinc-950 transition-colors">
                                                <span>Visit Project</span>
                                                <span class="arrow-track" aria-hidden="true">
                                                    <svg class="arrow-primary w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7" /><polyline points="7 7 17 7 17 17" /></svg>
                                                    <svg class="arrow-secondary w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7" /><polyline points="7 7 17 7 17 17" /></svg>
                                                </span>
                                            </a>
                                        @endif
                                        @if ($project['github'])
                                            <a
                                                href="{{ $project['github'] }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full border border-white/15 text-xs font-medium text-zinc-300 hover:text-white hover:border-white/35 transition-colors">
                                                <span>GitHub &#8599;</span>
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>
        @else
            <div class="px-6 py-16 text-center text-zinc-500 font-mono text-xs uppercase tracking-wider">
                Projects added from the admin dashboard will appear here automatically.
            </div>
        @endif
    </div>
</section>
