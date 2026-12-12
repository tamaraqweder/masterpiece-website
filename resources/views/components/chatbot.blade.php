<div id="cmj-chatbot"
     data-url="{{ route('chatbot.chat') }}"
     data-token="{{ csrf_token() }}">

    <button id="cmj-chat-toggle"
            type="button"
            aria-label="Open chatbot"
            aria-expanded="false">
        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="1.8">
            <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5H4l2-5a8.5 8.5 0 1 1 15-3.5Z"/>
            <path d="M8 11h.01M12 11h.01M16 11h.01"
                  stroke-width="3" stroke-linecap="round"/>
        </svg>
    </button>

    <section id="cmj-chat-panel" hidden>

        <header class="cmj-chat-header">

            <div class="cmj-chat-avatar">AI</div>

            <div class="cmj-chat-heading">
                <strong>CMJ Q Assistant</strong>
                <small id="cmj-chat-subtitle">
                    Your museum AI guide
                </small>
            </div>

            <button id="cmj-chat-close"
                    type="button"
                    aria-label="Close chatbot">
                &times;
            </button>

        </header>

        <div id="cmj-chat-messages"
             role="log"
             aria-live="polite">

            <div class="cmj-chat-message assistant"
                 id="cmj-chat-welcome">
            </div>

        </div>

        <div id="cmj-chat-suggestions">

            <small id="cmj-chat-suggestions-title">
                Suggested questions
            </small>

            <button type="button" data-question="tickets"></button>
            <button type="button" data-question="hours"></button>
            <button type="button" data-question="slots"></button>
            <button type="button" data-question="exhibitions"></button>

        </div>

        <form id="cmj-chat-form">

            <input id="cmj-chat-input"
                   type="text"
                   maxlength="1000"
                   aria-label="Message"
                   autocomplete="off"
                   placeholder="Ask me anything...">

            <button id="cmj-chat-send"
                    type="submit"
                    aria-label="Send message">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <path d="m22 2-7 20-4-9-9-4 20-7Z"/>
                    <path d="M22 2 11 13"/>
                </svg>

            </button>

        </form>

        <div class="cmj-chat-footer">
            Powered by AI &middot; CMJ Q
        </div>

    </section>

</div>