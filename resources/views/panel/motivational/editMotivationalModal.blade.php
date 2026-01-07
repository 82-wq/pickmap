<div class="modal fade" id="editMotivationalModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                {{ __("Edit motivational") }}
            </div>
            <div class="modal-body" id="edit-motivational-info-modal-body">
                <form action="#"
                      class="formAjax"
                      data-method="PATCH"
                      method="POST"
                      data-log="false"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="editMotivationalModal"
                      data-table-reload="true">
                    @method('PATCH')
                    @csrf
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row">
                            <div class="col-md-6">
                                @component('components.form.textarea',[
                                       'name' => 'sentence',
                                       'label' => 'Sentence',
                                       'placeholder' => __("Enter motivational sentence"),
                                       'attributes' => 'rows=8 '
                                   ])@endcomponent
                            </div>
                            <div class="col-md-6">
                                @component('components.form.textarea',[
                                   'name' => 'en_sentence',
                                   'label' => 'Sentence (english)',
                                   'placeholder' => __("Enter motivational sentence (english)"),
                                   'attributes' => 'rows=8 '
                               ])@endcomponent
                            </div>


                        <div class="col-md-12">
                            <button class="btn btn-success btn-block" type="submit">
                                {{__("Save And Update")}}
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
        $('#editMotivationalModal').on('show.bs.modal', function (event) {
            const parent = $("#edit-motivational-info-modal-body");
            const id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('motivational.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response;
                const formUrl = "{{ route('motivational.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', id);
                $(parent).find("form").attr('action', fullFormUrl);
                $(parent).find("#id").val(data.id);
                $(parent).find("#sentence").val(data.sentence);
                $(parent).find("#en_sentence").val(data.en_sentence);
            });
        });
    </script>
@endpush
