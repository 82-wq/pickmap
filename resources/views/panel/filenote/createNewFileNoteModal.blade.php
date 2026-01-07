<div class="modal fade" id="createNewFileNoteModal" role="dialog" aria-labelledby="createNewFileNoteModalTitle"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>{{ __("Create New File note") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="filenote-create-info-modal-body">
                <form action="{{ route('filenotes.store')  }}"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="createNewFileNoteModal"
                      data-table-reload="true"
                      data-flash="true"
                      method="POST">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id')  }}">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id')  }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id')  }}">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-sm-12" id="modalAlert"></div>
                    </div>
                    <div class="row">
                        {{--
                            این قسمت به دلیل پیچیده کردن روند کار حذف شده
                        <div class="col-md-3">
                            @component('components.form.select',[
                                'name' => 'reservation_id',
                                'class' => 'reservation_id',
                                'label' => 'Service Name',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="max_amount">{{ __("Remaining time of user service") }}
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group my-group">
                                    <input id="max_amount" class="form-control" disabled>
                                    <span class="input-group-text unit" style="min-width: 88px;"></span>
                                </div>
                            </div>
                        </div>
                        --}}
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="amount">{{ __("Amount of use now") }} <span class="text-danger">*</span></label>
                                <div class="input-group my-group">
                                    <input name="amount" id="amount"
                                           onkeypress="return onlyNumberKey(event)"
                                           class="form-control justNumber" type="text" required autocomplete="off">
                                    <input name="unit" id="unit" class="form-control" type="hidden">
                                    <span class="input-group-text unit" style="min-width: 88px;">{{ __('Minutes') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            @component('components.form.input',[
                                'name' => 'date_used',
                                'id' => 'date_used',
                                'label' => 'Using date',
                                'class' => 'datepicker',
                                'autocomplete' => 'off',
                                'attributes' => "data-date-format=dd/mm/yyyy "
                            ])@endcomponent
                        </div>
                        <div class="col-lg-3">
                            @component('components.form.select',[
                                'items' => \App\Constants\FileNoteConstant::DEPARTMENTS,
                                'name' => 'department',
                                'id' => 'department_create',
                                'label' => 'دپارتمان',
                            ])@endcomponent
                        </div>
                        <div class="col-lg-3">
                            @component('components.form.select',[
                                'items' => \App\Constants\FileNoteConstant::LevelOfImportanceKey,
                                'name' => 'level_of_important',
                                'selected'=> \App\Constants\FileNoteConstant::LevelOfImportance_normal,
                                'id' => 'level_of_important_create_modal',
                                'pleasechoose' => true,
                                'label' => 'سطح اهمیت',
                            ])@endcomponent
                        </div>

                        @role(['superAdmin','userCanSetOperatorIdInFileNote'])
                            <div class="col-lg-12">
                                @component('components.form.select',[
                                  'name' => 'creator_id',
                                  'class' => 'creator_id',
                                  'label' => 'Creator',
                                  'required' => 'required',
                                  ])@endcomponent
                            </div>
                        @endrole
                        <div class="col-lg-12">
                            @component('components.form.textarea',[
                               'name' => 'description',
                               'label' => 'Description',
                               'attributes' => 'style=height:300px ',
                               'class' => 'text-editor '
                           ])@endcomponent
                        </div>
                        <div class="col-lg-12">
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
        let parentFileNote = $('#filenote-create-info-modal-body');

        $('#createNewFileNoteModal').on('shown.bs.modal', function (event) {
            const parent = $('#filenote-create-info-modal-body');
            // const id = $(event.relatedTarget).data('id');
            {{--const parameter = '?user_id={{ request()->get('user_id') }}&visa_id={{ request()->get('visa_id') }}&apply_id={{ request()->get('apply_id') }}'--}}
            {{--const fullPath = "{{ route('reservations.list', ':path') }}";--}}
            // const fullUrl = fullPath.replace(':path', id);
            {{--let select = '<option value="" disabled="" selected>{{ __('Please choose') }}</option>';--}}
            {{--let arrayObj = [];--}}
            {{--let fileNote = '';--}}
            {{--let fiveX = '';--}}
            // ajaxSender(fullUrl, 'get', 'get', parameter, function (response) {
            //     $.each(response.data, function (key, value) {
            //         if(value.type === '5X'){
            //             fiveX += '<option data-max-amount="'+value['max_amount']+'" data-unit="'+value['unit']+'" data-unit-fa="'+value['show_unit']+'" value="' + value['id'] + '">' + value['service_name'] +' ('+ value['type'] +')' + '</option>';
            //         }else if(value.type === 'FileNote'){
            //             fileNote += '<option data-max-amount="'+value['max_amount']+'" data-unit="'+value['unit']+'" data-unit-fa="'+value['show_unit']+'" value="' + value['id'] + '">' + value['service_name'] +' ('+ value['type'] +')' + '</option>';
            //         }else{
            //             select += '<option data-max-amount="'+value['max_amount']+'" data-unit="'+value['unit']+'" data-unit-fa="'+value['show_unit']+'" value="' + value['id'] + '">' + value['service_name'] +' ('+ value['type'] +')' + '</option>';
            //         }
            //     });
            //
            //     let row = '<optgroup label="FileNote">'+fileNote+'</optgroup>';
            //     row += '<optgroup label="5X">'+fiveX+'</optgroup>';
            //     row += '<optgroup label="other">'+select+'</optgroup>';
            //     $(parent).find("#reservation_id").html(row);
            // });

            ajaxSender('{{ url('/') }}/api/panel/v1/expert', 'get', 'get', '', function (response) {
                let data = response.data;
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        row += '<option value="' + value.id + '">' + value.full_name + '</option>';
                    });
                }
                parent.find('select.creator_id').html(row).select2();

                $('#createNewFileNoteModal').find('select.select2').each(function () {
                    $(this).select2({
                        dropdownParent: $('#createNewFileNoteModal'),
                    });
                });
            });

        });


        $(parentFileNote).find('select.reservation_id').change(function (e) {
            let selectedItem = $(this).find('option:selected');
            $(parentFileNote).find('#max_amount').val(selectedItem.data('max-amount'));
            $(parentFileNote).find('#unit').val(selectedItem.data('unit'));
            $(parentFileNote).find('.unit').html(selectedItem.data('unit-fa'));
            checkMakeFileNote();
        });

        $(parentFileNote).find("#amount").on("change paste keyup", function () {
            checkMakeFileNote($(this).val());
        });

        function checkMakeFileNote(amount = 0) {
            var max_amount = $(parentFileNote).find("select.reservation_id").find('option:selected').data('max-amount');
            if (amount > 0 && max_amount > 0 && amount > max_amount) {
                $(parentFileNote).find("#subject").prop('disabled', true);
                $(parentFileNote).find("#date_used").prop('disabled', true);
                $(parentFileNote).find("#description").prop('disabled', true);
                $(parentFileNote).find("#modalAlert").html('<span class="alert alert-danger d-block">{{ __("The value entered is greater than the remainder") }}</span>');
            } else if (max_amount === 0) {
                $(parentFileNote).find("#subject").prop('disabled', true);
                $(parentFileNote).find("#date_used").prop('disabled', true);
                $(parentFileNote).find("#description").prop('disabled', true);
                $(parentFileNote).find("#amount").prop('disabled', true);
                $(parentFileNote).find('#modalAlert').html('<span class="alert alert-danger d-block">{{ __("This period of use has expired") }}</span>');
            } else {
                $(parentFileNote).find("#subject").prop('disabled', false);
                $(parentFileNote).find("#date_used").prop('disabled', false);
                $(parentFileNote).find("#description").prop('disabled', false);
                $(parentFileNote).find("#amount").prop('disabled', false);
                $(parentFileNote).find('#modalAlert').html('');
            }
        }
    </script>
@endpush
