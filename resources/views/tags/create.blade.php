@extends('partials.layout')
@section('content')
    <main class="container mx-auto px-4 py-6">
        <form action="{{ route('tags.store') }}" method="POST" class="card bg-base-300 shadow-sm max-w-xl mx-auto p-6">
            @csrf
            <h1 class="text-xl font-bold">{{ __('New Tag') }}</h1>
            @include('tags.form')
        </form>
    </main>
@endsection
