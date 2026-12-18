@extends('frontend.layouts.app')

@section('content')

<!-- Page Title Area Start -->
<section class="page-title-area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="page-title-wrapper text-center">
                    <h1 class="page-title">Catalogue Library</h1>

                    <ul class="breadcrumb justify-content-center">
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                        <li class="active" aria-current="page">Catalogue Library</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- page-title-area end -->

<!-- Catalogue Library Section -->
<section class="catalogue-library-area pt-140 pb-120 pt-lg-100 pb-lg-80">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-7 col-lg-8">

                <div class="section__title text-center mb-70">

                    <h2 class="section__title__one mb-25">
                        Browse Our Product Catalogues
                    </h2>

                    <p>
                        View any catalogue instantly online. To download a copy, please share a few details with us.
                    </p>

                </div>

            </div>

        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-5">

            @forelse ($catalogues as $catalogue)

                <div class="col mb-40">

                    <div class="catalogue-card">

                        <div class="catalogue-card-thumb">

                            <span class="catalogue-card-badge">PDF</span>

                            @if ($catalogue['thumbnail'])
                                <img src="{{ \App\Helper::fileUrl($catalogue['thumbnail']) }}"
                                    alt="{{ $catalogue['title'] }}">
                            @else
                                <i class="bi bi-file-earmark-pdf-fill"></i>
                            @endif

                        </div>

                        <div class="catalogue-card-body">

                            <h3>{{ $catalogue['title'] }}</h3>

                            <div class="catalogue-card-actions">

                                <a href="{{ route('catalogue-library.view', $catalogue['uuid']) }}" target="_blank"
                                    class="catalogue-btn catalogue-btn-open">
                                    <i class="bi bi-eye"></i>
                                    Open
                                </a>

                                <a href="{{ route('catalogue-library.download-direct', $catalogue['uuid']) }}"
                                    class="catalogue-btn catalogue-btn-download js-catalogue-download-btn"
                                    data-uuid="{{ $catalogue['uuid'] }}"
                                    data-title="{{ $catalogue['title'] }}">
                                    <i class="bi bi-download"></i>
                                    Download
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-info text-center">
                        No catalogues available right now.
                    </div>
                </div>

            @endforelse

        </div>

    </div>

</section>
<!-- Catalogue Library Section End -->

<!-- Download Lead Modal -->
<div class="modal fade catalogue-download-modal" id="catalogueDownloadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="catalogueDownloadModalTitle">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                    Download Catalogue
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="catalogueDownloadForm" method="POST" action="">

                @csrf

                <div class="modal-body">

                    <p class="catalogue-modal-subtext">
                        Please share a few details below. Your download will start right after you submit.
                    </p>

                    <div class="mb-15">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-15">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-15">
                        <label class="form-label">Phone <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>

                    <div class="mb-15">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="catalogue-btn catalogue-btn-open">
                        <i class="bi bi-download"></i>
                        Download Now
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@push('styles')
<style>
    .catalogue-library-area .row.row-cols-lg-5 > .col {
        padding-left: 12px;
        padding-right: 12px;
    }

    .catalogue-card {
        background: #fff;
        border: 1px solid #ededed;
        border-radius: 12px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .catalogue-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.12);
    }

    .catalogue-card-thumb {
        position: relative;
        width: 100%;
        aspect-ratio: 4/3;
        background: linear-gradient(135deg, #fff4ec 0%, #ffe8d8 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .catalogue-card-thumb img {
        max-width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .catalogue-card-thumb i {
        font-size: 56px;
        color: #f60;
        opacity: 0.55;
    }
    .catalogue-card-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #f60;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        padding: 3px 9px;
        border-radius: 4px;
        z-index: 2;
    }

    .catalogue-card-body {
        padding: 18px 16px 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .catalogue-card-body h3 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 16px;
        color: #1b1b1b;
        word-break: break-word;
    }
    .catalogue-card-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .catalogue-btn {
        flex: 1 1 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 14px;
        font-size: 13px;
        font-weight: 700;
        border-radius: 6px;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .catalogue-btn-open {
        background: #f60;
        color: #fff;
    }
    .catalogue-btn-open:hover {
        background: #e85d00;
        color: #fff;
    }
    .catalogue-btn-download {
        background: transparent;
        color: #f60;
        border-color: #f60;
    }
    .catalogue-btn-download:hover {
        background: #f60;
        color: #fff;
    }

    .catalogue-download-modal .modal-content {
        border-radius: 10px;
        overflow: hidden;
    }
    .catalogue-download-modal .modal-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
    }
    .catalogue-modal-subtext {
        color: #777;
        font-size: 14px;
        margin-bottom: 18px;
    }
</style>
@endpush

{{--
    DOWNLOAD GATE SCRIPT — comment out this whole <script> block below
    to make Download buttons download the file directly everywhere,
    with no popup form required. The popup markup stays in the page,
    it just won't be triggered once this script is disabled.
--}}
{{-- @push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        var downloadModalEl = document.getElementById('catalogueDownloadModal');
        var downloadForm = document.getElementById('catalogueDownloadForm');
        var downloadModalTitle = document.getElementById('catalogueDownloadModalTitle');

        if (!downloadModalEl) {
            return;
        }

        var downloadModal = new bootstrap.Modal(downloadModalEl);

        document.querySelectorAll('.js-catalogue-download-btn').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();

                var uuid = btn.getAttribute('data-uuid');
                var title = btn.getAttribute('data-title');

                downloadForm.action = '{{ url('catalogue-library') }}/' + uuid + '/download';
                downloadModalTitle.textContent = 'Download: ' + title;

                downloadModal.show();
            });
        });

    });
</script>
@endpush --}}
{{-- END DOWNLOAD GATE SCRIPT --}}

@endsection
