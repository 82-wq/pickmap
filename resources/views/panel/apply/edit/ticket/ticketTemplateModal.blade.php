<div class="modal fade"
     id="ticketTemplateModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content rounded-3">
            <div class="modal-header ">
                <h5>
                    پیام‌های آماده
                    <span class="loadingTicketTemplateModal d-none"><x-spinner-15px color="text-primary"/></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row ">
                    <div class="col-lg-4 mb-1">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <div class="position-relative">
                                    <input type="text"
                                           name="TicketTemplateSearch"
                                           id="TicketTemplateSearch"
                                           class="form-control js-filter-input" placeholder="جستجو ...">
                                    <i class="cursor-pointer"
                                       onclick="$('#TicketTemplateSearch').val('');$('#TicketTemplateList').find('a').removeClass('d-none').removeAttr('style');"
                                       style="    position: absolute;
                                            top: 10px;
                                            left: 25px;
                                            font-size: 20px;
                                        }">x</i>
                                </div>
                            </div>
                            <div class="col-md-12 js-box-content"
                                 style="max-height: 700px;overflow-y: scroll;"
                                 id="TicketTemplateList"></div>
                        </div>
                    </div>
                    <div class="col-lg-8">

                        <div class="bg-light text-dark mb-4 rounded-3 w-100">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-dark d-flex justify-content-between px-3 py-2 font-14">
                                        ایجاد پیام آماده شخصی:
                                </span>
                                <span class="px-2" onclick="resetTemplateFormToStorMode();" title="ریست فرم به حالت ذخیره جدید"><i class="fas fa-undo-alt"></i></span>
                            </div>

                            <div class="card-body">
                                <input type="hidden" name="idTemplateModal" id="idTemplateModal" value="0">
                                @component('components.form.input',[
                                    'name'=> 'titleTemplateModal',
                                    'required' => true,
                                    'label' => 'عنوان پیام آماده'
                                ])@endcomponent
                                <textarea rows="7" class="form-control border-0 rounded-top mb-2"
                                          id="contentTemplateModal"
                                          placeholder="متن خود را بنویسید"></textarea>

                               <div class="d-flex gap-2 justify-content-end">
                                   <button type="button" onclick="UpdateTemplate(this,false);"
                                           class="btn btn-sm btn-primary mt-2 d-none" id="btnUpdateTemplate">
                                       <i class="fas fa-undo me-1"></i>
                                       به روز رسانی
                                       <span class="loadingUpdateTemplate d-none"><x-spinner-15px
                                               color="text-white"/></span>
                                   </button>
                                   <button type="button" onclick="SaveNewTemplate(this,false);"
                                           class="btn btn-sm btn-primary mt-2">
                                       <i class="fas fa-save me-1"></i>
                                       ذخیره جدید
                                       <span class="loadingSaveNewTemplate d-none"><x-spinner-15px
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
</div>


