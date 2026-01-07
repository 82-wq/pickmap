<div class="modal fade"
     id="createUserTicketModal"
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
                <form action="#" method="post" id="createUserTicketModalForm">
                    <input type="hidden" name="user_id" id="user_id" value="{{ request()->get('user_id') }}">
                    <input type="hidden" name="apply_id" id="apply_id" value="{{ request()->get('apply_id') }}">
                    <div class="row">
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
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                              'label' => 'Content',
                              'name' => 'content',
                              'id' => 'createUserTicketModal_content',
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
        let createTicketModalParent = $("#createUserTicketModal");
        let loadingModal = 'loadingModal';
        let loadingModal_ApplySelect = 'loadingModal_ApplySelect';
        $('#createUserTicketModal').on('show.bs.modal', function (event) {
            resetFormById('createUserTicketModalForm');
        });


        function saveTicket(object) {
            openLoading(true,loadingModal);
            let fd = new FormData();
            fd.append('user_id', createTicketModalParent.find("input#user_id").val());
            fd.append('apply_id', createTicketModalParent.find("input#apply_id").val());
            fd.append('role', 'support');
            fd.append('subject', createTicketModalParent.find("input#subject").val());
            fd.append('priority', 'medium');
            fd.append('department', createTicketModalParent.find("select#department_CreateTicketModal").val());
            fd.append('content', createTicketModalParent.find("textarea#createUserTicketModal_content").val());
            fd.append('_method', "POST");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/tickets`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false,loadingModal);
                    $("#createUserTicketModal").modal("hide");
                    GetTicketList(1)
                },
                error: function (data) {
                    openLoading(false,loadingModal);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
