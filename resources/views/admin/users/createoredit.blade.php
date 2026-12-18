@extends('admin.layouts.app')

@section('title', 'Blacksmith | Create / Edit User')

@section('content')

    <div class="card">

        <div class="card-header">
            <h5 class="mb-0">
                {{ isset($user) ? 'Edit User' : 'Create User' }}
            </h5>
        </div>

        <form action="{{ route('admin.users.saveorupdate', $user->uuid ?? null) }}" method="POST">
            @csrf

            <div class="card-body">

                <div class="row g-3">

                    <!-- Name -->
                    <div class="col-md-6">
                        <label class="form-label">Name</label>

                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name ?? '') }}" required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Username -->
                    <div class="col-md-6">
                        <label class="form-label">Username</label>

                        <input type="text" name="username"
                            class="form-control @error('username') is-invalid @enderror"
                            value="{{ old('username', $user->username ?? '') }}">

                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label">Email</label>

                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email ?? '') }}" required>

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>

                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $user->phone ?? '') }}">

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Role -->
                    <div class="col-md-6">
                        <label class="form-label">Role</label>

                        <select name="role_id" class="form-select @error('role_id') is-invalid @enderror" required>
                            <option value="">Select Role</option>

                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ old('role_id', $user->role_id ?? '') == $role->id ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>

                        @error('role_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="col-md-6">
                        <label class="form-label">
                            Password
                            @isset($user)
                                <small class="text-muted">(leave blank to keep current password)</small>
                            @endisset
                        </label>

                        <input type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            {{ isset($user) ? '' : 'required' }}>

                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-12">
                        <label class="form-label d-block">Status</label>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                {{ old('is_active', $user->is_active ?? 1) ? 'checked' : '' }}>

                            <label class="form-check-label">Active / Inactive</label>
                        </div>
                    </div>

                </div>

            </div>

            <div class="card-footer text-end">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>

                <button class="btn btn-primary">
                    {{ isset($user) ? 'Update User' : 'Create User' }}
                </button>
            </div>

        </form>

    </div>

@endsection
