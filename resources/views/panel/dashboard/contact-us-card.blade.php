@can('contactus.index')
    <div class="col-12 col-sm-6 col-lg-4">
        <a href="{{ route('contactus.index') }}{{ $new ? "?status=New" : '' }}">
            <div class="card rounded-3">
                <div class="d-flex align-items-center gap-2 px-3 py-2">
                    <i class="fe-phone-outgoing fs-1 text-primary"></i>
                    <div>
                        <h3 class="my-0" data-plugin="counterup">{{ $all }}</h3>
                        <h5 class="text-secondary fw-light text-truncate my-0">{{ __('Contact requests') }}</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between border-top border-light px-3 py-2">
                    @if($new)
                        <h6 class="my-0"><span class="bg-danger text-white rounded-pill px-1">{{ $new }}</span> {{ __("New request") }}</h6>
                    @else
                        <h6 class="my-0">{{ __("No request") }}</h6>
                    @endif
                    <i class="fe-arrow-left text-dark"></i>
                </div>
            </div>
        </a>
    </div>
@endcan
