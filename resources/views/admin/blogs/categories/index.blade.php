@extends('admin.layouts.app')

@section('title', 'Blacksmith | Blog Categories')

@section('content')
    <div class="card">

        <!-- Card Header -->
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Blog Category List</h5>

            <!-- Create Blog Category Button -->
            <a href="{{ route('admin.blogs.categories.createoredit') }}" class="btn btn-primary">
                <i class="icon-base bx bx-plus"></i>
                Create Category
            </a>
        </div>

        <!-- Table -->
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                    @forelse ($rows as $index => $category)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td><strong>{{ $category->name }}</strong></td>
                            <td>{{ $category->slug }}</td>
                            <td>{{ Str::limit($category->description, 50) }}</td>

                             <td>
                                <span
                                    class="badge {{ $category->is_active ? 'bg-label-success' : 'bg-label-danger' }} js-status-toggle"
                                    style="cursor:pointer" data-url="{{ route('admin.blogs.categories.togglestatus', $category->uuid) }}"
                                    data-status="{{ $category->is_active ? 1 : 0 }}">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.blogs.categories.createoredit', $category->uuid) }}"
                                        class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
                                        <i class="icon-base bx bx-edit-alt"></i>
                                        Edit
                                    </a>

                                    <!-- Delete Button -->
                                     <form action="{{ route('admin.blogs.categories.destroy', $category->uuid) }}"
                                        method="POST" class="js-delete">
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
                            <td colspan="6" class="text-center text-muted py-4">
                                No categories found.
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
