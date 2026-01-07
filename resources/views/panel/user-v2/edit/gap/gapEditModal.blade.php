<div class="modal fade"
     id="gapEditModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="gapEditModalBody">
            <div class="modal-header ">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="gapEditModalForm" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="id" value="0">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-12 col-md-12">
                            @component('components.form.input',[
                                'name' => 'title',
                                'required' => 'required',
                                'label' => 'Title',
                            ])@endcomponent
                        </div>

                        <div class="col-12 col-md-4">
                            @component('components.form.input',[
                                'type' => 'text',
                                'name' => 'from_date',
                                'required' => 'required',
                                'class' => ' datepicker ',
                                'label' => 'From date',
                                'attributes'=>'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-md-4">
                            @component('components.form.input',[
                                'name' => 'to_date',
                                'type' => 'text',
                                'required' => 'required',
                                'class' => ' datepicker ',
                                'label' => 'To date',
                                'attributes'=>'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-md-4">
                            <div class=" d-grid align-content-center">
                                <div class="form-check form-switch">
                                    <input class="form-check-input"
                                           name="is_until_now"
                                           type="checkbox"
                                           id="is_until_now"
                                           onchange="checkIsUntilGapNow(this)">
                                    <label class="form-check-label"
                                           for="is_until_now">{{ __("I am working now") }}</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-12">
                            @component('components.form.textarea',[
                                'name' => 'description',
                                'label' => 'Description',
                                'rows' => '4'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 text-end">
                            <button type="button" class="btn btn-primary waves-effect submit" onclick="saveGapForm();">
                                <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
                                {{ __("Save and update") }}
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
        let gapEditModalParent = $('#gapEditModal');
        let gapEditModalFormParent = $('#gapEditModalForm');
        let gapEditID = 0;
        let loadingModal = 'loadingModal';
        let gapEditModalFormMode = 'ADD';

        $('#gapEditModal').on('shown.bs.modal', function (event) {
            let gapEditID = $(event.relatedTarget).data('id');
            resetFormById('gapEditModalForm');
            if (gapEditID != 0) {
                gapEditModalFormMode = "UPDATE";
                FetchData(gapEditID);
            }else{
                gapEditModalFormMode = "ADD";
                gapEditModalFormParent.find('#id').val(0);
            }
            function FetchData(id){
                openLoading(true, loadingModal);
                let Url = '/api/panel/v1/user/' + UserId + '/gaps';
                ajaxSender(Url, 'get', 'get', '', function (res) {
                    let data = res.data.gaps.filter((item) => (item.id == id))[0];
                    let is_until_now = false;
                    if (data.is_until_now == 1) is_until_now = true;
                    gapEditModalFormParent.find('#id').val(data.id);
                    gapEditModalParent.find('#title').val(data.title);
                    gapEditModalFormParent.find('#from_date').val(data.from_date);
                    gapEditModalFormParent.find('#from_date-alert-text').text(data.from_date_jalali);
                    if (is_until_now) {
                        gapEditModalFormParent.find('#to_date').val('').prop('disabled',true);
                    } else {
                        gapEditModalFormParent.find('#to_date').prop('disabled',false);
                    }
                    gapEditModalFormParent.find('#to_date').val(is_until_now ? '' : data.to_date);
                    gapEditModalFormParent.find('#to_date-alert-text').text(is_until_now ? '' : data.to_date_jalali);
                    gapEditModalFormParent.find('#is_until_now').prop('checked', is_until_now);
                    gapEditModalFormParent.find('#description').val(data.description);
                    openLoading(false, loadingModal);
                })
            }
        });

        function checkIsUntilGapNow(object) {
            if ($(object).is(':checked')) {
                gapEditModalFormParent.find("#to_date").val('').prop('disabled',true);
            } else {
                gapEditModalFormParent.find("#to_date").val('').prop('disabled',false);
            }
        }

        //save & update Gap DONE!
        function saveGapForm() {
            openLoading(true, loadingModal);
            let parent = $("#gapEditModalForm");
            let id = parent.find('input[name="id"]').val();
            let Url = '';
            let method = '';
            if (gapEditModalFormMode == "UPDATE") {
                Url = '/api/panel/v1/user/' + UserId + '/gaps/' + id; // for update
                method = 'PUT';
            }else{
                Url = '/api/panel/v1/user/' + UserId + '/gaps';
                method ="POST";
            }


            let data = new FormData;
            let is_until_now = parent.find('input[name="is_until_now"]').is(":checked");
            if (!is_until_now) {
                data.append("to_date", parent.find('#to_date').val());
            }
            data.append("title", parent.find('#title').val());
            data.append("from_date", parent.find('#from_date').val());
            data.append("is_until_now", (is_until_now ? 1 : 0));
            data.append("description", parent.find('#description').val());
            data.append('_token', '{{ csrf_token() }}');
            data.append("_method", method);
            //send req
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getGapData();
                    $("#gapEditModal").modal('hide');
                    openLoading(false, loadingModal);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, loadingModal);
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
