<div class="modal fade"
     id="createPushNotificationModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content">
            <div class="modal-header ">
                <h5>
                    {{ __("Create new push notification") }}
                    <span class="loadingCreatePushNotificationModal d-none"><x-spinner-15px color="text-primary"/></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="post" id="createPushNotificationModalForm">
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'label' => 'Subject',
                                'name' => 'subject',
                                'required' => true,
                            ])@endcomponent
                        </div>
{{--                        <div class="col-md-12"> --}}
{{--                            @component('components.form.select',[--}}
{{--                                'items' => \App\Constants\TicketConstant::Departments,--}}
{{--                                'name' => 'department',--}}
{{--                                'label' => 'Department',--}}
{{--                                'id' => 'department_CreateTicketModal',--}}
{{--                                'required' => true,--}}
{{--                            ])@endcomponent--}}
{{--                        </div> --}}
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                              'label' => 'Content',
                              'name' => 'content',
                              'rows' => 8,
                              'required' => true,
                          ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 text-end">
                            <button type="button" class="btn btn-primary waves-effect submit"
                                    onclick="sendPushNotification(this);">
                                {{ __("Save and update") }}
                                <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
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
        let createPushNotificationModalParent = $("#createPushNotificationModal");

        $('#createPushNotificationModal').on('show.bs.modal', function (event) {
            resetFormById('createPushNotificationModalForm');
        });

        function sendPushNotification(object) {
            openLoading(true,'loadingCreatePushNotificationModal');
            let fd = new FormData();
            fd.append('subject', createPushNotificationModalParent.find("input#subject").val());
            // fd.append('department', createPushNotificationModalParent.find("select#department").val());
            fd.append('content', createPushNotificationModalParent.find("textarea#content").val());
            fd.append('_method', "POST");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/push-notification`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false,'loadingCreatePushNotificationModal');
                    $("#createPushNotificationModal").modal("hide");
                    flash("{{ __("Send successfully") }}", 'success');
                },
                error: function (data) {
                    openLoading(false,'loadingCreatePushNotificationModal');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
