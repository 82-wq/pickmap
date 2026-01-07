<div class="dropdown">
    <button onclick="openUserChangeList()" type="button"
            class="btn btn-sm btn-light border border-2 rounded-3 waves-effect d-flex align-items-center gap-1 d-none"
            id="dropdownuserChange" data-bs-toggle="dropdown" aria-haspopup="true"
            aria-expanded="false">
        <i class="fa fa-id-card" style="font-size: 18px"></i>
        {{__('User change')}}
        <span id="user-change-badg"></span>
    </button>
    <div class="dropdown-menu dropdown-menu-lg pb-1 px-3 py-2" id="auFamilyPrimaryModal"
         style="width:300px" aria-labelledby="dropdownuserChange"
         onClick="event.stopPropagation()">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h5 class="fw-semibold">{{__('Birth certificate changes')}}</h5>
            <button onclick="openUserChangeModal()" type="button"
                    class="btn btn-sm btn-soft-primary waves-effect waves-light"
                    data-bs-toggle="modal" data-bs-target="#scrollable-user-change-modal">
                <i class="fe-plus mt-1"></i>
            </button>
        </div>
        <div id="userCountryContainer"></div>
    </div>
</div>

<div class="modal fade " id="scrollable-user-change-modal" role="dialog"
     aria-labelledby="scrollableModalTitle" aria-hidden="true">
    <form id="formUserChange">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content  p-2" onClick="event.stopPropagation()">
                <div class="modal-header">
                    <h4 class="modal-title" id="scrollableModalTitle">{{__('Adding changes to the user ID')}}</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">{{ __("Changed item") }}</label>
                            <i class="text-danger">*</i>
                            <select class="form-control select2-multiple" onchange="selectUserChanged(this)"
                                    id="userChangeItemChanged" data-width="100%"
                                    data-placeholder="{{__("Choose item")}}">
                                <option value="">{{__("Choose item")}}</option>
                                <option value="first_name">{{__('First name')}}</option>
                                <option value="last_name">{{__("Last name")}}</option>
                                <option value="birth_date">{{__("Birth of date")}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-sm-6 col-lg-4 mb-3 show_name">
                            <label class="fw-normal" for="previous">{{__("Previous case")}}</label>
                            <input type="text" class="form-control" id="userChangePrevious" name="previous">
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3 show_name">
                            <label class="fw-normal" for="family">{{__("Current case")}}</label>
                            <input type="text" class="form-control" id="userChangeNext" name="next">
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3 d-none show_date">
                            @component("components.form.input",[
                               'name' => 'old',
                               'label' => 'Previous case',
                               'type'=>'text',
                               'class' => 'text-left ltr',
                               'attributes' => 'data-provide=datepicker dir=ltr',
                               'id'=>'userChangeOldDate',
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3 d-none show_date">
                            @component("components.form.input",[
                               'name' => 'new',
                               'label' => 'Current case',
                               'type'=>'text',
                               'class' => 'text-left ltr',
                               'attributes' => 'data-provide=datepicker dir=ltr',
                               'id'=>'userChangeNewDate',
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            @component("components.form.input",[
                               'name' => 'birth_date',
                               'label' => 'Date of change',
                               'type'=>'text',
                               'class' => 'text-left ltr',
                               'attributes' => 'data-provide=datepicker dir=ltr',
                               'id'=>'userChangeChangeAt',
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="fw-normal" for="reason">{{__("The reason for the change")}}</label>
                        <input type="text" class="form-control" id="userChangeReason" name="userChangeReason">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" onclick="saveUserChange()"
                            class="btn btn-primary">{{__('Save changes')}}</button>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="userChangeDeleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
            </div>
            <div class="modal-body">
                {{__("Are you sure?")}}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-dark" onclick="$('#userChangeDeleteModal').modal('hide')"
                        data-dismiss="modal">{{__("Close")}}
                </button>
                <button type="button" class="btn btn-danger" onclick="deleteUserChange()">{{__("Yes")}}</button>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>

        let userChangeMode = "";
        let userChangeID = 0;

        function openUserChangeModal() {
            userChangeMode = "add";
            $('#scrollableModalTitle').html('{{__('Adding changes to the user ID')}}');
            $('form#formUserChange')[0].reset();
            $('form#formUserChange').find('.alert-text-input').text('');
            $('#userChangeItemChanged').val("").change();
            $('#userChangeItemChanged').trigger('change');
        }

        function selectUserChanged(object) {
            if ($(object).val() === 'first_name' || $(object).val() === 'last_name') {
                $('.show_date').addClass('d-none');
                $('.show_name').removeClass('d-none');
            } else {
                $('.show_name').addClass('d-none');
                $('.show_date').removeClass('d-none');
            }
        }

        function saveUserChange() {
            loading(1);
            let data = new FormData();
            let url = "";
            if (userChangeMode === "add") {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/user-changes";
                data.append('_token', '{{ csrf_token() }}');
            } else if (userChangeMode === "update") {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/user-changes/" + userChangeID;
                data.append('_method', "PUT");
                data.append('_token', '{{ csrf_token() }}');
            }
            data.append('type', $('#userChangeItemChanged').val());
            if ($('#userChangeItemChanged').val() === 'first_name' || $('#userChangeItemChanged').val() === 'last_name') {
                data.append('old', $('#userChangePrevious').val());
                data.append('new', $('#userChangeNext').val());
            } else {
                data.append('old', $('#userChangeOldDate').val());
                data.append('new', $('#userChangeNewDate').val());
            }
            data.append('change_at', $('#userChangeChangeAt').val());
            data.append('description', $('#userChangeReason').val());

            $.ajax({
                url: url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    $('form#formUserChange')[0].reset();
                    $('#userChangeItemChanged').val("").change();
                    $('#userChangeItemChanged').trigger('change');
                    $('#scrollable-user-change-modal').modal('hide');
                    openUserChangeList();
                    getIdentityInformationData();
                    loading(-1);
                    flash(response.message, 'success');
                    if($('#more-information').find('further-information')){
                        FurtherInformationBirthCertificateChange()
                    }
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function openUserChangeList() {
            loading(1);
            let element = "";
            let Url = '/api/panel/v1/user/' + UserId + '/user-changes';
            ajaxSender(Url, 'get', 'get', '', function (res) {
                let userChangeData = res.data;
                if (userChangeData.length) {
                    userChangeData.forEach((item) => {
                        element += `<div
                                    class="d-flex align-items-center justify-content-between bg-light rounded-3 px-3 py-2 mb-2">
                                    <div>
                                        <h5 class="fw-semibold mb-1 mt-0">
                                            ${
                                                 item.type === 'first_name' ? '{{__('First name')}}'
                                                  : item.type === 'last_name' ? '{{__('Last name')}}'
                                                   : item.type === 'birth_date' ? '{{__('Birth of date')}}'
                                                     : ""
                                            }
                                        </h5>
                                        <div class="d-flex justify-items-center">
                                            <h6 class="my-0">${item.old}</h6>
                                            <i class="mdi mdi-arrow-left"></i>
                                            <h6 class="my-0">${item.new}</h6>
                                        </div>
                                    </div>
                                    <div class="dropdown dropstart">
                                        <i class="fe-more-vertical" type="button" id="dropdownMenuButton"
                                       data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
                                        <div class="dropdown-menu" aria-hidden="true" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" data-bs-dismiss="dropdown" href="#" onclick="editUserChange(${item.id})">{{__('Edit')}}</a>
                                            <a class="dropdown-item" data-bs-dismiss="dropdown" href="#" onclick="openDeleteUserChangeModal(${item.id})">{{__('Delete')}}</a>
                                        </div>
                                    </div>
                                </div>`
                    })
                    $('#userCountryContainer').html(element);
                    loading(-1);
                } else {
                    let defaultEle = `
                        <h5 class="p-2 w-100 text-center text-muted">
                            {{__('Nothing found')}}
                    </h5>`
                    $('#userCountryContainer').html(defaultEle);
                    loading(-1);
                }
            })

        }

        function editUserChange(id) {
            loading(1);
            userChangeID = id;
            userChangeMode = "update";
            $('#scrollable-user-change-modal').modal('show');
            $('#scrollableModalTitle').html('{{__('Edit changes to the user ID')}}');
            let Url = '/api/panel/v1/user/' + UserId + '/user-changes';
            ajaxSender(Url, 'get', 'get', '', function (res) {
                let userChangeData = res.data;
                userChangeData.forEach((item) => {
                    if (item.id == id) {
                        item.type && $('#userChangeItemChanged').val(item.type).change();
                        $('#userChangeItemChanged').trigger('change');
                        if ($('#userChangeItemChanged').val() === 'first_name' || $('#userChangeItemChanged').val() === 'last_name') {
                            item.old && $('#userChangePrevious').val(item.old);
                            item.new && $('#userChangeNext').val(item.new);
                            $('#userChangeOldDate').val("");
                            $('#userChangeNewDate').val("");
                        } else {
                            item.old && $('#userChangeOldDate').val(item.old);
                            item.new && $('#userChangeNewDate').val(item.new);
                            item.old && $('#userChangePrevious').val("");
                            item.new && $('#userChangeNext').val("");
                        }
                        item.description && $('#userChangeReason').val(item.description);
                        item.change_at && $('#userChangeChangeAt').val(item.change_at);
                        item.change_at_jalali && $('#userChangeChangeAt-alert-text').text(item.change_at_jalali);
                    }
                })
            loading(-1);
            })
        }

        function deleteUserChange() {
            loading(1);
            let url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/user-changes/" + userChangeID;
            let data = new FormData;
            data.append('_token', '{{ csrf_token() }}');
            data.append('_method', "DELETE");
            $.ajax({
                url: url,
                type: 'delete',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    $('#auFamilymyModal').modal('hide');
                    $('#userChangeDeleteModal').modal('hide');
                    openUserChangeList();
                    getIdentityInformationData();
                    loading(-1);
                    flash(response.message, 'success');
                    if($('#more-information').find('further-information')){
                        FurtherInformationBirthCertificateChange()
                    }
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        $('#scrollable-modal').modal('hide');
                        $('#userChangeDeleteModal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function openDeleteUserChangeModal(id){
            userChangeID = id;
            $('#userChangeDeleteModal').modal('show');
        }

    </script>
@endpush

