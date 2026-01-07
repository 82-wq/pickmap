<div class="modal fade" id="createNoteModal" role="dialog" aria-labelledby="createNoteModal"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>{{ __("Create new note") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('notes.store')}}"
                      class="formAjax"
                      method="POST"
                      data-method="POST"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="createNoteModal"
                      data-table-id="datatableTable"
                      data-table-reload="true">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id') }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id') }}">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id') }}">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-sm-12">
                            @component('components.form.input',[
                                'object'=> NULL,
                                'name' => 'title',
                                'label' => 'Title',
                                'attributes' => 'rows=8 '
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.textarea',[
                                'object'=> NULL,
                                'name' => 'text',
                                'label' => 'Text Content',
                                'required' => 'required',
                                'attributes' => 'rows=8 '
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button class="btn btn-success btn-block ajaxLoader" >{{ __("Save") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        // note on date set null
        $(document).ready(function () {
            $('#createNoteModal').on('shown.bs.modal', function () {
                $("input[name='title']").val('')
                $("textarea[name='text']").val('')
            })
        })
    </script>
@endpush
