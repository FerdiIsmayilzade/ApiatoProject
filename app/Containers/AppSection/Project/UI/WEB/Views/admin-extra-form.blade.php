@extends('appSection@project::admin-layout')

@section('content')
<header class="page-head"><div><span class="eyebrow">PORTFOLIO</span><h1>{{ $item?'Edit':'Add' }} {{ $kind==='profile'?'profile':'resume item' }}</h1></div></header>
<form class="panel editor" method="post" enctype="multipart/form-data" action="{{ $item?'/admin/'.$kind.'/'.$item->id:'/admin/'.$kind }}">
    @csrf @if($item)@method('PUT')@endif
    @if($kind==='profile')
        <label for="profile-name">Name</label><input id="profile-name" name="name" required maxlength="255" value="{{ old('name',$item->name??'') }}">
        <label for="profile-headline">Headline</label><input id="profile-headline" name="headline" value="{{ old('headline',$item->headline??'') }}">
        <label for="profile-bio">Biography</label><textarea id="profile-bio" name="bio" rows="6">{{ old('bio',$item->bio??'') }}</textarea>
        <label for="profile-email">Email</label><input id="profile-email" type="email" name="email" value="{{ old('email',$item->email??'') }}">
        <label for="profile-location">Location</label><input id="profile-location" name="location" value="{{ old('location',$item->location??'') }}">
        <div class="image-upload-field">
            <label for="profile-avatar">Profile avatar</label>
            <input id="profile-avatar" type="file" name="avatar_url" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-image-upload data-preview-target="profile-avatar-preview" data-current-image="{{ $item->avatar_url??'' }}">
            <p class="field-help">JPG, JPEG, PNG or WEBP · maximum 5 MB. Leave empty to keep the current image.</p>
            <div class="image-preview-frame"><img id="profile-avatar-preview" class="image-preview avatar-preview" src="{{ $item->avatar_url??'' }}" alt="Current avatar preview" @if(!$item?->avatar_url)hidden @endif><span class="image-placeholder" data-image-placeholder @if($item?->avatar_url)hidden @endif>No avatar selected</span></div>
        </div>
        <label for="profile-social-links">Social links (JSON or URLs)</label><textarea id="profile-social-links" name="social_links">{{ old('social_links',$item->social_links??'') }}</textarea>
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active??true))> Active profile</label>
    @else
        <label for="resume-title">Title</label><input id="resume-title" name="title" required value="{{ old('title',$item->title??'') }}">
        <label for="resume-organization">Organization</label><input id="resume-organization" name="organization" value="{{ old('organization',$item->organization??'') }}">
        <label for="resume-type">Type</label><select id="resume-type" name="type">@foreach(['experience'=>'Experience','education'=>'Education','skill'=>'Skill','certification'=>'Certification'] as $value=>$label)<option value="{{ $value }}" @selected(old('type',$item->type??'experience')===$value)>{{ $label }}</option>@endforeach</select>
        <label for="resume-description">Description</label><textarea id="resume-description" name="description" rows="5">{{ old('description',$item->description??'') }}</textarea>
        <label for="resume-start-date">Start date</label><input id="resume-start-date" type="date" name="start_date" value="{{ old('start_date',isset($item->start_date)?$item->start_date->format('Y-m-d'):'') }}">
        <label for="resume-end-date">End date</label><input id="resume-end-date" type="date" name="end_date" value="{{ old('end_date',isset($item->end_date)?$item->end_date->format('Y-m-d'):'') }}">
        <label class="check"><input type="checkbox" name="is_current" value="1" @checked(old('is_current',$item->is_current??false))> Current</label>
        <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$item->is_published??true))> Show publicly</label>
        <label for="resume-order">Order</label><input id="resume-order" type="number" name="sort_order" min="0" value="{{ old('sort_order',$item->sort_order??0) }}">
    @endif
    <div class="form-actions"><button class="button" type="submit">Save</button><a href="/admin/{{ $kind }}">Cancel</a></div>
</form>
@endsection
