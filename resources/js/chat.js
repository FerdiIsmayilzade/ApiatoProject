import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

const root = document.getElementById('chat-app');

if (root) {
    const currentUserId = Number(root.dataset.currentUser);
    const usersElement = document.getElementById('chat-users');
    const conversationsElement = document.getElementById('chat-conversations');
    const messagesElement = document.getElementById('chat-messages');
    const statusElement = document.getElementById('chat-status');
    const form = document.getElementById('chat-message-form');
    const input = document.getElementById('chat-message-input');
    const emptyState = document.getElementById('chat-empty');
    const activePanel = document.getElementById('chat-active');
    const liveIndicator = document.querySelector('.chat-live-indicator');
    const messageIds = new Set();
    const deletedMessageIds = new Set();
    const confirmedDeletedMessageIds = new Set();
    const deletingMessageIds = new Set();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    let activeConversation = null;
    let activeChannel = null;

    const templateUrl = (template, id) => template.replace('__CONVERSATION__', encodeURIComponent(id));
    const messagesUrl = id => templateUrl(root.dataset.messagesTemplate, id);
    const sendUrl = id => templateUrl(root.dataset.sendTemplate, id);
    const messageActionUrl = (template, conversationId, messageId) => template
        .replace('__CONVERSATION__', encodeURIComponent(conversationId))
        .replace('__MESSAGE__', encodeURIComponent(messageId));
    const updateUrl = (conversationId, messageId) => messageActionUrl(root.dataset.updateTemplate, conversationId, messageId);
    const deleteUrl = (conversationId, messageId) => messageActionUrl(root.dataset.deleteTemplate, conversationId, messageId);

    const echo = new Echo({
        broadcaster: 'reverb',
        key: import.meta.env.VITE_REVERB_APP_KEY,
        wsHost: import.meta.env.VITE_REVERB_HOST || window.location.hostname,
        wsPort: Number(import.meta.env.VITE_REVERB_PORT || 8080),
        wssPort: Number(import.meta.env.VITE_REVERB_PORT || 8080),
        forceTLS: (import.meta.env.VITE_REVERB_SCHEME || 'http') === 'https',
        enabledTransports: ['ws', 'wss'],
        authEndpoint: '/broadcasting/auth',
        auth: { headers: { 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' } },
    });

    const setConnectionState = state => {
        const connected = state === 'connected';
        liveIndicator.lastChild.textContent = connected ? ' Live' : state === 'connecting' ? ' Connecting' : ' Offline';
        liveIndicator.classList.toggle('is-offline', !connected);
    };
    const connection = echo.connector.pusher.connection;
    setConnectionState(connection.state);
    connection.bind('state_change', ({ current }) => setConnectionState(current));

    const request = async (url, options = {}) => {
        const { headers: requestHeaders = {}, ...fetchOptions } = options;
        const response = await fetch(url, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json', ...(options.body ? { 'Content-Type': 'application/json' } : {}), ...requestHeaders },
            ...fetchOptions,
        });
        if (!response.headers.get('content-type')?.includes('application/json')) {
            if (response.status === 204) return null;
            throw new Error('Your session may have expired. Sign in again to continue chatting.');
        }
        const data = await response.json().catch(() => ({}));
        if (!response.ok) {
            const firstError = data.errors ? Object.values(data.errors).flat()[0] : null;
            throw new Error(firstError || data.message || 'The request could not be completed.');
        }
        return data;
    };

    const showStatus = (message = '', isError = false) => {
        statusElement.textContent = message;
        statusElement.classList.toggle('is-error', isError);
    };

    const formatTime = value => {
        if (!value) return '';
        return new Intl.DateTimeFormat(undefined, { hour: 'numeric', minute: '2-digit' }).format(new Date(value));
    };

    const makeButton = (className, label, onClick, detail = '') => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = className;
        const title = document.createElement('span');
        title.className = 'chat-list-name';
        title.textContent = label;
        button.append(title);
        if (detail) {
            const caption = document.createElement('span');
            caption.className = 'chat-list-detail';
            caption.textContent = detail;
            button.append(caption);
        }
        button.addEventListener('click', onClick);
        return button;
    };

    const loadUsers = async () => {
        usersElement.replaceChildren();
        const users = await request(root.dataset.usersUrl);
        document.getElementById('chat-user-count').textContent = String(users.length);
        if (!users.length) {
            usersElement.innerHTML = '<p class="chat-muted">No other user accounts are available yet.</p>';
            return;
        }
        users.forEach(user => {
            usersElement.append(makeButton('chat-list-item', user.name, () => startConversation(user.id), 'Start a conversation'));
        });
    };

    const loadConversations = async () => {
        conversationsElement.replaceChildren();
        const conversations = await request(root.dataset.conversationsUrl);
        document.getElementById('chat-conversation-count').textContent = String(conversations.length);
        if (!conversations.length) {
            conversationsElement.innerHTML = '<p class="chat-muted">Your conversations will appear here.</p>';
            return;
        }
        conversations.forEach(conversation => {
            const detail = conversation.last_message || 'No messages yet';
            const button = makeButton('chat-list-item chat-recent-item', conversation.participant.name, () => openConversation(conversation), detail);
            button.dataset.conversationId = conversation.id;
            conversationsElement.append(button);
        });
    };

    const messageRow = id => messagesElement.querySelector(`[data-message-id="${Number(id)}"]`);

    const applyMessageUpdate = message => {
        const row = messageRow(message.id);
        if (!row) return;
        const editForm = row.querySelector('.chat-message-edit-form');
        if (editForm) editForm.remove();
        let body = row.querySelector('.chat-message-body');
        if (!body) {
            body = document.createElement('p');
            body.className = 'chat-message-body';
            row.querySelector('.chat-message-bubble').insertBefore(body, row.querySelector('.chat-message-time'));
        }
        body.textContent = message.body;
        const time = row.querySelector('.chat-message-time');
        time.dateTime = message.created_at || time.dateTime;
        time.textContent = formatTime(message.created_at || time.dateTime);
    };

    const removeMessage = id => {
        const numericId = Number(id);
        deletedMessageIds.add(numericId);
        messageRow(numericId)?.remove();
        messageIds.delete(numericId);
    };

    const closeMessageMenus = except => {
        messagesElement.querySelectorAll('.chat-message-menu-toggle').forEach(button => {
            if (button === except) return;
            button.setAttribute('aria-expanded', 'false');
            button.nextElementSibling.hidden = true;
        });
    };

    const editMessage = (row, message) => {
        const body = row.querySelector('.chat-message-body');
        if (!body || row.querySelector('.chat-message-edit-form')) return;

        const editForm = document.createElement('form');
        editForm.className = 'chat-message-edit-form';
        const textarea = document.createElement('textarea');
        textarea.name = 'body';
        textarea.rows = 3;
        textarea.maxLength = 5000;
        textarea.required = true;
        textarea.value = message.body;
        const actions = document.createElement('div');
        actions.className = 'chat-message-edit-actions';
        const save = document.createElement('button');
        save.type = 'submit';
        save.textContent = 'Save';
        const cancel = document.createElement('button');
        cancel.type = 'button';
        cancel.textContent = 'Cancel';
        cancel.addEventListener('click', () => {
            const restoredBody = document.createElement('p');
            restoredBody.className = 'chat-message-body';
            restoredBody.textContent = message.body;
            editForm.replaceWith(restoredBody);
        });
        actions.append(save, cancel);
        editForm.append(textarea, actions);
        body.replaceWith(editForm);
        textarea.focus();

        editForm.addEventListener('submit', async event => {
            event.preventDefault();
            const updatedBody = textarea.value.trim();
            if (!updatedBody) {
                showStatus('Message text cannot be empty.', true);
                textarea.focus();
                return;
            }
            save.disabled = true;
            cancel.disabled = true;
            showStatus('Saving message…');
            try {
                const updated = await request(updateUrl(activeConversation.id, message.id), {
                    method: 'PATCH',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({ body: updatedBody }),
                });
                applyMessageUpdate(updated);
                showStatus('');
                await loadConversations();
            } catch (error) {
                showStatus(error.message, true);
                save.disabled = false;
                cancel.disabled = false;
            }
        });
    };

    const deleteMessage = async message => {
        const messageId = Number(message.id);
        if (deletingMessageIds.has(messageId) || deletedMessageIds.has(messageId)) return;

        deletingMessageIds.add(messageId);
        const row = messageRow(messageId);
        const nextSibling = row?.nextSibling ?? null;
        removeMessage(messageId);
        showStatus('');
        try {
            await request(deleteUrl(activeConversation.id, messageId), {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken },
            });
            confirmedDeletedMessageIds.add(messageId);
        } catch (error) {
            if (!confirmedDeletedMessageIds.has(messageId)) {
                deletedMessageIds.delete(messageId);
                messageIds.add(messageId);
                if (row && !row.isConnected) {
                    if (nextSibling?.parentNode === messagesElement) messagesElement.insertBefore(row, nextSibling);
                    else messagesElement.append(row);
                }
            }
            showStatus(error.message, true);
            return;
        } finally {
            deletingMessageIds.delete(messageId);
        }
        loadConversations().catch(error => showStatus(error.message, true));
    };

    const appendMessage = message => {
        if (messageIds.has(Number(message.id)) || deletedMessageIds.has(Number(message.id))) return;
        messageIds.add(Number(message.id));
        const mine = Number(message.sender.id) === currentUserId;
        const row = document.createElement('article');
        row.className = `chat-message-row ${mine ? 'is-mine' : ''}`;
        const bubble = document.createElement('div');
        bubble.className = 'chat-message-bubble';
        const author = document.createElement('span');
        author.className = 'chat-message-author';
        author.textContent = mine ? 'You' : message.sender.name;
        const body = document.createElement('p');
        body.className = 'chat-message-body';
        body.textContent = message.body;
        const time = document.createElement('time');
        time.className = 'chat-message-time';
        time.dateTime = message.created_at;
        time.textContent = formatTime(message.created_at);
        bubble.append(author, body, time);
        row.append(bubble);
        row.dataset.messageId = String(message.id);
        if (mine) {
            const actions = document.createElement('div');
            actions.className = 'chat-message-actions';
            const toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.className = 'chat-message-menu-toggle';
            toggle.setAttribute('aria-label', 'Message options');
            toggle.setAttribute('aria-haspopup', 'menu');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.textContent = '⋮';
            const menu = document.createElement('div');
            menu.className = 'chat-message-menu';
            menu.setAttribute('role', 'menu');
            menu.hidden = true;
            const edit = document.createElement('button');
            edit.type = 'button';
            edit.setAttribute('role', 'menuitem');
            edit.textContent = 'Edit';
            edit.addEventListener('click', () => {
                menu.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
                editMessage(row, message);
            });
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.setAttribute('role', 'menuitem');
            remove.className = 'is-danger';
            remove.textContent = 'Delete';
            remove.addEventListener('click', () => {
                menu.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
                deleteMessage(message);
            });
            menu.append(edit, remove);
            toggle.addEventListener('click', () => {
                const opening = menu.hidden;
                closeMessageMenus(toggle);
                menu.hidden = !opening;
                toggle.setAttribute('aria-expanded', String(opening));
            });
            actions.append(toggle, menu);
            bubble.append(actions);
        }
        messagesElement.append(row);
        messagesElement.scrollTop = messagesElement.scrollHeight;
    };

    const subscribe = conversation => {
        if (activeChannel) echo.leave(activeChannel);
        activeChannel = `conversations.${conversation.id}`;
        echo.private(activeChannel)
            .listen('.message.sent', event => {
                if (Number(event.message.conversation_id) === Number(activeConversation?.id)) appendMessage(event.message);
                loadConversations().catch(() => {});
            })
            .listen('.message.updated', event => {
                if (Number(event.message.conversation_id) === Number(activeConversation?.id)) applyMessageUpdate(event.message);
                loadConversations().catch(() => {});
            })
            .listen('.message.deleted', event => {
                if (Number(event.message.conversation_id) === Number(activeConversation?.id)) {
                    confirmedDeletedMessageIds.add(Number(event.message.id));
                    removeMessage(event.message.id);
                }
                loadConversations().catch(() => {});
            })
            .error(() => showStatus('Live connection authorization failed. Refresh and sign in again.', true));
    };

    document.addEventListener('click', event => {
        if (!event.target.closest('.chat-message-actions')) closeMessageMenus();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeMessageMenus();
    });

    const openConversation = async conversation => {
        activeConversation = conversation;
        messageIds.clear();
        deletedMessageIds.clear();
        confirmedDeletedMessageIds.clear();
        messagesElement.replaceChildren();
        emptyState.hidden = true;
        activePanel.hidden = false;
        document.getElementById('chat-active-name').textContent = conversation.participant.name;
        document.getElementById('chat-active-avatar').textContent = conversation.participant.name.trim().charAt(0).toUpperCase();
        showStatus('Loading message history…');
        subscribe(conversation);
        try {
            const messages = await request(messagesUrl(conversation.id));
            messages.forEach(appendMessage);
            showStatus(messages.length ? '' : 'This is the beginning of your conversation.');
            input.focus();
        } catch (error) {
            showStatus(error.message, true);
        }
    };

    const startConversation = async recipientId => {
        showStatus('Opening conversation…');
        try {
            const data = await request(root.dataset.startUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ recipient_id: recipientId }),
            });
            await loadConversations();
            await openConversation(data.conversation);
        } catch (error) {
            showStatus(error.message, true);
        }
    };

    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (!activeConversation) return;
        const body = input.value.trim();
        if (!body) return;
        const button = form.querySelector('button');
        button.disabled = true;
        showStatus('Sending…');
        try {
            const message = await request(sendUrl(activeConversation.id), {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ body }),
            });
            appendMessage(message);
            input.value = '';
            input.style.height = 'auto';
            showStatus('');
            await loadConversations();
        } catch (error) {
            showStatus(error.message, true);
        } finally {
            button.disabled = false;
            input.focus();
        }
    });

    input.addEventListener('input', () => {
        input.style.height = 'auto';
        input.style.height = `${Math.min(input.scrollHeight, 160)}px`;
    });
    input.addEventListener('keydown', event => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    Promise.all([loadUsers(), loadConversations()]).catch(error => {
        showStatus(error.message || 'Could not load chat data.', true);
    });
}
