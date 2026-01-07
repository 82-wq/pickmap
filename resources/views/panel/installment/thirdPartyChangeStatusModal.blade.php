<div class="modal fade" id="thirdPartyChangeStatusModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>{{ __("Change Status") }}</span>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="third-party-change-status-info-modal-body">
                <form action="{{ route('installmentlogs.store')  }}"
                      class="formAjaxٌWithFile"
                      method="POST"
                      data-loader-close="true"
                      data-close-modal-after="true"
                      data-modal-id="thirdPartyChangeStatusModal"
                      data-reload-function="true"
                      data-function-name="generateStep"
                      data-function-run-delay="500"
                      data-table-reload="true"
                      data-table-id="tableInstallmentLog"
                      data-flash="true"
                      data-method="POST">
                    <input name="installment_id" type="hidden" id="installment_id" value="">
                    <input name="apply_id" id="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">
                    <input name="user_id" id="user_id" type="hidden" value="{{ request()->get('user_id') }}">
                    <input name="visa_id" id="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.select',[
                                'name' => 'status',
                                'id' => 'PaidThirdPartyChangeStatusModal',
                                'items' => \App\Constants\InstallmentConstant::THIRD_PARTY_STATUSES,
                                'label' => 'Status',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-md-6 mb-2 percalSection"
                             onclick="event.stopPropagation(); event.preventDefault();">
                            <div class="d-flex justify-content-between">
                                <label class="m-0">
                                    تاریخ شمسی
                                </label>
                                <span class="btn-convert" onclick="ConvertDateJalaliToMiladi($('input#thirdPartyChangeStatus_date_jalali').val(),'thirdPartyChangeStatus_date');">
                                                            {{ __("convert to miladi") }}
                                                        </span>
                            </div>
                            @component('components.form.input',[
                                  'name' => 'date_jalali',
                                  'id' => 'thirdPartyChangeStatus_date_jalali',
                                  'autocomplete' => 'off',
                                  'class' => 'percal ',
                                  'required'=> 'required',
                                  'placeholder'=> 'YYYY/MM/DD',
                                  'styleFormGroup' => 'margin-bottom:0px!important; ',
                              ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between">
                                <label class="m-0">
                                    تاریخ شمسی
                                </label>
                                <span class="btn-convert" onclick="ConvertDateJalaliToMiladi($('input#thirdPartyChangeStatus_date').val(),'thirdPartyChangeStatus_date_jalali');">
                                                            {{ __("convert to miladi") }}
                                                        </span>
                            </div>
                            @component('components.form.input',[
                                  'name' => 'date',
                                  'id' => 'thirdPartyChangeStatus_date',
                                  'autocomplete' => 'off',
                                  'class' => 'datepicker ',
                                  'required'=> 'required',
                                  'attributes' => 'data-date-format=dd/mm/yyyy '
                              ])@endcomponent
                        </div>

                        <div class="col-md-12  mb-2  d-none" id="PaidThirdPartyChangeStatusModalFileBox">
                            @component('components.form.input',[
                                'name' => 'resid',
                                'id' => 'residChooseFile2',
                                'type' => 'file',
                                'label' => 'Choose File',
                                'attributes' => 'onchange=getThirdPartyFileName(this) ',
                                 'styleFormGroup' => 'margin-bottom:6px!important; '
                            ])@endcomponent
                            <label for="received_on_whatsapp">
                                <input type="checkbox" name="received_on_whatsapp" id="received_on_whatsapp" value="1">
                                رسید در واتس آپ موجود است
                            </label>
                        </div>

                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                  'name' => 'description',
                                  'label' => 'توضیحات برای ارسال به کلاینت',
                                  'attributes' => 'rows=5 ',
                              ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button type="button" class="btn btn-success btn-block ajaxLoader"
                                    onclick="AjaxSenderFileUploadPaidThirdParty();">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        // const parent4 = $("#installment-borrow-change-status-info-modal-body");
        $('#thirdPartyChangeStatusModal').on('shown.bs.modal', function (event) {
            $(parent4).find("#date").val('');
            $(parent4).find("#description").val('');
            $("#residChooseFile2-alert-text").html("");
            new AMIB.persianCalendar('thirdPartyChangeStatus_date_jalali', {
                extraInputID: 'thirdPartyChangeStatus_date',
                extraInputFormat: 'YYYY/MM/DD',
                onchange: function (pdate) {
                    let Year = parseInt(pdate[0]);
                    let Month = parseInt(pdate[1]) < 10 ? '0' + pdate[1] : pdate[1];
                    let Day = parseInt(pdate[2]) < 10 ? '0' + pdate[2] : pdate[2];
                    let val = Year + '/' + Month + '/' + Day;
                    $("#thirdPartyChangeStatus_date_jalali").val(val);
                }
            });
        });

        $('select#PaidThirdPartyChangeStatusModal').change(function (e) {
            let selectedItem = $(this).find('option:selected');
            if (selectedItem.val() == "AskingForPayment") {
                $("#PaidThirdPartyChangeStatusModalFileBox").removeClass('d-none');
            } else {
                $("#PaidThirdPartyChangeStatusModalFileBox").addClass('d-none');
            }
        });

        function AjaxSenderFileUploadPaidThirdParty() {
            let myparent2 = $("#third-party-change-status-info-modal-body");

            var formdata = new FormData();
            // var files = $('#residChooseFile2')[0].files;
            // // Check file selected or not
            // if (files.length > 0) {
            //     formdata.append('payment_receipt', files[0]);
            // }
            if (myparent2.find("#PaidThirdPartyChangeStatusModal").val() == "AskingForPayment")
                formdata.append('payment_receipt', myparent2.find('#residChooseFile2')[0].files[0]);
            formdata.append('admin_type', 'change_status');
            formdata.append('user_id', $(parent4).find("#user_id").val());
            formdata.append('visa_id', $(parent4).find("#visa_id").val());
            formdata.append('apply_id', $(parent4).find("#apply_id").val());
            formdata.append('received_on_whatsapp', $(parent4).find('#received_on_whatsapp').is(":checked") ? 1 : 0);
            formdata.append('installment_id', $(parent4).find("#installment_id").val());
            formdata.append('status', $(parent4).find("#PaidThirdPartyChangeStatusModal").val());
            formdata.append('date', $(parent4).find("#thirdPartyChangeStatus_date").val());
            formdata.append('date_jalali', $(parent4).find("#thirdPartyChangeStatus_date_jalali").val());
            formdata.append('description', $(parent4).find("#description").val());

            $.ajax({
                url: "{{ route('installmentlogs.store') }}",
                type: 'post',
                data: formdata,
                contentType: false,
                processData: false,
                success: function (response) {
                    delayToRun(function () {
                        generateStep();
                    }, 500);
                    $("#tableInstallmentLog").DataTable().ajax.reload();
                    $(".loaderParent").addClass('d-none');
                    $(parent4).find("form")[0].reset();
                    $("#thirdPartyChangeStatusModal").modal("hide");
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                    $(".loaderParent").addClass('d-none');
                    disabled.attr('disabled', 'disabled');
                },
                statusCode: {
                    499: function () {
                        $('.modal').modal('hide');
                    }
                }
            });

        }

        function getThirdPartyFileName(object) {
            let parent = $("#third-party-change-status-info-modal-body");
            let filename = parent.find('#residChooseFile2')[0].files.length ? parent.find('#residChooseFile2')[0].files[0].name : "";
            $("#residChooseFile2-alert-text").html(filename);
        }
    </script>
@endpush
