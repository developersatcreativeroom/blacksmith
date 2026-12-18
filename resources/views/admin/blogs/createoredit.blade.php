@extends('admin.layouts.app')
@section('title', 'Blacksmith | Create / Edit Blog Post')

@section('content')
    <div class="card">

        <div class="card-header">
            <h5 class="mb-0">{{ isset($post) ? 'Edit Blog Post' : 'Create Blog Post' }}</h5>
        </div>

        <form action="{{ route('admin.blogs.saveorupdate', $post->uuid ?? null) }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="type" value="blog">

            <div class="card-body">
                <div class="row g-3">

                    <!-- Title -->
                    <div class="col-md-6">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" id="title" class="form-control"
                            value="{{ old('title', $post->title ?? '') }}" required>
                    </div>

                    <!-- Slug -->
                    <div class="col-md-6">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control"
                            value="{{ old('slug', $post->slug ?? '') }}" required>
                    </div>

                    <!-- Short Description -->
                    <div class="col-md-6">
                        <label class="form-label">Short Description</label>
                        <textarea name="short_description" class="form-control tinymce">{{ old('short_description', $post->short_description ?? '') }}</textarea>
                    </div>

                    <!-- Image -->
                    <div class="col-md-6">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*"
                            onchange="previewImage(event)">

                        <div class="mt-2">
                             <img id="profilePreview"
                            src="{{ isset($post) && $post->image ? \App\Helper::fileUrl($post->image) : asset('assets/img/no-image.png') }}"
                            class="rounded border mt-2" width="100" height="100" style="object-fit:cover;">
                        </div>
                    </div>

                    <!-- Category -->
                    <div class="col-md-4">
                        <label class="form-label">Category</label>
                        <select name="blog_category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('blog_category_id', $post->blog_category_id ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Author -->
                    <div class="col-md-4">
                        <label class="form-label">Author</label>
                        <select name="author" class="form-select" >
                            <option value="">Select Author</option>
                            @foreach ($authors as $author)
                                <option value="{{ $author['name'] }}"
                                    {{ old('author', $post->author ?? '') == $author['name'] ? 'selected' : '' }}>
                                    {{ $author['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Post Date -->
                    <div class="col-md-4">
                        <label class="form-label">Post Date</label>
                        <input type="date" name="post_date" class="form-control"
                            value="{{ old('post_date', isset($post->post_date) ? $post->post_date->format('Y-m-d') : '') }}">
                    </div>

                    <!-- Description -->
                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control">{{ old('description', $post->description ?? '') }}</textarea>
                    </div>

                     <!-- CTA SECTION -->
                    {{-- <div class="col-md-12">
                        <h6 class="mt-3">Call To Action (CTA)</h6>
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="cta_first_title" class="form-control" placeholder="First CTA Title"
                            value="{{ old('cta_first_title', $post->cta_first_title ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <input type="url" name="cta_first_url" class="form-control" placeholder="First CTA URL"
                            value="{{ old('cta_first_url', $post->cta_first_url ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="cta_last_title" class="form-control" placeholder="Last CTA Title"
                            value="{{ old('cta_last_title', $post->cta_last_title ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <input type="url" name="cta_last_url" class="form-control" placeholder="Last CTA URL"
                            value="{{ old('cta_last_url', $post->cta_last_url ?? '') }}">
                    </div> --}}

                    <!-- FAQ SECTION -->
                    {{-- <div class="col-md-12">
                        <h6 class="mt-4">FAQs</h6>
                    </div> --}}

                    {{-- <div class="col-md-12" id="faq-wrapper">
                        @php $faqs = old('faqs', $post->faqs ?? []); @endphp

                        @forelse($faqs as $i => $faq)
                            <div class="card mb-2 faq-item">
                                <div class="card-body">

                                    <!-- Question + Remove -->
                                    <div class="row g-2 align-items-center mb-2">
                                        <div class="col-md-11">
                                            <input type="text" name="faqs[{{ $i }}][question]"
                                                class="form-control" placeholder="Question"
                                                value="{{ $faq['question'] ?? '' }}">
                                        </div>
                                        <div class="col-md-1 text-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-faq"
                                                title="Remove FAQ">−</button>
                                        </div>
                                    </div>

                                    <!-- Answer -->
                                    <div>
                                        <textarea name="faqs[{{ $i }}][answer]" class="form-control" rows="2" placeholder="Answer">{{ $faq['answer'] ?? '' }}</textarea>
                                    </div>

                                </div>
                            </div>
                        @empty
                            <div class="card mb-2 faq-item">
                                <div class="card-body">

                                    <div class="row g-2 align-items-center mb-2">
                                        <div class="col-md-11">
                                            <input type="text" name="faqs[0][question]" class="form-control"
                                                placeholder="Question">
                                        </div>
                                        <div class="col-md-1 text-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-faq">Remove
                                                FAQ</button>
                                        </div>
                                    </div>

                                    <textarea name="faqs[0][answer]" class="form-control" rows="2" placeholder="Answer"></textarea>

                                </div>
                            </div>
                        @endforelse
                    </div>

                    <div class="col-md-12">
                        <button type="button" class="btn btn-outline-primary btn-sm" id="add-faq">
                            + Add FAQ
                        </button>
                    </div> --}}

                    <!-- SEO -->
                    <div class="col-md-6">
                        <label class="form-label">SEO Title</label>
                        <input type="text" name="seo_title" class="form-control"
                            value="{{ old('seo_title', $post->seo_title ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">SEO Description</label>
                        <input type="text" name="seo_description" class="form-control"
                            value="{{ old('seo_description', $post->seo_description ?? '') }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">SEO Keywords</label>
                        <input type="text" name="seo_keywords" class="form-control"
                            value="{{ old('seo_keywords', $post->seo_keywords ?? '') }}">
                    </div>

                   


                    <!-- Status -->
                    <div class="col-md-12">
                        <label class="form-label d-block">Status</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                {{ old('is_active', $post->is_active ?? 1) ? 'checked' : '' }}>
                            <label class="form-check-label">Active / Inactive</label>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card-footer text-end">
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button class="btn btn-primary">
                    {{ isset($post) ? 'Update Post' : 'Create Post' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        let faqIndex = {{ count(old('faqs', $post->faqs ?? [])) ?: 1 }};

        document.getElementById('add-faq').addEventListener('click', function() {
            document.getElementById('faq-wrapper').insertAdjacentHTML('beforeend', `
            <div class="card mb-2 faq-item">
                <div class="card-body">

                    <div class="row g-2 align-items-center mb-2">
                        <div class="col-md-11">
                            <input type="text"
                                name="faqs[${faqIndex}][question]"
                                class="form-control"
                                placeholder="Question">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button"
                                class="btn btn-danger btn-sm remove-faq">Remove FAQ</button>
                        </div>
                    </div>

                    <textarea
                        name="faqs[${faqIndex}][answer]"
                        class="form-control"
                        rows="2"
                        placeholder="Answer"></textarea>

                </div>
            </div>
        `);
            faqIndex++;
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-faq')) {
                e.target.closest('.faq-item').remove();
            }
        });
    </script>
@endpush