@push('js')
    <script>
        let ticketTemplateModalParent = $("#ticketTemplateModal");
        let contentTemplateModalEditorInstance = null;
        $('#ticketTemplateModal').on('shown.bs.modal', function (event) {
            ticketTemplateModalParent.find('#btnUpdateTemplate').addClass('d-none');
            GetTicketTemplate();
            $("#ticketTemplateModal").find("input#titleTemplateModal").val('')
            $("#ticketTemplateModal").find("textarea#contentTemplateModal").val('')

            contentTemplateModalEditorInstance = new FroalaEditor('#contentTemplateModal', {
                enter: FroalaEditor.ENTER_P,
                toolbarButtons: [
                    ['bold', 'italic', 'underline', 'insertLink', "quote", "alignLeft", "alignCenter", "alignRight", "alignJustify", "formatOL", "formatUL", "indent", "outdent", "paragraphFormat", 'strikethrough', 'subscript', 'superscript', 'outdent', 'indent', 'clearFormatting', 'html'],
                    ['undo', 'redo']],
                placeholderText: null,
                direction: 'rtl',
                language: 'fa',
                fontFamily: {
                    "IRANSans": 'IRANSans',
                },
                fontFamilySelection: true,
                key: '102030405060',
            });
            contentTemplateModalEditorInstance.html.set('');
        });

        function GetTicketTemplate() {
            let URL = `{{ url('/') }}/api/panel/v3/ticket-template`;
            openLoading(true, 'loadingTicketTemplateModal');
            ajaxSender(URL, 'get', 'get', '', function (res) {
                openLoading(false, 'loadingTicketTemplateModal');
                let data = res.data;
                ticketTemplateModalParent.find("#TicketTemplateList").html(generateRows(data));
            })

            function generateRows(data) {
                if (data.length == 0) return emptyList("{{__("Empty")}}");
                let row = '';
                data.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    return `
                        <a  href="javascript:void(0)"
                            data-search="${data.title}"
                            class="item js-box-content-item text-start text-secondary d-block py-1 border-bottom border-light d-flex justify-content-between"
                           >
                            <span data-id="${data?.id}" class="cursor-pointer" onclick="SetContentToTextArea(this);">${data?.title}</span>
                            <div class="d-flex justify-content-end gap-2">
                                <span data-id="${data?.id}" onclick="SetContentToTextArea(this);">
                                    <i class="fas fa-mouse-pointer"></i>
                                </span>
                                ${
                        data?.user_id != -1 ? `<span data-id="${data?.id}" onclick="PreViewTemplate(this);">
                                    <i class="far fa-edit"></i>
                                </span>
                                <span data-id="${data?.id}" onclick="DeleteTemplate(this);">
                                    <i class="far fa-trash-alt"></i>
                                </span>` : ''
                    }

                            </div>
                        </a>
                    `;
                }
            }
        }

        function SetContentToTextArea(object) {
            let templateId = $(object).attr('data-id');
            let URL = `{{ url('/') }}/api/panel/v3/ticket-template/${templateId}`;
            openLoading(true, 'loadingTicketTemplateModal');
            ajaxSender(URL, 'get', 'get', '', function (res) {
                openLoading(false, 'loadingTicketTemplateModal');
                let data = res.data;
                $("#showUserTicketModal").find("textarea#content").val(data?.content);
                $("#createUserTicketModal").find("textarea#createUserTicketModal_content").val(data?.content);
                let createUserTicketModal_content = new FroalaEditor('#createUserTicketModal_content', {
                    enter: FroalaEditor.ENTER_P,
                    toolbarButtons: [
                        ['bold', 'italic', 'underline', 'insertLink', "quote", "alignLeft", "alignCenter", "alignRight", "alignJustify", "formatOL", "formatUL", "indent", "outdent", "paragraphFormat", 'strikethrough', 'subscript', 'superscript', 'outdent', 'indent', 'clearFormatting', 'html'],
                        ['undo', 'redo']],
                    placeholderText: null,
                    direction: 'rtl',
                    language: 'fa',
                    fontFamily: {
                        "IRANSans": 'IRANSans',
                    },
                    fontFamilySelection: true,
                    key: '102030405060',
                });
                createUserTicketModal_content.html.set(data?.content)

                let showUserTicketModal_content = new FroalaEditor('#content', {
                    enter: FroalaEditor.ENTER_P,
                    toolbarButtons: [
                        ['bold', 'italic', 'underline', 'insertLink', "quote", "alignLeft", "alignCenter", "alignRight", "alignJustify", "formatOL", "formatUL", "indent", "outdent", "paragraphFormat", 'strikethrough', 'subscript', 'superscript', 'outdent', 'indent', 'clearFormatting', 'html'],
                        ['undo', 'redo']],
                    placeholderText: null,
                    direction: 'rtl',
                    language: 'fa',
                    fontFamily: {
                        "IRANSans": 'IRANSans',
                    },
                    fontFamilySelection: true,
                    key: '102030405060',
                });
                showUserTicketModal_content.html.set(data?.content)

                $('#ticketTemplateModal').modal('hide');
            })

        }


        function SaveNewTemplate(object, replaceToTicket = false) {

            let TemplateMessage = $("#ticketTemplateModal").find("textarea#contentTemplateModal").val();
            if (TemplateMessage == null || TemplateMessage == '') return false;
            let fd = new FormData();
            fd.append('user_id', `{{ auth()->user()->id }}`);
            fd.append('title', $("#ticketTemplateModal").find("input#titleTemplateModal").val());
            fd.append('content', TemplateMessage);
            fd.append('_method', "post");
            fd.append('_token', "{{ csrf_token() }}");
            openLoading(true, 'loadingSaveNewTemplate')

            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/ticket-template`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, 'loadingSaveNewTemplate')

                    $("#ticketTemplateModal").find("input#titleTemplateModal").val('')
                    $("#ticketTemplateModal").find("textarea#contentTemplateModal").val('')
                    contentTemplateModalEditorInstance.html.set('');
                    GetTicketTemplate()

                },
                error: function (data) {
                    openLoading(false, 'loadingSaveNewTemplate')
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });

        }

        function UpdateTemplate(object) {
            let TemplateMessage = $("#ticketTemplateModal").find("textarea#contentTemplateModal").val();
            if (TemplateMessage == null || TemplateMessage == '') return false;
            let id = $("#ticketTemplateModal").find("input#idTemplateModal").val();
            let fd = new FormData();
            fd.append('id', id);
            fd.append('user_id', `{{ auth()->user()->id }}`);
            fd.append('title', $("#ticketTemplateModal").find("input#titleTemplateModal").val());
            fd.append('content', TemplateMessage);
            fd.append('_method', "PUT");
            fd.append('_token', "{{ csrf_token() }}");
            openLoading(true, 'loadingUpdateTemplate')
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/ticket-template/${id}`,
                type: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, 'loadingUpdateTemplate')
                    $("#ticketTemplateModal").find("input#titleTemplateModal").val('')
                    $("#ticketTemplateModal").find("textarea#contentTemplateModal").val('')
                    contentTemplateModalEditorInstance.html.set('');
                    GetTicketTemplate()
                },
                error: function (data) {
                    openLoading(false, 'loadingUpdateTemplate')
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });

        }


        function resetTemplateFormToStorMode(){
            ticketTemplateModalParent.find('#btnUpdateTemplate').addClass('d-none');
            ticketTemplateModalParent.find("input#titleTemplateModal").val('')
            ticketTemplateModalParent.find("textarea#contentTemplateModal").val('')
            contentTemplateModalEditorInstance.html.set('');
        }

        function PreViewTemplate(object){
            let templateId = $(object).attr('data-id');
            let URL = `{{ url('/') }}/api/panel/v3/ticket-template/${templateId}`;
            openLoading(true, 'loadingTicketTemplateModal');
            ajaxSender(URL, 'get', 'get', '', function (res) {
                ticketTemplateModalParent.find('#btnUpdateTemplate').removeClass('d-none');

                ticketTemplateModalParent.find("input#idTemplateModal").val(res?.data?.id)
                ticketTemplateModalParent.find("input#titleTemplateModal").val(res?.data?.title)
                ticketTemplateModalParent.find("textarea#contentTemplateModal").val(res?.data?.content)
                contentTemplateModalEditorInstance.html.set(res?.data?.content);
                openLoading(false, 'loadingTicketTemplateModal');
            })
        }


        function DeleteTemplate(object){
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            let URL = `{{ url('/') }}/api/panel/v3/ticket-template/${$(object).attr('data-id')}`;
                            ajaxSender(URL, 'DELETE', 'post', '', function (res) {
                                $(object).closest('a.item').remove();

                            });
                        }
                    },
                    cancel: {
                        btnClass: 'btn-light',
                        text: '{{ __("No") }}',
                        action: function () {
                        },
                    }
                }
            });

        }
    </script>
@endpush
