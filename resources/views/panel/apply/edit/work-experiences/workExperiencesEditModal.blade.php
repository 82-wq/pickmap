<div class="modal fade"
     id="workExperiencesEditModal"
     aria-labelledby="addWorkExperienceModalTitle"
     role="dialog">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="modal_body">
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body"
                 id="addWorkExperienceModal-body">
                <form action="#"
                      id="form-workExp"
                      method="post"
                      data-close-modal-after="true"
                      data-modal-id="addWorkExperienceModal"
                      data-reload-function="true"
                      data-function-name="getWorkExperienceData"
                      data-function-run-delay="500"
                      data-flash="true"
                      data-method="PATCH">
                    @csrf

                    <div id="new-work-experience-form" class="col-12 form_location_information">
                        <div class="p-3 mb-3">
                            <div class="row">
                                <div class="col-12 mb-4 d-flex align-items-end">
                                    <label>{{__('Has the user been insured?')}}</label>
                                    <div class="d-flex px-1">
                                        <div>
                                            <label class="btn btn-soft-primary" style="padding: 5px 20px">
                                                <input type="radio" onchange="changeYesNoButtonWorkExp()"
                                                       name="has-insurance" id="work-has-insurance-yes"
                                                       class="work-has-insurance form-check-input d-none">{{__('Yes')}}
                                            </label>
                                        </div>
                                        <div>
                                            <label class="btn btn-soft-primary" style="padding: 5px 20px">
                                                <input type="radio" onchange="changeYesNoButtonWorkExp()"
                                                       name="has-insurance" id="work-has-insurance-no"
                                                       class="work-has-insurance form-check-input d-none">{{__('No')}}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    @component('components.form.input',[
                                        'object' => NULL,
                                        'name' => 'title',
                                        'label'=>'Job title',
                                        'required'=>'required'
                                    ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-3">
                                    @component('components.form.input',[
                                        'object' => NULL,
                                        'name' => 'company',
                                        'label'=>'The name of the place of activity',
                                        'required'=>'required'
                                    ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-3">
                                    <label class="form-label">{{ __("Type of Activity") }}</label>
                                    <select class="form-control select2-multiple" id="type"
                                            data-width="100%"
                                            data-placeholder="{{__("Choose item")}}">
                                        <option value="">{{__("Choose item")}}</option>
                                        <option value="full_time">{{__("Full time")}}</option>
                                        <option value="part_time">{{__("Part-time")}}</option>
                                    </select>
                                </div>
                                <div class="row px-0 mx-0">
                                    <div class="col-12 col-lg-6 col-xl-4">
                                        @component('components.form.select',[
                                            'name'=>'country_id',
                                            'label'=> 'Country of operation',
                                            'class'=>'country_id',
                                            'onchange'=> "changeCountry(this)"
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-6 col-xl-4">
                                        @component('components.form.select',[
                                            'name'=>'state_id',
                                            'label'=> 'Province/state of operation',
                                            'class' =>'state_id',
                                            'onchange'=> "changeState(this)"
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-6 col-xl-4">
                                        @component('components.form.select',[
                                            'name'=>'city_id',
                                            'label'=> 'City of operation',
                                            'class' =>'city_id',
                                        ])@endcomponent
                                    </div>
                                </div>
                                <div class="col-12">
                                    @component('components.form.input',[
                                        'object' => NULL,
                                        'name' => 'address',
                                        'label'=>'The address of the place of activity',
                                    ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-3">
                                    @component('components.form.input',[
                                        'object' => NULL,
                                        'name' => 'from_date',
                                        'label'=>'Activity start date',
                                        'class' => 'datepicker',
                                        'attributes' => ' data-provide="datepicker" dir="ltr" '
                                    ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-3">
                                    <div class="end-date-work-exp">
                                        @component('components.form.input',[
                                        'object' => NULL,
                                        'name' => 'to_date',
                                        'label'=>'End date of activity',
                                        'class' => 'datepicker',
                                        'attributes' => ' data-provide="datepicker" dir="ltr" '
                                    ])@endcomponent
                                    </div>
                                </div>
                                <div class="col-12 col-lg-3">
                                    @component('components.form.input',[
                                       'object' => NULL,
                                       'name' => 'hours',
                                       'label'=>'Working hours at seven',
                                       'type' => 'number'
                                   ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-3 d-flex d-flex justify-content-center">
                                    <div class="d-flex align-items-center form-check form-switch ">
                                        <input type="checkbox" id="is_until_now" onchange="changeActivity()"
                                               class="form-check-input mb-1 bg-green-color"
                                               style="width: 40px;height:20px;">
                                        <label class="form-check-label"
                                               for="is_until_now">{{__("Busy with activity")}}</label>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    @component('components.form.textarea',[
                                    'object' => NULL,
                                    'name' => 'description',
                                    'label'=>'Standard job description in Australia',
                                    'rows' => 5,
                                ])@endcomponent
                                </div>

                                <div class="row px-0 mx-0">
                                    <div class="d-inline-block pb-1 pt-3">
                                        <button type="button"
                                                onclick="saveWorkExperienceForm()"
                                                class="btn btn-primary waves-effect waves-light text-nowrap">
                                            {{__('Save changes')}}
                                        </button>
                                    </div>
                                </div>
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
        let workExperiencesEditModalParent = $("#workExperiencesEditModal");
        let loadingModal = 'loadingModal';
        let workExID = 0;
        let workExMode = 'ADD';

        $('#workExperiencesEditModal').on('shown.bs.modal', function (event) {
            workExID = $(event.relatedTarget).data('id');
            EditWorkExperienceData(workExID);
        });

        function EditWorkExperienceData(id) {
            workExperiencesEditModalParent.find("form#form-workExp")[0].reset();
            workExperiencesEditModalParent.find("form select").val('').change();
            workExperiencesEditModalParent.find("form span.alert-text-input").html('');


            //media category = work_experience;
            if (id != 0) {
                workExMode = "UPDATE";
                FetchData(workExID);
            } else {
                workExMode = "ADD";
            }

            function FetchData(id) {
                let Url = '/api/panel/v1/user/' + UserId + '/work-experiences';
                ajaxSender(Url, 'get', 'get', '', function (res) {
                    let item = res.data.work_experiences.filter((item) => item.id === id)[0];
                    if (item.has_insurance) {
                        workExperiencesEditModalParent.find('#work-has-insurance-yes').prop("checked", true);
                    } else {
                        workExperiencesEditModalParent.find('#work-has-insurance-no').prop("checked", true);
                    }
                    changeYesNoButtonWorkExp();
                    workExperiencesEditModalParent.find('#title').val(item.title);
                    workExperiencesEditModalParent.find('#company').val(item.company);
                    runLocationChanges(
                        item.country?.id,
                        item.state?.id,
                        item.city?.id,
                        workExperiencesEditModalParent.find('#country_id'),
                        workExperiencesEditModalParent.find('#state_id'),
                        workExperiencesEditModalParent.find('#city_id'));
                    workExperiencesEditModalParent.find('#address').val(item.address);
                    workExperiencesEditModalParent.find('#from_date').val(item.from_date);
                    workExperiencesEditModalParent.find('#from_date-alert-text').text(item.from_date_jalali);
                    workExperiencesEditModalParent.find('#to_date').val(item.to_date);
                    workExperiencesEditModalParent.find('#to_date-alert-text').text(item.to_date_jalali);
                    workExperiencesEditModalParent.find('#type').val(item.type).change();
                    workExperiencesEditModalParent.find('#hours').val(item.hours);
                    workExperiencesEditModalParent.find('#description').val(item.description);

                    if (item.is_until_now) {
                        workExperiencesEditModalParent.find('#is_until_now').prop('checked', true);
                    } else {
                        workExperiencesEditModalParent.find('#is_until_now').prop('checked', false);
                    }
                });
            }
        }

        function saveWorkExperienceForm() {
            openLoading(true, loadingModal);
            let Url = ""
            if (workExMode == "UPDATE") {
                Url = '/api/panel/v1/user/' + UserId + '/work-experiences/' + workExID;
            } else if (workExMode == "ADD") {
                Url = '/api/panel/v1/user/' + UserId + '/work-experiences';
            }
            let data = new FormData;
            if (workExperiencesEditModalParent.find('#work-has-insurance-yes').is(':checked')) {
                data.append("has_insurance", "1");
            } else if (workExperiencesEditModalParent.find('#work-has-insurance-no').is(':checked')) {
                data.append("has_insurance", "0");
            } else {
                data.append("has_insurance", "");
            }
            data.append("title", workExperiencesEditModalParent.find('#title').val());
            data.append("company", workExperiencesEditModalParent.find('#company').val());

            if (workExperiencesEditModalParent.find('#country_id').val()) {
                data.append("country_id", workExperiencesEditModalParent.find('#country_id').val());
            } else {
                data.append("country_id", '');
            }
            if (workExperiencesEditModalParent.find('#state_id').val()) {
                data.append("state_id", workExperiencesEditModalParent.find('#state_id').val());
            } else {
                data.append("state_id", '');
            }
            if (workExperiencesEditModalParent.find('#city_id').val()) {
                data.append("city_id", workExperiencesEditModalParent.find('#city_id').val());
            } else {
                data.append("city_id", '');
            }
            data.append("visa_id", VisaId);
            data.append("apply_id", ApplyId);
            data.append("address", workExperiencesEditModalParent.find('#address').val());
            data.append("from_date", workExperiencesEditModalParent.find('#from_date').val());
            data.append("to_date", $("#is_until_now").is(':checked') ? "" : workExperiencesEditModalParent.find('#to_date').val());
            data.append("type", workExperiencesEditModalParent.find('#type').val());
            data.append("hours", workExperiencesEditModalParent.find('#hours').val());
            data.append("description", workExperiencesEditModalParent.find('#description').val());
            data.append('is_until_now', $("#is_until_now").is(':checked') ? 1 : 0);
            data.append('_token', '{{ csrf_token() }}');

            if (workExMode == "UPDATE") {
                data.append("_method", "PUT");
                data.append("status", 'pending');
            }

            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getWorkExperienceData();
                    $('#workExperiencesEditModal').modal('hide');
                    openLoading(false, loadingModal);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function changeYesNoButtonWorkExp() {
            if ($('#work-has-insurance-yes').is(':checked')) {
                $('#work-has-insurance-yes').parent().addClass('btn-primary');
                $('#work-has-insurance-yes').parent().removeClass('btn-soft-primary');
                $('#work-has-insurance-no').parent().removeClass('btn-primary');
                $('#work-has-insurance-no').parent().addClass('btn-soft-primary');
            } else if ($('#work-has-insurance-no').is(':checked')) {
                $('#work-has-insurance-no').parent().addClass('btn-primary');
                $('#work-has-insurance-no').parent().removeClass('btn-soft-primary');
                $('#work-has-insurance-yes').parent().removeClass('btn-primary');
                $('#work-has-insurance-yes').parent().addClass('btn-soft-primary');
            } else {
                $('#work-has-insurance-yes').parent().removeClass('btn-primary');
                $('#work-has-insurance-yes').parent().addClass('btn-soft-primary');
                $('#work-has-insurance-no').parent().removeClass('btn-primary');
                $('#work-has-insurance-no').parent().addClass('btn-soft-primary');
            }
        }

        function changeActivity() {
            if ($("#is_until_now").is(':checked')) {
                $('.end-date-work-exp input').attr('disabled', 'disabled')
                $('.end-date-work-exp input').val('');
            } else {
                $('.end-date-work-exp input').removeAttr('disabled')
            }
        }
    </script>
@endpush
