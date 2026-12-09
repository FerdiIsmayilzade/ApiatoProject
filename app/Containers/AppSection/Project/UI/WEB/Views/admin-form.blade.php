@extends('appSection@project::admin-layout')

@section('content')
<header class="page-head">
    <div><span class="eyebrow">{{ $item?'EDIT':'NEW' }} {{ strtoupper(rtrim($kind,'s')) }}</span><h1>{{ $item?'Update':'Create' }} {{ $kind==='projects'?'project':'blog post' }}</h1></div>
</header>
<form class="panel editor" method="post" enctype="multipart/form-data" action="{{ $item?'/admin/'.$kind.'/'.$item->id:'/admin/'.$kind }}">
    @csrf @if($item)@method('PUT')@endif
    <label for="content-title">Title</label><input id="content-title" name="title" required maxlength="255" value="{{ old('title',$item->title??'') }}">
    <label for="content-slug">Slug</label><input id="content-slug" name="slug" required maxlength="255" value="{{ old('slug',$item->slug??'') }}">
    @if($kind==='projects')
        <label for="content-summary">Short summary</label><textarea id="content-summary" name="summary" rows="2">{{ old('summary',$item->summary??'') }}</textarea>
        <label for="content-category">Category</label><input id="content-category" name="category" maxlength="120" value="{{ old('category',$item->category??'') }}">
        <label for="content-role">Role</label><input id="content-role" name="role" maxlength="120" value="{{ old('role',$item->role??'') }}">
        <label for="content-description">Description</label><textarea id="content-description" name="description" rows="7">{{ old('description',$item->description??'') }}</textarea>
        <label for="content-tech">Technologies (comma separated)</label><input id="content-tech" name="tech_stack" value="{{ old('tech_stack',$item->tech_stack??'') }}">
        <label for="content-project-url">Project URL</label><input id="content-project-url" type="url" name="project_url" value="{{ old('project_url',$item->project_url??'') }}">
        <div class="image-upload-field">
            <label for="content-image">Project image</label>
            <input id="content-image" type="file" name="image_url" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-image-upload data-preview-target="content-image-preview" data-current-image="{{ $item->image_url??'' }}">
            <p class="field-help">JPG, JPEG, PNG or WEBP · maximum 5 MB. Leave empty to keep the current image.</p>
            @if($item?->image_url)<label class="check"><input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))> Remove current image</label>@endif
            <div class="image-preview-frame"><img id="content-image-preview" class="image-preview" src="{{ $item->image_url??'' }}" alt="Project image preview" @if(!$item?->image_url)hidden @endif><span class="image-placeholder" data-image-placeholder @if($item?->image_url)hidden @endif>No image selected</span></div>
        </div>
        <label for="content-order">Sort order</label><input id="content-order" type="number" name="sort_order" min="0" value="{{ old('sort_order',$item->sort_order??0) }}">
        <label class="check"><input type="checkbox" name="featured" value="1" @checked(old('featured',$item->featured??false))> Featured project</label>
    @else
        <label for="content-category">Category</label><input id="content-category" name="category" maxlength="120" value="{{ old('category',$item->category??'') }}">
        <label for="content-excerpt">Excerpt</label><textarea id="content-excerpt" name="excerpt" rows="3">{{ old('excerpt',$item->excerpt??'') }}</textarea>
        <label for="content-body">Article body (Markdown)</label><textarea id="content-body" name="body" rows="12" required>{{ old('body',$item->body??'') }}</textarea><p class="field-help">Use Markdown headings, lists, links and code blocks to format your article.</p>
        <div class="image-upload-field">
            <label for="content-image">Cover image</label>
            <input id="content-image" type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-image-upload data-preview-target="content-image-preview" data-current-image="{{ $item->cover_image??'' }}">
            <p class="field-help">JPG, JPEG, PNG or WEBP · maximum 5 MB. Leave empty to keep the current image.</p>
            @if($item?->cover_image)<label class="check"><input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))> Remove current image</label>@endif
            <div class="image-preview-frame"><img id="content-image-preview" class="image-preview" src="{{ $item->cover_image??'' }}" alt="Article cover preview" @if(!$item?->cover_image)hidden @endif><span class="image-placeholder" data-image-placeholder @if($item?->cover_image)hidden @endif>No image selected</span></div>
        </div>
        <label for="content-published-at">Publish date</label><input id="content-published-at" type="datetime-local" name="published_at" value="{{ old('published_at',isset($item->published_at)?$item->published_at->format('Y-m-d\\TH:i'):'') }}">
    @endif
    <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$item->is_published??false))> Published and visible publicly</label>
    <div class="form-actions"><button class="button">{{ $item?'Save changes':'Create' }}</button><a href="/admin/{{ $kind }}">Cancel</a></div>
</form>
@endsection
