@push('css')
    <style>
        .label-section{
            position: absolute;
            left: -24px;
            padding: 7px;
            display: block;
            width: 28px !important;
            background: #f2f2f2;
            height: 28px !important;
            border-top: 1px solid #dad9d9;
            border-bottom: 1px solid #dad9d9;
            border-right: 1px solid #dad9d9;
            border-top-right-radius: 5px;
            border-bottom-right-radius: 5px;
            font-size: 10px;
            display: flex;
        }
    </style>
@endpush

<div class="card pt-4" id="form80Body" >
    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" id="Part_A" dir="ltr">
       <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">Part A – Applicant details <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative mb-4">
            <div class="label-section">1</div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">First name</label>
                <p class="fw-bold text-secondary first_name"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Last name</label>
                <p class="fw-bold text-secondary last_name"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Sex</label>
                <p class="fw-bold text-secondary sex"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Date of birth</label>
                <p class="fw-bold text-secondary date_of_birth"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Country</label>
                <p class="fw-bold text-secondary country"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">State/Province/Region</label>
                <p class="fw-bold text-secondary state"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Town/City</label>
                <p class="fw-bold text-secondary city"></p>
            </div>
        </div>
        <div class="row position-relative mb-3">
            <div class="label-section">2</div>
            <div class="col-12">
                <div class="d-flex justify-content-start align-items-center">
                    <p class="fw-bold text-secondary m-0 other_names">Have different other names:</p>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="other_names_yes" value="option1">
                        <label class="m-0" for="other_names_yes">Yes</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="other_names_no" value="option2">
                        <label class="m-0" for="other_names_no">No</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="other_names_list mb-4"></div>

        <div class="row position-relative mb-3">
            <div class="label-section">3</div>
            <div class="col-12">
                <div class="d-flex justify-content-start align-items-center">
                    <p class="fw-bold text-secondary m-0 have_different_date_of_birth">Have different date of birth:</p>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="have_different_date_of_birth_yes" value="option1">
                        <label class="m-0" for="have_different_date_of_birth_yes">Yes</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="have_different_date_of_birth_no" value="option2">
                        <label class="m-0" for="have_different_date_of_birth_no">No</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="have_different_date_of_birth_list mb-4"></div>

        <div class="row position-relative mb-3">
            <div class="label-section">4</div>
            <div class="col-12">
                <div class="d-flex justify-content-start align-items-center">
                    <p class="fw-bold text-secondary m-0 currently_have_permanent_residency">Currently have permanent residency:</p>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="currently_have_permanent_residency_yes" value="option1">
                        <label class="m-0" for="currently_have_permanent_residency_yes">Yes</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="currently_have_permanent_residency_no" value="option2">
                        <label class="m-0" for="currently_have_permanent_residency_no">No</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="currently_have_permanent_residency_list"></div>

    </div>

    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" id="Part_B" dir="ltr">
       <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">Part B – Passport Details <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative mb-3">
            <div class="label-section">5</div>
            <div class="col-12 mb-3">
                <div class="d-flex justify-content-start align-items-center">
                    <p class="fw-bold text-secondary m-0 other_names">Have current passport:</p>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="have_current_passport_yes" value="option1">
                        <label class="m-0" for="have_current_passport_yes">Yes</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="have_current_passport_no" value="option2">
                        <label class="m-0" for="have_current_passport_no">No</label>
                    </div>
                </div>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Current passport number</label>
                <p class="fw-bold text-secondary current_passport_number"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Current date of expiry</label>
                <p class="fw-bold text-secondary current_date_of_expiry"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Nationality</label>
                <p class="fw-bold text-secondary nationality"></p>
            </div>

        </div>
        <div class="row position-relative">
            <div class="label-section">6</div>
            <div class="col-12 mb-3">
                <div class="d-flex justify-content-start align-items-center">
                    <p class="fw-bold text-secondary m-0 other_names">Have a previous passport:</p>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="have_a_previous_passport_yes" value="option1">
                        <label class="m-0" for="have_a_previous_passport_yes">Yes</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="have_a_previous_passport_no" value="option2">
                        <label class="m-0" for="have_a_previous_passport_no">No</label>
                    </div>
                </div>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Passport number</label>
                <p class="fw-bold text-secondary old_passport_number"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Country</label>
                <p class="fw-bold text-secondary old_passport_country"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Date of issue</label>
                <p class="fw-bold text-secondary old_passport_date_of_issue"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Date of expiry</label>
                <p class="fw-bold text-secondary old_passport_date_of_expiry"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">First name (as per passport)</label>
                <p class="fw-bold text-secondary first_name_per_passport"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Last name (as per passport)</label>
                <p class="fw-bold text-secondary last_name_per_passport"></p>
            </div>

        </div>

    </div>

    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" id="Part_C" dir="ltr">
       <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">Part C – Identity Documents <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative">
            <div class="label-section">7</div>
            <div class="col-12 mb-3">
                <div class="d-flex justify-content-start align-items-center">
                    <p class="fw-bold text-secondary m-0 have_or_had_national_identity_documents_or_numbers">Have or had national identity documents or numbers:</p>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="have_or_had_national_identity_documents_or_numbers_yes" value="option1">
                        <label class="m-0" for="have_or_had_national_identity_documents_or_numbers_yes">Yes</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="have_or_had_national_identity_documents_or_numbers_no" value="option2">
                        <label class="m-0" for="have_or_had_national_identity_documents_or_numbers_no">No</label>
                    </div>
                </div>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Type of identification document</label>
                <p class="fw-bold text-secondary type_of_identification_document"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Country of issue</label>
                <p class="fw-bold text-secondary country_of_issue"></p>
            </div>
            <div class="col-3  ">
                <label class="mb-0 text-muted">Identification number shown</label>
                <p class="fw-bold text-secondary identification_number_shown"></p>
            </div>

        </div>
    </div>

    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" id="Part_D" dir="ltr">
        <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">Part D – Address and contact details <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative mb-4">
            <div class="label-section">8</div>
            <div class="col-6  ">
                <label class="mb-0 text-muted">Email address</label>
                <p class="fw-bold text-secondary email_address"></p>
            </div>
            <div class="col-6  ">
                <label class="mb-0 text-muted">Mobile</label>
                <p class="fw-bold text-secondary mobile"></p>
            </div>
        </div>
        <div class="address_history_list"></div>
    </div>

    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" id="Part_F" dir="ltr">
        <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">Part F – Employment <span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative mb-4">
            <div class="label-section">9</div>
            <div class="col-12  ">
                <p class="fw-bold text-secondary">Details of all employment and unemployment</p>
            </div>

        </div>
        <div class="details_of_all_employment_list"></div>
    </div>

    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" id="Part_H" dir="ltr">
        <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">Part H – Proposed travel or Further stay details<span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative mb-3">
            <div class="label-section">10</div>
            <div class="col-12">
                <div class="d-flex justify-content-start align-items-center">
                    <p class="fw-bold text-secondary m-0 other_names">Is currently in Australia:</p>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="is_currently_in_australia_yes" value="option1">
                        <label class="m-0" for="is_currently_in_australia_yes">Yes</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="is_currently_in_australia_no" value="option2">
                        <label class="m-0" for="is_currently_in_australia_no">No</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="australia_addresses_list"></div>

    </div>

    <div class="card-body border rounded-3 mx-3 my-4 pt-5 px-4 position-relative" id="Part_Q" dir="ltr">
        <h3 class="position-absolute bg-white px-2 py-2 border rounded-3 title" style="left: 25px; top: -35px;">Part Q – Associated people<span class="loading d-none"><x-spinner-15px color="text-primary"/></span></h3>
        <div class="row position-relative mb-3">
            <div class="label-section">11</div>
            <div class="col-12">
                <div class="d-flex justify-content-start align-items-center">
                    <p class="fw-bold text-secondary m-0 other_names">Have personal contacts in Australia:</p>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="have_personal_contacts_in_australia_yes" value="option1">
                        <label class="m-0" for="have_personal_contacts_in_australia_yes">Yes</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="have_personal_contacts_in_australia_no" value="option2">
                        <label class="m-0" for="have_personal_contacts_in_australia_no">No</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="personal_contacts_list mb-4"></div>
        <div class="row position-relative mb-3">
            <div class="label-section">12</div>
            <div class="col-12">
                <div class="d-flex justify-content-start align-items-center">
                    <p class="fw-bold text-secondary m-0 other_names">Family members:</p>
                </div>
            </div>
        </div>
        <div class="family_members_list"></div>

    </div>

