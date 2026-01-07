<div class="modal fade" id="createUserAlertModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" id="createUserAlertModal-content">
            <div class="modal-header">
                <div class="d-flex justify-content-between w-100">
                    <div>
                        <span class="fw-bold font-16 title">{{ __("Request from the operator") }}</span>
                    </div>
                </div>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="showUserAlertModal-body">
                <form action="/api/panel/v1/user-alerts"
                      data-method="PATCH"
                      method="POST"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="createUserAlertModal"
                      data-reload-function="true"
                      data-reload-function="500"
                      data-function-name="getUserAlerts"
                      data-flash="true">
                    @csrf
                    <input type="hidden" name="method" id="method" value="PATCH" required>
                    <input type="hidden" name="id" id="id" value="0" required>
                    <select hidden name="usersId" id="usersId"></select>

                    <div class="row">
                        <div class="col-md-4">
                            @component('components.form.input',[
                                'name' => 'fa_name',
                                'label' => 'Title',
                                'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.input',[
                                'name' => 'en_name',
                                'label' => 'Title (English)',
                                'class' =>'ltr text-left',
                                'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.input',[
                                'name' => 'en_slug',
                                'label' => 'Slug (English)',
                                'class' =>'ltr text-left',
                                'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <x-visa-list filter="{{ FALSE }}" multiple="{{ TRUE }}"/>
                        </div>
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" checked>
                                <label class="form-check-label" for="is_active">{{ __("is active alert?") }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col text-start action-plan-modal-msg">
                        </div>
                        <div class="col text-end">
                            <button type="button" onclick="UserAlertModalSave()"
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

@push('js')
    <script>
        $('#createUserAlertModal').on('hide.bs.modal', function (event) {

        });

        $('#createUserAlertModal').on('show.bs.modal', function (event) {
            reloadSelect2()
            $("#createUserAlertModal").find("form")[0].reset();
            let id = $(event.relatedTarget).data('id');
            $("#createUserAlertModal").find('select#visa_id').val([]).change();
            $("#createUserAlertModal").find('input#is_active').prop('checked',false);
            if (id == 0) {
                $("#createUserAlertModal").find('input[name="id"]').val(0);
                $("#createUserAlertModal").find('.title').html('{{ __("Create user alert") }}');
            } else {
                //edit
                $("#createUserAlertModal").find('.title').html('{{ __("Edit user alert") }}');
                UserAlertGetById(id);
            }
        });

        //save Action plan
        function UserAlertModalSave() {
            showLoading(true)
            let parent = $("#createUserAlertModal");
            let data = new FormData;
            let Url = '';
            if ($(parent).find('#id').val() != 0) {
                Url = '/api/panel/v1/user-alerts/' + $(parent).find('#id').val();
                data.append("_method", "PATCH");
            } else {
                Url = '/api/panel/v1/user-alerts';
                data.append("_method", "POST");
            }
            data.append('_token', '{{ csrf_token() }}');
            data.append("fa_name", $(parent).find('#fa_name').val());
            data.append("en_name", $(parent).find('#en_name').val());
            data.append("en_slug", $(parent).find('#en_slug').val());
            data.append("is_active", ($(parent).find('#is_active').is(':checked') ? 1 : 0));
            let visas = $(parent).find('#visa_id').val();
            if (visas.length > 0) {
                visas.map(item => (data.append("visas[]", item)))
            }

            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    if ($("#userAlertBody").length) {
                        getUserAlerts();
                    }
                    $('#createUserAlertModal').modal('hide');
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
        function UserAlertGetById(id = 0) {
            let parent = $("#createUserAlertModal");
            let url = '/api/panel/v1/user-alerts/' + id;
            ajaxSender(url, 'get', 'get', '', function (response) {
                let data = response.data;
                console.log(response)
                parent.find('input#fa_name').val(data.fa_name);
                parent.find('input#en_name').val(data.en_name);
                parent.find('input#en_slug').val(data.en_slug);
                parent.find('#id').val(data.id ?? '0');
                parent.find('input#is_active').prop('checked',data.is_active?true:false);
                checkVisaSelected(data.visas??[]);
            });

            function checkVisaSelected(data){
                if(data.length == 0) return true;
                let arr = [];
                $.each(data, function(key, value){
                    arr.push(value.id);
                })
                $("#createUserAlertModal").find('select#visa_id').val(arr).change()
            }
        }
    </script>
@endpush
