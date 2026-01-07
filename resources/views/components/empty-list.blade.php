<div class="px-6 py-6 flex items-center justify-center gap-2 text-center">
    @if (isset($loading) && $loading == 'true')
        <span>{{ __("Loading...") }}</span><x-spinner-15px />
    @else
        <span>{{ __("List is empty!") }}</span>
    @endif
</div>
