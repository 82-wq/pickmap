<div id="actions" class="row filter_box d-xs-block">
    <form action="{{ route('applies.index') }}" method="get">
        <div class="row mt-2">

        </div>
        <div class="row mt-2">
            <div class="col-md-2">
                <x-user-list class="urlAddParameterFilterApply" filter="true"/>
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

            <div class="col-sm-2">
                <x-user-list-by-role-select
                    name="execution_id"
                    id="execution_id"
                    title="Choose expert"
                    class="urlAddParameterFilterApply"
                    selected="{{ old('execution_id',request()->get('execution_id','')) }}"
                    :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
            </div>
            <div class="col-md-2">
                <x-visa-list-group class="urlAddParameterFilterApply" id="apply_filter_visa_id" filter="true"/>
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
            <div class="col">
                @component('components.form.select',[
                    'name' => 'contract_package_id',
                    'id' => 'contract_package_id_filter',
                    'label' => 'Contract package',
                    'class' => ' urlAddParameterFilterApply '
                    ])@endcomponent
            </div>

            <div class="col">
                @component('components.form.select',[
                    "items" => \App\Constants\ApplyConstant::WithOut,
                    "filter" => true,
                    "itemsKeyValue" => true,
                    "label" => "Filter with",
                    "name" => "with_out",
                    "id" => "with_out",
                    "class" => "urlAddParameterFilterApply ",
                    "selected" => request()->get('with_out',''),
                ])@endcomponent
            </div>
            <div class="col">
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
    </form>
</div>
