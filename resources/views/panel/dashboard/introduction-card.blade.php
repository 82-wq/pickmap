@can('introductions.index')
    <div class="col-12 col-sm-6 col-lg-3">
        <a href="{{ route('introductions.index') }}{{ $result->new ? "?status=processing" : '' }}">
            <div class="card rounded-3">
                <div class="d-flex align-items-center gap-2 px-3 py-2">
                    <i class="fe-user-plus fs-1 text-primary"></i>
                    <div>
                        <h3 class="my-0" data-plugin="counterup">{{ $result->all }}</h3>
                        <h5 class="text-secondary fw-light text-truncate my-0">{{ __('Introduction') }}</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between border-top border-light px-3 py-2">
                    @if($result->new)
                        <h6 class="my-0"><span class="bg-danger text-white rounded-pill px-1">{{ $result->new }}</span> {{ __('New Introduction') }}
                        </h6>
                    @else
                        <h6 class="my-0">{{ __("No item") }}</h6>
                    @endif
                    <i class="fe-arrow-left text-dark"></i>
                </div>
            </div>
        </a>
    </div>
@endcan
