<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portfolio Admin') · Folio</title>
    <link rel="stylesheet" href="/portfolio.css?v=portfolio-profile-projects-20261203">
</head>
<body class="admin-body">
    <aside class="sidebar">
        <a class="brand" href="/">folio<span>.</span></a>
        <small>ADMIN WORKSPACE</small>
        <nav aria-label="Admin navigation">
            <a href="/admin">Overview</a>
            <a href="/admin/projects">Projects</a>
            <a href="/admin/blogs">Writing</a>
            <a href="/admin/profile">Profile</a>
            <a href="/admin/resume">Resume</a>
            <a href="/admin/contacts">Inbox</a>
            <a href="{{ route('chat.index') }}">Chat</a>
            <a href="/">View website</a>
        </nav>
        <form method="post" action="/logout">@csrf<button class="logout" type="submit">Sign out</button></form>
    </aside>
    <main class="admin-main">
        @if(session('status'))
            <div class="notice" role="status" aria-live="polite">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="validation" role="alert" aria-labelledby="validation-heading">
                <strong id="validation-heading">Please review the following:</strong>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
    <script>
        document.querySelectorAll('[data-image-upload]').forEach(input => {
            const preview = document.getElementById(input.dataset.previewTarget);
            const placeholder = input.closest('.image-upload-field')?.querySelector('[data-image-placeholder]');
            if (!preview || !placeholder) return;

            preview.onerror = () => {
                preview.hidden = true;
                placeholder.hidden = false;
                placeholder.textContent = 'Image preview unavailable';
            };

            input.addEventListener('change', () => {
                const file = input.files?.[0];
                if (!file) {
                    if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
                    delete preview.dataset.objectUrl;
                    preview.src = input.dataset.currentImage || '';
                    preview.hidden = !input.dataset.currentImage;
                    placeholder.hidden = Boolean(input.dataset.currentImage);
                    placeholder.textContent = input.dataset.currentImage ? 'Image preview unavailable' : 'No image selected';
                    return;
                }

                if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
                preview.dataset.objectUrl = URL.createObjectURL(file);
                placeholder.hidden = true;
                preview.hidden = false;
                preview.src = preview.dataset.objectUrl;
            });
        });
    </script>
</body>
</html>
