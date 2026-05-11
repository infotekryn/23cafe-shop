document.querySelectorAll('[data-filter]').forEach((button) => {
    button.addEventListener('click', () => {
        const category = button.dataset.filter;
        document.querySelectorAll('[data-filter]').forEach((item) => item.classList.remove('active'));
        button.classList.add('active');
        document.querySelectorAll('[data-category]').forEach((card) => {
            card.style.display = category === 'All' || card.dataset.category === category ? '' : 'none';
        });
    });
});

document.querySelectorAll('[data-nav-toggle]').forEach((toggle) => {
    const targetId = toggle.getAttribute('aria-controls');
    const menu = targetId ? document.getElementById(targetId) : toggle.parentElement.querySelector('[data-nav-menu]');
    if (!menu) return;

    toggle.addEventListener('click', () => {
        const isOpen = menu.classList.toggle('is-open');
        toggle.classList.toggle('is-open', isOpen);
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menu.classList.remove('is-open');
            toggle.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        });
    });
});

document.querySelectorAll('[data-service-chat-open]').forEach((openButton) => {
    const panel = document.querySelector('[data-service-chat-panel]');
    const overlay = document.querySelector('[data-service-chat-overlay]');
    const closeButton = document.querySelector('[data-service-chat-close]');
    if (!panel || !overlay) return;

    const setOpen = (isOpen) => {
        panel.classList.toggle('is-open', isOpen);
        overlay.classList.toggle('is-open', isOpen);
        openButton.classList.toggle('is-hidden', isOpen);
        panel.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
    };

    openButton.addEventListener('click', () => setOpen(true));
    overlay.addEventListener('click', () => setOpen(false));
    if (closeButton) closeButton.addEventListener('click', () => setOpen(false));
});

document.querySelectorAll('[data-notify-icon]').forEach((button) => {
    const endpoint = button.dataset.notifyEndpoint;
    const role = button.dataset.notifyRole || '';
    const count = button.querySelector('[data-notify-count]');

    if (!endpoint || !count) return;

    const loadNotificationCount = async () => {
        try {
            const params = new URLSearchParams({ mode: 'list' });
            if (role) params.set('role', role);
            const response = await fetch(`${endpoint}?${params.toString()}`, { cache: 'no-store' });
            const data = await response.json();
            if (!data.ok) return;
            count.textContent = String(data.count || 0);
            count.classList.toggle('has-items', (data.count || 0) > 0);
        } catch (error) {
            // Keep the last visible state if polling fails.
        }
    };

    loadNotificationCount();
    setInterval(loadNotificationCount, 4000);
});

document.querySelectorAll('[data-chat]').forEach((chat) => {
    const endpoint = chat.dataset.chatEndpoint;
    const role = chat.dataset.chatRole || 'user';
    const userId = chat.dataset.chatUserId || '';
    const box = chat.querySelector('[data-chat-box]');
    const form = chat.querySelector('[data-chat-form]');
    const input = form ? form.querySelector('input[name="message"]') : null;
    const language = chat.querySelector('[data-chat-language]');
    const title = chat.querySelector('[data-chat-title]');
    let lastRender = '';

    const buildUrl = (mode) => {
        const params = new URLSearchParams({ mode, role });
        if (userId) params.set('user_id', userId);
        return `${endpoint}?${params.toString()}`;
    };

    const renderMessages = (messages) => {
        const signature = JSON.stringify(messages);
        if (signature === lastRender) return;
        lastRender = signature;

        if (!messages.length) {
            box.innerHTML = '<p class="chat-empty">No messages yet. Start the conversation.</p>';
            return;
        }

        box.innerHTML = messages.map((message) => {
            const mine = (role === 'admin' && message.sender === 'admin') || (role !== 'admin' && message.sender === 'customer');
            const sender = message.sender === 'admin' ? 'Admin' : (message.user_name || 'Customer');
            return `
                <div class="chat-message ${mine ? 'mine' : 'theirs'}">
                    <div>${escapeHtml(message.message)}</div>
                    <small>${escapeHtml(sender)} • ${escapeHtml(message.created_at)}</small>
                </div>
            `;
        }).join('');
        box.scrollTop = box.scrollHeight;
    };

    const loadMessages = async () => {
        if (!endpoint || !box) return;
        try {
            const response = await fetch(buildUrl('list'), { cache: 'no-store' });
            const data = await response.json();
            if (!data.ok) throw new Error(data.error || 'Chat error');
            if (title && data.user_name) title.textContent = data.user_name;
            renderMessages(data.messages || []);
        } catch (error) {
            box.innerHTML = '<p class="chat-empty">Chat is not available right now.</p>';
        }
    };

    if (form && input) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const message = input.value.trim();
            if (!message) return;

            const body = new URLSearchParams({ message });
            if (userId) body.set('user_id', userId);
            if (language) body.set('language', language.value);
            input.value = '';

            try {
                await fetch(buildUrl('send'), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body,
                });
                await loadMessages();
            } catch (error) {
                input.value = message;
            }
        });
    }

    loadMessages();
    setInterval(loadMessages, 3000);
});

document.querySelectorAll('[data-chat-threads]').forEach((threadBox) => {
    const endpoint = threadBox.dataset.chatEndpoint;
    if (!endpoint) return;

    const loadThreads = async () => {
        try {
            const response = await fetch(`${endpoint}?mode=threads&role=admin`, { cache: 'no-store' });
            const data = await response.json();
            if (!data.ok || !data.threads.length) return;
            threadBox.innerHTML = data.threads.map((thread) => `
                <a href="?user_id=${encodeURIComponent(thread.user_id)}">
                    <strong>${escapeHtml(thread.user_name)}</strong>
                    <span>${escapeHtml(thread.last_sender)}: ${escapeHtml(thread.last_message)}</span>
                </a>
            `).join('');
        } catch (error) {
            // Keep the server-rendered customer list if live refresh fails.
        }
    };

    setInterval(loadThreads, 5000);
});

function escapeHtml(value) {
    return String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}
