<div class="modal fade"
     id="createTicketModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content">
            <div class="modal-header ">
                <h5>
                    {{ __("Create new ticket") }}
                    <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="post" id="createTicketModalForm">
                    <div class="row">
                        <div class="col-md-6">
                            <x-user-list name="user_id" id="user_id_CreateTicketModal" filter="true"/>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="apply_id_CreateTicketModal">
                                    {{ __("Apply") }}
                                    <i class="text-danger">*</i>
                                    <span class="loadingModal_ApplySelect d-none"><x-spinner-15px color="text-primary"/></span>
                                </label>
                                <select class="form-control" name="apply_id" id="apply_id_CreateTicketModal">
                                </select>
                            </div>

                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'label' => 'Subject',
                                'name' => 'subject',
                                'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.select',[
                                'items' => \App\Constants\TicketConstant::Departments,
                                'name' => 'department',
                                'label' => 'Department',
                                'id' => 'department_CreateTicketModal',
                                'required' => true,
                            ])@endcomponent
                        </div>
                        {{--                        <div class="col-md-6">--}}
                        {{--                            @component('components.form.select',[--}}
                        {{--                              'items' => \App\Constants\TicketConstant::Priorities,--}}
                        {{--                              'name' => 'priority',--}}
                        {{--                              'label' => 'Priority',--}}
                        {{--                              'id' => 'priority_CreateTicketModal',--}}
                        {{--                              'required' => true,--}}
                        {{--                          ])@endcomponent--}}
                        {{--                        </div>--}}
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                              'label' => 'Content',
                              'name' => 'content',
                              'rows' => 8,
                              'required' => true,
                              'class' => ' froala-editor ',
                          ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="javascript:void(0)"
                                   data-bs-target="#ticketTemplateModal"
                                   data-bs-toggle="modal"
                                   class="btn btn-soft-primary btn-xs mb-0 py-1">
                                    <i class="mdi mdi-refresh"></i>
                                    <span class="d-sm-inline-block d-none">پیام‌های آماده</span>
                                </a>
                                <button type="button" class="btn btn-primary waves-effect submit"
                                             onclick="saveTicket(this);">
                                    {{ __("Save and update") }}
                                    <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let createTicketModalParent = $("#createTicketModal");
        let loadingModal = 'loadingModal';
        // let contentCreateModalEditorInstance = null;
        let loadingModal_ApplySelect = 'loadingModal_ApplySelect';
        $('#createTicketModal').on('show.bs.modal', function (event) {
            resetFormById('createTicketModalForm');
            $('#user_id_CreateTicketModal').select2({
                dropdownParent: $('#createTicketModal')
            });

            // contentCreateModalEditorInstance = new FroalaEditor('#content', {
            //     enter: FroalaEditor.ENTER_P,
            //     toolbarButtons: [
            //         ['bold', 'italic', 'underline', 'insertLink', "quote", "alignLeft", "alignCenter", "alignRight", "alignJustify", "formatOL", "formatUL", "indent", "outdent", "paragraphFormat", 'strikethrough', 'subscript', 'superscript', 'outdent', 'indent', 'clearFormatting', 'html'],
            //         ['undo', 'redo']],
            //     placeholderText: null,
            //     direction: 'rtl',
            //     language: 'fa',
            //     fontFamily: {
            //         "IRANSans": 'IRANSans',
            //     },
            //     fontFamilySelection: true,
            //     key: '102030405060',
            // });
            // contentCreateModalEditorInstance.html.set('');
        });

        $("select#user_id_CreateTicketModal").on('change', function (event) {
            let user_id = createTicketModalParent.find("select#user_id_CreateTicketModal").val();
            let URL = `{{ url('/') }}/api/panel/v3/user-applies?user_id=${user_id}`;
            openLoading(true, loadingModal_ApplySelect);
            ajaxSender(URL, 'get', 'get', '', function (res) {
                let data = res.data;
                createTicketModalParent.find("select#apply_id_CreateTicketModal").html(generateApplyList(data ? data : [])).select2();
                openLoading(false, loadingModal_ApplySelect);

                function generateApplyList(data) {
                    let row = `<option value="">{{ __("No one") }}</option>`;
                    if (data.length > 0) {
                        $.each(data, function (key, value) {
                            row += `<option value="${value.id}">${value?.visa?.full_name} ${value?.case_number > 1 ? '(' + value?.show_case_number?.translation + ')' : ''}</option>`;
                        });
                    }
                    return row;
                }
            });
        });

        function saveTicket(object) {
            openLoading(true, loadingModal);
            let fd = new FormData();
            fd.append('user_id', createTicketModalParent.find("select#user_id_CreateTicketModal").val());
            fd.append('apply_id', createTicketModalParent.find("select#apply_id_CreateTicketModal").val());
            fd.append('role', 'support');
            fd.append('subject', createTicketModalParent.find("input#subject").val());
            fd.append('priority', 'medium');
            fd.append('department', createTicketModalParent.find("select#department_CreateTicketModal").val());
            fd.append('content', $("#createTicketModal").find("#content").val());
            fd.append('_method', "POST");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/tickets`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, loadingModal);
                    flash('تیکت با موفقیت ارسال شد', 'success');
                    $("#createTicketModal").modal("hide");
                    GetTicketList(1)
                },
                error: function (data) {
                    openLoading(false, loadingModal);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
