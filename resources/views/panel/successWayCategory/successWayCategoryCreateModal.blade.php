<div class="modal fade" id="successWayCategoryCreateModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="successWayCategoryCreateModal-body">
                <form id="successWayCategoryCreateModal-form">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.select',[
                               'name' => 'parent_id',
                               'required' => true,
                               'label' => 'سردسته'
                               ])@endcomponent
                        </div>
                        <div class="col-md-8">
                            @component('components.form.input',[
                                'name' => 'name',
                                'required' => true,
                                'label' => 'عنوان'
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.input',[
                                'name' => 'for_step',
                                'type' => 'number',
                                'attributes' => 'max=11',
                                'required' => true,
                                'label' => 'مرتبط با مرحله شماره'
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.select',[
                                'items' => \App\Constants\SuccessWayConstant::SuccessWayCategory_TYPES,
                                'pleasechoose' => true,
                                'name' => 'type',
                                'required' => true,
                                'label' => 'نوع'
                                ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button
                                onclick="saveSuccessWayCategory()"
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
        let successWayCategoryCreateModalParent = $("#successWayCategoryCreateModal");
        let successWayCategoryCreateModalBody = $("#successWayCategoryCreateModal-body");
        let selectedSuccessWayCategoryCreateModal = 0;

        $('#successWayCategoryCreateModal').on('shown.bs.modal', function (event) {
            openLoading(true, 'loadingModal');
            selectedSuccessWayCategoryCreateModal = $(event.relatedTarget).data('id');
            successWayCategoryCreateModalParent.find('#id').val(selectedSuccessWayCategoryCreateModal)

            ajaxSender('/api/panel/v3/success-way-categories?parent_id=0','get','get','',function (res) {
                successWayCategoryCreateModalParent.find("select#parent_id").html(generateParentIdSelected(res?.data)).select2();
                function generateParentIdSelected(data){
                    let row = '<option hidden>لطفا انتخاب کنید</option>';
                    row += '<option value="">سردسته</option>';
                    if(data?.length > 0)
                        data?.map(item => row += `<option value="${item?.id}">${item?.name}</option>`)

                    return row;
                }
            });

            if (selectedSuccessWayCategoryCreateModal > 0) {
                fetchSuccessWayCategoryInModal();
            }
            openLoading(false, 'loadingModal');
            reloadSelect2();
        });

        function fetchSuccessWayCategoryInModal() {
            openLoading(true, 'loadingModal');
            console.log(11)
            let url = `{{ url('/') }}/api/panel/v3/success-way-categories/${selectedSuccessWayCategoryCreateModal}`;
            console.log(url)
            ajaxSender(url, 'get', 'get', '', function (response) {
                const data = response.data;
                successWayCategoryCreateModalParent.find("#id").val(data.id);
                successWayCategoryCreateModalParent.find("#name").val(data.name);
                successWayCategoryCreateModalParent.find("#type").val(data.type).change();
                successWayCategoryCreateModalParent.find("#parent_id").val(data.parent_id??'').change();
                successWayCategoryCreateModalParent.find("#for_step").val(data.for_step);
            });
            openLoading(false, 'loadingModal');
        }


        function saveSuccessWayCategory(object) {
            let fd = new FormData();
            let id = successWayCategoryCreateModalParent.find("input#id").val();
            let url = `{{ url('/') }}/api/panel/v3/success-way-categories`;
            if (id > 0) {
                fd.append('id', id);
                fd.append('_method', "PATCH");
                url = `{{ url('/') }}/api/panel/v3/success-way-categories/${id}`;
            } else {
                fd.append('_method', "POST");
            }
            fd.append('name', successWayCategoryCreateModalParent.find("input#name").val());
            fd.append('parent_id', successWayCategoryCreateModalParent.find("select#parent_id").val());
            fd.append('type', successWayCategoryCreateModalParent.find("select#type").val());
            fd.append('for_step', successWayCategoryCreateModalParent.find("input#for_step").val());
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
                    successWayCategoryCreateModalParent.find("input#name").val('')
                    successWayCategoryCreateModalParent.find("input#for_step").val('')
                    successWayCategoryCreateModalParent.find("select#type").val('').change();
                    successWayCategoryCreateModalParent.find("select#parent_id").val('').change();
                    successWayCategoryCreateModalParent.modal("hide");
                    fetchSuccessWayCategory();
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
