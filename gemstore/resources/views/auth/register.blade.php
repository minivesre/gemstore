@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-header bg-primary text-white text-center py-3 rounded-top-4">
                    <h4 class="mb-0">{{ __('Register') }}</h4>
                </div>

                <div class="card-body p-4">

                    <div class="text-center mb-3">
                        <img src="https://cdn-icons-png.flaticon.com/512/5087/5087848.png"
                             width="70" class="opacity-75 mb-2">
                        <h5 class="fw-semibold">Create Your Account</h5>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Name</label>
                            <input id="name" type="text"
                                class="form-control rounded-3 @error('name') is-invalid @enderror"
                                name="name" value="{{ old('name') }}" required autofocus>
                            @error('name')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <input id="email" type="email"
                                class="form-control rounded-3 @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input id="password" type="password"
                                class="form-control rounded-3 @error('password') is-invalid @enderror"
                                name="password" required>
                            @error('password')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password-confirm" class="form-label fw-semibold">Confirm Password</label>
                            <input id="password-confirm" type="password"
                                class="form-control rounded-3"
                                name="password_confirmation" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3">
                            Register
                        </button>

                    </form>

                </div>
            </div>

            <!-- Sudah punya akun -->
            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="text-decoration-none">
                    Already have an account? Login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
