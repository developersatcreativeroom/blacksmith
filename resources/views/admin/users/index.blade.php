@extends('admin.layouts.app')

@section('title', 'Blacksmith | Users')

@section('content')

    <div class="card">

        <!-- Card Header -->
        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">User List</h5>

            <a href="{{ route('admin.users.createoredit') }}" class="btn btn-primary">
                <i class="icon-base bx bx-plus"></i>
                Create User
            </a>
        </div>

        <!-- Table Wrapper -->
        <div class="table-responsive text-nowrap">

            <table class="table table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="table-border-bottom-0">

                    @forelse ($rows as $index => $user)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $user->name }}</strong>
                            </td>

                            <td>{{ $user->username ?? '-' }}</td>

                            <td>{{ $user->email }}</td>

                            <td>{{ $user->phone ?? '-' }}</td>

                            <td>
                                <span class="badge bg-label-secondary">
                                    {{ $user->role->name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span
                                    class="badge {{ $user->is_active ? 'bg-label-success' : 'bg-label-danger' }} js-status-toggle"
                                    style="cursor:pointer"
                                    data-url="{{ route('admin.users.togglestatus', $user->uuid) }}"
                                    data-status="{{ $user->is_active ? 1 : 0 }}">

                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('admin.users.details', $user->uuid) }}"
                                        class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
                                        <i class="icon-base bx bx-show"></i>
                                        View
                                    </a>

                                    <a href="{{ route('admin.users.createoredit', $user->uuid) }}"
                                        class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
                                        <i class="icon-base bx bx-edit-alt"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.users.destroy', $user->uuid) }}" method="POST"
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
                            <td colspan="8" class="text-center text-muted py-4">
                                No users found.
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
