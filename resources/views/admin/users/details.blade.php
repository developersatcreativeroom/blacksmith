@extends('admin.layouts.app')

@section('title', 'Blacksmith | User Details')

@section('content')

    <div class="row">

        <div class="col-md-8">

            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">User Details</h5>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.users.createoredit', $user->uuid) }}" class="btn btn-primary btn-sm">
                            Edit
                        </a>

                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">
                            Back
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div
                        style="
                        background:#f8f9fa;
                        border:1px solid #e1e1e1;
                        border-radius:8px;
                        padding:20px;
                    ">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Name</label>
                                <p>{{ $user->name }}</p>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Username</label>
                                <p>{{ $user->username ?? '-' }}</p>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Email</label>
                                <p>{{ $user->email }}</p>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Phone</label>
                                <p>{{ $user->phone ?? '-' }}</p>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Role</label>
                                <p>{{ $user->role->name ?? '-' }}</p>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Status</label>
                                <p>
                                    <span class="badge {{ $user->is_active ? 'bg-label-success' : 'bg-label-danger' }}">
                                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </p>
                            </div>

                            <div class="col-md-6">
                                <label class="fw-bold">Created At</label>
                                <p>{{ $user->created_at?->format('d M Y h:i A') }}</p>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card">

                <div class="card-header">
                    <h5 class="mb-0">Change Password</h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.users.profile.changepassword', $user->uuid) }}" method="POST"
                        id="changePasswordForm" novalidate>

                        @csrf

                        <div class="mb-3 form-password-toggle">
                            <label class="form-label">New Password</label>

                            <div class="input-group input-group-merge">
                                <input type="password" name="password" class="form-control"
                                    placeholder="Enter New Password" required minlength="8">
                                <span class="input-group-text cursor-pointer"><i class="icon-base bx bx-hide"></i></span>
                            </div>

                            @error('password', 'changePassword')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3 form-password-toggle">
                            <label class="form-label">Confirm Password</label>

                            <div class="input-group input-group-merge">
                                <input type="password" name="password_confirmation" class="form-control"
                                    placeholder="Confirm New Password" required minlength="8">
                                <span class="input-group-text cursor-pointer"><i class="icon-base bx bx-hide"></i></span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Update Password
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            $('#changePasswordForm').validate({

                rules: {
                    password: {
                        required: true,
                        minlength: 8
                    },
                    password_confirmation: {
                        required: true,
                        minlength: 8,
                        equalTo: 'input[name="password"]'
                    }
                },

                messages: {
                    password: {
                        required: 'Please enter a new password',
                        minlength: 'Password must be at least 8 characters'
                    },
                    password_confirmation: {
                        required: 'Please confirm the new password',
                        minlength: 'Password must be at least 8 characters',
                        equalTo: 'Passwords do not match'
                    }
                }

            });

        });
    </script>
@endpush
