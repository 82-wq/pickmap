<div class="modal fade" id="formModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light" id="form-modal-header">
                <div class="d-flex justify-content-between align-items-center">
                    <button type="button" class="btn-close me-2 ms-0" data-bs-dismiss="modal"
                            aria-label="{{ __("Close") }}"></button>
                    <h4 class="modal-title" id="fullWidthModalLabel">
                        {{ __("Edit form") }}
                    </h4>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div id="step-count"></div>
                </div>
            </div>

            <div class="modal-body py-0 " id="form-modal-body">
                <form action="#"
                      enctype="multipart/form-data"
                      class="formAjax"
                      method="POST"
                      id="formModalForm"
                      data-method="PATCH"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="formModal"
                      data-table-reload="true">
                    <input type="hidden" name="id" id="id" value="0">
                    @csrf
                    @method('PATCH')
                    <div class="row overflow-scroll" id="form-body-overflow-scroll"
                         style="max-height: calc(100vh - 18.5rem);overflow-x: hidden !important;">
                        <div class="col-md-5 px-4 border-end border-start-0 border-light">
                            <div class="row py-3">
                                <div class="col-12">
                                    <p class="text-success font-18">
                                        <i class="fe-layers"></i>
                                        {{ __("Form details") }}
                                    </p>
                                </div>
                                <div class="col-md-12">
                                    @component('components.form.select',[
                                        'items' => \App\Constants\FormConstant::TYPES,
                                        'id' => 'editFormModalType',
                                        'placeholder' => 'Please choose',
                                        'name' => 'type',
                                        'select2' => false,
                                        'label' => 'Field type',
                                        'required' => 'required',
                                        'class' => 'text-left '
                                    ])@endcomponent
                                </div>
                                <div class="col-md-12">
                                    @component('components.form.input',[
                                        'name' => 'label',
                                        'label' => 'Title',
                                        'required' => 'required',
                                    ])@endcomponent
                                </div>
                                <div class="col-md-12">
                                    @component('components.form.input',[
                                      'name' => 'en_label',
                                      'label' => 'English title',
                                      'required' => 'required',
                                      'attributes' => 'ltr',
                                      'class' => 'ltr'
                                  ])@endcomponent
                                </div>
                                <div class="col-md-6 d-none">
                                    @component('components.form.input',[
                                        'name' => 'description',
                                        'label' => 'Description',
                                    ])@endcomponent
                                </div>
                                <div class="col-md-6 d-none">
                                    @component('components.form.input',[
                                      'name' => 'en_description',
                                      'label' => 'English description',
                                      'attributes' => 'ltr',
                                      'class' => 'ltr'
                                  ])@endcomponent
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7 px-4">
                            <div class="form-validate"></div>
                        </div>
                        <div class="row py-3 px-4 border-top border-light" id="error-box">
                            <div class="col-sm-12 d-flex justify-content-between">
                                <div>
                                    <p class="text-success font-18">
                                        <i class="fe-alert-triangle"></i>
                                        {{ __("Error management") }}
                                    </p>
                                </div>
                                <div>
                                    @include('components.html.button',[
                                        'name'=>'errors',
                                        'modal' => true,
                                        'btnClass' => 'btn-outline-purple btn-xs',
                                        'target' => 'createErrorModal',
                                        'title' => 'Create new error',
                                        'icon' => 'fe-plus',
                                    ])
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <x-error-list id="multi_select_error_edit" class="d-none"/>
                            </div>
                        </div>
                    </div>
                    <div class="row ">

                        <div class="col-12 bg-light py-2 px-0 ">
                            <div class="row px-2">
                                <div class="col-md-9">
                                    <div class="">
                                        <div class="form-check bg-white d-inline-block border py-1 ps-2 pe-2 me-4 ms-0">

                                            <label for="acceptTerms" class="">
                                                <input type="checkbox"
                                                       class="form-check-inline mx-0 my-1"
                                                       name="acceptTerms"
                                                       id="acceptTerms"
                                                       required>
                                                {{ __("This form cannot be edited or deleted after creation. I accept and create a new form") }}
                                                <i class="text-danger">*</i>
                                            </label>
                                            @include('components.form.error', ['name'=>'acceptTerms'])
                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <p class="m-0 text-end">
                                        <button class="btn btn-primary btn-block"
                                                type="submit">{{ __("Save and update") }}</button>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('css')
    <link href="{{asset('assets/panel/libs/mohithg-switchery/mohithg-switchery.min.css')}}" rel="stylesheet"
          type="text/css"/>
    <style>
        /*.modal .select2-container--open {*/
        /*    z-index: 10000000 !important;*/
        /*}*/
    </style>
