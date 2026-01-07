<div class="modal fade" id="editFileNoteModal" role="dialog" aria-labelledby="editFileNoteModal"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>
                    {{ __("Create New File note") }}
                    <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                </span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="filenote-info-modal-body">
                <form action="#"
                      class="formAjax2"
                      data-close-modal-after="true"
                      data-modal-id="editFileNoteModal"
                      data-table-reload="true"
                      data-flash="true"
                      data-method="PATCH"
                      data-log="false"
                      method="POST">
                    <input name="user_id" type="hidden" value="{{ request()->get('visa_id') }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">
                    <input name="reservation_id" id="reservation_id" type="hidden" value="">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        {{--
                            به علت افزایش پیچیدگی حذف شده است
                        <div class="col-md-12">
                            @component('components.form.input',[
                               'name' => 'reservation_name',
                               'label' => 'Service name',
                               'required' => 'required',
                               'value' => '0',
                               'attributes' => 'disabled '
                           ])@endcomponent
                        </div>
                        --}}

                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="amount">{{ __("Amount of use now") }} <span
                                        class="text-danger">*</span></label>
                                <div class="input-group my-group">
                                    <input name="amount" id="amount"
                                           onkeypress="return onlyNumberKey(event)"
                                           class="form-control justNumber" type="text" required autocomplete="off">
                                    <input name="unit" id="unit" class="form-control" type="hidden">
                                    <span class="input-group-text unit"
                                          style="min-width: 88px;">{{ __('Minutes') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            @component('components.form.input',[
                                'name' => 'date_used',
                                'id' => 'date_used',
                                'label' => 'Using date',
                                'autocomplete' => 'off',
                                'attributes' => "data-date-format=dd/mm/yyyy "
                            ])@endcomponent
                        </div>
                        <div class="col-lg-3">
                            @component('components.form.select',[
                                'items' => \App\Constants\FileNoteConstant::DEPARTMENTS,
                                'name' => 'department',
                                'id' => 'department',
                                'label' => 'دپارتمان',
                            ])@endcomponent
                        </div>
                        <div class="col-lg-3">
                            @component('components.form.select',[
                                'items' => \App\Constants\FileNoteConstant::LevelOfImportanceKey,
                                'name' => 'level_of_important',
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

                        <div class="col-md-12">
                            @component('components.form.textarea',[
                               'name' => 'description',
                               'id' => 'description2',
                               'label' => 'Description',
                              'rows' => '5',
                               'class' => 'text-editor'
                           ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button class="btn btn-success btn-block">
                                {{ __("Save and update") }}
                                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>

        $('#editFileNoteModal').on('show.bs.modal', function (event) {
            let parent = $("#filenote-info-modal-body");
            let id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('filenotes.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            $(parent).find('div.mce-tinymce').remove();
            openLoading(true,'loadingModal');
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                const formUrl = "{{ route('filenotes.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                console.log('start fetch ')
                $(parent).find("form").attr('action', fullFormUrl);
                console.log(data)
                $(parent).find('#description2').val(data?.description);
                // $(parent).find('#description2').html(data?.description);
                $(parent).find('#amount').val(data.amount);
                $(parent).find('#date_used').val(data.date_used);
                // $(parent).find('#reservation_id').val(data.reservation_id);
                $(parent).find('#department').val(data.department).change();
                $(parent).find('#level_of_important').val(data.level_of_important).change();

                //
                // tinymce.get("#description2").execCommand('mceInsertContent', false, data?.description);
                // reloadTinymce('#description2')
                // tinymce.activeEditor.focus();
                // editor_config.selector = "#description2";
                // editor_config.path_absolute = "/";
                // editor_config.browser_spellcheck = true;
                // editor_config.setup = function (q) {
                //     q.on('change', function () {
                //         tinymce.triggerSave();
                //     });
                // };
                // tinymce.init(editor_config);

                tinymce.init({
                    selector: "#description2",
                    height: 350,
                    max_chars: 10000000,
                    browser_spellcheck: true,
                    plugins: ["advlist autolink lists link image charmap print preview hr anchor pagebreak", "searchreplace wordcount visualblocks visualchars code fullscreen", "insertdatetime media nonbreaking save table contextmenu directionality", "emoticons template paste textcolor colorpicker textpattern"],
                    toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media | forecolor backcolor emoticons",
                    nowrap: false,
                    setup: function (editor) {
                        editor.on('change', function () {
                            tinymce.triggerSave();
                        });
                    }
                });
                $("#filenote-info-modal-body").find('div.mce-tinymce').addClass('d-block border');
                $("#filenote-info-modal-body").find('div.mce-tinymce').removeAttr('style');
                // tinymce.activeEditor.focus();
                // $('div.mce-tinymce.mce-container.mce-panel')[0].remove();
                // tinymce.activeEditor.load();
                // $(parent).find('#description').html(data.description);


                // window.setTimeout(function () {
                //     tinymce.init({
                //         selector: "#description",
                //         plugins: "powerpaste casechange searchreplace autolink directionality advcode visualblocks visualchars image link media mediaembed codesample table charmap pagebreak nonbreaking anchor tableofcontents insertdatetime advlist lists checklist wordcount tinymcespellchecker editimage help formatpainter permanentpen charmap linkchecker emoticons advtable export print autosave",
                //         toolbar: "undo redo print spellcheckdialog formatpainter | blocks fontfamily fontsize | bold italic underline forecolor backcolor | link image addcomment showcomments  | alignleft aligncenter alignright alignjustify lineheight | checklist bullist numlist indent outdent | removeformat",
                //         height: '700px'
                //     });
                // },500)

                // $(parent).find('#reservation_name').val(data.service_name);


                // $('div.mce-tinymce.mce-container.mce-panel')[0].remove();
                // tinymce.remove();
                // tinymce.init({
                //     selector: ".text-editor-modal",
                //     inline: true,
                //     menubar: false,
                //     statusbar: false,
                //     toolbar: "bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent",
                //     forced_root_block: false
                // });
                // tinymce.activeEditor.load();
                // delayToRun(function () {
                //     tinyMCE.init();
                //     console.log('start reloading TinyMCE ... ')
                //     // tinymce.activeEditor.load();
                //     reloadTinymce("#description",true);
                // },500);
                generateCreator(data.creator_id)
                @role(['superAdmin','userCanSetOperatorIdInFileNote'])
                    delayToRun(function () {
                        generateCreator(data.creator_id)
                    }, 500),
                    delayToRun(function () {
                        $(parent).find('.creator_id').val(data.creator_id).change();
                    }, 300);
                @endrole
                openLoading(false,'loadingModal');

            });
            delayToRun(function () {
                $("#filenote-info-modal-body").find('div.mce-tinymce').addClass('d-block border');
                $("#filenote-info-modal-body").find('div.mce-tinymce').removeAttr('style');
            }, 500);

            function generateCreator(selected = null) {
                ajaxSender('{{ url('/') }}/api/panel/v1/expert', 'get', 'get', '', function (response) {
                    let data = response.data;
                    let row = '';
                    if (data.length > 0) {
                        $.each(data, function (key, value) {
                            row += '<option value="' + value.id + '" ' + (selected !== null && value.id == selected ? "selected" : "") + '>' + value.full_name + '</option>';
                        });
                    }
                    parent.find('select.creator_id').html(row).select2();
                });
            }


        });

    </script>
@endpush
