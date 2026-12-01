{{-- Top Reading Progress Bar --}}
<div id="scroll-progress" class="fixed top-0 left-0 right-0 h-[2px] bg-blue-500 origin-left scale-x-0 z-[100] pointer-events-none" aria-hidden="true"></div>

{{-- Floating Architectural Navigation (High-Contrast Over Both Obsidian & Porcelain) --}}
<header class="fixed top-0 inset-x-0 z-50 px-4 sm:px-6 pt-3 sm:pt-4 pointer-events-none">
    <div class="max-w-[1400px] mx-auto flex items-center justify-between gap-3">
        {{-- Brand Pill --}}
        <a
            href="#home"
            aria-label="{{ $displayName }} — Return to top"
            class="pointer-events-auto inline-flex items-center gap-2.5 h-11 px-3.5 rounded-full bg-zinc-950/90 backdrop-blur-md border border-white/15 shadow-[0_8px_28px_rgba(0,0,0,0.32)] hover:border-white/30 transition-colors">
            <span class="w-6 h-6 rounded-full bg-white text-zinc-950 font-mono text-[11px] font-semibold grid place-items-center tracking-tight">
                {{ $monogram }}
            </span>
            <span class="font-display font-semibold text-sm tracking-tight text-white">
                {{ $displayName }}
            </span>
        </a>

        {{-- Centered Desktop Capsule with Animated Sliding Indicator --}}
        <nav aria-label="Primary navigation" class="hidden lg:block pointer-events-auto">
            <div
                id="nav-pill-rail"
                class="relative flex items-center h-11 px-1.5 rounded-full bg-zinc-950/90 backdrop-blur-md border border-white/15 shadow-[0_10px_34px_rgba(0,0,0,0.38)]">
                <span id="nav-pill-indicator" class="nav-pill-indicator" aria-hidden="true"></span>
                <a href="#about" data-nav-link class="relative z-10 px-4 py-1.5 text-[13px] font-medium text-zinc-400 hover:text-white transition-colors rounded-full">About</a>
                <a href="#expertise" data-nav-link class="relative z-10 px-4 py-1.5 text-[13px] font-medium text-zinc-400 hover:text-white transition-colors rounded-full">Stack</a>
                <a href="#projects" data-nav-link class="relative z-10 px-4 py-1.5 text-[13px] font-medium text-zinc-400 hover:text-white transition-colors rounded-full">Projects</a>
                <a href="#education" data-nav-link class="relative z-10 px-4 py-1.5 text-[13px] font-medium text-zinc-400 hover:text-white transition-colors rounded-full">Education</a>
                <a href="#contact" data-nav-link class="relative z-10 px-4 py-1.5 text-[13px] font-medium text-zinc-400 hover:text-white transition-colors rounded-full">Contact</a>
            </div>
        </nav>

        {{-- Right Actions (Sharp Border + Elevation So It Never Blends Into Light Sections) --}}
        <div class="hidden lg:flex items-center gap-2 pointer-events-auto">
            @if ($hasCv)
                <a
                    href="{{ route('download.cv') }}"
                    class="inline-flex items-center gap-2 h-11 px-4 rounded-full bg-zinc-950/90 backdrop-blur-md border border-white/15 shadow-[0_8px_24px_rgba(0,0,0,0.28)] text-[13px] font-medium text-zinc-200 hover:text-white hover:border-white/30 transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    <span>CV</span>
                </a>
            @endif
            <a
                href="#contact"
                data-magnetic
                class="kinetic-btn inline-flex items-center gap-2 h-11 px-5 rounded-full bg-blue-600 text-white border border-blue-400/30 shadow-[0_8px_28px_rgba(37,99,235,0.35)] text-[13px] font-semibold hover:bg-blue-500 transition-colors">
                <span>Let&rsquo;s Talk</span>
                <span class="arrow-track" aria-hidden="true">
                    <svg class="arrow-primary w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7" /><polyline points="7 7 17 7 17 17" /></svg>
                    <svg class="arrow-secondary w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7" /><polyline points="7 7 17 7 17 17" /></svg>
                </span>
            </a>
        </div>

        {{-- Mobile Menu Toggle --}}
        <button
            type="button"
            id="mobile-menu-toggle"
            aria-expanded="false"
            aria-controls="mobile-menu-panel"
            aria-label="Toggle navigation menu"
            class="lg:hidden pointer-events-auto inline-flex items-center justify-center w-11 h-11 rounded-full bg-zinc-950/90 backdrop-blur-md border border-white/15 shadow-[0_8px_24px_rgba(0,0,0,0.32)] text-white hover:border-white/30 transition-colors">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                <line x1="4" y1="8" x2="20" y2="8" />
                <line x1="4" y1="16" x2="20" y2="16" />
            </svg>
        </button>
    </div>
</header>

{{-- Full-Screen Mobile Navigation Overlay --}}
<div
    id="mobile-menu-panel"
    aria-hidden="true"
    class="mobile-menu-panel fixed inset-0 z-40 bg-zinc-950/98 backdrop-blur-xl pt-24 pb-10 px-6 flex flex-col justify-between lg:hidden overflow-y-auto">
    <nav aria-label="Mobile navigation">
        <ul class="divide-y divide-white/10 border-y border-white/10">
            @foreach ([
                ['href' => '#about', 'label' => 'About', 'num' => '01'],
                ['href' => '#expertise', 'label' => 'Technical Stack', 'num' => '02'],
                ['href' => '#projects', 'label' => 'Selected Projects', 'num' => '03'],
                ['href' => '#education', 'label' => 'Education', 'num' => '04'],
                ['href' => '#contact', 'label' => 'Contact', 'num' => '05'],
            ] as $item)
                <li data-mobile-item>
                    <a href="{{ $item['href'] }}" class="flex items-center justify-between py-5 font-display text-3xl font-medium tracking-tight text-white hover:text-blue-400 transition-colors">
                        <span>{{ $item['label'] }}</span>
                        <span class="font-mono text-xs text-zinc-500">{{ $item['num'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="space-y-3 pt-8" data-mobile-item>
        @if ($hasCv)
            <a href="{{ route('download.cv') }}" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-full border border-white/15 text-sm font-medium text-white hover:bg-white/5 transition-colors">
                <span>Download CV</span>
            </a>
        @endif
        <a href="#contact" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-500 transition-colors">
            <span>Start a Conversation</span>
        </a>
    </div>
</div>
