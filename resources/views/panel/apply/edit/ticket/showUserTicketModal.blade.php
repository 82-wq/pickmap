<div class="modal fade"
     id="showUserTicketModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content  rounded-3 overflow-hidden">
            <div class="modal-header ">
                <h5>
                    <span class="loadingModalShow d-none"><x-spinner-15px color="text-primary"/></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body border-bottom border-light">
                <form action="javascript:void(0);" id="ticketSendMessageBox" class="comment-area-box">
                    <div class="col-md-12">
                       <textarea rows="7" class="form-control border-0 rounded-top froala-editor"
                                 id="content" name="content"
                                 placeholder="توضیحات خود را بنویسید"></textarea>
                    </div>
                    <div class="col-12">
                        <div class="p-2 bg-white d-flex justify-content-between  gap-2 align-items-center">
                            <div id="fileAttachList"></div>
                            <div class="d-flex justify-content-end gap-2 align-items-center">
                                <div>
                                    <a href="javascript:void(0)" title="به روز رسانی لیست"
                                       onclick="getTicketMessages();"
                                       class="btn btn-soft-primary btn-xs mb-0 py-1">
                                        <i class="mdi mdi-refresh"></i>
                                        <span class="reloadingMessages d-none"><x-spinner-15px
                                                color="text-white"/></span>
                                    </a>
                                </div>
                                <div>
                                    <label class="btn btn-soft-primary btn-xs mb-0 py-1">
                                        <i class="mdi mdi-upload"></i>
                                        <span>آپلود فایل</span>
                                        <input type="file" name="file" multiple onchange="ShowFilesPreview(event)"
                                               id="TicketChooseFile"
                                               class="d-none TicketChooseFile">
                                    </label>
                                </div>
                                <div>
                                    <a href="javascript:void(0)"
                                       data-bs-target="#ticketTemplateModal"
                                       data-bs-toggle="modal"
                                       class="btn btn-soft-primary btn-xs mb-0 py-1">
                                        <i class="mdi mdi-refresh"></i>
                                        <span class="d-sm-inline-block d-none">پیام‌های آماده</span>
                                    </a>
                                </div>
                                <button type="button" onclick="SendMessage(this);"
                                        class="btn btn-sm btn-primary">
                                    <i class="mdi mdi-send me-1"></i>{{ __("Send") }}
                                    <span class="loadingSendMessage d-none"><x-spinner-15px
                                            color="text-white"/></span>
                                    <span id="uploadProgressStatus" class="text-white px-1"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-body" id="TicketMessageListItem">

            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let showUserTicketModalParent = $("#showUserTicketModal");
        let TicketMessageListItem = showUserTicketModalParent.find("#TicketMessageListItem");
        let TicketID = 0;
        let FroalaTicketApplyModal = null;
        const uploadProgressStatus = $('#uploadProgressStatus');

        $('#showUserTicketModal').on('hidden.bs.modal', function () {
            if(FroalaTicketApplyModal != null)
                FroalaTicketApplyModal.destroy();
        });
        $('#showUserTicketModal').on('shown.bs.modal', function (event) {
            $(showUserTicketModalParent).find("textarea#content").val('')
            TicketID = $(event.relatedTarget).data('id');
            TicketMessageListItem.html(loadingHtml())
            getTicketMessages();
            FroalaTicketApplyModal =  new FroalaEditor('#content', {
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
            // FroalaTicketApplyModal.html.set('')
            openLoading(true, 'loadingModalShow');
        });

        function getTicketMessages() {
            let URL = `{{ url('/') }}/api/panel/v3/tickets/${TicketID}?_t=${Math.random() * (9999 - 1111) + 1111}`;
            // TicketMessageListItem.html(loadingHtml());
            ajaxSender(URL, 'get', 'get', '', function (res) {
                let data = res.data;
                let files = data.filter((item) => item.files != null);
                TicketMessageListItem.html(GenerateRows(data));
                openLoading(false, 'loadingModalShow');
                function GenerateRows(data) {
                    if (data.length == 0) return '';
                    let row = ``;
                    data.map((item) => row += GenerateRow(item));
                    return row;

                    function GenerateRow(data) {

                        return `
                               <div class="messageSection show-on-hover-main d-flex  ${data.role == 'support' ? 'justify-content-start' : 'justify-content-end'}">
                                    <div class="col-md-8 px-3 py-2 mb-2 rounded-3 overflow-hidden" style="background: ${data.role == 'support' ? '#F2FCF5' : '#F2F4FB'}">
                            <div class="d-flex align-items-center justify-content-between mb-2 gap-1">
                                <div>
                                    <img src="${data?.user?.avatar_url}" title="${data.user.full_name}" alt="${data.user.full_name}" class="img-fluid avatar-sm rounded-circle">
                                    <span class="font-12 text-muted fw-400">${data.user.full_name}</span>
                                </div>
                                <div class="show-on-hover-item"><a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#userTicketCreateFileNoteModal" class="font-12" data-ticket_id="${data.id}">
ارسال به فایل‌نوت
</a></div>
                            </div>
                            <div class="mb-3" style="white-space: pre-wrap">${data?.content}</div>
                            ${data.files != null ? generateFiles(data.files) : ''}
                            <div class="d-flex justify-content-end gap-1 font-11 data-time-color" style="">

                        <a class="cursor-pointer ${data.role == 'client' ? 'd-none' : ''}" href="javascript:void(0)" data-id="${data?.id}" onclick="DeleteMessage(this)">
                                            <i class="fa fa-trash-alt"></i>
                                        </a>
                        <span>${data?.created_at_time_jalali}</span>
                                    <span>-</span>
                                    <span>${data?.created_at_jalali}</span>
                                    <span>${data.is_read == 1
                            ? `<i class="fas fa-check-double text-success"></i>`
                            : `<i class="far fa-clock text-info"></i>`}</span>

                            </div>
                        </div>
                            </div>
                            `;


                        function generateFiles(data) {
                            if (data.length == 0) return '';
                            let row = ``;
                            data.map((item) => row += generateFile(item));
                            return row;

                            function generateFile(data) {
                                let icon = ``;
                                if (data?.type == "image") {
                                    icon = `{{ asset('assets/panel/images/jpg.png') }}`
                                } else if (data?.type == "pdf") {
                                    icon = `{{ asset('assets/panel/images/pdf.png') }}`
                                } else if (data?.type == "doc") {
                                    icon = `{{ asset('assets/panel/images/doc.png') }}`
                                } else if (data?.type == "video") {
                                    icon = `{{ asset('assets/panel/images/media.png') }}`
                                } else if (data?.type == "audio") {
                                    icon = `{{ asset('assets/panel/images/mp3.png') }}`
                                }
                                return ` <div class="mb-2 bg-white p-2 rounded-3">
                               <div class="d-flex justify-content-between align-items-center ">
                                    <div class="d-flex justify-content-start gap-2 align-items-center">
                                        <img src="${icon}" style="width:24px;height:24px" alt="">
                                        <div class="d-flex justify-content-start  align-items-center">
                                            <span class="file_attachments_text_style_2">${data?.show_url}</span>
                                            <span class="">...</span>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2  align-items-center">
                                        <span>(${data.size})</span>
                                        <a href="javascript:void(0);"
                                                onclick="openWindow('${data?.show_url}')" class="rounded-3 btn-download px-2 d-flex align-items-center justify-content-center gap-1">
                                            <img src="{{ asset('assets/panel/images/download-icon.png') }}" style="width: 18px;height: 18px;" alt="">
                                            <span class="text-dark">دانلود</span>
                                        </a>
                                    </div>
                                </div>
                            </div>`;

                            }

                        }


                    }

                }
            });
        }


        function ShowFilesPreview(event) {
            let AttachedFiles = event.target.files;
            if (AttachedFiles.length === 0) return false;
            let rows = '';
            for (i = 0; i < AttachedFiles.length; i++) {
                let item = AttachedFiles[i];
                let sizeInKb = item.size / 1024;
                if (sizeInKb > 1024) {
                    sizeInKb = `${(sizeInKb / 1024).toFixed(2)}mb`;
                } else {
                    sizeInKb = `${sizeInKb.toFixed(2)}kb`;
                }
                rows += `<span class="d-block mb-1" dir="rtl">${item.name}-(${sizeInKb})</span>`;

                {{--<a href="javascript:void(0);" onclick="deleteAttachedFile(this)" data-index="${i}" alt="{{ __("Delete") }}" data-name="${item.name}" class="badge rounded-circle border border-danger">x</a>--}}
            }
            showUserTicketModalParent.find('#fileAttachList').html(rows);
        }


        function SendMessage() {

            let ticketMessage = $(showUserTicketModalParent).find("textarea#content").val();
            if (ticketMessage == null || ticketMessage == '') return false;
            openLoading(true, 'loadingSendMessage');
            let fd = new FormData();
            fd.append('user_id', `{{ auth()->user()->id }}`);
            fd.append('ticket_id', TicketID);
            fd.append('role', 'support');
            fd.append('content', ticketMessage);
            fd.append('_method', "POST");
            fd.append('_token', "{{ csrf_token() }}");
            let files = $('#TicketChooseFile')[0].files;
            if (files.length > 0) {
                for (i = 0; i < files.length; i++) {
                    fd.append(`file[]`, files[i]);
                }
                fd.append('file_number', files.length);
            }

            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/ticket-messages`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                xhr: function () {
                    let xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function (evt) {
                        if (evt.lengthComputable) {
                            let percentComplete = (evt.loaded / evt.total) * 100;
                            uploadProgressStatus.html(Math.round(percentComplete) + '%')
                            if (percentComplete === 100) {
                                uploadProgressStatus.html('');
                            }
                        }
                    }, false);
                    return xhr;
                },
                success: function (response) {
                    openLoading(false, 'loadingSendMessage');
                    $(showUserTicketModalParent).find("textarea#content").val('')
                    showUserTicketModalParent.find('#fileAttachList').html('');
                    resetFormById('ticketSendMessageBox');
                    getTicketMessages();
                },
                error: function (data) {
                    openLoading(false, 'loadingSendMessage');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function DeleteMessage(object) {
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            let URL = `{{ url('/') }}/api/panel/v3/ticket-messages/${$(object).attr('data-id')}`;
                            ajaxSender(URL, 'DELETE', 'post', '', function (res) {
                                getTicketMessages();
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
