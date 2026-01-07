<div class="modal fade" id="createNewFileNoteModal" role="dialog" aria-labelledby="createNewFileNoteModalTitle"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4" id="createNewFileNoteModalBody">
                <form action="{{ route('eoi-invitation.store')  }}"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="createNewFileNoteModal"
                      data-flash="true"
                      data-doInCallback="updateSection({{request()->get('apply_id')}})"
                      method="POST">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id')  }}">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id')  }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id')  }}">
                    <input name="parent_id" id="parent_id" type="hidden" >
                    <input name="id" id="id" type="hidden" >
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-sm-12" id="modalAlert"></div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            @component('components.form.select',[
                              'name' => 'state_id',
                              'class' => 'state',
                              'label' => 'Choose state',
                              'required' => 'required',
                              'itemsKeyValue' => true,
                              'items'   => ( \App\Models\Country::where('name','Australia')->first() )->states()->pluck('name','id')->toArray()
                              ])@endcomponent
                        </div>
                        <div class="col-md-4">

                            <label for="pure_score" title="" class="mb-1 ">
                                {{ __('Date of Registration') }}
                                <i class="text-danger">*</i>
                                <span class="more-info-text font-11 alert-text-input" id="pure_score-alert-text"></span>
                                <span class="text-danger font-11 "></span>

                                <i class="text-success select-file-log"></i>
                            </label>


                            <input type="date" name="eoi_update_date"
                                   autocomplete="off" id="deadline_date"
                                   class="form-control"
                                   value="{{ now()->format('Y-m-d') }}"
                                   oninput="$(this).closest('.dropdown').find('a.dropdown-toggle').html($(this).val().replaceAll('T',' '));"
                                   placeholder=""
                                   required="required" />
                        </div>
                        <div class="col-md-4">
                            @component('components.form.select',[
                              'name' => 'subclass',
                              'class' => 'visa',
                              'label' => 'subclass',
                              'required' => 'required',
                              'items'   => \App\Models\EOI_Invitation::VISA_LIST
                              ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.input',[
                                'name' => 'username',
                                'label' => 'Username',
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.input',[
                                'name' => 'password',
                                'label' => 'Password',
                            ])@endcomponent
                        </div>


                        <div class="col-md-12">
                            @component('components.form.textarea',[
                               'name' => 'description_eoi',
                               'label' => 'Description',
                               'attributes' => 'style=height:300px ',
                               'class' => 'text-editor '
                           ])@endcomponent
                        </div>


                        <div class="col-md-3">
                            وضعیت دعوت‌نامه :
                            <select  name="invitationStatus" class="invitationStatus form-control">
                                <option selected value="no">منجر به دریافت دعوت‌نامه نشده</option>
                                <option value="yes">منجر به دریافت دعوت‌نامه شده</option>
                            </select>
                        </div>
                        <p></p>

                        <div class="col-md-3 invitationItem d-none">
                            @component('components.form.input',[
                              'name' => 'course_code',
                              'class' => 'course_code',
                              'label' => 'Course Code',
                              'items'   => \App\Models\EOI_Invitation::VISA_LIST
                              ])@endcomponent
                        </div>

                        <div class="col-md-3 invitationItem d-none">
                            @component('components.form.input',[
                              'name' => 'pure_score',
                              'class' => 'pure_score',
                              'label' => 'pure score',
                              ])@endcomponent
                        </div>

                        <div class="col-md-3 invitationItem d-none">

                            <label for="pure_score" title="" class="mb-1 ">
                                {{ __('The date of receipt of the initial invitation') }}
                                <i class="text-danger">*</i>
                                <span class="more-info-text font-11 alert-text-input" id="pure_score-alert-text"></span>
                                <span class="text-danger font-11 "></span>

                                <i class="text-success select-file-log"></i>
                            </label>


                            <input type="date" name="date_initial_invitation"
                                   autocomplete="off" id="deadline_date"
                                   class="form-control"
                                   value="{{ now()->format('Y-m-d') }}"
                                   oninput="$(this).closest('.dropdown').find('a.dropdown-toggle').html($(this).val().replaceAll('T',' '));"
                                   placeholder=""
                                   required="required" />
                        </div>



                        <div class="col-md-3 invitationItem d-none">

                            <label for="pure_score" title="" class="mb-1 ">
                                {{ __('Date of receiving the final invitation') }}
                                <i class="text-danger">*</i>
                                <span class="more-info-text font-11 alert-text-input" id="pure_score-alert-text"></span>
                                <span class="text-danger font-11 "></span>

                                <i class="text-success select-file-log"></i>
                            </label>


                            <input type="date" name="date_received"
                                   autocomplete="off" id="deadline_date"
                                   class="form-control"
                                   value="{{ now()->format('Y-m-d') }}"
                                   oninput="$(this).closest('.dropdown').find('a.dropdown-toggle').html($(this).val().replaceAll('T',' '));"
                                   placeholder=""
                                   required="required" />
                        </div>


                        <div class="col-md-12 invitationItem d-none">
                            @component('components.form.textarea',[
                               'name' => 'description_invitation',
                               'label' => 'Description',
                               'attributes' => 'style=height:300px ',
                               'class' => 'text-editor '
                           ])@endcomponent
                        </div>

                        <div class="col-md-12 ">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                <label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px">
                                    <i class="fa fa-upload"></i>
                                     آپلود فایل EOI
                                    <input onchange="mediaUpload(this)" data-icon="true" data-file-type="eoi_file" data-category="eoi" data-row-id="1270"
                                        data-user-id="{{ request()->get('user_id') }}" data-apply-id="{{ request()->get('apply_id') }}"
                                     type="file" id="file_15328" name="file_15328" class="form-control border d-none" style="width: 110px;">
                                </label>
                                <i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaFinalWorkExpModal(15328)"></i>
                            </div>
                        </div>

                        <div class="col-md-12 ">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                <label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px">
                                    <i class="fa fa-upload"></i>
                                     آپلود فایل EOI Point
                                    <input onchange="mediaUpload(this)" data-icon="true" data-file-type="eoi_point_file" data-category="eoi" data-row-id="1270"
                                        data-user-id="{{ request()->get('user_id') }}" data-apply-id="{{ request()->get('apply_id') }}"
                                     type="file" id="file_15328" name="file_15328" class="form-control border d-none" style="width: 110px;">
                                </label>
                                <i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaFinalWorkExpModal(15328)"></i>
                            </div>
                        </div>

                        <div class="col-md-12 mt-3">
                            <button type="submit" class="btn btn-success btn-block ajaxLoader">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>

