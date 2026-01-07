<div class="modal fade"
     id="PermanentResidencyEditModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content" id="PermanentResidencyEditModalBody">
            <div class="modal-header ">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#"
                      method="post"
                      enctype="multipart/form-data"  id="PermanentResidencyEditModalForm">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row form_location_information">
                        <div class="col-12">
                            @component('components.form.select',[
                                'name' => 'country_id',
                                'class' => 'country_id',
                                'label' => 'Country',
                                 'onchange'=>'changeCountry(this)',
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row px-0 mx-0">
                        <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                            <div class="d-inline-block pb-1 pt-3">
                                <button type="button"
                                        onclick="savePermanentResidencyForm(this)"
                                        class="btn btn-primary waves-effect waves-light text-nowrap">
                                    <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
                                    {{__('Save changes')}}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        let PermanentResidencyEditModalParent = $("#PermanentResidencyEditModal");
        let PermanentResidencyEditModalForm = $("#PermanentResidencyEditModalForm");
        let permanentResidencyID = 0;
        let loadingModal = 'loadingModal';
        let PermanentResidencyEditModalFormMode = 'ADD';

        $('#PermanentResidencyEditModal').on('shown.bs.modal', function (event) {
            let permanentResidencyID = $(event.relatedTarget).data('id');
            resetFormById('PermanentResidencyEditModalForm');
            PermanentResidencyEditModalForm.find("select").val('').change();
            if (permanentResidencyID != 0) {
                PermanentResidencyEditModalFormMode = "UPDATE";
                FetchData(permanentResidencyID);
            }else{
                PermanentResidencyEditModalForm.find('#id').val(0);
                PermanentResidencyEditModalFormMode = "ADD";
            }
            function FetchData(id){
                openLoading(true, loadingModal);
                let Url = '{{ url('/') }}/api/panel/v1/user/' + UserId + '/citizenship/' + id + '?type=pr';
                ajaxSender(Url, 'get', 'get', '', function (res) {
                    let item = res.data.filter((item) => item.id == id)[0];
                    PermanentResidencyEditModalForm.find('#id').val(item.id);
                    PermanentResidencyEditModalForm.find('#country_id').val(item.country.id).change();
                    openLoading(false, loadingModal);
                })
            }
        });

        function savePermanentResidencyForm(object) {
            let url = "";
            let data = new FormData();
            data?.append('country_id', PermanentResidencyEditModalForm.find('select[name="country_id"]').val())
            data?.append('type', 'pr')
            data?.append('status', 'accepted')

            if (PermanentResidencyEditModalForm.find('input#id').val() == 0) {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/citizenship";
                data?.append('_method', "POST");
                data?.append('_token', '{{ csrf_token() }}');
            } else {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/citizenship/" + PermanentResidencyEditModalForm.find('input#id').val();
                data?.append('_method', "PUT");
                data?.append('_token', '{{ csrf_token() }}');
            }

            openLoading(true,loadingModal)
            $.ajax({
                url: url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    PermanentResidencyEditModalParent.modal('hide');
                    openLoading(false,loadingModal);
                    getPermanentResidencyData();
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        openLoading(false,loadingModal);
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