</div>


@push('js')
    <script>


        // let UserForm80Parent = $("#UserForm80");
        let form80BodyParent = $("#form80Body");
        $(document).ready(function () {
            setTimeout(function() {
                getFormEightyData();
            }, 1000);

        });

        function getFormEightyData(){
            let URL = '{{ url('/') }}/api/panel/v1/user/' + UserId+'/form-eighty';
            openLoading(true);
            ajaxSender(URL,'get','get','',function (res){
                let data = res.data;
                SetDataPartA(data.a);
                SetDataPartB(data.b);
                SetDataPartC(data.c);
                SetDataPartD(data.d);
                SetDataPartF(data.f);
                SetDataPartH(data.h);
                SetDataPartQ(data.q);
                openLoading(false);
            });




            function SetDataPartQ(data){
                let parentQ = form80BodyParent.find("#Part_Q");
                if(data.have_personal_contacts_in_australia == true){
                    parentQ.find('#have_personal_contacts_in_australia_yes').prop("checked",true);
                    parentQ.find('#have_personal_contacts_in_australia_no').prop("checked",false);
                } else{
                    parentQ.find('#have_personal_contacts_in_australia_yes').prop("checked",false);
                    parentQ.find('#have_personal_contacts_in_australia_no').prop("checked",true);
                }
                parentQ.find(".personal_contacts_list").html(generatePersonalContactsList(data.personal_contacts??[]));
                parentQ.find(".family_members_list").html(generateFamilyMembersList(data.family_members??[]));

                function generatePersonalContactsList(data){
                    if(data.length == 0) return '';
                    let row = '';
                    data.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(item){
                        return `<div class="row bg-light border rounded-3 p-2 mb-2 ribbon-box">
                                    ${LabelValue('Relation',item?.relation)}
                                    ${LabelValue('First name',item?.first_name)}
                                    ${LabelValue('Last name',item?.last_name)}
                                    ${LabelValue('Birth date',item?.birth_date)}
                                    ${LabelValue('Birth country',item?.birth_country?.full_name)}
                                    ${LabelValue('Birth state',item?.birth_state?.full_name)}
                                    ${LabelValue('Birth city',item?.birth_city?.full_name)}
                                    ${LabelValue('Phone',item.phone)}
                                    ${LabelValue('Email',item.email)}
                                    ${LabelValue('City',item?.city?.full_name)}
                                    ${LabelValue('State',item?.state?.full_name)}
                                    ${LabelValue('Address',item?.address,'col-12')}
                                    ${LabelValue('City of company',item?.job_city)}
                                    ${LabelValue('State of company',item?.job_state)}
                                    ${LabelValue('Postal code company',item?.job_postal_code)}
                                </div>`;

                    }
                }

                function generateFamilyMembersList(data){
                    if(data.length == 0) return '';
                    let row = '';
                    data.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(item){
                        return `<div class="row bg-light border rounded-3 p-2 mb-2 ribbon-box">
                                    ${LabelValue('Relation',item?.relative)}
                                    ${LabelValue('First name',item?.first_name)}
                                    ${LabelValue('Last name',item?.last_name)}
                                    ${LabelValue('Birth date',item?.date_of_birth)}
                                    ${LabelValue('Birth country',item?.country_of_birth?.name)}
                                    ${LabelValue('Birth state',item?.state_of_birth?.name)}
                                    ${LabelValue('Birth city',item?.city_of_birth?.name)}
                                    ${LabelValue('Phone',item?.phone_number)}
                                    ${LabelValue('Email',item?.email,'col-6')}
                                    ${LabelValue('Passport number',item?.passport_number,'col-6')}
                                    ${LabelValue('Country of current residence',item?.country_of_residence?.name,'col-4')}
                                    ${LabelValue('City/Town of current residence',item?.city_of_residence?.name,'col-4')}
                                    ${LabelValue('State/Province of current residence',item?.state_of_residence?.name,'col-4')}
                                    <div class="col-12">${GenerateCertificateChanges(item?.certificate_changes??[])}</div>
                                    <div class="col-12">${GenerateCitizenship(item?.citizenship??[])}</div>
                                </div>`;

                        function GenerateCitizenship(data){
                            if(data.length == 0) return '';

                            let row = '<div class="row bg-white border rounded-3 p-2 mb-2">';
                            row += '<div class="col-12 fw-bold mb-2">Citizenship history</div>';
                            row += '<div class="col-12">';
                            // row += data.map((item) => generateRow(item));
                            $.each(data,function (key,item){
                                row += `<div class="row px-2 py-0 border-bottom pt-2 ">
                                            ${LabelValue('Country', item?.country?.name)}
                                            ${LabelValue('Start date', item?.show_start_date)}
                                            ${LabelValue('End date', item?.show_end_date)}
                                        </div>`;
                            })
                            row += '</div>';
                            row += '</div>';
                            return row;
                        }

                        function GenerateCertificateChanges(data){
                            if(data.length == 0) return '';
                            let row = '';
                            data.map((item) => row += generateRow(item));
                            return row;
                            function generateRow(item) {
                                return `<div class="row bg-white border rounded-3 p-2 mb-2 ribbon-box">
                                            <div class="fw-bold mb-2">${item?.type.replaceAll('_',' ')}</div>
                                            ${LabelValue('Before Change', item?.old)}
                                            ${LabelValue('After change', item?.new)}
                                            ${LabelValue('Change at', item?.show_change_at)}
                                            ${LabelValue('Description', item?.description)}
                                        </div>`;
                            }
                        }
                    }
                }


            }

            function SetDataPartH(data){
                let parentH = form80BodyParent.find("#Part_H");
                if(data.is_currently_in_australia == true){
                    parentH.find('#is_currently_in_australia_yes').prop("checked",true);
                    parentH.find('#is_currently_in_australia_no').prop("checked",false);
                } else{
                    parentH.find('#is_currently_in_australia_yes').prop("checked",false);
                    parentH.find('#is_currently_in_australia_no').prop("checked",true);
                }
                parentH.find(".australia_addresses_list").html(generateAustraliaAddressesList(data.australia_addresses??[]));

                function generateAustraliaAddressesList(data){
                    if(data.length == 0) return '';
                    let row = '';
                    data.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(item){
                        return `<div class="row bg-light border rounded-3 p-2 mb-2 ribbon-box">
                                    ${LabelValue('Address',item?.address,'col-12')}
                                    ${LabelValue('City',item?.city?.name)}
                                    ${LabelValue('State',item?.state?.name)}
                                    ${LabelValue('County',item?.country?.name)}
                                    ${LabelValue('Zip code',item?.zip_code)}
                                </div>`;

                    }
                }
            }

            function SetDataPartF(data){
                let parentF = form80BodyParent.find("#Part_F");

                parentF.find(".details_of_all_employment_list").html(generateDetailsOfAllEmploymentList(data.details_of_all_employment??[]));

                function generateDetailsOfAllEmploymentList(data){
                    if(data.length == 0) return '';
                    let row = '';
                    data.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(item){
                        return `<div class="row bg-light border rounded-3 p-2 mb-2 ribbon-box">
                                    ${generateStatusLabel(item?.status)}
                                    ${LabelValue('Title',item?.title)}
                                    ${LabelValue('Company',item?.company)}
                                    ${LabelValue('Has insurance',(item?.has_insurance === true ? 'Yes' : item?.is_until_now === false ? 'No' : '--' ))}
                                    ${LabelValue('From',item?.from_date)}
                                    ${LabelValue('To',item?.to_date)}
                                    ${LabelValue('Is until now',(item.is_until_now === true ? 'Yes' : item?.is_until_now === false ? 'No' : '--' ))}
                                    ${LabelValue('Type',item?.type)}
                                    ${LabelValue('Address',item?.address,'col-12')}
                                    ${LabelValue('City',item?.city?.full_name)}
                                    ${LabelValue('State',item?.state?.full_name)}
                                    ${LabelValue('County',item?.country?.full_name)}
                                </div>`;

                    }
                }
            }

            function SetDataPartD(data){
                let parentD = form80BodyParent.find("#Part_D");

                parentD.find('.email_address').html(data.email_address);
                parentD.find('.mobile').html(data.mobile);

                parentD.find(".address_history_list").html(generateAddressHistoryList(data.address_history??[]));

                function generateAddressHistoryList(data){
                    if(data.length == 0) return '';
                    let row = '';
                    data.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(item){
                        return `<div class="row bg-light border rounded-3 p-2 mb-2 ribbon-box">
                                    ${generateStatusLabel(item.status)}
                                    ${LabelValue('From',item.from_date)}
                                    ${LabelValue('To',item.to_date)}
                                    ${LabelValue('Is until now',(item.is_until_now == 1 ? 'Yes' : item.is_until_now == 0 ? 'No' : '--' ))}
                                    ${LabelValue('Address',item.address,'col-12')}
                                    ${LabelValue('City',item.city.name)}
                                    ${LabelValue('State',item.state.name)}
                                    ${LabelValue('Country',item.country.name)}
                                    ${LabelValue('Zip code',item.zip_code)}
                                </div>`;

                    }
                }
            }

            function SetDataPartC(data){
                let parentC = form80BodyParent.find("#Part_C");

                parentC.find('.type_of_identification_document').html(data.type_of_identification_document);
                parentC.find('.country_of_issue').html(data.country_of_issue);
                parentC.find('.identification_number_shown').html(data.identification_number_shown);

                if(data.have_or_had_national_identity_documents_or_numbers == true){
                    parentC.find('#have_or_had_national_identity_documents_or_numbers_yes').prop("checked",true);
                    parentC.find('#have_or_had_national_identity_documents_or_numbers_no').prop("checked",false);
                } else{
                    parentC.find('#have_or_had_national_identity_documents_or_numbers_yes').prop("checked",false);
                    parentC.find('#have_or_had_national_identity_documents_or_numbers_no').prop("checked",true);
                }

            }

            function SetDataPartB(data){
                let parentB = form80BodyParent.find("#Part_B");

                parentB.find('.current_passport_number').html(data.current_passport_number);
                parentB.find('.current_date_of_expiry').html(data.current_date_of_expiry);
                parentB.find('.nationality').html(data.nationality);
                parentB.find('.old_passport_number').html(data.old_passport_number);
                parentB.find('.old_passport_date_of_issue').html(data.old_passport_date_of_issue);
                parentB.find('.old_passport_date_of_expiry').html(data.old_passport_date_of_expiry);
                parentB.find('.first_name_per_passport').html(data.first_name_per_passport);
                parentB.find('.last_name_per_passport').html(data.last_name_per_passport);
                parentB.find('.old_passport_country').html(data.old_passport_country);

                if(data.have_current_passport == true){
                    parentB.find('#have_current_passport_yes').prop("checked",true);
                    parentB.find('#have_current_passport_no').prop("checked",false);
                } else{
                    parentB.find('#have_current_passport_yes').prop("checked",false);
                    parentB.find('#have_current_passport_no').prop("checked",true);
                }

                if(data.have_a_previous_passport == true){
                    parentB.find('#have_a_previous_passport_yes').prop("checked",true);
                    parentB.find('#have_a_previous_passport_no').prop("checked",false);
                } else{
                    parentB.find('#have_a_previous_passport_yes').prop("checked",false);
                    parentB.find('#have_a_previous_passport_no').prop("checked",true);
                }
            }

            function SetDataPartA(data){
                let parentA = form80BodyParent.find("#Part_A");
                parentA.find('.title').html(data.title);
                parentA.find('.first_name').html(data.first_name);
                parentA.find('.last_name').html(data.last_name);
                parentA.find('.sex').html(data.sex);
                parentA.find('.date_of_birth').html(data.date_of_birth);
                parentA.find('.country').html(data.current_address.country_of_birth);
                parentA.find('.state').html(data.current_address.state_of_birth);
                parentA.find('.city').html(data.current_address.city_of_birth);

                if(data.other_names == true){
                    parentA.find('#other_names_yes').prop("checked",true);
                    parentA.find('#other_names_no').prop("checked",false);
                } else{
                    parentA.find('#other_names_yes').prop("checked",false);
                    parentA.find('#other_names_no').prop("checked",true);
                }
                parentA.find(".other_names_list").html(generateUserChangesList(data.other_names_list??[]));

                if(data.have_different_date_of_birth == true){
                    parentA.find('#have_different_date_of_birth_yes').prop("checked",true);
                    parentA.find('#have_different_date_of_birth_no').prop("checked",false);
                } else{
                    parentA.find('#have_different_date_of_birth_yes').prop("checked",false);
                    parentA.find('#have_different_date_of_birth_no').prop("checked",true);
                }
                parentA.find(".have_different_date_of_birth_list").html(generateUserChangesList(data.different_date_of_birth_list??[]));

                if(data.currently_have_permanent_residency == true){
                    parentA.find('#currently_have_permanent_residency_yes').prop("checked",true);
                    parentA.find('#currently_have_permanent_residency_no').prop("checked",false);
                } else{
                    parentA.find('#currently_have_permanent_residency_yes').prop("checked",false);
                    parentA.find('#currently_have_permanent_residency_no').prop("checked",true);
                }
                parentA.find(".currently_have_permanent_residency_list").html(generateResidencyList(data.list_all_other_countries_permanent_residency??[]));


                function generateResidencyList(data){
                    if(data.length == 0) return '';
                    let row = '';
                    data.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(item){
                        return `<div class="row bg-light border rounded-3 p-2 mb-2">
                                    ${LabelValue('Type',item.type)}
                                    ${LabelValue('Country',item.country.full_name)}
                                    ${LabelValue('Status',item.status)}
                                </div>`;

                    }
                }

                function generateUserChangesList(data){
                    if(data.length == 0) return '';
                    let row = '';
                    data.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(item){
                        return `<div class="row bg-light border rounded-3 p-2 mb-2">
                                    ${LabelValue('Type',item.type)}
                                    ${LabelValue('Before change',item.old)}
                                    ${LabelValue('After change',item.new)}
                                    ${LabelValue('Change at',item.show_change_at)}
                                    ${LabelValue('Description',item.description,'col-12')}
                                </div>`;

                    }
                }
            }


            function LabelValue(label,value,colWidth="col-3"){
                return `<div class="${colWidth}">
                            <label class="mb-0 text-muted">${label}</label>
                            <p class="fw-bold text-secondary">${value??'--'}</p>
                        </div>`;
            }

            function generateStatusLabel(status){
                let bg = '';
                let text = '--'
                if(status == 'waiting' || status == "pending"){
                    bg = 'ribbon-warning';
                    text = 'waiting';
                }else if(status == 'accepted'){
                    bg = 'ribbon-success';
                    text = 'accepted';
                }else if(status == 'notAccepted' || status == 'rejected'){
                    bg = 'ribbon-danger';
                    text = 'rejected';

                }
                return `<div style="width: 105px;position: absolute; right: -15px;" class="ribbon ${bg} float-end"><i class="mdi mdi-access-point me-1"></i> ${text}</div>`;
            }
        }
    </script>
@endpush
