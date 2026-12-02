@extends('partials.layout')
@section('content')
    <div class="container mx-auto">

        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data"
            class="card bg-base-300 shadow-sm w-2/3 mx-auto p-3">
            @csrf
            <fieldset class="fieldset">
                <legend class="fieldset-legend">{{ __('Title') }}</legend>
                <input name="title" value="{{ old('title') }}" type="text"
                    class="input w-full @error('title') input-error @enderror" placeholder="Title" />
                @error('title')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>
            <fieldset class="fieldset">
                <legend class="fieldset-legend">{{ __('Content') }}</legend>
                <textarea name="body" class="textarea h-36 w-full @error('body') textarea-error @enderror"
                    placeholder="Some content here">{{ old('body') }}</textarea>
                @error('body')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>
            <fieldset class="fieldset">
                <legend class="fieldset-legend">{{ __('Image') }}</legend>
                <input name="images[]" type="file" multiple accept="image/*"
                    class="file-input w-full @error('images.*') file-input-error @enderror" />
                @error('images.*')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>
            {{-- borked daisyUI doesnt have multiple select --}}
            <fieldset class="fieldset">
                <legend class="fieldset-legend">{{ __('Tags') }}</legend>
                <select name="tags[]" multiple class="select w-full">
                    
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}" @selected(in_array($tag->id, old('tags', [])))>{{ $tag->name }}</option>
                    @endforeach
                </select>
                <span class="label">{{ __('Optional') }}</span>
            </fieldset>
            <fieldset class="fieldset">
                <legend class="fieldset-legend">{{ __('Category') }}</legend>
                <select name="category_id" class="select w-full">
                    <option value="">{{ __('Uncategorized') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', null) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-error">{{ $message }}</p> @enderror
            </fieldset>
            <button class="btn btn-primary">{{ __('Create') }}</button>
        </form>
    </div>
@endsection
