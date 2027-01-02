{{-- Floating chat with Sandra, the customer service assistant. Included by the public layout on the pages listed there. --}}
@php($sandraLogo = asset('assets/images/sandra-logo.webp'))
<div class="landing-chatbot" id="landing-chatbot">
    <div class="landing-chatbot-panel" aria-live="polite">
        <div class="landing-chatbot-head">
            <img src="{{ $sandraLogo }}" alt="" class="landing-chatbot-head-avatar" width="56" height="56">
            <div class="landing-chatbot-head-info">
                <strong>Sandra</strong>
                <div class="landing-chatbot-head-role">Customer Service Assistant</div>
                <div class="landing-chatbot-head-status">
                    <span class="landing-chatbot-head-dot"></span>
                    <span>Active now</span>
                </div>
            </div>
            <button type="button" class="landing-chatbot-close" id="landing-chatbot-close" aria-label="Close chat">&times;</button>
        </div>
        <div class="landing-chatbot-messages" id="landing-chatbot-messages">
            <div class="landing-chatbot-msg bot">Hi, I'm Sandra! How can I help you today?</div>
        </div>
        <div class="landing-chatbot-hints">
            <button type="button" class="landing-chatbot-hint" data-hint="What are your contact details?">Contact info</button>
            <button type="button" class="landing-chatbot-hint" data-hint="How do I make an appointment?">Appointment</button>
        </div>
        <div class="landing-chatbot-messenger-btn-container">
            <a href="{{ readConfig('messenger_link') }}" target="_blank" rel="noopener noreferrer" class="landing-chatbot-messenger-btn">
                @include('frontend.home.components.messenger-icon', ['size' => 18]) Message us on Messenger
            </a>
        </div>
        <form class="landing-chatbot-form" id="landing-chatbot-form">
            <label for="landing-chatbot-input" class="sr-only" style="position:absolute;left:-9999px;">Chat message</label>
            <input
                type="text"
                id="landing-chatbot-input"
                class="landing-chatbot-input"
                placeholder="Type a message..."
                autocomplete="off"
            >
            <!-- Messenger send icon -->
            <button type="submit" class="landing-chatbot-send" aria-label="Send">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 2L11 13" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M22 2L15 22L11 13L2 9L22 2Z" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </form>
    </div>
    <button type="button" class="landing-chatbot-toggle" id="landing-chatbot-toggle" aria-label="Chat with Sandra" aria-expanded="false">
        <img src="{{ $sandraLogo }}" alt="" width="76" height="76">
    </button>
</div>

