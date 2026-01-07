<div class="modal fade"
     id="createSurveyModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content">
            <div class="modal-header ">
                <h5>
                    ایجادنظرسنجی جدید
                    <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="post" id="createSurveyModalForm">
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'label' => 'Title',
                                'name' => 'title',
                                'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            <x-visa-list name="visa_id" id="visa_id_CreateSurveyModal" />
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <div class="d-flex justify-content-between align-items-center">
                                   <div>
                                       مرحله
                                       <span class="loadingModal_VisaSelect d-none"><x-spinner-15px color="text-primary"/></span>
                                   </div>
                                    <div>
                                        <label for="">
                                            <input type="checkbox"
                                                   style="vertical-align: middle;"
                                                   name="is_for_visa" id="is_for_visa" value="1">
                                            ارسال برای همه مراحل
                                        </label>
                                    </div>
                                </div>
                                <select class="form-control" name="label_id" id="label_id_CreateSurveyModal">
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label for="is_required">
                                <input type="checkbox" name="is_active" id="is_active" value="1" style="vertical-align: middle">
                                آیا نظر سنجی فعال است؟
                            </label>
                        </div>


                    </div>
                    <div class="row">
                        <div class="col-12 text-end">
                            <button type="button" class="btn btn-primary waves-effect submit"
                                    onclick="saveSurvey(this);">
                                {{ __("Save and update") }}
                                <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let createSurveyModalParent = $("#createSurveyModal");
        let loadingModal = 'loadingModal';
        let loadingModal_VisaSelect = 'loadingModal_VisaSelect';
        let SurveyID = 0;
        let SurveyFormMode = 'STORE';
        $('#createSurveyModal').on('show.bs.modal', function (event) {
            SurveyID = $(event.relatedTarget).data('id');
            resetFormById('createSurveyModalForm');
            if(SurveyID == 0){
                SurveyFormMode = 'STORE';
            }else{
                SurveyFormMode = 'UPDATE';
                FetchSurveyData();
            }
            $('#visa_id_CreateSurveyModal').select2({
                dropdownParent: $('#createSurveyModal')
            });
            $('#label_id_CreateSurveyModal').select2({
                dropdownParent: $('#createSurveyModal')
            });
        });

        $("select#visa_id_CreateSurveyModal").on('change', function (event) {
            let visa_id = createSurveyModalParent.find("select#visa_id_CreateSurveyModal").val();
            let URL = `{{ url('/') }}/api/panel/v3/visa-labels?visa_id=${visa_id}`;
            openLoading(true,loadingModal_VisaSelect);
            ajaxSender(URL, 'get', 'get', '', function (res) {
                let data = res.data;
                createSurveyModalParent.find("select#label_id_CreateSurveyModal").html(generateLabelList(data?data:[])).select2();
                openLoading(false,loadingModal_VisaSelect);
                function generateLabelList(data){
                    let row = `<option value="">{{ __("No one") }}</option>`;
                    if(data.length > 0){
                        $.each(data, function (key,value){
                            row += `<option value="${value.id}">${value?.full_name}</option>`;
                        });
                    }
                    return row;
                }
            });
        });

        function FetchSurveyData(){
            let URL = `/api/panel/v3/survey/${SurveyID}`
            let para = `id=${SurveyID}`;
            ajaxSender(URL,'get','get',para,function (res){
                let {data} = res;
                createSurveyModalParent.find("input[name='title']").val(data?.title);
                createSurveyModalParent.find("select[name='visa_id']").val(data?.visa_id).change();
                if(data?.is_for_visa){
                    createSurveyModalParent.find("input[name='is_for_visa']").prop('checked',true);
                }else{
                    createSurveyModalParent.find("input[name='is_for_visa']").prop('checked',false);
                }
                if(data?.is_active){
                    createSurveyModalParent.find("input[name='is_active']").prop('checked',true);
                }else{
                    createSurveyModalParent.find("input[name='is_active']").prop('checked',false);
                }

                if(data?.label_id && data?.label){
                    openLoading(true,loadingModal_VisaSelect);
                }
                delayToRun(function (){
                    if(data?.label_id && data?.label){
                        let opt = `<option value="${data?.label_id}">${data?.label?.full_name}</option>`
                        createSurveyModalParent.find("select#label_id_CreateSurveyModal").append(opt).val(data?.label_id).change()
                    }
                    openLoading(false,loadingModal_VisaSelect);
                },2000)

            })
        }

        function saveSurvey(object) {
            openLoading(true,loadingModal);
            let fd = new FormData();
            fd.append('visa_id', createSurveyModalParent.find("select#visa_id_CreateSurveyModal").val());
            fd.append('title', createSurveyModalParent.find("input#title").val());
            if(createSurveyModalParent.find('input#is_for_visa').is(":checked")){
                fd.append('is_for_visa', 1);
            }else{
                fd.append('label_id', createSurveyModalParent.find("select#label_id_CreateSurveyModal").val());
                fd.append('is_for_visa', 0);
            }
            fd.append('is_active', (createSurveyModalParent.find("input#is_active").is(":checked") ? 1 : 0));
            fd.append('_token', "{{ csrf_token() }}");
            let url = `{{ url('/') }}/api/panel/v3/survey`;
            if(SurveyFormMode == "STORE"){
                fd.append('_method', "POST");
            }else{
                url = `{{ url('/') }}/api/panel/v3/survey/${SurveyID}`;
                fd.append('_method', "PATCH");
            }

            $.ajax({
                url: url,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false,loadingModal);
                    $("#createSurveyModal").modal("hide");
                    GetSurveyList(1)
                },
                error: function (data) {
                    openLoading(false,loadingModal);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
