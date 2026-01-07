@extends(panelBladeType(), ["page_title"=> __('Group services assignment')])

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Group services assignment') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card" id="createNewReservationModal">
                    <div class="card-body">

                        <div id="bell-create-by-filter-modal-body">
                            <form action="{{ route('group-services-assignment.store') }}"
                                  class="formAjax row"
                                  method="POST"
                                  data-close-modal-after="true"
                                  data-modal-id="createNewReservationModal"
                                  data-table-reload="true"
                                  data-reload-function="true"
                                  data-function-name="reloadFiveXWallet"
                                  data-function-run-delay="0"
                                  data-flash="true"
                                  data-method="POST">

                                @csrf
                                <input name="type" type="hidden" value="5X">

                                <div class="col-sm-4">
                                    @component('components.form.select',[
                                        'name' => 'filter',
                                        'id' => 'filterCreatNewBellByFilter',
                                        'label' => 'Users',
                                        'items' => ['allUsers'=>'all users','someUsers'=>'some users','byVisa'=>'by visa'],
                                        'itemsKeyValue' => true,
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-8 d-none" id="visaBoxBellModal">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <x-visa-list filter="{{ FALSE }}"/>
                                        </div>
                                        <div class="col-md-6">
                                            @component('components.form.select',[
                                               'name' => 'contract_type',
                                               'id' => 'contractTypeCreatNewBellByFilter',
                                               'label' => 'Contract type',
                                               'items' => ['Both','Dollar','Rial'],
                                           ])@endcomponent
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-8 d-none" id="userBoxBellModal">
                                    <x-user-list filter="{{ FALSE }}" multiple="{{ TRUE }}"/>
                                </div>
                                <hr>

                                <div class="row">
                                    <div class="col-sm-4">
                                    @component('components.form.select',[
                                            'name' => 'service_id',
                                            'id' => 'serviceId',
                                            'class' => 'service_id',
                                            'label' => 'Service',
                                            'required' => 'required',
                                        ])@endcomponent
                                    </div>
                                    <div class="col-sm-4">
                                        <label for="max_amount">{{ __("Amount") }} <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group my-group">
                                            <input name="max_amount" id="max_amount" class="form-control" type="number"
                                                   required disabled>
                                            <label for="unit"></label>
                                            <input name="unit" id="unit" class="form-control unit text-center"
                                                   type="text"
                                                   style="max-width: 88px;border-radius: 5px 0 0 5px;" disabled>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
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
                                    <div class="col-sm-3">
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
                                    <div class="col-sm-3">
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
                                    <div class="col-sm-3">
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
                                    <div class="col-sm-3">
                                        @component('components.form.input',[
                                          'name' => 'maximum_usage_time',
                                          'label' => 'Maximum Usage Time',
                                          'attributes'=> 'data-date-format=dd/mm/yyyy ',
                                          'autocomplete' => 'off',
                                          'class' => 'datepicker',
                                      ])@endcomponent
                                    </div>
                                    <div class="col-sm-12 text-center">
                                        <p style="font-size: 10px;color: #f95a5a;">
                                            ( {{ __("Original Price") }} * {{ __("5X Use Percent") }} ) / 100
                                            = {{ __("Withdrawal amount from user credit") }}
                                        </p>
                                    </div>
                                </div>
                                <hr>

                                <div class="row">
                                    <div class="col">
                                        <label><p></p></label>
                                        <button class="btn btn-success btn-block" type="submit">{{ __("Save and update") }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>

        // select users
        const parent = $("#bell-create-by-filter-modal-body");
        $(parent).find('select#filterCreatNewBellByFilter').change(function (e) {
            let selectedItem = $(this).find('option:selected');
            const value = selectedItem.val();
            $(parent).find('#user_id').val(null).trigger('change');
            if (value === 'allUsers') {
                $(parent).find('#visaBoxBellModal').addClass('d-none');
                $(parent).find('#userBoxBellModal').addClass('d-none');
                $(parent).find('#userBoxBellModal select,#visaBoxBellModal select').attr('disabled', 'disabled');
            } else if (value === 'someUsers') {
                $(parent).find('#visaBoxBellModal').addClass('d-none');
                $(parent).find('#userBoxBellModal').removeClass('d-none');

                $(parent).find('#visaBoxBellModal select').attr('disabled', 'disabled');
                $(parent).find('#userBoxBellModal select').removeAttr('disabled');
            } else if (value === 'byVisa') {
                $(parent).find('#visaBoxBellModal').removeClass('d-none');
                $(parent).find('#userBoxBellModal').addClass('d-none');

                $(parent).find('#userBoxBellModal select').attr('disabled', 'disabled');
                $(parent).find('#visaBoxBellModal select').removeAttr('disabled');
            }
        });


        // services
        $(document).ready(function() {
            $('#service_id').select2({
                dropdownParent: $(this).find('.modal-content')
            });
            serviceList(null, null,'5X');
        })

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
