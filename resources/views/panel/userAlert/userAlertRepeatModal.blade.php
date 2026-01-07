<div class="modal fade" id="userAlertRepeatModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" id="userAlertRepeatModal-content">
            <div class="modal-header">
                <div class="d-flex justify-content-between w-100">
                    <div>
                        <span class="fw-bold font-16 title">{{ __("Request from the operator") }}</span>
                    </div>
                </div>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="showUserAlertRepeatModal-body">
                <div class="list-repeat"></div>
                <hr>
                <div class="row " id="UserAlertRepeatFormSection">
                    <form action="#" method="POST">
                            @csrf
                            <input type="hidden" name="user_alert_id" id="user_alert_id" value="0">
                            <input type="hidden" name="id" id="id" value="0">
                            <div class="row">
                                <div class="col-md-6">
                                    @component('components.form.input',[
                                        'name' => 'title',
                                        'label' => 'The title of the sent message',
                                        'required' => true,
                                    ])@endcomponent
                                </div>
                                <div class="col-md-6">
                                    @component('components.form.input',[
                                        'name' => 'en_title',
                                        'label' => 'The title of the sent message (English)',
                                        'class' => 'text-left ltr',
                                        'required' => true,
                                    ])@endcomponent
                                </div>
                                <div class="col-md-6">
                                    @component('components.form.textarea',[
                                        'name' => 'text',
                                        'label' => 'The text of the sent message',
                                        'required' => true,
                                        'rows' => '7'
                                    ])@endcomponent
                                </div>
                                <div class="col-md-6">
                                    @component('components.form.textarea',[
                                        'name' => 'en_text',
                                        'label' => 'The text of the sent message (English)',
                                        'class' => 'text-left ltr',
                                        'required' => true,
                                        'rows' => '7'
                                    ])@endcomponent
                                </div>
                                <div class="col-md-4">
                                    @component('components.form.input',[
                                        'name' => 'number',
                                        'type' => 'number',
                                        'label' => 'Number',
                                        'value' => '0',
                                        'required' => true,
                                    ])@endcomponent
                                </div>
                                <div class="col-md-4">
                                    @component('components.form.select',[
                                        'name' => 'date_type',
                                        'items' => ['day','week','month','year'],
                                        'label' => 'Date type',
                                    ])@endcomponent
                                </div>
                                <div class="col-md-4">
                                    @component('components.form.select',[
                                        'name' => 'action_type',
                                        'items' => ['before','after'],
                                        'label' => 'Action type',
                                    ])@endcomponent
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col text-start action-plan-modal-msg"></div>
                                <div class="col text-end">
                                    <button type="button" onclick="UserAlertRepeatModalSave()"
                                            class="btn btn-primary waves-effect btn-block">
                                        {{ __("Save changes") }}
                                    </button>
                                </div>
                            </div>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        $('#userAlertRepeatModal').on('hide.bs.modal', function (event) {
            if ($("#userAlertBody").length) {
                getUserAlerts();
            }
        });

        $('#userAlertRepeatModal').on('show.bs.modal', function (event) {
            reloadSelect2()
            $("#userAlertRepeatModal").find("form")[0].reset();
            let id = $(event.relatedTarget).data('id');
            $("#userAlertRepeatModal").find('.title').html('{{ __("user alert repeat") }}');
            $("#UserAlertRepeatFormSection").find('#id').val(0);
            $("#UserAlertRepeatFormSection").find('#user_alert_id').val(id);
            UserAlertRepeatGetById(id);
        });

        function editUserAlertRepeat(object) {}

        //save Action plan
        function UserAlertRepeatModalSave() {
            showLoading(true)
            let parent = $("#UserAlertRepeatFormSection");
            let data = new FormData;
            let Url = '';
            let id = $(parent).find('#id').val();
            if (id != 0) {
                Url = '/api/panel/v1/repeat-user-alert/' + id;
                data.append("_method", "PATCH");
            } else {
                Url = '/api/panel/v1/repeat-user-alert';
                data.append("_method", "POST");
                data.append("user_alert_id", $(parent).find('#user_alert_id').val());
            }
            data.append('_token', '{{ csrf_token() }}');
            data.append("title", $(parent).find('#title').val());
            data.append("en_title", $(parent).find('#en_title').val());
            data.append("text", $(parent).find('#text').val());
            data.append("en_text", $(parent).find('#en_text').val());
            data.append("number", $(parent).find('#number').val());
            data.append("date_type", $(parent).find('#date_type').val());
            data.append("action_type", $(parent).find('#action_type').val());

            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    reloadSelect2()
                    $("#userAlertRepeatModal").find("form")[0].reset();
                    $(parent).find('#id').val(0);
                    UserAlertRepeatGetById($(parent).find('#user_alert_id').val());
                    showLoading(false)
                    flash(response.message, 'success');
                },
                error: function (data) {
                    showLoading(false)
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }


        //get data by id - if id == 0 => create
        function UserAlertRepeatGetById(id = 0) {
            let parent = $("#userAlertRepeatModal");
            let url = '/api/panel/v1/user-alerts/' + id;
            parent.find('.list-repeat').html(loadingHtml())
            ajaxSender(url, 'get', 'get', '', function (response) {
                let data = response.data;
                parent.find('.list-repeat').html(generateRepeat(data.repeat ?? []))
            });

            function generateRepeat(data) {
                if (data.length == 0) return emptyList('{{ __("List is empty") }}');
                let row = '';
                $.each(data, function (key, value) {
                    row += `<div class="row ribbon-box mx-2 mb-2 border border-light rounded-3 px-2 pt-3 pb-1 transition_50 hovering-zoom-2">
                        <div class="col-8">
                            <p class="title mb-1 fw-bold">
                                ${value.title}
                                <span class="d-block ">${value.en_title}</span>
                            </p>

                        </div>
                        <div class="col text-end ">
                            <div class="badge bg-light text-secondary px-2 font-13 hovering-zoom-3 transition_50">
                                <i class="mdi mdi-sort-bool-ascending"></i>
                                <span class="action_type">${value.action_type}</span>
                            </div>
                            <div class="badge bg-light text-secondary px-2 font-13 hovering-zoom-3 transition_50">
                                <i class="mdi mdi-calendar-today"></i>
                                <span class="date_type">${value.date_type}</span>
                            </div>
                            <div class="badge bg-light text-secondary px-2 font-13 hovering-zoom-3 transition_50">
                                <i class="mdi mdi-counter"></i>
                                <span class="number">${value.number}</span>
                            </div>
                        </div>
                        <div class="col-12 justify-content-between d-flex mt-2 ">
                            <p class="text mb-0">
                                ${value.text}
                                <span class="d-block">${value.en_text}</span>
                            </p>


                            <div>
                                <button class="btn btn-soft-info px-2 btn-xs"
                                data-user-alert-id="${value.user_alert_id}"
                                    data-id="${value.id}"
                                    data-number="${value.number}"
                                    data-action-type="${value.action_type}"
                                    data-date-type="${value.date_type}"
                                    data-title-fa="${value.title}"
                                    data-text-fa="${value.text}"
                                    data-title-en="${value.en_title}"
                                    data-text-en="${value.en_text}"
                                    onclick="editUserAlertRepeat(this);">
                                     {{ __("Edit") }}
                                </button>
                                <button class="btn btn-soft-danger px-2 btn-xs"
                                     data-id="${value.id}"
                                     data-user-alert-id="${value.user_alert_id}"
                                     onclick="deleteUserAlertRepeat(this);">
                                     {{ __("Delete") }}
                                </button>
                            </div>
                        </div>
                    </div>`;
                });
                return row;
            }
        }

        function editUserAlertRepeat(object) {
            let parent = $("#UserAlertRepeatFormSection");
            parent.find('input#id').val($(object).attr('data-id'));
            parent.find('input#user_alert_id').val($(object).attr('data-user-alert-id'));
            parent.find('input#title').val($(object).attr('data-title-fa'));
            parent.find('input#en_title').val($(object).attr('data-title-en'));
            parent.find('textarea#text').val($(object).attr('data-text-fa'));
            parent.find('textarea#en_text').val($(object).attr('data-text-en'));
            parent.find('input#number').val($(object).attr('data-number'));
            parent.find('select#date_type').val($(object).attr('data-date-type')).change();
            parent.find('select#action_type').val($(object).attr('data-action-type')).change();
        }

        function deleteUserAlertRepeat(object){
            let id = $(object).attr('data-id');
            let userAlertId = $(object).attr('data-user-alert-id');
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        text: '{{__("Delete")}}',
                        btnClass: 'btn-danger', action: function () {
                            let url = '/api/panel/v1/repeat-user-alert/' + id;
                            let data = new FormData;
                            data.append('_token', '{{ csrf_token() }}');
                            data.append("_method", "DELETE");
                            data.append("id", id);
                            $.ajax({
                                url: url,
                                type: 'post',
                                data: data,
                                contentType: false,
                                processData: false,
                                success: function (response) {
                                    UserAlertRepeatGetById(userAlertId)
                                    showLoading(false);
                                    flash(response.message, 'success');
                                },
                                error: function (data) {
                                    showLoading(false);
                                    $.each(data.responseJSON.errors, function (key, value) {
                                        flash(value[0], 'error');
                                    });
                                },
                            });
                        }
                    }, cancel:{
                        text: '{{__("Cancel")}}',
                    },
                }
            });
        }
    </script>
@endpush
