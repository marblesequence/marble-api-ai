<section id="capabilities" class="section" aria-labelledby="capabilities-title">
    <div class="container-oz">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="section-head" data-reveal>
                <h2 id="capabilities-title" class="h-section text-text">
                    Everything You Need to Manage AI Models
                </h2>
                <p class="lead">
                    MarbleSequence brings essential AI management tools together in one place. Manage your models, API connections, access details, settings, and service activity with greater clarity and control.
                </p>
            </div>
            <a href="{{ route('platform') }}" class="btn btn-secondary self-start lg:self-end" data-reveal>
                Explore all modules
                <x-icon name="arrow-right" class="icon icon-shift"/>
            </a>
        </div>

        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($modules as $mod)
                <article class="card card-pad flex flex-col justify-between transition-colors hover:border-line-strong" data-reveal>
                    <div>
                        <div class="flex items-center">
                            <span class="grid h-14 w-14 place-items-center rounded-xl border border-line bg-[#0e1216] p-2">
                                <img src="{{ asset($mod['image']) }}" alt="{{ $mod['name'] }}" class="h-full w-full object-contain" loading="lazy">
                            </span>
                        </div>
                        <h3 class="mt-5 text-[1.1rem] font-semibold tracking-tight text-text">{{ $mod['name'] }}</h3>
                        <p class="mt-2 text-[0.9rem] leading-relaxed text-muted">{{ $mod['description'] }}</p>
                    </div>
                    <div class="mt-5 border-t border-line pt-4">
                        <p class="mono-label text-[0.66rem]">Resolves</p>
                        <p class="mt-1 text-[0.84rem] text-text">{{ $mod['challenge'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10 flex flex-wrap items-center gap-2 rounded-2xl border border-line bg-bg-raised px-5 py-4" data-reveal>
            <span class="mono-label mr-2">Built for</span>
            @foreach ($personas as $persona)
                <span class="badge">{{ $persona }}</span>
            @endforeach
        </div>
    </div>
</section>
