@extends('partials.layout')
@section('content')
    <main class="container mx-auto px-4 py-4">
        <h1 class="text-2xl font-bold mb-4">{{ __('Tags') }}</h1>
        @if (session('status'))
            <div class="alert alert-success mb-4" role="status">{{ session('status') }}</div>
        @endif
        <a href="{{ route('tags.create') }}" class="btn btn-primary">{{ __('New Tag') }}</a>
        {{ $tags->links() }}
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead><tr><th>ID</th><th>{{ __('Name') }}</th><th>{{ __('Posts') }}</th><th>{{ __('Actions') }}</th></tr></thead>
                <tbody>
                    @forelse ($tags as $tag)
                        <tr>
                            <td>{{ $tag->id }}</td>
                            <td>{{ $tag->name }}</td>
                            <td>{{ $tag->posts_count }}</td>
                            <td>
                                <div class="join">
                                    <a class="join-item btn btn-info btn-sm" href="{{ route('tags.show', $tag) }}">{{ __('View') }}</a>
                                    <a class="join-item btn btn-warning btn-sm" href="{{ route('tags.edit', $tag) }}">{{ __('Edit') }}</a>
                                    <button class="join-item btn btn-error btn-sm" form="delete-tag-{{ $tag->id }}" type="submit">{{ __('Delete') }}</button>
                                </div>
                                <form id="delete-tag-{{ $tag->id }}" action="{{ route('tags.destroy', $tag) }}" method="POST" onsubmit="return confirm(this.dataset.confirm)" data-confirm="{{ __('Delete this tag?') }}">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">{{ __('No tags found.') }}</td></tr>
                    @endforelse
                </tbody>
                <tfoot><tr><th>ID</th><th>{{ __('Name') }}</th><th>{{ __('Posts') }}</th><th>{{ __('Actions') }}</th></tr></tfoot>
            </table>
        </div>
        {{ $tags->links() }}
    </main>
@endsection