@include('frontend.home.components.chat-send')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var root = document.getElementById('landing-chatbot');
        if (!root) return;

        var toggle = document.getElementById('landing-chatbot-toggle');
        var form = document.getElementById('landing-chatbot-form');
        var input = document.getElementById('landing-chatbot-input');
        var messages = document.getElementById('landing-chatbot-messages');
        var hints = root.querySelectorAll('.landing-chatbot-hint');

        // Keep the conversation while the visitor moves between pages; it is cleared when the tab is closed
        var storageKey = 'sandra-chat';
        var history = [];

        function remember(role, text) {
            history.push({ role: role, text: text });
            history = history.slice(-40);
            try { sessionStorage.setItem(storageKey, JSON.stringify(history)); } catch (error) { /* storage is blocked */ }
        }

        function appendMessage(role, text) {
            var node = document.createElement('div');
            node.className = 'landing-chatbot-msg ' + role;
            node.textContent = text;
            messages.appendChild(node);
            messages.scrollTop = messages.scrollHeight;
            return node;
        }

        function addMessage(role, text) {
            appendMessage(role, text);
            remember(role, text);
        }

        try {
            (JSON.parse(sessionStorage.getItem(storageKey)) || []).forEach(function (item) {
                appendMessage(item.role === 'user' ? 'user' : 'bot', item.text);
                history.push(item);
            });
        } catch (error) { /* storage is blocked or unreadable: start a new chat */ }

        function buildReply(userText) {
            var q = userText.toLowerCase();
            
            if (q.includes('message') || q.includes('chat')) {
                return 'Feel free to message us on Messenger anytime. We are here to help! Click the button to continue on Messenger.';
            }
            if (q.includes('contact') || q.includes('phone') || q.includes('email')) {
                return 'You can reach us at +63 (075) 529-2295. Check our contact page for more details.';
            }
            if (q.includes('appoint') || q.includes('book')) {
                return 'To book an appointment, click the Appointment button in the top menu or call us at +63 (075) 529-2295.';
            }
            if (/hour|open|schedule|what time|oras|bukas/.test(q)) {
                // Answer only for the department that was asked about
                var hours = {{ Js::from(explode(' | ', readConfig('working_hour'))) }};
                var department = [
                    [/\blab|x-?ray/, 'Laboratory'],
                    [/pharmac|botika|medicine|gamot/, 'Pharmacy'],
                    [/check-?\s?up|consult|doctor|doktor/, 'Check-up'],
                    [/emergency|\ber\b/, 'Emergency']
                ].find(function (item) { return item[0].test(q); });
                var line = department && hours.find(function (text) { return text.indexOf(department[1]) === 0; });
                return line || 'Which one po: emergency, pharmacy, check-up, laboratory or x-ray?';
            }
            return null;
        }

        function setOpen(open) {
            root.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) {
                messages.scrollTop = messages.scrollHeight;
                input.focus();
            }
        }

        toggle.addEventListener('click', function () {
            setOpen(!root.classList.contains('is-open'));
        });

        document.getElementById('landing-chatbot-close').addEventListener('click', function () {
            setOpen(false);
            toggle.focus();
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            var text = input.value.trim();
            if (!text) return;

            addMessage('user', text);
            input.value = '';

            // The AI assistant in n8n answers; if it is unreachable, fall back to the built-in answers
            var typing = appendMessage('bot', 'Typing…');
            window.sendChatMessage(text).catch(function (error) {
                console.error(error);
                return buildReply(text)
                    || 'Sorry, I cannot answer right now. Please message us on Messenger or call +63 (075) 529-2295.';
            }).then(function (reply) {
                typing.remove();
                addMessage('bot', reply);
            });
        });

        hints.forEach(function (hint) {
            hint.addEventListener('click', function () {
                var question = hint.getAttribute('data-hint') || '';
                addMessage('user', question);
                addMessage('bot', buildReply(question));
            });
        });
    });
</script>

