<section class="relative overflow-hidden pt-14 pb-20 lg:pt-20 lg:pb-28" aria-labelledby="hero-title">
    <div class="pointer-events-none absolute inset-0 grid-bg mask-fade-radial" aria-hidden="true"></div>

    <div class="container-oz relative">
        <div class="mx-auto max-w-4xl text-center">
            <h1 id="hero-title" class="h-display text-text">
                Manage AI models, API endpoints, and inference usage in one place.
            </h1>

            <p class="lead mx-auto max-w-2xl">
                MarbleSequence unifies model registries, API endpoint configurations, credential ownership, request history, and usage analytics in one Laravel &amp; SQL platform — built on a five-layer NVIDIA serving architecture.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
                    Contact Sales
                    <x-icon name="arrow-right" class="icon icon-shift"/>
                </a>
                <a href="{{ route('login') }}" class="btn btn-secondary btn-lg">
                    Open Console
                </a>
            </div>
        </div>

        <!-- Interactive dual-pane Gateway Request Simulator (Ozmio LLM API pattern) -->
        <div class="mt-14 lg:mt-16" data-ms-sim>
            <div class="card overflow-hidden p-0">
                <div class="flex flex-wrap items-center gap-3 border-b border-line bg-surface-2 px-4 py-3">
                    <span class="badge font-mono text-[0.68rem]">POST</span>
                    <p class="font-mono text-[0.75rem] text-muted">
                        <span class="text-text">api.marblesequence.com</span><span class="text-accent-ink" data-sim-endpoint-name>/v1/chat/completions</span>
                    </p>
                    <p class="ml-auto hidden font-mono text-[0.72rem] text-faint sm:block">
                        Gateway API console
                    </p>
                </div>

                <div class="grid lg:grid-cols-2">
                    <!-- Left: Request Builder -->
                    <div class="flex min-w-0 flex-col border-b border-line lg:border-r lg:border-b-0" data-tabs>
                        <div class="flex flex-wrap items-center gap-2 border-b border-line px-4 py-3">
                            <span class="mono-label mr-1">Model</span>
                            <div class="no-scrollbar flex gap-1.5 overflow-x-auto" role="group" aria-label="Select model">
                                <button type="button" class="chip-btn h-8 flex-none font-mono text-[0.73rem]" data-sim-model="ms-llama-3.3-70b-v2" aria-pressed="true">llama-3.3-70b</button>
                                <button type="button" class="chip-btn h-8 flex-none font-mono text-[0.73rem]" data-sim-model="ms-nemotron-49b-v1" aria-pressed="false">nemotron-49b</button>
                                <button type="button" class="chip-btn h-8 flex-none font-mono text-[0.73rem]" data-sim-model="ms-mistral-codestral-22b" aria-pressed="false">codestral-22b</button>
                            </div>
                        </div>

                        <div class="flex items-center border-b border-line px-3">
                            <div class="no-scrollbar flex items-center gap-1 overflow-x-auto" role="tablist" aria-label="Request snippet language">
                                <button type="button" role="tab" id="st-curl" aria-controls="sp-curl" aria-selected="true" class="code-tab">cURL</button>
                                <button type="button" role="tab" id="st-php" aria-controls="sp-php" aria-selected="false" tabindex="-1" class="code-tab">PHP / Laravel</button>
                                <button type="button" role="tab" id="st-py" aria-controls="sp-py" aria-selected="false" tabindex="-1" class="code-tab">Python</button>
                                <button type="button" role="tab" id="st-js" aria-controls="sp-js" aria-selected="false" tabindex="-1" class="code-tab">JavaScript</button>
                            </div>
                            <button type="button" class="btn btn-ghost btn-sm ml-auto h-7 gap-1.5 px-2 text-[0.72rem]" data-copy-active data-copy-target="#sp-curl" aria-label="Copy code snippet">
                                <x-icon name="copy" class="h-3.5 w-3.5"/>
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>

                        <div class="min-h-[16.5rem] flex-1 p-5">
                            <pre id="sp-curl" role="tabpanel" aria-labelledby="st-curl" class="code" tabindex="0"><code><span class="tok-f">curl</span> https://api.marblesequence.com<span data-sim-endpoint-name>/v1/chat/completions</span> \
  -H <span class="tok-s">"Authorization: Bearer $MS_API_KEY"</span> \
  -H <span class="tok-s">"Content-Type: application/json"</span> \
  -d <span class="tok-s">'{
    "model": "<span data-sim-model-name>ms-llama-3.3-70b-v2</span>",
    "temperature": 0.2,
    "max_tokens": 512,
    "messages": [
      { "role": "user", "content": "Summarize endpoint SLA" }
    ]
  }'</span></code></pre>

                            <pre id="sp-php" role="tabpanel" aria-labelledby="st-php" class="code" tabindex="0" hidden><code><span class="tok-k">use</span> Illuminate\Support\Facades\Http;

