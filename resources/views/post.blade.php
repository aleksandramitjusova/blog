@extends('partials.layout')
@section('content')
    <div class="container mx-auto">
        @include('partials.post-card')
        <h1>{{ __('Comments:') }}</h1>

        @auth
            <form method="POST" action="{{ route('comments.store', $post) }}" class="card bg-base-300 shadow-sm p-4 my-4">
                @csrf
                <fieldset class="fieldset">
                    <label for="comment-body" class="fieldset-legend">{{ __('Add a comment') }}</label>
                    <textarea id="comment-body" name="body" rows="4" maxlength="2000" required
                        class="textarea w-full @error('body') textarea-error @enderror">{{ old('body') }}</textarea>
                    @error('body')
                        <div class="alert alert-error mt-2" role="alert">{{ $message }}</div>
                    @enderror
                </fieldset>
                <button type="submit" class="btn btn-primary self-start">{{ __('Post comment') }}</button>
            </form>
        @else
            <p class="my-4"><a class="link link-primary" href="{{ route('login') }}">{{ __('Log in to comment') }}</a></p>
        @endauth
        @if (session('comment_status'))
            <div class="alert alert-success my-2" role="status">{{ session('comment_status') }}</div>
        @endif
        @foreach($post->comments as $comment)
            <div class="card bg-base-300 shadow-sm mt-2">
                <div class="card-body">
                    <p class="whitespace-pre-wrap">{{ $comment->body }}</p>
                    <span class="text-base-content/70">{{ $comment->user->name }}</span>
                    <span class="text-base-content/70">{{ $comment->created_at->diffForHumans() }}</span>
                    <div class="card-actions justify-end"></div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
