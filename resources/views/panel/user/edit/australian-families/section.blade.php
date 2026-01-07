<div class="dropdown">
    <button onclick="openAuFamily()" type="button"
            class="btn btn-sm btn-light border border-2 rounded-3 waves-effect d-flex align-items-center gap-1 d-none"
            id="dropdownAuFamily" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fa fa-users" style="font-size: 18px"></i>
        {{__('Australian families')}}
        <span id="au-family-badg"></span>
    </button>
    <div class="dropdown-menu dropdown-menu-lg pb-1 px-3 py-2" id="auFamilyPrimaryModal" style="width:300px"
         aria-labelledby="dropdownAuFamily" onclick="event.stopPropagation()">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h5 class="fw-semibold">{{__('Relatives living in Australia')}}</h5>
            <button onclick="openAuFamilyModal()" type="button"
                    class="btn btn-sm btn-soft-primary waves-effect waves-light" data-bs-toggle="modal"
                    data-bs-target="#scrollable-modal">
                <i class="fe-plus mt-1"></i>
            </button>
        </div>
        <div id="auFamilyContainer"></div>
    </div>
</div>

<div class="modal fade" id="scrollable-modal" role="dialog"
     aria-labelledby="scrollableModalTitle" aria-hidden="true">
    <form id="formAuFamily">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content  p-2" onClick="event.stopPropagation()">
                <div class="modal-header">
                    <h4 class="modal-title" id="uFamilyModalTitle">{{__('Add a relative living in Australia')}}</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">{{ __("Relative to you") }}</label>
                            <i class="text-danger">*</i>
                            <select class="form-control select2-multiple" id="auFamilyRelative"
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
                        <div class="col-6 d-none d-md-block"></div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            <label class="fw-normal"
                                   for="name">{{__("Name")}}
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="auFamilyName"
                                   name="name"
                            >
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            <label class="fw-normal"
                                   for="family">{{__("Family")}}
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="auFamilyFamily"
                                   name="family"
                            >
                        </div>
                        <div class="col-lg-4 d-none d-lg-block">
                        </div>
                        <div class="form_location_information row">
                            <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                @component('components.form.select',[
                                     'name'=>'country_id',
                                     'label'=> 'birth country',
                                     'class'=>'country_id',
                                     'id'=>"auFamilyCountry",
                                     'onchange'=>'changeCountry(this)'
                                 ])@endcomponent
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                @component('components.form.select',[
                                    'name'=>'state_id',
                                    'label'=> 'Province/state of birth',
                                    'class' =>'state_id',
                                    'id'=>"auFamilyState",
                                     'onchange'=>'changeState(this)'
                                ])@endcomponent
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                @component('components.form.select',[
                                    'name'=>'city_id',
                                    'label'=> 'City of birth',
                                    'class' =>'city_id',
                                    'id'=>"auFamilyCity",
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
                                   'id'=>'auFamilyBirthDate',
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
                                    'id'=>'auFamilyStateResidence',
                                     'onchange'=>'changeState2(this)'
                                ])@endcomponent
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                @component('components.form.select',[
                                    'name'=>'city_id',
                                    'label'=> 'City of residence',
                                    'class' =>'city_id',
                                    'id'=>'auFamilyCityResidence',
                                ])@endcomponent
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="fw-normal"
                                   for="address">{{__("Address")}}
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="auFamilyAddress"
                                   name="address"
                            >
                        </div>
                        <div class="col-12 col-sm-6 mb-3">
                            <label class="fw-normal"
                                   for="phone">{{__("Phone")}}
                            </label>
                            <input type="number"
                                   class="form-control"
                                   id="auFamilyPhone"
                                   name="phone"
                            >
                        </div>
                        <div class="col-12 col-sm-6 mb-3">
                            <label class="fw-normal"
                                   for="email">{{__("Email")}}
                            </label>
                            <input type="email"
                                   class="form-control"
                                   id="auFamilyEmail"
                                   name="email"
                            >
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="saveAuFamilyModal()"
                            class="btn btn-primary">{{__('Save changes')}}</button>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="auFamilymyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
            </div>
            <div class="modal-body">
                {{__("Are you sure?")}}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-dark" onclick="$('#auFamilymyModal').modal('hide')"
                        data-dismiss="modal">{{__("Close")}}
                </button>
                <button type="button" class="btn btn-danger" onclick="deleteAuFamily()">{{__("Yes")}}</button>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        let AustralianFamilyId = 0;
        let AuFamilyMode = "add";

        function openAuFamilyModal() {
            AuFamilyMode = "add";
            $('#uFamilyModalTitle').html('{{__('Add a relative living in Australia')}}')
            runLocationChanges();
            runLocationChanges2(14);
            // runLocationChanges(14, 0, 0,0,$('#auFamilyStateResidence'),$('#auFamilyCityResidence'));
            $("form#formAuFamily").find("select#auFamilyCountryResidence").val(14).change();
            $('form#formAuFamily')[0].reset();
            $('form#formAuFamily').find('.alert-text-input').text('');
            $('#auFamilyCountry').val("").change();
            $('#auFamilyState').html('');
            $('#auFamilyCity').html('');
            $('#auFamilyRelative').val("").change();
            $('#auFamilyCityResidence').html('');
        }

        function editAuFamily(id) {
            AustralianFamilyId = id;
            AuFamilyMode = "edit";
            $('#scrollable-modal').modal('show');
            $('#uFamilyModalTitle').html('{{__('Edit a relative living in Australia')}}')
            loading(1);
            let element = "";
            let Url = '/api/panel/v1/user/' + UserId + '/australian-families';
            ajaxSender(Url, 'get', 'get', '', function (res) {
                let auFamilyData = res.data;
                auFamilyData.forEach((item) => {
                    if (item.id == id) {
                        item.relation && $('#auFamilyRelative').val(item.relation).change();
                        $('#auFamilyRelative').trigger('change');
                        item.first_name && $('#auFamilyName').val(item.first_name);
                        item.last_name && $('#auFamilyFamily').val(item.last_name);
                        item.birth_date && $('#auFamilyBirthDate').val(item.birth_date);
                        item.birth_date_jalali && $('#auFamilyBirthDate-alert-text').text(item.birth_date_jalali);
                        item.birth_country && $('#auFamilyCountry').val(item.birth_country.id).change();
                        runLocationChanges(item.birth_country?.id, item.birth_state?.id, item.birth_city?.id,
                            $('#auFamilyCountry'), $('#auFamilyState'), $('#auFamilyCity'));
                        runLocationChanges2(14, item.state?.id, item.city?.id,
                            $('#auFamilyCountryResidence'), $('#auFamilyStateResidence'), $('#auFamilyCityResidence'));
                        item.address && $('form#formAuFamily').find('#auFamilyAddress').val(item.address);
                        item.phone && $('form#formAuFamily').find('#auFamilyPhone').val(item.phone);
                        item.email && $('form#formAuFamily').find('#auFamilyEmail').val(item.email);
                    }
                })
                loading(-1);
            })
        }

        function openAuFamily() {
            loading(1);
            let element = "";
            let Url = '/api/panel/v1/user/' + UserId + '/australian-families';
            ajaxSender(Url, 'get', 'get', '', function (res) {
                let auFamilyData = res.data;
                if (auFamilyData.length) {
                    auFamilyData.forEach((item) => {
                        element += `<div
                                    class="d-flex align-items-center justify-content-between bg-light rounded-3 px-3 py-2 mb-2">
                                    <div>
                                        <h5 class="fw-semibold mb-1 mt-0">
                                        ${
                            item.relation === "father" ? "{{__("Father")}}"
                                : item.relation === "mother" ? "{{__("Mother")}}"
                                    : item.relation === "brother" ? "{{__("Brother")}}"
                                        : item.relation === "sister" ? "{{__("Sister")}}"
                                            : item.relation === "grand_father" ? "{{__("Grand father")}}"
                                                : item.relation === "grand_mother" ? "{{__("Grand mother")}}"
                                                    : item.relation === "fathers_brother" ? "{{__("Fathers brother")}}"
                                                        : item.relation === "mothers_brother" ? "{{__("Mothers brother")}}"
                                                            : item.relation === "fathers_sister" ? "{{__("Fathers sister")}}"
                                                                : item.relation === "mothers_sister" ? "{{__("Mothers sister")}}" : ""}
                                        </h5>
                                        <h6 class="my-0">${item.city?.full_name}</h6>
                                    </div>
                                    <div class="dropdown dropstart">
                                        <i class="fe-more-vertical" type="button" id="dropdownMenuButton"
                                       data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
                                        <div class="dropdown-menu" id="dropdownMenuButtonItem" aria-hidden="true" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" data-bs-dismiss="dropdown" href="#" onclick="editAuFamily(${item.id})">{{__('Edit')}}</a>
                                            <a class="dropdown-item" data-bs-dismiss="dropdown" href="#" onclick="showDeleteAufamilyModal(${item.id})">{{__('Delete')}}</a>
                                        </div>
                                    </div>
                                </div>`
                    })
                    $('#auFamilyContainer').html(element);
                    loading(-1);
                } else {
                    let defaultEle = `
                        <h5 class="p-2 w-100 text-center text-muted">
                            {{__('Nothing found')}}
                    </h5>`
                    $('#auFamilyContainer').html(defaultEle);
                    loading(-1);
                }
            })
        }

        function saveAuFamilyModal() {
            loading(1);
            let data = new FormData();
            let url = "";
            if (AuFamilyMode === "add") {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/australian-families";
                data.append('_method', "POST");
                data.append('_token', '{{ csrf_token() }}');
            } else {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/australian-families/" + AustralianFamilyId;
                data.append('_method', "PUT");
                data.append('_token', '{{ csrf_token() }}');
            }
            data.append('relation', $('form#formAuFamily').find('#auFamilyRelative').val());
            data.append('first_name', $('form#formAuFamily').find('#auFamilyName').val());
            data.append('last_name', $('form#formAuFamily').find('#auFamilyFamily').val());
            data.append('birth_date', $('form#formAuFamily').find('#auFamilyBirthDate').val());
            data.append('birth_country_id', $('form#formAuFamily').find('#auFamilyCountry').val());
            data.append('birth_state_id', $('form#formAuFamily').find('#auFamilyState').val());
            data.append('birth_city_id', $('form#formAuFamily').find('#auFamilyCity').val());
            data.append('state_id', $('form#formAuFamily').find('#auFamilyStateResidence').val());
            data.append('city_id', $('form#formAuFamily').find('#auFamilyCityResidence').val());
            data.append('address', $('form#formAuFamily').find('#auFamilyAddress').val());
            data.append('phone', $('form#formAuFamily').find('#auFamilyPhone').val());
            data.append('email', $('form#formAuFamily').find('#auFamilyEmail').val());

            $.ajax({
                url: url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    $('form#formAuFamily')[0].reset();
                    $('#auFamilyCountry').val("").change();
                    $('#auFamilyCountry').trigger('change');
                    $('#scrollable-modal').modal('hide');
                    openAuFamily();
                    getIdentityInformationData();
                    loading(-1);
                    flash(response.message, 'success');
                    if($('#more-information').find('further-information')){
                        FurtherInformationRelativesLivingInAustralia()
                    }
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function showDeleteAufamilyModal(id) {
            AustralianFamilyId = id;
            $('#auFamilymyModal').modal('show');
        }

        function deleteAuFamily() {
            loading(1);
            let url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/australian-families/" + AustralianFamilyId
            let data = new FormData;
            data.append('_token', '{{ csrf_token() }}');
            data.append('_method', "DELETE");
            $.ajax({
                url: url,
                type: 'delete',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    $('#auFamilymyModal').modal('hide');
                    getIdentityInformationData();
                    loading(-1);
                    flash(response.message, 'success');
                    if($('#more-information').find('further-information')){
                        FurtherInformationRelativesLivingInAustralia()
                    }
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        $('#scrollable-modal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush

