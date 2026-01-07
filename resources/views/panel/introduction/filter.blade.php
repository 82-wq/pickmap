<div id="actions" class="row filter_box" xmlns="">
    <div class="d-flex justify-content-end gap-2 align-items-center">
        @can('exportExcel')
            <button onclick="downloadExcel();" class="btn btn-soft-success">
                <i class="fa fa-download"></i>
                Excel
                <span class="d-none excelDownload_Loading">
                                    <x-spinner-15px/>
                                </span>
            </button>
        @endcan
        <a href="{{ MakeFilterDeleteUrl('introductions','installment') }}"
           class="btn btn-outline-danger btn-block  d-block w-100">
            {{ __("Del filter") }}
        </a>

    </div>
    <form action="{{ route('introduction.index') }}" method="get">
        <div class="row">
            @if($showUserList)
                <div class="col-md-3">
                    <x-user-list class="urlAddParameter" filter="true"/>
                </div>
            @endif
            @if($showVisaList)
                <div class="col-md-3">
                    <x-visa-list class="urlAddParameter" filter="true"/>
                </div>
            @endif
            <div class="{{ !$showVisaList ? 'col-md-3' : 'col-md-2' }}">
                @component('components.form.select',[
                    "items" => \App\Constants\IntroductionConstant::STATUSES,
                    "label" => "Follow up status",
                    "itemsKeyValue" => true,
                    "name" => "status",
                    "id" => "statusFilterInstallment",
                    'filter' => true,
                    "class" => "urlAddParameter ",
                    "selected" => request()->get('status',''),
                ])@endcomponent
            </div>
                <div class="{{ !$showVisaList ? 'col-md-3' : 'col-md-2' }}">
                    @component('components.form.select',[
                        "items" => \App\Constants\IntroductionConstant::PAID_STATUS,
                        "label" => "Paid Status",
                        "itemsKeyValue" => true,
                        "name" => "paid_status",
                        "id" => "paid_statusFilterInstallment",
                        'filter' => true,
                        "class" => "urlAddParameter ",
                        "selected" => request()->get('paid_status',''),
                    ])@endcomponent
                </div>
            <div class="col">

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
