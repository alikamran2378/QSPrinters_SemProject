(function () {
    'use strict';
    if (document.getElementById('qs-chat-launcher')) return;

    // Chatbot ka main container.
    const root = document.createElement('div');
    root.id = 'qs-chatbot';

    // Step 2: Chatbot ka HTML create karna.
    root.innerHTML = `

        <button
            id="qs-chat-launcher"
            class="qs-chat-launcher"
            type="button"
            aria-label="Open QS Printers chat"
            aria-expanded="false"
        >
            <i class="bi bi-chat-dots-fill"></i>
        </button>


        <section
            id="qs-chat-panel"
            class="qs-chat-panel"
            aria-label="QS Printers customer support"
            aria-hidden="true"
        >

            <header class="qs-chat-header">

                <div class="qs-chat-brand">

                    <span class="qs-chat-avatar">
                        <i class="bi bi-printer-fill"></i>
                    </span>

                    <div>
                        <strong>QS Printers Assistant</strong>
                        <small>Customer support</small>
                    </div>

                </div>


                <div class="qs-chat-actions">

                    <button
                        type="button"
                        id="qs-chat-minimize"
                        aria-label="Minimize chat"
                    >
                        <i class="bi bi-dash-lg"></i>
                    </button>

                    <button
                        type="button"
                        id="qs-chat-close"
                        aria-label="Close chat"
                    >
                        <i class="bi bi-x-lg"></i>
                    </button>

                </div>

            </header>


            <div
                id="qs-chat-messages"
                class="qs-chat-messages"
                aria-live="polite"
            >

                <div class="qs-chat-message assistant">

                    Assalam-o-Alaikum! Welcome to QS Printers.
                    How can I help you with our products,
                    packaging or custom orders?

                </div>

            </div>


            <div id="qs-chat-typing" class="qs-chat-typing" hidden>

                <span></span>
                <span></span>
                <span></span>

                Assistant is typing…

            </div>


            <form id="qs-chat-form" class="qs-chat-form">

                <label
                    class="visually-hidden"
                    for="qs-chat-input"
                >
                    Your message
                </label>

                <input
                    id="qs-chat-input"
                    type="text"
                    maxlength="1200"
                    placeholder="Type your message…"
                    autocomplete="off"
                    required
                >

                <button
                    id="qs-chat-send"
                    type="submit"
                    aria-label="Send message"
                >
                    <i class="bi bi-send-fill"></i>
                </button>

            </form>


            <p class="qs-chat-footnote">

                Please don't share passwords or private account details.

            </p>

        </section>

    `;
    // Step 3: Chatbot ko webpage mein add karna.
    document.body.appendChild(root);

    // Step 4: HTML elements ko JavaScript variables mein lena.
    const launcher = root.querySelector('#qs-chat-launcher');
    const panel = root.querySelector('#qs-chat-panel');
    const form = root.querySelector('#qs-chat-form');
    const input = root.querySelector('#qs-chat-input');
    const messages = root.querySelector('#qs-chat-messages');
    const typing = root.querySelector('#qs-chat-typing');
    const send = root.querySelector('#qs-chat-send');

    //Chat history 
    const history = [];

    // Step 6: Chatbot open karna.
    function openChat() {

        panel.classList.add('is-open');
        panel.setAttribute('aria-hidden', 'false');
        launcher.setAttribute('aria-expanded', 'true');
        input.focus();
    }
    // Step 7: Chatbot close karna.
    function closeChat() {
        panel.classList.remove('is-open');
        panel.setAttribute('aria-hidden', 'true');
        launcher.setAttribute('aria-expanded', 'false');
    }
    // Step 8: Chat mein message add karna.
    function addMessage(text, role) {

        const node = document.createElement('div');
        node.className = 'qs-chat-message ' + role;
        node.textContent = text;
        messages.appendChild(node);
        messages.scrollTop = messages.scrollHeight;
    }

    // Step 9: Chatbot buttons ke click events.
    launcher.addEventListener('click', () => {
        panel.classList.contains('is-open') ? closeChat() : openChat();
    });


    root.querySelector('#qs-chat-close').addEventListener('click', closeChat);
    root.querySelector('#qs-chat-minimize').addEventListener('click', closeChat);

    // Step 10: User ka message submit karna.
    form.addEventListener('submit', async function (event) {

        event.preventDefault();
        const message = input.value.trim();
        if (!message || send.disabled) return;

        // User ka message show karna.
        addMessage(message, 'user');

        input.value = '';
        send.disabled = true;
        typing.hidden = false;

        try {
            // Backend API ka base URL lena.

            const base = (window.QS_API_BASE || '').replace(/\/$/, '');

            // Laravel chatbot API ko request bhejna.
            const response = await fetch(base + '/api/chatbot', {

                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                //JS kay object ko JSON mein convert
                body: JSON.stringify({

                    message,
                    history: history.slice(-10)
                })
            });

            // API response ko JSON mein convert karna.

            const data = await response.json().catch(() => ({}));


            // API response successful hai ya nahi check karna.

            if (!response.ok) {

                throw new Error(
                    data.message || 'The assistant is unavailable right now. Please try again.'
                );
            }

            // Assistant ka reply lena.

            const reply = String(data.reply || '').trim();

            if (!reply) {

                throw new Error(
                    'The assistant returned an empty response. Please try again.'
                );
            }

            // Assistant ka reply chat mein show karna.

            addMessage(reply, 'assistant');

            // User aur assistant ki conversation history save karna.
            history.push(
                { role: 'user', content: message },
                { role: 'assistant', content: reply }
            );

            // History mein sirf last 10 messages rakhna.
            if (history.length > 10) {
                history.splice(0, history.length - 10);

            }
        }
        catch (error) {
            // Error message chat mein show karna.
            addMessage(
                error.message || 'Sorry, something went wrong. Please try again.',
                'error'
            );
        } finally {
            // Loading aur button ki state normal karna.

            typing.hidden = true;
            send.disabled = false;
            input.focus();
        }
    });
})();
