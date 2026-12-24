@props(['size' => 'normal', 'theme' => 'auto'])

@if (config('services.turnstile.enabled'))
    <div {{ $attributes->merge(['class' => 'cf-turnstile-wrap']) }}>
        <div class="cf-turnstile"
             data-sitekey="{{ config('services.turnstile.site_key') }}"
             data-theme="{{ $theme }}"
             data-size="{{ $size }}"></div>
        @error('cf-turnstile-response')
            <p class="mt-1.5 text-[0.8rem] text-err" role="alert">{{ $message }}</p>
        @enderror
    </div>
@endif
