const demoButton = document.querySelector('[data-demo]');

if (demoButton) {
    demoButton.hidden = false;
    demoButton.addEventListener('click', () => {
        const email = document.querySelector('input[name="email"]');
        const password = document.querySelector('input[name="password"]');
        email.value = demoButton.dataset.email;
        password.value = demoButton.dataset.password;
        password.focus();
    });
}

const chat = document.querySelector('[data-chat]');

if (chat) {
    const form = chat.querySelector('.chat-form');
    const input = form.elements.question;
    const send = form.querySelector('[data-send]');
    const log = chat.querySelector('[data-chat-log]');
    const status = chat.querySelector('[data-chat-status]');
    const suggestions = chat.querySelector('[data-suggestions]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let busy = false;

    const scrollToLatest = () => { log.scrollTop = log.scrollHeight; };
    const showStatus = (text) => {
        status.textContent = text;
        status.hidden = !text;
    };

    const appendMessage = (template, text) => {
        const node = chat.querySelector(template).content.firstElementChild.cloneNode(true);
        node.querySelector('p').textContent = text;
        log.append(node);
        scrollToLatest();
        return node;
    };

    const updateSuggestions = (items) => {
        suggestions.replaceChildren(...items.map((item) => {
            const button = document.createElement('button');
            button.className = 'chip';
            button.name = 'example';
            button.value = item;
            button.type = 'submit';
            button.formNoValidate = true;
            button.textContent = item;
            return button;
        }));
    };

    const animateAnswer = async (answer) => {
        const node = appendMessage('[data-answer-template]', answer);
        if (reducedMotion.matches) return;
        const bubble = node.querySelector('p');
        const copy = node.querySelector('[data-copy]');
        const steps = Math.max(1, Math.ceil(answer.length / 24));
        copy.hidden = true;
        bubble.setAttribute('aria-label', answer);
        for (let end = steps; end < answer.length; end += steps) {
            bubble.textContent = answer.slice(0, end);
            scrollToLatest();
            await new Promise((resolve) => setTimeout(resolve, 18));
        }
        bubble.textContent = answer;
        bubble.removeAttribute('aria-label');
        copy.hidden = false;
        scrollToLatest();
    };

    chat.querySelectorAll('[data-copy]').forEach((button) => { button.hidden = false; });
    scrollToLatest();

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            if (!busy && input.value.trim()) form.requestSubmit(send);
        }
    });

    chat.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-copy]');
        if (!button) return;
        try {
            await navigator.clipboard.writeText(button.parentElement.querySelector('p').textContent);
            showStatus('Ответ скопирован.');
        } catch {
            showStatus('Не удалось скопировать автоматически. Выделите текст ответа вручную.');
        }
    });

    chat.addEventListener('submit', (event) => {
        if (event.target.matches('[data-clear]') && (busy || !window.confirm('Очистить всю историю переписки?'))) {
            event.preventDefault();
        }
    });

    form.addEventListener('submit', async (event) => {
        if (new URLSearchParams(location.search).has('page')) return;
        event.preventDefault();
        const example = event.submitter?.name === 'example' ? event.submitter.value : '';
        const question = (example || input.value).trim();
        if (busy || !question) return;

        busy = true;
        const body = new FormData(form);
        body.set('question', question);
        input.readOnly = true;
        send.disabled = true;
        suggestions.querySelectorAll('button').forEach((button) => { button.disabled = true; });
        const pending = appendMessage('[data-user-template]', question);
        showStatus('Помощник готовит ответ…');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body,
            });
            if (response.status === 401 || response.status === 419 || response.redirected) {
                location.assign(form.action);
                return;
            }
            if (!response.ok) {
                const error = await response.json().catch(() => ({}));
                throw new Error(error.errors?.question?.[0] || 'Не удалось получить ответ. Повторите отправку.');
            }
            const reply = await response.json();
            input.value = '';
            showStatus('');
            await animateAnswer(reply.answer);
            updateSuggestions(reply.suggestions);
            if (!chat.querySelector('.chat-header [data-clear]')) {
                chat.querySelector('.chat-header').append(chat.querySelector('[data-clear-template]').content.cloneNode(true));
            }
            if (log.querySelectorAll('.message-user').length > 30 && !log.querySelector('nav')) {
                const nav = document.createElement('nav');
                nav.setAttribute('aria-label', 'Страницы истории');
                const older = document.createElement('a');
                older.className = 'text-link';
                older.href = '?page=2';
                older.textContent = 'Ранние сообщения';
                nav.append(older);
                log.prepend(nav);
            }
        } catch (error) {
            pending.remove();
            input.value = question;
            showStatus(error.message);
        } finally {
            busy = false;
            input.readOnly = false;
            send.disabled = false;
            suggestions.querySelectorAll('button').forEach((button) => { button.disabled = false; });
            input.focus({ preventScroll: true });
        }
    });
}
