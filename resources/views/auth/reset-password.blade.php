@extends('partials.layout')
@section('content')
    <main class="container mx-auto px-4 py-6">
        <section class="card bg-base-300 shadow-sm max-w-xl mx-auto p-6">
            <h1 class="text-xl font-bold mb-4">{{ __('Reset Password') }}</h1>
            <form method="POST" action="{{ route('password.store') }}">
                @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <fieldset class="fieldset">
                <label for="email" class="fieldset-legend">{{ __('Email') }}</label>
                <input id="email" name="email" type="email" class="input w-full @error('email') input-error @enderror" value="{{ old('email', $request->email) }}" required autocomplete="username" autofocus>
                @error('email')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>
            <fieldset class="fieldset">
                <label for="password" class="fieldset-legend">{{ __('Password') }}</label>
                <input id="password" name="password" type="password" class="input w-full @error('password') input-error @enderror" required autocomplete="new-password">
                @error('password')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>
            <fieldset class="fieldset">
                <label for="password_confirmation" class="fieldset-legend">{{ __('Confirm Password') }}</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="input w-full @error('password_confirmation') input-error @enderror" required autocomplete="new-password">
                @error('password_confirmation')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>
            <button type="submit" class="btn btn-primary mt-4">{{ __('Reset Password') }}</button>
            </form>
        </section>
    </main>
@endsection
