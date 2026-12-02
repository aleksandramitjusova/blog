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
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>
            <fieldset class="fieldset">
                <label for="update_password_password" class="fieldset-legend">{{ __('New Password') }}</label>
                <input id="update_password_password" name="password" type="password" class="input w-full @error('password', 'updatePassword') input-error @enderror" required autocomplete="new-password">
                @error('password', 'updatePassword')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>
            <fieldset class="fieldset">
                <label for="update_password_password_confirmation" class="fieldset-legend">{{ __('Confirm Password') }}</label>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="input w-full @error('password_confirmation', 'updatePassword') input-error @enderror" required autocomplete="new-password">
                @error('password_confirmation', 'updatePassword')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>
            <button type="submit" class="btn btn-primary mt-4">{{ __('Save') }}</button>
        @if (session('status') === 'password-updated')
            <p class="text-success" role="status">{{ __('Saved.') }}</p>
        @endif
    </form>
</section>
