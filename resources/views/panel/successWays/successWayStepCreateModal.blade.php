<div class="modal fade" id="successWayStepCreateModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal modal-dialog-centered">
        <div class="modal-content" >
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body " id="successWayStepCreateModal-body">
                <form id="successWayStepCreateModal-form">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="success_ways_id" id="success_ways_id" value="0">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'name' => 'name',
                                'required' => true,
                                'label' => 'عنوان مرحله'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                 'name' => 'description',
                                 'rows' => '4',
                                 'label' => 'توضیحات مرحله'
                             ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.input',[
                                 'type' => 'file',
                                'name' => 'image',
                                'label' => 'تصویر'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button
                                    onclick="saveSuccessWayStep()"
                                    class="btn btn-success waves-effect width-md waves-light"
                                    type="button">
                                {{ __("Save And Update") }}
                                <span class="loadingSaveStep d-none"><x-spinner-15px/></span>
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
        let successWayStepCreateModalParent = $("#successWayStepCreateModal");
        let successWayStepCreateModalBody = $("#successWayStepCreateModal-body");
        let selectedSuccessWayStepCreateModal = 0;

        $('#successWayStepCreateModal').on('shown.bs.modal', function (event) {
            openLoading(true, 'loadingModal');
            selectedSuccessWayStepCreateModal = $(event.relatedTarget).data('id');
            success_ways_id = $(event.relatedTarget).data('success_ways_id');
            successWayStepCreateModalParent.find('#id').val(selectedSuccessWayStepCreateModal)
            successWayStepCreateModalParent.find('#success_ways_id').val(success_ways_id)
            if (selectedSuccessWayStepCreateModal > 0) {
                fetchSuccessWayStep();
            }
            openLoading(false, 'loadingModal');
        });

        function fetchSuccessWayStep() {
            openLoading(true, 'loadingModal');
            let url = `{{ url('/') }}/api/panel/v3/success-ways-steps/${selectedSuccessWayStepCreateModal}`;
            ajaxSender(url, 'get', 'get', '', function (response) {
                const data = response.data;
                successWayStepCreateModalParent.find("#id").val(data.id);
                successWayStepCreateModalParent.find("#success_ways_id").val(data.success_ways_id);
                successWayStepCreateModalParent.find("#name").val(data.name);
                successWayStepCreateModalParent.find("#description").val(data.description);
            });
            openLoading(false, 'loadingModal');
        }


        function saveSuccessWayStep(object) {
            let fd = new FormData();
            let id = successWayStepCreateModalBody.find("input#id").val();
            let url = `{{ url('/') }}/api/panel/v3/success-ways-steps`;
            if (id > 0) {
                fd.append('id', id);
                fd.append('_method', "PATCH");
                url = `{{ url('/') }}/api/panel/v3/success-ways-steps/${id}`;
            } else {
                fd.append('_method', "POST");
            }
            let fileInput = successWayStepCreateModalBody.find("input#image").get(0);
            let file = fileInput.files[0]; // این خط اصلاح شد

            if (file) {
                fd.append('image', file);
            }

            fd.append('success_ways_id', successWayStepCreateModalBody.find("input#success_ways_id").val());
            fd.append('name', successWayStepCreateModalBody.find("input#name").val());
            fd.append('description', successWayStepCreateModalBody.find("textarea#description").val());
            fd.append('_token', "{{ csrf_token() }}");

            openLoading(true, 'loadingSaveStep')
            $.ajax({
                url: url,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, 'loadingSaveStep')
                    successWayStepCreateModalBody.find("input#name").val('')
                    successWayStepCreateModalBody.find("textarea#description").val('')
                    successWayStepCreateModalParent.modal("hide");
                    fetchSuccessWay();
                },
                error: function (data) {
                    openLoading(false, 'loadingSaveStep')
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
