
<div class="modal fade" id="showReservationLogModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("View Reservation Log information") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="modalLoading" class="">
                <img src="{{ asset('assets/panel/images/search.gif') }}" class="w-75 d-block m-auto" alt="loading image">
            </div>
            <div class="modal-body w-100 d-none" id="reservation-log-info-modal-body">
                <div class="row">
                    <div class="col-md-4">
                        @component('components.form.input',[
                            'name' => 'full_name',
                            'label' => 'Client name',
                            'attributes' => 'disabled'
                        ])@endcomponent
                    </div>
                    <div class="col-md-4">
                        @component('components.form.input',[
                            'name' => 'service_name',
                             'label' => 'Service name',
                            'attributes' => 'disabled'
                        ])@endcomponent
                    </div>
                    <div class="col-md-4">
                        @component('components.form.input',[
                            'name' => 'visa_name',
                             'label' => 'Visa Name',
                            'attributes' => 'disabled'
                        ])@endcomponent
                    </div>
                    <div class="col-sm-4">
                        @component('components.form.input',[
                           'name' => 'original_price',
                           'label' => 'Original Price',
                           'attributes' => 'disabled',
                           'inputGroup' => true,
                           'inputAppend' => true,
                           'inputAppendText' => 'AUD',
                       ])@endcomponent
                    </div>
                    <div class="col-sm-4">
                        @component('components.form.input',[
                           'name' => 'discount_percent',
                           'label' => '5X Use Percent',
                           'attributes' => 'disabled',
                            'inputGroup' => true,
                           'inputAppend' => true,
                           'inputAppendText' => '%',
                       ])@endcomponent
                    </div>
                    <div class="col-sm-4">
                        @component('components.form.input',[
                           'name' => 'price_paid',
                           'label' => 'Price Paid',
                           'attributes' => 'disabled',
                            'inputGroup' => true,
                           'inputAppend' => true,
                           'inputAppendText' => 'AUD',
                       ])@endcomponent
                    </div>
                    <div class="col-md-4" id="maxAmountDiv">
                        @component('components.form.input',[
                            'name' => 'maxAmount',
                            'label' => 'Max Amount',
                            'attributes' => 'disabled',
                            'inputGroup' => true,
                            'inputAppend' => true,
                            'inputAppendId' => 'maxAmount_append',
                        ])@endcomponent
                    </div>
                    <div class="col-md-4" id="usageAmountDiv">
                        @component('components.form.input',[
                            'name' => 'usageAmount',
                            'label' => 'Usage Amount',
                            'class' => 'text-danger',
                            'attributes' => 'disabled',
                            'inputGroup' => true,
                            'inputAppend' => true,
                            'inputAppendId' => 'usageAmount_append',
                            'inputAppendClass' => 'text-danger'
                        ])@endcomponent
                    </div>
                    <div class="col-md-4" id="remainingAmountDiv">
                        @component('components.form.input',[
                            'name' => 'remainingAmount',
                            'label' => 'Remaining Amount',
                            'class' => 'text-success',
                            'attributes' => 'disabled',
                            'inputGroup' => true,
                            'inputAppend' => true,
                            'inputAppendId' => 'remainingAmount_append',
                            'inputAppendClass' => 'text-success'
                        ])@endcomponent
                    </div>
                </div>
                <hr>
                <table class="table table-bordered table-striped w-100" id="datatableTableReservationLog">
                    <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <th class="text-center">{{ __("Date Used") }}</th>
                        <th class="text-center">{{ __("Use Amount") }}</th>
                        <th class="text-center">{{ __("Description") }}</th>
                        <th class="text-center">{{ __("Action") }}</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        let datatableTableReservationLog;
        let id;
        let visa_id = "{{ request()->get('visa_id') }}";
        let user_id = "{{ request()->get('user_id') }}";
        let reservation_id = 0;
        const loading = $('#modalLoading');
        const parent2 = $('#reservation-log-info-modal-body');

        datatableTableReservationLog = $('#datatableTableReservationLog').DataTable({
            "processing": true,
            "serverSide": true,
            "searchHighlight": true,
            "pageLength": 5,
            "ajax": {
                "url": "{{ route('filenotes.index') }}?visa_id={{ request()->get('visa_id') }}&user_id={{ request()->get('user_id') }}",
                "dataType": "json",
                "type": "GET",
                "data": {"_token": "<?= csrf_token() ?>"}
            },
            "order": [[0, 'desc']],
            "stateSave": false,
            "stateDuration": 0,
            "columns": [
                {"data": "id", "className": "text-center"},
                {"data": 'date_used', "className": "text-center"},
                {"data": 'amount', "className": "text-center"},
                {"data": 'subject', "className": "text-center"},
                {"data": 'action', "className": "text-center"},
            ],
        });

        $('#showReservationLogModal').on('show.bs.modal', function (event) {
            loading.removeClass('d-none');
            parent2.addClass('d-none');
            id = $(event.relatedTarget).data('id');
            reservation_id = 0;
            generateModal();
            delayToRun(
                function () {
                    loading.addClass('d-none');
                    parent2.removeClass('d-none');
                }, 1500);
        });

        function generateModal() {
            const fullPath = "{{ route('reservations.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            let parameter = "visa_id=" + visa_id + "&user_id=" + user_id + "&reservation_id=" + reservation_id;
            ajaxSender(fullUrl, 'get', 'get', parameter, function (response) {
                if(response.status === "Error"){
                    $("#showFileNoteLogModal").modal('hide');
                    return;
                }
                const data = response.data;
                reservation_id = data.reservation_id;
                visa_id = data.visa_id;
                user_id = data.user_id;

                $(parent2).find('#full_name').val(data.user_name);
                $(parent2).find('#service_name').val(data.service_name);
                $(parent2).find('#visa_name').val(data.visa_name);
                $(parent2).find('#original_price').val(data.original_price);
                $(parent2).find('#discount_percent').val(data.discount_percent);
                $(parent2).find('#price_paid').val(data.price_paid);

                $(parent2).find('#maxAmount').val(data.maxAmount);
                $(parent2).find('#maxAmount_append').html(data.unit);

                $(parent2).find('#usageAmount').val(data.usageAmount);
                $(parent2).find('#usageAmount_append').html(data.unit);

                $(parent2).find('#remainingAmount').val(data.remainingAmount);
                $(parent2).find('#remainingAmount_append').html(data.unit);

                generateDataTableLog();
            });
        }

        function generateDataTableLog() {
            var newUrl = "{{ route('filenotes.index') }}?visa_id=" + visa_id + "&user_id=" + user_id + "&reservation_id=" + reservation_id;
            datatableTableReservationLog.ajax.url(newUrl).load();
        }

        function customDelete() {
            generateModal();
        }
    </script>
@endpush