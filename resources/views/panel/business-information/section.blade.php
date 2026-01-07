@push('css')
    <style>
        .company_information_shareholder_number {
            height: 30px;
            width: 30px;
            display: inline-block;
            background: #f3f7f9;
            border-radius: 100%;
            border: 1px solid #ddd;
            text-align: center;
            align-content: center;
            z-index: 10;
        }

        .company_information_shareholder_number.linebefore:before {
            content: ' ';
            /* background: #f3f7f9; */
            width: 3px;
            height: 39px;
            position: absolute;
            top: -40px;
            z-index: 1;
            border-right: 5px dashed #f3f7f9;
        }

        /*.h-scale-03,.h-scale-02{*/
        /*    transform: scale(1);*/
        /*}*/
        .h-scale-03:hover {
            transform: scale(1.3) !important;
        }

        .h-scale-02:hover {
            transform: scale(1.2) !important;
        }

        .h-scale-01:hover {
            transform: scale(1.1) !important;
        }

        .businessInformationBoxActive:hover {
            background: #f5f9f9 !important;
            transition: all ease 0.5s;
        }

        .businessInformationBoxActive:hover .ribbon {
            transform: scale(1.1) !important;
        }

        .state_requirements_link_tag_after_show {
            position: absolute !important;
            background: none !important;
            right: 0 !important;
            border: none !important;
            font-size: 18px !important;
        }
        .timeStyle div.input-group{

        }
        .timeStyle input{
            border-radius: 15px 0px 0px 15px !important;
        }
        .timeStyle div.input-group-text {
            border-radius: 0px 15px 15px 0px !important;
        }
    </style>
@endpush

