<div class="row mb-2">
    <div class="col-sm-6">
        <div class=" mt-2 mt-sm-0" id="tableActions"></div>
    </div>
    <div class="col-sm-6 text-end">
        @if(isset($name))
            @can($name.".create")
                @if(isset($modal))
                    <button type="button"
                            data-bs-toggle="modal"
                            data-bs-target="#{{ $target }}"
                            data-id="0"
                            class="btn {{ isset($btnClass) ? $btnClass : 'btn-danger' }} waves-effect waves-light text-nowrap">
                        <i class="fe-plus"></i>
                        {{ isset($title) ? __($title) : __("Create New") }}
                    </button>
                @else
                    <a type="button" class="btn btn-danger waves-effect waves-light "
                       href="{{ route($name.".create") }}">
                        <i class="fe-plus"></i>  {{ isset($title) ? __($title) : __("Create New") }}
                    </a>
                @endif
            @endcan
        @endif
    </div>
</div>
