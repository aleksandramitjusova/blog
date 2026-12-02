@extends('partials.layout')
@section('content')
    <main class="container mx-auto px-4 py-6">
        <section class="card bg-base-300 shadow-sm max-w-xl mx-auto p-6">
            <h1 class="text-xl font-bold mb-4">{{ __('Confirm Password') }}</h1>
            <p class="mb-4">{{ __('This is a secure area of the application. Please confirm your password before continuing.') }}</p>
            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf
            <fieldset class="fieldset">
                <label for="password" class="fieldset-legend">{{ __('Password') }}</label>
                <input id="password" name="password" type="password" class="input w-full @error('password') input-error @enderror" required autocomplete="current-password" autofocus>
                @error('password')
                    <div class="alert alert-error mt-2" role="alert">{{ $message }}</div>
                @enderror
            </fieldset>
            <button type="submit" class="btn btn-primary mt-4">{{ __('Confirm') }}</button>
            </form>
        </section>
    </main>
@endsection
