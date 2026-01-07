<div class="modal fade" id="formPackageModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span class="titleModal">{{ __("Create new") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="formPackageModal-body">
                <form method="post"
                      action="#"
                      id="formPackageModalForm"
                      data-close-modal-after="true"
                      data-modal-id="formPackageModal"
                      data-flash="true"
                      data-method="POST">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row">
{{--                        <div class="col-md-6">--}}
{{--                            @component('components.form.input',[--}}
{{--                                'name' => 'fa_name',--}}
{{--                                'label' => 'Title',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'name' => 'en_name',
                                'label' => 'English title',
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                'name' => 'description',
                                'label' => 'Description',
                                'dir' => 'rtl',
                                'attributes' => 'rows=6'
                            ])@endcomponent
                        </div>
{{--                        <div class="col-md-6">--}}
{{--                            @component('components.form.input',[--}}
{{--                                'name' => 'packages_image',--}}
{{--                                'label' => 'Choose Image',--}}
{{--                                'type' => 'file',--}}
{{--                                'class' => 'dropify',--}}
{{--                                'id' => 'packages_image',--}}
{{--                                'attributes' => 'data-max-file-size=1M data-default-file=NULL'--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-md-6">--}}
{{--                            @component('components.form.input',[--}}
{{--                                'name' => 'fivex_credit_amount',--}}
{{--                                'type' => 'number',--}}
{{--                                'label' => '5x credit',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
                        <div class="col-md-12">
                            <x-visa-list/>
                        </div>
                    </div>
                    <div class="row">
                        <button type="button" onclick="storePackage(this)" class="btn btn-purple submit">{{ __("Save And Update") }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('#formPackageModal').on('shown.bs.modal', function (event) {
            let id = $(event.relatedTarget).data('id');
            resetFormById("formPackageModalForm");
            reloadSelect2();

            // empty image
            // var drEvent = $('#packages_image').dropify()
            // drEvent = drEvent.data('dropify');
            // drEvent.resetPreview();

            let parent = $("#formPackageModal");
            // create when id = 0
            if (id == 0) {
                parent.find('.titleModal').html("{{ __("Create new") }}")
                parent.find('form').attr('action', "{{ url('/api/panel/v1/contract-packages') }}")
                parent.find('button.submit').attr('data-id', id)
                parent.find("input[name='_method']").val('POST')
                parent.find("form").attr('data-method', 'POST');
                parent.find("form").attr('method', 'POST');
            } else {
                // update
                parent.find('.titleModal').html("{{__('editing')}} {{ __("Package") }}")
                parent.find('form').attr('action',"{{ url('/api/panel/v1/contract-packages/') }} + id")
                parent.find('button.submit').attr('data-id', id)
                parent.find("input[name='_method']").val('PATCH')
                parent.find("form").attr('data-method', 'PATCH');
                parent.find("form").attr('method', 'PATCH');

                let url = "{{url('api/panel/v1/contract-packages/info')}}/?id=" + id;
                ajaxSender(url,'get','get','',function (response){
                    const data = response.data;
                    // parent.find("#fa_name").val(data.fa_name);
                    parent.find("#en_name").val(data.en_name);
                    parent.find("#description").val(data.description);
                    // parent.find("#fivex_credit_amount").val(data.fivex_credit_amount);
                    parent.find("#visa_id").val(data.visa_id).trigger('change');
                    parent.find('input#id').val('val',id)

                    // load image
                    // var drEvent = $('#packages_image').dropify({efaultFile: data.packages_image_url});
                    // drEvent = drEvent.data('dropify');
                    // drEvent.settings.defaultFile = data.packages_image_url;
                    // drEvent.destroy();
                    // drEvent.init();
                })
            }
        });

        function storePackage(object){
            let formSubmitUrl = '/api/panel/v1/contract-packages'+($(object).attr('data-id') != "0" ? ('/'+$(object).attr('data-id')) : '');
            let form = $("#formPackageModal");

            let fd = new FormData();

            // let files = $(form).find('input#packages_image')[0].files;
            // if(files.length > 0 )
            //     fd.append('packages_image', files[0]);

            fd.append('_method', $(form).find("input[name='_method']").val());
            fd.append('_token', '{{ csrf_token() }}');
            // fd.append('fa_name', $(form).find('#fa_name').val());
            fd.append('en_name', $(form).find('#en_name').val());
            fd.append('description', $(form).find('#description').val());
            // fd.append('fivex_credit_amount', $(form).find('#fivex_credit_amount').val());
            fd.append('visa_id', $(form).find('#visa_id').val());

            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    flash('{{__("update successfully")}}', 'success');
                    $(form).modal('hide');
                    getPackageData();
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

    </script>
@endpush
