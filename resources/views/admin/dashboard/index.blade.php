@extends('admin.layouts.app')
@section('title', 'Blacksmith | Dashboard')

@section('content')

    <div class="container-xxl flex-grow-1">
       <div class="row row-cols-1 row-cols-md-5 g-4 mb-4">

    {{-- Users --}}
    <div class="col">

        <div class="card text-center">

            <div class="card-body">

                <i class="bx bx-user fs-2 text-primary mb-2"></i>

                <h5 class="card-title">
                    Users
                </h5>

                <p class="card-text fs-4">
                    {{ $userCount ?? 0 }}
                </p>

            </div>

        </div>

    </div>

    {{-- Blogs --}}
    <div class="col">

        <div class="card text-center">

            <div class="card-body">

                <i class="bx bx-news fs-2 text-success mb-2"></i>

                <h5 class="card-title">
                    Blogs
                </h5>

                <p class="card-text fs-4">
                    {{ $blogCount ?? 0 }}
                </p>

            </div>

        </div>

    </div>

    {{-- Events --}}
    <div class="col">

        <div class="card text-center">

            <div class="card-body">

                <i class="bx bx-calendar-event fs-2 text-info mb-2"></i>

                <h5 class="card-title">
                    Events
                </h5>

                <p class="card-text fs-4">
                    {{ $eventCount ?? 0 }}
                </p>

            </div>

        </div>

    </div>

    {{-- Products --}}
    <div class="col">

        <div class="card text-center">

            <div class="card-body">

                <i class="bx bx-package fs-2 text-warning mb-2"></i>

                <h5 class="card-title">
                    Products
                </h5>

                <p class="card-text fs-4">
                    {{ $productCount ?? 0 }}
                </p>

            </div>

        </div>

    </div>

    {{-- Enquiries --}}
    <div class="col">

        <div class="card text-center">

            <div class="card-body">

                <i class="bx bx-envelope fs-2 text-danger mb-2"></i>

                <h5 class="card-title">
                    Enquiries
                </h5>

                <p class="card-text fs-4">
                    {{ $enquiryCount ?? 0 }}
                </p>

            </div>

        </div>

    </div>

