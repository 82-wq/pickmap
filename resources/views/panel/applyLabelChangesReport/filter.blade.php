<div id="actions" class="row filter_box" xmlns="">
    <form action="#" method="get">
        <div class="row">
            <div class="col-md-2">
                <x-user-list class="urlAddParameter" filter="true"/>
            </div>
            <div class="col-sm-2">
                <x-visa-list :filter="True" class="urlAddParameter"
                             :selected="(request()->get('visa_id')??'')"/>
            </div>
            <div class="col-sm-2">
                @component('components.form.select',[
                    "items" => [],
                    "filter" => true,
                    "label" => "Label",
                    "name" => "label_id",
                    "id" => "label_id",
                    "class" => "urlAddParameter label_id",
                    "selected" => request()->get('label_id',''),
                ])@endcomponent
            </div>

            <div class="col-md-2">
                <x-user-list-by-role-select
                    name="operator_id"
                    id="operator_id"
                    title="Choose operator"
                    class="urlAddParameter"
                    selected="{{ old('operator_id',request()->get('operator_id','')) }}"
                    :role="[\App\Constants\RoleConstant::SUPER_ADMIN,
                        \App\Constants\RoleConstant::ADMIN,
                        \App\Constants\RoleConstant::AUDIT_AGENT,
                        \App\Constants\RoleConstant::LAWYER_AGENT,
                        \App\Constants\RoleConstant::ACCOUNTANT_AGENT,
                        \App\Constants\RoleConstant::ACCOUNTANT_AGENT_888,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_888,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_188,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_888_Limit,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Skill,
                        \App\Constants\RoleConstant::executionAgent,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Skill_Student,
                        \App\Constants\RoleConstant::Operator_Skill,
                        \App\Constants\RoleConstant::Operator_Student,
                        \App\Constants\RoleConstant::Operator_skill_and_student,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Student,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Skill_Operator,
                        \App\Constants\RoleConstant::EXECUTION_AGENT_Student_Operator,
                        ]"/>
            </div>
            <div class="col">
                    @component('components.form.input',[
                            "name" => 'created_at_from',
                            "label" => 'From date',
                            "type" => 'date',
                            "class" => ' urlAddParameter ',
                    ])@endcomponent
            </div>
            <div class="col">
                    @component('components.form.input',[
                            "name" => 'created_at_to',
                            "label" => 'To date',
                            "type" => 'date',
                            "class" => ' urlAddParameter ',
                    ])@endcomponent
            </div>
            <div class="col text-start" dir="ltr">
                <label class="d-block">‌</label>
                <a href="{{ MakeFilterDeleteUrl('apply-label-changes-report','apply') }}"
                   class="btn btn-outline-danger">
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </form>
</div>

@push('js')
    <script>
        var Apply_ID = 0;
        var Visa_ID = "{{request()->get('visa_id','')}}";
        var User_ID = 0;
        {{--var Label_ID = "{{request()->get('label_id','')}}";--}}
        $(document).ready(function () {
            $("select#visa_id").val(Visa_ID).change().select2()
        });

        $("select#visa_id").on("change", function (event) {
            $("select#label_id").val('').change().select2()
            let visa_id = $(this).val();
            let label = $("select#label_id");
            let url = "{{ route('labels.list') }}?visa_id=" + visa_id;
            let parameter = 'visa_id=' + visa_id;
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response;
                let row = '';
                row += '<option value="">{{ __("All items") }}</option>';
                if(visa_id!=''){
                    $.each(data, function (key, value) {
                        row += '<option value="' + value.id + '" style="background-color: ' + value.bg_color + '; color: ' + value.text_color + '">' + value.full_name + '</option>';
                    });
                }
                label.html(row).select2();
            })
        });
    </script>
@endpush
