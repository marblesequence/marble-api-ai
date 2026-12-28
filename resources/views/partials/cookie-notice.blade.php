<div id="msCookieNotice"
     class="fixed bottom-5 left-5 z-40 hidden w-[calc(100vw-2.5rem)] max-w-md rounded-2xl border border-line-strong bg-surface p-5 shadow-2xl"
     role="dialog"
     aria-label="Cookie preferences"
     aria-modal="false">
    <div class="flex items-start justify-between gap-3">
        <div>
            <h2 class="text-[0.95rem] font-semibold text-text">Cookie Notice</h2>
            <p class="mt-1.5 text-[0.81rem] leading-relaxed text-muted">
                We use essential cookies to keep sessions, CSRF security, and login authentication working. Optional cookies help remember your theme and improve platform analytics. Read our
                <a href="{{ route('privacy') }}" class="text-accent-ink underline">Privacy Policy</a>.
            </p>
        </div>
        <button type="button" class="btn btn-ghost btn-sm btn-icon -mr-1 -mt-1 flex-none" data-cookie-dismiss aria-label="Close cookie notice">
            <x-icon name="close" class="h-4 w-4"/>
        </button>
    </div>

    <div id="msCookieDetails" class="mt-4 hidden space-y-2.5 rounded-xl border border-line bg-bg-raised p-3 text-[0.8rem]">
        <label class="flex items-center justify-between gap-3">
            <span>
                <strong class="block text-text font-medium">Essential Cookies</strong>
                <span class="text-muted text-[0.74rem]">Security, sessions, and CSRF protection</span>
            </span>
            <input type="checkbox" checked disabled class="h-4 w-4 accent-[var(--accent)]">
        </label>
        <label class="flex items-center justify-between gap-3 cursor-pointer">
            <span>
                <strong class="block text-text font-medium">Preferences</strong>
                <span class="text-muted text-[0.74rem]">Theme mode and display settings</span>
            </span>
            <input id="cookiePrefPreferences" type="checkbox" checked class="h-4 w-4 accent-[var(--accent)]">
        </label>
        <label class="flex items-center justify-between gap-3 cursor-pointer">
            <span>
                <strong class="block text-text font-medium">Analytics</strong>
                <span class="text-muted text-[0.74rem]">Aggregated page usage insights</span>
            </span>
            <input id="cookiePrefAnalytics" type="checkbox" class="h-4 w-4 accent-[var(--accent)]">
        </label>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-2">
        <button type="button" class="btn btn-primary btn-sm flex-1" data-cookie-accept-all>Accept All</button>
        <button type="button" class="btn btn-secondary btn-sm flex-1" data-cookie-essential>Essential Only</button>
        <button type="button" class="btn btn-ghost btn-sm" data-cookie-customize>Customize</button>
        <button type="button" class="btn btn-primary btn-sm hidden w-full" data-cookie-save>Save Preferences</button>
    </div>
</div>
