@extends('partials.layout')
@section('content')
    <div class="container mx-auto">
        <!-- Session Status -->
                    @if (session('status'))
                <div class="alert alert-success mb-4" role="status">{{ session('status') }}</div>
            @endif

        <form method="POST" action="{{ route('login') }}" class="card bg-base-300 shadow-sm w-2/3 mx-auto p-3">
            @csrf

            <!-- Email Address -->
            <fieldset class="fieldset">
                <legend class="fieldset-legend">@lang('Email')</legend>
                <input name="email" value="{{ old('email') }}" type="email"
                    class="input w-full @error('email') input-error @enderror" required autocomplete="username" />
                @error('email')
                    <div class="alert alert-error mt-2" role="alert">{{ $message }}</div>
                @enderror
            </fieldset>

            <!-- Password -->
            <fieldset class="fieldset">
                <legend class="fieldset-legend">@lang('Password')</legend>
                <input name="password" type="password" class="input w-full @error('password') input-error @enderror"
                    required autocomplete="current-password" />
                @error('password')
                    <div class="alert alert-error mt-2" role="alert">{{ $message }}</div>
                @enderror
            </fieldset>

            <!-- Remember Me -->
            <fieldset class="fieldset">
                <legend class="fieldset-legend">{{ __('Login options') }}</legend>
                <label class="label">
                    <input name="remember" type="checkbox" @checked(old('remember')) class="checkbox" />
                    @lang('Remember me')
                </label>
            </fieldset>
            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="btn btn-link"
                        href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <button class="btn btn-primary">
                    {{ __('Log in') }}
                </button>
            </div>
        </form>
    </div>
@endsection
