<div id="msChatbot" class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3" data-chatbot>
    <!-- Chat Window -->
    <div id="msChatbotPanel"
         class="hidden w-[calc(100vw-2.5rem)] max-w-sm overflow-hidden rounded-2xl border border-line-strong bg-surface shadow-2xl"
         role="dialog"
         aria-label="MarbleSequence Assistant"
         aria-modal="false">
        <div class="flex items-center justify-between gap-3 border-b border-line bg-bg-raised px-4 py-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="grid h-8 w-8 flex-none place-items-center rounded-lg border border-line bg-[#0e1216] p-1">
                    <img src="{{ asset('favicon.png') }}" alt="MarbleSequence" class="h-full w-full object-contain">
                </span>
                <div class="min-w-0">
                    <p class="truncate text-[0.86rem] font-semibold text-text">MarbleSequence Assistant</p>
                    <p class="truncate text-[0.72rem] text-ok">Instant guidance</p>
                </div>
            </div>
            <button type="button"
                    class="btn btn-ghost btn-sm btn-icon"
                    data-chatbot-close
                    aria-label="Close assistant">
                <x-icon name="close" class="h-4 w-4"/>
            </button>
        </div>

        <div id="msChatbotMessages" class="no-scrollbar max-h-80 min-h-[14rem] space-y-3 overflow-y-auto p-4 text-[0.84rem]" aria-live="polite">
            <div class="rounded-xl rounded-tl-sm border border-line bg-bg-raised px-3.5 py-2.5 text-text leading-relaxed">
                Hello! I can help you explore MarbleSequence modules, pricing plans, API security, and office contacts. Choose a topic below or ask a question.
            </div>
        </div>

        <div class="flex flex-wrap gap-1.5 border-t border-line bg-bg-raised/60 px-3 py-2.5" aria-label="Quick prompts">
            <button type="button" class="chip-btn h-7 !px-2.5 !text-[0.72rem]" data-chat-prompt="Product Overview">Product Overview</button>
            <button type="button" class="chip-btn h-7 !px-2.5 !text-[0.72rem]" data-chat-prompt="Pricing & Plans">Pricing &amp; Plans</button>
            <button type="button" class="chip-btn h-7 !px-2.5 !text-[0.72rem]" data-chat-prompt="API & Security">API &amp; Security</button>
            <button type="button" class="chip-btn h-7 !px-2.5 !text-[0.72rem]" data-chat-prompt="Global Offices">Global Offices</button>
            <button type="button" class="chip-btn h-7 !px-2.5 !text-[0.72rem]" data-chat-prompt="Contact Sales">Contact Sales</button>
        </div>

        <form id="msChatbotForm" class="flex items-center gap-2 border-t border-line bg-surface p-3" novalidate>
            <label for="msChatbotInput" class="sr-only">Ask a question</label>
            <input id="msChatbotInput"
                   type="text"
                   class="input !py-2 !text-[0.83rem]"
                   placeholder="Ask about MarbleSequence..."
                   autocomplete="off">
            <button type="submit" class="btn btn-primary btn-sm btn-icon flex-none" aria-label="Send message">
                <x-icon name="send" class="h-4 w-4"/>
            </button>
        </form>
    </div>

    <!-- Floating Toggle Button -->
    <button type="button"
            id="msChatbotToggle"
            class="btn btn-primary h-12 rounded-full px-4 shadow-xl"
            aria-controls="msChatbotPanel"
            aria-expanded="false"
            aria-label="Open MarbleSequence Assistant">
        <x-icon name="chat" class="h-5 w-5"/>
        <span class="hidden sm:inline text-[0.86rem]">Ask Assistant</span>
    </button>
</div>
