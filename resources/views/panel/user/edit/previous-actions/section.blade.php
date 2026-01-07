@push('js')
    <script type="text/template" id="previous-actions">
        <div class="tab-pane previous-actions show active">
            <div class="d-flex align-items-center pt-3 pb-4 justify-content-between">
                <h3 class="fw-bold flex-fill">
                    {{__("Previous actions for visa")}}
                </h3>
                <div>
                    <button class="btn btn-primary" onclick="openNewVisaForm()">
                        <i class="fe-plus"></i>
                        {{ __("Add") }}
                    </button>
                </div>
            </div>
            <div class="row px-0 mx-0">
                <div id="visa-history-card-container" class="row mb-3 mx-0 px-0 "></div>
                <form id="form-prev-visa" class="d-none">
                    <div id="new-visa-rejected-form" class="col-12 form_location_information">
                        <div class="border rounded-3 p-3 mb-3">
                            <div class="row">
                                <div class="col-12 d-flex align-items-center justify-content-between mb-3">
                                    <a href="javascript:void(0);" onclick="closeForm()"
                                       class="d-flex bg-light p-2 rounded-3"><i class="fe-x"></i></a>
                                    <div class="dropdown">
                                        <i class="fe-more-vertical" type="button" id="dropdownMenuButton"
                                           data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <button type="button" class="dropdown-item" onclick="confirmPrevVisa()">
                                                {{__("Delete")}}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mb-4 reject-option">
                                    <label class="form-label">{{__("Has the visa been rejected?")}}</label>
                                    <div class="form-check form-check-inline m-0 p-0">
                                        <label class="form-check-label btn btn-primary py-1 px-3"
                                               for="yes">{{__("Yes")}}
                                            <input class="form-check-input visa-rejected d-none" value="1"
                                                   type="radio" name="has-reject" checked="checked"
                                                   id="yes">
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline m-0 p-0">
                                        <label class="form-check-label btn btn-soft-primary py-1 px-3"
                                               for="no">{{__("No")}}
                                            <input class="form-check-input visa-rejected d-none" value="0"
                                                   type="radio" name="has-reject"
                                                   id="no">
                                        </label>
                                    </div>
                                </div>
                                <div class="row px-0 mx-0">
                                    <div class="col-12 col-lg-3">
                                        @component('components.form.input',[
                                            'object' => NULL,
                                            'name' => 'visa_type',
                                            'label'=>'Type of visa applied for',
                                            'id'=>'visa_type',
                                            'required'=>'required'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        @component('components.form.select',[
                                            'name'=>'country',
                                            'label'=> 'Destination country',
                                            'class'=>'country_id',
                                            'placeholder'=>'choose country',
                                            'id'=>'country-target',
                                            'onchange'=> "changeCountry(this)"
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3 rejected-c">
                                        <label class="form-label">{{__('Reject date')}}</label>
                                        <input type="text" class="form-control mb-4" data-provide="datepicker"
                                               name="rejected_at"
                                               id="rejected_at_prev" dir="ltr">
                                    </div>
                                    <div class="col-12 col-lg-3 not-rejected-c d-none">
                                        @component('components.form.select',[
                                            'name'=>'state',
                                            'label'=> 'Province/state of destination',
                                            'class' =>'state_id',
                                            'placeholder'=>'choose state',
                                            'id'=>'state-target',
                                            'onchange'=> "changeState(this)"
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12 col-lg-3 not-rejected-c d-none">
                                        @component('components.form.select',[
                                            'name'=>'city',
                                            'label'=> 'Destination city',
                                            'class' =>'city_id',
                                            'placeholder'=>'choose city',
                                            'id'=>'city-target',
                                        ])@endcomponent
                                    </div>
                                </div>

                                <div class="row px-0 mx-0">
                                    <div class="col-12 col-lg-4 not-rejected-c d-none">
                                        <label class="form-label">{{ __("Visa receipt date") }}</label>
                                        <input type="text" class="form-control datepicker mb-4" data-provide="datepicker"
                                               name="get_at" id="get_at"
                                               dir="ltr">
                                    </div>
                                    <div class="col-12 col-lg-4 not-rejected-c d-none">
                                        <label
                                            class="form-label">{{ __("Date of arrival in the destination country") }}</label>
                                        <input type="text" class="form-control datepicker mb-4" data-provide="datepicker"
                                               name="enter_country_at" id="enter_country_at"
                                               dir="ltr">
                                    </div>
                                    <div class="col-12 col-lg-4 not-rejected-c d-none">
                                        <label class="form-label">{{ __("Date of exit from destination country") }}</label>
                                        <input type="text" class="form-control datepicker mb-4" data-provide="datepicker"
                                               name="exit_country_at"
                                               id="exit_country_at" dir="ltr">
                                    </div>
                                </div>
                                <div class="col-12 mb-4 not-rejected-c d-none">
                                    <label class="form-label">{{ __("Accompanying family members") }}</label>
                                    <input class="form-control" id="families">
                                </div>
                                <div class="col-12 not-rejected-c d-none">
                                    <label for="travel_reason">{{__("Reason for travel")}}</label>
                                    <textarea class="form-control mb-3"  rows="5" id="travel_reason"></textarea>
                                </div>
                                <div class="col-12 rejected-c">
                                    <label for="reject_reason">{{__("Reason for rejection")}}</label>
                                    <textarea class="form-control mb-3" rows="5" id="reject_reason"></textarea>
                                </div>
                                <div class="col-12 d-flex align-items-end gap-2 justify-content-end">
                                    <div class="d-inline-block">
                                        <button type="button" onclick="savePrevVisaForm()"
                                                class="btn btn-primary waves-effect waves-light">
                                            {{__('Save changes')}}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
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
                            <button type="button" class="btn btn-outline-dark" onclick="$('#myModal').modal('hide')"
                                    data-dismiss="modal">{{__("Close")}}
                            </button>
                            <button type="button" class="btn btn-danger"
                                    onclick="deletePrevVisa()">{{__("Yes")}}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </script>

    <script>
        let prevVisaMode = "";
        let VisaID = 0;

        function confirmPrevVisa(id) {
            if (id) {
                VisaID = id
            }
            if (prevVisaMode === "add") {
                closeForm();
            } else if (prevVisaMode === "update") {
                $('#myModal').modal('show');
            }
        }

        function confirmPrevVisaList(id) {
            event.stopPropagation();
            if (id) {
                VisaID = id
            }
            $('#myModal').modal('show');
        }

        function deletePrevVisa() {
            loading(1);
            let url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/visa-histories/" + VisaID;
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
                    $('#myModal').modal('hide');
                    resetAndCloseForm($('form#form-prev-visa'));
                    getPreviousActionsData();
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        $('#myModal').modal('hide');
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function selectRadioButton() {
            bgRadioButton();
            const isRejected = getRadioCheckedValue();
            if (isRejected == "1") {
                $('form#form-prev-visa').find('.rejected-c').removeClass('d-none');
                $('form#form-prev-visa').find('.not-rejected-c').addClass('d-none');
            } else {
                $('form#form-prev-visa').find('.rejected-c').addClass('d-none');
                $('form#form-prev-visa').find('.not-rejected-c').removeClass('d-none');
            }
            $('form#form-prev-visa').find('.form-check-input').on('change', function () {
                bgRadioButton();
                const isRejected = getRadioCheckedValue();
                if (isRejected == "1") {
                    $('form#form-prev-visa').find('.rejected-c').removeClass('d-none');
                    $('form#form-prev-visa').find('.not-rejected-c').addClass('d-none');
                } else {
                    $('form#form-prev-visa').find('.rejected-c').addClass('d-none');
                    $('form#form-prev-visa').find('.not-rejected-c').removeClass('d-none');
                }
            })
        }

        function getRadioCheckedValue() {
            let oRadio = $('form#form-prev-visa').find('.form-check-input');
            for (let i = 0; i < oRadio.length; i++) {
                if (oRadio[i].checked) {
                    return oRadio[i].value;
                }
            }
        }

        function bgRadioButton() {
            let radio = $('form#form-prev-visa').find('.form-check-input');
            for (const radioElement of radio) {
                if (radioElement.checked) {
                    $(radioElement).parent().addClass('btn-primary').removeClass('btn-soft-primary');
                } else {
                    $(radioElement).parent().removeClass('btn-primary').addClass('btn-soft-primary');
                }
            }
        }

        function savePrevVisaForm() {
            loading(1);
            let url = "";
            if (prevVisaMode === "add") {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/visa-histories";
            } else if (prevVisaMode === "update") {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/visa-histories/" + VisaID;
            }
            let data = new FormData();
            const isRejected = getRadioCheckedValue();
            if (isRejected == "0") {
                data.append('is_rejected', getRadioCheckedValue());
                data.append('visa_type', $('form#form-prev-visa').find('#visa_type').val());
                if ($('form#form-prev-visa').find('select[name="country"]').val()) {
                    data.append('country_id', $('form#form-prev-visa').find('select[name="country"]').val());
                } else {
                    data.append('country_id', '');
                }
                if ($('form#form-prev-visa').find('select[name="state"]').val()) {
                    data.append('state_id', $('form#form-prev-visa').find('select[name="state"]').val());
                } else {
                    data.append('state_id', '');
                }
                if ($('form#form-prev-visa').find('select[name="city"]').val()) {
                    data.append('city_id', $('form#form-prev-visa').find('select[name="city"]').val());
                } else {
                    data.append('city_id', '');
                }
                data.append('get_at', $('form#form-prev-visa').find('#get_at').val());
                data.append('enter_country_at', $('form#form-prev-visa').find('#enter_country_at').val());
                data.append('exit_country_at', $('form#form-prev-visa').find('#exit_country_at').val());
                data.append('travel_reason', $('form#form-prev-visa').find('#travel_reason').val());
                data.append('families', $('form#form-prev-visa').find('#families').val());
                prevVisaMode === "add" ? data.append('_method', "POST") : data.append('_method', "PUT");
                data.append('_token', '{{ csrf_token() }}');
            } else {
                data.append('is_rejected', getRadioCheckedValue());
                data.append('visa_type', $('form#form-prev-visa').find('#visa_type').val());
                if ($('form#form-prev-visa').find('select[name="country"]').val()) {
                    data.append('country_id', $('form#form-prev-visa').find('select[name="country"]').val());
                } else {
                    data.append('country_id', '');
                }
                data.append('rejected_at', $('form#form-prev-visa').find('#rejected_at_prev').val());
                data.append('reject_reason', $('form#form-prev-visa').find('#reject_reason').val());
                prevVisaMode === "add" ? data.append('_method', "POST") : data.append('_method', "PUT");
                data.append('_token', '{{ csrf_token() }}');
            }

            $.ajax({
                url: url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    resetAndCloseForm($('form#form-prev-visa'));
                    getPreviousActionsData();
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function resetForm() {
            $('form#form-prev-visa').find('#no').removeAttr('checked');
            $('form#form-prev-visa').find('#yes').attr('checked', 'checked');
            bgRadioButton();
            $('form#form-prev-visa').find('#families').val("").change();
            $('form#form-prev-visa').find('.country_id').val("").change();
            $('form#form-prev-visa').find('.state_id').html('');
            $('form#form-prev-visa').find('.city_id').html('');
            $('form#form-prev-visa')[0].reset();
        }

        function closeForm() {
            $("#visa-history-card-container").find("[class*=prev-visa-box-]").removeClass('shadow border-dark');
            $('form#form-prev-visa').addClass('d-none');
        }

        function resetAndCloseForm() {
            resetForm();
            closeForm();
        }

        function getPreviousActionsData() {
            loading(1);
            let element = '';
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/visa-histories';
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let visaHistoryData = res.data;
                visaHistoryData.forEach((item) => {
                    element += `
                     <div class="mb-2 cursor-pointer" onclick="EditVisaCard(${item.id})">
                        <div class="border d-flex flex-column justify-content-between rounded-3 p-3 bg-light shadow-hover prev-visa-box-${item.id}" style="min-height:143px">
                            <div class="mb-2 d-flex align-items-center justify-content-between">
                                <div class="fw-semibold text-dark my-0 py-1 text-truncate w-100 text-nowrap d-flex gap-1 align-items-center" style="font-size:18px">
                                    <div>${item.visa_type}</div>
                                    <div>${item.country?.full_name ? '-' : ''}</div>
                                    <div class="fw-normal fs-5">${item.country?.full_name ? item.country?.full_name : ''}</div>
                                    <div>
                                    ${item.is_rejected ?
                                        `<div style="font-size:14px;margin:0 5px" class="text-muted fw-normal d-flex align-items-center gap-1">
                                            <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                                            <span>{{__("Is rejected")}}</span>
                                        </div>`: ''}
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-end">
                                <div class="d-flex align-items-start flex-wrap justify-content-start" style="gap: 20px 30px; min-height:40px">
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Province/state")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${item.state?.full_name || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("City")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${item.city?.full_name || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Visa receipt date")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">
                                            ${item.get_at ? item.get_at : ''}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Entry date")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${item.enter_country_at || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Date of departure")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${item.exit_country_at || ''}</div>
                                    </div>
                                    <div>
                                        <div class="text-muted text-nowrap" style="font-size:12px">{{__("Date of rejection")}}</div>
                                        <div class="text-dark text-nowrap" style="font-size:16px">${item.rejected_at || ''}</div>
                                    </div>
                                </div>
                                <div class="d-flex gap-1 align-items-center">
                                   <div><img src="/assets/images/icon/pen.svg"></div><div class="d-flex"></div>
                                   <div class="dropdown">
                                        <i class="fe-more-vertical p-1" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                           aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false">
                                        </i>
                                       <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                           <button type="button" class="dropdown-item" onclick="confirmPrevVisaList(${item.id})">
                                                {{__("Delete")}}
                                           </button>
                                       </div>
                                   </div>
                                </div>
                            </div>
                        </div>
                     </div>`
                })
                ContentSectionMoreInformation.find("#visa-history-card-container").html(element);
                loading(-1);
            })
            ContentSectionMoreInformation.find('.visa-rejected').change(function () {
                changeChecked(this);
            });
        }

        function changeChecked(ele) {
            $(ele).parent().removeClass('btn-soft-primary');
            $(ele).parent().addClass('btn-primary');
        }

        function EditVisaCard(id) {
            loading(1);
            VisaID = id;
            prevVisaMode = "update";
            resetForm();
            $("#visa-history-card-container").find("[class*=prev-visa-box]").removeClass('shadow border-dark');
            $("#visa-history-card-container").find(`.prev-visa-box-${id}`).addClass('shadow border-dark');
            $('form#form-prev-visa').addClass('d-none');
            $('form#form-prev-visa').removeClass('d-none');
            window.scrollTo(0, $("form#form-prev-visa").position().top + 55);
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/visa-histories';
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let visaHistoryData = res.data;
                visaHistoryData.forEach((item) => {
                    if (item.id == id) {
                        if (item.is_rejected) {
                            $('form#form-prev-visa').find('#yes').attr('checked', 'checked');
                            bgRadioButton();
                            selectRadioButton();
                            item.visa_type && $('form#form-prev-visa').find('#visa_type').val(item.visa_type);
                            item.country && $('form#form-prev-visa').find('#country-target').val(item.country.id).change();
                            item.rejected_at && $('form#form-prev-visa').find('#rejected_at_prev').val(item.rejected_at);
                            item.reject_reason && $('form#form-prev-visa').find('#reject_reason').val(item.reject_reason);
                        } else {
                            $('form#form-prev-visa').find('#no').attr('checked', 'checked');
                            bgRadioButton();
                            selectRadioButton();
                            item.visa_type && $('form#form-prev-visa').find('#visa_type').val(item.visa_type);
                            runLocationChanges(item.country?.id, item.state?.id, item.city?.id, $('form#form-prev-visa').find('#country-target'), $('form#form-prev-visa').find('#state-target'), $('form#form-prev-visa').find('#city-target'));
                            item.get_at && $('form#form-prev-visa').find('#get_at').val(item.get_at);
                            item.enter_country_at && $('form#form-prev-visa').find('#enter_country_at').val(item.enter_country_at);
                            item.exit_country_at && $('form#form-prev-visa').find('#exit_country_at').val(item.exit_country_at);
                            item.families && $('form#form-prev-visa').find('#families').val(item.families);
                            item.travel_reason && $('form#form-prev-visa').find('#travel_reason').val(item.travel_reason);
                        }
                    }
                })
                loading(-1);
            })
        }

        function openNewVisaForm() {
            prevVisaMode = "add";
            resetForm();
            selectRadioButton();
            $("#visa-history-card-container").find("[class*=prev-visa-box-]").removeClass('shadow border-dark');
            $('form#form-prev-visa').addClass('d-none');
            $('form#form-prev-visa').removeClass('d-none');
            window.scrollTo(0, $("form#form-prev-visa").offset().top - 140);
            runLocationChanges();
        }

    </script>
@endpush

