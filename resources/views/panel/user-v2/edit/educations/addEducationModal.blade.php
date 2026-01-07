{{--<div class="modal fade-in-up"--}}
{{--     id="addEducationModal"--}}
{{--     aria-labelledby="addEducationModalTitle"--}}
{{--     role="dialog">--}}
{{--    <div class="modal-dialog modal-xl modal-dialog-centered"--}}
{{--         role="document">--}}
{{--        <div class="modal-content rounded-3"--}}
{{--             id="modal_body">--}}
{{--            <div class="modal-header">--}}
{{--                <button type="button"--}}
{{--                        class="btn-close"--}}
{{--                        data-bs-dismiss="modal"--}}
{{--                        aria-label="Close"></button>--}}
{{--            </div>--}}
{{--            <div class="modal-body p-4 pt-0"--}}
{{--                 id="addEducationModal-body">--}}
{{--                <form class=""--}}
{{--                      method="post"--}}
{{--                      action="#"--}}
{{--                      id="addEducationModalForm"--}}
{{--                      data-close-modal-after="true"--}}
{{--                      data-modal-id="addEducationModal"--}}
{{--                      data-flash="true"--}}
{{--                      data-method="POST">--}}
{{--                    <div class="border bg-light rounded-3 p-3 mb-5">--}}
{{--                        <h4 class="fw-bold flex-fill mb-3">--}}
{{--                            {{ __("Choose document") }}--}}
{{--                        </h4>--}}
{{--                        <div class="d-flex align-items-center justify-content-start flex-wrap gap-2">--}}
{{--                            <label class="fs-5 bg-white rounded-3 px-2 py-1 mb-0">--}}
{{--                                <input type="radio"--}}
{{--                                       name="type"--}}
{{--                                       onchange="showEducationFieldInAdd('primary_school')"--}}
{{--                                       value="primary_school">--}}
{{--                                {{ __("primary_school") }}--}}
{{--                            </label>--}}
{{--                            <label class="fs-5 bg-white rounded-3 px-2 py-1 mb-0">--}}
{{--                                <input type="radio"--}}
{{--                                       name="type"--}}
{{--                                       onchange="showEducationFieldInAdd('first_high_school')"--}}
{{--                                       value="first_high_school">--}}
{{--                                {{ __("first_high_school") }}--}}
{{--                            </label>--}}
{{--                            <label class="fs-5 bg-white rounded-3 px-2 py-1 mb-0">--}}
{{--                                <input type="radio"--}}
{{--                                       name="type" onchange="showEducationFieldInAdd('diploma')"--}}

{{--                                       value="diploma">--}}
{{--                                {{ __("diploma") }}--}}
{{--                            </label>--}}
{{--                            <label class="fs-5 bg-white rounded-3 px-2 py-1 mb-0">--}}
{{--                                <input type="radio"--}}
{{--                                       name="type" onchange="showEducationFieldInAdd('pre-college')"--}}
{{--                                       value="pre-college">--}}
{{--                                {{ __("pre-college") }}--}}
{{--                            </label>--}}
{{--                            <label class="fs-5 bg-white rounded-3 px-2 py-1 mb-0">--}}
{{--                                <input type="radio"--}}
{{--                                       name="type" onchange="showEducationFieldInAdd('associate')"--}}
{{--                                       value="associate">--}}
{{--                                {{ __("associate") }}--}}
{{--                            </label>--}}
{{--                            <label class="fs-5 bg-white rounded-3 px-2 py-1 mb-0">--}}
{{--                                <input type="radio"--}}
{{--                                       name="type" onchange="showEducationFieldInAdd('bachelor')"--}}
{{--                                       value="bachelor">--}}
{{--                                {{ __("bachelor") }}--}}
{{--                            </label>--}}
{{--                            <label class="fs-5 bg-white rounded-3 px-2 py-1 mb-0">--}}
{{--                                <input type="radio"--}}
{{--                                       name="type" onchange="showEducationFieldInAdd('master')"--}}
{{--                                       value="master">--}}
{{--                                {{ __("master") }}--}}
{{--                            </label>--}}
{{--                            <label class="fs-5 bg-white rounded-3 px-2 py-1 mb-0">--}}
{{--                                <input type="radio"--}}
{{--                                       name="type" onchange="showEducationFieldInAdd('phd')"--}}
{{--                                       value="phd">--}}
{{--                                {{ __("phd") }}--}}
{{--                            </label>--}}
{{--                        </div>--}}
{{--                    </div>--}}