<form action="#" method="post" class="card  pt-4" id="businessInformation">
    @csrf
    <input type="hidden" name="id" id="id" value="0">
    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" dir="ltr">
        <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">
            Visa 188 Info
            <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative ">
            <div class="col-md-12 mb-3">
                <div class="form-check form-check-inline" style="margin: 0;">
                    <input class="form-check-input" name="main_application_188" style="float: left;
    margin: 0 10px 0;" id="main_application_188" type="checkbox">
                    <label class="m-0" for="main_application_188">Main applicant 188</label>
                </div>
            </div>
            <div class="col-md-4">
                @component('components.form.input',[
                    'label' => '188 invitation date',
                    'type' => 'text',
                    'name' => 'invitation_date_188',
                    'class' => 'datepicker',
                    'attributes' => 'data-provide=datepicker '
                ])@endcomponent
            </div>
            <div class="col-md-4">
                @component('components.form.input',[
                    'label' => '188 lodge date',
                    'type' => 'text',
                    'name' => 'lodge_date_188',
                    'class' => 'datepicker',
                    'attributes' => 'data-provide=datepicker '
                ])@endcomponent
            </div>
            <div class="col-md-4">
                @component('components.form.input',[
                    'label' => 'First Arrival to state',
                    'type' => 'text',
                    'class' => 'datepicker',
                    'name' => 'first_arrival_to_state',
                    'attributes' => 'data-provide=datepicker '
                ])@endcomponent
            </div>
            <div class="col-md-4">
                @component('components.form.input',[
                    'label' => 'Date of Grant',
                    'type' => 'text',
                    'name' => 'date_of_grant',
                    'class' => 'datepicker',
                    'attributes' => 'data-provide=datepicker '
                ])@endcomponent
            </div>
            <div class="col-md-4">
                @component('components.form.input',[
                    'label' => 'Length of stay',
                    'name' => 'length_of_stay',
                    'type' => 'text',
                    'class' => 'datepicker',
                    'attributes' => 'data-provide=datepicker '
                ])@endcomponent
            </div>
            <div class="col-md-4" dir="ltr">
                <x-a-u-dstates name="nominated_by" id="nominated_by" label="Nominated by" dir="ltr"/>
            </div>
            <div class="col-md-12">
                @component('components.form.input',[
                    'label' => 'State requirements link',
                    'name' => 'state_requirements_link',
                    'class' => 'rounded-3',
                    'inputStyle' => 'padding-right:45px!important; ',
                    'inputGroup' => true,
                    'inputAppend' => true,
                    'inputAppendClass' => 'd-none',
                    'inputAppendId' => 'state_requirements_link_tag',
                ])@endcomponent
            </div>
            <div class="col-md-6">
                @component('components.form.input',[
                    'label' => 'EOI date',
                    'name' => 'eoi_date',
                    'class' => 'datepicker',
                    'type' => 'text',
                    'attributes' => 'data-provide=datepicker '
                ])@endcomponent
            </div>
            <div class="col-md-6">
                @component('components.form.select',[
                   'items' => \App\Constants\BusinessInformationConstant::State_status,
                   'label' => 'State status',
                   'name' => 'state_status'
               ])@endcomponent
            </div>
            <div class="col-md-12">
                @component('components.form.input',[
                    'label' => 'Documents link',
                    'name' => 'document_link',
                    'class' => 'rounded-3',
                    'inputStyle' => 'padding-right:45px!important; ',
                    'inputGroup' => true,
                    'inputAppend' => true,
                    'inputAppendClass' => 'd-none',
                    'inputAppendId' => 'document_link_tag',
                ])@endcomponent
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="form-check form-check-inline" style="margin: 0;">
                    <input class="form-check-input" name="is_visa_188_ext_visa_holder" style="float: left;
    margin: 0 10px 0;" id="is_visa_188_ext_visa_holder" type="checkbox" >
                    <label class="m-0" for="is_visa_188_ext_visa_holder">188 EXT Visa Holder</label>
                </div>
            </div>
            <div class="col-md-4">
                @component('components.form.input',[
                    'label' => '188 EXT visa grant date',
                    'type' => 'text',
                    'name' => 'visa_188_ext_visa_grant_date',
                    'class' => 'datepicker',
                    'attributes' => 'data-provide=datepicker'
                ])@endcomponent
            </div>
            <div class="col-md-4">
                @component('components.form.input',[
                    'label' => '188 EXT visa expiry date',
                    'type' => 'text',
                    'name' => 'visa_188_ext_visa_expiry_date',
                    'class' => 'datepicker',
                    'attributes' => 'data-provide=datepicker'
                ])@endcomponent
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <button class="btn btn-primary waves-effect width-md waves-light" onclick="SaveBusinessInformation();"
                        type="button">
                    Save And Update
                    <span class="loading d-none"><x-spinner-15px color="text-white"/></span>
                </button>
            </div>
        </div>
    </div>

    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" dir="ltr">
        <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">
            Company Information
            <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative pe-2 " id="CompanyInformationRows">

        </div>
        <div class="row " id="CompanyInformationAddSection">
            <div class="col-md-12 d-flex justify-content-end">
                <button class="btn btn-soft-primary waves-effect width-md waves-light"
                        id="CompanyInformationAddBTN"
                        data-bs-target="#companyInformationEditModal"
                        data-bs-toggle="modal"
                        data-business-information-id="0"
                        data-id="0" type="button">
                    Add new item
                </button>
            </div>
        </div>
    </div>
    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" dir="ltr">
        <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">
            Business Name Information
            <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative pe-2 " id="BusinessNameInformationRows"></div>

        <div class="row " id="BusinessNameInformationAddSection">
            <div class="col-md-12 d-flex justify-content-end">
                <button class="btn btn-soft-primary waves-effect width-md waves-light"
                        id="BusinessNameInformationAddBTN"
                        data-bs-target="#businessNameInformationEditModal"
                        data-bs-toggle="modal"
                        data-business-information-id="0"
                        data-id="0" type="button">
                    Add new item
                </button>
            </div>
        </div>
    </div>

    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" dir="ltr">
        <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">
            Business Acquisition
            <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative ">
            <div class="col-md-6">
                @component('components.form.select',[
                   'items' => \App\Constants\BusinessInformationConstant::Business_type,
                   'label' => 'Business type',
                   'name' => 'business_type'
               ])@endcomponent
            </div>
            <div class="col-md-6">
                @component('components.form.input',[
                    'label' => 'Date of commencement',
                    'name' => 'business_acquisition_date_of_commencement',
                    'type' => 'text',
                    'class' => 'datepicker',
                    'attributes' => 'data-provide=datepicker ',
                ])@endcomponent
            </div>
            <div class="col-md-6">
                @component('components.form.input',[
                    'label' => 'Price of purchase business',
                    'name' => 'price_of_purchase_business'
                ])@endcomponent
            </div>
            <div class="col-md-6">
                @component('components.form.input',[
                    'label' => 'Goodwill',
                    'name' => 'goodwill'
                ])@endcomponent
            </div>
            <div class="col-md-12">
                @component('components.form.input',[
                   'label' => 'Equipment',
                   'name' => 'equipment'
               ])@endcomponent
            </div>
            <div class="col-md-12">
                @component('components.form.input',[
                    'label' => 'Primary address of business',
                    'name' => 'business_acquisition_primary_address_of_business'
                ])@endcomponent
            </div>
            <div class="col-md-12">
                @component('components.form.textarea',[
                    'label' => 'Description ',
                    'rows' => 5,
                    'name' => 'business_acquisition_description'
                ])@endcomponent
            </div>

        </div>
        <div class="row">
            <div class="col-md-12">
                <button class="btn btn-primary waves-effect width-md waves-light" onclick="SaveBusinessInformation();"
                        type="button">
                    Save And Update
                    <span class="loading d-none"><x-spinner-15px color="text-white"/></span>
                </button>
            </div>
        </div>
    </div>
    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" dir="ltr">
        <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">
            Lease Agreement
            <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative ">
            <div class="col-md-6">
                @component('components.form.input',[
                    'label' => 'Tenant',
                    'name' => 'tenant'
                ])@endcomponent
            </div>
            <div class="col-md-6">
                @component('components.form.input',[
                    'label' => 'Term of the lease',
                    'name' => 'term_of_the_lease'
                ])@endcomponent
            </div>
            <div class="col-md-6">
                @component('components.form.input',[
                    'label' => 'Date of commencement',
                    'name' => 'lease_agreement_date_of_commencement',
                    'type' => 'text',
                    'class' => 'datepicker',
                    'attributes' => 'data-provide=datepicker ',
                ])@endcomponent
            </div>
            <div class="col-md-6">
                @component('components.form.input',[
                    'label' => 'Lease expire date',
                    'name' => 'lease_expire_date',
                     'type' => 'text',
                    'class' => 'datepicker',
                    'attributes' => 'data-provide=datepicker ',
                ])@endcomponent
            </div>
            <div class="col-md-12">
                @component('components.form.input',[
                    'label' => 'Primary address of business',
                    'name' => 'lease_agreement_primary_address_of_business'
                ])@endcomponent
            </div>

            <div class="col-md-12">
                @component('components.form.textarea',[
                    'label' => 'Description ',
                    'rows' => 5,
                    'name' => 'lease_agreement_description'
                ])@endcomponent
            </div>

        </div>
        <div class="row">
            <div class="col-md-12">
                <button class="btn btn-primary waves-effect width-md waves-light" onclick="SaveBusinessInformation();"
                        type="button">
                    Save And Update
                    <span class="loading d-none"><x-spinner-15px color="text-white"/></span>
                </button>
            </div>
        </div>
    </div>

    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" dir="ltr">
        <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">
            Business Start Operation
            <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative pe-2 " id="BusinessStartOperatingRows"></div>

        <div class="row " id="BusinessStartOperatingAddSection">
            <div class="col-md-12 d-flex justify-content-end">
                <button class="btn btn-soft-primary waves-effect width-md waves-light"
                        id="BusinessStartOperatingAddBTN"
                        data-bs-target="#businessStartOperatingEditModal"
                        data-bs-toggle="modal"
                        data-business-information-id="0"
                        data-id="0" type="button">
                    Add new item
                </button>
            </div>
        </div>
    </div>

    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" dir="ltr">
        <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">
            Employee’s Requirements
            <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative ">
            <div class="col-md-12">
                @component('components.form.select',[
                    'items' => \App\Constants\BusinessInformationConstant::Plan_to_apply,
                     'translate' => false,
                    'label' => 'Plan to apply',
                    'name' => 'plan_to_apply'
                ])@endcomponent
            </div>
            <div class="col-md-6 d-none">
                @component('components.form.select',[
                    'items' => \App\Constants\BusinessInformationConstant::Employee_status,
                    'translate' => false,
                    'label' => 'Employee status',
                    'name' => 'employee_status'
                ])@endcomponent
            </div>
            <div class="col-md-6 d-none">
                @component('components.form.input',[
                    'label' => 'Net assets',
                    'name' => 'net_assets'
                ])@endcomponent
            </div>
            <div class="col-md-6 d-none">
                @component('components.form.input',[
                    'label' => 'Number of employees',
                    'type' => 'number',
                    'name' => 'number_of_employees',
                ])@endcomponent
            </div>
            <div class="col-md-12 mb-3 d-none">
                <div class="form-check form-check-inline" style="margin: 0;">
                    <input class="form-check-input" name="state_employee_requirement" style="float: left;
    margin: 0 10px 0;" id="state_employee_requirement" type="checkbox">
                    <label class="m-0" for="state_employee_requirement">State employee requirement</label>
                </div>
            </div>
            <div class="col-md-12">
                @component('components.form.textarea',[
                    'label' => 'Description ',
                    'rows' => 8,
                    'name' => 'employee_requirement_description',
                ])@endcomponent
            </div>

        </div>
        <div class="row">
            <div class="col-md-12">
                <button class="btn btn-primary waves-effect width-md waves-light" onclick="SaveBusinessInformation();"
                        type="button">
                    Save And Update
                    <span class="loading d-none"><x-spinner-15px color="text-white"/></span>
                </button>
            </div>
        </div>
    </div>
    <div class="card-body border rounded-3 mx-3 my-4 pt-4 pb-0 px-4 position-relative" dir="ltr">
        <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">
            Additional Information
            <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative ">
            <div class="col-md-12">
                @component('components.form.textarea',[
                    'placeholder' => ' Write additional information ...',
                    'name' => 'additional_information',
                    'rows' => 10
                ])@endcomponent
            </div>

        </div>
    </div>
    <div class="card-body border rounded-3 mx-3 my-4 pt-4 pb-0 px-4 position-relative" dir="ltr">
        <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">
            Migration Agent Comments
            <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative ">
            <div class="col-md-6">
                @component('components.form.textarea',[
                    'placeholder' => 'Write ...',
                    'name' => 'migration_agent_comment_1',
                    'label' => 'Migration agent comment 1',
                    'rows' => 40
                ])@endcomponent
            </div>
            <div class="col-md-6">
                @component('components.form.textarea',[
                    'placeholder' => 'Write ...',
                    'name' => 'migration_agent_comment_2',
                    'label' => 'Migration agent comment 2',
                    'rows' => 40
                ])@endcomponent
            </div>

        </div>
        <div class="row ">
            <div class="col-12 mb-3">
                <div class="col-md-12 d-flex justify-content-start">
                    <button class="btn btn-soft-primary waves-effect width-md waves-light"
                            id="migrationAgentCommentAddBTN"
                            data-bs-target="#migrationAgentCommentEditModal"
                            data-bs-toggle="modal"
                            data-business-information-id="0"
                            data-id="0" type="button">
                        Add new note
                    </button>
                    <span class="reloadingMigrationAgentComment d-none"><x-spinner-15px color="text-primary"/></span></h3>
                </div>
            </div>
            <div class="col-12">
                <table id="MigrationAgentCommentTable" class="table table-border table-hover ">
                    <thead>
                        <tr>
                            <th>Subject</th>
{{--                            <th>Department</th>--}}
                            <th>Duration (minute)</th>
                            <th>Creator</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="MigrationAgentCommentTable-Body">

                    </tbody>
                </table>
            </div>
            <div class="col-12 px-0 pb-3">
                <div class="page-options d-flex flex-wrap align-items-center mt-2">
                    <div class="flex-fill">
                        <ul class="pagination pagination-success mb-0 simple-pagination pe-2"
                            id="pagination"></ul>
                    </div>
                    <div id="numberResult"></div>
                    <div class="d-flex gap-2">
                        <label for="limit"></label>
                        @component('components.form.select',[
                            "items" => [5,10,20,30,40,50,100,200,500],
                            "name" => "limit",
                            "id" => "limit",
                            "class" => "urlAddParameterFilterMigrationAgentComment ",
                            "selected" => request()->get('limit','10'),
                        ])@endcomponent
                        <style>
                            .page-options .form-group {
                                margin-bottom: 0 !important;
                            }
                        </style>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body mx-3 mt-0 my-4 p-0 px-0 position-relative">
        <div class="row">
            <div class="col-md-12">
                <button class="btn btn-primary waves-effect width-md waves-light" onclick="SaveBusinessInformation();"
                        type="button">
                    Save And Update
                    <span class="loading d-none"><x-spinner-15px color="text-white"/></span>
                </button>
            </div>
        </div>
    </div>
