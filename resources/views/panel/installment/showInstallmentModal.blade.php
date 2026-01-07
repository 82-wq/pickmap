<div class="modal fade" id="showInstallmentModal" role="dialog" aria-labelledby="showInstallmentModal"
     aria-hidden="true">
    <div class="modal-dialog modal-full-width modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <h4>{{ __("Installment details") }}</h4>
                <button type="button" class="btn-close mx-2" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="modalLoading" class="">
                <img src="{{ asset('assets/panel/images/search.gif') }}" class="w-75 d-block m-auto" alt="loading image">
            </div>
            <div class="modal-body d-none" id="installment-info-modal-body">
                <div class="row">
                    <div class="col-sm-4">
                        <div class="row">
                            <div class="col-sm-6">
                                @component('components.form.input',[
                                    'name' => 'categoryType',
                                    'label' => 'Type of installment',
                                    'attributes' => 'disabled '
                                ])@endcomponent

                            </div>
                            <div class="col-sm-6">
                                <x-category-list filter="{{ False }}" table="installments" id="categoryIdInstallmentShow" disabled/>

                            </div>
                            <div class="col-sm-6">
                                @component('components.form.input',[
                                    'name' => 'full_name',
                                    'label' => 'Client name',
                                    'attributes' => 'disabled '
                                ])@endcomponent
                            </div>
                            <div class="col-sm-6">
                                <x-visa-list selected="{{ request()->get('visa_id') }}" filter="{{ FALSE }}" disabled/>
                            </div>

                            <div class="col-sm-6">
                                @component('components.form.input',[
                                   'name' => 'payment_step',
                                   'label' => 'Payment Step',
                                   'attributes' => 'disabled '
                               ])@endcomponent
                            </div>
                            <div class="col-sm-6">
                                @component('components.form.input',[
                                   'name' => 'invoice_step',
                                   'label' => 'Invoice Step',
                                   'attributes' => 'disabled '
                               ])@endcomponent
                            </div>
                            <div class="col-sm-4">
                                @component('components.form.input',[
                                    'name' => 'price',
                                    'label' => 'Price',
                                    'attributes' => 'disabled ',
                                    'inputGroup' => true,
                                    'inputAppend' => true,
                                    'inputAppendText' => 'Dollar',
                                    'inputAppendId' => 'priceAppendText',
                                ])@endcomponent
                            </div>
                            <div class="col-sm-4">
                                @component('components.form.input',[
                                    'name' => 'gst_percentage',
                                    'label' => 'GST',
                                    'attributes' => 'disabled ',
                                    'inputGroup' => true,
                                    'inputAppend' => true,
                                    'inputAppendText' => '%'
                                ])@endcomponent
                            </div>
                            <div class="col-sm-4">
                                @component('components.form.input',[
                                    'name' => 'sure_charge',
                                    'label' => 'SureCharge',
                                    'attributes' => 'disabled ',
                                    'inputGroup' => true,
                                    'inputAppend' => true,
                                    'inputAppendText' => '%'
                                ])@endcomponent
                            </div>
                            <div class="col-sm-12">
                                @component('components.form.input',[
                                    'name' => 'total_price',
                                    'label' => 'Total Price',
                                    'attributes' => 'disabled ',
                                    'inputGroup' => true,
                                    'inputAppend' => true,
                                    'inputAppendText' => 'Dollar',
                                    'inputAppendId' => 'totalPriceAppendText',
                                ])@endcomponent
                            </div>
                        </div>
                        <hr>
                        <form action="#"
                              id="installmentReminderForm"
                              class="formAjax"
                              data-modal-id="showInstallmentModal"
                              data-close-modal-after="false"
                              data-table-reload="false"
                              data-flash="true"
                              data-method="PATCH"
                              method="POST">
                            <input name="apply_id" class="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">
                            <input name="user_id" class="user_id" type="hidden" value="{{ request()->get('user_id') }}">
                            <input name="visa_id" class="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">
                            <input name="type" type="hidden" value="updateReminderDate">
                            @csrf
                            @method('PATCH')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="input-group my-group">
                                        <label class="w-100">{{ __("Reminding date") }}
                                            <span class="text-danger">*</span></label>
                                        <select name="status_reminder_date"
                                                id="status_reminder_date"
                                                class="form-control text-center"
                                                onchange="reminderDateSelect(this);"
                                                style="max-width: 170px;border-radius: 5px 0 0 5px;">
                                            <option value="1">{{ __("Be reminded again") }}</option>
                                            <option value="0">{{ __("Reminder to turn off") }}</option>
                                        </select>
                                        <input type="text"
                                               class="form-control text-center datepicker "
                                               autocomplete="off"
                                               name="reminder_date"
                                               id="reminder_date">
                                        <button type="submit" class="form-control text-center btn btn-info"
                                                style="max-width: 170px;">
                                            {{ __("Save")  }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <hr>
                        <form action="#"
                              id="installmentDescriptionForm"
                              class="formAjax"
                              data-modal-id="showInstallmentModal"
                              data-close-modal-after="false"
                              data-table-reload="false"
                              data-flash="true"
                              data-method="PATCH"
                              method="POST">
                            <input name="apply_id" class="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">
                            <input name="user_id" class="user_id" type="hidden" value="{{ request()->get('user_id') }}">
                            <input name="visa_id" class="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">
                            <input name="type" type="hidden" value="updateDescription">
                            @csrf
                            @method('PATCH')
                            <div class="row">
                                <div class="col-sm-12">
                                    @component('components.form.textarea',[
                                       'name' => 'description',
                                       'id' => 'description',
                                       'label' => 'توضیحات حسابدار (برای کلاینت ارسال نمیشود)',
                                       'attributes' => "rows=8 onkeyup=sendDescription(); ",
                                   ])@endcomponent
                                    <div class="form-group">
                                        <span class="fe-info text-danger"></span>
                                        <span>
                                        {{ __("You can write the description of this installment in this section") }}
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </form>


                    </div>
                    <div class="col-sm-8">
                        <div class="d-flex justify-content-between">
                            <h4 class="flex-fill">
                                <span class="fe-info text-danger"></span>
                                {{ __("Installment progress steps") }}
                            </h4>
                            <div class="d-flex align-items-start">

                                <div style="min-width: 250px;" class="mx-2">
                                    <form action="#"
                                          id="installmentLabelForm"
                                          class="formAjax"
                                          data-modal-id="showInstallmentModal"
                                          data-close-modal-after="false"
                                          data-table-reload="false"
                                          data-flash="true"
                                          data-method="PATCH"
                                          method="POST">
                                        <input name="apply_id" class="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">
                                        <input name="user_id" class="user_id" type="hidden" value="{{ request()->get('user_id') }}">
                                        <input name="visa_id" class="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">
                                        <input name="type" type="hidden" value="updateLabel">
                                        @csrf
                                        @method('PATCH')
                                        <div class="row">
                                            <div class="col-sm-12" >
                                                @component('components.form.select',[
                                                     'items' => \App\Constants\InstallmentConstant::Labels,
                                                     'name'=>'label',
                                                     'id'=>'labelInstalmentModal',
                                                     'placeholder' => 'Please choose',
                                                     //'attributes' => 'onchange=sendLabel()'
                                                 ])@endcomponent
                                            </div>
                                        </div>
                                    </form>

                                </div>
                                @component('components.html.button',[
                                    'modal' => true,
                                    'target' => 'installmentChangeStatusModal',
                                    'btnClass' => 'btn-primary',
                                    'icon' => 'fe-plus',
                                    'id' => 'btnChangeStatusBox',
                                    'title' => 'Change Status',
                               ])@endcomponent
                            </div>

                        </div>
                        <div class="col-md-12 mt-4">
                            <div class="row">
                                <div class="col-md-10 m-auto w-100 d-inline-flex justify-content-between installment-presses-box {{ auth()->user()->lang == 'fa' ? 'rtl' : 'ltr' }}" id="installment-presses-box">
                                </div>
                            </div>
                        </div>

                        <hr>
                        <table class="table table-bordered table-striped w-100"
                               id="tableInstallmentLog">
                            <thead>
                            <tr>
                                <th>{{__("ID")}}</th>
                                <th>{{__("Status")}}</th>
                                <th>{{__("Date")}}</th>
                                <th>{{__("Date (Jalali)")}}</th>
                                <th>{{__("Description")}}</th>
                                <th>{{__("Link")}}</th>
                                <th>{{__("Creator")}}</th>
                                <th>{{__("Created At")}}</th>
                                <th>{{__("Action")}}</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@include('panel.installment.installmentChangeStatusModal')
@include('panel.installment.borrowChangeStatusModal')
@include('panel.installment.thirdPartyChangeStatusModal')

@push('css')
    <style>
        .select2-container--open{
            z-index: 100000 !important;
        }
    </style>
@endpush

@push('js')
    <script>
        let tableInstallmentLog;
        let id;
        //don`t use let or const for  public var
        var loading = $('#modalLoading');
        var parent = $('#installment-info-modal-body');
        var parent2 = $('#installment-change-status-info-modal-body');
        var parent3 = $('#installment-borrow-change-status-info-modal-body');
        var parent4 = $('#third-party-change-status-info-modal-body');

        tableInstallmentLog = $('#tableInstallmentLog').DataTable({
            "processing": true,
            "serverSide": true,
            "searchHighlight": true,
            "pageLength": 5,
            "ajax": {
                "url": "{{ route('installmentlogs.index') }}?installment_id=0",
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
                {"data": 'date_jalali', "className": "text-center"},
                {"data": 'description', "className": "text-center"},
                {"data": 'link', "className": "text-center"},
                {"data": 'creator_id', "className": "text-center"},
                {"data": 'created_at', "className": "text-center"},
                {"data": 'action', "className": "text-center"},
            ],
        });

        $('#showInstallmentModal').on('shown.bs.modal', function (event) {
            loading.removeClass('d-none');
            parent.addClass('d-none');

            $(parent).find("form#installmentLabelForm").trigger("reset");
            $(parent).find("#labelInstalmentModal").removeAttr("onchange");


            id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('installments.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                console.log(data)
                if (data.category_type === "installment") {
                    $(parent).find("#btnChangeStatusBox").attr('data-bs-target', '#installmentChangeStatusModal');
                }else if (data.category_type === "thirdparty") {
                    $(parent).find("#btnChangeStatusBox").attr('data-bs-target', '#thirdPartyChangeStatusModal');
                } else {
                    $(parent).find("#btnChangeStatusBox").attr('data-bs-target', '#borrowChangeStatusModal');
                }

                const formUrl = "{{ route('installments.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parent).find("form#installmentReminderForm").attr('action', fullFormUrl);
                $(parent).find("form#installmentDescriptionForm").attr('action', fullFormUrl);
                $(parent).find("form#installmentLabelForm").attr('action', fullFormUrl);

                $(parent).find('.apply_id').val(data.apply_id);
                $(parent).find('.user_id').val(data.user_id);
                $(parent).find('select#visa_id').val(data.visa_id).change();
                $(parent).find('.visa_id').val(data.visa_id);

                $(parent).find('#full_name').val(data.user.full_name);

                if(data.category.other.type === "borrow"){
                    $(parent).find('#categoryType').val('{{ __("borrow") }}');
                }else if(data.category.other.type === "thirdparty"){
                    $(parent).find('#categoryType').val('{{ __("thirdparty") }}');
                }else if(data.category.other.type === "installment"){
                    $(parent).find('#categoryType').val('{{ __("installment") }}');
                }else{
                    $(parent).find('#categoryType').val('{{ __("other") }}');
                }



                $(parent).find('#categoryIdInstallmentShow').val(data.category_id);
                $(parent).find('#categoryIdInstallmentShow').trigger('change');

                $(parent).find('#labelInstalmentModal').val(data.label ? data.label : 0).change();
                $(parent).find('#labelInstalmentModal').attr('onchange','sendLabel()');

                $(parent).find('#payment_step').val(data.payment_step);
                $(parent).find('#invoice_step').val(data.invoice_step);
                $(parent).find('#price').val(numberFormat(data.price));
                $(parent).find('#gst_percentage').val(data.gst_percentage);
                $(parent).find('#sure_charge').val(data?.sure_charge);
                $(parent).find('#total_price').val(numberFormat(data?.show_full_price));
                $(parent).find('#totalPriceAppendText').html(data.unit);
                console.log(data.show_unit)
                $(parent).find('#priceAppendText').html(data.unit);

                $(parent).find('#reminder_date').val(data.reminder_date_show);
                $(parent).find('#description').val(data.description);

                $(parent3).find('#installment_id').val(data.id);
                $(parent4).find('#installment_id').val(data.id);

                $(parent2).find('#installment_id').val(data.id);
                $(parent2).find('#categoryIdInstallmentShowInChangeStatus').val(data.category_id);
                $(parent2).find('#categoryIdInstallmentShowInChangeStatus').trigger('change');
                if (data.reminder_date !== null) {
                    $(parent).find("#status_reminder_date").val(1).change();
                } else {
                    $(parent).find("#status_reminder_date").val(0).change();
                }
                generateStep();

                loading.addClass('d-none');
                parent.removeClass('d-none');
            });


            generateDataTableLog(id);

            delayToRun(
                function () {


                }, 1500);
        });

        function reminderDateSelect(object) {
            const selected = $(object).val();
            if (selected === "1") {
                $(parent).find("#reminder_date").prop('disabled', false);
            } else {
                $(parent).find("#reminder_date").val('');
                $(parent).find("#reminder_date").prop('disabled', true);
            }
        }

        function sendDescription() {
            delayToRun(function () {
                $(parent).find('#installmentDescriptionForm').submit();
            }, 500);
        }

        function sendLabel(send=true) {
            delayToRun(function () {
                $(parent).find('#installmentLabelForm').submit();
            }, 500);
        }

        function generateDataTableLog(id) {
            var newUrl = "{{ route('installmentlogs.index') }}?installment_id=" + id;
            tableInstallmentLog.ajax.url(newUrl).load();
        }

        function generateStep() {
            let pressesBox = $(parent).find('#installment-presses-box');
            let section = '';
            const fullPath = "{{ route('installments.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                $.each(response.data.status_list, function (key, value) {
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

        function deleteRow(id) {
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender($("#btn_row_" + id).attr('data-href'), 'delete', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $("a#btn_row_" + id).closest('tr').remove();
                                customDelete();
                            });
                        }
                    }, cancel: function () {
                    },
                }
            });
        }
    </script>



@endpush