function mediaUpload(object) {
            let category     = $(object).attr('data-category');
            let user_id      = $(object).attr('data-user-id');
            let apply_id     = $(object).attr('data-apply-id');
            let fileType     = $(object).attr('data-file-type');
            let mediaable_id = $(object).attr('data-row-id');

            let id           = $("#id").val()
            editModId = $(object).attr('data-eoi-id');
            if (editModId) {
                id = editModId;
            }

            OpenRow = $(object).attr('data-row-id');

            let files = $(object)[0].files ?? [];
            if (files[0]) {
                let form = $(object);
                let fd = new FormData();
                fd.append('file', files[0]);
                fd.append('_token', '{{ csrf_token() }}');
                fd.append('fileType', fileType);
                fd.append('user_id', user_id);
                fd.append('apply_id', apply_id);
                fd.append('id', id);

                let formSubmitUrl = "{{ url('eoi-upload') }}" ;
                showLoading(true);
                $.ajax({
                    url: formSubmitUrl,
                    type: 'post',
                    data: fd,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        flash('update successfully', 'success');
                        switch (category) {
                            case 'eoi':
                                $("#id").val(response.id)
                                break;
                            default:
                                break;
                        }
                        showLoading(false);

                    },
                    error: function (data) {
                        $.each(data.responseJSON.errors, function (key, value) {
                            flash(value[0], 'error');
                            showLoading(false);

                        });
                    },
                });
            }
        }

        $('.invitationStatus').on('change',function(){
            if ($(this).val() == 'yes')
            {
                $('.invitationItem').removeClass('d-none');
            }
            else
            {
                $('.invitationItem').addClass('d-none');
            }
        });

        // $('#createNewFileNoteModalBody button').on('click',function(){
        //     data = {
        //         'state_id' : $('#state_id').val(),
        //         'eoi_update_date' : $('#eoi_update_date').val(),
        //         'subclass' : $('#subclass').val(),
        //         'description_eoi' : $('#description_eoi').val(),
        //     }

        //     console.log(data);