</form>

@include('panel.business-information.companyInformationEditModal')
@include('panel.business-information.businessNameInformationEditModal')
@include('panel.business-information.businessStartOperatingEditModal')
@include('panel.business-information.migrationAgentCommentEditModal')

@push('js')
    <script>
        let BusinessInformationParent = $("#businessInformation");
        let APPLY_ID = '{{ request()->get('apply_id',isset($apply)?$apply->id:NULL) }}';
        let USER_ID = '{{ request()->get('user_id',isset($apply)?$apply->user_id:NULL) }}';
        let VISA_ID = '{{ request()->get('visa_id',isset($apply)?$apply->visa_id:NULL) }}';
        // let BusinessInformationFormMode = 'STORE';
        let BusinessInformationID = 0;
        let limit = "{{ request()->get('limit','10') }}";
        $(document).ready(function () {
            setTimeout(function() {
                GetBusinessInformationData();
            }, 1000);

            // $('.datepicker').datepicker({
            //     format: "yyyy/mm/dd",
            //     todayHighlight: true,
            //     orientation: "bottom",
            //     autoclose: true,
            // });
            //
            // $.fn.datepicker.defaults.format = "yyyy/mm/dd";
        });
        $('.urlAddParameterFilterMigrationAgentComment').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            FetchMigrationAgentComments(1);
        });
        $('input#is_visa_188_ext_visa_holder').change(function (e) {
            if (BusinessInformationParent.find("input#is_visa_188_ext_visa_holder").is(":checked")) {
                BusinessInformationParent.find("input#visa_188_ext_visa_grant_date").prop("disabled", false);
                BusinessInformationParent.find("input#visa_188_ext_visa_expiry_date").prop("disabled", false);
            } else {
                BusinessInformationParent.find("input#visa_188_ext_visa_grant_date").prop("disabled", true);
                BusinessInformationParent.find("input#visa_188_ext_visa_expiry_date").prop("disabled", true);  BusinessInformationParent.find("input#visa_188_ext_visa_grant_date").val("");
                BusinessInformationParent.find("input#visa_188_ext_visa_expiry_date").val("");
            }

        });

        function GetBusinessInformationData() {
            let URL = `{{url('/')}}/api/panel/v1/apply/${APPLY_ID}/business-information`;
            let DATA = `&apply_id=${APPLY_ID}`;
            openLoading(true);
            ajaxSender(URL, 'get', 'get', DATA, function (res) {
                openLoading(false);
                BusinessInformationParent.find("input#id").val('0');
                BusinessInformationParent.find("#CompanyInformationAddSection").addClass('d-none');
                BusinessInformationParent.find("#BusinessNameInformationAddSection").addClass('d-none');
                BusinessInformationParent.find("#BusinessStartOperatingAddSection").addClass('d-none');
                if (res.data) {
                    BusinessInformationParent.find("#CompanyInformationAddSection").removeClass('d-none');
                    BusinessInformationParent.find("#BusinessNameInformationAddSection").removeClass('d-none');
                    BusinessInformationParent.find("#BusinessStartOperatingAddSection").removeClass('d-none');
                    FetchData(res.data);
                    BusinessInformationID = res?.data?.id;
                    FetchMigrationAgentComments(1);
                }
            });

            function FetchData(data) {
                BusinessInformationParent.find("#CompanyInformationAddBTN").attr('data-business-information-id', data.id);
                BusinessInformationParent.find("#BusinessNameInformationAddBTN").attr('data-business-information-id', data.id);
                BusinessInformationParent.find("#BusinessStartOperatingAddBTN").attr('data-business-information-id', data.id);
                BusinessInformationParent.find("#migrationAgentCommentAddBTN").attr('data-business-information-id', data.id);

                BusinessInformationParent.find("input#id").val(data.id);
                BusinessInformationParent.find("input#invitation_date_188").val(changeDateFormat(data.invitation_date_188));
                BusinessInformationParent.find("input#lodge_date_188").val(changeDateFormat(data.lodge_date_188));
                BusinessInformationParent.find("input#first_arrival_to_state").val(data.first_arrival_to_state);
                BusinessInformationParent.find("input#date_of_grant").val(data.date_of_grant);
                BusinessInformationParent.find("input#length_of_stay").val(data.length_of_stay);
                BusinessInformationParent.find("select#nominated_by").val(data.nominated_by).change();
                BusinessInformationParent.find("input#state_requirements_link").val(data.state_requirements_link);
                if (data.state_requirements_link != null) {
                    let Atag = `<a target="_blank" href="${data.state_requirements_link}">(Click here to open the link)</a>`
                    BusinessInformationParent.find("#state_requirements_link-alert-text").html(Atag);
                    let ITag = `<a target="_blank" href="${data.state_requirements_link}"><i class="fas fa-external-link-alt"></i></a>`;
                    BusinessInformationParent.find("#state_requirements_link_tag").removeClass('d-none').addClass('state_requirements_link_tag_after_show').html(ITag);
                }
                BusinessInformationParent.find("input#document_link").val(data.document_link);
                if (data.document_link != null) {
                    let Btag = `<a target="_blank" href="${data.document_link}">(Click here to open the link)</a>`
                    BusinessInformationParent.find("#document_link-alert-text").html(Btag);
                    let CTag = `<a target="_blank" href="${data.document_link}"><i class="fas fa-external-link-alt"></i></a>`;
                    BusinessInformationParent.find("#document_link_tag").removeClass('d-none').addClass('state_requirements_link_tag_after_show').html(CTag);
                }

                BusinessInformationParent.find("input#eoi_date").val(data.eoi_date);
                BusinessInformationParent.find("select#state_status").val(data.state_status).change();

                BusinessInformationParent.find("select#business_type").val(data.business_type).change();
                BusinessInformationParent.find("input#business_acquisition_date_of_commencement").val(data.business_acquisition_date_of_commencement);
                BusinessInformationParent.find("input#price_of_purchase_business").val(data.price_of_purchase_business);
                BusinessInformationParent.find("input#goodwill").val(data.goodwill);
                BusinessInformationParent.find("input#equipment").val(data.equipment);
                BusinessInformationParent.find("input#business_acquisition_primary_address_of_business").val(data.business_acquisition_primary_address_of_business);
                BusinessInformationParent.find("textarea#business_acquisition_description").val(data.business_acquisition_description);

                BusinessInformationParent.find("input#tenant").val(data.tenant);
                BusinessInformationParent.find("input#term_of_the_lease").val(data.term_of_the_lease);
                BusinessInformationParent.find("input#lease_agreement_date_of_commencement").val(data.lease_agreement_date_of_commencement);
                BusinessInformationParent.find("input#lease_expire_date").val(data.lease_expire_date);
                BusinessInformationParent.find("input#lease_agreement_primary_address_of_business").val(data.lease_agreement_primary_address_of_business);
                BusinessInformationParent.find("textarea#lease_agreement_description").val(data.lease_agreement_description);
                if (data.state_employee_requirement == 1) {
                    BusinessInformationParent.find("input#state_employee_requirement").prop("checked", true);
                } else {
                    BusinessInformationParent.find("input#state_employee_requirement").prop("checked", false);
                }

                if (data.main_application_188 == 1) {
                    BusinessInformationParent.find("input#main_application_188").prop("checked", true);
                } else {
                    BusinessInformationParent.find("input#main_application_188").prop("checked", false);
                }

                if (data.is_visa_188_ext_visa_holder == 1) {
                    BusinessInformationParent.find("input#is_visa_188_ext_visa_holder").prop("checked", true);
                    BusinessInformationParent.find("input#visa_188_ext_visa_grant_date").prop("disabled", false);
                    BusinessInformationParent.find("input#visa_188_ext_visa_expiry_date").prop("disabled", false);
                    BusinessInformationParent.find("input#visa_188_ext_visa_grant_date").val(data?.visa_188_ext_visa_grant_date);
                    BusinessInformationParent.find("input#visa_188_ext_visa_expiry_date").val(data?.visa_188_ext_visa_expiry_date);
                } else {
                    BusinessInformationParent.find("input#is_visa_188_ext_visa_holder").prop("checked", false);
                    BusinessInformationParent.find("input#visa_188_ext_visa_grant_date").prop("disabled", true);
                    BusinessInformationParent.find("input#visa_188_ext_visa_expiry_date").prop("disabled", true);
                    BusinessInformationParent.find("input#visa_188_ext_visa_grant_date").val("");
                    BusinessInformationParent.find("input#visa_188_ext_visa_expiry_date").val("");
                }

                BusinessInformationParent.find("select#plan_to_apply").val(data.plan_to_apply).change();
                BusinessInformationParent.find("select#employee_status").val(data.employee_status).change();
                BusinessInformationParent.find("input#net_assets").val(data.net_assets);
                BusinessInformationParent.find("input#number_of_employees").val(data.number_of_employees);
                BusinessInformationParent.find("textarea#employee_requirement_description").val(data.employee_requirement_description);

                BusinessInformationParent.find("textarea#additional_information").val(data.additional_information);
                BusinessInformationParent.find("textarea#migration_agent_comment_1").val(data.migration_agent_comment_1);
                BusinessInformationParent.find("textarea#migration_agent_comment_2").val(data.migration_agent_comment_2);


                BusinessInformationParent.find("#CompanyInformationRows").html(GenerateCompanyInformationRows(data.company_information));
                BusinessInformationParent.find("#BusinessNameInformationRows").html(GenerateBusinessNameInformationRows(data.business_name_information));

                BusinessInformationParent.find("#BusinessStartOperatingRows").html(GenerateBusinessStartOperatingRows(data.business_start_operating));


            }

            function GenerateBusinessStartOperatingRows(data) {
                if (data.length == 0) return emptyList('{{__("Empty")}}');
                let row = '';
                data.map((item, key) => row += generateRow(item, key));
                return row;

                function generateRow(data, key) {
                    let DELETE_URL = `{{url('/')}}/api/panel/v1/business-start-operating/${data.id}`;
                    return `<div
                class="row card-body bg-light border rounded-3 position-relative ribbon-box pt-3 mb-3 businessInformationBoxActive transition_50 business-start-operating" id="business-start-operating-id${data.id}">

                <div class="col-3 pe-0">
                    <div class="ribbon ribbon-primary float-end rounded transition_50"
                         style="width: 100px;margin-left: -35px"> ${key + 1}
                    </div>
                </div>
                <div class="col-9">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="javascript:void(0)" class="d-inline-block font-18 transition_50 h-scale-03"
                            data-bs-target="#businessStartOperatingEditModal"
                        data-bs-toggle="modal"
                        data-id="${data.id}"
                        data-business-information-id="${data.business_information_id}" >
                            <i class="fe-edit "></i>
                        </a>
                        <a href="javascript:void(0)"
                           class="d-inline-block  text-danger  font-18 transition_50 h-scale-03" onclick="BusinessStartOperatingDELETE(this)"
                            data-href="${DELETE_URL}"
                            data-id="${data.id}" data-company-information-id="${data.business_information_id}">
                            <i class="fe-trash-2 "></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group " id="registration_date-form-group">
                        <label for="" class="mb-1 ">Business start operating</label>
                        <div class="">
                            <input type="text"
                                   class="form-control"
                                   value="${data.business_start_operating}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group " id="registration_date-form-group">
                        <label for="" class="mb-1 ">Settlement date</label>
                        <div class="">
                            <input type="text"
                                   class="form-control"
                                   value="${data.settlement_date??''}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group " id="registration_date-form-group">
                        <label for="" class="mb-1 ">First sale date</label>
                        <div class="">
                            <input type="text"
                                   class="form-control"
                                   value="${data.first_sale_date}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group " id="proposed_starting_date_of_the_first_year-form-group">
                        <label for="" class="mb-1 ">Proposed starting date of the first year</label>
                        <div class="">
                            <input type="text"
                                   class="form-control"
                                   value="${data.proposed_starting_date_of_the_first_year}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group " id="proposed_starting_date_of_the_first_year-form-group">
                        <label for="" class="mb-1 ">Starting the first year of business date</label>
                        <div class="">
                            <input type="text"
                                   class="form-control"
                                   value="${data.starting_the_first_year_of_business_date}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group " id="proposed_starting_date_of_the_first_year-form-group">
                        <label for="" class="mb-1 ">Starting the second year of business date</label>
                        <div class="">
                            <input type="text"
                                   class="form-control"
                                   value="${data.starting_the_second_year_of_business_date}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group " id="abn-form-group">
                        <label for="" class="mb-1 ">Company/Business name</label>
                        <div class="">
                            <input type="text"
                                   class="form-control"
                                   value="${data.company_name}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group " id="abn-form-group">
                        <label for="" class="mb-1 ">Business activity</label>
                        <div class="">
                            <textarea class="form-control rounded-3"
                                      disabled="disabled"
                                      rows="6"
                                      readonly="readonly">${data.business_activity}</textarea>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-2 ">
                        <label for="" class="mb-0 ">Description</label>
                        <div class="">
                            <textarea class="form-control rounded-3"
                                      disabled="disabled"
                                      rows="6"
                                      readonly="readonly">${data.description}</textarea>
                        </div>
                    </div>
                </div>
            </div>`;
                }
            }

            function GenerateBusinessNameInformationRows(data) {
                if (data.length == 0) return emptyList('{{__("Empty")}}');
                let row = '';
                data.map((item, key) => row += generateRow(item, key));
                return row;

                function generateRow(data, key) {
                    let DELETE_URL = `{{url('/')}}/api/panel/v1/business-name-information/${data.id}`;
                    return `<div
                class="row card-body bg-light border rounded-3 position-relative ribbon-box pt-3 mb-3 businessInformationBoxActive transition_50 business-name-information" id="business-name-information-id${data.id}">

                <div class="col-3 pe-0">
                    <div class="ribbon ribbon-primary float-end rounded transition_50"
                         style="width: 100px;margin-left: -35px"> Business ${key + 1}
                    </div>
                </div>
                <div class="col-9">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="javascript:void(0)" class="d-inline-block font-18 transition_50 h-scale-03"
                            data-bs-target="#businessNameInformationEditModal"
                        data-bs-toggle="modal"
                        data-id="${data.id}"
                        data-business-information-id="${data.business_information_id}" >
                            <i class="fe-edit "></i>
                        </a>
                        <a href="javascript:void(0)"
                           class="d-inline-block  text-danger  font-18 transition_50 h-scale-03" onclick="BusinessNameInformationDELETE(this)"
                            data-href="${DELETE_URL}"
                            data-id="${data.id}" data-company-information-id="${data.business_information_id}">
                            <i class="fe-trash-2 "></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group " id="company_name-form-group">
<div class="d-flex justify-content-between align-content-center">
                                        <label for="" class="mb-1 ">Business name</label>
                                        <div class="form-check form-check-inline">
                                            <label class="m-0" for="other_names_yes">Have registration name</label>
                                            <input class="form-check-input" type="checkbox" disabled ${data.have_registration_name == 1 ? 'checked=checked' : ''} >
                                        </div>
                                    </div>
                        <div class="">
                            <input type="text"
                                   class="form-control"
                                   value="${data.name}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group " id="registration_date-form-group">
                        <label for="" class="mb-1 ">Registration date</label>
                        <div class="">
                            <input type="text"
                                   class="form-control"
                                   value="${data.registration_date}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group " id="abn-form-group">
                        <label for="" class="mb-1 ">Company name</label>
                        <div class="">
                            <input type="text"
                                   class="form-control"
                                   value="${data.company_name}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group " id="abn-form-group">
                        <label for="" class="mb-1 ">Principal place of business</label>
                        <div class="">
                            <input type="text"
                                   class="form-control"
                                   value="${data.principal_place_of_business}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-2 ">
                        <label for="" class="mb-0 ">Business activity</label>
                        <div class="">
                            <textarea class="form-control rounded-3"
                                      disabled="disabled"
                                      rows="6"
                                      readonly="readonly">${data.business_activity}</textarea>
                        </div>
                    </div>
                </div>
            </div>`;
                }
            }


            function GenerateCompanyInformationRows(data) {
                if (data.length == 0) return emptyList('{{__("Empty")}}');
                let row = '';
                data.map((item, key) => row += generateRow(item, key));
                return row;

                function generateRow(data, key) {
                    let DELETE_URL = `{{url('/')}}/api/panel/v1/apply/${APPLY_ID}/business-information/${data.business_information_id}/company-information/${data.id}`;
                    return `<div
                class="row card-body bg-light border rounded-3 position-relative ribbon-box pt-3 mb-3 businessInformationBoxActive transition_50 company-inforamtion" id="company-information-id${data.id}">

                <div class="col-md-3 pe-0">
                    <div class="ribbon ribbon-primary float-end rounded transition_50"
                         style="width: 100px;margin-left: -35px"> Business ${key + 1}
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="javascript:void(0)" class="d-inline-block font-18 transition_50 h-scale-03"
                            data-bs-target="#companyInformationEditModal"
                        data-bs-toggle="modal"
                        data-id="${data.id}"
                        data-business-information-id="${data.business_information_id}" >
                            <i class="fe-edit "></i>
                        </a>
                        <a href="javascript:void(0)"
                           class="d-inline-block  text-danger  font-18 transition_50 h-scale-03" onclick="CompanyInformationDELETE(this)"
                            data-href="${DELETE_URL}"
                            data-id="${data.id}" data-company-information-id="${data.business_information_id}">
                            <i class="fe-trash-2 "></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group " id="company_name-form-group">
                        <label for="" class="mb-1 ">Company name</label>
                        <div class="">
                            <input type="text"
                                   class="form-control"
                                   value="${data.name}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group " id="abn-form-group">
                        <label for="" class="mb-1 ">ABN</label>
                        <div class="">
                            <input type="number"
                                   class="form-control"
                                   value="${data.abn}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group " id="registration_date-form-group">
                        <label for="" class="mb-1 ">Registration date</label>
                        <div class="">
                            <input type="text"
                                   class="form-control"
                                   value="${data.registration_date}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group " id="abn-form-group">
                        <label for="" class="mb-1 ">number of shares</label>
                        <div class="">
                            <input type="number"
                                   class="form-control"
                                   value="${data.number_of_shares}"
                                   disabled="disabled"
                                   readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="col-md-12 bg-white border rounded-3 overflow-hidden card-body mb-2 mx-2 ${data.company_information_shareholders.length == 0 ? 'd-none' : ''}"
                     id="company_information_shareholder">
                      ${generateCompanyInformationShareHolders(data.company_information_shareholders)}
                 </div>
                <div class="col-md-12">
                    <div class="mb-2 ">
                        <label for="" class="mb-0 ">Business activity</label>
                        <div class="">
                            <textarea class="form-control rounded-3"
                                      disabled="disabled"
                                      rows="6"
                                      readonly="readonly">${data.business_activity}</textarea>
                        </div>
                    </div>
                </div>
            </div>`;
                }


                function generateCompanyInformationShareHolders(data) {
                    if (data.length == 0) return '';
                    let row = '';
                    data.map((item, key) => row += generateRow(item, key));
                    return row;

                    function generateRow(data, key) {
                        return `<div class="row mb-2 company_information_shareholder" id="company_information_shareholder_${data.id}">
                        <div class="col-md-9">
                            <div class="w-100 d-md-flex  gap-3 justify-content-between align-items-center">
                                <div class="position-relative ">
                                    <span class="company_information_shareholder_number ${key != 0 ? 'linebefore' : ''}">${key + 1}</span>
                                </div>
                                <div class="flex-fill">
                                    <div class="d-flex justify-content-between align-content-center">
                                        <label for="" class="mb-1 ">Name of shareholder</label>
                                        <div>
                                            <div class="form-check form-check-inline">
                                                <label class="m-0" for="main_applicant_188_yes">Main applicant 888</label>
                                                <input class="form-check-input" type="checkbox" disabled ${data.main_applicant_188 == 1 ? 'checked=checked' : ''} >
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <label class="m-0" for="third_party_yes">Third party</label>
                                                <input class="form-check-input" type="checkbox" disabled ${data.third_party == 1 ? 'checked=checked' : ''} >
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <label class="m-0" for="spouse_yes">Spouse</label>
                                                <input class="form-check-input" type="checkbox" disabled ${data.spouse == 1 ? 'checked=checked' : ''} >
                                            </div>

                                            <div class="form-check form-check-inline">
                                                <label class="m-0" for="other_names_yes">Director</label>
                                                <input class="form-check-input" type="checkbox" disabled ${data.director == 1 ? 'checked=checked' : ''} >
                                            </div>
                                         </div>
                                    </div>

                                    <div class="">
                                        <input type="text"
                                               class="form-control"
                                               value="${data.name}"
                                               disabled="disabled"
                                               readonly="readonly">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-3">
                            <div class="">
                                <label for="" class="mb-1 ">Number of share</label>
                                <div class="">
                                    <input type="number"
                                           class="form-control"
                                          value="${data.number_of_share}"
                                           disabled="disabled"
                                           readonly="readonly">
                                </div>
                            </div>
                        </div>
                    </div>`;
                    }
                }


            }
        }

        function paginate(max, currentPage, callback) {
            var maxPage = Math.ceil(max);
            $('#pagination').pagination({
                items: maxPage,
                currentPage: currentPage,
                cssStyle: '',
                prevText: '<span aria-hidden="true">&laquo;</span>',
                nextText: '<span aria-hidden="true">&raquo;</span>',
                onPageClick: function (page, evt) {
                    current_page = page;
                    history.pushState(null, null, URL_add_parameter(location.href, 'page', current_page));
                    FetchMigrationAgentComments(current_page);
                }
            });
        }

        function FetchMigrationAgentComments(current_page){
            let url = `{{ url('/') }}/api/panel/v1/migration-agent-comments?business_information_id=${BusinessInformationID}&page=${current_page}`;
            let parameter = GetParameterFromUrl()
            // listItemsParent.html(loadingHtml("50%"));
            //console.log(parameter)
            openLoading(true, 'reloadingMigrationAgentComment');
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response.data;
                let recordsTotal = response.meta.total;
                $("#MigrationAgentCommentTable-Body").html(generateList(data));
                $("#numberResult").html("<h5> <span class='text-muted'>{{ __("Number of results") }}:</span> <span>" + recordsTotal + "</span></h5>")
                paginate((parseInt(recordsTotal) / parseInt(limit)), parseInt(current_page));
                openLoading(false, 'reloadingMigrationAgentComment');
            })
            function GetParameterFromUrl() {
                let QueryString = '';
                let urlParams = new URLSearchParams(window.location.search);
                let all = [];
                urlParams.forEach((value, key) => {
                    let obj = [];
                    obj.key = key;
                    obj.value = value;
                    all.push(obj);
                });
                QueryString = '';
                all.forEach((item, index) => {
                    if (item.key == 'limit') limit = item.value;
                    let QS = '&' + item.key + '=' + item.value;
                    // if(item.key == 'visa_id') $(".visa_id").val(item.value).change().trigger();
                    QueryString += QS;
                })
                return QueryString;
            }

            function generateList(data){
                if (data.length == 0) return emptyList('{{ __("Empty") }}');
                let row = '';
                data.map((item) => row += generateRow(item))
                return row;

                function generateRow(data){
                    // <td>${data?.department??'---'}</td>
                    return `<tr id="migrationAgentCommentRow-${data?.id}">
                                <td>${data?.subject_short??'---'}</td>

                                <td>${data?.time??'---'} <span class="font-10">min</span></td>
                                <td>${data?.creator?.full_name??'---'}</td>
                                <td>${data?.using_date??'---'}</td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="javascript:void(0)" class="d-inline-block font-18 transition_50 h-scale-03" data-bs-target="#migrationAgentCommentEditModal" data-bs-toggle="modal" data-id="${data?.id}" data-business-information-id="${data?.business_information_id}">
                                            <i class="fe-edit "></i>
                                        </a>
                                        <a href="javascript:void(0)" class="d-inline-block  text-danger  font-18 transition_50 h-scale-03" onclick="MigrationAgentCommentDELETE(this)" data-href="/api/panel/v1/migration-agent-comments/${data?.id}" data-id="1" data-company-information-id="2">
                                            <i class="fe-trash-2 "></i>
                                        </a>
                                    </div>
                                </td>
</tr>`;
                }
            }

        }

        function MigrationAgentCommentDELETE(object){
            let href = $(object).attr('data-href');
            $.confirm({
                title: '{{ __("Delete this item?") }}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender(href, 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(object).closest('tr').remove();
                            });
                        }
                    }, cancel: function () {
                    },
                }
            });
        }

        function SaveBusinessInformation() {
            let url = "{{ url('/') }}/api/panel/v1/apply/" + APPLY_ID + "/business-information";
            let form = new FormData;
            form.append('apply_id', APPLY_ID);
            form.append('visa_id', VISA_ID);
            form.append('user_id', USER_ID);
            form.append('invitation_date_188', BusinessInformationParent.find('#invitation_date_188').val());
            form.append('lodge_date_188', BusinessInformationParent.find('#lodge_date_188').val());
            form.append('first_arrival_to_state', BusinessInformationParent.find('#first_arrival_to_state').val());
            form.append('date_of_grant', BusinessInformationParent.find('#date_of_grant').val());
            form.append('length_of_stay', BusinessInformationParent.find('#length_of_stay').val());
            form.append('nominated_by', BusinessInformationParent.find('#nominated_by').val());
            form.append('state_requirements_link', BusinessInformationParent.find('#state_requirements_link').val());
            form.append('eoi_date', BusinessInformationParent.find('#eoi_date').val());
            form.append('state_status', BusinessInformationParent.find('#state_status').val());
            form.append('document_link', BusinessInformationParent.find('#document_link').val());
            form.append('business_type', BusinessInformationParent.find('#business_type').val());
            form.append('business_acquisition_date_of_commencement', BusinessInformationParent.find('#business_acquisition_date_of_commencement').val());
            form.append('price_of_purchase_business', BusinessInformationParent.find('#price_of_purchase_business').val());
            form.append('goodwill', BusinessInformationParent.find('#goodwill').val());
            form.append('equipment', BusinessInformationParent.find('#equipment').val());
            form.append('business_acquisition_primary_address_of_business', BusinessInformationParent.find('#business_acquisition_primary_address_of_business').val());
            form.append('business_acquisition_description', BusinessInformationParent.find('#business_acquisition_description').val());

            form.append('tenant', BusinessInformationParent.find('#tenant').val());
            form.append('term_of_the_lease', BusinessInformationParent.find('#term_of_the_lease').val());
            form.append('lease_agreement_date_of_commencement', BusinessInformationParent.find('#lease_agreement_date_of_commencement').val());
            form.append('lease_expire_date', BusinessInformationParent.find('#lease_expire_date').val());
            form.append('lease_agreement_primary_address_of_business', BusinessInformationParent.find('#lease_agreement_primary_address_of_business').val());
            form.append('lease_agreement_description', BusinessInformationParent.find('#lease_agreement_description').val());
            form.append('plan_to_apply', BusinessInformationParent.find('#plan_to_apply').val());
            form.append('employee_status', BusinessInformationParent.find('#employee_status').val());
            form.append('net_assets', BusinessInformationParent.find('#net_assets').val());
            form.append('number_of_employees', BusinessInformationParent.find('#number_of_employees').val());
            if (BusinessInformationParent.find("input#state_employee_requirement").is(":checked")) {
                form.append("state_employee_requirement", 1);
            } else {
                form.append("state_employee_requirement", 0);
            }
            if (BusinessInformationParent.find("input#main_application_188").is(":checked")) {
                form.append("main_application_188", 1);
            } else {
                form.append("main_application_188", 0);
            }

            if (BusinessInformationParent.find("input#is_visa_188_ext_visa_holder").is(":checked")) {
                form.append("is_visa_188_ext_visa_holder", 1);
            } else {
                form.append("is_visa_188_ext_visa_holder", 0);
            }
            form.append('visa_188_ext_visa_grant_date', BusinessInformationParent.find('input#visa_188_ext_visa_grant_date').val());
            form.append('visa_188_ext_visa_expiry_date', BusinessInformationParent.find('input#visa_188_ext_visa_expiry_date').val());
            form.append('employee_requirement_description', BusinessInformationParent.find('#employee_requirement_description').val());
            form.append('additional_information', BusinessInformationParent.find('#additional_information').val());
            form.append('migration_agent_comment_1', BusinessInformationParent.find('#migration_agent_comment_1').val());
            form.append('migration_agent_comment_2', BusinessInformationParent.find('#migration_agent_comment_2').val());
            form.append('_token', '{{ csrf_token() }}');
            if (BusinessInformationParent.find('#id').val() == 0) {
                form.append('_method', 'POST');
            } else {
                form.append('_method', 'PUT');
                form.append('id', BusinessInformationParent.find('#id').val());
                url = "{{ url('/') }}/api/panel/v1/apply/" + APPLY_ID + "/business-information/" + BusinessInformationParent.find('#id').val();
            }

            openLoading(true);
            $.ajax({
                url: url,
                type: 'post',
                data: form,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false);
                    flash(response.message, 'success');
                    GetBusinessInformationData();
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        openLoading(false);
                        flash(value[0], 'error');
                    });
                },
            });
        }


        function CompanyInformationDELETE(object) {
            let href = $(object).attr('data-href');
            $.confirm({
                title: '{{ __("Delete this item?") }}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender(href, 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(object).closest('div.company-inforamtion').remove();
                            });
                        }
                    }, cancel: function () {
                    },
                }
            });
        }

        function BusinessNameInformationDELETE(object) {
            let href = $(object).attr('data-href');
            $.confirm({
                title: '{{ __("Delete this item?") }}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender(href, 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(object).closest('div.business-name-information').remove();
                            });
                        }
                    }, cancel: function () {
                    },
                }
            });
        }

        function BusinessStartOperatingDELETE(object) {
            let href = $(object).attr('data-href');
            $.confirm({
                title: '{{ __("Delete this item?") }}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender(href, 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(object).closest('div.business-start-operating').remove();
                            });
                        }
                    }, cancel: function () {
                    },
                }
            });
        }


        function changeDateFormat(date) {
            return date;
            if (date != null) {
                let parts = date.split('-');
                let dd_mm_yyyy_format = parts[2] + '/' + parts[1] + '/' + parts[0];
                console.log(dd_mm_yyyy_format)
                return dd_mm_yyyy_format;
            }
            return date;
        }
    </script>
@endpush
