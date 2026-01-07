<div class="modal fade"
     id="CitizenshipEditModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content" id="CitizenshipEditModalBody">
            <div class="modal-header ">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#"
                      method="post"
                      enctype="multipart/form-data"  id="CitizenshipEditModalForm">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row form_location_information">
                        <div class="col-12 col-sm-3">
                            @component('components.form.select',[
                                'name' => 'country_id',
                                'class' => 'country_id',
                                'label' => 'Country',
                                 'onchange'=>'changeCountry(this)',
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-3">
                            @component('components.form.input',[
                                'name' => 'start_date',
                                'label' => 'Start date',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-3">
                            @component('components.form.input',[
                                'name' => 'end_date',
                                'label' => 'End date',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row px-0 mx-0">
                        <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                            <div class="d-inline-block pb-1 pt-3">
                                <button type="button"
                                        onclick="saveCitizenshipForm(this)"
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
        let CitizenshipEditModalParent = $("#CitizenshipEditModal");
        let CitizenshipEditModalForm = $("#CitizenshipEditModalForm");
        let CitizenshipID = 0;
        let loadingModal = 'loadingModal';
        let CitizenshipFormMode = 'ADD';

        $('#CitizenshipEditModal').on('shown.bs.modal', function (event) {
            let CitizenshipID = $(event.relatedTarget).data('id');
            resetFormById('CitizenshipEditModalForm');
            CitizenshipEditModalForm.find("select").val('').change();
            if (CitizenshipID != 0) {
                CitizenshipFormMode = "UPDATE";
                FetchData(CitizenshipID);
            }else{
                CitizenshipEditModalForm.find('#id').val(0);
                CitizenshipFormMode = "ADD";
            }
            function FetchData(id){
                openLoading(true, loadingModal);
                let Url = '{{ url('/') }}/api/panel/v1/user/' + UserId + '/citizenship/' + id;
                ajaxSender(Url, 'get', 'get', '', function (res) {
                    let item = res.data.filter((item) => item.id == id)[0];
                    CitizenshipEditModalForm.find('#id').val(item.id);
                    CitizenshipEditModalForm.find('#country_id').val(item.country.id).change();
                    CitizenshipEditModalForm.find('#start_date').val(item.start_date);
                    CitizenshipEditModalForm.find('#end_date').val(item.end_date);

                    openLoading(false, loadingModal);
                })
            }
        });

        function saveCitizenshipForm(object) {
            let url = "";
            let data = new FormData();
            data?.append('country_id', CitizenshipEditModalForm.find('select[name="country_id"]').val())
            data?.append('start_date', CitizenshipEditModalForm.find('input[name="start_date"]').val())
            data?.append('end_date', CitizenshipEditModalForm.find('input[name="end_date"]').val())
            data?.append('type', 'citizenship')
            data?.append('status', 'accepted')

            if (CitizenshipEditModalForm.find('input#id').val() == 0) {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/citizenship";
                data?.append('_method', "POST");
                data?.append('_token', '{{ csrf_token() }}');
            } else {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/citizenship/" + CitizenshipEditModalForm.find('input#id').val();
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
                    CitizenshipEditModalParent.modal('hide');
                    openLoading(false,loadingModal);
                    getCitizenshipData();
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
