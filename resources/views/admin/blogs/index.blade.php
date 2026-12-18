@extends('admin.layouts.app')
@section('title', 'Blacksmith | Blogs')

@section('content')
    <div class="card">

        <!-- Card Header -->
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Blog List</h5>

            <!-- Create Blog Button -->
            <a href="{{ route('admin.blogs.createoredit') }}" class="btn btn-primary">
                <i class="icon-base bx bx-plus"></i>
                Create Blog
            </a>
        </div>

        <!-- Table -->
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Post Date</th>
                        <th>Short Description</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                    @forelse ($rows as $index => $blog)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if ($blog->image)
                                    <img src="{{ \App\Helper::fileUrl($blog->image) }}" alt="{{ $blog->name }}" width="60"
                                        class="rounded">
                                @else
                                    <img src="{{ asset('assets/img/no-image.png') }}" alt="No Image" width="60"
                                        class="rounded">
                                @endif
                            </td>
                            <td><strong>{{ $blog->title }}</strong></td>
                            <td>{{ $blog->slug }}</td>
                            <td>{{ \Carbon\Carbon::parse($blog->post_date)->format('d M, Y') }}</td>
                            <td>{!! Str::limit($blog->short_description, 50) !!}</td>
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
            @if ($rows instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="mt-3 d-flex justify-content-end">
                    {{ $rows->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

    </div>
@endsection
