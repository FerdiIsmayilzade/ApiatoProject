@extends('appSection@authentication::portfolio-layout')

@section('title', 'Chat — Folio')
@section('meta_description', 'Private real-time conversations.')

@section('content')
<section class="chat-page" aria-labelledby="chat-title">
    <header class="chat-page-heading">
        <div><span class="eyebrow">PRIVATE MESSAGES</span><h1 id="chat-title">Conversations</h1></div>
        <a class="chat-back-link" href="/">Back to portfolio <span aria-hidden="true">↗</span></a>
    </header>

    <div id="chat-app"
         class="chat-shell"
         data-current-user="{{ auth('web')->id() }}"
         data-users-url="{{ route('chat.users') }}"
         data-conversations-url="{{ route('chat.conversations') }}"
         data-start-url="{{ route('chat.conversations.start') }}"
         data-messages-template="{{ route('chat.messages', ['conversation' => '__CONVERSATION__']) }}"
         data-send-template="{{ route('chat.messages.store', ['conversation' => '__CONVERSATION__']) }}"
         data-update-template="{{ route('chat.messages.update', ['conversation' => '__CONVERSATION__', 'message' => '__MESSAGE__']) }}"
         data-delete-template="{{ route('chat.messages.destroy', ['conversation' => '__CONVERSATION__', 'message' => '__MESSAGE__']) }}">
        <aside class="chat-sidebar" aria-label="People and conversations">
            <div class="chat-sidebar-section">
                <div class="chat-section-title"><h2>People</h2><span id="chat-user-count" class="chat-count">0</span></div>
                <p class="chat-helper">Start a private conversation.</p>
                <div id="chat-users" class="chat-user-list" aria-live="polite"><p class="chat-muted">Loading people…</p></div>
            </div>
            <div class="chat-sidebar-section chat-conversations-section">
                <div class="chat-section-title"><h2>Recent</h2><span id="chat-conversation-count" class="chat-count">0</span></div>
                <div id="chat-conversations" class="chat-user-list" aria-live="polite"><p class="chat-muted">Loading conversations…</p></div>
            </div>
        </aside>

        <section class="chat-conversation" aria-label="Conversation">
            <div id="chat-empty" class="chat-empty-state">
                <span class="chat-empty-mark" aria-hidden="true">✳</span>
                <h2>Your next conversation starts here.</h2>
                <p>Choose a person from the list to send a private message.</p>
            </div>
            <div id="chat-active" class="chat-active" hidden>
                <header class="chat-conversation-header">
                    <div class="chat-avatar" id="chat-active-avatar" aria-hidden="true">?</div>
                    <div><p class="eyebrow">PRIVATE CONVERSATION</p><h2 id="chat-active-name">Conversation</h2></div>
                    <span class="chat-live-indicator"><span></span> Live</span>
                </header>
                <p id="chat-status" class="chat-status" role="status" aria-live="polite"></p>
                <div id="chat-messages" class="chat-messages" role="log" aria-label="Messages" aria-live="polite" aria-relevant="additions text"></div>
                <form id="chat-message-form" class="chat-compose">
                    <label class="sr-only" for="chat-message-input">Write a message</label>
                    <textarea id="chat-message-input" name="body" rows="1" maxlength="5000" placeholder="Write a message…" required></textarea>
                    <button class="chat-send-button" type="submit"><span>Send</span><span aria-hidden="true">↗</span></button>
                </form>
                <p class="chat-compose-hint">Enter to send · Shift + Enter for a new line</p>
            </div>
        </section>
    </div>
</section>
@vite(['resources/js/chat.js', 'resources/css/chat.css'])
@endsection
