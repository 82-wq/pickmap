@can('users.index')
    <div class="col-12 col-sm-6 col-lg-4">
        <a href="{{ route('users.index') }}">
            <div class="card rounded-3">
                <div class="d-flex align-items-center gap-2 px-3 py-2">
                    <i class="fe-users fs-1 text-primary"></i>
                    <div>
                        <h3 class="my-0" data-plugin="counterup">{{ $user }}</h3>
                        <h5 class="text-secondary fw-light text-truncate my-0">{{ __('Number Of User') }}</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between border-top border-light px-3 py-2">

                    <h6 class="my-0">{{ __("No item") }}</h6>
                    <i class="fe-arrow-left text-dark"></i>
                </div>
            </div>
        </a>
    </div>
@endcan
