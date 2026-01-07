<div class="rounded-3 shadow py-2 px-3">
    <h4 class="mb-3">{{ __("Immigration Office") }} <span class="badge badge-soft-secondary">{{ __($unit) }}</span></h4>
    <div class="d-flex justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <h3><i class="fe-alert-circle text-danger bg-soft-danger rounded-3 p-1"></i></h3>
            <a href="{{ route('installments.index') }}?unit={{ $unit }}&status=Unpaid&installment_type=borrow" class="text-muted font-16 mb-1 text-truncate h-color-red">
                <div>
                    <h4 class="fw-bold my-0">
                        {{ $result->UnpaidCount }}
                    </h4>
                    <h6 class="text-muted mt-0 mb-1">
                        {{ __("Unpaid") }}
                    </h6>
                </div>
            </a>
        </div>
        <div class="d-flex align-items-center gap-2">
            <h3><i class="fe-clock text-primary bg-soft-primary rounded-3 p-1"></i></h3>
            <a href="{{ route('installments.index') }}?unit={{ $unit }}&status=AskingForPayment&installment_type=borrow" class="text-muted font-16 mb-1 text-truncate h-color-red">
                <div>
                    <h4 class="fw-bold my-0">
                        {{ $result->AskingForPaymentCount }}
                    </h4>
                    <h6 class="text-muted mt-0 mb-1">
                        {{ __("AskingForPayment") }}
                    </h6>
                </div>
            </a>
        </div>
        <div class="d-flex align-items-center gap-2">
            <h3><i class="fe-check-circle text-warning bg-soft-warning rounded-3 p-1"></i></h3>
            <a href="{{ route('installments.index') }}?unit={{ $unit }}&status=Pending&installment_type=borrow" class="text-muted font-16 mb-1 text-truncate h-color-red">
                <div>
                    <h4 class="fw-bold my-0">
                        {{ $result->PendingCount }}
                    </h4>
                    <h6 class="text-muted mt-0 mb-1">
                        {{ __("Pending") }}
                    </h6>
                </div>
            </a>


        </div>
    </div>
</div>

