<div class="modal fade" id="noteShowModal" role="dialog" aria-labelledby="noteShowModal" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content" id="modal_body">
			<div class="modal-header">
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body" id="note-info-modal-body">
                <form action="#" class="formAjax"
                      data-method="PATCH"
                      method="POST"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="noteShowModal"
                      data-table-id="datatableTable"
                      data-table-reload="true">
                    <input name="visa_id" type="hidden" id="visa_id" value="{{ request()->get('visa_id')  }}">
                    <input name="user_id" type="hidden" id="user_id" value="{{ request()->get('user_id')  }}">
                    <input name="apply_id" type="hidden" id="apply_id" value="{{ request()->get('apply_id')  }}">
                    <input name="id" id="note_id" type="hidden" value="">
                    @csrf
                    @method('PATCH')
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
                                'label' => 'Message For Client',
                                'required' => 'required',
                                'attributes' => 'rows=8 '
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <br>
                        <button type="submit" class="btn btn-success waves-effect waves-light btn-block ajaxLoader" id="SaveNote">
                            {{ __("Save And Update") }}
                        </button>
                    </div>
                </form>
			</div>
		</div>
	</div>
</div>

@push('js')
	<script>
        $('#noteShowModal').on('show.bs.modal', function (event) {
            var parent = $("#note-info-modal-body");
            const id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('notes.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (data) {
                const formUrl = "{{ route('notes.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parent).find("form").attr('action', fullFormUrl);
                $(parent).find("#note_id").val(id);
                $(parent).find("#text").val(data.text);
                $(parent).find("#title").val(data.title);
                $(parent).find('#apply_id').val(data.apply_id);
                $(parent).find('#visa_id').val(data.visa_id);
                $(parent).find('#user_id').val(data.user_id);
            });
        });
    </script>
@endpush
