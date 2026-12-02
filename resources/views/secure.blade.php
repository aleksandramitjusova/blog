@extends('partials.layout')
@section('content')
    <main class="container mx-auto px-4 py-6">
        <section class="card bg-base-300 shadow-sm max-w-xl mx-auto p-6">
            <h1 class="text-xl font-bold mb-4">{{ __('Secure area') }}</h1>
            <p>{{ __('Your password has been confirmed.') }}</p>
            <a href="{{ route('home') }}" class="btn btn-primary mt-4">{{ __('Home') }}</a>
        </section>
    </main>
@endsection
