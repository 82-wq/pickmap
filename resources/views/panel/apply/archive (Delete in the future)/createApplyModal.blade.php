<div class="modal fade" id="CreateModalApply" role="dialog" aria-labelledby="CreateModalApplyTitle"
     aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                {{ __("Create New Apply") }}
            </div>
            <div class="modal-body">
                <form action="{{ route('applies.store')  }}" class="formAjax" method="POST" data-log="false">
                    <input name="user_id" type="hidden" value="{{ $user->id  }}">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __("Visa") }} <span class="text-danger">*</span></label>
                                <select name="visa_id" class="select2 form-control visa_id" id="visa_id"
                                        data-filter="false"></select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __("Country") }} <span class="text-danger">*</span></label>
                                <select name="country_id" class="select2 form-control country_id" id="country_id"
                                        data-filter="true"></select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __("State") }} <span class="text-danger">*</span></label>
                                <select name="state_id" class="select2 form-control state_id" id="state_id"
                                        data-filter="true"></select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            @component('components.form.input',[
                                'name' => 'file_number',
                                'label' => 'File Number',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __("Date Of Grant") }}</label>
                                <input name="date_of_grant" class="form-control datepicker"
                                       data-date-format='dd/mm/yyyy' autocomplete="off"/>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __("Entry Deadline") }}</label>
                                <input name="entry_deadline" class="form-control datepicker"
                                       data-date-format='dd/mm/yyyy' autocomplete="off"/>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __("First Entry") }}</label>
                                <input name="first_entry" class="form-control datepicker"
                                       data-date-format='dd/mm/yyyy' autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __("Invitation Date") }}</label>
                                <input name="invitation_date" class="form-control datepicker"
                                       data-date-format='dd/mm/yyyy' autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __("Must Not Arrive After") }}</label>
                                <input name="must_not_arrive_after" class="form-control datepicker"
                                       data-date-format='dd/mm/yyyy' autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="" class="text-capitalize">{{ __("Estimated Time") }}</label>
                                <div class="input-group my-group">
                                    <input type="text" name="estimated_time" class="form-control" id="">
                                    <input type="text" class="form-control text-center" disabled value="{{ __("Hour") }}" style="border-top-right-radius: 0px;border-bottom-right-radius: 0px;border-top-left-radius: 5px;border-bottom-left-radius: 5px; max-width: 97px;">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="" class="text-capitalize text-danger">{{ __("5X Credit") }}</label>
                                <div class="input-group my-group">
                                    <input type="text" name="gift_wallet" class="form-control" id="">
                                    <input type="text" class="form-control text-center" disabled value="{{ __("Dollar") }}" style="border-top-right-radius: 0px;border-bottom-right-radius: 0px;border-top-left-radius: 5px;border-bottom-left-radius: 5px; max-width: 97px;">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>{{ __('Status') }}<i class="text-danger">*</i></label>
                                {!! SelectConstantList(['fake','open','close'],'status',[ old('status')]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            @component('components.form.textarea',[
                               'name'=> 'state_requirements',
                               'label'=>'State Requirements',
                               'class'=>'edit-text',
                               ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            @component('components.form.textarea',[
                                'name' => 'description',
                                'label' => 'Description',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button class="btn btn-success">{{ __("Save") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
