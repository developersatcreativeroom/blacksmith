@extends('admin.layouts.app')
@section('title', 'Blacksmith | Create / Edit Trade Event')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">{{ isset($post) ? 'Edit Trade Event' : 'Create Trade Event' }}</h5>
    </div>

    <form action="{{ route('admin.events.saveorupdate', $post->uuid ?? null) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="type" value="trade">

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" id="title" class="form-control"
                        value="{{ old('title', $post->title ?? '') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control"
                        value="{{ old('slug', $post->slug ?? '') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Event Start Date</label>
                    <input type="date" name="event_start_date" class="form-control"
                        value="{{ old('event_start_date', isset($post->event_start_date) ? \Carbon\Carbon::parse($post->event_start_date)->format('Y-m-d') : '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Event End Date</label>
                    <input type="date" name="event_end_date" class="form-control"
                        value="{{ old('event_end_date', isset($post->event_end_date) ? \Carbon\Carbon::parse($post->event_end_date)->format('Y-m-d') : '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Venue</label>
                    <input type="text" name="venue" class="form-control"
                        value="{{ old('venue', $post->venue ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control"
                        value="{{ old('city', $post->city ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">State</label>
                    <input type="text" name="state" class="form-control"
                        value="{{ old('state', $post->state ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Country</label>
                    <input type="text" name="country" class="form-control"
                        value="{{ old('country', $post->country ?? '') }}">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Short Description</label>
                    <textarea name="short_description" class="form-control" rows="3">{{ old('short_description', $post->short_description ?? '') }}</textarea>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control">{{ old('description', $post->description ?? '') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                    <div class="mt-2">
                        <img id="profilePreview"
                             src="{{ isset($post) && $post->image ? url($post->image) : asset('assets/img/no-image.png') }}"
                             class="rounded border"
                             width="120"
                             height="120"
                             style="object-fit:cover;">
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Banner Image</label>
                    <input type="file" name="banner_image" class="form-control" accept="image/*">

                    @if(isset($post) && $post->banner_image)
                        <img src="{{ url($post->banner_image) }}"
                             class="rounded border mt-2"
                             width="120"
                             height="120"
                             style="object-fit:cover;">
                    @endif
                </div>

                <div class="col-md-12">
                    <label class="form-label d-block">Status</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $post->is_active ?? 1) ? 'checked' : '' }}>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>

            </div>
        </div>

        <div class="card-footer text-end">
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                {{ isset($post) ? 'Update Trade Event' : 'Create Trade Event' }}
            </button>
        </div>
    </form>
</div>
@endsection
