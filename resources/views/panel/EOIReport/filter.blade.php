<div id="actions" class="row filter_box" xmlns="">
    <div class="row">
        <div class="col-md-2">
            <x-user-list class="urlAddParameterFilterEOIReport" filter="true"/>
        </div>
        <div class="col-md-2">
            <x-user-list-by-role-select
                name="operator_id"
                id="invitation_operator_idFilter"
                title="Invitation operator"
                class="urlAddParameterFilterEOIReport "
                selected="{{ old('operator_id',request()->get('operator_id','')) }}"
                :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
        </div>
        <div class="col-md-2">
            <x-a-u-dstates name="state_id" id="stateFilter" label="State"  class="urlAddParameterFilterEOIReport " :filter="true"/>
        </div>
        <div class="col-md-1">
            @component('components.form.select',[
                "items" => \App\Constants\InvitationsConstant::SubclassKeyValue,
                'itemsKeyValue' => true,
                "label" => "Subclass",
                "name" => "subclass",
                "id" => "subclassFilter",
                'filter' => true,
                "class" => "urlAddParameterFilterEOIReport ",
                "selected" => request()->get('subclass',''),
            ])@endcomponent
        </div>

        <div class="col-sm-2">
            @component('components.form.select',[
                    'items'=> [
                        'created_at' => __("Created at"),
                        'updated_at' => __("Last updated"),
                        ],
                    'itemsKeyValue' => true,
                    'name' => 'date_type',
                    "id" => "date_type",
                    "class" => "urlAddParameterFilterEOIReport",
                    'pleasechoose' => 'Please Choose',
                    'label' => 'فیلتر بر اساس',
                    'selected' => request()->get('date_type','')
                ])@endcomponent
        </div>

        <div class="col-sm-2 col-lg">
            @component("components.form.input",[
                'value' => isset(request()->from_date) ? date("Y/m/d", strtotime(request()->from_date)) : NULL,
                'name' => 'from_date',
                'label' => 'From date',
                'class' => 'datepicker urlAddParameterFilterEOIReport',
                'autocomplete' => "off",
                'placeholder' => 'Y/m/d',
                'attributes' => 'data-provide=datepicker placeholder=00/00/0000'
            ])@endcomponent
        </div>

        <div class="col-sm-2  col-lg">
            @component("components.form.input",[
                'value' => isset(request()->to_date) ? date("Y/m/d", strtotime(request()->to_date)) : NULL,
                'name' => 'to_date',
                'label' => 'To date',
                'class' => 'datepicker urlAddParameterFilterEOIReport',
                'autocomplete' => "off",
                'placeholder' => 'Y/m/d',
                'attributes' => 'data-provide=datepicker placeholder=00/00/0000'
            ])@endcomponent
        </div>
    </div>
</div>
