<div class="modal fade" id="editItemModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Create new") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="create-item-info-modal-body">
                <form action="{{ route('items.store') }}"
                      method="POST"
                      class="formAjax2"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="editItemModal"
                      data-method="PATCH"
                      data-table-reload="true">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <input name="visa_id" type="hidden" id="visa_id" value="{{ request()->get('visa_id') }}">
                        <input name="position" type="hidden" id="position" value="0">
                        <input name="itemable_type" type="hidden" value="App\Models\Visa">
                        <input name="itemable_id" type="hidden" value="{{ request()->get('visa_id') }}">
                        <input name="for" type="hidden" id="for" value="{{ request()->get('for') }}">
{{--                        <div class="col-sm-8">--}}
{{--                            <x-item-parent-list visaId="{{ request()->get('visa_id') }}" for="{{ request()->get('for') }}" required/>--}}
{{--                        </div>--}}
                        <div class="col-sm-4">
                            @component('components.form.select',[
                                'name' => 'type',
                                'id' => 'typeEditItemModal',
                                'items' => \App\Constants\ItemConstant::TYPES,
                                'label' => 'Type',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component('components.form.input',[
                                'name' => 'name',
                                'label' => 'Item Name',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component('components.form.input',[
                                'name' => 'en_name',
                                'label' => 'English name',
                                'required' => 'required',
                                 'attributes' => 'dir=ltr',
                                'class' => 'text-left'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.textarea',[
                                'name' => 'description',
                                'label' => 'Description',
                                'attributes' => 'rows=6 '
                            ])@endcomponent
                        </div>
                        <hr>
                        <div class="col-sm-12">
                            <button class="btn btn-success waves-effect width-md waves-light" type="submit">
                                {{ __("Save And Update") }}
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
        $('#editItemModal').on('show.bs.modal', function (event) {
            const parentEditItemModal = $("#create-item-info-modal-body");
            const id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('items.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response;
                const formUrl = "{{ route('items.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parentEditItemModal).find("form").attr('action', fullFormUrl);
                $(parentEditItemModal).find("#parent_id").val(data.parent_id).change();
                $(parentEditItemModal).find("#typeEditItemModal").val(data.type).change();
                $(parentEditItemModal).find("#name").val(data.name);
                $(parentEditItemModal).find("#en_name").val(data.en_name);
                $(parentEditItemModal).find("#description").val(data.description);
                $(parentEditItemModal).find("#for").val(data.for);
            });
        });
    </script>
@endpush
