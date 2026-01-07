<div class="col-md-6 col-xl-3">
    <a href="{{ route('executive.index') }}{{ $result->new ? "?status=waiting" : '' }}">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-sm bg-warning rounded">
                            <i class="fe-check-square avatar-title font-22 text-white"></i>
                        </div>
                        <p class="text-muted mt-1 mb-0 text-truncate">{{ __("Executive Step") }}</p>
                    </div>
                    <div class="col-6">
                        <div class="text-end">
                            <h3 class="text-dark my-1"><span data-plugin="counterup">{{ $result->all }}</span></h3>
                            @if($result->new)
                                <span class="badge bg-danger badge-pill float-left mt-1">{{ $result->new }} {{__("New Item")}} </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <h6 class="text-uppercase">{{ __('Complete') }} <span class="float-end">{{ $result->progressbar }}%</span></h6>
                    <div class="progress progress-sm m-0">
                        <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="{{ $result->progressbar }}" aria-valuemin="0" aria-valuemax="100" style="width: {{ $result->progressbar }}%">
                            <span class="visually-hidden">{{ $result->progressbar }}% {{ __('Complete') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- end card-->
    </a>
</div>