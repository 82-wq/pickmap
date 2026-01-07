<div class="modal fade" id="installmentChangeStatusModal" role="dialog" aria-labelledby="installmentChangeStatusModal"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>{{ __("Change Status") }}</span>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="installment-change-status-info-modal-body">
                <form action="#"
                      class="formAjax33"
                      method="POST"
                      data-loader-close="true"
                      data-close-modal-after="true"
                      data-modal-id="installmentChangeStatusModal"
                      data-reload-function="true"
                      data-function-name="generateStep"
                      data-function-run-delay="500"
                      data-table-reload="true"
                      data-table-id="tableInstallmentLog"
                      data-flash="true"
                      data-method="POST" enctype="multipart/form-data">
                    <input name="installment_id" type="hidden" id="installment_id" value="">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id') }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.select',[
                                'name' => 'status',
                                'id' => 'statusInstallmentChangeStatusModal',
                                'items' => \App\Constants\InstallmentConstant::INSTALMENT_STATUSES,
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
                                <span class="btn-convert" onclick="ConvertDateJalaliToMiladi($('input#installmentChangeStatus_date_jalali').val(),'date');">
                                                            {{ __("convert to miladi") }}
                                                        </span>
                            </div>
                            @component('components.form.input',[
                                  'name' => 'date_jalali',
                                  'id' => 'installmentChangeStatus_date_jalali',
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
                                    تاریخ میلادی
                                </label>
                                <span class="btn-convert" onclick="ConvertDateMiladiToJalali($('input#date').val(),'installmentChangeStatus_date_jalali');">
                                                            {{ __("convert to shamsi") }}
                                                        </span>
                            </div>
                            @component('components.form.input',[
                                  'name' => 'date',
                                  'autocomplete' => 'off',
                                  'class' => 'datepicker ',
                                  'required'=> 'required',
                                  'attributes' => 'data-date-format=dd/mm/yyyy '
                              ])@endcomponent
                        </div>
                        <div class="col-md-12 mb-2 payment_receipt d-none">
                            @component('components.form.input',[
                                'name' => 'payment_receipt',
                                'type' => 'file',
                                'label' => 'Upload deposit receipt',
                                'attributes' => 'onchange=getFileName(this) ',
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
                            <button type="button" onclick="SaveInstallmentChangeStatusModal();"
                                    class="btn btn-success btn-block ajaxLoader">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('#installmentChangeStatusModal').on('shown.bs.modal', function (event) {
            const parent2 = $("#installment-change-status-info-modal-body");
            $(parent2).find("#date").val('');
            $(parent2).find("#description").val('');
            new AMIB.persianCalendar('installmentChangeStatus_date_jalali', {
                extraInputID: 'date',
                extraInputFormat: 'YYYY/MM/DD',
                onchange: function (pdate) {
                    let Year = parseInt(pdate[0]);
                    let Month = parseInt(pdate[1]) < 10 ? '0' + pdate[1] : pdate[1];
                    let Day = parseInt(pdate[2]) < 10 ? '0' + pdate[2] : pdate[2];
                    let val = Year + '/' + Month + '/' + Day;
                    $("#installmentChangeStatus_date_jalali").val(val);
                }
            });
        });
        $("#statusInstallmentChangeStatusModal").on("change", function (event) {
            // $(this).val() == "PaidAndReceipt" ||
            if ($(this).val() == "AskingForPayment") {
                $("#installmentChangeStatusModal").find('div.payment_receipt').removeClass('d-none');
            } else {
                $("#installmentChangeStatusModal").find('div.payment_receipt').addClass('d-none');
                $("#installmentChangeStatusModal").find("input#payment_receipt").val(null);
            }
        })

        function SaveInstallmentChangeStatusModal() {
            let parent = $("#installment-change-status-info-modal-body");
            let url = "{{ route('installmentlogs.store')  }}";
            let formData = new FormData();
            // parent.find("#statusInstallmentChangeStatusModal").val() == "PaidAndReceipt" ||
            if (parent.find("#statusInstallmentChangeStatusModal").val() == "AskingForPayment")
                formData.append('payment_receipt', parent.find('#payment_receipt')[0].files[0]);
            formData.append('installment_id', parent.find('#installment_id').val());
            formData.append('apply_id', parent.find('#apply_id').val());
            formData.append('user_id', parent.find('#user_id').val());
            formData.append('visa_id', parent.find('#visa_id').val());
            formData.append('received_on_whatsapp', parent.find('#received_on_whatsapp').is(":checked") ? 1 : 0);
            formData.append('admin_type', 'change_status');
            formData.append('status', parent.find('#statusInstallmentChangeStatusModal').val());
            formData.append('date', parent.find('#date').val());
            formData.append('date_jalali', parent.find('#installmentChangeStatus_date_jalali').val());
            formData.append('description', parent.find('#description').val());

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,  // tell jQuery not to process the data
                contentType: false,  // tell jQuery not to set contentType
                success: function (data) {
                    generateStep();
                    $("#tableInstallmentLog").DataTable().ajax.reload();
                    $(".loaderParent").addClass('d-none');
                    $('#installmentChangeStatusModal').modal('hide');
                }
            });
        }

        function getFileName(object) {
            let parent = $("#installment-change-status-info-modal-body");
            let filename = parent.find('#payment_receipt')[0].files.length ? parent.find('#payment_receipt')[0].files[0].name : "";
            $("#payment_receipt-alert-text").html(filename);
        }
    </script>
@endpush
