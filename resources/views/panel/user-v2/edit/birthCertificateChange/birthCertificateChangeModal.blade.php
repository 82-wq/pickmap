<div class="modal fade"
     id="birthCertificateChangeModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="birthCertificateChangeModalBody">
            <div class="modal-header ">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="post" id="birthCertificateChangeModalForm">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">{{ __("Changed item") }}</label>
                            <i class="text-danger">*</i>
                            <select class="form-control select2-multiple"
                                    onchange="selectUserChanged(this)"
                                    id="type" data-width="100%"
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
                            @component("components.form.input",[
                               'name' => 'previous',
                               'label' => 'Previous case',
                               'type'=>'text',
                               'id'=>'userChangePrevious',
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3 show_name">
                            @component("components.form.input",[
                              'name' => 'next',
                              'label' => 'Current case',
                              'type'=>'text',
                              'id'=>'userChangeNext',
                           ])@endcomponent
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

                    <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                        <div class="d-inline-block pb-1 pt-3">
                            <button type="button" onclick="SaveBirthCertificateChange()"
                                    class="btn btn-primary waves-effect waves-light text-nowrap">
                                <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
                                {{__('Save changes')}}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>

        let birthCertificateChangeModalParent = $('#birthCertificateChangeModal');
        let birthCertificateChangeID = 0;
        let loadingModal = 'loadingModal';
        let birthCertificateChangeModalFormMode = 'ADD';
        $('#birthCertificateChangeModal').on('shown.bs.modal', function (event) {
            let birthCertificateChangeID = $(event.relatedTarget).data('id');
            resetFormById('birthCertificateChangeModalForm');
            birthCertificateChangeModalParent.find("select").val('').change();
            if (birthCertificateChangeID != 0) {
                birthCertificateChangeModalFormMode = "UPDATE";
                FetchData(birthCertificateChangeID);
            } else {
                birthCertificateChangeModalParent.find("#id").val(0);
                birthCertificateChangeModalFormMode = "ADD";
            }

            function FetchData(id) {
                openLoading(true, loadingModal);
                let Url = '/api/panel/v1/user/' + UserId + '/user-changes';
                ajaxSender(Url, 'get', 'get', '', function (res) {
                    let item = res.data.filter(item => item.id == id)[0];
                    birthCertificateChangeModalParent.find('#id').val(item.id);
                    birthCertificateChangeModalParent.find('#type').val(item.type).change();

                    if (birthCertificateChangeModalParent.find('#type').val() === 'first_name' ||
                        birthCertificateChangeModalParent.find('#type').val() === 'last_name') {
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
                    birthCertificateChangeModalParent.find('#userChangeReason').val(item.description);
                    birthCertificateChangeModalParent.find('#userChangeChangeAt').val(item.change_at);
                    birthCertificateChangeModalParent.find('#userChangeChangeAt-alert-text').text(item.change_at_jalali);
                    openLoading(false, loadingModal);
                })
            }
        });
        function selectUserChanged(object) {
            if ($(object).val() === 'first_name' || $(object).val() === 'last_name') {
                $('.show_date').addClass('d-none');
                $('.show_name').removeClass('d-none');
            } else {
                $('.show_name').addClass('d-none');
                $('.show_date').removeClass('d-none');
            }
        }
        function SaveBirthCertificateChange() {
            let data = new FormData();
            let url = "";
            if (birthCertificateChangeModalFormMode === "ADD") {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/user-changes";
            } else if (birthCertificateChangeModalFormMode === "UPDATE") {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/user-changes/" + birthCertificateChangeModalParent.find('#id').val();
                data.append('_method', "PUT");
            }
            data.append('_token', '{{ csrf_token() }}');
            data.append('type', birthCertificateChangeModalParent.find('#type').val());

            if (birthCertificateChangeModalParent.find('#type').val() === 'first_name' ||
                birthCertificateChangeModalParent.find('#type').val() === 'last_name') {
                data.append('old', birthCertificateChangeModalParent.find('#userChangePrevious').val());
                data.append('new', birthCertificateChangeModalParent.find('#userChangeNext').val());
            } else {
                data.append('old', birthCertificateChangeModalParent.find('#userChangeOldDate').val());
                data.append('new', birthCertificateChangeModalParent.find('#userChangeNewDate').val());
            }
            data.append('change_at', birthCertificateChangeModalParent.find('#userChangeChangeAt').val());
            data.append('description', birthCertificateChangeModalParent.find('#userChangeReason').val());

            openLoading(true,loadingModal)
            $.ajax({
                url: url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    birthCertificateChangeModalParent.modal('hide');
                    GetBirthCertificateChangeData();
                    openLoading(false,loadingModal)
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false,loadingModal)
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
