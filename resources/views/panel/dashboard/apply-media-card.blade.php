@can('medias.index')
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card rounded-3">
            <a href="{{ route('applies.index') }}{{ $result->new ? "?medias_count=1" : '' }}">
                <div class="d-flex align-items-center gap-2 px-3 py-2">
                    <i class="fe-folder fs-1 text-primary"></i>
                    <div>
                        <h3 class="my-0" data-plugin="counterup">{{ $result->all }}</h3>
                        <h5 class="text-secondary fw-light text-truncate my-0">{{ __("Document list") }}</h5>
                    </div>
                </div>
            </a>
            <div class="d-flex align-items-center justify-content-between border-top border-light px-3 py-2">
                <a href="{{ route('applies.index') }}{{ $result->new ? "?medias_count=1" : '' }}" class="d-flex align-items-center gap-1 text-secondary rounded-pill">
                    <h6 class="my-0">
                        <span class="bg-danger text-white rounded-pill px-1">{{ $result->new }}</span>
                        {{ __("New certificate") }}
                    </h6>
                    <i class="fe-arrow-left pe-1"></i>
                </a>
                <a href="{{ route('applies.index') }}?medias_count=1&with_out=needConfirmByUser" class="d-flex align-items-center gap-1 text-secondary rounded-pill">
                    <h6 class="my-0">
                        <span class="bg-danger text-white rounded-pill px-1">{{ $result->needConfirm }}</span>
                        {{ __("Need confirm by user") }}
                    </h6>
                    <i class="fe-arrow-left pe-1"></i>
                </a>
            </div>
        </div>
    </div>
@endcan