/*
            $.ajax({
                url : '',
                method : "POST",
                data : data,
                success : function(response){
                    alert('success')
                    console.log(response);
                },
                error:function(response){
                    console.log('---------ERROR---------');
                    console.log(response);
                }
            })

            */
        // });

        let parent = $('#createNewFileNoteModalBody');

        $(parent).find('select.reservation_id').change(function (e) {
            let selectedItem = $(this).find('option:selected');
            $(parent).find('#max_amount').val(selectedItem.data('max-amount'));
            $(parent).find('#unit').val(selectedItem.data('unit'));
            $(parent).find('.unit').html(selectedItem.data('unit-fa'));
            checkMakeFileNote();
        });

        $(parent).find("#amount").on("change paste keyup", function () {
            checkMakeFileNote($(this).val());
        });

        function checkMakeFileNote(amount = 0) {
            var max_amount = $(parent).find("select.reservation_id").find('option:selected').data('max-amount');
            if (amount > 0 && max_amount > 0 && amount > max_amount) {
                $(parent).find("#subject").prop('disabled', true);
                $(parent).find("#date_used").prop('disabled', true);
                $(parent).find("#description").prop('disabled', true);
                $(parent).find("#modalAlert").html('<span class="alert alert-danger d-block">{{ __("The value entered is greater than the remainder") }}</span>');
            } else if (max_amount === 0) {
                $(parent).find("#subject").prop('disabled', true);
                $(parent).find("#date_used").prop('disabled', true);
                $(parent).find("#description").prop('disabled', true);
                $(parent).find("#amount").prop('disabled', true);
                $(parent).find('#modalAlert').html('<span class="alert alert-danger d-block">{{ __("This period of use has expired") }}</span>');
            } else {
                $(parent).find("#subject").prop('disabled', false);
                $(parent).find("#date_used").prop('disabled', false);
                $(parent).find("#description").prop('disabled', false);
                $(parent).find("#amount").prop('disabled', false);
                $(parent).find('#modalAlert').html('');
            }
        }



        $("#createNewFileNoteModal").on('show.bs.modal', function (event) {
            let parent_id = $(event.relatedTarget).data('parentid');
            let subclass = $(event.relatedTarget).data('subclass');
            let state_id = $(event.relatedTarget).data('stateid');
            let deadline_date = $(event.relatedTarget).data('deadline_date');
            let parent = $("#createNewFileNoteModal");
            console.log(parent_id,subclass,state_id)

            if(parent_id && deadline_date && state_id){
                parent.find('#parent_id').val(parent_id);
                parent.find('#state_id').val(state_id).change()

                parent.find('#state_id').prop('disabled','disabled');
                parent.find('#state_id').prop('readonly',true);

                parent.find('#deadline_date').val(deadline_date);
                parent.find('#deadline_date').prop('disabled','disabled');
                parent.find('#deadline_date').prop('readonly',true);
            }else{
                parent.find('#state_id').prop('disabled',false).prop('readonly',false);
                parent.find('#deadline_date').prop('disabled',false).prop('readonly',false);
            }
        })
    </script>
@endpush
