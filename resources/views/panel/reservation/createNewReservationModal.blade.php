<div class="modal fade" id="createNewReservationModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Create new") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body  w-100" id="reservation-create-modal-body">
                <form action="{{ route('reservations.store')  }}"
                      class="formAjax"
                      method="POST"
                      data-close-modal-after="true"
                      data-modal-id="createNewReservationModal"
                      data-table-reload="true"
                      data-reload-function="true"
                      data-function-name="reloadFiveXWallet"
                      data-function-run-delay="0"
                      data-flash="true"
                      data-method="POST">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id')  }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id')  }}">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id')  }}">
                    <input name="type" type="hidden" value="5X">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-sm-7">
                            @component('components.form.select',[
                                'name' => 'service_id',
                                'class' => 'service_id',
                                'label' => 'Service',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-sm-5 d-flex align-items-center">
                                @component('components.html.button',[
                                    'modal' => true,
                                    'target' => 'createServiceModal',
                                    'btnClass' => 'btn-primary d-block w-100',
                                    'icon' => 'fe-plus',
                                    'title' => 'Create new'
                                ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            <label for="max_amount">{{ __("Amount") }} <span class="text-danger">*</span></label>
                            <div class="input-group my-group">
                                <input name="max_amount" id="max_amount" class="form-control" type="number"
                                       required disabled>
                                <label for="unit"></label>
                                <input name="unit" id="unit" class="form-control unit text-center" type="text"
                                       style="max-width: 88px;border-radius: 5px 0 0 5px;" disabled>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.input',[
                               'name' => 'original_price',
                               'label' => 'Original Price',
                               'required' => 'required',
                               'attributes' => 'disabled',
                               'type' => 'number',
                               'class' => 'calculate',
                               'inputGroup' => true,
                               'inputAppend' => true,
                               'inputAppendText' => 'Dollar'
                           ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.input',[
                               'name' => 'discount_percent',
                               'label' => '5X Use Percent',
                               'required' => 'required',
                                'value' => '100',
                               'type' => 'number',
                               'class' => 'calculate1',
                               'attributes'=> 'min=0 max=100'
                           ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.input',[
                              'name' => 'price_paid',
                              'label' => 'Price Paid Cash',
                              'required' => 'required',
                              'type' => 'number',
                              'class' => 'calculate',
                              'value' => '0',
                              'inputGroup' => true,
                              'inputAppend' => true,
                              'inputAppendText' => 'Dollar'
                          ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.input',[
                              'name' => 'calculated',
                              'label' => 'Withdrawal amount from user credit',
                              'required' => 'required',
                              'attributes'=> 'disabled',
                              'type' => 'number',
                              'class' => 'calculate',
                              'inputGroup' => true,
                              'inputAppend' => true,
                              'inputAppendText' => 'Dollar'
                          ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.input',[
                              'name' => 'maximum_usage_time',
                              'label' => 'Maximum Usage Time',
                              'attributes'=> 'data-date-format=dd/mm/yyyy ',
                              'autocomplete' => 'off',
                              'class' => 'datepicker',
                          ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <p style="font-size: 10px;color: #f95a5a;">
                                ( {{ __("Original Price") }} * {{ __("5X Use Percent") }} ) / 100
                                = {{ __("Withdrawal amount from user credit") }}
                            </p>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12" dir="auto">
                            <button type="submit" class="btn btn-success btn-block">{{ __("Save And Update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        const parent = $("#reservation-create-modal-body");
        $('#createNewReservationModal').on('shown.bs.modal', function (event) {
            $(this).find('.select2').select2({
                dropdownParent: $(this).find('.modal-content')
            });
            serviceList(null, null,'5X');
        });


        $(".calculate1").on("input", function () {
            var original_price = $('#original_price').val();
            var discount_percent = $('#discount_percent').val();
            var calculated = (original_price * discount_percent) / 100;
            var price_paid = original_price - calculated;
            $("#calculated").val(calculated);
            $('#price_paid').val(price_paid);
        });

        $(".calculate2").on("input", function () {
            var original_price = $('#original_price').val();
            var price_paid = $('#price_paid').val();
            var calculated = original_price - price_paid;
            var discount_percent = (calculated * 100) / original_price;
            $('#discount_percent').val(discount_percent);
            $("#calculated").val(calculated);
        });


        $(parent).find('select.service_id').change(function (e) {
            let selectedItem = $(this).find('option:selected');
            $(parent).find('#original_price').val(selectedItem.data('price'));
            $(parent).find('#calculated').val(selectedItem.data('price'));
            $(parent).find('#max_amount').val(selectedItem.data('amount'));
            $(parent).find('#unit').val(selectedItem.data('unit'));
        });
        function reloadFiveXWallet(){
            let fiveXCredit = $("#5x-credit");
            let urlApply = '{{ route('applies.info') }}?id={{ request()->get('apply_id') }}';
            ajaxSender(urlApply,'get','get','',function (response){
                fiveXCredit.html(preDollar(numberFormat(response.balance_gift_wallet)));
                fiveXCredit.addClass('text-danger');
                runAnimation('5x-credit','animate__heartBeat');
                delayToRun(function (){
                    fiveXCredit.removeClass()
                },3000);
            });
        }
    </script>
@endpush