</div>

        <!-- Sitemap -->
        <div class="card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <i class="bx bx-sitemap me-1"></i>
                    Sitemap:
                    <a href="{{ route('sitemap.xml') }}" target="_blank">{{ route('sitemap.xml') }}</a>
                </div>

                <a href="{{ route('admin.sitemap.index') }}" class="btn btn-sm btn-primary">
                    Generate Sitemap
                </a>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="row g-4">

            <!-- Left Column: Tables -->
            {{-- write col-xl-8 to show latest blog on right side --}}
            <div class="col-12 col-xl-12">

                <!-- Users Table -->
                {{-- <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Recent Users</h5>
                    </div>
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentUsers as $index => $user)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->role->name ?? 'N/A' }}</td>
                                        <td>
                                            @if ($user->is_active)
                                                <span class="badge bg-label-success">Active</span>
                                            @else
                                                <span class="badge bg-label-danger">Inactive</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">No users found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div> --}}

                <!-- Blogs Table -->
               
                <div class="card mb-4">
                     <div class="row g-4">
                          <div class="col-6 col-xl-6">
                   <div class="card-header">
                        <h5 class="mb-0">Recent Blogs</h5>
                    </div>
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    {{-- <th>Slug</th> --}}
                                    <th>Post Date</th>
                                    {{-- <th>Short Description</th> --}}
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="table-border-bottom-0">
                                @forelse ($recentBlogs as $index => $blog)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if ($blog->image)
                                                <img src="{{ isset($blog) && $blog->image
                                                    ? asset($blog->image)
                                                    : asset('assets/storage/blogs/gdjq.png') }}"
                                                    alt="Blog Image" width="60" class="rounded">
                                            @else
                                                <img src="{{ asset('assets/storage/blogs/eb6k.jpg') }}" alt="Blog Image"
                                                    width="60" class="rounded">
                                            @endif
                                        </td>
                                        <td><strong>{{ $blog->title }}</strong></td>
                                        {{-- <td>{{ $blog->slug }}</td> --}}
                                        <td>{{ \Carbon\Carbon::parse($blog->post_date)->format('d M, Y') }}</td>
                                        {{-- <td>{!! Str::limit($blog->short_description, 50) !!}</td> --}}
                                        <td>
                                <span
                                    class="badge {{ $blog->is_active ? 'bg-label-success' : 'bg-label-danger' }} js-status-toggle"
                                    style="cursor:pointer" data-url="{{ route('admin.blogs.togglestatus', $blog->uuid) }}"
                                    data-status="{{ $blog->is_active ? 1 : 0 }}">
                                    {{ $blog->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                                        <!-- Actions -->
                                       <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.blogs.createoredit', $blog->uuid) }}"
                                        class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
                                        <i class="icon-base bx bx-edit-alt"></i>
                                        Edit
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.blogs.destroy', $blog->uuid) }}" method="POST"
                                        class="js-delete">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                                            <i class="icon-base bx bx-trash"></i>
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted py-4">
                                            No blogs found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                     </div>
                          <div class="col-6 col-xl-6">
                    <div class="card-header">
                        <h5 class="mb-0">Recent Events</h5>
                    </div>
                   
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    {{-- <th>Slug</th> --}}
                                    <th>Post Date</th>
                                    {{-- <th>Short Description</th> --}}
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="table-border-bottom-0">
                                @forelse ($recentEvents as $index => $blog)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if ($blog->image)
                                                <img src="{{ isset($blog) && $blog->image
                                                    ? asset($blog->image)
                                                    : asset('assets/storage/blogs/gdjq.png') }}"
                                                    alt="Blog Image" width="60" class="rounded">
                                            @else
                                                <img src="{{ asset('assets/storage/blogs/eb6k.jpg') }}" alt="Blog Image"
                                                    width="60" class="rounded">
                                            @endif
                                        </td>
                                        <td><strong>{{ $blog->title }}</strong></td>
                                        {{-- <td>{{ $blog->slug }}</td> --}}
                                        <td>{{ \Carbon\Carbon::parse($blog->post_date)->format('d M, Y') }}</td>
                                        {{-- <td>{!! Str::limit($blog->short_description, 50) !!}</td> --}}
                                        <td>
                                <span
                                    class="badge {{ $blog->is_active ? 'bg-label-success' : 'bg-label-danger' }} js-status-toggle"
                                    style="cursor:pointer" data-url="{{ route('admin.blogs.togglestatus', $blog->uuid) }}"
                                    data-status="{{ $blog->is_active ? 1 : 0 }}">
                                    {{ $blog->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                                        <!-- Actions -->
                                        <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.events.createoredit', $blog->uuid) }}"
                                        class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
                                        <i class="icon-base bx bx-edit-alt"></i>
                                        Edit
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.events.destroy', $blog->uuid) }}" method="POST"
                                        class="js-delete">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                                            <i class="icon-base bx bx-trash"></i>
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted py-4">
                                            No blogs found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                     </div>
                    </div>
                </div>

                <!-- Blogs Table -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Recent Enquiries</h5>
                    </div>
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                        <th width="60">#</th>
                        <th>Name</th>
                        {{-- <th>Company</th> --}}
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Product</th>
                        {{-- <th>Subject</th> --}}
                        {{-- <th>Status</th> --}}
                        <th width="150">Action</th>
                    </tr>
                            </thead>

                            <tbody class="table-border-bottom-0">
                                @forelse($recentEnquiries as $index => $row)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $row->name }}
                            </td>

                            {{-- <td>
                                {{ $row->company_name ?? '-' }}
                            </td> --}}

                            <td>
                                {{ $row->email }}
                            </td>

                            <td>
                                {{ $row->phone }}
                            </td>

                            <td>
                                {{ $row->products->count() ?? '-' }}
                            </td>

                            {{-- <td>
                                {{ $row->subject ?? '-' }}
                            </td> --}}

                            {{-- <td>

                                @if($row->is_read)

                                    <span class="badge bg-success">
                                        Read
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Unread
                                    </span>

                                @endif

                            </td> --}}

                            <td>

                                <a
                                    href="{{ route('admin.enquiries.details', $row->uuid) }}"
                                    class="btn btn-sm btn-outline-primary d-flex align-items-center"
                                >
                                     <i class="icon-base bx bx-show"></i>View
                                </a>

                                <form action="{{ route('admin.enquiries.destroy', $row->uuid) }}" method="POST"
                                        class="js-delete">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                                            <i class="icon-base bx bx-trash"></i>
                                            Delete
                                        </button>
                                    </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="9" class="text-center text-muted">
                                No Enquiries Found
                            </td>

                        </tr>

                    @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- Right Column: Latest Blog -->
            {{-- <div class="col-12 col-xl-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-4">Products Sales Reports</h5>
                    </div>
                    <div class="btn-group px-4">
                        <button class="btn btn-sm btn-outline-primary" onclick="updateChart('weekly')">Weekly</button>
                        <button class="btn btn-sm btn-outline-primary" onclick="updateChart('monthly')">Monthly</button>
                        <button class="btn btn-sm btn-outline-primary" onclick="updateChart('yearly')">Yearly</button>
                    </div>


                    <div class="card-body">
                        <canvas id="labTestPieChart" height="260"></canvas>
                    </div>
                </div>
         

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Lab Tests</h5>
                </div>

                <div class="list-group list-group-flush">
                    <a href="javascript:void(0);"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Complete Blood Count (CBC)</strong><br>
                            <small class="text-muted">Patient: Ramesh Kumar • 15 Jan, 2026</small>
                        </div>
                        <span class="badge bg-success rounded-pill">Completed</span>
                    </a>

                    <a href="javascript:void(0);"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Blood Sugar (Fasting)</strong><br>
                            <small class="text-muted">Patient: Anita Sharma • 14 Jan, 2026</small>
                        </div>
                        <span class="badge bg-warning rounded-pill">Pending</span>
                    </a>

                    <a href="javascript:void(0);"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Lipid Profile</strong><br>
                            <small class="text-muted">Patient: Mohit Verma • 13 Jan, 2026</small>
                        </div>
                        <span class="badge bg-success rounded-pill">Completed</span>
                    </a>

                    <a href="javascript:void(0);"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Thyroid Function Test (TFT)</strong><br>
                            <small class="text-muted">Patient: Pooja Singh • 12 Jan, 2026</small>
                        </div>
                        <span class="badge bg-danger rounded-pill">Cancelled</span>
                    </a>

                    <a href="javascript:void(0);"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Liver Function Test (LFT)</strong><br>
                            <small class="text-muted">Patient: Sandeep Joshi • 11 Jan, 2026</small>
                        </div>
                        <span class="badge bg-success rounded-pill">Completed</span>
                    </a>

                    <a href="javascript:void(0);"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Urine Routine Examination</strong><br>
                            <small class="text-muted">Patient: Neha Patel • 10 Jan, 2026</small>
                        </div>
                        <span class="badge bg-warning rounded-pill">Pending</span>
                    </a>
                </div>
            </div>

   </div> --}}

        </div>

    </div>
    </div>

@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const reportData = {
            weekly: [30, 18, 8, 4],
            monthly: [120, 75, 40, 22],
            yearly: [420, 260, 140, 80]
        };

        const labels = [
            'Lab Test',
            'Radiology',
            'PET-CT',
            'Genetic Testing'
        ];

        const ctx = document.getElementById('labTestPieChart').getContext('2d');

        const labTestChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: reportData.monthly, // default = Monthly
                    backgroundColor: [
                        '#696cff',
                        '#03c3ec',
                        '#ffab00',
                        '#ff3e1d'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        function updateChart(type) {
            labTestChart.data.datasets[0].data = reportData[type];
            labTestChart.update();
        }
    </script>
@endpush
