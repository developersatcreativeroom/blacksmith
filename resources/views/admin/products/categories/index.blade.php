@extends('admin.layouts.app')

@section('title', 'Blacksmith | Product Categories')

@section('content')

    <div class="card">

        <!-- Card Header -->
        <div class="card-header d-flex justify-content-between align-items-center">

            <!-- Page Title -->
            <h5 class="mb-0">Product Category List</h5>

            <!-- Create Category Button -->
            <a href="{{ route('admin.products.categories.createoredit') }}"
                class="btn btn-primary">

                <i class="icon-base bx bx-plus"></i>
                Create Category
            </a>
        </div>

        <!-- Table Wrapper -->
        <div class="table-responsive text-nowrap">

            <!-- Category Table -->
            <table class="table table-hover align-middle">

                <!-- Table Head -->
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Slug</th>
                        {{-- <th>Description</th> --}}
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <!-- Table Body -->
                <tbody class="table-border-bottom-0">

                    @forelse ($rows as $index => $category)

                        <tr>

                            <!-- Serial Number -->
                            <td>{{ $index + 1 }}</td>

                            <!-- Category Image -->
                            <td>
                                @if ($category->image)
                                    <img src="{{ \App\Helper::fileUrl($category->image) }}"
                                        alt="{{ $category->name }}"
                                        width="50"
                                        height="50"
                                        class="rounded object-fit-cover">
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>

                            <!-- Category Name -->
                            <td>
                                <strong>{{ $category->name }}</strong>
                            </td>

                            <!-- Category Slug -->
                            <td>{{ $category->slug }}</td>

                            <!-- Category Description -->
                            {{-- <td>
                                {{ Str::limit($category->description, 50) }}
                            </td> --}}

                            <!-- Status -->
                            <td>
                                <span
                                    class="badge {{ $category->is_active ? 'bg-label-success' : 'bg-label-danger' }} js-status-toggle"
                                    style="cursor:pointer"
                                    data-url="{{ route('admin.products.categories.togglestatus', $category->uuid) }}"
                                    data-status="{{ $category->is_active ? 1 : 0 }}">

                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-2">

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.products.categories.createoredit', $category->uuid) }}"
                                        class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">

                                        <i class="icon-base bx bx-edit-alt"></i>
                                        Edit
                                    </a>

                                    <!-- Delete Form -->
                                    <form action="{{ route('admin.products.categories.destroy', $category->uuid) }}"
                                        method="POST"
                                        class="js-delete">

                                        @csrf
                                        @method('DELETE')

                                        <!-- Delete Button -->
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

                        <!-- No Records -->
                        <tr>
                            <td colspan="7"
                                class="text-center text-muted py-4">

                                No categories found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            <!-- Pagination -->
            @if ($rows instanceof \Illuminate\Pagination\LengthAwarePaginator)

                <div class="mt-3 d-flex justify-content-end">
                    {{ $rows->links('pagination::bootstrap-5') }}
                </div>

            @endif

        </div>

    </div>

@endsection
