<div class="modal fade"
     id="visaOldTravelsEditModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="gapForModalBody">
            <div class="modal-header ">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#"
                      method="post"
                      id="visaOldTravelsModalForm"
                      class="form_location_information"
                      enctype="multipart/form-data">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row">
                        <div class="col-12 mb-4 d-flex align-items-end">
                            <label>{{__('visa is rejected?')}}</label>
                            <div class="d-flex px-1">
                                <div>
                                    <label class="btn btn-soft-primary"
                                           style="padding: 5px 20px">
                                        <input type="radio"
                                               onchange="changeYesNoButtonVisaAndTrip()"
                                               name="is_rejected"
                                               id="visa-rejected-yes"
                                               class="is_rejected form-check-input d-none">{{__('Yes')}}
                                    </label>
                                </div>
                                <div>
                                    <label class="btn btn-soft-primary"
                                           style="padding: 5px 20px">
                                        <input type="radio"
                                               onchange="changeYesNoButtonVisaAndTrip()"
                                               name="is_rejected"
                                               id="visa-rejected-no"
                                               class="is_rejected form-check-input d-none">{{__('No')}}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-4 d-flex align-items-end">
                            <label>{{__('If you applied for Australia, did you get an assessment?')}}</label>
                            <div class="d-flex px-1">
                                <div>
                                    <label class="btn btn-soft-primary"
                                           style="padding: 5px 20px">
                                        <input type="radio"
                                               onchange="changeYesNoButtonHasAssessment()"
                                               name="has-assessment"
                                               id="has-assessment-yes"
                                               class="is_rejected form-check-input d-none">{{__('Yes')}}
                                    </label>
                                </div>
                                <div>
                                    <label class="btn btn-soft-primary"
                                           style="padding: 5px 20px">
                                        <input type="radio"
                                               onchange="changeYesNoButtonHasAssessment()"
                                               name="has-assessment"
                                               id="has-assessment-no"
                                               class="is_rejected form-check-input d-none">{{__('No')}}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row ">
                        <div class="col-12 col-sm-3">
                            @component('components.form.input',[
                                'name' => 'visa_type',
                                'label' => 'Type of visa applied for',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-3">
                            @component('components.form.select',[
                                'name' => 'country_id',
                                'class' => 'country_id',
                                'label' => 'Destination country',
                                 'onchange'=>'changeCountry(this)',
                            ])@endcomponent
                        </div>

                        <div class="col-12 col-sm-3">
                            @component('components.form.select',[
                                'name' => 'state_id',
                                'class' => 'state_id',
                                'label' => 'State',
                                 'onchange'=>'changeState(this)',
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-3">
                            @component('components.form.select',[
                                'name' => 'city_id',
                                'class' => 'city_id',
                                'label' => 'City',
                                'id' => 'visaOldTripCity'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-3">
                            @component('components.form.input',[
                                'name' => 'rejected_at',
                                'label' => 'Rejected at',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-12">
                            @component('components.form.input',[
                                'name' => 'reject_reason',
                                'label' => 'Reject reason'
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-12 col-sm-4">
                            @component('components.form.input',[
                                'name' => 'get_at',
                                'label' => 'Visa receipt date',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-4">
                            @component('components.form.input',[
                                'name' => 'enter_country_at',
                                'label' => 'Date of arrival in the destination country',
                                'class' => 'datepicker',
                                'attributes' => 'data-provide=datepicker dir=ltr'
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-4">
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
                                     style="min-width: 200px;" id="visaOldTravels-doc"
                                     onclick="event.stopPropagation()"
                                     aria-labelledby="visaOldTravels-doc">
                                </div>
                            </div>
                        </div>
                        <div class="border border-light rounded-3 p-1" id="mediaContentVisaOldTravels"></div>
                    </div>
                    <div class="row px-0 mx-0">
                        <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                            <div class="d-inline-block pb-1 pt-3">
                                <button type="button"
                                        onclick="saveVisasAndOldTripForm(this)"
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


        let visaOldTravelsEditModalParent = $('#visaOldTravelsEditModal');
        let visaOldTravelsID = 0;
        let LoadMediaBox = true;
        let loadingModal = 'loadingModal';
        let visaOldTravelsEditModalFormMode = 'ADD';
        $('#visaOldTravelsEditModal').on('shown.bs.modal', function (event) {
            LoadMediaBox=true;
            let visaOldTravelsID = $(event.relatedTarget).data('id');
            resetFormById('visaOldTravelsModalForm');
            $('input#has-assessment-yes').prop('checked', false);
            $('input#has-assessment-no').prop('checked', false);
            changeYesNoButtonHasAssessment();
            visaOldTravelsEditModalParent.find('.alert-text-input').text('');
            visaOldTravelsEditModalParent.find('#country_id').val("").change();
            visaOldTravelsEditModalParent.find('#state_id').val("").change();
            visaOldTravelsEditModalParent.find('#city_id').val("").change();
            visaOldTravelsEditModalParent.find('.modal-media').addClass('d-none');
            visaOldTravelsEditModalParent.find("select#families").select2({
                tags: true,
                tokenSeparators: [',']
            });

            if (visaOldTravelsID != 0) {
                visaOldTravelsEditModalFormMode = "UPDATE";
                visaOldTravelsEditModalParent.find('.modal-media').removeClass('d-none');
                FetchDataVisaOldTravelsEditModal(visaOldTravelsID);
            } else {
                visaOldTravelsEditModalFormMode = "ADD";
                visaOldTravelsEditModalParent.find('input[name="id"]').val(0);
                visaOldTravelsEditModalParent.find('#visa-rejected-no').trigger('click');
                visaOldTravelsEditModalParent.find('select#families').html('').change();
                runLocationChanges();
            }


        });
        function FetchDataVisaOldTravelsEditModal(id) {
            openLoading(true, loadingModal);


            let url = '/api/panel/v1/user/' + UserId + '/visa-histories';
            ajaxSender(url, 'get', 'get', '', function (res) {
                let data = res.data.filter((item) => item.id == id)[0];

                // $('#mediaContentPrevAction').html(generatePrevActionMediaInModal(data?.medias, data?.id))
                let MediaSelectedIds = [];
                data?.medias?.map((i) => MediaSelectedIds.push(i?.document_id))
                localStorage.setItem('MediaSelectedIds',JSON.stringify(MediaSelectedIds));
                if (LoadMediaBox) {
                    LoadMediaBox = false;
                    GetMediaList('user_visa_history', '#visaOldTravels-doc', id);
                }
                if (data?.is_rejected) {
                    visaOldTravelsEditModalParent.find('#visa-rejected-yes').trigger('click');
                } else {
                    visaOldTravelsEditModalParent.find('#visa-rejected-no').trigger('click');
                }

                if (data?.has_assessment === true) {
                    visaOldTravelsEditModalParent.find('#has-assessment-yes').trigger('click');
                } else if (data?.has_assessment === false) {
                    visaOldTravelsEditModalParent.find('#has-assessment-no').trigger('click');
                } else if (data?.has_assessment === null) {

                }

                runLocationChanges(
                    data?.country?.id,
                    data?.state?.id,
                    data?.city?.id,
                    visaOldTravelsEditModalParent.find('#country_id'),
                    visaOldTravelsEditModalParent.find('#state_id'),
                    visaOldTravelsEditModalParent.find('#city_id')
                );
                visaOldTravelsEditModalParent.find('input[name="id"]').val(data?.id);
                visaOldTravelsEditModalParent.find('input[name="visa_type"]').val(data?.visa_type);
                visaOldTravelsEditModalParent.find('input[name="get_at"]').val(data?.get_at);
                visaOldTravelsEditModalParent.find('#get_at-alert-text').text(data?.get_at_jalali);
                visaOldTravelsEditModalParent.find('input[name="reject_reason"]').val(data?.reject_reason);
                visaOldTravelsEditModalParent.find('input[name="rejected_at"]').val(data?.rejected_at);
                visaOldTravelsEditModalParent.find('#rejected_at-alert-text').text(data?.rejected_at_jalali);
                visaOldTravelsEditModalParent.find('input[name="enter_country_at"]').val(data?.enter_country_at);
                visaOldTravelsEditModalParent.find('#enter_country_at-alert-text').text(data?.enter_country_at_jalali);
                visaOldTravelsEditModalParent.find('input[name="exit_country_at"]').val(data?.exit_country_at);
                visaOldTravelsEditModalParent.find('#exit_country_at-alert-text').text(data?.exit_country_at_jalali);
                visaOldTravelsEditModalParent.find('input[name="travel_reason"]').val(data?.travel_reason);
                if (data?.families) {
                    let families = data?.families.split(",");
                    let opt = '';
                    if (families.length > 0) {
                        $.each(families, function (key, item) {
                            opt += '<option value="' + item + '" selected>' + item + '</option>';
                        })
                    }
                    visaOldTravelsEditModalParent.find('select#families').html(opt).change();
                } else {
                    visaOldTravelsEditModalParent.find('select#families').html('').change();
                }

                visaOldTravelsEditModalParent.find('#mediaContentVisaOldTravels').html(generateMediaRowsMain(data.medias,'user_visa_history',id,data));
                openLoading(false, loadingModal);
            });
        }

        function changeYesNoButtonHasAssessment() {
            let yesBtn = $('input#has-assessment-yes');
            let noBtn = $('input#has-assessment-no');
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
                noBtn.parent().removeClass('btn-primary');
                noBtn.parent().addClass('btn-soft-primary');
                yesBtn.parent().removeClass('btn-primary');
                yesBtn.parent().addClass('btn-soft-primary');
            }
        }

        function changeYesNoButtonVisaAndTrip() {
            let modalParent = $("#visaOldTravelsEditModal");
            let yesBtn = modalParent.find('input#visa-rejected-yes');
            let noBtn = modalParent.find('input#visa-rejected-no');
            if ($(yesBtn).is(':checked')) {
                yesBtn.parent().addClass('btn-primary');
                yesBtn.parent().removeClass('btn-soft-primary');
                noBtn.parent().removeClass('btn-primary');
                noBtn.parent().addClass('btn-soft-primary');

                //change inputs
                // modalParent.find('input,select,textarea').closest('div.col-12').removeClass('d-none');
                modalParent.find('input#rejected_at').closest('div.col-12').removeClass('d-none');
                modalParent.find('input#reject_reason').closest('div.col-12').removeClass('d-none');

                modalParent.find('select#visaOldTripState').closest('div.col-12').addClass('d-none');
                modalParent.find('select#visaOldTripCity').closest('div.col-12').addClass('d-none');
                modalParent.find('input#get_at').closest('div.col-12').addClass('d-none');
                modalParent.find('input#enter_country_at').closest('div.col-12').addClass('d-none');
                modalParent.find('input#exit_country_at').closest('div.col-12').addClass('d-none');
                modalParent.find('select#families').closest('div.col-12').addClass('d-none');
                modalParent.find('input#travel_reason').closest('div.col-12').addClass('d-none');


            } else if ($(noBtn).is(':checked')) {
                noBtn.parent().addClass('btn-primary');
                noBtn.parent().removeClass('btn-soft-primary');
                yesBtn.parent().removeClass('btn-primary');
                yesBtn.parent().addClass('btn-soft-primary');

                //change inputs
                // modalParent.find('input,select,textarea').closest('div.col-12').removeClass('d-none');
                modalParent.find('input#rejected_at').closest('div.col-12').addClass('d-none');
                modalParent.find('input#reject_reason').closest('div.col-12').addClass('d-none');

                modalParent.find('select#visaOldTripState').closest('div.col-12').removeClass('d-none');
                modalParent.find('select#visaOldTripCity').closest('div.col-12').removeClass('d-none');
                modalParent.find('input#get_at').closest('div.col-12').removeClass('d-none');
                modalParent.find('input#enter_country_at').closest('div.col-12').removeClass('d-none');
                modalParent.find('input#exit_country_at').closest('div.col-12').removeClass('d-none');
                modalParent.find('select#families').closest('div.col-12').removeClass('d-none');
                modalParent.find('input#travel_reason').closest('div.col-12').removeClass('d-none');
            } else {
                yesBtn.parent().removeClass('btn-primary');
                yesBtn.parent().addClass('btn-soft-primary');
                noBtn.parent().removeClass('btn-primary');
                noBtn.parent().addClass('btn-soft-primary');
            }
        }


        function saveVisasAndOldTripForm(object) {
            let modalParent = $("#visaOldTravelsEditModal");
            let url = "";
            let data = new FormData();

            data?.append('visa_type', modalParent.find('input[name="visa_type"]').val())
            data?.append('country_id', modalParent.find('select[name="country_id"]').val())

            if ($('#has-assessment-yes').is(':checked')) {
                data?.append("has_assessment", "1");
            }

            if ($('#has-assessment-no').is(':checked')) {
                data?.append("has_assessment", "0");
            }

            if ($(modalParent).find('#visa-rejected-yes').is(':checked')) {
                data?.append("is_rejected", "1");
                data?.append('rejected_at', modalParent.find('input[name="rejected_at"]').val())
                data?.append('reject_reason', modalParent.find('input[name="reject_reason"]').val())

            } else if ($(modalParent).find('#visa-rejected-no').is(':checked')) {
                data?.append("is_rejected", "0");
                data?.append('state_id', modalParent.find('select[name="state_id"]').val())
                data?.append('city_id', modalParent.find('select[name="city_id"]').val())
                data?.append('get_at', modalParent.find('input[name="get_at"]').val())
                data?.append('enter_country_at', modalParent.find('input[name="enter_country_at"]').val())
                data?.append('exit_country_at', modalParent.find('input[name="exit_country_at"]').val())
                data?.append('families', modalParent.find('select#families').val())
                data?.append('travel_reason', modalParent.find('input[name="travel_reason"]').val())
            }

            if ($(modalParent).find('input#id').val() == 0) {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/visa-histories";
                data?.append('_method', "POST");
                data?.append('_token', '{{ csrf_token() }}');
            } else {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/visa-histories/" + $(modalParent).find('input#id').val();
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
                    $("#visaOldTravelsEditModal").modal('hide');
                    getVisaOldTravelData();
                    // FetchDataVisaOldTravelsEditModal(response.data.id);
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
