@extends('layouts.app')

@section('title', __('app.title.login'))

@section('content')
    <div class="mx-auto" style="max-width: 440px;">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 p-md-5">
                <h1 class="h4 fw-bold mb-4 text-center">{{ __('app.login.title') }}</h1>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="username" class="form-label fw-medium">{{ __('app.login.username') }}</label>
                        <input
                            id="username"
                            type="text"
                            class="form-control @error('username') is-invalid @enderror"
                            name="username"
                            value="{{ old('username') }}"
                            required
                            autocomplete="username"
                            autofocus
                        >
                        @error('username')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-medium">{{ __('app.login.password') }}</label>
                        <input
                            id="password"
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            name="password"
                            required
                            autocomplete="current-password"
                        >
                        @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-brand w-100 py-2 fw-medium">
                        {{ __('app.button.login') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
