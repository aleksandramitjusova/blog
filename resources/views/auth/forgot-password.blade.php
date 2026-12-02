@extends('partials.layout')
@section('content')
    <main class="container mx-auto px-4 py-6">
        <section class="card bg-base-300 shadow-sm max-w-xl mx-auto p-6">
            <h1 class="text-xl font-bold mb-4">{{ __('Forgot your password?') }}</h1>
            <p class="mb-4">{{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}</p>
            @if (session('status'))
                <div class="alert alert-success mb-4" role="status">{{ session('status') }}</div>
            @endif
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
            <fieldset class="fieldset">
                <label for="email" class="fieldset-legend">{{ __('Email') }}</label>
                <input id="email" name="email" type="email" class="input w-full @error('email') input-error @enderror" value="{{ old('email') }}" required autocomplete="email" autofocus>
                @error('email')
                    <div class="alert alert-error mt-2" role="alert">{{ $message }}</div>
                @enderror
            </fieldset>
            <button type="submit" class="btn btn-primary mt-4">{{ __('Email Password Reset Link') }}</button>
            </form>
        </section>
    </main>
@endsection
