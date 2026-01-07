<div class="modal fade" id="createCallModal" role="dialog" aria-labelledby="createCallModal"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>{{ __("Create New Call") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('calls.store')  }}"
                      class="formAjax"
                      method="POST"
                      data-method="POST"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="createCallModal"
                      data-table-reload="true">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id') }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.select',[
                                'name' => 'contact_with',
                                'items' => ['user' => 'Client call' , 'accountant' => 'Accounting call'],
                                'itemsKeyValue' => true,
                                'required' => 'required',
                                'label' => 'Contact With',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.select',[
                                'name' => 'period',
                                'items' => ['1' => 'Once a month' , '2' => 'Twice a month', '3' => 'Third a month'],
                                'itemsKeyValue' => true,
                                'required' => 'required',
                                'label' => 'Period Call',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="day">{{ __("When Day") }} <span class="text-danger">*</span></label>
                                <select name="day" id="day" class="select2 form-control" data-filter="false">
                                    <option value="" selected disabled>{{__("Please Choose")}}</option>
                                    @php $i = 1; @endphp
                                    @for($i ; $i < 31 ; $i++)
                                        <option value="{{ $i }}">{{ __("every") .' '. $i .' ' . __("months") }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>{{ __("Number of Repetitions") }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text p-2">
                                            <input name="type" type="radio" value="dataNumber" onclick="handleClick(this.value);">
                                        </div>
                                    </div>
                                    <input name="end_number_period" id="end_number_period" type="text" class="form-control" style="border-top-left-radius: 5px;border-bottom-left-radius: 5px;border-top-right-radius: 0px;border-bottom-right-radius: 0px;">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>{{ __("End of call period") }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text p-2">
                                            <input name="type" type="radio" value="dataPeriod" onclick="handleClick(this.value);">
                                        </div>
                                    </div>
                                    <input name="end_date_period" id="end_date_period" class="form-control datepicker"
                                           data-date-format='dd/mm/yyyy' autocomplete="off" style="border-top-left-radius: 5px;padding:0px!important;border-bottom-left-radius: 5px;border-top-right-radius: 0px;border-bottom-right-radius: 0px;">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="checkbox_call_on_date">
                                <label class="form-check-label" for="checkbox_call_on_date">{{__('Call on the specified date')}}</label>
                            </div>
                            @component("components.form.input",[
                                'name' => 'call_on_date',
                                'class' => 'datepicker d-none',
                                'autocomplete' => "off",
                                'placeholder' => 'd/m/Y',
                                'attributes' => 'data-provide=datepicker placeholder=00/00/0000'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button class="btn btn-success btn-block">{{ __("Save") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        handleClick();

        function handleClick (value = null) {
            $("#end_date_period").val('').prop('disabled', true);
            $('#end_number_period').val('').prop('disabled', true);
            if (value === 'dataPeriod') {
                $("#end_date_period").prop('disabled', false);
            } else if (value === 'dataNumber') {
                $("#end_number_period").prop('disabled', false);
            }
        }

        // set disabled
        $('#checkbox_call_on_date').change(function () {
            if(this.checked) {
                $('#call_on_date').removeClass('d-none')
                setDisabled(true)
            } else {
                $('#call_on_date').addClass('d-none')
                setDisabled(false)
            }
        })
        function setDisabled(type) {
            $('#period, #day, input[name=type]').prop('disabled', type);
        }

        // call on date set null
        $(document).ready(function () {
            $('#createCallModal').on('shown.bs.modal', function () {
                $('#call_on_date').val('')
                $('#call_on_date').addClass('d-none')
                $('#checkbox_call_on_date').prop('checked', false)
                setDisabled(false)
            })
        })
    </script>
@endpush
