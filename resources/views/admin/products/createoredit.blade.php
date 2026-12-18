@extends('admin.layouts.app')

@section('title', isset($product) ? 'Edit Product' : 'Create Product')

@section('content')

    <div class="card">

        <div class="card-header">
            <h5 class="mb-0">
                {{ isset($product) ? 'Edit Product' : 'Create Product' }}
            </h5>
        </div>

        <form action="{{ route('admin.products.saveorupdate', $product->uuid ?? null) }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            <div class="card-body">

                <div
                    style="
                    background:#f8f9fa;
                    border:1px solid #e1e1e1;
                    border-radius:8px;
                    padding:20px;
                ">

                    {{-- BASIC DETAILS --}}
                    <h5 class="mb-3">Basic Details</h5>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Name</label>

                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $product->name ?? '') }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Slug</label>

                            <input type="text" name="slug" class="form-control"
                                value="{{ old('slug', $product->slug ?? '') }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>SKU</label>

                            <input type="text" name="sku" class="form-control"
                                value="{{ old('sku', $product->sku ?? '') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Category</label>

                            <select name="product_category_id" class="form-control" required>
                                <option value="">
                                    Select Category
                                </option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('product_category_id', $product->product_category_id ?? '') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                    </div>

                </div>

                <br>

                <div
                    style="
                    background:#f8f9fa;
                    border:1px solid #e1e1e1;
                    border-radius:8px;
                    padding:20px;
                ">

                    {{-- PRICE DETAILS --}}
                    <h5 class="mb-3">Price Details</h5>

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label>Price</label>

                            <input type="number" step="0.01" name="price" class="form-control"
                                value="{{ old('price', $product->price ?? '') }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Sale Price</label>

                            <input type="number" step="0.01" name="sale_price" class="form-control"
                                value="{{ old('sale_price', $product->sale_price ?? '') }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Stock</label>

                            <input type="number" name="stock" class="form-control"
                                value="{{ old('stock', $product->stock ?? '') }}">
                        </div>

                    </div>

                </div>

                <br>

                <div class="row">

                    <div class="col-md-6 mb-4">

                        <label class="form-label">
                            Product Image
                        </label>

                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                            accept="image/*"
                            onchange="document.getElementById('profilePreview').src = window.URL.createObjectURL(this.files[0])">

                        @error('image')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="mt-3">
                            <img id="profilePreview"
                                src="{{ isset($product) && $product->image ? \App\Helper::fileUrl($product->image) : asset('assets/img/no-image.png') }}"
                                class="rounded border" width="120" height="120" style="object-fit:cover;">
                        </div>

                    </div>

                    <div class="col-md-6 mb-4">

                        <label class="form-label">
                            Gallery Images
                        </label>

                        <input type="file" name="gallery_images[]" id="galleryImages" multiple accept="image/*"
                            class="form-control @error('gallery_images') is-invalid @enderror">

                        @error('gallery_images')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        @error('gallery_images.*')
                            <div class="text-danger mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                        <div id="galleryPreview" class="d-flex flex-wrap gap-2 mt-3"></div>

                    </div>

                </div>

                @if (isset($product) && $product->media->count())

                    <hr>

                    <label class="form-label fw-bold">
                        Existing Gallery Images
                    </label>

                    <div class="row">

                        @foreach ($product->media as $media)
                            <div class="col-md-2 mb-3 media-item">

                                <div class="position-relative">

                                    <img src="{{ \App\Helper::storageUrl($media->path) }}" class="img-fluid border rounded"
                                        style="height:120px;width:100%;object-fit:cover;">

                                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0"
                                        onclick="removeExistingImage(this, {{ $media->id }})">
                                        ×
                                    </button>

                                    <input type="hidden" name="delete_media[]" class="delete-media-input" disabled>

                                </div>

                            </div>
                        @endforeach

                    </div>
                @endif

                <br>

                <div
                    style="
                    background:#f8f9fa;
                    border:1px solid #e1e1e1;
                    border-radius:8px;
                    padding:20px;
                ">

                    {{-- DESCRIPTION --}}
                    <h5 class="mb-3">Descriptions</h5>

                    <div class="row">

                        <div class="col-md-12 mb-3">
    <label>Short Description</label>
    <textarea id="short_description" name="short_description" class="form-control" rows="6">{{ old('short_description', $product->short_description ?? '') }}</textarea>
</div>

<div class="col-md-12 mb-3">
    <label>Description</label>
    <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
</div>

                    </div>

                </div>

                <br>

                <div
                    style="
                    background:#f8f9fa;
                    border:1px solid #e1e1e1;
                    border-radius:8px;
                    padding:20px;
                ">

                    {{-- SEO --}}
                    <h5 class="mb-3">SEO Details</h5>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>SEO Title</label>

                            <input type="text" name="seo_title" class="form-control"
                                value="{{ old('seo_title', $product->seo_title ?? '') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>SEO Description</label>

                            <input type="text" name="seo_description" class="form-control"
                                value="{{ old('seo_description', $product->seo_description ?? '') }}">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>SEO Keywords</label>

                            <input type="text" name="seo_keywords" class="form-control"
                                value="{{ old('seo_keywords', $product->seo_keywords ?? '') }}">
                        </div>

                    </div>

                </div>

                <br>

                <div
                    style="
                    background:#f8f9fa;
                    border:1px solid #e1e1e1;
                    border-radius:8px;
                    padding:20px;
                ">

                    {{-- STATUS --}}
                    <h5 class="mb-3">Status</h5>

                    <div class="form-check form-switch">

                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $product->is_active ?? 1) ? 'checked' : '' }}>

                        <label class="form-check-label">
                            Active / Inactive
                        </label>

                    </div>

                </div>

            </div>

            <div class="card-footer text-end">

                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button class="btn btn-primary">

                    {{ isset($product) ? 'Update Product' : 'Create Product' }}

                </button>

            </div>

        </form>

    </div>

@endsection
@push('scripts')
    <script>
        document.getElementById('galleryImages').addEventListener('change', function() {

            let preview = document.getElementById('galleryPreview');

            preview.innerHTML = '';

            Array.from(this.files).forEach((file) => {

                let reader = new FileReader();

                reader.onload = function(e) {

                    let wrapper = document.createElement('div');

                    wrapper.className = 'position-relative m-2';

                    wrapper.innerHTML = `
                <img src="${e.target.result}"
                     style="width:120px;height:120px;object-fit:cover;"
                     class="border rounded">

                <button type="button"
                        class="btn btn-danger btn-sm position-absolute top-0 end-0 remove-new-image">
                    ×
                </button>
            `;

                    wrapper.querySelector('.remove-new-image').addEventListener('click', function() {
                        wrapper.remove();
                    });

                    preview.appendChild(wrapper);
                };

                reader.readAsDataURL(file);
            });

        });

        function removeExistingImage(button, mediaId) {
            let wrapper = button.closest('.media-item');

            let input = wrapper.querySelector('.delete-media-input');

            input.value = mediaId;
            input.disabled = false;

            wrapper.style.display = 'none';
        }
    </script>
    <script>
$(document).ready(function () {
    let slugEdited = false;

    $('input[name="slug"]').on('input', function () {
        slugEdited = true;
    });

    $('input[name="name"]').on('keyup change', function () {
        if (slugEdited) return;

        let slug = $(this).val()
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');

        $('input[name="slug"]').val(slug);
    });
});
</script>
@endpush
