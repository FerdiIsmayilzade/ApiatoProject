@extends('appSection@project::admin-layout')

@section('title', 'Contact from '.$contact->name)
@section('content')
<header class="page-head">
    <div><span class="eyebrow">CONTACT INBOX</span><h1>{{ $contact->name }}</h1><p>{{ $contact->email }} · {{ $contact->created_at?->format('M j, Y · g:i a') }}</p></div>
    <a class="button secondary" href="/admin/contacts">Back to inbox</a>
</header>
<section class="panel editor" aria-label="Contact message details">
    <label>Subject<input value="{{ $contact->subject ?: 'No subject' }}" readonly></label>
    <label>Message<textarea class="contact-message" rows="10" readonly>{{ $contact->message }}</textarea></label>
    <div class="form-actions">
        <form method="post" action="/admin/contacts/{{ $contact->id }}">
            @csrf @method('PATCH')
            <label>Status
                <select name="status" aria-label="Message status">
                    <option value="new" @selected($contact->status==='new')>New</option>
                    <option value="read" @selected($contact->status==='read')>Read</option>
                    <option value="replied" @selected($contact->status==='replied')>Replied</option>
                </select>
            </label>
            <button class="button" type="submit">Update status</button>
        </form>
        <form method="post" action="/admin/contacts/{{ $contact->id }}" onsubmit="return confirm('Delete this message?')">
            @csrf @method('DELETE')
            <button class="text-button" type="submit">Delete message</button>
        </form>
    </div>
</section>
@endsection
