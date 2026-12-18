@extends('admin.layouts.app')

@section('title', 'Maintenance')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
            Maintenance
        </h5>

    </div>

    <div class="card-body">

        <div class="row g-4">

            {{-- Storage Link --}}
            <div class="col-12 col-md-6">

                <div class="card h-100">

                    <div class="card-body">

                        <h6 class="card-title">Storage Link</h6>

                        <p class="text-muted">
                            Links <code>public/storage</code> to <code>storage/app/public</code> so uploaded files
                            (images, media, brochures) are publicly accessible.
                        </p>

                        <p>
                            Status:

                            @if ($storageLinked)
                                <span class="badge bg-label-success">Linked</span>
                            @else
                                <span class="badge bg-label-danger">Not Linked</span>
                            @endif
                        </p>

                        <form action="{{ route('admin.maintenance.storage-link') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                <i class="icon-base bx bx-link"></i>
                                Create Storage Link
                            </button>
                        </form>

                    </div>

                </div>

            </div>

            {{-- Clear Cache --}}
            <div class="col-12 col-md-6">

                <div class="card h-100">

                    <div class="card-body">

                        <h6 class="card-title">Clear Cache</h6>

                        <p class="text-muted">
                            Clears the config, route, view and application caches
                            (<code>php artisan optimize:clear</code>).
                        </p>

                        <form action="{{ route('admin.maintenance.clear-cache') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                <i class="icon-base bx bx-broom"></i>
                                Clear Cache
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
