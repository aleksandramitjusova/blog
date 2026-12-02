<section>
    <h2 class="text-xl font-semibold">{{ __('Delete Account') }}</h2>
    <p class="mb-4">{{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}</p>
    <details @if ($errors->userDeletion->isNotEmpty()) open @endif>
        <summary class="btn btn-error">{{ __('Delete Account') }}</summary>
        <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4">
            @csrf
            @method('DELETE')
            <p>{{ __('Are you sure you want to delete your account?') }}</p>
            <fieldset class="fieldset">
                <label for="delete_account_password" class="fieldset-legend">{{ __('Password') }}</label>
                <input id="delete_account_password" name="password" type="password" class="input w-full @error('password', 'userDeletion') input-error @enderror" required autocomplete="current-password">
                @error('password', 'userDeletion')
                    <div class="alert alert-error mt-2" role="alert">{{ $message }}</div>
                @enderror
            </fieldset>
            <button type="submit" class="btn btn-error mt-4">{{ __('Permanently Delete Account') }}</button>
        </form>
    </details>
</section>
