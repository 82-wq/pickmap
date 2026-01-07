<div class="modal fade" id="editEOIModal" role="dialog" aria-labelledby="editEOIModalTitle"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span>{{ __("Create New") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="eoi-info-modal-body">
                <form action="{{ route('eoi.store')  }}"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="createEOLModal"
                      data-flash="true"
                      data-method="PUT"
                      method="POST">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id')  }}">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id')  }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id')  }}">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-sm-12" id="modalAlert"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">

                            <label for="pure_score" title="" class="mb-1 ">
                                {{ __('Updated At') }}
                                <i class="text-danger">*</i>
                                <span class="more-info-text font-11 alert-text-input" id="pure_score-alert-text"></span>
                                <span class="text-danger font-11 "></span>

                                <i class="text-success select-file-log"></i>
                            </label>


                            <input type="date" name="eoi_update_date"
                                   autocomplete="off" id="eoi_update_date"
                                   class="form-control"
                                   value="{{ now()->format('Y-m-d') }}"
                                   oninput="$(this).closest('.dropdown').find('a.dropdown-toggle').html($(this).val().replaceAll('T',' '));"
                                   placeholder=""
                                   required="required" />
                        </div>
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                               'name' => 'description',
                               'id'   => 'descriptionEOI',
                               'label' => 'Description',
                               'attributes' => 'style=height:300px ',
                               'class' => 'text-editor '
                           ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success btn-block">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('#editEOIModal').on('show.bs.modal', function (event) {
            var parent = $("#eoi-info-modal-body");
            var id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('eoi.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                const formUrl = "{{ route('eoi.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parent).find("form").attr('action', fullFormUrl);
                $(parent).find('#eoi_update_date').val(data.eoi_update_date);
                $(parent).find('#descriptionEOI').val(data.description);
                tinymce.activeEditor.load();

                reloadTinymce('#descriptionEOI');
                generateCreator(data.creator_id)
                delayToRun(function (){
                    $(parent).find('.creator_id').val(data.creator_id).change();
                },300);
            });
            function generateCreator(selected = null){
                ajaxSender('{{ url('/') }}/api/panel/v1/expert', 'get', 'get', '', function (response) {
                    let data = response.data;
                    let row = '';
                    if (data.length > 0) {
                        $.each(data, function (key, value) {
                            row += '<option value="' + value.id + '" '+ (selected !== null && value.id == selected ? "selected" : "") +'>' + value.full_name + '</option>';
                        });
                    }
                    parent.find('select.creator_id').html(row).select2();
                });
            }


        });

    </script>
@endpush
