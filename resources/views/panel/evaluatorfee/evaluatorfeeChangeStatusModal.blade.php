<div class="modal fade" id="evaluatorfeeChangeStatusModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>{{ __("Change Status") }}</span>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="evaluatorfee-change-status-info-modal-body">
                <form action="{{ route('evaluatorfeelogs.store')  }}"
                      class="formAjaxٌWithFile"
                      method="POST"
                      data-loader-close="true"
                      data-close-modal-after="true"
                      data-modal-id="evaluatorfeeChangeStatusModal"
                      data-reload-function="true"
                      data-function-name="generateStepEvaluatorfee"
                      data-function-run-delay="500"
                      data-table-reload="true"
                      data-table-id="tableEvaluatorfeeLog"
                      data-flash="true"
                      data-method="POST">
                    <input name="evaluator_fee_id" id="evaluator_fee_id" type="hidden" class="evaluator_fee_id"  id="evaluator_fee_id" value="">
                    <input name="apply_id" id="apply_id" type="hidden" class="apply_id" value="{{ request()->get('apply_id') }}">
                    <input name="user_id" id="user_id" type="hidden"  class="user_id" value="{{ request()->get('user_id') }}">
                    <input name="visa_id" id="visa_id" type="hidden"  class="visa_id" value="{{ request()->get('visa_id') }}">
                    <input type="hidden" id="type" name="type" value="changeStatus">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.select',[
                                'name' => 'status',
                                'id' => 'statusInstallmentChangeStatusModal',
                                'items' => \App\Constants\EvaluatorFeeConstant::STATUSES,
                                'label' => 'Status',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12 d-none" id="PaidAndReceiptModalFileBox">
                            @component('components.form.input',[
                                'name' => 'file',
                                'id' => 'residChooseFile2',
                                'type' => 'file',
                                'label' => 'Choose File',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.input',[
                                  'name' => 'date',
                                  'label' => 'Date',
                                  'autocomplete' => 'off',
                                  'class' => 'datepicker ',
                                  'required'=> 'required',
                                  'attributes' => 'data-date-format=dd/mm/yyyy '
                              ])@endcomponent
                        </div>

                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                  'name' => 'description',
                                  'label' => 'Description',
                                  'attributes' => 'rows=5 ',
                              ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button type="button" class="btn btn-success btn-block ajaxLoader" onclick="AjaxSenderFileUploadPaidThirdParty();">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        //parent2
        const parent4 = $('#evaluatorfee-change-status-info-modal-body');
        $('#evaluatorfeeChangeStatusModal').on('show.bs.modal', function (event) {
            $(parent2).find("#date").val('');
            $(parent2).find("#description").val('');
        });

        $('select#statusInstallmentChangeStatusModal').change(function (e) {
            let selectedItem = $(this).find('option:selected');
            if (selectedItem.val() === "PaidAndReceipt") {
                $("#PaidAndReceiptModalFileBox").removeClass('d-none');
            } else {
                $("#PaidAndReceiptModalFileBox").addClass('d-none');
            }
        });


        function AjaxSenderFileUploadPaidThirdParty() {
            var formdata = new FormData();
            var files = $('#residChooseFile2')[0].files;
            // Check file selected or not
            if (files.length > 0) {
                formdata.append('payment_receipt', files[0]);
            }

            formdata.append('user_id', $(parent4).find("#user_id").val());
            formdata.append('visa_id', $(parent4).find("#visa_id").val());
            formdata.append('apply_id', $(parent4).find("#apply_id").val());
            formdata.append('evaluator_fee_id', $(parent4).find("#evaluator_fee_id").val());
            formdata.append('status', $(parent4).find("#statusInstallmentChangeStatusModal").val());
            formdata.append('type', $(parent4).find("#type").val());
            formdata.append('date', $(parent4).find("#date").val());
            formdata.append('description', $(parent4).find("#description").val());

            $.ajax({
                url: "{{ route('evaluatorfeelogs.store') }}",
                type: 'post',
                data: formdata,
                contentType: false,
                processData: false,
                success: function (response) {
                    delayToRun(function (){
                        generateStep();
                    },500);
                    $("#tableEvaluatorfeeLog").DataTable().ajax.reload();
                    $(".loaderParent").addClass('d-none');
                    $(parent4).find("form")[0].reset();
                    $("#evaluatorfeeChangeStatusModal").modal("hide");
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                    $(".loaderParent").addClass('d-none');
                    disabled.attr('disabled','disabled');
                },
                statusCode: {
                    499 : function() {
                        $('.modal').modal('hide');
                    }
                }
            });

        }
    </script>

@endpush