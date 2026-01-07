<div class="modal fade"
     id="addWorkExperienceModal"
     aria-labelledby="addWorkExperienceModalTitle"
     role="dialog">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="modal_body">
            <div class="modal-header">
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body"
                 id="addWorkExperienceModal-body">
                <form action="#"
                      method="post"
                      data-close-modal-after="true"
                      data-modal-id="addWorkExperienceModal"
                      data-reload-function="true"
                      data-function-name="getWorkExperienceData"
                      data-function-run-delay="500"
                      data-flash="true"
                      data-method="PATCH">
                    @csrf
                    <div class="row">
                        <div class="col-sm-4">
                            @component("components.form.input",[
                               'name' => 'title',
                               'label' => 'Job position',
                               'autocomplete' => "off",
                               'required' => 'required',
                           ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component("components.form.input",[
                               'name' => 'company',
                               'label' => 'Work place name',
                               'autocomplete' => "off",
                               'required' => 'required',
                           ])@endcomponent
                        </div>

                        <div class="col-sm-4">
                            <label for="Overall"
                                   class="form-label">{{ __("Has the user been insured?") }}</label>
                            <div class="form-control">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input"
                                           value="1"
                                           type="radio"
                                           name="has_insurance"
                                           id="yes"
                                           required>
                                    <label class="form-check-label"
                                           for="yes">
                                        {{ __("Yes") }}
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input"
                                           value="0"
                                           type="radio"
                                           name="has_insurance"
                                           id="no"
                                           required>
                                    <label class="form-check-label"
                                           for="no">
                                        {{ __("No") }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row form_location_information">
                        <div class="col-4">
                            @component("components.form.select",[
                                 'name' => 'work_country_id',
                                 'class' => 'country_id',
                                 'label' => 'Country',
                                 'required' => 'required',
                             ])@endcomponent
                        </div>
                        <div class="col-4">
                            @component("components.form.select",[
                                'name' => 'work_state_id',
                                'class' => 'state_id',
                                'label' => 'State',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-4">
                            @component("components.form.select",[
                                'name' => 'work_city_id',
                                'class' => 'city_id',
                                'label' => 'city',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            @component("components.form.input",[
                                 'name' => 'address',
                                 'autocomplete' => "off",
                                 'label' => 'The address of the place of activity',
                                 "placeholder" => "Blvd, Street, Alley, Building No, floor No",
                                 'required'=> 'required'
                             ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component("components.form.input",[
                                'name' => 'from_date',
                                'label' => 'From date',
                                'class' => 'datepicker',
                                'autocomplete' => "off",
                                'required' => 'required',
                                'attributes' => 'data-provide=datepicker placeholder=00/00/0000 '
                             ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component("components.form.input",[
                                'name' => 'to_date',
                                'label' => 'To date',
                                'class' => 'datepicker',
                                'autocomplete' => "off",
                                'required' => 'required',
                                'attributes' => 'data-provide=datepicker placeholder=00/00/0000 '
                             ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component("components.form.input",[
                                'name' => 'code',
                                'label' => 'Job code',
                             ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component("components.form.input",[
                                'name' => 'hours',
                                'label' => 'Daily working hours',
                             ])@endcomponent
                        </div>
                        <div class="col-sm-4">
                            @component("components.form.select",[
                                 'items'=> ['full_time'=>'Full time','part_time'=>"Part time"],
                                 'itemsKeyValue'=>true,
                                 'name' => 'type',
                                 'label' => 'Type of Activity',
                             ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component("components.form.input",[
                               'name' => 'description',
                               'label' => 'Description',
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <br>
                        <button type="button"
                                onclick="storeWorkExperienceData(this)"
                                class="btn btn-success waves-effect waves-light btn-block">
                            {{ __("Save And Update") }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        // $('#addWorkExperienceModal').on('shown.bs.modal', function (event) {
            // console.log('11')
            {{--let addEducationModalParent = $("#addEducationModal-body");--}}
            {{--let id = $(event.relatedTarget).data('data-user-id');--}}
            {{--const fullPath = "{{ url('/') }}/api/panel/v1/user/:userId/educations";--}}
            {{--const fullUrl = fullPath.replace(':userId', id);--}}
            {{--console.log(fullUrl)--}}
            {{--addEducationModalParent.find("form").attr('action', fullUrl);--}}
        // });
    </script>
@endpush
