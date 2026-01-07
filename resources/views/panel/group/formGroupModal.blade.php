<div class="modal fade" id="formGroupModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Create new") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="group-form-modal-body">
                <form action="#"
                      class="formAjax2"
                      method="POST"
                      data-method="PATCH"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="formGroupModal"
                      data-table-reload="true">
                    <input type="hidden" name="id" id="id" value="0">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group" id="imageBox">
                            </div>
                            @include('components.form.error', ['name'=>'image'])
                        </div>

                        <div class="col-sm-6">
                            @component('components.form.input',[
                                'name' => 'structure_admin_count',
                                'label' => 'Structure admin count',
                                'attributes' => 'disabled'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.input',[
                                'name' => 'structure_clients_count',
                                'label' => 'Structure clients count',
                                'attributes' => 'disabled'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'name' => 'name',
                                'label' => 'Name',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.input',[
                              'name' => 'en_name',
                              'label' => 'English name',
                               'required' => 'required',
                          ])@endcomponent
                        </div>


                        <div class="col-md-12">
                            <x-visa-list multiple="{{ TRUE }}" id="visa_id_edit_group" isArraySelect="{{ TRUE }}"/>
                        </div>
                        <div class="col-md-12">
                            <button class="btn btn-success btn-block" type="button" onclick="uploadFormGroup();">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        let parentFormGroupModal = $('#group-form-modal-body');
        var formSubmitUrl = formSubmitMethod = "";
        $('#formGroupModal').on('hidden.bs.modal', function () {
            $(parentFormGroupModal).find("#imageBox").empty();
        });

        $('#formGroupModal').on('show.bs.modal', function (event) {
            let id = $(event.relatedTarget).data('id');
            //reset form
            $(parentFormGroupModal).find("form")[0].reset();
            $(parentFormGroupModal).find("select#visa_id_edit_group").val([]).change();

            //check is edit or create
            if (id == 0) {
                //create form
                formSubmitUrl = "{{ route('groups.store') }}";
                formSubmitMethod = "POST";
                $(parentFormGroupModal).find("#id").val('');
                $(parentFormGroupModal).find("form").attr('action', formSubmitUrl);
                $(parentFormGroupModal).find("form").attr('data-method', formSubmitMethod);
                $(parentFormGroupModal).find("form input[name='_method']").attr('value', formSubmitMethod);
                $(parentFormGroupModal).find("#structure_admin_count-form-group").addClass('d-none');
                $(parentFormGroupModal).find("#structure_clients_count-form-group").addClass('d-none');
                $(parentFormGroupModal).find("#imageBox").html('<input type="file" name="image" id="imageAvatarEdit" required data-max-file-size="1M">');
                $(parentFormGroupModal).find("#imageAvatarEdit").addClass('dropify');
                $(".dropify").dropify();
            } else {
                //edit form
                const fullPath = "{{ route('groups.info', 'id=:path') }}";
                const fullUrl = fullPath.replace(':path', id);
                ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                    const data = response.data;
                    const formUrl = "{{ route('groups.update',':path')  }}"
                    formSubmitUrl = formUrl.replace(':path', data.id);
                    formSubmitMethod = "PATCH";
                    $(parentFormGroupModal).find("form").attr('action', formSubmitUrl);
                    $(parentFormGroupModal).find("form").attr('data-method', formSubmitMethod);
                    $(parentFormGroupModal).find("form input[name='_method']").attr('value', formSubmitMethod);

                    $(parentFormGroupModal).find("#id").val(data.id);
                    $(parentFormGroupModal).find("#name").val(data.name);
                    $(parentFormGroupModal).find("#en_name").val(data.en_name);
                    $(parentFormGroupModal).find("#structure_admin_count").val(data.structure_admin_count);
                    $(parentFormGroupModal).find("#structure_clients_count").val(data.structure_clients_count);
                    let visa_ids = [];
                    $.each(data.visas, function (key, value) {
                        visa_ids[key] = value.id;
                    });
                    $(parentFormGroupModal).find("select#visa_id_edit_group").val(visa_ids).change();


                    $(parentFormGroupModal).find("#imageBox").html('<input type="file" name="image" id="imageAvatarEdit" data-max-file-size="1M">');
                    $(parentFormGroupModal).find("#imageAvatarEdit").addClass('dropify');
                    $(parentFormGroupModal).find("#imageAvatarEdit").attr("data-default-file", data.image_url);
                    $(".dropify").dropify();
                });
            }

        });

        function uploadFormGroup() {
            // var form = $("#group-form-modal-body");
            // console.log(form.serialize());
            // return;
            var fd = new FormData();
            var files = $('#' + 'imageAvatarEdit')[0].files;

            fd.append('image', files[0]);
            fd.append('_method', formSubmitMethod);
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('id', $(parentFormGroupModal).find('#id').val());
            fd.append('name', $(parentFormGroupModal).find('#name').val());
            fd.append('en_name', $(parentFormGroupModal).find('#en_name').val());
            var visaSelected = $(parentFormGroupModal).find('#visa_id_edit_group').val();
            $.each(visaSelected, function (key, value) {
                fd.append('visa_id[]', value);
            });
            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    flash('update successfully', 'success');
                    $("#datatableTable").DataTable().ajax.reload();
                    $("#formGroupModal").modal("hide");
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });

        }

    </script>
@endpush
