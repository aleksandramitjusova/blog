<section>
    <h2 class="text-xl font-semibold">{{ __('Update Password') }}</h2>
    <p class="mb-4">{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')
            <fieldset class="fieldset">
                <label for="update_password_current_password" class="fieldset-legend">{{ __('Current Password') }}</label>
                <input id="update_password_current_password" name="current_password" type="password" class="input w-full @error('current_password', 'updatePassword') input-error @enderror" required autocomplete="current-password">
                @error('current_password', 'updatePassword')
                    <div class="alert alert-error mt-2" role="alert">{{ $message }}</div>
                @enderror
            </fieldset>
            <fieldset class="fieldset">
                <label for="update_password_password" class="fieldset-legend">{{ __('New Password') }}</label>
                <input id="update_password_password" name="password" type="password" class="input w-full @error('password', 'updatePassword') input-error @enderror" required autocomplete="new-password">
                @error('password', 'updatePassword')
                    <div class="alert alert-error mt-2" role="alert">{{ $message }}</div>
                @enderror
            </fieldset>
            <fieldset class="fieldset">
                <label for="update_password_password_confirmation" class="fieldset-legend">{{ __('Confirm Password') }}</label>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="input w-full @error('password_confirmation', 'updatePassword') input-error @enderror" required autocomplete="new-password">
                @error('password_confirmation', 'updatePassword')
                    <div class="alert alert-error mt-2" role="alert">{{ $message }}</div>
                @enderror
            </fieldset>
            <button type="submit" class="btn btn-primary mt-4">{{ __('Save') }}</button>
        @if (session('status') === 'password-updated')
            <div class="alert alert-success mt-2" role="status">{{ __('Saved.') }}</div>
        @endif
    </form>
</section>
