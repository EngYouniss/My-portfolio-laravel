@if ($educationInfo->isNotEmpty())
    <section id="education" class="bg-zinc-50 text-zinc-950 border-y border-zinc-200" aria-labelledby="education-heading">
        <div class="max-w-[1400px] mx-auto border-x border-zinc-200">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                {{-- Left Column Header --}}
                <div class="lg:col-span-4 p-6 sm:p-10 lg:p-14 border-b lg:border-b-0 lg:border-r border-zinc-200" data-gsap-reveal>
                    <p class="font-mono text-xs uppercase tracking-[0.16em] text-blue-700">
                        04 / Education
                    </p>
                    <h2 id="education-heading" class="mt-3.5 font-display font-bold text-3xl sm:text-4xl leading-[1.06] tracking-tighter text-zinc-950">
                        Computer Science foundation.
                    </h2>
                    @if ($educationDesc?->description)
                        <p class="mt-4 text-sm leading-relaxed text-zinc-600">
                            {{ $educationDesc->description }}
                        </p>
                    @endif
                </div>

                {{-- Right Column Structured Ledger --}}
                <div class="lg:col-span-8 divide-y divide-zinc-200" data-gsap-stagger-group>
                    @foreach ($educationInfo as $education)
                        <article data-gsap-stagger-item class="p-6 sm:p-10 lg:p-12 bg-white/70 hover:bg-white transition-colors">
                            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                                <div class="inline-flex flex-wrap items-center gap-2.5 font-mono text-xs text-zinc-600">
                                    <span class="font-semibold text-zinc-950">
                                        {{ $education->start_date }}@if ($education->end_date) &mdash; {{ $education->end_date }}@endif
                                    </span>
                                    @if ($education->location)
                                        <span class="text-zinc-300" aria-hidden="true">/</span>
                                        <span>{{ $education->location }}</span>
                                    @endif
                                </div>

                                @if ($education->grade)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-blue-50 border border-blue-200 font-mono text-[11px] uppercase tracking-wider font-medium text-blue-800">
                                        Grade: {{ $education->grade }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="font-display font-bold text-xl sm:text-2xl tracking-tight text-zinc-950">
                                {{ $education->degree }}@if ($education->field) in {{ $education->field }}@endif
                            </h3>

                            @if ($education->university)
                                <p class="mt-1.5 text-sm font-semibold text-blue-700">
                                    {{ $education->university }}
                                </p>
                            @endif

                            @if ($education->focus_study)
                                <p class="mt-4 text-sm sm:text-base leading-relaxed text-zinc-600 max-w-2xl">
                                    <span class="font-semibold text-zinc-900">Focus of Study:</span> {{ $education->focus_study }}
                                </p>
                            @endif

                            @if ($education->description && $educationInfo->count() > 1)
                                <p class="mt-3 text-sm leading-relaxed text-zinc-500 max-w-2xl">
                                    {{ $education->description }}
                                </p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
