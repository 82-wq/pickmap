{{--<div class="modal fade" id="editGroupModal" role="dialog" aria-hidden="true">--}}
{{--    <div class="modal-dialog modal-dialog-centered" role="document">--}}
{{--        <div class="modal-content">--}}
{{--            <div class="modal-header">--}}
{{--                <span>{{ __("Create new") }}</span>--}}
{{--                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>--}}
{{--            </div>--}}
{{--            <div class="modal-body" id="group-edit-modal-body">--}}
{{--                <form action="#"--}}
{{--                      class="formAjax"--}}
{{--                      method="POST"--}}
{{--                      data-method="PATCH"--}}
{{--                      data-flash="true"--}}
{{--                      data-close-modal-after="true"--}}
{{--                      data-modal-id="editGroupModal"--}}
{{--                      data-table-reload="true">--}}
{{--                    <input type="hidden" name="id" id="id" value="0">--}}
{{--                    @csrf--}}
{{--                    @method('PATCH')--}}
{{--                    <div class="row">--}}
{{--                        <div  class="col-sm-6">--}}
{{--                            @component('components.form.input',[--}}
{{--                                'name' => 'structure_admin_count',--}}
{{--                                'label' => 'Structure admin count',--}}
{{--                                'attributes' => 'disabled'--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div  class="col-sm-6">--}}
{{--                            @component('components.form.input',[--}}
{{--                                'name' => 'structure_clients_count',--}}
{{--                                'label' => 'Structure clients count',--}}
{{--                                'attributes' => 'disabled'--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-md-12">--}}
{{--                            @component('components.form.input',[--}}
{{--                                'name' => 'name',--}}
{{--                                'label' => 'Name',--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-md-12">--}}
{{--                            @component('components.form.input',[--}}
{{--                              'name' => 'en_name',--}}
{{--                              'label' => 'English name',--}}
{{--                               'required' => 'required',--}}
{{--                          ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-md-12">--}}
{{--                            <x-visa-list multiple="{{ TRUE }}"  id="visa_id_edit_group"  isArraySelect="{{ TRUE }}"/>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-12">--}}
{{--                            <button class="btn btn-success btn-block">{{ __("Save and update") }}</button>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </form>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}


{{--@push('js')--}}
{{--    <script>--}}
{{--        let parentEditGroupModal = $('#group-edit-modal-body');--}}
{{--        $('#editGroupModal').on('show.bs.modal', function (event) {--}}
{{--            let id = $(event.relatedTarget).data('id');--}}
{{--            const fullPath = "{{ route('groups.info', 'id=:path') }}";--}}
{{--            const fullUrl = fullPath.replace(':path', id);--}}
{{--            ajaxSender(fullUrl, 'get', 'get', '', function (response) {--}}
{{--                const data = response.data;--}}
{{--                const formUrl = "{{ route('groups.update',':path')  }}";--}}
{{--                const fullFormUrl = formUrl.replace(':path', data.id);--}}
{{--                $(parentEditGroupModal).find("form").attr('action', fullFormUrl);--}}
{{--                $(parentEditGroupModal).find("#id").val(data.id);--}}
{{--                $(parentEditGroupModal).find("#name").val(data.name);--}}
{{--                $(parentEditGroupModal).find("#en_name").val(data.en_name);--}}
{{--                $(parentEditGroupModal).find("#structure_admin_count").val(data.structure_admin_count);--}}
{{--                $(parentEditGroupModal).find("#structure_clients_count").val(data.structure_clients_count);--}}
{{--                let visa_ids = [];--}}
{{--                $.each(data.visas, function (key, value){--}}
{{--                    visa_ids[key] = value.id;--}}
{{--                });--}}
{{--                $(parentEditGroupModal).find("select#visa_id_edit_group").val(visa_ids).change();--}}
{{--            });--}}
{{--        });--}}

{{--    </script>--}}
{{--@endpush--}}
