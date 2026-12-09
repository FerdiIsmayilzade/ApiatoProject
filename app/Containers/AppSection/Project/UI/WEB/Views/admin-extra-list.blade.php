@extends('appSection@project::admin-layout')
@section('content')
<header class="page-head">
    <div><span class="eyebrow">CONTENT</span><h1>{{ ucfirst($kind==='contacts'?'Contact inbox':$kind) }}</h1><p>{{ $kind==='contacts'?'Messages sent through your portfolio.':'Manage the information shown on your portfolio.' }}</p></div>
    @if($kind!=='contacts')<a class="button" href="/admin/{{ $kind }}/new">＋ Add {{ $kind==='profile'?'profile':'resume item' }}</a>@endif
</header>
<div class="panel table-wrap">
    <table>
        <thead><tr><th>{{ $kind==='contacts'?'From':($kind==='profile'?'Name':'Title') }}</th><th>{{ $kind==='contacts'?'Subject':($kind==='resume'?'Organization':'Email') }}</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($items as $item)
            <tr>
                <td><strong>{{ $kind==='contacts'?$item->name:($kind==='profile'?$item->name:$item->title) }}</strong>@if($kind==='contacts')<br><small>{{ \Illuminate\Support\Str::limit($item->message,100) }}</small>@endif</td>
                <td>{{ $kind==='contacts'?$item->subject:($kind==='resume'?$item->organization:$item->email) }}</td>
                <td>{{ $kind==='contacts'?$item->status:(($item->is_active??$item->is_published)?'Visible':'Hidden') }}</td>
                <td class="actions">
                    @if($kind==='contacts')<a href="/admin/contacts/{{ $item->id }}">View</a><form method="post" action="/admin/contacts/{{ $item->id }}">@csrf @method('PATCH')<select name="status" aria-label="Message status" onchange="this.form.submit()"><option value="new" @selected($item->status==='new')>New</option><option value="read" @selected($item->status==='read')>Read</option><option value="replied" @selected($item->status==='replied')>Replied</option></select></form>
                    @else<a href="/admin/{{ $kind }}/{{ $item->id }}/edit">Edit</a>@endif
                    <form method="post" action="/admin/{{ $kind }}/{{ $item->id }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="text-button" type="submit">Delete</button></form>
                </td>
            </tr>
        @empty<tr><td colspan="4" class="empty">No records yet.</td></tr>@endforelse
        </tbody>
    </table>
</div>
{{ $items->links() }}
@endsection
