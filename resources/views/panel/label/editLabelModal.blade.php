<div class="modal fade" id="editLabelModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="edit-label-info-modal-body">
                <form action="#"
                      method="POST"
                      class="formAjax2"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="editLabelModal"
                      data-method="PATCH"
                      data-table-reload="true">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <input name="visa_id" type="hidden" id="visa_id" value="{{ request()->get('visa_id') }}">
                        <input name="position" type="hidden" id="position" value="">
                        <input name="id" type="hidden" id="id" value="">
                        <x-label-parent-list :visaId="request()->get('visa_id')" name="parent_id" />

                        <div class="col-sm-12">
                            @component('components.form.input',[
                                'name' => 'name',
                                'label' => 'Label',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.input',[
                                'name' => 'en_name',
                                'label' => 'English name',
                                'required' => 'required',
                                 'attributes' => 'dir=ltr',
                                'class' => 'text-left'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.input',[
                                'name' => 'bg_color',
                                'type' => 'color',
                                'label' => 'Color',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.input',[
                                'name' => 'text_color',
                                'type' => 'color',
                                'label' => 'Text Color',
                                'required' => 'required'
                            ])@endcomponent
                        </div>

                        <div class="col-sm-4">
                            @component('components.form.input',[
                                'name' => 'min_step_duration',
                                'type' => 'number',
                                'label' => 'Min step duration',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component('components.form.input',[
                                'name' => 'step_duration',
                                'type' => 'number',
                                'label' => 'Max step duration',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component('components.form.select',[
                                'items' => [0=>__("Dont show"),1=>__("Show it")],
                                'itemsKeyValue' => true,
                                'name' => 'show_for_client',
                                'label' => 'Show for client',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button class="btn btn-success waves-effect width-md waves-light">{{ __("Save And Update") }}</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('#editLabelModal').on('show.bs.modal', function (event) {
            const parent = $("#edit-label-info-modal-body");
            const id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('labels.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                const formUrl = "{{ route('labels.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parent).find("form").attr('action', fullFormUrl);
                $(parent).find("#name").val(data.name);
                $(parent).find("#en_name").val(data.en_name);
                $(parent).find("#id").val(data.id);
                $(parent).find("#bg_color").val(data.bg_color);
                $(parent).find("#text_color").val(data.text_color);
                $(parent).find("#position").val(data.position);
                $(parent).find("#min_step_duration").val(data.min_step_duration);
                $(parent).find("#step_duration").val(data.step_duration);
                $(parent).find("#parent_id").val(data.parent_id).change();
                $(parent).find("#show_for_client").val(data.show_for_client).change();
            });
        });
    </script>
@endpush
