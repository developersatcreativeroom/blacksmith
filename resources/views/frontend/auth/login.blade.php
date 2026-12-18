@extends('frontend.layouts.app')

@section('title', 'Login')

@section('content')

<section class="register-page">

    <div class="register-overlay"></div>

    <div class="container">

        <div class="row justify-content-center align-items-center">

            <div class="col-xl-5 col-lg-6 col-md-8">

                <div class="register-card">

                    <div class="text-center mb-4">

                        <h2>Welcome Back</h2>

                        <p>
                            Login to access your account and manage your activities.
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
                        action="{{ route('auth.login.submit') }}"
                        method="POST">

                        @csrf
                        <input
    type="hidden"
    name="redirect_url"
    value="{{ request('redirect') }}">

                        <div class="mb-3">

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

                        <div class="mb-3">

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

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div class="form-check">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    id="remember">

                                <label
                                    class="form-check-label text-white"
                                    for="remember">

                                    Remember Me

                                </label>

                            </div>

                            {{-- <a
                                href="#"
                                class="forgot-link">

                                Forgot Password?

                            </a> --}}

                        </div>

                        <button
                            type="submit"
                            class="register-btn">

                            Login

                        </button>

                        <div class="register-footer">

                            Don't have an account?

                            <a href="{{ route('auth.register.index') }}">
                                Register Here
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection


