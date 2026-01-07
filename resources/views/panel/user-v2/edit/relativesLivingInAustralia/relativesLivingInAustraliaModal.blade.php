<div class="modal fade"
     id="relativesLivingInAustraliaModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content"
             id="relativesLivingInAustraliaModalBody">
            <div class="modal-header ">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="post" id="relativesLivingInAustraliaModalForm">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row">
                        <div class="col-12 col-md-4 mb-3">
                            <label class="form-label">{{ __("Relative to you") }}</label>
                            <i class="text-danger">*</i>
                            <select class="form-control select2-multiple" id="relation" name="relation"
                                    data-width="100%" data-placeholder="{{__("Choose item")}}">
                                <option value="">{{__("Choose item")}}</option>
                                <option value="spouse">{{__("Spouse")}}</option>
                                <option value="father">{{__("Father")}}</option>
                                <option value="mother">{{__("Mother")}}</option>
                                <option value="brother">{{__("Brother")}}</option>
                                <option value="sister">{{__("Sister")}}</option>
                                <option value="grand_father">{{__("Grand father")}}</option>
                                <option value="grand_mother">{{__("Grand mother")}}</option>
                                <option value="fathers_brother">{{__("Fathers brother")}}</option>
                                <option value="mothers_brother">{{__("Mothers brother")}}</option>
                                <option value="fathers_sister">{{__("Fathers sister")}}</option>
                                <option value="mothers_sister">{{__(("Mothers sister"))}}</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            @component("components.form.input",[
                               'name' => 'first_name',
                               'label' => 'Name',
                               'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            @component("components.form.input",[
                               'name' => 'last_name',
                               'label' => 'Family',
                               'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-lg-4 d-none d-lg-block">
                        </div>
                        <div class="form_location_information row">
                            <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                @component('components.form.select',[
                                     'name'=>'birth_country_id',
                                     'label'=> 'birth country',
                                     'class'=>'country_id',
                                     'onchange'=>'changeCountry(this)'
                                 ])@endcomponent
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                @component('components.form.select',[
                                    'name'=>'birth_state_id',
                                    'label'=> 'Province/state of birth',
                                    'class' =>'state_id',
                                     'onchange'=>'changeState(this)'
                                ])@endcomponent
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                @component('components.form.select',[
                                    'name'=>'birth_city_id',
                                    'label'=> 'City of birth',
                                    'class' =>'city_id',
                                ])@endcomponent
                            </div>
                        </div>
                        <div class="form_location_information row">
                            <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                @component("components.form.input",[
                                   'name' => 'birth_date',
                                   'label' => 'Date of birth',
                                   'type'=>'text',
                                   'class' => 'text-left ltr',
                                   'attributes' => 'data-provide=datepicker dir=ltr',
                                ])@endcomponent
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4 mb-3 d-none">
                                @component('components.form.select',[
                                     'name'=>'country_id',
                                     'label'=> 'country of residence',
                                     'class'=>'country_id',
                                     'id'=>'auFamilyCountryResidence',
                                     'onchange'=>'changeCountry2(this)'
                                 ])@endcomponent
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                @component('components.form.select',[
                                    'name'=>'state_id',
                                    'label'=> 'State of residence',
                                    'class' =>'state_id',
                                     'onchange'=>'changeState2(this)'
                                ])@endcomponent
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                @component('components.form.select',[
                                    'name'=>'city_id',
                                    'label'=> 'City of residence',
                                    'class' =>'city_id',
                                ])@endcomponent
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            @component("components.form.input",[
                              'name' => 'address',
                              'label' => 'Address',
                           ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-6 mb-3">
                            @component("components.form.input",[
                              'name' => 'phone',
                              'label' => 'Phone',
                           ])@endcomponent
                        </div>
                        <div class="col-12 col-sm-6 mb-3">
                            @component("components.form.input",[
                             'name' => 'email',
                             'type' => 'email',
                             'label' => 'Email',
                          ])@endcomponent
                        </div>
                    </div>

                    <div class="col-12 d-flex align-items-end flex-wrap justify-content-end gap-2">
                        <div class="d-inline-block pb-1 pt-3">
                            <button type="button" onclick="SaveRelativesLivingInAustraliaChange()"
                                    class="btn btn-primary waves-effect waves-light text-nowrap">
                                <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
                                {{__('Save changes')}}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>

        let relativesLivingInAustraliaModalParent = $('#relativesLivingInAustraliaModal');
        let relativesLivingInAustraliaID = 0;
        let loadingModal = 'loadingModal';
        let relativesLivingInAustraliaModalFormMode = 'ADD';
        $('#relativesLivingInAustraliaModal').on('shown.bs.modal', function (event) {
            let relativesLivingInAustraliaID = $(event.relatedTarget).data('id');
            resetFormById('relativesLivingInAustraliaModalForm');
            relativesLivingInAustraliaModalParent.find("select").val('').change();
            relativesLivingInAustraliaModalParent.find('#birth_country_id').val(14).change();
            relativesLivingInAustraliaModalParent.find('#auFamilyCountryResidence').val(14).change();
            if (relativesLivingInAustraliaID != 0) {
                relativesLivingInAustraliaModalFormMode = "UPDATE";
                FetchData(relativesLivingInAustraliaID);
            } else {
                relativesLivingInAustraliaModalParent.find("#id").val(0);
                relativesLivingInAustraliaModalFormMode = "ADD";
            }

            function FetchData(id) {
                openLoading(true, loadingModal);
                let element = "";
                let Url = '/api/panel/v1/user/' + UserId + '/australian-families';
                ajaxSender(Url, 'get', 'get', '', function (res) {
                    let item = res.data.filter((item) => item.id == id)[0];
                    relativesLivingInAustraliaModalParent.find('#id').val(item.id);
                    relativesLivingInAustraliaModalParent.find('#relation').val(item.relation).change();
                    relativesLivingInAustraliaModalParent.find('#first_name').val(item.first_name);
                    relativesLivingInAustraliaModalParent.find('#last_name').val(item.last_name);
                    relativesLivingInAustraliaModalParent.find('#birth_date').val(item.birth_date);
                    relativesLivingInAustraliaModalParent.find('#birth_date-alert-text').text(item.birth_date_jalali);
                    relativesLivingInAustraliaModalParent.find('#birth_country_id').val(item.birth_country.id).change();

                    runLocationChanges(
                        item.birth_country?.id,
                        item.birth_state?.id,
                        item.birth_city?.id,
                        relativesLivingInAustraliaModalParent.find('#birth_country_id'),
                        relativesLivingInAustraliaModalParent.find('#birth_state_id'),
                        relativesLivingInAustraliaModalParent.find('#birth_city_id'));


                    runLocationChanges2(
                        14,
                        item.state?.id,
                        item.city?.id,
                        relativesLivingInAustraliaModalParent.find('#auFamilyCountryResidence'),
                        relativesLivingInAustraliaModalParent.find('#state_id'),
                        relativesLivingInAustraliaModalParent.find('#city_id'));

                    relativesLivingInAustraliaModalParent.find('#address').val(item.address);
                    relativesLivingInAustraliaModalParent.find('#phone').val(item.phone);
                    relativesLivingInAustraliaModalParent.find('#email').val(item.email);

                    openLoading(false, loadingModal);
                })
            }
        });


        function SaveRelativesLivingInAustraliaChange()
        {
            openLoading(true,loadingModal)
            let data = new FormData();
            let url = "";
            if (relativesLivingInAustraliaModalFormMode === "ADD") {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/australian-families";
                data.append('_method', "POST");
            } else {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/australian-families/" + relativesLivingInAustraliaModalParent.find("#id").val();
                data.append('_method', "PUT");
            }
            data.append('_token', '{{ csrf_token() }}');
            data.append('relation', relativesLivingInAustraliaModalParent.find('#relation').val());
            data.append('first_name', relativesLivingInAustraliaModalParent.find('#first_name').val());
            data.append('last_name', relativesLivingInAustraliaModalParent.find('#last_name').val());
            data.append('birth_date', relativesLivingInAustraliaModalParent.find('#birth_date').val());
            data.append('birth_country_id', relativesLivingInAustraliaModalParent.find('#birth_country_id').val());
            data.append('birth_state_id', relativesLivingInAustraliaModalParent.find('#birth_state_id').val());
            data.append('birth_city_id', relativesLivingInAustraliaModalParent.find('#birth_city_id').val());
            data.append('state_id', relativesLivingInAustraliaModalParent.find('#state_id').val());
            data.append('city_id', relativesLivingInAustraliaModalParent.find('#city_id').val());
            data.append('address', relativesLivingInAustraliaModalParent.find('#address').val());
            data.append('phone', relativesLivingInAustraliaModalParent.find('#phone').val());
            data.append('email', relativesLivingInAustraliaModalParent.find('#email').val());

            $.ajax({
                url: url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false,loadingModal)
                    relativesLivingInAustraliaModalParent.modal('hide');
                    GetRelativesLivingInAustraliaData();
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false,loadingModal)
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
