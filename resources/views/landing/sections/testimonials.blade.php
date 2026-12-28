<section id="testimonials" class="section divider-x bg-bg-raised" aria-labelledby="testimonials-title">
    <div class="container-oz">
        <div class="section-head" data-reveal>
            <h2 id="testimonials-title" class="h-section text-text">
                Experiences from Our Users
            </h2>
            <p class="lead">
                Hear how teams use MarbleSequence to organise AI models, manage API connections, and track service activity in one place.
            </p>
        </div>

        <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($testimonials as $item)
                <article class="card card-pad flex flex-col justify-between" data-reveal>
                    <blockquote class="text-[0.94rem] leading-relaxed text-text">
                        &ldquo;{{ $item['quote'] }}&rdquo;
                    </blockquote>
                    <div class="mt-6 border-t border-line pt-4">
                        <p class="text-[0.92rem] font-semibold text-text">{{ $item['name'] }}</p>
                        <p class="mt-0.5 font-mono text-[0.74rem] text-muted">{{ $item['role'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
