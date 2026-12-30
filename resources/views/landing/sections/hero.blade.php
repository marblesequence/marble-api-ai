<section class="relative overflow-hidden pt-14 pb-20 lg:pt-20 lg:pb-28" aria-labelledby="hero-title">
    <div class="pointer-events-none absolute inset-0 grid-bg mask-fade-radial" aria-hidden="true"></div>

    <div class="container-oz relative">
        <div class="mx-auto max-w-4xl text-center">
            <h1 id="hero-title" class="h-display text-text">
                One Place to Keep Everything Connected
            </h1>

            <p class="lead mx-auto max-w-3xl">
                Marble X.1 is a centralized AI Model API management dashboard that lets engineering teams register, configure, secure, and audit their own externally hosted or third-party AI model endpoints. MarbleSequence does not host or execute the underlying AI models.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
                    Contact Sales
                    <x-icon name="arrow-right" class="icon icon-shift"/>
                </a>
                <a href="{{ route('product') }}" class="btn btn-secondary btn-lg">
                    Explore Marble X.1
                </a>
            </div>
        </div>

        <!-- Interactive dual-pane API Request Format Preview -->
        <div class="mt-14 lg:mt-16" data-ms-sim>
            <div class="card overflow-hidden p-0">
                <div class="flex flex-wrap items-center gap-3 border-b border-line bg-surface-2 px-4 py-3">
                    <span class="badge font-mono text-[0.68rem]">POST</span>
                    <p class="font-mono text-[0.75rem] text-muted">
                        <span class="text-text">your-endpoint.example.com</span><span class="text-accent-ink" data-sim-endpoint-name>/v1/chat/completions</span>
                    </p>
                    <p class="ml-auto hidden font-mono text-[0.72rem] text-faint sm:block">
                        Example request payload
                    </p>
                </div>

                <div class="grid lg:grid-cols-2">
                    <!-- Left: Request Builder -->
                    <div class="flex min-w-0 flex-col border-b border-line lg:border-r lg:border-b-0" data-tabs>
                        <div class="flex flex-wrap items-center gap-2 border-b border-line px-4 py-3">
                            <span class="mono-label mr-1">Model</span>
                            <div class="no-scrollbar flex gap-1.5 overflow-x-auto" role="group" aria-label="Select model">
                                <button type="button" class="chip-btn h-8 flex-none font-mono text-[0.73rem]" data-sim-model="meta-llama/llama-3.3-70b-instruct" aria-pressed="true">llama-3.3-70b</button>
                                <button type="button" class="chip-btn h-8 flex-none font-mono text-[0.73rem]" data-sim-model="mistralai/codestral-22b" aria-pressed="false">codestral-22b</button>
                                <button type="button" class="chip-btn h-8 flex-none font-mono text-[0.73rem]" data-sim-model="deepseek-ai/deepseek-coder-33b" aria-pressed="false">deepseek-coder-33b</button>
                            </div>
                        </div>

                        <div class="flex items-center border-b border-line px-3">
                            <div class="no-scrollbar flex items-center gap-1 overflow-x-auto" role="tablist" aria-label="Request snippet language">
                                <button type="button" role="tab" id="st-curl" aria-controls="sp-curl" aria-selected="true" class="code-tab">cURL</button>
                                <button type="button" role="tab" id="st-go" aria-controls="sp-go" aria-selected="false" tabindex="-1" class="code-tab">Go</button>
                                <button type="button" role="tab" id="st-py" aria-controls="sp-py" aria-selected="false" tabindex="-1" class="code-tab">Python</button>
                                <button type="button" role="tab" id="st-js" aria-controls="sp-js" aria-selected="false" tabindex="-1" class="code-tab">JavaScript</button>
                            </div>
                            <button type="button" class="btn btn-ghost btn-sm ml-auto h-7 gap-1.5 px-2 text-[0.72rem]" data-copy-active data-copy-target="#sp-curl" aria-label="Copy code snippet">
                                <x-icon name="copy" class="h-3.5 w-3.5"/>
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>

                        <div class="min-h-[16.5rem] flex-1 p-5">
                            <pre id="sp-curl" role="tabpanel" aria-labelledby="st-curl" class="code" tabindex="0"><code><span class="tok-f">curl</span> https://your-endpoint.example.com<span data-sim-endpoint-name>/v1/chat/completions</span> \
  -H <span class="tok-s">"Authorization: Bearer $API_KEY"</span> \
  -H <span class="tok-s">"Content-Type: application/json"</span> \
  -d <span class="tok-s">'{
    "model": "<span data-sim-model-name>meta-llama/llama-3.3-70b-instruct</span>",
    "temperature": 0.2,
    "max_tokens": 512,
    "messages": [
      { "role": "user", "content": "Summarize endpoint configuration" }
    ]
  }'</span></code></pre>

                            <pre id="sp-go" role="tabpanel" aria-labelledby="st-go" class="code" tabindex="0" hidden><code><span class="tok-k">package</span> main

<span class="tok-k">import</span> (<span class="tok-s">"bytes"</span>; <span class="tok-s">"net/http"</span>; <span class="tok-s">"os"</span>)

