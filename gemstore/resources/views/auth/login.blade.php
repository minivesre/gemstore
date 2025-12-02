@extends('layouts.app')

@section('content')
<div class="container mt-5"> <!-- Dikasih margin-top kecil -->
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-header text-center bg-primary text-white rounded-top-4 py-3">
                    <h4 class="mb-0">{{ __('Login') }}</h4>
                </div>

                <div class="card-body p-4">

                    <div class="text-center mb-3">
                        <img src="https://cdn-icons-png.flaticon.com/512/5087/5087579.png"
                             width="70" alt="login-icon" class="opacity-50 mb-2">
                        <h5 class="fw-semibold">Welcome Back!</h5>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="email">Email</label>
                            <input id="email" type="email"
                                   class="form-control rounded-3 @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}" required autofocus>
                            @error('email')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="password">Password</label>
                            <input id="password" type="password"
                                   class="form-control rounded-3 @error('password') is-invalid @enderror"
                                   name="password" required>
                            @error('password')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>

                            @if(Route::has('password.request'))
                                <a class="small text-decoration-none" href="{{ route('password.request') }}">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2 rounded-3">
                            Login
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
