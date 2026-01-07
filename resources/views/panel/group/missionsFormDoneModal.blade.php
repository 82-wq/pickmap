<div id="missionsFormDoneModal" class="modal fade" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered ">
        <div class="modal-content" id="missionsFormDoneModal-parent">
            <div class="modal-header bg-light border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <button aria-label="{{ __("Close") }}" class="btn-close me-2 ms-0" data-bs-dismiss="modal" type="button"></button>
                    <h5 class="modal-title"></h5>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="status"></div>
                </div>
            </div>
            <div class="modal-body">
                <div class="row m-0 mb-3 border">
                    <div class="col card mb-0 py-2">

                        <div class="card-body p-2">
                            <h4 class="text-center">{{ __("This step is done by the user") }}</h4>
                            <br>
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="flex-fill">
                                    <span class="label-item">{{__("Created_at")}}:</span><span id="DoneCreatedAt"> </span>
                                </span>
                                <span>
                                    <span class="label-item">{{__("Check_date")}}:</span><span id="DoneUpdatedAt"> </span>
                                </span>
                                <hr>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="my-0">عملیات</h6>
                                <span class="pulse d-inline-block p-1 bg-danger border border-light rounded-circle alarm"></span>
                            </div>

                            <hr class="my-2">

                            <div class="nav d-flex justify-content-between align-items-center error-tab" id="error-tab" role="tablist">
                                <button class="nav-link btn btn-sm btn-outline-success waves-effect waves-light flex-fill me-1 ms-0 accept active"
                                        id="pills-accept-1-tab"
                                        data-status="accepted"
                                        data-bs-toggle="pill"
                                        data-show-box="pills-accept-1"
                                        data-bs-target="#pills-accept-1"
                                        type="button"
                                        role="tab"
                                        aria-controls="pills-accept"
                                        onclick="missionsFormDoneSend(this);"
                                        aria-selected="true">
                                    {{ __("Accept") }}
                                </button>
                                <button class="nav-link btn btn-sm btn-outline-danger waves-effect waves-light flex-fill ms-1 me-0 reject"
                                        id="pills-reject-1-tab"
                                        data-status="notAccepted"
                                        data-bs-toggle="pill"
                                        data-show-box="pills-reject-1"
                                        data-bs-target="#pills-reject-1"
                                        type="button"
                                        role="tab"
                                        aria-controls="pills-reject"
                                        aria-selected="false">
                                    {{ __("Reject") }}
                                </button>
                            </div>
                            <div class="tab-content" id="error-tabContent">
                                <div class="tab-pane fade " id="pills-accept-1" role="tabpanel" aria-labelledby="pills-accept-1-tab"></div>
                                <div class="tab-pane fade " id="pills-reject-1" role="tabpanel" aria-labelledby="pills-reject-1-tab">
                                    <div class="form-floating">
                                        <select aria-label="{{ __("Why did you refuse?") }}"
                                                data-status="notAccepted"
                                                onchange="missionsFormDoneSend(this);"
                                                class="form-select error-select"></select>
                                        <label for="floatingSelect">{{ __("Why did you refuse?") }}</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@push('css')
    <style>

    </style>
@endpush

