@extends('partials.layout')
@section('content')
    <main class="container mx-auto px-4 py-6">
        <div class="card bg-base-300 shadow-sm max-w-xl mx-auto p-6">
            <h1 class="text-xl font-bold">{{ __('Tag') }}: {{ $tag->name }}</h1>
            <p>ID: {{ $tag->id }}</p>
            <p>{{ __('Posts') }}: {{ $tag->posts_count }}</p>
            <div class="flex gap-2 mt-4">
                <a class="btn btn-warning" href="{{ route('tags.edit', $tag) }}">{{ __('Edit') }}</a>
                <a class="btn btn-outline" href="{{ route('tags.index') }}">{{ __('Back') }}</a>
            </div>
        </div>
    </main>
@endsection
