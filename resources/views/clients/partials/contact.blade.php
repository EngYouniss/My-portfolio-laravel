@php
    $hasContactFeedback = session('success') || session('error') || $errors->any();
@endphp

<section
    id="contact"
    data-has-feedback="{{ $hasContactFeedback ? 'true' : 'false' }}"
    class="bg-obsidian text-white bg-architectural-grid"
    aria-labelledby="contact-heading">
    <div class="max-w-[1400px] mx-auto border-x border-white/[0.08]">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            {{-- Left 5 Cols: Invitation & Interactive Direct Channels --}}
            <div class="lg:col-span-5 border-b lg:border-b-0 lg:border-r border-white/[0.08] flex flex-col justify-between bg-zinc-950/60">
                <div class="p-6 sm:p-10 lg:p-14" data-gsap-reveal>
                    <p class="font-mono text-xs uppercase tracking-[0.16em] text-blue-400">
                        05 / Contact
                    </p>
                    <h2 id="contact-heading" class="mt-3.5 font-display font-bold text-3xl sm:text-4xl lg:text-[2.9rem] leading-[1.05] tracking-tighter text-white">
                        Let&rsquo;s engineer your next system.
                    </h2>
                    <p class="mt-4 text-sm sm:text-base leading-relaxed text-zinc-400 max-w-md">
                        Available for full&#8209;stack software roles, backend architecture consulting, and selected product builds. Send a direct message below.
                    </p>
                </div>

                <div class="divide-y divide-white/[0.08] border-t border-white/[0.08]" data-gsap-stagger-group>
                    @if ($personalInfo?->email)
                        <div data-gsap-stagger-item class="px-6 sm:px-10 lg:px-14 py-5 flex items-center justify-between gap-4 hover:bg-zinc-900/40 transition-colors">
                            <div class="min-w-0">
                                <span class="block font-mono text-[10px] uppercase tracking-[0.14em] text-zinc-500">Email</span>
                                <a href="mailto:{{ $personalInfo->email }}" class="mt-1 block text-sm font-medium text-white hover:text-blue-400 transition-colors break-all">
                                    {{ $personalInfo->email }}
                                </a>
                            </div>
                            <button
                                type="button"
                                id="copy-email-btn"
                                data-email="{{ $personalInfo->email }}"
                                aria-label="Copy email address"
                                class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-white/15 bg-zinc-900 font-mono text-[11px] text-zinc-300 hover:text-white hover:border-white/30 transition-colors">
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>
                    @endif

                    @if ($personalInfo?->phone_number)
                        <div data-gsap-stagger-item class="px-6 sm:px-10 lg:px-14 py-5 hover:bg-zinc-900/40 transition-colors">
                            <span class="block font-mono text-[10px] uppercase tracking-[0.14em] text-zinc-500">Phone</span>
                            <a href="tel:{{ preg_replace('/\s+/', '', $personalInfo->phone_number) }}" class="mt-1 block text-sm font-medium text-white hover:text-blue-400 transition-colors">
                                {{ $personalInfo->phone_number }}
                            </a>
                        </div>
                    @endif

                    @if ($locationLine)
                        <div data-gsap-stagger-item class="px-6 sm:px-10 lg:px-14 py-5 hover:bg-zinc-900/40 transition-colors">
                            <span class="block font-mono text-[10px] uppercase tracking-[0.14em] text-zinc-500">Location</span>
                            <span class="mt-1 block text-sm font-medium text-white">{{ $locationLine }}</span>
                        </div>
                    @endif

                    @if (count($socialLinks) > 0)
                        <div data-gsap-stagger-item class="px-6 sm:px-10 lg:px-14 py-5 flex flex-wrap items-center gap-2.5">
                            @foreach ($socialLinks as $social)
                                <a
                                    href="{{ $social['url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-white/10 bg-zinc-900/80 font-mono text-xs text-zinc-300 hover:text-white hover:border-blue-500/50 transition-colors">
                                    <span>{{ $social['label'] }}</span>
                                    <span aria-hidden="true">&#8599;</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right 7 Cols: Shadcn-Grade Accessible Laravel Contact Form --}}
            <div class="lg:col-span-7 p-6 sm:p-10 lg:p-14 flex items-center" data-gsap-reveal>
                <div class="w-full rounded-2xl bg-obsidian-surface/95 border border-white/10 p-6 sm:p-8 lg:p-10 shadow-[0_24px_60px_-24px_rgba(0,0,0,0.8)]">
                    @if (session('success'))
                        <div role="status" class="mb-6 px-4 py-3.5 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-sm text-emerald-300">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div role="alert" class="mb-6 px-4 py-3.5 rounded-lg bg-red-500/10 border border-red-500/30 text-sm text-red-300">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('client.message') }}" method="POST" novalidate class="space-y-5" id="portfolio-contact-form">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="group">
                                <label for="contact-username" class="block font-mono text-[11px] uppercase tracking-[0.12em] text-zinc-400 group-focus-within:text-blue-400 transition-colors mb-2">
                                    Your Name
                                </label>
                                <input
                                    id="contact-username"
                                    type="text"
                                    name="username"
                                    value="{{ old('username') }}"
                                    placeholder="Full name"
                                    autocomplete="name"
                                    required
                                    class="w-full px-4 py-3 rounded-lg bg-zinc-950 border {{ $errors->has('username') ? 'border-red-500/70' : 'border-white/10' }} text-sm text-white placeholder:text-zinc-600 hover:border-white/20 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                                @error('username')
                                    <p role="alert" class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="group">
                                <label for="contact-email" class="block font-mono text-[11px] uppercase tracking-[0.12em] text-zinc-400 group-focus-within:text-blue-400 transition-colors mb-2">
                                    Email Address
                                </label>
                                <input
                                    id="contact-email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="you@company.com"
                                    autocomplete="email"
                                    required
                                    class="w-full px-4 py-3 rounded-lg bg-zinc-950 border {{ $errors->has('email') ? 'border-red-500/70' : 'border-white/10' }} text-sm text-white placeholder:text-zinc-600 hover:border-white/20 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                                @error('email')
                                    <p role="alert" class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="group">
                            <div class="flex items-center justify-between mb-2">
                                <label for="contact-message" class="block font-mono text-[11px] uppercase tracking-[0.12em] text-zinc-400 group-focus-within:text-blue-400 transition-colors">
                                    Message
                                </label>
                                <span id="message-char-count" class="font-mono text-[10px] text-zinc-600">0 chars</span>
                            </div>
                            <textarea
                                id="contact-message"
                                name="message"
                                rows="5"
                                placeholder="Share project scope, technical requirements, or role details..."
                                required
                                class="w-full px-4 py-3 rounded-lg bg-zinc-950 border {{ $errors->has('message') ? 'border-red-500/70' : 'border-white/10' }} text-sm text-white placeholder:text-zinc-600 hover:border-white/20 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition resize-y">{{ old('message') }}</textarea>
                            @error('message')
                                <p role="alert" class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2 flex flex-wrap items-center justify-between gap-4">
                            <p class="font-mono text-[11px] text-zinc-500">
                                Direct inbox submission &middot; CSRF protected
                            </p>
                            <button
                                type="submit"
                                id="contact-submit-btn"
                                data-magnetic
                                class="kinetic-btn inline-flex items-center justify-center gap-2.5 w-full sm:w-auto px-7 py-3.5 rounded-full bg-white text-zinc-950 text-sm font-semibold hover:bg-blue-500 hover:text-white transition-colors disabled:opacity-60">
                                <span data-submit-label>Send Message</span>
                                <span class="arrow-track" aria-hidden="true">
                                    <svg class="arrow-primary w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7" /><polyline points="7 7 17 7 17 17" /></svg>
                                    <svg class="arrow-secondary w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7" /><polyline points="7 7 17 7 17 17" /></svg>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
