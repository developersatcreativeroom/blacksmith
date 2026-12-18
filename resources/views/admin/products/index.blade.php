@extends('admin.layouts.app')

@section('title', 'Blacksmith | Products')

@section('content')

    <div class="card">

        <!-- Card Header -->
        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">Product List</h5>

            <!-- Create Product Button -->
            <a href="{{ route('admin.products.createoredit') }}" class="btn btn-primary">

                <i class="icon-base bx bx-plus"></i>
                Create Product
            </a>

        </div>

        <!-- Filters -->
        <div class="card-body pb-0">

            <form action="{{ route('admin.products.index') }}" method="GET" class="row g-3 align-items-end mb-3">

                <!-- Category Filter -->
                <div class="col-md-3">
                    <label for="filter_category" class="form-label">Category</label>
                    <select name="product_category_id" id="filter_category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ (string) request('product_category_id') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- SKU Filter -->
                <div class="col-md-3">
                    <label for="filter_sku" class="form-label">SKU</label>
                    <input type="text" name="sku" id="filter_sku" class="form-control"
                        placeholder="Search by SKU" value="{{ request('sku') }}">
                </div>

                <!-- Product Name Filter -->
                <div class="col-md-3">
                    <label for="filter_name" class="form-label">Product Name</label>
                    <input type="text" name="name" id="filter_name" class="form-control"
                        placeholder="Search by product name" value="{{ request('name') }}">
                </div>

                <!-- Filter Actions -->
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-base bx bx-search"></i>
                        Search
                    </button>

                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                        <i class="icon-base bx bx-reset"></i>
                        Reset
                    </a>
                </div>

            </form>

        </div>

        <!-- Table -->
        <div class="table-responsive text-nowrap">

            <table class="table table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th style="max-width:220px;">Name</th>
                        <th>Category</th>
                        <th>SKU</th>
                        {{-- <th>Price</th>
                        <th>Sale Price</th>
                        <th>Stock</th> --}}
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="table-border-bottom-0">

                    @forelse ($rows as $index => $product)
                        <tr>

                            <!-- Serial Number -->
                            <td>{{ $index + 1 }}</td>

                            <!-- Product Image -->
                            <td>
                                @if ($product->image)
                                    <img src="{{ \App\Helper::fileUrl($product->image) }}" alt="{{ $product->name }}"
                                        width="60" class="rounded">
                                @else
                                    <img src="{{ asset('assets/img/no-image.png') }}" alt="No Image" width="60"
                                        class="rounded">
                                @endif
                            </td>

                            <!-- Product Name -->
                            <td style="max-width:220px; white-space:normal;">
                                <strong>{{ $product->name }}</strong>
                            </td>

                            <!-- Category -->
                            <td>
                                {{ $product->category->name ?? 'N/A' }}
                            </td>

                            <!-- SKU -->
                            <td>
                                {{ $product->sku }}
                            </td>

                            <!-- Status -->
                            <td>

                                <span
                                    class="badge {{ $product->is_active ? 'bg-label-success' : 'bg-label-danger' }} js-status-toggle"
                                    style="cursor:pointer"
                                    data-url="{{ route('admin.products.togglestatus', $product->uuid) }}"
                                    data-status="{{ $product->is_active ? 1 : 0 }}">

                                    {{ $product->is_active ? 'Active' : 'Inactive' }}

                                </span>

                            </td>

                            <!-- Actions -->
                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-2">

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.products.createoredit', $product->uuid) }}"
                                        class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">

                                        <i class="icon-base bx bx-edit-alt"></i>
                                        Edit
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.products.destroy', $product->uuid) }}" method="POST"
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

                            <td colspan="7" class="text-center text-muted py-4">

                                No products found.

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
