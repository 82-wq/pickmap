<div class="modal fade" id="migrationAgentCommentEditModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body px-4" id="migrationAgentCommentEditModal-body">
                <form class="formAjax"
                      method="post"
                      data-close-modal-after="true"
                      id="migrationAgentCommentEditModal-form"
                      data-modal-id="migrationAgentCommentEditModal"
                      data-table-reload="true"
                      data-show-messgae="true"
                      data-method="post"
                      data-reload-function="true"
                      data-function-name="GetBusinessInformationData"
                      action="">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="id" id="id" value="0">
                    <input type="hidden" name="business_information_id" id="business_information_id" value="0">
                    <div class="row" dir="ltr">
                        <div class="col-md-6 timeStyle">
                            @component('components.form.input',[
                                'name' => 'time',
                                'label' => 'Duration (minute) ',
                                'type' => 'number',
                                'inputGroup' => true,
                                'inputAppend' => true,
                                'inputAppendText'=> 'Minutes '
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'using_date',
                                'label' => 'Date ',
                                'type' => 'text',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                            ])@endcomponent
                        </div>

                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                'name' => 'subject',
                                'label' => 'Subject ',
                                'rows' => '5'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button class="btn btn-success waves-effect width-md waves-light"
                                    type="button"
                                    onclick="saveMigrationAgentComment(this);">{{ __("Save And Update ") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let migrationAgentCommentEditModalParent = $("#migrationAgentCommentEditModal");
        let migrationAgentCommentEditModalBody = $("#migrationAgentCommentEditModal-body");
        let migrationAgentCommentEditModal_BusinessInformationId = 0;
        let migrationAgentCommentEditModal_SelectedRowId = 0;
        let loadingModal4 = 'loadingModal';

        $('#migrationAgentCommentEditModal').on('shown.bs.modal', function (event) {
            migrationAgentCommentEditModal_SelectedRowId = $(event.relatedTarget).data('id');
            migrationAgentCommentEditModal_BusinessInformationId = $(event.relatedTarget).data('business-information-id');

            if (migrationAgentCommentEditModal_SelectedRowId == 0) {
                resetFormById('migrationAgentCommentEditModal-form');
                migrationAgentCommentEditModalParent.find('input#id').val(migrationAgentCommentEditModal_SelectedRowId)
                migrationAgentCommentEditModalParent.find('input#business_information_id').val(migrationAgentCommentEditModal_BusinessInformationId)

            } else {
                let URL = `{{url('/')}}/api/panel/v1/migration-agent-comments/${migrationAgentCommentEditModal_SelectedRowId}`;
                let Para = `migration-agent-comments_id=${migrationAgentCommentEditModal_SelectedRowId}`;
                ajaxSender(URL, 'get', 'get', Para, function (response) {
                    let data = response.data;
                    migrationAgentCommentEditModalParent.find('#id').val(data.id);
                    migrationAgentCommentEditModalParent.find('#business_information_id').val(data.business_information_id);

                    migrationAgentCommentEditModalParent.find('#time').val(data.time);
                    migrationAgentCommentEditModalParent.find('#using_date').val(data.using_date);
                    migrationAgentCommentEditModalParent.find('#subject').val(data.subject);
                });
            }
        });


        function saveMigrationAgentComment(object) {
            openLoading(true, loadingModal4);
            let data = new FormData;
            let URL = ``;

            if (migrationAgentCommentEditModalParent.find('input#id').val() != 0) {
                URL = `{{url('/')}}/api/panel/v1/migration-agent-comments/${migrationAgentCommentEditModal_SelectedRowId}`;
                data.append("_method", 'PATCH');
                data.append("id", migrationAgentCommentEditModalParent.find('input#id').val());
            } else {
                URL = `{{url('/')}}/api/panel/v1/migration-agent-comments`;
                data.append("_method", 'POST');
            }

            data.append('_token', '{{ csrf_token() }}');
            data.append("business_information_id", migrationAgentCommentEditModalParent.find("input#business_information_id").val());
            data.append("time", migrationAgentCommentEditModalParent.find("input#time").val());
            data.append("using_date", migrationAgentCommentEditModalParent.find("input#using_date").val());
            data.append("subject", migrationAgentCommentEditModalParent.find("textarea#subject").val());
            $.ajax({
                url: URL,
                type: 'post',
                _method: method,
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    GetBusinessInformationData();
                    $("#migrationAgentCommentEditModal").modal('hide');
                    openLoading(false, loadingModal4);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, loadingModal4);
                        flash(value[0], 'error');
                    });
                },
            });
        }

    </script>
@endpush
