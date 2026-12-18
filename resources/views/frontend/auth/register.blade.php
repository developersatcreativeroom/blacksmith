@extends('frontend.layouts.app')

@section('title', 'Register')

@section('content')

<section class="register-page">

    <div class="register-overlay"></div>

    <div class="container">

        <div class="row justify-content-center align-items-center">

            <div class="col-xl-7 col-lg-8 col-md-10">

                <div class="register-card">

                    <div class="text-center mb-4">

                        <h2>Create Account</h2>

                        <p>
                            Register your account to manage enquiries,
                            save products and receive important updates.
                        </p>

                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form
                        action="{{ route('auth.register.submit') }}"
                        method="POST">

                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label text-white">
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name') }}"
                                    placeholder="Enter Full Name">

                                @error('name')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>

                           

                            <div class="col-md-6 mb-3">

                                <label class="form-label text-white">
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ old('email') }}"
                                    placeholder="Enter Email Address">

                                @error('email')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label text-white">
                                    Phone Number
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    value="{{ old('phone') }}"
                                    placeholder="Enter Phone Number">

                                @error('phone')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label text-white">
                                    Password
                                </label>

                                <div class="password-wrapper">

                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        class="form-control"
                                        placeholder="Enter Password">

                                    <span
                                        class="toggle-password"
                                        data-target="password">

                                        <i class="bi bi-eye"></i>

                                    </span>

                                </div>

                                @error('password')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>

                           

                            <div class="col-12 mb-4">

                                <div class="form-check">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="agree"
                                        required>

                                    <label
                                        class="form-check-label text-white"
                                        for="agree">

                                        I agree to the Terms &
                                        Conditions and Privacy Policy.

                                    </label>

                                </div>

                            </div>

                            <div class="col-12">

                                <button
                                    type="submit"
                                    class="register-btn">

                                    Create Account

                                </button>

                            </div>

                            <div class="col-12">

                                <div class="register-footer">

                                    Already have an account?

                                    <a href="{{ route('auth.login.index') }}">
                                        Login Here
                                    </a>

                                </div>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection