@if ($paginator->hasPages())
    <nav aria-label="{{ __('Pagination Navigation') }}" class="flex justify-center my-2">
        <div class="join">
            @if ($paginator->onFirstPage())
                <button class="join-item btn btn-disabled" disabled aria-disabled="true">« {{ __('Previous') }}</button>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="join-item btn btn-outline">« {{ __('Previous') }}</a>
            @endif
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="join-item btn btn-outline">{{ __('Next') }} »</a>
            @else
                <button class="join-item btn btn-disabled" disabled aria-disabled="true">{{ __('Next') }} »</button>
            @endif
        </div>
    </nav>
@endif
