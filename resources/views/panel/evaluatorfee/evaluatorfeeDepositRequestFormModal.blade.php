<div class="modal fade" id="evaluatorfeeDepositRequestFormModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>{{ __("Change Status") }}</span>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="evaluatorfee-DepositRequestForm-modal-body">
                <form action="#"
                      class="formAjax2"
                      method="POST"
                      data-loader-close="true"
                      data-close-modal-after="true"
                      data-modal-id="evaluatorfeeDepositRequestFormModal"
                      data-reload-function="true"
                      data-function-name="generateStep"
                      data-function-run-delay="500"
                      data-table-reload="true"
                      data-table-id="tableEvaluatorfeeLog"
                      data-flash="true"
                      data-method="POST">
                    <input name="evaluator_fee_id" type="hidden" class="evaluator_fee_id"  id="evaluator_fee_id" value="">
                    <input name="apply_id" type="hidden" class="apply_id" value="{{ request()->get('apply_id') }}">
                    <input name="user_id" type="hidden"  class="user_id" value="{{ request()->get('user_id') }}">
                    <input name="visa_id" type="hidden"  class="visa_id" value="{{ request()->get('visa_id') }}">
                    <input type="hidden" name="type" value="depositRequest">
                    @csrf
                    @method('PATCH')

                    <div class="row">
                        <div class="col-sm-12 d-none" id="work_time_minutes_box">
                            @component('components.form.input',[
                              'name' => 'work_time_minutes',
                              'label' => 'Work time minutes',
                              'class' => 'inputNumberEn',
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.input',[
                              'name' => 'file',
                              'id' => 'fileEvaluatorFee',
                              'type' => 'file',
                              'label' => 'Choose file',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button type="button" onclick="uploadFile();" class="btn btn-success btn-block">
                                {{ __("Submit a request") }}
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
        //parent3
        $('#evaluatorfeeDepositRequestFormModal').on('show.bs.modal', function (event) {
            $(parent3).find("#date").val('');
            $(parent3).find("#description").val('');
        });

        function uploadFile() {
            // const fullPath = ;
            // const fullUrl = fullPath.replace(':path', id);
            var fd = new FormData();

            var files = $('#' + 'fileEvaluatorFee')[0].files;

            // Check file selected or not
            if (files.length > 0) {
                fd.append('payment_receipt', files[0]);
                fd.append('_method', 'POST');
                fd.append('user_id', $(parent3).find('.user_id').val());
                fd.append('apply_id', $(parent3).find('.apply_id').val());
                fd.append('visa_id', $(parent3).find('.visa_id').val());
                fd.append('evaluator_fee_id', $(parent3).find('.evaluator_fee_id').val());
                fd.append('type', 'depositRequest');
                $.ajax({
                    url: "{{ route('evaluatorfeelogs.store') }}",
                    type: 'post',
                    data: fd,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        flash('{{ __("file upload successfully") }}', 'success');
                        $("#tableEvaluatorfeeLog").DataTable().ajax.reload();
                        $("#evaluatorfeeDepositRequestFormModal").modal("hide");
                        generateStepEvaluatorfee();
                    },
                });
            } else {
                flash('{{ __("File not choose") }}', 'warning');
            }
        }
    </script>
@endpush