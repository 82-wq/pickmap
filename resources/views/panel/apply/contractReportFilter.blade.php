<div id="actions" class="row filter_box d-xs-block">
    <form action="{{ url('apply-contract-reports') }}" method="get">
        <div class="row mt-2 mb-2">
            <div class="col-md-2">
                <x-user-list class="urlAddParameterFilterApply" filter="true"/>
            </div>
            <div class="col-md-2">
                <x-visa-list-group class="urlAddParameterFilterApply" id="apply_filter_visa_id" filter="true"/>
            </div>
            <div class="col-md-2">
                <x-user-list-by-role-select
                    name="operator_id"
                    id="apply_filter_operator_id2"
                    title="Choose operator"
                    class="urlAddParameterFilterApply"
                    selected="{{ old('operator_id',request()->get('operator_id','')) }}"
                    :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
            </div>
            <div class="col-md-2">
                @component('components.form.select',[
                    "items" => [],
                    "filter" => true,
                    "label" => "Label",
                    "name" => "label_id",
                    "id" => "label_id",
                    "class" => "urlAddParameterFilterApply label_id",
                    "selected" => request()->get('label_id',''),
                ])@endcomponent
            </div>
            <div class="col-md-2">
                @component('components.form.select',[
                    'name' => 'contract_package_id',
                    'id' => 'contract_package_id_filter',
                    'label' => 'Contract package',
                    'class' => ' urlAddParameterFilterApply '
                    ])@endcomponent
            </div>
            <div class="col-md-2">
                @component('components.form.select',[
                        "items" => \App\Constants\ApplyConstant::statusKeyValue,
                    "itemsKeyValue" => true,
                    "filter" => true,
                     "translate" => false,
                    "label" => "File Status",
                    "name" => "status",
                    "class" => "urlAddParameterFilterApply ",
                    "selected" => request()->get('status',''),
                ])@endcomponent
            </div>
        </div>
        <div class="row mb-2">
            <div class="col-sm-2">
                @component('components.form.select',[
                        'items'=> [
                            'contract_start_date' => __("Contract start date"),
                            'contract_end_date' => __("Contract end date"),
                            'delivery_date_to_executive' => __("Delivery date to the executive team"),
                            'delivery_date_to_client' => __("Delivery date to the client"),
                            'contract_renewal_end_date' => __("Contract renewal end date"),
                            ],
                        'itemsKeyValue' => true,
                        'name' => 'date_type',
                        "id" => "date_type",
                        "class" => "urlAddParameterFilterApply",
                        'placeholder' => 'Please Choose',
                        'label' => 'فیلتر بر اساس',
                    ])@endcomponent
            </div>

            <div class="col-sm-2">
                @component("components.form.input",[
                    'value' => isset(request()->from_date) ? date("Y/m/d", strtotime(request()->from_date)) : NULL,
                    'name' => 'from_date',
                    'label' => 'From date',
                    'class' => 'datepicker urlAddParameterFilterApply',
                    'autocomplete' => "off",
                    'placeholder' => 'Y/m/d',
                    'attributes' => 'data-provide=datepicker placeholder=00/00/0000'
                ])@endcomponent
            </div>

            <div class="col-sm-2">
                @component("components.form.input",[
                    'value' => isset(request()->to_date) ? date("Y/m/d", strtotime(request()->to_date)) : NULL,
                    'name' => 'to_date',
                    'label' => 'To date',
                    'class' => 'datepicker urlAddParameterFilterApply',
                    'autocomplete' => "off",
                    'placeholder' => 'Y/m/d',
                    'attributes' => 'data-provide=datepicker placeholder=00/00/0000'
                ])@endcomponent
            </div>
        </div>
        <div class="row">

            <div class="col-lg">
                <label>
                    <input type="checkbox" value="1" class="urlAddParameterFilterApply"
                           name="without_contract_start_date"
                           id="without_contract_start_date">
                    بدون تاریخ شروع قرارداد
                </label>
            </div>
            <div class="col-lg">
                <label>
                    <input type="checkbox" value="1" class="urlAddParameterFilterApply"
                           name="without_contract_end_date"
                           id="without_contract_end_date">
                    بدون تاریخ پایان قرارداد
                </label>
            </div>
            <div class="col-lg">
                <label>
                    <input type="checkbox" value="1" class="urlAddParameterFilterApply"
                           name="without_delivery_date_to_executive"
                           id="without_delivery_date_to_executive">
                    بدون تاریخ تحویل به تیم اجرا
                </label>
            </div>
            <div class="col-lg">
                <label>
                    <input type="checkbox" value="1" class="urlAddParameterFilterApply"
                           name="without_delivery_date_to_client"
                           id="without_delivery_date_to_client">
                    بدون تاریخ تحویل به کلاینت
                </label>
            </div>
            <div class="col-lg">
                <label>
                    <input type="checkbox" value="1" class="urlAddParameterFilterApply"
                           name="without_contract_renewal_end_date"
                           id="without_contract_renewal_end_date">
                    بدون تاریخ پایان تمدید قرارداد
                </label>
            </div>
        </div>
    </form>
</div>
