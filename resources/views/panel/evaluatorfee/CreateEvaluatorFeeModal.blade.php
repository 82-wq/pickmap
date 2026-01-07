<div class="modal fade" id="CreateEvaluatorFeeModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content" id="modalBodyCreateEvaluatorFeeModal">
            <div class="modal-header">
                <span>{{ __("Create New Installment") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('evaluatorfee.store')  }}"
                      class="formAjax"
                      data-modal-id="CreateEvaluatorFeeModal"
                      data-close-modal-after="true"
                      data-table-reload="true"
                      method="POST">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id') }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">
                    <input name="type" type="hidden" value="CreateNewEvaluatorFee">
                    <input name="audit_agent_id" type="hidden" value="{{ isset($apply) ? $apply->audit_agent_id : ''}}">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.select',[
                                'items' => \App\Constants\EvaluatorFeeConstant::PAYMENT_TYPES,
                                'placeholder' => 'Please choose',
                                'name' => 'payment_type',
                                'id' => 'paymentTypeSelect',
                                'required' => 'required',
                                'label' => 'Payment type',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.select',[
                                'items' => \App\Constants\EvaluatorFeeConstant::PAYER_TYPES,
                                'name' => 'payer_type',
                                'required' => 'required',
                                'label' => 'Payer type',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="d-none" id="FixedType">
                            <div class="col-md-12">
                                @component('components.form.input',[
                                    'name' => 'price',
                                    'required' => 'required',
                                    'label' => 'Price',
                                    'class'=> 'justNumber ',
                                    'required' => 'required',
                                    'inputGroup' => true,
                                    'inputAppend' => true,
                                    'inputAppendText' => '$',
                                ])@endcomponent
                            </div>
                            <div class="col-md-12">
                                @component('components.form.input',[
                                    'name' => 'payment_step',
                                    'label' => 'Payment step',
                                    'attributes'  => 'maxlength=50 ',
                                ])@endcomponent
                            </div>
                        </div>
                        <div class="d-none" id="HourlyType">
                            <div class="col-md-12">
                                @component('components.form.input',[
                                    'name' => 'hourly_price',
                                    'required' => 'required',
                                    'label' => 'Price by hour',
                                    'class'=> 'justNumber ',
                                    'required' => 'required',
                                    'inputGroup' => true,
                                    'inputAppend' => true,
                                    'inputAppendText' => '$',
                                ])@endcomponent
                            </div>
                        </div>


                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                'name' => 'description',
                                'label' => 'Description',
                                 'attributes'  => 'rows=5 ',
                                 'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12" >
                            <button type="submit" class="btn btn-success btn-block">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('js')

    <script>
        const parentModalBodyCreateEvaluatorFeeModal = $("#modalBodyCreateEvaluatorFeeModal");

        $('#CreateEvaluatorFeeModal').on('show.bs.modal', function (event) {
            $(parentModalBodyCreateEvaluatorFeeModal).find("select#paymentTypeSelect").val("0").change();
        });


        $(parentModalBodyCreateEvaluatorFeeModal).find('select#paymentTypeSelect').change(function (e) {
            let selectedItem = $(this).find('option:selected').val();
            let FixedType = $(parentModalBodyCreateEvaluatorFeeModal).find("#FixedType");
            let HourlyType = $(parentModalBodyCreateEvaluatorFeeModal).find("#HourlyType");
            FixedType.find('input').attr('disabled','disabled');
            HourlyType.find('input').attr('disabled','disabled');
            FixedType.addClass('d-none');
            HourlyType.addClass('d-none');

            if(selectedItem === "Hourly"){
                HourlyType.removeClass('d-none');
                HourlyType.find('input').removeAttr('disabled');
            }
            if(selectedItem === "Fixed"){
                FixedType.removeClass('d-none');
                FixedType.find('input').removeAttr('disabled');
            }
        });
    </script>
@endpush