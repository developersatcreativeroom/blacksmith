@extends('admin.layouts.app')

@section('title', 'Enquiries List')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
            Enquiries List
        </h5>

        <form method="GET" action="{{ route('admin.enquiries.index') }}" class="d-flex align-items-center gap-2">

            <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="" @selected(($type ?? '') === '')>All Enquiries</option>
                <option value="contact" @selected(($type ?? '') === 'contact')>Contact Enquiry</option>
                <option value="product" @selected(($type ?? '') === 'product')>Product Enquiry</option>
                <option value="catalogue_download" @selected(($type ?? '') === 'catalogue_download')>Catalogue Download</option>
            </select>

        </form>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>
                        <th width="60">#</th>
                        <th>Name</th>
                        <th>Type</th>
                        {{-- <th>Company</th> --}}
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Products</th>
                        {{-- <th>Subject</th> --}}
                        {{-- <th>Status</th> --}}
                        <th width="150">Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($rows as $index => $row)

                        <tr>

                            <td>
                                {{ $rows->firstItem() + $index }}
                            </td>

                            <td>
                                {{ $row->name }}
                            </td>

                            <td>
                                @if($row->type === 'product')
                                    <span class="badge bg-info">Product Enquiry</span>
                                @elseif($row->type === 'catalogue_download')
                                    <span class="badge bg-warning text-dark">Catalogue Download</span>
                                @else
                                    <span class="badge bg-primary">Contact Enquiry</span>
                                @endif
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

        <div class="mt-3">

            {{ $rows->links() }}

        </div>

    </div>

</div>

@endsection