<div class="navbar bg-base-100 shadow-sm">
    <div class="navbar-start">
        <div class="dropdown">
            <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                <svg aria-label="Menu" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
                </svg>
            </div>
            <ul tabindex="-1" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow">
                @auth
                    <li><a href="{{ route('feed') }}">{{ __('Feed') }}</a></li>
                    <li>
                        <a>{{ __('Admin') }}</a>
                        <ul class="p-2">
                            <li><a href="{{ route('posts.index') }}">{{ __('Posts') }}</a></li>
                            <li><a href="{{ route('tags.index') }}">{{ __('Tags') }}</a></li>
                        </ul>
                    </li>
                @endauth

            </ul>
        </div>
        <a class="btn btn-ghost text-xl" href="{{ route('home') }}">{{ config('app.name') }}</a>
    </div>
    <div class="navbar-center hidden lg:flex">
        <ul class="menu menu-horizontal px-1">
            @auth
                <li><a href="{{ route('feed') }}">{{ __('Feed') }}</a></li>
                <li>
                    <details>
                        <summary>{{ __('Admin') }}</summary>
                        <ul class="p-2 bg-base-100 w-40 z-1">
                            <li><a href="{{ route('posts.index') }}">{{ __('Posts') }}</a></li>
                            <li><a href="{{ route('tags.index') }}">{{ __('Tags') }}</a></li>
                        </ul>
                    </details>
                </li>
            @endauth
            @foreach(App\Models\Category::where('parent_id', null)->get() as $category)
                <li>
                    <details>
                        <summary>{{$category->name}}</summary>
                        <ul class="p-2 bg-base-100 w-40 z-1">
                            <li><a href="{{ route('category', $category) }}">{{ __('All') }}</a></li>
                            @foreach($category->children as $category)
                                <li><a href="{{ route('category', $category) }}">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                    </details>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="navbar-end gap-2">
        @auth
            <div class="dropdown dropdown-end">
                <div tabindex="0" role="button" class="btn m-1">{{ auth()->user()->name }}</div>
                <ul tabindex="-1" class="dropdown-content menu bg-base-100 rounded-box z-1 w-52 p-2 shadow-sm">
                    <li><a href="{{ route('profile.edit') }}">{{ __('Profile') }}</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button>{{ __('Logout') }}</button>
                        </form>
                    </li>

                </ul>
            </div>
        @else
            <a href="{{ route('register') }}" class="btn btn-primary">{{ __('Register') }}</a>
            <a href="{{ route('login') }}" class="btn btn-secondary">{{ __('Login') }}</a>
        @endauth

    </div>
</div>
