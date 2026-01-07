<div class="modal fade" id="showEvaluatorModal" role="dialog" aria-labelledby="showInstallmentModal"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div id="modalLoading" class="">
                <img src="{{ asset('assets/panel/images/search.gif') }}" class="w-75 d-block m-auto"
                     alt="loadingEvaluator image">
            </div>
            <div class="modal-body d-none" id="evaluator-info-modal-body">
                <div class="row">

                    <div class="col-sm-12" id="Evaluator_fee_progress_steps_section">
                        <div class="d-flex justify-content-between">
                            <h4>
                                <span class="fe-info text-danger"></span>
                                {{ __("Evaluator fee progress steps") }}
                            </h4>
                            <div>
                                <span id="ChangeStatusFormBtnBox">
                                    @component('components.html.button',[
                                         'modal' => true,
                                         'target' => 'evaluatorfeeChangeStatusModal',
                                         'btnClass' => 'btn-primary',
                                         'icon' => 'fe-plus',
                                         'id' => 'btnChangeStatusBox',
                                         'title' => 'Change Status',
                                    ])@endcomponent
                                </span>
                                @role('auditAgent')
                                    <span id="DepositRequestFormBtnBox">
                                       @component('components.html.button',[
                                        'modal' => true,
                                        'target' => 'evaluatorfeeDepositRequestFormModal',
                                        'btnClass' => 'btn-info',
                                        'icon' => 'fe-plus',
                                        'id' => 'btnDepositRequest',
                                        'title' => 'Deposit Request',
                                   ])@endcomponent
                                   </span>
                                @endrole
                            </div>
                        </div>
                        <div class="col-md-12 mt-4">
                            <div class="row">
                                <div
                                        class="col-md-10 m-auto w-100 d-inline-flex justify-content-between installment-presses-box {{ auth()->user()->lang == 'fa' ? 'rtl' : 'ltr' }}"
                                        id="evaluatorfee-show-presses-box">
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="my-2">
                    <div class="col-sm-12" id="Evaluator_fee_details_section">
                        <h4>{{ __("Evaluator fee details") }}</h4>
                        <div class="row">
                            <div class="col-md-3">
                                @component('components.form.input',[
                                     'name' => 'payment_type',
                                     'id' => 'paymentTypeEvaluatorModal',
                                     'label' => 'Payment type',
                                     'attributes'  => 'disabled ',
                                ])@endcomponent
                            </div>
                            <div class="col-md-3">
                                @component('components.form.input',[
                                     'name' => 'price',
                                     'id' => 'payerTypeEvaluatorModal',
                                     'label' => 'Payer type',
                                     'attributes'  => 'disabled ',
                                ])@endcomponent
                            </div>
                            <div class="col-md-3">
                                @component('components.form.input',[
                                     'name' => 'hourly_price',
                                     'label' => 'Hourly price',
                                     'attributes'  => 'disabled ',
                                     'inputGroup' => true,
                                     'inputAppend' => true,
                                     'inputAppendText' => "AUD",
                                ])@endcomponent
                            </div>
                            <div class="col-md-3">
                                @component('components.form.input',[
                                     'name' => 'price',
                                     'label' => 'Price',
                                     'attributes'  => 'disabled ',
                                     'inputGroup' => true,
                                     'inputAppend' => true,
                                     'inputAppendText' => "AUD",
                                ])@endcomponent
                            </div>
                            <div class="col-md-3">
                                @component('components.form.input',[
                                  'name' => 'payment_step',
                                  'label' => 'Payment step',
                                  'attributes'  => 'disabled ',
                              ])@endcomponent
                            </div>
                            <div class="col-md-9">
                                @component('components.form.input',[
                                   'name' => 'description',
                                   'label' => 'Description',
                                   'attributes'  => 'disabled ',
                               ])@endcomponent
                            </div>
                        </div>
                    </div>

                    <div style="height: 15px"></div>

                    <div class="col-sm-12">
                        <table class="table table-bordered table-striped w-100"
                               id="tableEvaluatorfeeLog">
                            <thead>
                            <tr>
                                <th>{{__("ID")}}</th>
                                <th>{{__("Status")}}</th>
                                <th>{{__("Date")}}</th>
                                <th>{{__("Description")}}</th>
                                <th>{{__("Link")}}</th>
                                <th>{{__("Creator")}}</th>
                                <th>{{__("Created At")}}</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('panel.evaluatorfee.evaluatorfeeChangeStatusModal')
@include('panel.evaluatorfee.evaluatorfeeDepositRequestFormModal')

