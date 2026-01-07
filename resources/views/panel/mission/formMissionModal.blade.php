<div class="modal fade" id="formMissionModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Create/Edit Mission") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="missions-form-edit-modal-body">
                <form action="#"
                      class="formAjax"
                      method="POST"
                      data-method="PATCH"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="formMissionModal"
                      data-reload-function="true"
                      data-function-name="getMissionList"
                      data-function-run-delay="0"
                      data-table-reload="true">
                    <input type="hidden" name="id" id="id" value="0">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-sm-6">
                            @component('components.form.input',[
                                'name' => 'structure_admin_count',
                                'label' => 'Structure admin count',
                                'class' => 'disabled',
                                'attributes' => 'disabled'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.input',[
                                'name' => 'structure_clients_count',
                                'label' => 'Structure clients count',
                                'class' => 'disabled',
                                'attributes' => 'disabled',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                              'name' => 'en_name',
                              'label' => 'English name',
                              'required' => 'required',
                              'attributes' => 'ltr',
                              'class' => 'ltr text-left',
                              'rows' => '5'
                           ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                'name' => 'name',
                                'label' => 'Name',
                                'required' => 'required',
                                'attributes' => 'rtl',
                                'class' => 'rtl text-right',
                                 'rows' => '5'
                            ])@endcomponent
                        </div>


                        <div class="col-sm-12 mb-3">
                            <label for="is_head">
                                <input type="checkbox"
                                       name="is_head"
                                       id="is_head"
                                       onclick='if($(this).prop("checked")!=true){$(this).val("0");$(this).removeAttr("checked");}else{$(this).val("1");$(this).attr("checked", "checked");}'
                                       value="{{ TRUE }}"
                                       class="text-right"/>
                                {{ __("Is head?") }}
                            </label>
                        </div>

                        <div class="col-md-12">
                            <button class="btn btn-success btn-block">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        let parentEditMissionsModal = $('#missions-form-edit-modal-body');
        $('#formMissionModal').on('show.bs.modal', function (event) {
            let id = $(event.relatedTarget).data('id');
            let enName = $(event.relatedTarget).data('en-name');
            $(parentEditMissionsModal).find("form")[0].reset();
            if (id == 0) {
                $(parentEditMissionsModal).find("#id").val('');
                $(parentEditMissionsModal).find("form").attr('action', "{{ route('missions.store') }}");
                $(parentEditMissionsModal).find("form").attr('data-method', "POST");
                $(parentEditMissionsModal).find("form input[name='_method']").attr('value', "POST");
                $(parentEditMissionsModal).find("#structure_admin_count-form-group").addClass('d-none');
                $(parentEditMissionsModal).find("#structure_clients_count-form-group").addClass('d-none');
                $(parentEditMissionsModal).find("#en_name").val(enName);
            } else {
                const fullPath = "{{ route('missions.info', 'id=:path') }}";
                const fullUrl = fullPath.replace(':path', id);
                ajaxSender(fullUrl, 'get', 'get', '', function (response) {

                    const data = response.data;
                    const formUrl = "{{ route('missions.update',':path')  }}";
                    const fullFormUrl = formUrl.replace(':path', data.id);
                    $(parentEditMissionsModal).find("form").attr('action', fullFormUrl);
                    $(parentEditMissionsModal).find("form").attr('data-method', "PATCH");
                    $(parentEditMissionsModal).find("form input[name='_method']").attr('value', "PATCH");

                    $(parentEditMissionsModal).find("#structure_admin_count-form-group").removeClass('d-none');
                    $(parentEditMissionsModal).find("#structure_clients_count-form-group").removeClass('d-none');


                    $(parentEditMissionsModal).find("#structure_admin_count").val(data.structure_admin_count);
                    $(parentEditMissionsModal).find("#structure_clients_count").val(data.structure_clients_count);

                    $(parentEditMissionsModal).find("#id").val(data.id);
                    $(parentEditMissionsModal).find("#name").val(data.name);
                    $(parentEditMissionsModal).find("#en_name").val(data.en_name);
                    if (data.is_head === 1) {
                        $(parentEditMissionsModal).find("#is_head").val(1);
                        $(parentEditMissionsModal).find("#is_head").attr('checked', 'checked');
                    } else {
                        $(parentEditMissionsModal).find("#is_head").val(0);
                        $(parentEditMissionsModal).find("#is_head").removeAttr('checked');
                    }

                    console.log(data.is_head);
                });
            }
        });
    </script>

@endpush
