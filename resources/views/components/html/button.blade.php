<button type="button"
        @if(isset($id)) id="{{ $id }}" @endif
        @if(isset($modal) && $modal)
        data-bs-toggle="modal"
        data-bs-target="#{{ $target }}"
        @endif
            {{ isset($attr) ? $attr : '' }}
        class="btn {{ isset($btnClass) ? $btnClass : 'btn-info' }} waves-effect waves-light ms-1">
    @if(isset($icon))
        <i class="{{ isset($icon) ? $icon : '' }}"></i>
    @endif
    @if(isset($image))
        <img src="{{ $image }}" alt="icon" width="{{isset($imgWidth) ? $imgWidth.'px' : '15px' }}">
    @endif
    {{ isset($title) ? __($title) : '' }}
</button>
