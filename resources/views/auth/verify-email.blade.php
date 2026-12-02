@extends('partials.layout')
@section('content')
    <main class="container mx-auto px-4 py-6">
        <section class="card bg-base-300 shadow-sm max-w-xl mx-auto p-6">
            <h1 class="text-xl font-bold mb-4">{{ __('Verify Email') }}</h1>
            <p class="mb-4">{{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}</p>
            @if (session('status') === 'verification-link-sent')
                <div class="alert alert-success" role="status">{{ __('A new verification link has been sent to the email address you provided during registration.') }}</div>
            @endif
            <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
            <button type="submit" class="btn btn-primary mt-4">{{ __('Resend Verification Email') }}</button>
            </form>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline mt-4">{{ __('Log Out') }}</button>
            </form>
            </div>
        </section>
    </main>
@endsection