@push('js')
    <script>
        const missionsFormDoneModalParent = $('#missionsFormDoneModal-parent');
        const missionsFormDoneModalErrorBox = missionsFormDoneModalParent.find('.errorBox');
        $('#missionsFormDoneModal').on('show.bs.modal', function (event) {
            missionsFormDoneModalErrorBox.addClass('d-none');
            let id = null;
            let status = null;
            let type = null;
            let valueItem = null;
            let full_label = null;
            let full_content = null;
            let form_field_json = null;
            let options = [];
            let errorArray = [];
            let errorSelected = null;

            let url = BASE_URL + '/' + Apply_ID + '/group/' + Group_ID + '/mission/' + Mission_ID + '/structure/' + Structure_id + '/form';
            ajaxSender(url, 'get', 'get', '', function (response) {
                var data = response.data;

                $.each(data, function (key, value) {
                    if (value.type === "done") {
                        $("#DoneCreatedAt").html(value.created_at)
                        $("#DoneUpdatedAt").html(value.updated_at)
                        //fetchData(value);
                        // console.log(value)
                        if (value.errors.length > 0) {
                            $.each(value.errors, function (key2, value2) {
                                errorArray.push(value2)
                            });
                        }

                        if (value.options.length > 0) {
                            $.each(value.options, function (key3, value3) {
                                options.push(value3)
                            });
                        }

                        if (value.error != null) {
                            errorSelected = value.error;
                        }

                        id = value.id;
                        status = value.status;
                        type = value.type;
                        valueItem = value.value;
                        full_label = value.full_label;
                        full_content = value.full_content;
                        form_field_json = value.form_field_json;

                    }
                });

                // console.log("errorArray");
                // console.log(errorArray);

                let alarm = missionsFormDoneModalParent.find('.alarm');
                let statusBox = missionsFormDoneModalParent.find('.status');
                let btnAccept = missionsFormDoneModalParent.find('.error-tab button.accept');
                let btnReject = missionsFormDoneModalParent.find('.error-tab button.reject');
                let pillBoxAccept = missionsFormDoneModalParent.find('div#' + btnAccept.attr('data-show-box'));
                let pillBoxReject = missionsFormDoneModalParent.find('div#' + btnReject.attr('data-show-box'));


                missionsFormDoneModalParent.find('.error-tab button').removeClass('show active');
                missionsFormDoneModalParent.find('#error-tabContent div').removeClass('show active');

                btnAccept.attr('data-form-id', id);
                missionsFormDoneModalParent.find('select.error-select').attr('data-form-id', id);
                missionsFormDoneModalParent.find('select.error-select').attr('selected', false);
                alarm.addClass('d-none');

                if (status == "accepted") {
                    btnAccept.addClass('show active');
                    pillBoxAccept.addClass('show active');
                    statusBox.html('<small class="badge bg-success me-2 ms-0">{{ __("accept") }}</small>');
                } else if (status == "notAccepted") {
                    alarm.removeClass('d-none');
                    btnReject.addClass('show active');
                    pillBoxReject.addClass('show active');
                    statusBox.html('<small class="badge bg-danger me-2 ms-0">{{ __("reject") }}</small>');
                } else if (status == "waiting") {
                    alarm.removeClass('d-none');
                    statusBox.html('<small class="badge bg-warning me-2 ms-0">{{ __("waiting") }}</small>');
                } else if (status == "notSend") {
                    statusBox.html('<small class="badge bg-secondary me-2 ms-0">{{ __("notsend") }}</small>');
                }


                // console.log(errorSelected)
                missionsFormDoneModalParent.find('select.error-select').html(generateError(errorArray, errorSelected));
                missionsFormDoneModalParent.find('.modal-title').html(MissionStructureName);
            });

            function generateError(list, selected) {
                let row = '<option hidden >{{ __("Please choose") }}</option>';
                $.each(list, function (key, value) {
                    row += '<option value="' + value.id + '" ' + ((selected && selected.id === value.id) ? "selected" : "") + '>' + value.full_label + '</option>';

                });
                return row;
            }
        });


        function missionsFormDoneSend(object) {
            let error_id = $(object).val();

            let form_id = $(object).attr('data-form-id');
            let status = $(object).attr('data-status');
            let url = BASE_URL + '/' + Apply_ID + '/group/' + Group_ID + '/mission/' + Mission_ID + '/structure/' + Structure_id + '/form/' + form_id;

            if (status === "accepted") error_id = 0;

            let parameter = 'status=' + status + '&error_id=' + error_id + '&form_id=' + form_id;
            ajaxSender(url, 'post', 'PATCH', parameter, function (response) {
                MissionGet(Mission_ID);
                $("#missionsFormDoneModal").modal('hide');
                flash('{{__("updated successfully")}}');
            });


        }
    </script>
@endpush