{{--                    <div class="d-flex align-items-end gap-3">--}}
{{--                        <div class="flex-fill name">--}}
{{--                            @component("components.form.input",[--}}
{{--                                'name' => 'name',--}}
{{--                                'label' => 'School name',--}}
{{--                                'autocomplete' => "off",--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="field">--}}
{{--                            @component("components.form.input",[--}}
{{--                                'name' => 'field',--}}
{{--                                'label' => 'Field',--}}
{{--                                'autocomplete' => "off",--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="average">--}}
{{--                            @component("components.form.input",[--}}
{{--                                'name' => 'average',--}}
{{--                                'autocomplete' => "off",--}}
{{--                                'label' => 'Average',--}}
{{--                                'type' => 'number',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="row form_location_information">--}}
{{--                        <div class="col-4">--}}
{{--                            @component("components.form.select",[--}}
{{--                                 'name' => 'country_id',--}}
{{--                                 'class' => 'country_id',--}}
{{--                                 'label' => 'Country',--}}
{{--                                 'required' => 'required',--}}
{{--                             ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-4">--}}
{{--                            @component("components.form.select",[--}}
{{--                                'name' => 'state_id',--}}
{{--                                'class' => 'state_id',--}}
{{--                                'label' => 'State',--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-4">--}}
{{--                            @component("components.form.select",[--}}
{{--                                'name' => 'city_id',--}}
{{--                                'class' => 'city_id',--}}
{{--                                'label' => 'City',--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="row">--}}
{{--                        <div class="col-sm-12">--}}
{{--                            @component("components.form.input",[--}}
{{--                                'name' => 'address',--}}
{{--                                'label' => 'School address',--}}
{{--                                'autocomplete' => "off",--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-sm-4">--}}
{{--                            @component("components.form.input",[--}}
{{--                                'name' => 'from_date',--}}
{{--                                'label' => 'From date',--}}
{{--                                'class' => 'datepicker',--}}
{{--                                'autocomplete' => "off",--}}
{{--                                'required' => 'required',--}}
{{--                                'attributes' => 'data-provide=datepicker placeholder=00/00/0000 '--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-sm-4">--}}
{{--                            @component("components.form.input",[--}}
{{--                             'name' => 'to_date',--}}
{{--                             'label' => 'To date',--}}
{{--                             'class' => 'datepicker',--}}
{{--                             'autocomplete' => "off",--}}
{{--                             'required' => 'required',--}}
{{--                             'attributes' => 'data-provide=datepicker placeholder=00/00/0000 '--}}
{{--                         ])@endcomponent--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="col-sm-12">--}}
{{--                        <br>--}}
{{--                        <button type="button"--}}
{{--                                onclick="storeEducationalStatusData(this)"--}}
{{--                                class="btn btn-success waves-effect waves-light btn-block">--}}
{{--                            ذخیره و بروزرسانی--}}
{{--                        </button>--}}
{{--                    </div>--}}

{{--                </form>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}


{{--@push('js')--}}
{{--    <script>--}}


{{--        $('#addEducationModal').on('shown.bs.modal', function (event) {--}}
{{--            resetFormById("addEducationModalForm");--}}
{{--            let addModalEducation = $("#addEducationModal");--}}
{{--            addModalEducation.find('#average-form-group').prop('required',true).removeClass('d-none');--}}
{{--            addModalEducation.find('#field-form-group').prop('required',true).removeClass('d-none');--}}
{{--            delayToRun(function () {--}}
{{--                reloadSelect2();--}}
{{--            }, 500)--}}
{{--        });--}}


{{--    </script>--}}
{{--@endpush--}}

