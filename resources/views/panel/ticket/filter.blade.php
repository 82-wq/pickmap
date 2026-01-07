<div id="actions" class="row filter_box" xmlns="">
    <div>
        <div class="row justify-content-end">
            <div class="col-md-6">
                <div class="d-flex  justify-content-end gap-2">
                    <a href="{{ route('tickets.index') }}" title="حذف فیلتر ها"
                       class="btn btn-outline-danger">
                        <i class="fa fa-trash-alt"></i>
                    </a>
                    <button onclick="reloadingMessages();" class="btn border-primary btn-soft-primary">
                        <i class="mdi mdi-refresh"></i>
                        <span class="reloadingMessages d-none"><x-spinner-15px color="text-primary"/></span>
                    </button>
                    <button type="button" class="btn border-primary btn-primary font-12"
                            data-bs-target="#createTicketModal"
                            data-id="0" data-bs-toggle="modal">
                        {{ __("Create new ticket") }}
                    </button>
                </div>
            </div>
        </div>
        <div class="row  pb-2 pt-2">

            <div class="col-md-3 ">
                <x-user-list class="urlAddParameterFilterTicket" filter="true" :required="false"/>
            </div>
            <div class="col-md-3 position-relative">
                @component('components.form.input',[
                    'name' => 'search',
                    'label' => 'عنوان تیکت',
                    'class' => 'SetSearchAndReload',
                    'placeholder' => 'جستجو عنوان/شماره تیکت',
                    'attributes' => ' oninput=delayToRun(function(){SetSearchAndReload()},1000); ',
                    'dir' => 'rtl',
                    'styleFormGroup' => 'margin-bottom:0px!important;',
                    'value' => request()->get('search','')
                ])@endcomponent
{{--                <select name="search_in" id="search_in" class="search_in_select urlAddParameterFilterTicket">--}}
{{--                    <option value="title">عنوان</option>--}}
{{--                    <option value="messages">پیام ها</option>--}}
{{--                </select>--}}
            </div>
            <div class="col-md-2 mb-2">
                @component('components.form.select',[
                    'items' => \App\Constants\TicketConstant::StatusKeyValue,
                    'itemsKeyValue' => true,
                    'filter' => true,
                    'label' => 'Status',
                    'name' => 'status',
                    'class' => 'urlAddParameterFilterTicket ',
                    "styleFormGroup"=>'margin-bottom:0px!important;',
                    'selected' => request()->get('status','')
                ])@endcomponent
            </div>
            <div class="col-md-2 mb-2">
                @component('components.form.select',[
                    'items' => [1=>__("Pined"),0=>__("Not pin")],
                    'itemsKeyValue' => true,
                    'filter' => true,
                    'label' => 'Is pin',
                    'name' => 'is_pin',
                    'class' => 'urlAddParameterFilterTicket ',
                    "styleFormGroup"=>'margin-bottom:0px!important;',
                     'selected' => request()->get('is_pin','')
                ])@endcomponent
            </div>

            {{--                    @hasrole('ticketAll')--}}
            <div class="col-md-2">
                @component('components.form.select',[
                    'items' => \App\Constants\TicketConstant::Departments,
                    'filter' => true,
                    'label' => 'Department',
                    'name' => 'department',
                    'class' => 'urlAddParameterFilterTicket ',
                    "styleFormGroup"=>'margin-bottom:0px!important;',
                     'selected' => request()->get('department','')
                ])@endcomponent
            </div>
            {{--                    @endhasrole--}}

            <div class="col-md-2">
                @component('components.form.select',[
                    "items" => \App\Constants\ApplyConstant::statusKeyValue,
                    "itemsKeyValue" => true,
                    "filter" => true,
                    "translate" => false,
                    "label" => "File Status",
                    "name" => "apply_status",
                    "class" => "urlAddParameterFilterTicket ",
                    "selected" => request()->get('apply_status',''),
                ])@endcomponent
            </div>
            <div class="col-md-2">
                <x-visa-list class="urlAddParameterFilterTicket" :filter="true" id="visa_id" name="visa_id"/>
            </div>
            <div class="col-md-2">
                <label class="d-flex justify-content-start gap-2 align-items-center">
                    مرحله
                    <span class="loadingModal_VisaSelect d-none"><x-spinner-15px color="text-primary"/></span>
                </label>
                <select class="form-control urlAddParameterFilterTicket select2" name="label_id" id="label_id">
                </select>
            </div>
            @hasrole(['superAdmin','admin','ticketAll','ticketFinancialAll','ticketExecutiveAll','ticketSkillAll','ticketStudentAll'])
            <div class="col-md-3">
                <x-user-list-by-role-select
                    name="operator_id"
                    id="operator_id"
                    title="Choose operator"
                    class="urlAddParameterFilterTicket"
                    selected="{{ old('operator_id',request()->get('operator_id','')) }}"
                    :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
            </div>
            @endhasrole

            <div class="col-md-3">
                <x-user-list-by-role-select
                    name="user_id_have_message_in_tickets"
                    id="user_id_have_message_in_tickets"
                    title="Message sender"
                    class="urlAddParameterFilterTicket"
                    selected="{{ old('user_id_have_message_in_tickets',request()->get('user_id_have_message_in_tickets','')) }}"
                    :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
            </div>

        </div>
    </div>
</div>


@push('js')
    <script>
        $("select#visa_id").on('change', function (event) {
            let visa_id = $(".filter_box").find("select#visa_id").val();
            let URL = `{{ url('/') }}/api/panel/v3/visa-labels?visa_id=${visa_id}`;
            urlAddParameter('label_id', '');
            openLoading(true, 'loadingModal_VisaSelect');
            ajaxSender(URL, 'get', 'get', '', function (res) {
                let data = res.data;
                $(".filter_box").find("select#label_id").html(generateLabelList(data ? data : [])).select2();
                openLoading(false, 'loadingModal_VisaSelect');

                function generateLabelList(data) {
                    let row = `<option value="">{{ __("No one") }}</option>`;
                    if (data.length > 0) {
                        $.each(data, function (key, value) {
                            row += `<option value="${value.id}">${value?.full_name}</option>`;
                        });
                    }
                    return row;
                }
            });
        });
    </script>
@endpush
