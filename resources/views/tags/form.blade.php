<fieldset class="fieldset">
    <label for="tag-name" class="fieldset-legend">{{ __('Name') }}</label>
    <input id="tag-name" name="name" type="text" required maxlength="255" value="{{ old('name', $tag->name ?? '') }}" class="input w-full @error('name') input-error @enderror">
    @error('name')
        <div class="alert alert-error mt-2" role="alert">{{ $message }}</div>
    @enderror
</fieldset>
<div class="flex gap-2 mt-4">
    <button class="btn btn-primary" type="submit">{{ __('Save') }}</button>
    <a class="btn btn-outline" href="{{ route('tags.index') }}">{{ __('Cancel') }}</a>
</div>
