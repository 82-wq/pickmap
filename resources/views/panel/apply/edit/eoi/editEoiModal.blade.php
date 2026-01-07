<div class="modal fade" id="editEoiModal" role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span class="loadingEditEOIModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4" id="editEoiModal-Body">
                <form action="#" id="editEoiModal-Form">
                    <input name="eoi_id" id="eoi_id" type="hidden" value="0">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-md-3">
                            @component('components.form.input',[
                               'name' => 'user_name',
                               'label' => 'EOI for',
                               'readonly' =>true,
                           ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                               'name' => 'state',
                               'label' => 'State',
                               'readonly' =>true,
                           ])@endcomponent
                        </div>
                        <div class="col-md-2">
                            @component('components.form.input',[
                                'class' => ' datepicker  ',
                               'name' => 'created_at',
                               'label' => 'Created at',
                               'attributes' => ' data-date-format="dd/mm/yyyy" '
                           ])@endcomponent
                        </div>
                        <div class="col-md-2">
                            @component('components.form.input',[
                               'name' => 'subclass',
                               'label' => 'Subclass',
                               'readonly' =>true,
                           ])@endcomponent
                        </div>
                        <div class="col-md-2">
                            @component('components.form.input',[
                               'name' => 'type',
                               'label' => 'Type',
                               'readonly' =>true,
                           ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.select',[
                                'items' => \App\Constants\EOIConstant::EOIStatusKeyValue,
                                'itemsKeyValue' => true,
                                'filter' => false,
                                'translate' => false,
                                'pleasechoose' => true,
                                'name' => 'status',
                                'label' => 'EOI Status',
                                'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.select',[
                              'items' => \App\Constants\EOIConstant::FinalInvitationResultKeyValue,
                              'itemsKeyValue' => true,
                              'filter' => false,
                              'translate' => false,
                              'pleasechoose' => true,
                              'name' => 'invitation_status',
                              'label' => 'Invitation status',
                          ])@endcomponent
                        </div>
                        <div class="col-md-4 d-flex align-items-center justify-content-end">
                            <div class="" style="text-align: left;">
                                <div>
                                    <button type="button" onclick="UpdateEoi(this);"
                                            class="btn btn-primary btn-block">
                                        {{ __("Save and update") }}
                                        <span class="loadingUpdateEoiModal d-none"><x-spinner-15px color="text-white"/></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <form action="#" id="editEoiLogModal-Form">
                    <hr>
                    <div class="row">

                        <div class="col-md-4">
                            @component('components.form.input',[
                                'name' => 'last_update',
                                'label' => 'Last update',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker ',
                                'required' => true,

                            ])@endcomponent
                        </div>
                        <div class="col-md-8">
                        </div>

                        <div class="col-md-6" dir="ltr">
                            <label>eoi file</label>
                            <input type="file" class="dropify" name="eoi_file" id="eoi_file" data-default-file=""/>
                        </div>
                        <div class="col-md-6" dir="ltr">
                            <label>eoi point file</label>
                            <input type="file" class="dropify" name="eoi_point_file" id="eoi_point_file"
                                   data-default-file=""/>
                        </div>
                    </div>
                    <div class="row mt-1 justify-content-start" style="text-align: left;">
                        <div>
                            <button type="button" onclick="SaveEOILog(this);"
                                    class="btn btn-primary btn-block">
                                {{ __("Save and update") }}
                                <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
                                <span id="uploadprogresspercent"></span>
                            </button>
                        </div>
                    </div>
                </form>
                <div class="row mt-3">
                    <div class="col-12 border-bottom border-light mb-2">
                        <h4>
                            {{ __("Updates history") }}
                            <span class="loadingUpdateHistoryModal d-none"><x-spinner-15px color="text-primary"/></span>
                        </h4>
                    </div>
                    <div class="col-12">
                        <table class="table table-bordered table-responsive">
                            <thead>
                            <tr class="text-center">
                                <th>{{ __("Update date") }}</th>
                                <th>{{ __("Submit by") }}</th>
                                <th>{{ __("EOI") }}</th>
                                <th>{{ __("EOI Points") }}</th>
                            </tr>
                            </thead>
                            <tbody id="eoiLogsList">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        let editEoiModalParent = $('#editEoiModal');
        let EOIID = 0;
        $('#editEoiModal').on('shown.bs.modal', function (event) {
            EOIID = $(event.relatedTarget).data('id');
            editEoiModalParent.find("input#eoi_id").val(EOIID);
            document.getElementById('editEoiModal-Form').reset()
            editEoiModalParent.find("select#status").val('').change()
            editEoiModalParent.find("select#invitation_status").val('').change()
            editEoiModalParent.find("input#last_update").val("{{ date('Y/m/d') }}");
            $('.dropify').dropify();

            FetchEOIData();
        });

        $('#editEoiModal').on('hidden.bs.modal', function (event) {
            console.log(21)
            $(".dropify-clear").trigger("click");
        });

        function FetchEOIData() {
            let URL = `{{ url('/') }}/api/panel/v3/eoi/${EOIID}`;
            openLoading(true, 'loadingEditEOIModal');
            openLoading(true, 'loadingUpdateHistoryModal');
            ajaxSender(URL, 'get', 'get', '', function (res) {
                openLoading(false, 'loadingEditEOIModal');
                openLoading(false, 'loadingUpdateHistoryModal');
                let data = res.data;
                editEoiModalParent.find("input#state").val(data?.state?.name);
                editEoiModalParent.find("input#created_at").val(data?.created_at);
                editEoiModalParent.find("input#subclass").val(data?.subclass);
                editEoiModalParent.find("input#user_name").val(data?.user?.full_name);
                editEoiModalParent.find("input#type").val(data?.type);
                editEoiModalParent.find("select#status").val(data?.status).change();
                editEoiModalParent.find("select#invitation_status").val(data?.invitation_status).change();
                editEoiModalParent.find("tbody#eoiLogsList").html(generateEOILogsRows(data?.eoi_logs));
            });

            function generateEOILogsRows(data) {
                if (data?.length == 0) return `<tr><td colspan="5">${emptyList("{{ __("Empty") }}")}</td></tr>`;
                let row = '';
                data?.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    let DELETE_URL = `/api/panel/v3/eoi-logs/${data?.id}`;
                    return `
                        <tr class="text-center" id="eoi_log_${data?.id}">
                            <td>${data?.last_update}</td>
                            <td>${data?.operator?.full_name}</td>
                            <td>${data?.eoi_file != "" ? `<a href="javascript:void(0)" onclick="openWindow('${data?.eoi_file}')"><i class="fa fa-file-alt"></i></a>` : ''}</td>
                            <td>${data?.eoi_point_file != "" ? `<a href="javascript:void(0)" onclick="openWindow('${data?.eoi_point_file}')"><i class="fa fa-file-alt"></i></a>` : ''}</td>
                            <td>
                                @can('eoi-logs.destroy')
                    <a href="javascript:void(0)" data-href="${DELETE_URL}" data-id="${data?.id}" onclick="DeleteEOILog(this)">
                                        <i class="fa fa-trash-alt text-danger"></i>
                                    </a>
                                @endcan
                    </td>
                </tr>
`;
                }
            }
        }


        function UpdateEoi(object) {
            openLoading(true, 'loadingUpdateEoiModal');
            let data = new FormData;
            data.append("_method", 'PATCH');
            data.append('_token', '{{ csrf_token() }}');
            data.append("created_at", editEoiModalParent.find("input#created_at").val());
            data.append("status", editEoiModalParent.find("select#status").val());
            data.append("invitation_status", editEoiModalParent.find("select#invitation_status").val());
            $.ajax({
                url: `{{url('/')}}/api/panel/v3/eoi/${EOIID}`,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    FetchEOIData();
                    GetEOIList();
                    openLoading(false, 'loadingUpdateEoiModal');
                    document.getElementById('editEoiModal-Form').reset()
                    editEoiModalParent.find("select#status").val('').change()
                    editEoiModalParent.find("select#invitation_status").val('').change()
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, 'loadingUpdateEoiModal');
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function SaveEOILog(object) {
            openLoading(true, 'loadingModal');
            let data = new FormData;
            data.append("_method", 'POST');
            data.append('_token', '{{ csrf_token() }}');
            data.append("eoi_id", editEoiModalParent.find("input#eoi_id").val());
            data.append("last_update", editEoiModalParent.find("input#last_update").val());

            let eoi_file = $('#eoi_file')[0].files;
            if (eoi_file.length > 0) {
                data?.append('eoi_file', eoi_file[0]);
            }
            let eoi_point_file = $('#eoi_point_file')[0].files;
            if (eoi_point_file.length > 0) {
                data?.append('eoi_point_file', eoi_point_file[0]);
            }

            $.ajax({
                url: `{{url('/')}}/api/panel/v3/eoi-logs`,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                xhr: function () {
                    let xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function (evt) {
                        if (evt.lengthComputable) {
                            let percentComplete = (evt.loaded / evt.total) * 100;
                            $('#uploadprogresspercent').html(Math.round(percentComplete) + '%')
                            if (percentComplete === 100) {
                                $('#uploadprogresspercent').html('');
                            }
                        }
                    }, false);
                    return xhr;
                },
                success: function (response) {
                    FetchEOIData();
                    GetEOIList();
                    openLoading(false, 'loadingModal');
                    document.getElementById('editEoiLogModal-Form').reset()
                    editEoiModalParent.find("select#status").val('').change()
                    editEoiModalParent.find("select#invitation_status").val('').change()
                    $(".dropify-clear").trigger("click");
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, 'loadingModal');
                        flash(value[0], 'error');
                    });
                },
            });
        }


        function DeleteEOILog(object) {
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender($(object).attr('data-href'), 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(object).closest(`tr#eoi_log_${$(object).attr('data-id')}`).remove();
                                customDelete();
                            });
                        }
                    }, cancel: function () {
                    },
                }
            });
        }

    </script>
@endpush
