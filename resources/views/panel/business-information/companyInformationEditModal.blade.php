<div class="modal fade" id="companyInformationEditModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 ltr" id="companyInformationEditModal-body">
                <form class="formAjax"
                      method="post"
                      data-close-modal-after="true"
                      id="companyInformationEditModal-form"
                      data-modal-id="companyInformationEditModal"
                      data-table-reload="true"
                      data-show-messgae="true"
                      data-method="post"
                      data-reload-function="true"
                      data-function-name="GetBusinessInformationData"
                      action="">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="id" id="id" value="0">
                    <input type="hidden" name="business_information_id" id="business_information_id" value="0">
                    <div class="row">
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'name',
                                'label' => 'Company name'
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'type' => 'number',
                                'name' => 'abn',
                                'label' => 'ABN'
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'registration_date',
                                'label' => 'Registration date',
                                'type' => 'text',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'type' => 'number',
                                'name' => 'number_of_shares',
                                'label' => 'Number of shares'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                'rows' => '3',
                                'name' => 'business_activity',
                                'label' => 'Business activity'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="shareholder-section" id="shareholder-section" dir="ltr">
                        <h3 for=""><i class="fas fa-list-ol ms-1 "></i>Shareholder list</h3>
                        <hr>
                        <div class="shareholder-list" id="shareholder-list"></div>
                        <div class="row mt-3 mb-2" id="shareholder-add">
                            <div class="col-md-8">
                                <div class="w-100 d-flex gap-3 justify-content-between align-items-center">
                                    <div class="flex-fill">
                                        <div class="d-flex justify-content-between align-content-center">
                                            <label for="" class="mb-1 ">Name of shareholder</label>
                                            <div>
                                                <div class="form-check form-check-inline">
                                                    <label class="m-0" for="main_applicant_188_yes">Main applicant 888</label>
                                                    <input class="form-check-input" name="main_applicant_188" id="main_applicant_188"  type="checkbox">
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <label class="m-0" for="third_party_yes">Third party</label>
                                                    <input class="form-check-input" name="third_party" id="third_party"  type="checkbox">
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <label class="m-0" for="spouse_yes">Spouse</label>
                                                    <input class="form-check-input" name="spouse" id="spouse"  type="checkbox">
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <label class="m-0" for="director_yes">Director</label>
                                                    <input class="form-check-input" name="director" id="director"  type="checkbox">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="">
                                            <input type="text" class="form-control" id="name_of_shareholder" name="name_of_shareholder">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="">
                                    <label for="" class="mb-1 ">Number of share</label>
                                    <div class="">
                                        <input type="number" class="form-control" id="number_of_share" name="number_of_share"/>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label for="" class="d-block" style="margin-bottom: 28px !important;"></label>
                                <a href="javascript:void(0)"
                                   data-company-information-id="0"
                                   id="saveCompanyInformationShareholderBTN"
                                   class="btn btn-soft-primary saveCompanyInformationShareholderBTN" onclick="saveCompanyInformationShareholder(this)">
                                    <i class="fas fa-plus"></i>
                                </a>
                                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                            </div>
                        </div>
                        <hr>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button class="btn btn-success waves-effect width-md waves-light"
                                    type="button"
                                    onclick="SaveCompanyInformation(this);">{{ __("Save And Update ") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let companyInformationEditModalParent = $("#companyInformationEditModal");
        let companyInformationEditModalBody = $("#companyInformationEditModal-body");
        let companyInformationEditModal_BusinessInformationId = 0;
        let companyInformationEditModal_SelectedRowId = 0;
        let loadingModal = 'loadingModal';

        $('#companyInformationEditModal').on('shown.bs.modal', function (event) {
            companyInformationEditModal_SelectedRowId = $(event.relatedTarget).data('id');
            companyInformationEditModal_BusinessInformationId = $(event.relatedTarget).data('business-information-id');

            if (companyInformationEditModal_SelectedRowId == 0) {
                resetFormById('companyInformationEditModal-form');
                companyInformationEditModalBody.find('input#id').val(companyInformationEditModal_SelectedRowId)
                companyInformationEditModalBody.find('input#business_information_id').val(companyInformationEditModal_BusinessInformationId)
                companyInformationEditModalBody.find('#shareholder-section').addClass('d-none');
                companyInformationEditModalParent.find('#saveCompanyInformationShareholderBTN').attr('data-company-information-id',0);

            } else {
                FetchDataCompanyInformationShareholder();

            }
        });

        function FetchDataCompanyInformationShareholder(){
            let URL = `{{url('/')}}/api/panel/v1/apply/${APPLY_ID}/business-information/${companyInformationEditModal_BusinessInformationId}/company-information/${companyInformationEditModal_SelectedRowId}`;
            let Para = `company_information_id=${companyInformationEditModal_SelectedRowId}`;
            ajaxSender(URL, 'get', 'get', Para, function (response) {
                let data = response.data;

                companyInformationEditModalBody.find('#shareholder-section').removeClass('d-none');

                companyInformationEditModalParent.find('#id').val(data.id);
                companyInformationEditModalParent.find('#business_information_id').val(data.business_information_id);
                companyInformationEditModalParent.find('#saveCompanyInformationShareholderBTN').attr('data-company-information-id',data.id);
                companyInformationEditModalParent.find('#name').val(data.name);
                companyInformationEditModalParent.find('#abn').val(data.abn);
                companyInformationEditModalParent.find('#registration_date').val(data.registration_date);
                companyInformationEditModalParent.find('#number_of_shares').val(data.number_of_shares);
                companyInformationEditModalParent.find('#business_activity').val(data.business_activity);
                companyInformationEditModalParent.find('#shareholder-list').html(generateShareHolderList(data.company_information_shareholders));
            });

            function generateShareHolderList(data) {
                if (data.length == 0) return '';
                let row = ``;
                data.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    return `<div class="row mb-2" id="shareholder-${data.id}">
                                        <div class="col-md-8">
                                            <div class="w-100 d-flex gap-3 justify-content-between align-items-center">
                                                <div class="flex-fill">
                                                    <div class="d-flex justify-content-between align-content-center">
                                                        <label for="" class="mb-1 ">Name of shareholder</label>
                                                        <div>
                                                            <div class="form-check form-check-inline">
                                                                <label class="m-0" for="main_applicant_188_yes">
                                                                Main applicant 888
                                                                </label>
                                                                <input class="form-check-input" name="main_applicant_188" id="main_applicant_188" type="checkbox" ${data.main_applicant_188 == 1 ? "checked=checked" : ""} >
                                                            </div>

                                                            <div class="form-check form-check-inline">
                                                                <label class="m-0" for="third_party_yes">Third party</label>
                                                                <input class="form-check-input" name="third_party" id="third_party" type="checkbox" ${data.third_party == 1 ? "checked=checked" : ""} >
                                                            </div>

                                                            <div class="form-check form-check-inline">
                                                                <label class="m-0" for="spouse_yes">Spouse</label>
                                                                <input class="form-check-input" name="spouse" id="spouse" type="checkbox" ${data.spouse == 1 ? "checked=checked" : ""} >
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <label class="m-0" for="other_names_yes">Director</label>
                                                                <input class="form-check-input" name="director" id="director" type="checkbox" ${data.director == 1 ? "checked=checked" : ""} >
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="">
                                                        <input type="text" class="form-control" id="name_of_shareholder" name="name_of_shareholder" value="${data.name}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="">
                                                <label for="" class="mb-1 ">Number of share</label>
                                                <div class="">
                                                    <input type="number" class="form-control" id="number_of_share" name="number_of_share" value="${data.number_of_share}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="" class="d-block" style="    margin-bottom: 28px !important;"></label>
                                            <a href="javascript:void(0)" onclick="DeleteCompanyInformationShareholder(this)" data-id="${data.id}" class="btn btn-soft-danger"><i class="fa fa-trash-alt"></i></a>
                                            <a href="javascript:void(0)" onclick="UpdateCompanyInformationShareholder(this)"  data-id="${data.id}" class="btn btn-soft-primary"><i
                                                    class="fas fa-redo"></i></a>
                                        </div>
                                    </div>`;
                }
            }
        }
        function SaveCompanyInformation(object) {
            openLoading(true, loadingModal);
            let data = new FormData;
            let URL = ``;

            let  method = "POST";
            if (companyInformationEditModalParent.find('#id').val() != 0) {
                URL = `{{url('/')}}/api/panel/v1/apply/${APPLY_ID}/business-information/${companyInformationEditModal_BusinessInformationId}/company-information/${companyInformationEditModalParent.find('#id').val()}`;
                data.append("_method", 'PATCH');
                method = "PATCH";
                data.append("id", companyInformationEditModalParent.find('#id').val());
            } else {
                URL = `{{url('/')}}/api/panel/v1/apply/${APPLY_ID}/business-information/${companyInformationEditModal_BusinessInformationId}/company-information`;
                data.append("_method", 'POST');
            }
            data.append('_token', '{{ csrf_token() }}');
            data.append("business_information_id", companyInformationEditModalParent.find("input#business_information_id").val());
            data.append("name", companyInformationEditModalParent.find("input#name").val());
            data.append("abn", companyInformationEditModalParent.find("input#abn").val());
            data.append("registration_date", companyInformationEditModalParent.find("input#registration_date").val());
            data.append("number_of_shares", companyInformationEditModalParent.find("input#number_of_shares").val());
            data.append("business_activity", companyInformationEditModalParent.find("textarea#business_activity").val());

            $.ajax({
                url: URL,
                type: 'post',
                _method: method,
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    GetBusinessInformationData();
                    $("#companyInformationEditModal").modal('hide');
                    openLoading(false, loadingModal);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, loadingModal);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function CompanyInformationShareholderReset(){
            let parent = $("#shareholder-add");
            parent.find("input#name_of_shareholder").val('');
            parent.find("input#number_of_share").val('');
            parent.find("input#director").prop("checked",false);
            parent.find("input#spouse").prop("checked",false);
            parent.find("input#third_party").prop("checked",false);
            parent.find("input#main_applicant_188").prop("checked",false);
        }

        function saveCompanyInformationShareholder(object){
            openLoading(true, loadingModal);
            let dataCompanyInformationId = $(object).attr("data-company-information-id");
            let parent = $("#shareholder-add");
            let data = new FormData;
            let URL = `{{ url('/') }}/api/panel/v1/company-information-shareholder`;
            data.append('_token', '{{ csrf_token() }}');
            data.append("company_information_id", dataCompanyInformationId);
            data.append("name", parent.find("input#name_of_shareholder").val());
            data.append("number_of_share", parent.find("input#number_of_share").val());
            if(parent.find("input#director").is(":checked")){
                data.append("director", 1);
            }else{
                data.append("director", 0);
            }
            if(parent.find("input#main_applicant_188").is(":checked")){
                data.append("main_applicant_188", 1);
            }else{
                data.append("main_applicant_188", 0);
            }
            if(parent.find("input#spouse").is(":checked")){
                data.append("spouse", 1);
            }else{
                data.append("spouse", 0);
            }
            if(parent.find("input#third_party").is(":checked")){
                data.append("third_party", 1);
            }else{
                data.append("third_party", 0);
            }
            $.ajax({
                url: URL,
                type: 'post',
                _method: "POST",
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    GetBusinessInformationData();
                    FetchDataCompanyInformationShareholder();
                    openLoading(false, loadingModal);
                    CompanyInformationShareholderReset();
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, loadingModal);
                        CompanyInformationShareholderReset();
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function UpdateCompanyInformationShareholder(object){
            openLoading(true, loadingModal);
            let id = $(object).attr("data-id");
            let parent = $(`#shareholder-${id}`);
            let data = new FormData;
            let URL = `{{ url('/') }}/api/panel/v1/company-information-shareholder/${id}`;
            data.append('_token', '{{ csrf_token() }}');
            data.append('_method', 'PUT');
            data.append("name", parent.find("input#name_of_shareholder").val());
            data.append("number_of_share", parent.find("input#number_of_share").val());
            if(parent.find("input#director").is(":checked")){
                data.append("director", 1);
            }else{
                data.append("director", 0);
            }
            if(parent.find("input#main_applicant_188").is(":checked")){
                data.append("main_applicant_188", 1);
            }else{
                data.append("main_applicant_188", 0);
            }
            if(parent.find("input#spouse").is(":checked")){
                data.append("spouse", 1);
            }else{
                data.append("spouse", 0);
            }
            if(parent.find("input#third_party").is(":checked")){
                data.append("third_party", 1);
            }else{
                data.append("third_party", 0);
            }
            $.ajax({
                url: URL,
                type: 'post',
                _method: 'PUT',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    GetBusinessInformationData();
                    FetchDataCompanyInformationShareholder();
                    openLoading(false, loadingModal);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, loadingModal);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function DeleteCompanyInformationShareholder(object){
            let id = $(object).attr('data-id');
            let URL = `{{ url('/') }}/api/panel/v1/company-information-shareholder/${id}`;
            let parentTag= $(`#shareholder-${id}`);
            $.confirm({
                title: '{{ __("Delete this item?") }}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender(URL, 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(parentTag).remove();
                                GetBusinessInformationData()
                            });
                        }
                    }, cancel: function () {
                    },
                }
            });
        }
    </script>
@endpush
