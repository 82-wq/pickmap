<div id="actions" class="row filter_box" xmlns="">
    <form action="{{ route('installments.index') }}" method="get">
        <div class="row mt-2">
            @if($showUserList)
                <div class="col-md-3 col-12">
                    <x-user-list class="urlAddParameter" filter="{{ TRUE }}"/>
                </div>
            @endif
            @if($showVisaList)
                <div class="col-md-3 col-12">
                    <x-visa-list id="VisaIDFILTER" class="urlAddParameter" filter="{{ TRUE }}"/>
                </div>
            @endif
            <div class="col-md-3 col-12">
                    <x-category-installment-list filter="{{ False }}" class="urlAddParameter" table="installments" type="installment" id="categoryIdInstallmentCreate2"/>
            </div>

            <div class="col-md-2 col-12">
                @component('components.form.select',[
                    "items" => \App\Constants\InstallmentConstant::Installment_Type,
                    "label" => "Installment Type",
                    "name" => "installment_type",
                    "id" => "installmentTypeFilterInstallment",
                    'filter' => true,
                    "class" => "urlAddParameter ",
                    "selected" => request()->get('installment_type',''),
                ])@endcomponent
            </div>
            <div class="col-md-2 col-12">
                @component('components.form.select',[
                    "items" => \App\Constants\InstallmentConstant::Status,
                    "label" => "Status",
                    "name" => "status",
                    "id" => "statusFilterInstallment",
                    'filter' => true,
                    "class" => "urlAddParameter ",
                    "selected" => request()->get('status',''),
                ])@endcomponent
            </div>
            <div class="col-md-2 col-12">
                @component('components.form.select',[
                    "items" => ['1'=>__("Yes"),''=>__("No")],
                    "itemsKeyValue" => true,
                    "label" => "Has GST",
                    "name" => "has_gst_percentage",
                    "id" => "has_gst_percentageFilterInstallment",
                    'filter' => true,
                    "class" => "urlAddParameter ",
                    "selected" => request()->get('has_gst_percentage',''),
                ])@endcomponent
            </div>

            <div class="col-md-2 col-12 d-none">
                @component('components.form.select',[
                    "items" => \App\Constants\InstallmentConstant::Units,
                    "label" => "Unit",
                    "name" => "unit",
                    "id" => "unitFilterInstallment",
                    'filter' => true,
                    "class" => "urlAddParameter ",
                    "selected" => request()->get('unit',''),
                ])@endcomponent
            </div>
            <div class="col-md-2 col-12">
                @component('components.form.input',[
                    "label" => "از تاریخ",
                    "type" => "date",
                    "name" => "start_date_at",
                    "class" => "urlAddParameter ",
                     "inputStyle" => 'padding:13px 10px!important;',
                    "value" => request()->get('start_date_at',''),
                ])@endcomponent
            </div>
            <div class="col-md-2 col-12">
                @component('components.form.input',[
                    "label" => "تا تاریخ",
                    "type" => "date",
                    "name" => "end_date_at",
                    "class" => "urlAddParameter ",
                    "inputStyle" => 'padding:13px 10px!important;',
                    "value" => request()->get('end_date_at',''),
                ])@endcomponent
            </div>
            <div class="col-2">
                <label><p></p></label>
                <a href="{{ MakeFilterDeleteUrl('installments','installment') }}"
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
