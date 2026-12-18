@extends('admin.layouts.app')

@section('title', 'Sitemap Management')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
            Sitemap Management
        </h5>

        <div class="d-flex align-items-center gap-2">

            <a href="{{ route('sitemap.index') }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                View Public Sitemap
            </a>

            <a href="{{ route('sitemap.xml') }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                View sitemap.xml
            </a>

            <form action="{{ route('admin.sitemap.generate') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="icon-base bx bx-refresh"></i>
                    Regenerate Sitemap
                </button>
            </form>

        </div>

    </div>

    <div class="card-body">

        <p class="mb-4">

            Last generated:

            @if ($lastGenerated)
                <strong>{{ \Carbon\Carbon::createFromTimestamp($lastGenerated)->format('d M Y h:i A') }}</strong>
            @else
                <span class="text-muted">Never generated yet.</span>
            @endif

        </p>

        <div class="row g-4">

            @foreach ($groups as $title => $links)

                <div class="col-12 col-md-6">

                    <div class="card h-100">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">{{ $title }}</h6>
                            <span class="badge bg-label-primary">{{ count($links) }}</span>
                        </div>

                        <div class="table-responsive" style="max-height: 300px;">

                            <table class="table table-sm table-hover align-middle mb-0">

                                <tbody>

                                    @forelse ($links as $link)
                                        <tr>
                                            <td>{{ $link['label'] }}</td>
                                            <td class="text-end">
                                                <a href="{{ $link['url'] }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="icon-base bx bx-link-external"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center text-muted py-3">No entries found.</td>
                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</div>

@endsection
