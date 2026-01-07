<div class="modal fade"
     id="tripHistoryEditModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="tripHistoryEditModalBody">
            <div class="modal-header ">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#"
                      method="post"
                      id="tripHistoryEditModalForm"
                      class="form_location_information"
                      enctype="multipart/form-data">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row">
                        <div class="col-12 mb-4 d-flex align-items-end">
                            <label>{{__('Is visa needed?')}}</label>
                            <div class="d-flex px-1">
                                <div>
                                    <label class="btn btn-soft-primary"
                                           style="padding: 5px 20px">
                                        <input type="radio"
                                               onchange="changeYesNoButtonIsVisaNeeded()"
                                               name="is_visa_needed"
                                               id="is-visa-needed-yes"
                                               class="is_rejected form-check-input d-none">{{__('Yes')}}
                                    </label>
                                </div>
                                <div>
                                    <label class="btn btn-soft-primary"
                                           style="padding: 5px 20px">
                                        <input type="radio"
                                               onchange="changeYesNoButtonIsVisaNeeded()"
                                               name="is_visa_needed"
                                               id="is-visa-needed-no"
                                               class="is_rejected form-check-input d-none">{{__('No')}}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row ">
                        <div class="col-12 col-sm-4">
                            @component('components.form.select',[
                                'name' => 'country_id',
                                'class' => 'country_id',
                                'label' => 'Destination country',
                                 'onchange'=>'changeCountry(this)',
                            ])@endcomponent
                        </div>

                        <div class="col-12 col-sm-4">
                            @component('components.form.select',[
                                'name' => 'state_id',
                                'class' => 'state_id',
                                'label' => 'State',
                                 'onchange'=>'changeState(this)',
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-4">
                            @component('components.form.select',[
                                'name' => 'city_id',
                                'class' => 'city_id',
                                'label' => 'City',
                                'id' => 'visaOldTripCity'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-6">
                            @component('components.form.input',[
                                'name' => 'enter_country_at',
                                'label' => 'Date of arrival in the destination country',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-6">
                            @component('components.form.input',[
                                'name' => 'exit_country_at',
                                'label' => 'Departure date from the destination country',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-sm-12">
                            @component('components.form.select',[
                                'name' => 'families',
                                'label' => 'Accompanying family members',
                                'multiple' => true,
                            ])@endcomponent
                        </div>

                        <div class="col-12 col-sm-12">
                            @component('components.form.input',[
                                'name' => 'travel_reason',
                                'label' => 'Reason for travel'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="col-12 modal-media">
                        <div class="d-flex mb-2 justify-content-between">
                            <div class="d-flex align-items-center fs-5">
                                {{__("Attached files")}}
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">+ {{__("Add document")}}</button>
                                <div class="dropdown-menu dropdown-menu-end"
                                     style="min-width: 200px;" id="tripHistory-doc"
                                     onclick="event.stopPropagation()"
                                     aria-labelledby="tripHistory-doc">
                                </div>
                            </div>
                        </div>
                        <div class="border border-light rounded-3 p-1" id="mediaContentTripHistory"></div>
                    </div>
                    <div class="row px-0 mx-0">
                        <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                            <div class="d-inline-block pb-1 pt-3">
                                <button type="button"
                                        onclick="saveTripHistoryForm(this)"
                                        class="btn btn-primary waves-effect waves-light text-nowrap">{{__('Save changes')}}</button>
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


        let tripHistoryEditModalParent = $('#tripHistoryEditModal');
        let LoadMediaBox = true;
        let tripHistoryID = 0;
        let loadingModal = 'loadingModal';
        let tripHistoryEditModalFormMode = 'ADD';
        $('#tripHistoryEditModal').on('shown.bs.modal', function (event) {
            let tripHistoryID = $(event.relatedTarget).data('id');
            LoadMediaBox = true;
            resetFormById('tripHistoryEditModalForm');
            $('input#is-visa-needed-yes').prop('checked', false);
            $('input#is-visa-needed-no').prop('checked', false);
            changeYesNoButtonIsVisaNeeded();
            tripHistoryEditModalParent.find('.alert-text-input').text('');
            tripHistoryEditModalParent.find('select[name="country_id"]').val("").change();
            tripHistoryEditModalParent.find('select[name="state_id"]').val("").change();
            tripHistoryEditModalParent.find('select[name="city_id"]').val('').change();
            tripHistoryEditModalParent.find('.modal-media').addClass('d-none');
            tripHistoryEditModalParent.find("select#families").select2({
                tags: true,
                tokenSeparators: [',']
            });

            if (tripHistoryID != 0) {
                tripHistoryEditModalFormMode = "UPDATE";
                tripHistoryEditModalParent.find('.modal-media').removeClass('d-none');
                FetchDataTripHistoryEditModal(tripHistoryID);
            } else {
                tripHistoryEditModalFormMode = "ADD";
                tripHistoryEditModalParent.find('input[name="id"]').val(0);
                tripHistoryEditModalParent.find('select#families').html('').change();
                runLocationChanges();
            }


        });
        function FetchDataTripHistoryEditModal(id) {
            openLoading(true, loadingModal);


            let url = '/api/panel/v1/user/' + UserId + '/trip-histories';
            ajaxSender(url, 'get', 'get', '', function (res) {
                let data = res.data.filter((item) => item.id == id)[0];

                // $('#mediaContentPrevAction').html(generatePrevActionMediaInModal(data?.medias, data?.id))
                let MediaSelectedIds = [];
                data?.medias?.map((i) => MediaSelectedIds.push(i?.document_id))
                localStorage.setItem('MediaSelectedIds',JSON.stringify(MediaSelectedIds));
                if (LoadMediaBox) {
                    LoadMediaBox = false;
                    GetMediaList('user_trip_history', '#tripHistory-doc', id);
                }
                if (data?.is_visa_needed) {
                    tripHistoryEditModalParent.find('#is-visa-needed-yes').trigger('click');
                } else {
                    tripHistoryEditModalParent.find('#is-visa-needed-no').trigger('click');
                }


                runLocationChanges(
                    data?.country?.id,
                    data?.state?.id,
                    data?.city?.id,
                    tripHistoryEditModalParent.find('#country_id'),
                    tripHistoryEditModalParent.find('#state_id'),
                    tripHistoryEditModalParent.find('#city_id')
                );
                tripHistoryEditModalParent.find('input[name="id"]').val(data?.id);
                tripHistoryEditModalParent.find('#rejected_at-alert-text').text(data?.rejected_at_jalali);
                tripHistoryEditModalParent.find('input[name="enter_country_at"]').val(data?.enter_country_at);
                tripHistoryEditModalParent.find('#enter_country_at-alert-text').text(data?.enter_country_at_jalali);
                tripHistoryEditModalParent.find('input[name="exit_country_at"]').val(data?.exit_country_at);
                tripHistoryEditModalParent.find('#exit_country_at-alert-text').text(data?.exit_country_at_jalali);
                tripHistoryEditModalParent.find('input[name="travel_reason"]').val(data?.travel_reason);
                if (data?.families) {
                    let families = data?.families.split(",");
                    let opt = '';
                    if (families.length > 0) {
                        $.each(families, function (key, item) {
                            opt += '<option value="' + item + '" selected>' + item + '</option>';
                        })
                    }
                    tripHistoryEditModalParent.find('select#families').html(opt).change();
                } else {
                    tripHistoryEditModalParent.find('select#families').html('').change();
                }

                tripHistoryEditModalParent.find('#mediaContentTripHistory').html(generateMediaRowsMain(data.medias,'user_trip_history',id,data));
                openLoading(false, loadingModal);
            });
        }


        function changeYesNoButtonIsVisaNeeded() {
            let modalParent = $("#tripHistoryEditModal");
            let yesBtn = modalParent.find('input#is-visa-needed-yes');
            let noBtn = modalParent.find('input#is-visa-needed-no');
            if ($(yesBtn).is(':checked')) {
                yesBtn.parent().addClass('btn-primary');
                yesBtn.parent().removeClass('btn-soft-primary');
                noBtn.parent().removeClass('btn-primary');
                noBtn.parent().addClass('btn-soft-primary');

            } else if ($(noBtn).is(':checked')) {
                noBtn.parent().addClass('btn-primary');
                noBtn.parent().removeClass('btn-soft-primary');
                yesBtn.parent().removeClass('btn-primary');
                yesBtn.parent().addClass('btn-soft-primary');
            } else {
                yesBtn.parent().removeClass('btn-primary');
                yesBtn.parent().addClass('btn-soft-primary');
                noBtn.parent().removeClass('btn-primary');
                noBtn.parent().addClass('btn-soft-primary');
            }
        }


        function saveTripHistoryForm(object) {
            let modalParent = $("#tripHistoryEditModal");
            let url = "";
            let data = new FormData();

            data?.append('country_id', modalParent.find('select[name="country_id"]').val())
            data?.append('state_id', modalParent.find('select[name="state_id"]').val())
            data?.append('city_id', modalParent.find('select[name="city_id"]').val())
            data?.append('enter_country_at', modalParent.find('input[name="enter_country_at"]').val())
            data?.append('exit_country_at', modalParent.find('input[name="exit_country_at"]').val())
            data?.append('families', modalParent.find('select#families').val())
            data?.append('travel_reason', modalParent.find('input[name="travel_reason"]').val())


            if ($(modalParent).find('#is-visa-needed-yes').is(':checked')) {
                data?.append("is_visa_needed", "1");
            } else if ($(modalParent).find('#is-visa-needed-no').is(':checked')) {
                data?.append("is_visa_needed", "0");
            }

            if ($(modalParent).find('input#id').val() == 0) {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/trip-histories";
                data?.append('_method', "POST");
                data?.append('_token', '{{ csrf_token() }}');
            } else {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/trip-histories/" + $(modalParent).find('input#id').val();
                data?.append('id', modalParent.find('input[name="id"]').val())
                data?.append('_method', "PUT");
                data?.append('_token', '{{ csrf_token() }}');
            }

            openLoading(true, loadingModal);
            $.ajax({
                url: url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, loadingModal);
                    flash(response.message, 'success');
                    $("#tripHistoryEditModal").modal('hide');
                    getTripHistoryData();
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        openLoading(false, loadingModal);
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
