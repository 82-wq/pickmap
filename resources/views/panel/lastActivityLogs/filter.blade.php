<div id="actions" class="row filter_box" xmlns="">
    <div>
        <div class="row justify-content-end">
            <div class="col-md-6">
                <div class="d-flex  justify-content-end gap-2">
                    <a href="{{ route('last-activity-logs.index') }}" title="حذف فیلتر ها"
                       class="btn btn-outline-danger">
                        <i class="fa fa-trash-alt"></i>
                    </a>
                    <button onclick="GetLogList(1);" class="btn border-primary btn-soft-primary">
                        <i class="mdi mdi-refresh"></i>
                        <span class="reloadingMessages d-none"><x-spinner-15px color="text-primary"/></span>
                    </button>
                </div>
            </div>
        </div>
        <div class="row  pb-2 pt-2">
                    <div class="col-md-2 ">
                        <x-user-list class="urlAddParameterFilterLog" filter="true" :required="false"/>
                    </div>

                    <div class="col-md-2 ">
                        <x-user-list-by-role-select
                            name="user_id"
                            id="user_id2"
                            title="Choose operator"
                            class="urlAddParameterFilterLog"
                            selected="{{ old('user_id',request()->get('user_id','')) }}"
                            :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                    </div>

                    <div class="col-md-2 mb-2">
                        @component('components.form.select',[
                            'items' => ['GET','POST','PATCH'],
                            'filter' => true,
                            'label' => 'Method',
                            'name' => 'method',
                            'translate' => false,
                            'class' => 'urlAddParameterFilterLog ',
                            "styleFormGroup"=>'margin-bottom:0px!important;',
                            'selected' => request()->get('method'),

                        ])@endcomponent
                    </div>
                    <div class="col-md-2 mb-2">
                        @component('components.form.select',[
                            'items' => ['DESC'=>__("Newest"),'ASC'=>__("Oldest")],
                            'itemsKeyValue' => true,
                            'filter' => true,
                            'label' => 'Sort by',
                            'name' => 'order_by',
                            'translate' => false,
                            'class' => 'urlAddParameterFilterLog ',
                            "styleFormGroup"=>'margin-bottom:0px!important;',
                            'selected' => request()->get('order_by'),
                        ])@endcomponent
                    </div>



        </div>
    </div>
</div>


