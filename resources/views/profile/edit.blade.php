@extends('partials.layout')
@section('content')
    <main class="container mx-auto px-4 py-6 max-w-3xl space-y-4">
        <h1 class="text-2xl font-bold">{{ __('Profile') }}</h1>
        @foreach (['update-profile-information-form', 'update-password-form', 'delete-user-form'] as $partial)
            <div class="card bg-base-300 shadow-sm p-6">
                @include('profile.partials.'.$partial)
            </div>
        @endforeach
    </main>
@endsection
