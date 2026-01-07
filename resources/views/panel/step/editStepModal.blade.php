<div class="modal fade" id="editStepModal" role="dialog" aria-modal="true">
    <div class="modal-dialog  modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="edit-step-info-modal-body">
                <form action="#"
                      method="POST"
                      class="formAjax2"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="editStepModal"
                      data-method="PATCH"
                      data-table-reload="true">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <input name="visa_id" type="hidden" id="visa_id" value="{{ request()->get('visa_id') }}">
                        <input name="position" type="hidden" id="position" value="">
                        <input name="id" type="hidden" id="id" value="">
                        <div class="col-sm-12">
                            <x-step-parent-list visaId="{{ request()->get('visa_id') }}" />
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.input',[
                                'name' => 'name',
                                'label' => 'Item Name',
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
        $('#editStepModal').on('show.bs.modal', function (event) {
            const parent = $("#edit-step-info-modal-body");
            const id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('steps.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                console.log(data);
                const formUrl = "{{ route('steps.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parent).find("form").attr('action', fullFormUrl);
                $(parent).find("#parent_id").val(data.parent_id).change();
                $(parent).find("#id").val(data.id);
                $(parent).find("#name").val(data.name);
                $(parent).find("#en_name").val(data.en_name);
                $(parent).find("#position").val(data.position);
            });
        });
    </script>
@endpush
