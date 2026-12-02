<section>
    <h2 class="text-xl font-semibold">{{ __('Profile Information') }}</h2>
    <p class="mb-4">{{ __("Update your account's profile information and email address.") }}</p>
    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">@csrf</form>
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')
            <fieldset class="fieldset">
                <label for="name" class="fieldset-legend">{{ __('Name') }}</label>
                <input id="name" name="name" type="text" class="input w-full @error('name') input-error @enderror" value="{{ old('name', $user->name) }}" required autocomplete="name">
                @error('name')
                    <div class="alert alert-error mt-2" role="alert">{{ $message }}</div>
                @enderror
            </fieldset>
            <fieldset class="fieldset">
                <label for="email" class="fieldset-legend">{{ __('Email') }}</label>
                <input id="email" name="email" type="email" class="input w-full @error('email') input-error @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
                @error('email')
                    <div class="alert alert-error mt-2" role="alert">{{ $message }}</div>
                @enderror
            </fieldset>
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <p>{{ __('Your email address is unverified.') }}</p>
            <button type="submit" form="send-verification" class="btn btn-link">{{ __('Click here to re-send the verification email.') }}</button>
            @if (session('status') === 'verification-link-sent')
                <div class="alert alert-success mt-2" role="status">{{ __('A new verification link has been sent to your email address.') }}</div>
            @endif
        @endif
            <button type="submit" class="btn btn-primary mt-4">{{ __('Save') }}</button>
        @if (session('status') === 'profile-updated')
            <div class="alert alert-success mt-2" role="status">{{ __('Saved.') }}</div>
        @endif
    </form>
</section>