<span class="tok-c">// Calls the configured MarbleSequence endpoint</span>
$response = Http::<span class="tok-f">withToken</span>(config(<span class="tok-s">'services.ms.key'</span>))
    -><span class="tok-f">post</span>(<span class="tok-s">'https://api.marblesequence.com<span data-sim-endpoint-name>/v1/chat/completions</span>'</span>, [
        <span class="tok-s">'model'</span>       => <span class="tok-s">'<span data-sim-model-name>ms-llama-3.3-70b-v2</span>'</span>,
        <span class="tok-s">'temperature'</span> => <span class="tok-n">0.2</span>,
        <span class="tok-s">'max_tokens'</span>  => <span class="tok-n">512</span>,
    ]);</code></pre>

                            <pre id="sp-py" role="tabpanel" aria-labelledby="st-py" class="code" tabindex="0" hidden><code><span class="tok-k">import</span> requests, os

res = requests.<span class="tok-f">post</span>(
    <span class="tok-s">"https://api.marblesequence.com<span data-sim-endpoint-name>/v1/chat/completions</span>"</span>,
    headers={<span class="tok-s">"Authorization"</span>: <span class="tok-s">f"Bearer {os.environ['MS_API_KEY']}"</span>},
    json={
        <span class="tok-s">"model"</span>: <span class="tok-s">"<span data-sim-model-name>ms-llama-3.3-70b-v2</span>"</span>,
        <span class="tok-s">"temperature"</span>: <span class="tok-n">0.2</span>,
        <span class="tok-s">"max_tokens"</span>: <span class="tok-n">512</span>,
    },
)</code></pre>

                            <pre id="sp-js" role="tabpanel" aria-labelledby="st-js" class="code" tabindex="0" hidden><code><span class="tok-k">const</span> res = <span class="tok-k">await</span> <span class="tok-f">fetch</span>(
  <span class="tok-s">"https://api.marblesequence.com<span data-sim-endpoint-name>/v1/chat/completions</span>"</span>,
  {
    method: <span class="tok-s">"POST"</span>,
    headers: {
      Authorization: <span class="tok-s">`Bearer ${process.env.MS_API_KEY}`</span>,
      <span class="tok-s">"Content-Type"</span>: <span class="tok-s">"application/json"</span>,
    },
    body: JSON.<span class="tok-f">stringify</span>({ model: <span class="tok-s">"<span data-sim-model-name>ms-llama-3.3-70b-v2</span>"</span> }),
  }
);</code></pre>
                        </div>

                        <div class="flex items-center justify-between gap-3 border-t border-line bg-surface-2 px-4 py-3">
                            <p class="hidden font-mono text-[0.72rem] text-faint sm:flex items-center gap-1.5">
                                <span class="kbd">Ctrl</span> + <span class="kbd">Enter</span> to run
                            </p>
                            <button type="button" class="btn btn-primary btn-sm ml-auto" data-sim-send>
                                <x-icon name="send" class="h-3.5 w-3.5"/>
                                Run test request
                            </button>
                        </div>
                    </div>

                    <!-- Right: Gateway Response Record -->
                    <div class="flex min-w-0 flex-col bg-bg-raised/40">
                        <div class="flex items-center justify-between border-b border-line px-5 py-3">
                            <p class="mono-label">Inference Request Record</p>
                            <p class="font-mono text-[0.72rem]" data-sim-code aria-live="polite"><span class="text-ok">200 OK</span></p>
                        </div>
                        <pre class="no-scrollbar code h-[16.5rem] flex-1 overflow-y-auto px-5 py-4 whitespace-pre-wrap" data-sim-out role="log" aria-label="Gateway inference request record" tabindex="0"></pre>
                        <dl class="grid grid-cols-2 gap-px border-t border-line bg-line sm:grid-cols-4">
                            <div class="bg-surface px-4 py-3">
                                <dt class="mono-label text-[0.64rem]">Latency</dt>
                                <dd class="mt-0.5 font-mono text-[0.95rem] font-medium text-text tabular-nums" data-sim-stat="latency">138 ms</dd>
                            </div>
                            <div class="bg-surface px-4 py-3">
                                <dt class="mono-label text-[0.64rem]">Throughput</dt>
                                <dd class="mt-0.5 font-mono text-[0.95rem] font-medium text-text tabular-nums" data-sim-stat="tps">164 tok/s</dd>
                            </div>
                            <div class="bg-surface px-4 py-3">
                                <dt class="mono-label text-[0.64rem]">Version</dt>
                                <dd class="mt-0.5 font-mono text-[0.95rem] font-medium text-text tabular-nums" data-sim-stat="version">v2.4.1</dd>
                            </div>
                            <div class="bg-surface px-4 py-3">
                                <dt class="mono-label text-[0.64rem]">Endpoint</dt>
                                <dd class="mt-0.5 font-mono text-[0.95rem] font-medium text-ok" data-sim-stat="state">Active</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
