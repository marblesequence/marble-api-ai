<section class="border-y border-line bg-bg-raised" aria-label="Platform key metrics">
    <dl class="container-oz grid grid-cols-2 divide-line lg:grid-cols-4 lg:divide-x">
        @foreach ($metrics as $metric)
            <div class="py-8 lg:px-8 lg:first:pl-0">
                <dt class="text-[0.84rem] text-muted">{{ $metric['label'] }}</dt>
                <dd class="stat-num mt-2.5 text-text">
                    <span data-count="{{ $metric['value'] }}">{{ $metric['value'] }}</span>@if($metric['suffix'])<span class="text-accent-ink">{{ $metric['suffix'] }}</span>@endif
                </dd>
            </div>
        @endforeach
    </dl>
</section>