@push('js')
    <script>
        let tableInstallmentLog;
        let id;
        let evaluatorfee_id;
        let evaluatorfee_visa_id;
        let evaluatorfee_user_id;
        let evaluatorfee_apply_id;
        const loadingEvaluator = $('#modalLoading');
        const parent = $('#evaluator-info-modal-body');
        const parent2 = $('#evaluatorfee-change-status-info-modal-body');
        const parent3 = $('#evaluatorfee-DepositRequestForm-modal-body');


        tableEvaluatorfeeLog = $('#tableEvaluatorfeeLog').DataTable({
            "processing": true,
            "serverSide": true,
            "searchHighlight": true,
            "pageLength": 5,
            "ajax": {
                "url": "{{ route('evaluatorfeelogs.index') }}?evaluator_fee_id=0",
                "dataType": "json",
                "type": "GET",
                "data": {"_token": "<?= csrf_token() ?>"}
            },
            "order": [[0, 'desc']],
            "stateSave": true,
            "stateDuration": 60,
            "columns": [
                {"data": "id", "className": "text-center"},
                {"data": "status", "className": "text-center"},
                {"data": 'date', "className": "text-center"},
                {"data": 'description', "className": "text-center"},
                {"data": 'link', "className": "text-center"},
                {"data": 'creator_id', "className": "text-center"},
                {"data": 'created_at', "className": "text-center"},
            ],
        });

        $('#showEvaluatorModal').on('shown.bs.modal', function (event) {
            loadingEvaluator.removeClass('d-none');
            parent.addClass('d-none');

            id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('evaluatorfee.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data.data;
                const isAuditAgent = response.data.isAuditAgent;

                const formUrl = "{{ route('evaluatorfee.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parent).find("form").attr('action', fullFormUrl);

                $(parent).find('.id').val(data.id);
                evaluatorfee_id = data.id;
                evaluatorfee_visa_id = data.visa_id;
                evaluatorfee_user_id = data.user_id;
                evaluatorfee_apply_id = data.apply_id;
                $(parent).find('.apply_id').val(data.apply_id);
                $(parent).find('.user_id').val(data.user_id);
                $(parent).find('.visa_id').val(data.visa_id);

                $(parent2).find('.evaluator_fee_id').val(data.id);
                $(parent2).find('.apply_id').val(data.apply_id);
                $(parent2).find('.user_id').val(data.user_id);
                $(parent2).find('.visa_id').val(data.visa_id);
                $(parent2).find('#statusInstallmentChangeStatusModal').val(data.status).change();

                $(parent3).find('.evaluator_fee_id').val(data.id);
                $(parent3).find('.apply_id').val(data.apply_id);
                $(parent3).find('.user_id').val(data.user_id);
                $(parent3).find('.visa_id').val(data.visa_id);

                $(parent).find('#paymentTypeEvaluatorModal').val(data.payment_type);
                $(parent).find('#payerTypeEvaluatorModal').val(data.payer_type);
                $(parent).find('#price').val(data.price);
                $(parent).find('#payment_step').val(data.payment_step);
                $(parent).find('#hourly_price').val(data.hourly_price);
                $(parent).find('#description').val(data.description);

                $(parent).find('#payment_step_inp').val(data.payment_step);
                $(parent).find('#approximate_minutes_inp').val(data.approximate_minutes);

                if (data.payment_type == "Fixed") {
                    $(parent3).find('#work_time_minutes_box').addClass('d-none');
                } else {
                    $(parent3).find('#work_time_minutes_box').removeClass('d-none');
                }
                if (isAuditAgent) {
                    $(parent).find("#DepositRequestFormBtnBox").removeClass('d-none');
                    $(parent).find("#ChangeStatusFormBtnBox").addClass('d-none');
                } else {
                    $(parent).find("#DepositRequestFormBtnBox").addClass('d-none');
                    $(parent).find("#ChangeStatusFormBtnBox").removeClass('d-none');
                }
                generateStepEvaluatorfee();
            });

            generateDataTableLog(id);

            delayToRun(
                function () {
                    loadingEvaluator.addClass('d-none');
                    parent.removeClass('d-none');
                }, 1500);
        });

        function generateStepEvaluatorfee() {
            let pressesBox = $(parent).find('#evaluatorfee-show-presses-box');
            const fullPath2 = "{{ route('evaluatorfee.show', ':path') }}";
            const fullUrl2 = fullPath2.replace(':path', id);
            let section = '';
            ajaxSender(fullUrl2, 'get', 'get', '', function (response) {
                $.each(response.data.data.status_list, function (key, value) {
                    section += '<div class="progress-bar-item ' + (value.is_completed === true ? 'active-progress ' : '') + '">';
                    section += '<span class="progress-image">';
                    if (value.is_completed === true) {
                        section += '<i class="mdi mdi-check"></i>';
                    } else {
                        section += '<img src="' + value.image + '" alt=""/>';
                    }
                    section += '</span>';
                    section += '<span class="progress-title fw-bolder font-weight-bolder">' + value.text + '</span>';
                    if (value.message !== "") {
                        section += '<span class="text-danger d-block text-center font-weight-300 font-12">' + value.message + '</span>';
                    }
                    section += '</div>';
                });
                pressesBox.html(section);
            });

        }

        function generateDataTableLog(id) {
            var newUrl = "{{ route('evaluatorfeelogs.index') }}?evaluator_fee_id=" + id;
            tableEvaluatorfeeLog.ajax.url(newUrl).load();
        }


    </script>



@endpush
