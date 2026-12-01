<section id="about" class="bg-obsidian text-white border-t border-white/[0.08]" aria-labelledby="about-heading">
    <div class="max-w-[1400px] mx-auto border-x border-white/[0.08]">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            {{-- Sticky Left Architectural Heading Column --}}
            <div class="lg:col-span-5 p-6 sm:p-10 lg:p-14 border-b lg:border-b-0 lg:border-r border-white/[0.08]">
                <div class="lg:sticky lg:top-28" data-gsap-reveal>
                    <p class="font-mono text-xs uppercase tracking-[0.16em] text-blue-400">
                        01 / Profile &amp; Mindset
                    </p>
                    <h2 id="about-heading" class="mt-4 font-display font-bold text-3xl sm:text-4xl lg:text-[2.85rem] leading-[1.06] tracking-tighter text-white">
                        Engineering software built to hold up in production.
                    </h2>
                    <p class="mt-5 text-sm sm:text-base leading-relaxed text-zinc-400 max-w-md">
                        Focused on the full software lifecycle—from normalized SQL schemas and maintainable APIs to intuitive client interfaces.
                    </p>
                </div>
            </div>

            {{-- Right Narrative & Specification Grid --}}
            <div class="lg:col-span-7 flex flex-col justify-between">
                <div class="p-6 sm:p-10 lg:p-14 space-y-6" data-gsap-reveal>
                    <p class="font-display text-xl sm:text-2xl lg:text-[1.65rem] leading-[1.42] tracking-tight text-zinc-100">
                        {{ $personalInfo?->about_me ?: 'I design and build maintainable web and mobile software with an emphasis on clean architecture, reliable data layers, and practical engineering.' }}
                    </p>

                    <p class="text-base leading-relaxed text-zinc-400 max-w-2xl">
                        My engineering work connects backend services in <span class="text-zinc-200 font-medium">Laravel / PHP</span> and <span class="text-zinc-200 font-medium">C# / .NET</span> with structured <span class="text-zinc-200 font-medium">SQL</span> databases, <span class="text-zinc-200 font-medium">Angular</span> web applications, and cross&#8209;platform <span class="text-zinc-200 font-medium">Flutter</span> clients. I care deeply about clear boundaries, readable codebases, and shipping practical software without unnecessary complexity.
                    </p>
                </div>

                {{-- Crisp Hairline Engineering Specification Matrix --}}
                <dl
                    data-gsap-stagger-group
                    class="grid grid-cols-1 sm:grid-cols-2 border-t border-white/[0.08] bg-zinc-950/50">
                    <div data-gsap-stagger-item class="p-5 sm:p-6 border-b sm:border-r border-white/[0.08]">
                        <dt class="font-mono text-[10px] uppercase tracking-[0.14em] text-zinc-500">Primary Role</dt>
                        <dd class="mt-1.5 text-sm font-medium text-white">{{ $displayTitle }}</dd>
                    </div>

                    @if ($locationLine)
                        <div data-gsap-stagger-item class="p-5 sm:p-6 border-b border-white/[0.08]">
                            <dt class="font-mono text-[10px] uppercase tracking-[0.14em] text-zinc-500">Location</dt>
                            <dd class="mt-1.5 text-sm font-medium text-white">{{ $locationLine }}</dd>
                        </div>
                    @endif

                    @if ($educationDesc?->degree)
                        <div data-gsap-stagger-item class="p-5 sm:p-6 border-b sm:border-b-0 sm:border-r border-white/[0.08]">
                            <dt class="font-mono text-[10px] uppercase tracking-[0.14em] text-zinc-500">Academic Background</dt>
                            <dd class="mt-1.5 text-sm font-medium text-white">
                                {{ $educationDesc->degree }}@if ($educationDesc->field) in {{ $educationDesc->field }}@endif
                            </dd>
                        </div>
                    @endif

                    @if ($personalInfo?->email)
                        <div data-gsap-stagger-item class="p-5 sm:p-6">
                            <dt class="font-mono text-[10px] uppercase tracking-[0.14em] text-zinc-500">Direct Contact</dt>
                            <dd class="mt-1.5 text-sm font-medium text-blue-400 break-all">
                                <a href="mailto:{{ $personalInfo->email }}" class="hover:text-blue-300 transition-colors">{{ $personalInfo->email }}</a>
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</section>
