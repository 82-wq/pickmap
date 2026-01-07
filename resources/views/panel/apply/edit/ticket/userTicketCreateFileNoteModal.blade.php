<div class="modal fade"
     id="userTicketCreateFileNoteModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content rounded-3">
            <div class="modal-header ">
                <h5>
                    {{ __("Create New File note") }}
                    <span class="loadingTicketCreateFileNoteModal d-none"><x-spinner-15px color="text-primary"/></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-3">
                        @component('components.form.input',[
                            'name' => 'amount',
                            'label' => 'Amount of use now',
                            'required' => true,
                            'class' => 'justNumber',
                            'inputGroup' =>true,
                            'inputAppend' =>true,
                            'inputAppendText' => 'Minutes',
                        ])@endcomponent
                    </div>
                    <div class="col-lg-3">
                        @component('components.form.input',[
                             'name' => 'date_used',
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
                            'label' => 'Level of important',
                            'selected'=> \App\Constants\FileNoteConstant::LevelOfImportance_normal,
                        ])@endcomponent
                    </div>
                    <div class="col-md-12">
                        @component('components.form.textarea',[
                           'name' => 'description',
                           'id' => 'description',
                           'label' => 'Description',
                           'attributes' => 'style=height:300px ',
                           'class' => ' froala-editor-modal '
                       ])@endcomponent
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-primary waves-effect submit"
                                        onclick="SaveFileNoteFromTicket(this);">
                                    {{ __("Save and update") }}
                                    <span class="loadingTicketCreateFileNoteModal d-none"><x-spinner-15px
                                            color="text-white"/></span>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let ticketCreateFileNoteModalParent = $("#userTicketCreateFileNoteModal");
        let TicketMessageIdSelected = 0;
        let FroalaEditorModal = null;
        // $('#userTicketCreateFileNoteModal').on('hidden.bs.modal', function () {
        //     FroalaEditorModal.destroy();
        // });

        $('#userTicketCreateFileNoteModal').on('shown.bs.modal', function (event) {
            TicketMessageIdSelected = $(event.relatedTarget).data('ticket_id');
            ticketCreateFileNoteModalParent.find("#amount").val('')
            ticketCreateFileNoteModalParent.find("#date_used").val('')
            ticketCreateFileNoteModalParent.find("#department_create").val('').change()
            GetTicketMessageInfo()
        });

        function GetTicketMessageInfo() {
            let URL = `{{ url('/') }}/api/panel/v3/ticket-messages/${TicketMessageIdSelected}`;
            openLoading(true, 'loadingTicketCreateFileNoteModal');
            if(FroalaEditorModal != null)
                FroalaEditorModal.destroy();
            ajaxSender(URL, 'get', 'get', '', function (res) {
                openLoading(false, 'loadingTicketCreateFileNoteModal');
                let data = res.data;
                ticketCreateFileNoteModalParent.find('textarea#description').val(data.content);
                FroalaEditorModal =  new FroalaEditor('.froala-editor-modal', {
                    enter: FroalaEditor.ENTER_P,
                    toolbarButtons: [
                        ['bold', 'italic', 'underline','insertLink',"quote","alignLeft","alignCenter","alignRight","alignJustify","formatOL","formatUL","indent","outdent","paragraphFormat",'strikethrough', 'subscript', 'superscript', 'outdent', 'indent', 'clearFormatting', 'html'],
                        ['undo', 'redo']],
                    placeholderText: null,
                    direction: 'rtl',
                    language: 'fa',
                    events: {
                        initialized: function () {
                            const editor = this
                            document.getElementById('clearButton').addEventListener("click", function () {
                                editor.html.set('')
                                editor. events.focus()
                            })
                        }
                    }

                })
                // editorInstance.html.get(true);
                // reloadTinymce("#description",true);
                // $('.mce-tinymce.mce-container.mce-panel').first().remove();
                // tinymce.get("description").execCommand('mceInsertContent', false, data.description);
                // tinymce.activeEditor.load();
            })
        }

        function SaveFileNoteFromTicket() {
            openLoading(true, 'loadingTicketCreateFileNoteModal');
            let fd = new FormData();
            fd.append('ticket_message_id', TicketMessageIdSelected);
            fd.append('description', ticketCreateFileNoteModalParent.find("#description").val());
            fd.append('department', ticketCreateFileNoteModalParent.find("#department_create").val());
            fd.append('amount', ticketCreateFileNoteModalParent.find("#amount").val());
            fd.append('date_used', ticketCreateFileNoteModalParent.find("#date_used").val());
            fd.append('level_of_important', ticketCreateFileNoteModalParent.find("#level_of_important").val());
            fd.append('_method', "POST");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/ticket-messages-file-note`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, 'loadingTicketCreateFileNoteModal');
                    $('#userTicketCreateFileNoteModal').modal('hide');
                    flash("{{ __("Save successfully") }}", 'success');
                },
                error: function (data) {
                    openLoading(false, 'loadingTicketCreateFileNoteModal');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
