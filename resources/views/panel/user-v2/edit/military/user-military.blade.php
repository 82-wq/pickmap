<div class="card" id="UserMilitary">
    <div class="card-body">
        <form class="form pb-3" method="post" enctype="multipart/form-data">
            <div class="d-flex align-items-center pt-1 pb-4 justify-content-start gap-2">
                <h3 class="fw-bold" onclick="GetUserMilitaryData()">

                    {{ __("Latest military status") }}
                </h3>
                <div class="ms-auto d-flex align-items-center gap-1">
                    <button class="btn btn-primary" type="button" onclick="updateMilitaryInformationData(this)">
                        <span class="loading d-none"><x-spinner-15px/></span>
                        {{ __("Save And Update") }}
                    </button>
                </div>
            </div>

            <div class="row">
                <div class="col-12 militaryBox">
                    <div class="p-2 pb-1">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                   onclick="showMilitaryItems('dont_have')"
                                   type="radio"
                                   name="military_status"
                                   value="dont_have"
                                   id="dont_have">
                            <label class="form-check-label mb-0 fs-6 fw-semibold"
                                   for="dont_have">{{ __("No military service card") }}</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                   type="radio"
                                   onclick="showMilitaryItems('finished')"
                                   name="military_status"
                                   id="finished"
                                   value="finished">
                            <label class="form-check-label fs-6 fw-semibold"
                                   for="finished">{{ __("Has a military end card") }}</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                   type="radio"
                                   onclick="showMilitaryItems('non-medical')"
                                   name="military_status"
                                   id="non-medical"
                                   value="non-medical">
                            <label class="form-check-label fs-6 fw-semibold"
                                   for="non-medical">{{ __("Non-medical exemption") }}</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                   type="radio"
                                   onclick="showMilitaryItems('medical')"
                                   name="military_status"
                                   id="medical"
                                   value="medical">
                            <label class="form-check-label fs-6 fw-semibold"
                                   for="medical">{{ __("medical Exemption") }}</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4 military finished d-none">

                <div class="row training form_location_information">
                    <div class="col-12 col-lg-3">
                        @component("components.form.select",[
                            'name' => 'countryTrainingMilitary',
                            'label' => 'The country of training military',
                            'class'=>'country_id',
                            'onchange'=>'changeCountry(this)'
                        ])@endcomponent
                    </div>
                    <div class="col-12 col-lg-3">
                        @component("components.form.select",[
                            'name' => 'stateTrainingMilitary',
                            'label' => 'The state of training military',
                            'class'=>'state_id',
                            'onchange'=>'changeState(this)'
                        ])@endcomponent
                    </div>
                    <div class="col-12 col-lg-3">
                        @component("components.form.select",[
                            'name' => 'cityTrainingMilitary',
                            'label' => 'The city of training military',
                            'class' => 'city_id',
                        ])@endcomponent
                    </div>
                    <div class="col-12 col-lg-3">
                        @component("components.form.input",[
                           'name' => 'training_from_date',
                           'label' => 'Start date of training military',
                           'class' => 'text-left ltr',
                           'attributes' => 'data-provide=datepicker dir=ltr'
                       ])@endcomponent
                    </div>
                    <div class="col-12 col-lg-3">
                        @component("components.form.input",[
                           'name' => 'training_to_date',
                           'label' => 'End date of training military',
                           'class' => 'text-left ltr',
                           'attributes' => 'data-provide=datepicker dir=ltr'
                       ])@endcomponent
                    </div>
                </div>


                <div class="row form_location_information">
                    <div class="col-12 col-lg-3">
                        @component("components.form.select",[
                            'name' => 'countryMilitary',
                            'label' => 'The country of military',
                            'class'=>'country_id',
                            'onchange'=>'changeCountry(this)'
                        ])@endcomponent
                    </div>
                    <div class="col-12 col-lg-3">
                        @component("components.form.select",[
                            'name' => 'stateMilitary',
                            'label' => 'Province of military service',
                            'class'=>'state_id',
                            'onchange'=>'changeState(this)'
                        ])@endcomponent
                    </div>
                    <div class="col-12 col-lg-3">
                        @component("components.form.select",[
                            'name' => 'cityMilitary',
                            'label' => 'City of military service',
                            'class' => 'city_id',
                        ])@endcomponent
                    </div>
                    <div class="col-12 col-lg-3">
                        @component("components.form.input",[
                           'name' => 'military-start-date',
                           'label' => 'Date of starting military service',
                           'class' => 'text-left ltr',
                           'attributes' => 'data-provide=datepicker dir=ltr'
                       ])@endcomponent
                    </div>
                    <div class="col-12 col-lg-3">
                        @component("components.form.input",[
                           'name' => 'military-end-date',
                           'label' => 'Date of end of military service',
                           'class' => 'text-left ltr',
                           'attributes' => 'data-provide=datepicker dir=ltr'
                       ])@endcomponent
                    </div>
                </div>



                <div class="row">
                    <div class="col-12 col-lg-6">
                        @component("components.form.input",[
                           'name' => 'military_body',
                           'label' => 'Military rank',
                       ])@endcomponent
                    </div>
                    <div class="col-12 col-lg-6">
                        @component("components.form.input",[
                           'name' => 'service_body',
                           'label' => 'Military organ',
                       ])@endcomponent
                    </div>
                </div>
            </div>
            <div class="row mt-4 military medical  d-none">
                <div class="col-12 col-lg-3">
                    @component("components.form.input",[
                       'name' => 'militaryEnd',
                       'label' => 'The date of receiving the end of military service card',
                       'type'=>'text',
                       'class' => 'text-left ltr',
                       'id'=>'militaryEnd',
                       'attributes' => 'data-provide=datepicker dir=ltr'
                   ])@endcomponent
                </div>
            </div>
            <div class="row military ">
                <div class="col-12 mt-2">
                    @component("components.form.textarea",[
                       'name' => 'military_note',
                       'label' => 'Military note',
                       'dir' => 'rtl',
                       'attributes' => 'rows=3'
                   ])@endcomponent
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="me-3 d-flex mb-2 justify-content-between mx-1">
                        <div class="d-flex align-items-center fs-5">
                            {{__("Attached files")}}
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false">+ {{__("Add document")}}</button>
                            <div
                                class="dropdown-menu dropdown-menu-end rounded-3"
                                onclick="event.stopPropagation()"
                                id="military-doc"
                                data-popper-placement="bottom-end"
                                aria-labelledby="military-doc">
                            </div>
                        </div>
                    </div>
                    <div class="me-3 row border-top border-1 border-light MilitaryMedia"
                         id="MilitaryMedia"></div>
                </div>
            </div>

        </form>
    </div>
