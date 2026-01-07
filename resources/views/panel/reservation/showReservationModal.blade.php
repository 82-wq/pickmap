{{--<div class="modal fade" id="showReservationModal" role="dialog" aria-modal="true">--}}
{{--    <div class="modal-dialog modal-xl modal-dialog-centered">--}}
{{--        <div class="modal-content">--}}
{{--            <div class="modal-header">--}}
{{--                <span>{{ __("Show details") }}</span>--}}
{{--                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>--}}
{{--            </div>--}}
{{--            <div class="modal-body" id="reservation-show-info-modal-body">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-sm-4">--}}
{{--                        @component('components.form.input',[--}}
{{--                           'name' => 'full_name',--}}
{{--                           'label' => 'Client name',--}}
{{--                           'class' => 'fw-bold',--}}
{{--                           'attributes' => 'disabled'--}}
{{--                       ])@endcomponent--}}
{{--                    </div>--}}
{{--                    <div class="col-sm-4">--}}
{{--                        @component('components.form.input',[--}}
{{--                           'name' => 'max_amount_unit',--}}
{{--                           'label' => 'Max Amount',--}}
{{--                           'attributes' => 'disabled',--}}
{{--                           'inputGroup' => true,--}}
{{--                           'inputAppend' => true,--}}
{{--                           'inputAppendId' => 'max_amount_unit_append'--}}
{{--                       ])@endcomponent--}}
{{--                    </div>--}}
{{--                    <div class="col-sm-4">--}}
{{--                        @component('components.form.input',[--}}
{{--                           'name' => 'original_price',--}}
{{--                           'label' => 'Original Price',--}}
{{--                           'attributes' => 'disabled',--}}
{{--                           'inputGroup' => true,--}}
{{--                           'inputAppend' => true,--}}
{{--                           'inputAppendText' => 'AUD',--}}
{{--                       ])@endcomponent--}}
{{--                    </div>--}}
{{--                    <div class="col-sm-4">--}}
{{--                        @component('components.form.input',[--}}
{{--                           'name' => 'discount_percent',--}}
{{--                           'label' => '5X Use Percent',--}}
{{--                           'attributes' => 'disabled',--}}
{{--                            'inputGroup' => true,--}}
{{--                           'inputAppend' => true,--}}
{{--                           'inputAppendText' => '%',--}}
{{--                       ])@endcomponent--}}
{{--                    </div>--}}
{{--                    <div class="col-sm-4">--}}
{{--                        @component('components.form.input',[--}}
{{--                           'name' => 'price_paid',--}}
{{--                           'label' => 'Price Paid',--}}
{{--                           'attributes' => 'disabled',--}}
{{--                            'inputGroup' => true,--}}
{{--                           'inputAppend' => true,--}}
{{--                           'inputAppendText' => 'AUD',--}}
{{--                       ])@endcomponent--}}
{{--                    </div>--}}
{{--                    <div class="col-sm-4">--}}
{{--                        @component('components.form.input',[--}}
{{--                           'name' => 'remaining_amount',--}}
{{--                           'label' => 'Remaining Amount',--}}
{{--                           'class' => 'text-danger',--}}
{{--                           'attributes' => 'disabled',--}}
{{--                           'inputGroup' => true,--}}
{{--                           'inputAppend' => true,--}}
{{--                           'inputAppendId' => 'remaining_amount_append',--}}
{{--                           'inputAppendClass' => 'text-danger'--}}
{{--                       ])@endcomponent--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <hr>--}}
{{--                <div class="row">--}}
{{--                    <div class="col-sm-12">--}}
{{--                        <table class="table table-hover table-striped">--}}
{{--                            <thead class="table-dark">--}}
{{--                                <tr>--}}
{{--                                    <td class="text-center">#</td>--}}
{{--                                    <th class="text-center">{{ __("Date Used") }}</th>--}}
{{--                                    <th class="text-center">{{ __("Use Amount") }}</th>--}}
{{--                                    <th class="text-center">{{ __("Description") }}</th>--}}
{{--                                    <th class="text-center">{{ __("Created At") }}</th>--}}
{{--                                </tr>--}}
{{--                            </thead>--}}
{{--                            <tbody id="showReservationModalTableBody">--}}

{{--                            </tbody>--}}
{{--                        </table>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}


{{--@push('js')--}}
{{--    <script>--}}
{{--        $('#showReservationModal').on('show.bs.modal', function (event) {--}}
{{--            var parent = $("#reservation-show-info-modal-body");--}}
{{--            const table = $(parent).find('#showReservationModalTableBody');--}}
{{--            var id = $(event.relatedTarget).data('id');--}}
{{--            const fullPath = "{{ route('reservations.show', ':path') }}";--}}
{{--            const fullUrl = fullPath.replace(':path', id);--}}
{{--            ajaxSender(fullUrl, 'get', 'get', '', function (response) {--}}
{{--                console.log(response);--}}
{{--                const data = response.data;--}}
{{--                $(parent).find('#full_name').val(data.user.full_name);--}}

{{--                $(parent).find('#max_amount_unit').val(data.max_amount);--}}
{{--                $(parent).find('#max_amount_unit_append').html(data.unit);--}}
{{--                $(parent).find('#original_price').val(data.original_price);--}}
{{--                $(parent).find('#discount_percent').val(data.discount_percent);--}}
{{--                $(parent).find('#price_paid').val(data.price_paid);--}}

{{--                $(parent).find('#remaining_amount').val((data.max_amount - data.reservation_logs_sum_amount));--}}
{{--                $(parent).find('#remaining_amount_append').html(data.unit);--}}


{{--                let row = '';--}}
{{--                $.each(data.reservation_logs, function (key, value) {--}}
{{--                    row += '<tr>';--}}
{{--                    row += '<td class="text-center">' + (++key) + '</td>';--}}
{{--                    row += '<td class="text-center">' + value.show_date_used + '</td>';--}}
{{--                    row += '<td class="text-center">' + value.amount + ' ' + data.unit + '</td>';--}}
{{--                    row += '<td class="text-center">' + value.description + '</td>';--}}
{{--                    row += '<td class="text-center">' + value.show_created_at + '</td>';--}}
{{--                    row += '</tr>';--}}
{{--                });--}}
{{--                table.empty();--}}
{{--                table.html(row);--}}
{{--            });--}}
{{--        });--}}
{{--    </script>--}}
{{--@endpush--}}