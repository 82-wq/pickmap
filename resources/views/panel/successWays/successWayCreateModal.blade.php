<div class="modal fade" id="successWayCreateModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal modal-dialog-centered">
        <div class="modal-content" >
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="successWayCreateModal-body">
                <form id="successWayCreateModal-form">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'name' => 'name',
                                'required' => true,
                                'label' => 'عنوان'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <x-visaList />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button
                                onclick="saveSuccessWay()"
                                class="btn btn-success waves-effect width-md waves-light"
                                type="button">
                                {{ __("Save And Update") }}
                                <span class="loadingSave d-none"><x-spinner-15px/></span>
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
        let successWayCreateModalParent = $("#successWayCreateModal");
        let successWayCreateModalBody = $("#successWayCreateModal-body");
        let selectedSuccessWayCreateModal = 0;

        $('#successWayCreateModal').on('shown.bs.modal', function (event) {
            openLoading(true, 'loadingModal');
            selectedSuccessWayCreateModal = $(event.relatedTarget).data('id');
            successWayCreateModalParent.find('#id').val(selectedSuccessWayCreateModal)
            if (selectedSuccessWayCreateModal > 0) {
                fetchSuccessWayStep();
            }
            openLoading(false, 'loadingModal');
            reloadSelect2();
        });

        function fetchSuccessWayStep() {
            openLoading(true, 'loadingModal');
            let url = `{{ url('/') }}/api/panel/v3/success-ways/${selectedSuccessWayCreateModal}`;
            ajaxSender(url, 'get', 'get', '', function (response) {
                const data = response.data;
                successWayCreateModalParent.find("#id").val(data.id);
                successWayCreateModalParent.find("#name").val(data.name);
                successWayCreateModalParent.find("#visa_id").val(data.visa_id).change();
            });
            openLoading(false, 'loadingModal');
        }


        function saveSuccessWay(object) {
            let fd = new FormData();
            let id = successWayCreateModalParent.find("input#id").val();
            let url = `{{ url('/') }}/api/panel/v3/success-ways`;
            if (id > 0) {
                fd.append('id',id);
                fd.append('_method', "PATCH");
                url = `{{ url('/') }}/api/panel/v3/success-ways/${id}`;
            }else{
                fd.append('_method', "POST");
            }
            fd.append('name', successWayCreateModalParent.find("input#name").val());
            fd.append('visa_id', successWayCreateModalParent.find("select#visa_id").val());
            fd.append('_token', "{{ csrf_token() }}");

            openLoading(true, 'loadingSave')
            $.ajax({
                url: url,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, 'loadingSave')
                    successWayCreateModalParent.find("input#name").val('')
                    successWayCreateModalParent.find("select#visa_id").val('').change();
                    successWayCreateModalParent.modal("hide");
                    fetchSuccessWay();
                },
                error: function (data) {
                    openLoading(false, 'loadingSave')
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