</div>


@push('js')
    <script>
        let UserMilitaryParent = $("#UserMilitary");
        let LoadMediaBox = true;
        let reloadOnce = true;
        $(document).ready(function () {
            GetUserMilitaryData();

        });

        function GetUserMilitaryData() {

            let GetDataUrl = '/api/panel/v1/user/' + UserId;
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let data = res.data?.user;


                if (data?.military_status == 'dont_have')
                    ContentSectionMoreInformation.find('div.militaryInp').addClass('d-none')
                let military = data?.military;

                let MediaSelectedIds = [];
                data?.medias?.map((i) => MediaSelectedIds.push(i?.document_id))
                localStorage.setItem('MediaSelectedIds', JSON.stringify(MediaSelectedIds));
                if (LoadMediaBox) {
                    LoadMediaBox = false
                    GetMediaList('military', '#military-doc', military.id);
                }

                // militaryFormSection
                let militaryFormSection = UserMilitaryParent.find('#militaryFormSection');
                showMilitaryItems(military?.status);
                UserMilitaryParent.find('input[name="military_status"][id="' + military?.status + '"]').trigger('click');
                UserMilitaryParent.find('#training_from_date').val(military?.training_from_date);
                UserMilitaryParent.find('#training_from_date-alert-text').text(military?.training_from_date_jalali);

                UserMilitaryParent.find('#training_to_date').val(military?.training_to_date);
                UserMilitaryParent.find('#training_to_date-alert-text').text(military?.training_to_date_jalali);

                UserMilitaryParent.find('#military-start-date').val(military?.from_date);
                UserMilitaryParent.find('#military-start-date-alert-text').text(military?.from_date_jalali);

                UserMilitaryParent.find('#military-end-date').val(military?.to_date);
                UserMilitaryParent.find('#military-end-date-alert-text').text(military?.to_date);
                UserMilitaryParent.find('#military-end-date-alert-text').text(military?.to_date_jalali);

                UserMilitaryParent.find('#militaryEnd').val(military?.to_date);
                UserMilitaryParent.find('#military_note').val(military?.description);

                UserMilitaryParent.find('#military-body').val(military?.military_body);
                UserMilitaryParent.find('#service_body').val(military?.service_body);

                // UserMilitaryParent.find('#MilitaryMedia').html(generateMilitaryMedia(military?.medias, military?.id, data))
                UserMilitaryParent.find('#MilitaryMedia').html(generateMediaRowsMain(military?.medias, 'military', military.id, military))



                runLocationChanges(
                    military?.country?.id,
                    military?.state?.id,
                    military?.city?.id,
                    $('#countryMilitary'),
                    $('#stateMilitary'),
                    $('#cityMilitary'));

                // UserMilitaryParent.find('#countryTrainingMilitary').val(military?.training_country?.id).change();

                runLocationChanges(
                    military?.training_country?.id,
                    military?.training_state?.id,
                    military?.training_city?.id,
                    $('#countryTrainingMilitary'),
                    $('#stateTrainingMilitary'),
                    $('#cityTrainingMilitary'));

                // runLocationChanges2(
                //     military?.training_country?.id,
                //     military?.training_state?.id,
                //     military?.training_city?.id,
                //     $('#countryTrainingMilitary'),
                //     $('#stateTrainingMilitary'),
                //     $('#cityTrainingMilitary'));
                reloadSelect2();

                if(reloadOnce){
                    reloadOnce=false;
                   GetUserMilitaryData()
                }
            })
        }

        function showMilitaryItems(type) {
            UserMilitaryParent.find('div.military').addClass('d-none');
            if (type == 'finished') {
                UserMilitaryParent.find('div.finished').removeClass('d-none');
            }
            if (type == 'non-medical') {
                UserMilitaryParent.find('div.medical').removeClass('d-none');
            }
            if (type == 'medical') {
                UserMilitaryParent.find('div.medical').removeClass('d-none');
            }
        }

        function updateMilitaryInformationData(Cobject) {
            let object = $(Cobject).closest('form')[0];
            let formSubmitUrl = '{{ url('/') }}/api/panel/v1/user/' + UserId + '/user-militaries';
            let form = $(object);
            let fd = new FormData();
            fd.append('_method', "post");
            fd.append('_token', '{{ csrf_token() }}');
            if ($(form).find('input[name="military_status"]').filter(':checked').val() != null)
                fd.append('status', $(form).find('input[name="military_status"]').filter(':checked').val());
            if ($(form).find('input[name="military_status"]').filter(':checked').val() === "finished") {
                if ($(form).find('#training_from_date').val()) ;
                fd.append('training_from_date', $(form).find('#training_from_date').val());
                if ($(form).find('#training_to_date').val())
                    fd.append('training_to_date', $(form).find('#training_to_date').val());
                if ($(form).find('#military-start-date').val())
                    fd.append('from_date', $(form).find('#military-start-date').val());
                if ($(form).find('#military-end-date').val())
                    fd.append('to_date', $(form).find('#military-end-date').val());
                //----------------------------
                if ($(form).find('#countryTrainingMilitary').val())
                    fd.append('training_country_id', $(form).find('#countryTrainingMilitary').val());
                if ($(form).find('#stateTrainingMilitary').val())
                    fd.append('training_state_id', $(form).find('#stateTrainingMilitary').val());
                if ($(form).find('#cityTrainingMilitary').val())
                    fd.append('training_city_id', $(form).find('#cityTrainingMilitary').val());
                if ($(form).find('#countryMilitary').val())
                    fd.append('country_id', $(form).find('#countryMilitary').val());
                if ($(form).find('#stateMilitary').val())
                    fd.append('state_id', $(form).find('#stateMilitary').val());
                if ($(form).find('#cityMilitary').val())
                    fd.append('city_id', $(form).find('#cityMilitary').val());
                if ($(form).find('#military_body').val())
                    fd.append('military_body', $(form).find('#military_body').val());
                if ($(form).find('#service_body').val())
                    fd.append('service_body', $(form).find('#service_body').val());
                //----------------------------
            }
            if ($(form).find('input[name="military_status"]').filter(':checked').val() === "non-medical") {
                if ($(form).find('#militaryEnd').val())
                    fd.append('military_end_date', $(form).find('#militaryEnd').val());
            }
            if ($(form).find('input[name="military_status"]').filter(':checked').val() === "medical") {
                if ($(form).find('#militaryEnd').val())
                    fd.append('military_end_date', $(form).find('#militaryEnd').val());
            }
            fd.append('description', $(form).find('#military_note').val());

            openLoading(true)
            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    GetUserMilitaryData();
                    openLoading(false);
                    flash('{{__("update successfully")}}', 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        openLoading(false);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        // function selectMilitaryDocument(id, mediaableId) {
        //     loading(1);
        //     let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
        //     let data = new FormData;
        //     data?.append('category', 'military');
        //     data?.append('mediaable_id', mediaableId);
        //     data?.append('document_id', id)
        //     $.ajax({
        //         url: Url,
        //         type: 'post',
        //         data: data,
        //         contentType: false,
        //         processData: false,
        //         success: function (response) {
        //             GetUserMilitaryData();
        //             loading(-1);
        //             flash(response.message, 'success');
        //         },
        //         error: function (data) {
        //             $.each(data?.responseJSON.errors, function (key, value) {
        //                 loading(-1);
        //                 flash(value[0], 'error');
        //             });
        //         },
        //     });
        // }


        // function filterItemMilitary(object) {
        //     let value = $(object).val().toLowerCase();
        //     $(".dropdown-item-military").filter(function () {
        //         $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        //     });
        // }
    </script>
@endpush
