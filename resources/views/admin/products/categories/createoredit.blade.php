@extends('admin.layouts.app')

@section('title', 'Blacksmith | Create / Edit Product Category')

@section('content')

    <div class="card">

        <!-- Header -->
        <div class="card-header">

            <h5 class="mb-0">
                {{ isset($category) ? 'Edit Product Category' : 'Create Product Category' }}
            </h5>

        </div>

        <!-- Form -->
        <form action="{{ route('admin.products.categories.saveorupdate', $category->uuid ?? null) }}" method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="card-body">

                <div class="row g-3">
                    <!-- Parent Category -->
                    <div class="col-md-4">

                        <label class="form-label">
                            Parent Category
                        </label>

                        <select name="parent_category_id"
                            class="form-control @error('parent_category_id') is-invalid @enderror">

                            <option value="">
                                Select Parent Category
                            </option>

                            @foreach ($parentCategories as $parent)
                                <option value="{{ $parent->id }}"
                                    {{ old('parent_category_id', $category->parent_category_id ?? '') == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('parent_category_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- Category Name -->
                    <div class="col-md-4">

                        <label class="form-label">
                            Category Name
                        </label>

                        <input type="text" name="name" id="title"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $category->name ?? '') }}" required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- Slug -->
                    <div class="col-md-4">

                        <label class="form-label">
                            Slug
                        </label>

                        <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror"
                            value="{{ old('slug', $category->slug ?? '') }}" required>

                        @error('slug')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- Image -->
                    <div class="col-md-6">

                        <label class="form-label">
                            Image
                        </label>

                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                            accept="image/*" onchange="previewImage(event)">

                        @error('image')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="mt-2">

                            <img id="profilePreview"
                                src="{{ isset($category) && $category->image ? \App\Helper::fileUrl($category->image) : asset('assets/img/no-image.png') }}"
                                class="rounded border" width="100" height="100" style="object-fit: cover;">

                        </div>

                    </div>



                    <!-- SEO Title -->
                    <div class="col-md-6">

                        <label class="form-label">
                            SEO Title
                        </label>

                        <input type="text" name="seo_title" class="form-control @error('seo_title') is-invalid @enderror"
                            value="{{ old('seo_title', $category->seo_title ?? '') }}">

                        @error('seo_title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- Description -->
                    <div class="col-md-12">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description ?? '') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- SEO Description -->
                    <div class="col-md-12">

                        <label class="form-label">
                            SEO Description
                        </label>

                        <textarea name="seo_description" rows="3" class="form-control @error('seo_description') is-invalid @enderror">{{ old('seo_description', $category->seo_description ?? '') }}</textarea>

                        @error('seo_description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- SEO Keywords -->
                    <div class="col-md-12">

                        <label class="form-label">
                            SEO Keywords
                        </label>

                        <textarea name="seo_keywords" rows="2" class="form-control @error('seo_keywords') is-invalid @enderror">{{ old('seo_keywords', $category->seo_keywords ?? '') }}</textarea>

                        @error('seo_keywords')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- Status -->
                    <div class="col-md-12">

                        <label class="form-label d-block">
                            Status
                        </label>

                        <div class="form-check form-switch">

                            <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1"
                                {{ old('is_active', $category->is_active ?? 1) ? 'checked' : '' }}>

                            <label class="form-check-label">
                                Active / Inactive
                            </label>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Footer -->
            <div class="card-footer text-end">

                <a href="{{ route('admin.products.categories.index') }}" class="btn btn-outline-secondary">

                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">

                    {{ isset($category) ? 'Update Category' : 'Create Category' }}

                </button>

            </div>

        </form>

    </div>

@endsection