payload := []<span class="tok-k">byte</span>(<span class="tok-s">`{"model":"<span data-sim-model-name>meta-llama/llama-3.3-70b-instruct</span>","temperature":0.2}`</span>)
req, _ := http.<span class="tok-f">NewRequest</span>(<span class="tok-s">"POST"</span>, <span class="tok-s">"https://your-endpoint.example.com<span data-sim-endpoint-name>/v1/chat/completions</span>"</span>, bytes.<span class="tok-f">NewBuffer</span>(payload))
req.Header.<span class="tok-f">Set</span>(<span class="tok-s">"Authorization"</span>, <span class="tok-s">"Bearer "</span>+os.<span class="tok-f">Getenv</span>(<span class="tok-s">"API_KEY"</span>))
resp, _ := http.DefaultClient.<span class="tok-f">Do</span>(req)</code></pre>

                            <pre id="sp-py" role="tabpanel" aria-labelledby="st-py" class="code" tabindex="0" hidden><code><span class="tok-k">import</span> requests, os

res = requests.<span class="tok-f">post</span>(
    <span class="tok-s">"https://your-endpoint.example.com<span data-sim-endpoint-name>/v1/chat/completions</span>"</span>,
    headers={<span class="tok-s">"Authorization"</span>: <span class="tok-s">f"Bearer {os.environ['API_KEY']}"</span>},
    json={
        <span class="tok-s">"model"</span>: <span class="tok-s">"<span data-sim-model-name>meta-llama/llama-3.3-70b-instruct</span>"</span>,
        <span class="tok-s">"temperature"</span>: <span class="tok-n">0.2</span>,
        <span class="tok-s">"max_tokens"</span>: <span class="tok-n">512</span>,
    },
)</code></pre>

                            <pre id="sp-js" role="tabpanel" aria-labelledby="st-js" class="code" tabindex="0" hidden><code><span class="tok-k">const</span> res = <span class="tok-k">await</span> <span class="tok-f">fetch</span>(
  <span class="tok-s">"https://your-endpoint.example.com<span data-sim-endpoint-name>/v1/chat/completions</span>"</span>,
  {
    method: <span class="tok-s">"POST"</span>,
    headers: {
      Authorization: <span class="tok-s">`Bearer ${process.env.API_KEY}`</span>,
      <span class="tok-s">"Content-Type"</span>: <span class="tok-s">"application/json"</span>,
    },
    body: JSON.<span class="tok-f">stringify</span>({ model: <span class="tok-s">"<span data-sim-model-name>meta-llama/llama-3.3-70b-instruct</span>"</span> }),
  }
);</code></pre>
                        </div>

                        <div class="flex items-center justify-between gap-3 border-t border-line bg-surface-2 px-4 py-3">
                            <p class="hidden font-mono text-[0.72rem] text-faint sm:flex items-center gap-1.5">
                                <span class="kbd">Ctrl</span> + <span class="kbd">Enter</span> to preview record
                            </p>
                            <button type="button" class="btn btn-primary btn-sm ml-auto" data-sim-send>
                                <x-icon name="send" class="h-3.5 w-3.5"/>
                                Preview log record
                            </button>
                        </div>
                    </div>

                    <!-- Right: Illustrative Request Record -->
                    <div class="flex min-w-0 flex-col bg-bg-raised/40">
                        <div class="flex items-center justify-between border-b border-line px-5 py-3">
                            <p class="mono-label">Illustrative Request Log Record</p>
                            <p class="font-mono text-[0.72rem]" data-sim-code aria-live="polite"><span class="text-ok">Schema Preview</span></p>
                        </div>
                        <pre class="no-scrollbar code h-[16.5rem] flex-1 overflow-y-auto px-5 py-4 whitespace-pre-wrap" data-sim-out role="log" aria-label="Illustrative request record schema" tabindex="0"></pre>
                        <dl class="grid grid-cols-2 gap-px border-t border-line bg-line sm:grid-cols-4">
                            <div class="bg-surface px-4 py-3">
                                <dt class="mono-label text-[0.64rem]">Format</dt>
                                <dd class="mt-0.5 font-mono text-[0.95rem] font-medium text-text" data-sim-stat="format">JSON</dd>
                            </div>
                            <div class="bg-surface px-4 py-3">
                                <dt class="mono-label text-[0.64rem]">Auth</dt>
                                <dd class="mt-0.5 font-mono text-[0.95rem] font-medium text-text" data-sim-stat="auth">Bearer Key</dd>
                            </div>
                            <div class="bg-surface px-4 py-3">
                                <dt class="mono-label text-[0.64rem]">Provider</dt>
                                <dd class="mt-0.5 font-mono text-[0.95rem] font-medium text-text" data-sim-stat="provider">Meta</dd>
                            </div>
                            <div class="bg-surface px-4 py-3">
                                <dt class="mono-label text-[0.64rem]">Hosting</dt>
                                <dd class="mt-0.5 font-mono text-[0.95rem] font-medium text-ok" data-sim-stat="hosting">External API</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
