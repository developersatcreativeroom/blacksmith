@extends('admin.layouts.app')
@section('title', 'Blacksmith | Create / Edit Category')

@section('content')
    <div class="card">

        <!-- Header -->
        <div class="card-header">
            <h5 class="mb-0">{{ isset($category) ? 'Edit Blog Category' : 'Create Blog Category' }}</h5>
        </div>

        <form action="{{ route('admin.blogs.categories.saveorupdate', $category->uuid ?? null) }}" method="POST">
            @csrf

            <div class="card-body">
                <div class="row g-3">

                    <!-- Name -->
                    <div class="col-md-6">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" id="title"
                            value="{{ old('name', $category->name ?? '') }}" required>
                    </div>

                    <!-- Slug -->
                    <div class="col-md-6">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control"
                            value="{{ old('slug', $category->slug ?? '') }}" required>
                    </div>

                    <!-- Description -->
                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description ?? '') }}</textarea>
                    </div>

                    <!-- STATUS TOGGLE -->
                    <div class="col-md-12">
                        <label class="form-label d-block">Status</label>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_active"
                                value="1" {{ old('is_active', $category->is_active ?? 1) ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Active / Inactive
                            </label>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Footer -->
            <div class="card-footer text-end">
                <a href="{{ route('admin.blogs.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button class="btn btn-primary">
                    {{ isset($category) ? 'Update Category' : 'Create Category' }}
                </button>
            </div>
        </form>
    </div>
@endsection
