<div id="actions" class="row filter_box" xmlns="">
    <form action="{{ route('evaluatorfee.index') }}" method="get">
        <div class="row">
            @if($showUserList)
                <div class="col-md-3">
                    <x-user-list class="urlAddParameter" filter="{{ TRUE }}"/>
                </div>
            @endif
            @if($showVisaList)
                <div class="col-md-2">
                    <x-visa-list class="urlAddParameter" filter="{{ TRUE }}"/>
                </div>
            @endif
            <div class="{{ !$showVisaList ? 'col-md-3' : 'col-md-2' }}">
                @component('components.form.select',[
                    'name' => 'payment_type',
                    'id' => 'paymentTypeFilter',
                    'items' => \App\Constants\EvaluatorFeeConstant::PAYMENT_TYPES,
                    'label' => 'Payment type',
                    'filter' => true,
                    "class" => "urlAddParameter ",
                    "selected" => request()->get('payment_type',''),
                ])@endcomponent

            </div>
            <div class="{{ !$showVisaList ? 'col-md-3' : 'col-md-2' }}">
                @component('components.form.select',[
                    "items" => \App\Constants\EvaluatorFeeConstant::PAYER_TYPES,
                    "label" => "Payer type",
                    "name" => "payer_type",
                    "id" => "payerTypeFilter",
                    'filter' => true,
                    "class" => "urlAddParameter ",
                    "selected" => request()->get('payer_type',''),
                ])@endcomponent
            </div>
            <div class="{{ !$showVisaList ? 'col-md-3' : 'col-md-2' }}">
                @component('components.form.select',[
                    "items" => \App\Constants\EvaluatorFeeConstant::STATUSES,
                    "label" => "Status",
                    "name" => "status",
                    "id" => "statusFilterEvaluatorFee",
                    'filter' => true,
                    "class" => "urlAddParameter ",
                    "selected" => request()->get('status',''),
                ])@endcomponent
            </div>
            <div class="col">
                <label><p></p></label>
                <a href="{{ MakeFilterDeleteUrl('evaluatorfee','evaluatorfee') }}"
                   class="btn btn-outline-danger btn-block  d-block w-100">
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </form>
</div>


@push('js')
    <script>
        var visa_id = {{ request()->get('visa_id',0) }};
        var parent_id = {{ request()->get('parent_id',0) }};
        var item_id = {{ request()->get('item_id',0) }};
        $(document).ready(function () {
            if (visa_id > 0) generateItems(visa_id, 0, 'ExecutiveSteps', parent_id);
            if (visa_id > 0 && parent_id > 0) generateItems(visa_id, parent_id, 'ExecutiveSteps', item_id);
        });
        $('select.visa_id').change(function (e) {
            generateItems(this.value, 0, 'ExecutiveSteps');
        });

        $('select.parent_id').change(function (e) {
            generateItems($("select.visa_id").val(), this.value, 'ExecutiveSteps');
        });
    </script>
@endpush