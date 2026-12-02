@extends('partials.layout')
@section('content')
    <div class="container mx-auto">
        <a href="{{ route('posts.index') }}" class="btn btn-primary">{{ __('Back') }}</a>
        <div class="card bg-base-300 shadow-sm">
            <table class="table table-zebra">
                <tbody>
                    <tr>
                        <th>{{ __('ID') }}</th>
                        <td>{{ $post->id }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Title') }}</th>
                        <td>{{ $post->title }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Content') }}</th>
                        <td>{!! $post->displayBody !!}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Created') }}</th>
                        <td>{{ $post->created_at }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Updated') }}</th>
                        <td>{{ $post->updated_at }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
