<section id="home" class="relative bg-obsidian text-white pt-[4.5rem] sm:pt-20 bg-architectural-grid overflow-hidden" aria-labelledby="hero-heading">
    {{-- Controlled Atmospheric Top Lighting Bloom --}}
    <div class="pointer-events-none absolute inset-0 hero-atmosphere" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-blue-500/45 to-transparent" aria-hidden="true"></div>

    <div class="relative max-w-[1400px] mx-auto border-x border-white/[0.08]">
        {{-- Row 1: Full-Width Engineering Telemetry Strip --}}
        <div
            data-hero-telemetry
            class="flex flex-wrap items-center justify-between gap-3 px-5 sm:px-8 lg:px-10 py-3 border-b border-white/[0.08] bg-zinc-950/65 font-mono text-[11px] uppercase tracking-[0.14em] text-zinc-400">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5">
                <span class="inline-flex items-center gap-2 text-zinc-200">
                    <span class="relative flex h-2 w-2" aria-hidden="true">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-60"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    Available for Engineering Roles
                </span>
                @if ($locationLine)
                    <span class="hidden sm:inline text-zinc-700" aria-hidden="true">/</span>
                    <span>{{ $locationLine }}</span>
                @endif
            </div>

            <div class="flex items-center gap-5">
                <span id="telemetry-clock" class="hidden md:inline text-zinc-500">UTC+3</span>
                @if (count($socialLinks) > 0)
                    <div class="flex items-center gap-4">
                        @foreach ($socialLinks as $social)
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">
                                {{ $social['short'] }} <span aria-hidden="true">&#8599;</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Row 2: Oversized Display Statement (Calibrated to Fit Entire Hero Above the Fold on 1440x900) --}}
        <div class="relative px-5 sm:px-8 lg:px-10 pt-8 sm:pt-10 pb-8 sm:pb-10">
            <p class="font-mono text-[11px] sm:text-xs uppercase tracking-[0.18em] text-blue-400 mb-4" data-hero-telemetry>
                {{ $displayName }} &mdash; {{ $displayTitle }}
            </p>

            <h1 id="hero-heading" class="font-display font-bold tracking-tightest text-[2.5rem] sm:text-[3.85rem] lg:text-[4.85rem] xl:text-[5.45rem] leading-[0.95] text-white">
                <span class="hero-line-clip"><span class="hero-line-inner">FULL-STACK ENGINEER</span></span>
                <span class="hero-line-clip"><span class="hero-line-inner text-zinc-400">ARCHITECTING COMPLETE</span></span>
                <span class="hero-line-clip"><span class="hero-line-inner">SOFTWARE <span class="text-blue-400">SYSTEMS.</span></span></span>
            </h1>

            {{-- Architectural Corner Registration Marks --}}
            <span class="grid-crosshair -bottom-[6px] -left-[6px]" aria-hidden="true"></span>
            <span class="grid-crosshair -bottom-[6px] -right-[6px]" aria-hidden="true"></span>
        </div>

        {{-- Row 3: Asymmetric 12-Column Bento Command Bar --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 border-t border-white/[0.08]">
            {{-- Cols 1-5: Engineering Positioning & Primary Actions --}}
            <div data-hero-cell class="lg:col-span-5 p-6 sm:p-8 lg:p-9 border-b lg:border-b-0 lg:border-r border-white/[0.08] flex flex-col justify-between gap-7 bg-zinc-950/50">
                <p class="text-[0.96rem] sm:text-[1.03rem] leading-relaxed text-zinc-300 max-w-xl">
                    I design and build end&#8209;to&#8209;end applications—combining structured backend services in <span class="text-white font-medium">C# / .NET</span> and <span class="text-white font-medium">Laravel / PHP</span> with relational <span class="text-white font-medium">SQL</span> data modeling, <span class="text-white font-medium">Angular</span> frontends, and cross&#8209;platform <span class="text-white font-medium">Flutter</span> apps.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="#projects"
                        data-magnetic
                        class="kinetic-btn inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-full bg-white text-zinc-950 text-sm font-semibold hover:bg-blue-500 hover:text-white transition-colors">
                        <span>Explore Projects</span>
                        <span class="arrow-track" aria-hidden="true">
                            <svg class="arrow-primary w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7" /><polyline points="7 7 17 7 17 17" /></svg>
                            <svg class="arrow-secondary w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7" /><polyline points="7 7 17 7 17 17" /></svg>
                        </span>
                    </a>

                    @if ($hasCv)
                        <a
                            href="{{ route('download.cv') }}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full border border-white/15 bg-zinc-900/70 text-sm font-medium text-zinc-200 hover:text-white hover:border-white/35 transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" y1="15" x2="12" y2="3" />
                            </svg>
                            <span>Download CV</span>
                        </a>
                    @else
                        <a
                            href="#contact"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full border border-white/15 bg-zinc-900/70 text-sm font-medium text-zinc-200 hover:text-white hover:border-white/35 transition-colors">
                            <span>Contact Me</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Cols 6-9: 2x2 Architectural Core Disciplines (Exact 1px Hairline Seam Grid) --}}
            <div data-hero-cell class="lg:col-span-4 grid grid-cols-2 gap-px bg-white/[0.08] border-b lg:border-b-0 lg:border-r border-white/[0.08]">
                <div data-spotlight class="spotlight-surface p-5 sm:p-6 bg-obsidian flex flex-col justify-between gap-4 hover:bg-zinc-900/70 transition-colors">
                    <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-blue-400">01 / Backend</span>
                    <div>
                        <p class="font-display font-semibold text-sm text-white">C# / .NET &amp; Laravel</p>
                        <p class="text-xs text-zinc-400 mt-1 leading-relaxed">REST APIs &amp; server architecture</p>
                    </div>
                </div>

                <div data-spotlight class="spotlight-surface p-5 sm:p-6 bg-obsidian flex flex-col justify-between gap-4 hover:bg-zinc-900/70 transition-colors">
                    <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-blue-400">02 / Frontend</span>
                    <div>
                        <p class="font-display font-semibold text-sm text-white">Angular &amp; Web UI</p>
                        <p class="text-xs text-zinc-400 mt-1 leading-relaxed">Structured client applications</p>
                    </div>
                </div>

                <div data-spotlight class="spotlight-surface p-5 sm:p-6 bg-obsidian flex flex-col justify-between gap-4 hover:bg-zinc-900/70 transition-colors">
                    <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-blue-400">03 / Mobile</span>
                    <div>
                        <p class="font-display font-semibold text-sm text-white">Flutter &amp; Dart</p>
                        <p class="text-xs text-zinc-400 mt-1 leading-relaxed">Cross-platform mobile builds</p>
                    </div>
                </div>

                <div data-spotlight class="spotlight-surface p-5 sm:p-6 bg-obsidian flex flex-col justify-between gap-4 hover:bg-zinc-900/70 transition-colors">
                    <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-blue-400">04 / Data</span>
                    <div>
                        <p class="font-display font-semibold text-sm text-white">SQL &amp; Databases</p>
                        <p class="text-xs text-zinc-400 mt-1 leading-relaxed">Relational modeling &amp; queries</p>
                    </div>
                </div>
            </div>

            {{-- Cols 10-12: Studio Platinum-Blended Portrait Tile (Zero Harsh White Cutout Glare) --}}
            <div data-hero-cell class="lg:col-span-3 p-5 sm:p-6 bg-zinc-950/80 flex items-center justify-center">
                <figure class="portrait-studio-wrap portrait-studio-canvas relative w-full max-w-[260px] lg:max-w-[270px] aspect-[4/4.35] rounded-xl overflow-hidden border border-white/15 shadow-[0_20px_50px_-16px_rgba(0,0,0,0.85)]">
                    <img
                        src="{{ $portraitUrl }}"
                        alt="Portrait of {{ $displayName }}, {{ $displayTitle }}"
                        width="320"
                        height="348"
                        fetchpriority="high"
                        class="portrait-studio-img w-full h-full object-cover object-[50%_58%]">
                    <div class="pointer-events-none absolute inset-0 ring-1 ring-inset ring-black/10 rounded-xl" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-zinc-950 via-zinc-950/75 to-transparent" aria-hidden="true"></div>
                    <figcaption class="absolute inset-x-0 bottom-0 p-3.5 flex items-end justify-between gap-2">
                        <div>
                            <p class="font-display text-xs font-semibold text-white leading-tight">{{ $displayName }}</p>
                            <p class="font-mono text-[10px] uppercase tracking-wider text-zinc-300 mt-0.5">Software Engineer</p>
                        </div>
                        <span class="w-2 h-2 rounded-full bg-emerald-400 ring-4 ring-emerald-400/20" aria-hidden="true"></span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>
