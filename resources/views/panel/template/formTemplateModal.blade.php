<div class="modal fade" id="formTemplateModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span class="titleModal">{{ __("Create new") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="formTemplateModal-body">
                <form method="post"
                      action="#"
                      id="formTemplateModalForm"
                      data-close-modal-after="true"
                      data-modal-id="formTemplateModal"
                      data-flash="true"
                      data-method="POST">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'name' => 'title',
                                'label' => 'Title',
                            ])@endcomponent
                        </div>
                        <div class="col-12 mb-3">
                            <label for="template-category">{{__('Category')}}</label>
                            <select class="form-select" name="template-category" id="template-category"></select>
                        </div>
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'type' => 'file',
                                'name' => 'file',
                                'label' => 'File',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.select',[
                                'name' => 'tags',
                                'label' => 'Tags',
                                'multiple' => true,
                                'class' => 'select2-tags'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <button type="button" onclick="storeTemplate(this)"
                                class="btn btn-purple submit">{{ __("Save And Update") }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>

        $('#formTemplateModal').on('shown.bs.modal', function (event) {
            let GetDataUrl = '/api/panel/v1/template-categories';
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let row="<option value=''>{{__('Please choose')}}</option>"
                res?.data?.forEach(item=>{
                    row +=`<option value='${item.id}'>${item.title}</option>`
                })
                $("#template-category").html(row).select2();
            })

            let id = $(event.relatedTarget).data('id');
            resetFormById("formTemplateModalForm");
            reloadSelect2();

            let parent = $("#formTemplateModal");

            //empty tags options
            parent.find('#tags').empty().trigger("change");

            //create when id = 0
            if (id == 0) {
                parent.find('.titleModal').html("{{ __("Create new") }}")
                parent.find('form').attr('action', "{{ url('/api/panel/v1/template') }}")
                parent.find('button.submit').attr('data-id', id)
                parent.find("input[name='_method']").val('POST')
                parent.find("form").attr('data-method', 'POST');
                parent.find("form").attr('method', 'POST');
            } else {
                //update
                parent.find('.titleModal').html("{{ __("Edit Template") }}")
                parent.find('form').attr('action', "{{ url('/api/panel/v1/template/') }} + id")
                parent.find('button.submit').attr('data-id', id)
                parent.find("input[name='_method']").val('PATCH')
                parent.find("form").attr('data-method', 'PATCH');
                parent.find("form").attr('method', 'PATCH');
                let url = "{{url('api/panel/v1/template/info')}}/?id=" + id;

                ajaxSender(url, 'get', 'get', '', function (response) {
                    const data = response?.data;
                    console.log(data)
                    parent.find("#title").val(data?.title);
                    parent.find('input#id').val('val', id)
                    $("#template-category").val(data?.category_id).change().select2();
                    //set tags options
                    let option = [];
                    data?.tags.forEach(function (item, index) {
                        let tag = new Option(item, item, true, true);
                        option.push(tag);
                    });
                    parent.find('#tags').append(option).trigger('change');

                })
            }
        });

        function storeTemplate(object) {
            let formSubmitUrl = '/api/panel/v1/template' + ($(object).attr('data-id') != "0" ? ('/' + $(object).attr('data-id')) : '');
            let form = $("#formTemplateModal");

            let fd = new FormData();
            let files = $(form).find('input#file')[0].files;
            if (files.length > 0)
                fd.append('template_file', files[0]);

            fd.append('_method', $(form).find("input[name='_method']").val());
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('title', $(form).find('#title').val());
            fd.append('category_id', $("#template-category").val());
            fd.append('tags', JSON.stringify($(form).find('#tags').val()));

            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    flash('{{__("update successfully")}}', 'success');
                    $(form).modal('hide');
                    getTemplateData();
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        // change file name
        $('#file').change(function () {
            let title = "{{__('File')}}";
            if ($(this)[0].files.length) {
                title = "{{__('File selected')}}" + ' (' + $(this)[0].files[0].name + ')';
            }

            $('#file-form-group label').text(title);
        })

        $(document).on("click", "[data-bs-target='#formTemplateModal']", function () {
            $('#file-form-group label').text("{{__('File')}}");
        });

    </script>
@endpush
