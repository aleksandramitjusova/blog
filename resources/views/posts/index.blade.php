@extends('partials.layout')
@section('content')
    <div class="container mx-auto">
        <a href="{{ route('posts.create') }}" class="btn btn-primary">{{ __('New Post') }}</a>
        {{ $posts->links() }}
        <table class="table table-zebra">
            <thead>
                <tr>
                <th>{{ __('ID') }}</th>
                <th>{{ __('Title') }}</th>
                <th>{{ __('Created') }}</th>
                <th>{{ __('Updated') }}</th>
                <th>{{ __('Actions') }}</th>
                            </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr class="hover:bg-base-300">
                        <td>{{ $post->id }}</td>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->created_at }}</td>
                        <td>{{ $post->updated_at }}</td>
                        <td>
                            <div class="join">
                                <a href="{{ route('posts.show', $post) }}" class="btn btn-info">{{ __('View') }}</a>
                                <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">{{ __('Edit') }}</a>
                                <button form="delete-form-{{ $post->id }}" type="submit" class="btn btn-error">{{ __('Delete') }}</button>
                            </div>
                            <form id="delete-form-{{ $post->id }}" action="{{ route('posts.destroy', $post) }}" method="POST">
                                    @csrf
                                    @method('DELETE')        
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                <th>{{ __('ID') }}</th>
                <th>{{ __('Title') }}</th>
                <th>{{ __('Created') }}</th>
                <th>{{ __('Updated') }}</th>
                <th>{{ __('Actions') }}</th>
                            </tr>
            </tfoot>
        </table>
        {{ $posts->links() }}
    </div>
@endsection