<style>
    /* Round Sandra logo that opens the chat */
    .landing-chatbot-toggle {
        display: block;
        width: 76px;
        height: 76px;
        padding: 0;
        border: 0;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 4px 16px rgba(13, 39, 74, 0.35);
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .landing-chatbot-toggle img {
        display: block;
        width: 100%;
        height: 100%;
    }

    .landing-chatbot-toggle:hover {
        transform: scale(1.08);
        box-shadow: 0 6px 20px rgba(13, 39, 74, 0.45);
    }

    .landing-chatbot-panel {
        position: absolute;
        right: 0;
        bottom: 88px;
        width: min(360px, calc(100vw - 32px));
        /* Never taller than the visible screen: dvh leaves out the phone's address bar, vh does not */
        max-height: calc(100vh - 120px);
        max-height: calc(100dvh - 120px);
        display: flex;
        flex-direction: column;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18), 0 1px 4px rgba(0,0,0,0.08);
        overflow: hidden;
        opacity: 0;
        transform: translateY(12px) scale(0.97);
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.22s ease, transform 0.22s ease, visibility 0.22s;
    }

    .landing-chatbot.is-open .landing-chatbot-panel {
        opacity: 1;
        transform: translateY(0) scale(1);
        visibility: visible;
        pointer-events: auto;
    }

    /* Messenger-style header */
    .landing-chatbot-head {
        padding: 14px 16px;
        background: linear-gradient(135deg, #0084FF 0%, #0062CC 100%);
        color: #fff;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .landing-chatbot-head-avatar {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #fff;
        flex-shrink: 0;
    }

    .landing-chatbot-head-info {
        flex: 1;
        min-width: 0;
    }

    .landing-chatbot-head strong {
        display: block;
        font-size: 1.0625rem;
        font-weight: 700;
        letter-spacing: 0.01em;
    }

    .landing-chatbot-head-role {
        font-size: 0.875rem;
        line-height: 1.3;
    }

    .landing-chatbot-close {
        align-self: flex-start;
        width: 36px;
        height: 36px;
        margin: -4px -6px 0 0;
        padding: 0;
        border: 0;
        border-radius: 50%;
        background: transparent;
        color: #fff;
        font-size: 26px;
        line-height: 1;
        cursor: pointer;
    }

    .landing-chatbot-close:hover { background: rgba(255, 255, 255, 0.2); }

    .landing-chatbot-head-status {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.875rem;
        opacity: 0.92;
        margin-top: 2px;
    }

    .landing-chatbot-head-dot {
        width: 8px;
        height: 8px;
        background: #44D362;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* Message list */
    .landing-chatbot-messages {
        flex: 0 1 340px;
        min-height: 0;
        overflow-y: auto;
        background: #fff;
        padding: 14px 12px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .landing-chatbot-messages::-webkit-scrollbar { width: 4px; }
    .landing-chatbot-messages::-webkit-scrollbar-thumb { background: #ddd; border-radius: 2px; }

    .landing-chatbot-msg {
        max-width: 85%;
        padding: 10px 14px;
        border-radius: 20px;
        line-height: 1.5;
        font-size: 1rem;
        word-break: break-word;
        white-space: pre-line;
    }

    /* Bot bubble — grey like Messenger */
    .landing-chatbot-msg.bot {
        background: #F0F0F0;
        color: #1C1E21;
        border-bottom-left-radius: 4px;
        align-self: flex-start;
    }

    /* User bubble — Messenger blue */
    .landing-chatbot-msg.user {
        background: #0084FF;
        color: #fff;
        border-bottom-right-radius: 4px;
        align-self: flex-end;
    }

    /* Quick-reply chips */
    .landing-chatbot-hints {
        padding: 8px 12px 10px;
        background: #fff;
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        border-top: 1px solid #F0F2F5;
    }

    .landing-chatbot-hint {
        border: 1.5px solid #0084FF;
        background: #fff;
        color: #0084FF;
        border-radius: 999px;
        padding: 5px 13px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s, color 0.15s;
    }

    .landing-chatbot-hint:hover {
        background: #0084FF;
        color: #fff;
    }

    /* Messenger button container and link */
    .landing-chatbot-messenger-btn-container {
        padding: 10px 12px;
        background: #f0f2f5;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: center;
    }

    .landing-chatbot-messenger-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #0084FF 0%, #0084FF 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.875rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 2px 8px rgba(0, 132, 255, 0.3);
    }

    .landing-chatbot-messenger-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 132, 255, 0.4);
        color: white;
    }

    .landing-chatbot-messenger-btn i {
        font-size: 1.1rem;
    }

    /* Input row */
    .landing-chatbot-form {
        padding: 10px 12px;
        background: #fff;
        border-top: 1px solid #F0F2F5;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .landing-chatbot-input {
        flex: 1;
        min-width: 0;
        border: 1.5px solid #E4E6EB;
        border-radius: 999px;
        padding: 9px 16px;
        font-size: 1rem;
        color: #1C1E21;
        background: #F0F2F5;
        outline: none;
        transition: border-color 0.15s, background 0.15s;
    }

    .landing-chatbot-input:focus {
        border-color: #0084FF;
        background: #fff;
    }

    .landing-chatbot-input::placeholder { color: #65676B; }

    /* Round blue send button */
    .landing-chatbot-send {
        border: 0;
        border-radius: 50%;
        width: 38px;
        height: 38px;
        background: #0084FF;
        color: #fff;
        display: grid;
        place-items: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.15s;
        padding: 0;
    }

    .landing-chatbot-send:hover { background: #006FD6; }

    .landing-chatbot {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 9999;
    }

    /* Keep the footer's back-to-top arrow clear of the chat button */
    .sdcgh-footer .angle-up-btn { bottom: 108px; }

    .landing-chatbot-panel > :not(.landing-chatbot-messages) {
        flex-shrink: 0;
    }

    .landing-chatbot-msg {
        flex-shrink: 0;
    }

    /* Keyboard open: keep the room for the conversation */
    @media (max-height: 460px) {
        .landing-chatbot-messenger-btn-container,
        .landing-chatbot-hints {
            display: none;
        }
    }

    @media (max-width: 767px) {
        .landing-chatbot {
            right: 12px;
            bottom: 12px;
        }

        .landing-chatbot-panel {
            width: min(320px, calc(100vw - 24px));
        }
    }
</style>