@endpush

@push('js')

    <script src="{{asset('/assets/panel/libs/mohithg-switchery/mohithg-switchery.min.js')}}"></script>

    <script>
        let imageFormat = {!! json_encode(\App\Constants\FormConstant::FORMAT_FILE_IMAGE_FORMAT) !!};
        let videoFormat = {!! json_encode(\App\Constants\FormConstant::FORMAT_FILE_VIDEO_FORMAT) !!};
        let documentFormat = {!! json_encode(\App\Constants\FormConstant::FORMAT_FILE_DOCUMENT_FORMAT) !!};
        let audioFormat = {!! json_encode(\App\Constants\FormConstant::FORMAT_FILE_AUDIO_FORMAT) !!};
        var ii = 1;
        var bb = ii;
        var formSubmitUrlForm = formSubmitMethodForm = "";
        let FormModal = $('#formModal');
        let parentFormModalHeader = $(FormModal).find('#form-modal-header');
        let stepCount = $(FormModal).find('#step-count');
        let parentFormModalBody = $(FormModal).find('#form-modal-body');
        let errorBoxForm = $(parentFormModalBody).find('#error-box');
        let validateBoxForm = $(parentFormModalBody).find('.form-validate');

        //when modal close
        FormModal.on('hidden.bs.modal', function (e) {
            parentFormModalBody.find("form")[0].reset();
            validateBoxForm.html('');
            unselectErrorMultiSelect();
            refreshErrorMultiSelect();
            errorBoxForm.addClass('d-none');

        });

        //when modal open
        FormModal.on('show.bs.modal', function (event) {
            let id = $(event.relatedTarget).data('id');
            parentFormModalBody.find("form")[0].reset();
            errorBoxForm.addClass('d-none');
            if (id === 0) {
                //create
                formSubmitUrlForm = "{{ route('forms.store') }}";
                formSubmitMethodForm = "POST";
                $(parentFormModalBody).find("#id").val('');
                $(parentFormModalBody).find("form").attr('action', formSubmitUrlForm);
                $(parentFormModalBody).find("form").attr('data-method', formSubmitMethodForm);
                $(parentFormModalBody).find("form input[name='_method']").attr('value', formSubmitMethodForm);

                $(parentFormModalBody).find("#editFormModalType").removeAttr('disabled');
                $(parentFormModalBody).find("#label").removeAttr('disabled');
                $(parentFormModalBody).find("#en_label").removeAttr('disabled');


                $(stepCount).addClass('d-none');
            } else {
                //edit
                const fullPath = "{{ route('forms.info', 'id=:path') }}";
                const fullUrl = fullPath.replace(':path', id);
                ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                    const data = response.data;
                    const formUrl = "{{ route('forms.update',':path')  }}";
                    formSubmitUrlForm = formUrl.replace(':path', data.id);
                    formSubmitMethodForm = "PATCH";
                    $(parentFormModalBody).find("form").attr('action', formSubmitUrlForm);
                    $(parentFormModalBody).find("form").attr('data-method', formSubmitMethodForm);
                    $(parentFormModalBody).find("form input[name='_method']").attr('value', formSubmitMethodForm);

                    //base information
                    $(parentFormModalBody).find("#id").val(data.id);
                    $(parentFormModalBody).find("#editFormModalType").val(data.type);
                    $(parentFormModalBody).find("#editFormModalType").trigger('change');
                    $(parentFormModalBody).find("#editFormModalType").attr('disabled', 'disabled');

                    $(parentFormModalBody).find("#label").val(data.label);
                    $(parentFormModalBody).find("#en_label").val(data.en_label);
                    // $(parentFormModalBody).find("#label").attr('disabled', 'disabled');
                    // $(parentFormModalBody).find("#en_label").attr('disabled', 'disabled');

                    $(parentFormModalBody).find("#description").val(data.description);
                    $(parentFormModalBody).find("#en_description").val(data.en_description);

                    //error multi select
                    $(parentFormModalBody).find("#multi_select_error_edit").multiSelect('deselect_all');
                    $(parentFormModalBody).find("#multi_select_error_edit").multiSelect('select', CatchIdFromList(data.errors));

                    generateValidationForm(data);
                    //handleSwitcheryElements();

                    $(stepCount).removeClass('d-none');
                    $(stepCount).html('<span class="badge badge-soft-primary">' + data.structure_admin_count + '</span><small class="me-2 ms-0">{{ __("Manager steps") }}</small><span class="badge badge-soft-primary">' + data.structure_clients_count + '</span><small>{{ __("User steps") }}</small>');


                    $("#form-body-overflow-scroll").animate({scrollTop: 0}, 0);

                });
            }
        });


        parentFormModalBody.find("select#editFormModalType").change(function (e) {
            let selectedItem = $(this).find('option:selected');
            let selectedItemValue = selectedItem.attr('value');

            var template = $('#validate-' + selectedItemValue).html();
            if (selectedItemValue === 0 || template == null) {
                validateBoxForm.html('');
            } else {
                validateBoxForm.html(template);
            }

            if (selectedItemValue === '{{ \App\Constants\FormConstant::TYPE_File }}') {
                $(".modal .select2").select2({
                    dropdownParent: $('.modal')
                });
                $('.modal').css('overflow', 'scroll');
            }
            sectionToShow(selectedItemValue)


            //handleSwitcheryElements();
            //$('.datepicker').datepicker({
            {{--//   format: "{{ UserCustomFormat(true) }}",--}}
            //   todayHighlight: true,
            //   orientation: "auto",
            //   autoclose: true,
            // });
        });


        function sectionToShow(type) {
            errorBoxForm.removeClass('d-none');
            // parentFormModalBody.find("form").addClass('formAjax');
            switch (type) {
                case "{{ \App\Constants\FormConstant::TYPE_Done }}":
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_Checkbox }}":
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_Input }}":
                    $(".select2").select2();
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_Textarea }}":
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_Date }}":
                    $(".select2").select2();
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_File }}":
                    $(".select2").select2();
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_MultiSelect }}":
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_Radio }}":

                    break;
                case "{{ \App\Constants\FormConstant::TYPE_HTML }}":
                    // parentFormModalBody.find("form").removeClass('formAjax');
                    errorBoxForm.addClass('d-none');
                    reloadTinymce('.text-editor-modal');
                    break;
                default:
                    console.log(`Sorry, we are out of options.`);
                    break;
            }
        }


        function generateValidationForm(data) {
            var validate = data.form_field_json;
            // check if required
            // if (validate.required == "on") {
            //     $(parentEditFormModal).find("#required").attr('checked', null);
            //     $(parentEditFormModal).find("#required").trigger('click');
            // }
            switch (data.type) {
                case "{{ \App\Constants\FormConstant::TYPE_Done }}":
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_Checkbox }}":
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_Input }}":
                    $(parentFormModalBody).find("#FormModalInputFormat").val(validate.input_type).change();
                    $(parentFormModalBody).find("#min_length").val(validate.min_length);
                    $(parentFormModalBody).find("#max_length").val(validate.max_length);
                    $(".select2").select2();
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_Textarea }}":
                    $(parentFormModalBody).find("#min_length").val(validate.min_length);
                    $(parentFormModalBody).find("#max_length").val(validate.max_length);
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_Date }}":
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_File }}":
                    $(parentFormModalBody).find("#createFormModalFileType").val(validate.file_type).change();
                    $(parentFormModalBody).find("#createFormModalFileFormat").val(validate.format).change();
                    $(parentFormModalBody).find("#max_size").val(validate.max_size);
                    $(parentFormModalBody).find("#size_label").val(validate.size_label);
                    $(".select2").select2();
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_MultiSelect }}":
                    $(parentFormModalBody).find("#options").html(generateOption(data.options_json));
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_Radio }}":
                    $(parentFormModalBody).find("#options").html(generateOption(data.options_json));
                    break;
                case "{{ \App\Constants\FormConstant::TYPE_HTML }}":
                    $(parentFormModalBody).find("#content").html(data.content);
                    $(parentFormModalBody).find("#en_content").html(data.en_content);
                    reloadTinymce('.text-editor-modal');
                    break;
                default:
                    console.log(`Sorry`);
                    break;
            }
        }


        function generateOption(data) {
            let row = '';
            if (data) {
                $.each(data, function (key, value) {
                    row += '<div class="form-group input-group">';
                    row += '<input type="hidden" name="options[' + value['key'] + '][key]" class="key0" value="' + value['key'] + '">';
                    row += '<input type="text" name="options[' + value['key'] + '][fa_name]" class="form-control w-20 text-right rtl fa_name0" dir="rtl" value="' + value['fa_name'] + '">';
                    row += '<input type="text" name="options[' + value['key'] + '][en_name]" class="form-control w-20 text-left ltr en_name0" dir="ltr" value="' + value['en_name'] + '">';
                    row += '<span class="input-group-btn">';
                    row += '<button type="button" class="btn ' + ((data.length == key + 1) ? ("btn-info btn-add") : ("btn-primary btn-danger btn-remove")) + '">' + ((data.length == key + 1) ? ("+") : ("-")) + '</button>';
                    row += '</span>';
                    row += '</div>';
                    ii = value['key'];
                });
            }
            return row;
        }


        //add or remove option
        var addFormGroup = function (event) {
            bb = ++ii;
            event.preventDefault();
            var $formGroup = $(this).closest('.form-group');
            var $formGroupClone = $formGroup.clone();

            $(this).toggleClass('btn-primary btn-add btn-danger btn-remove').html('–');
            $formGroupClone.find('input.key0').val(bb).attr('name', 'options[' + bb + '][key]');
            $formGroupClone.find('input.fa_name0').val('').attr('name', 'options[' + bb + '][fa_name]');
            $formGroupClone.find('input.en_name0').val('').attr('name', 'options[' + bb + '][en_name]');
            $formGroupClone.insertAfter($formGroup);

        };
        var removeFormGroup = function (event) {
            event.preventDefault();
            $(this).closest('.form-group').remove();
        };
        $(document).on('click', '.btn-add', addFormGroup);
        $(document).on('click', '.btn-remove', removeFormGroup);


        function CatchIdFromList(list) {
            let array = [];
            if (list) {
                $.each(list, function (key, value) {
                    array.push(value.id.toString());
                });
            }
            return array;
        }

        function formatSelected(object) {
            let selected = $(object).find('option:selected');
            $(parentFormModalBody).find('#min_length').val(selected.data('min'));
            $(parentFormModalBody).find('#max_length').val(selected.data('max'));
            $(parentFormModalBody).find('#mask').val(selected.data('mask'));
        }

        function fileTypeSelected(object) {
            let selected = $(object).find('option:selected');
            var value = selected.val();
            let createFormModalFileFormat = $("select#createFormModalFileFormat");
            createFormModalFileFormat.empty().html(generateSelectItems(value));
        }

        function fileFormatSelected(object) {
            let id = $(object).attr('id');
            let selected = $(object).find('option:selected');
            var value = selected.val();
            var arr = [];
            if (value === 'all') {
                $("#" + id + " option").each(function () {
                    if ($(this).val() != '' && $(this).val() != 'all') {
                        arr.push($(this).val());
                    }
                });
                $('#' + id).val(arr);
                $('#' + id).trigger('change');
            }
        }


        function generateSelectItems(type) {
            let item = '<option value="all">{{ __("All items") }}</option>';
            let list = '';
            if (type === 'image') list = imageFormat;
            if (type === 'video') list = videoFormat;
            if (type === 'document') list = documentFormat;
            if (type === 'audio') list = audioFormat;

            if (list != '') {
                $.each(list, function (key, value) {
                    item += '<option value="' + value + '">' + value + '</option>';
                });
            }
            return item;

        }

        function generateByte(object) {
            let bytes = $(object).val();
            var sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
            if (bytes == 0) {
                $(parentFormModalBody).find("#inputPrependIdMaxSize").val('0 Bytes');
                return;
            }
            var i = parseInt(Math.floor(Math.log(bytes) / Math.log(1024)));
            var databyte = Math.round(bytes / Math.pow(1024, i), 2) + " " + sizes[i];
            $(parentFormModalBody).find("#inputPrependIdMaxSize").html(databyte);
            return;
        }


        function select_all_option(id) {
            var item = document.getElementById(id).value;
            var arr = [];
            if (item == 'all') {
                $("#" + id + " option").each(function () {
                    if ($(this).val() != '' && $(this).val() != 'all') {
                        arr.push($(this).val());
                    }
                });
                $('#' + id).val(arr);
                $('#' + id).trigger('change');
            }
        }


    </script>
@endpush
