<footer class="bg-obsidian text-zinc-400 border-t border-white/[0.08]">
    <div class="max-w-[1400px] mx-auto border-x border-white/[0.08] px-6 sm:px-10 lg:px-14 py-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs">
            <span class="font-display font-semibold text-sm text-white">{{ $displayName }}</span>
            <span class="text-zinc-700" aria-hidden="true">/</span>
            <span class="font-mono text-zinc-500">&copy; {{ date('Y') }} All rights reserved.</span>
        </div>

        @if (count($socialLinks) > 0)
            <nav aria-label="Footer social links" class="flex flex-wrap items-center gap-5 font-mono text-xs">
                @foreach ($socialLinks as $social)
                    <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">
                        {{ $social['label'] }}
                    </a>
                @endforeach
            </nav>
        @endif

        <div class="flex items-center gap-5 font-mono text-xs uppercase tracking-wider">
            @if ($hasCv)
                <a href="{{ route('download.cv') }}" class="hover:text-white transition-colors">CV</a>
            @endif
            <a href="#home" class="inline-flex items-center gap-1.5 text-zinc-300 hover:text-white transition-colors" aria-label="Return to top">
                <span>Back to Top</span>
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="12" y1="19" x2="12" y2="5" />
                    <polyline points="5 12 12 5 19 12" />
                </svg>
            </a>
        </div>
    </div>
</footer>
