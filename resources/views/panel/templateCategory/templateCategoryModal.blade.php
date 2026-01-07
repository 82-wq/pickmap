<div class="modal fade" id="template-category-del-modal" role="dialog"
     aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title">{{__("Delete")}}</h5>
            </div>
            <div class="modal-body">{{__("Are you sure?")}}</div>
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-outline-dark"
                    onclick="$('#template-category-del-modal').modal('hide')"
                    data-dismiss="modal">
                    {{__("Close")}}
                </button>
                <button
                    type="button"
                    class="btn btn-danger"
                    onclick="deleteTemplateCategory()"
                >
                    {{__("Yes")}}
                </button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="formTemplateCategoryModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span class="titleModal">{{ __("Template category") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="formTemplateCategoryModal-body">
                <div class="row">
                    <div class="col-12 mb-4">
                        @component('components.form.input',[
                            'name' => 'template-category-title',
                            'label' => 'Title',
                            'required' => true
                        ])@endcomponent
                    </div>

                    <div class="col-12 mb-4">
                        <x-visa-list :filter="FALSE" name="visa_id" id="template-category-visa-id"/>
                    </div>
                    <div class="col-12">
                        <button
                            type="button"
                            onclick="saveTemplateCategory()"
                            data-close-modal-after="true"
                            data-modal-id="formTemplateModal"
                            class="btn btn-purple submit w-100">
                            {{ __("Save And Update") }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        let templateCategoryMode = ""
        let templateCategoryId = 0;

        function saveTemplateCategory() {
            let fd = new FormData();
            let url
            if (templateCategoryMode === "ADD") {
                url = '/api/panel/v1/template-categories';
            } else if (templateCategoryMode === "UPDATE") {
                url = '/api/panel/v1/template-categories/' + templateCategoryId
                fd.append('_method', "PUT");
            }
            fd.append('title', $('#template-category-title').val())
            fd.append('visa_id', $('#template-category-visa-id').val())
            fd.append('_token', '{{ csrf_token() }}');
            $.ajax({
                url: url,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    getTemplateCategory();
                    $('#formTemplateCategoryModal').modal('toggle');
                    $('#template-category-title').val('');
                    $('#template-category-visa-id').val('').change();
                    flash('{{__("update successfully")}}', 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function editTemplateCategory(id) {
            templateCategoryId = id;
            templateCategoryMode = "UPDATE"
            let GetDataUrl = '/api/panel/v1/template-categories';
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                res?.data?.forEach((item) => {
                    if (item?.id === id) {
                        $('#template-category-title').val(item?.title);
                        $('#template-category-visa-id').val(item?.visa?.id).change();
                    }
                })
            })
        }

        function showDeleteTemplateCategoryModal(id) {
            templateCategoryId = id;
            $('#template-category-del-modal').modal('show');
        }

        function deleteTemplateCategory() {
            let url = '/api/panel/v1/template-categories/' + templateCategoryId
            $.ajax({
                url: url,
                type: 'delete',
                contentType: false,
                processData: false,
                success: function (response) {
                    getTemplateCategory();
                    $('#template-category-title').val('')
                    $('#template-category-visa-id').val('').change();
                    $('#template-category-del-modal').modal('hide');
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        $('#lang-del-media-modal').modal('hide');
                        flash(value[0], 'error');
                    });
                },
            });
        }

    </script>
@endpush
