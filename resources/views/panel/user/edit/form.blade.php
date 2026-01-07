@extends(panelBladeType(), ["page_title"=> __("User Info")])

@push('css')
    <link rel="stylesheet" href="{{ asset("assets/panel/libs/x-editable/x-editable.min.css") }}">
    <style>
        .mediaBox {
            /* Frame 438 */
            box-sizing: border-box;
            /* Auto layout */
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            padding: 0px;
            border: 1px solid #F2F4FB;
            border-radius: 15px;
            /* Inside auto layout */
            flex: none;
            order: 1;
            align-self: stretch;
            flex-grow: 0;
        }

        /*select.country-code-mobile,.country-code-mobile .select2-selection .select2-selection--single{*/
        /*    border-top-right-radius: 0 !important;*/
        /*    border-bottom-right-radius: 0!important;*/
        /*    border-right: 0!important;*/
        /*    width: 70px!important;*/
        /*   padding-right: 0px!important;*/
        /*}*/
        .mobile-number-side-code {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-left: 0 !important;
            padding-left: 5px !important;
            width: available;

        }

        .country-code-mobile ~ .select2 {
            width: 100px !important;

        }

        .country-code-mobile ~ .select2 .select2-selection {
            width: 100px !important;
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            border-right: 0 !important;
            padding-right: 0px !important;

        }

        .select2-container--open .select2-dropdown {
            width: fit-content;
        }

        .itemTabStatus {
            width: 20px;
            height: 20px;
            position: relative;
        }

        .itemTabStatus.bg-soft-success {
            background: #2CB46B;
        }

        .itemTabStatus.bg-soft-warning {
            background: #EC7829;
        }

        .itemTabStatus i {
            position: absolute;
            left: 0;
            right: 0;
            margin: auto;
            display: inline-table;
            top: 0px;
            font-size: 13px;
        }

        .avatarBox {
            min-width: 85px;
            min-height: 85px;
            border-radius: 25px;
            overflow: hidden;
            background-color: #eee;
        }

        .avatarBox img {

        }

        input.chooseAvatarNavBar {
            border-radius: 15px;
            background: #294DB60F;
            color: #294DB6;
            width: 110px;
            height: 30px;
            cursor: pointer;
        }

        input[type="file"].chooseAvatarNavBar:after {
            /*content: '\f03eb بارگذاری پروفایل';*/
            cursor: pointer;
            content: '{{ __("Upload avatar") }}';
            position: absolute;
            top: 0;
            left: 0;
            /* width: 100%; */
            /* height: 100%; */
            /* font: normal normal normal 24px/1 "Material Design Icons"; */
            font-size: 11px;
            text-align: center;
            line-height: 32px !important;
            /*background-color: #f3f7f9;*/
            /*pointer-events: none;*/
            /*z-index: 9;*/
            /*transition: all .15s ease-in-out;*/
        }

        .changePasswordNavBarBTN {
            border-radius: 15px;
            background: #294DB60F;
            color: #294DB6;
            width: 110px;
            height: 30px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            font-size: 11px;
            line-height: 28px;
        }

        .changePasswordNavBarBTN:hover {
            background: #294DB6 !important;
            color: #fff !important;
        }

        .modal .datepicker {
            z-index: 999999999999 !important;
        }

        /* start user reject histories style */
        #modalDetails{
            background-color: #f5f7f8;
            list-style: none;
        }

        #modalDetails ul{
            padding-right: 0px;
        }
        #modalDetails li{
            list-style: none;
            color: #678392;
        }
        #modalDetails .span-list{
            color: #8f9fa8 ;
        }
        /* end user reject histories style */
        .further-information .card-header{
            transition: all ease 0.5s;
        }
        .further-information .card-header:hover{
            background: #f5f6f8 !important;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right d-block">
                        <span> {{ __("Last edit") }} : <span class="fw-semibold" id="UserUpdatedAt"></span></span>
                    </div>
                    <h4 class="page-title d-inline-block">{{ __("User Information") }}</h4>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-3 col-lg-5 col-md-12" id="sidebarFamily">
                @include('panel.user.edit.sidebar',['user'=> $user ?? null])
            </div>
            <div class="col-xl-9 col-lg-7 col-md-12" id="familyContent">
                <div class="row" id="familyContentSection">
                    <div class="col">
                        <div class="card overflow-visible">
                            <div class="" id="loading"></div>
                            <div class="card-body p-0" id="personal-information">
                                @include('panel.user.edit.user-head-section')
                            </div>

                            <div class="m-4" id="more-information">
                                @include('panel.user.edit.user-nav-section')
                                <div class="tab-content p-0"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" style="z-index: 99999999999999999999999" id="reject-modal" role="dialog"
         aria-labelledby="scrollableModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable " role="document">
            <div class="modal-content rounded-3 border border-danger">
                <div class="modal-header d-flex justify-content-between">
                    <div class="d-flex text-danger fs-5 gap-1">
                        <div><i class="fa fa-exclamation"></i></div>
                        <div>{{__("Reason for rejection")}}</div>
                    </div>

                    <div>
                        <button class="btn btn-primary"
                        onclick="rejectMedia($('#rejectedText').val())">{{__("Save")}}</button>

                        <!-- دکمه خروج -->
                        <!--
                        <div class="fs-5 cursor-pointer" onclick="$('#reject-modal').modal('hide')"><i
                                class="fa fa-times"></i></div>
                            -->
                    </div>
                </div>
                <div class="modal-body">
                    @component('components.form.textarea',[
                               'name' => 'rejectedText',
                               'label' => 'Enter the rejection reason text...',
                               'class' => 'text-editor',
                               'attributes'=>'rows=8 '
                          ])@endcomponent
                </div>

                <div id="modalDetails" class="mt-0 m-2 p-2 rounded">
                    <div class="row">
                        <div class="col-12 fw-bold">
                            ایرادات قبلی
                        </div>

                        <div style="max-height: 500px;overflow: scroll;">
                            <ul>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('panel.user.edit.identity-information.section')
    @include('panel.user.edit.further-information.section')
    @include('panel.user.edit.language-certificates.section')
    @include('panel.user.edit.educations.section')
    @include('panel.user.edit.gap.section')
    @include('panel.user.edit.work-experiences.section')
    @include('panel.user.edit.final-work-experience.section')
    @include('panel.user.edit.certificate.section')
    @include('panel.user.edit.previous-actions.section')
    @include('panel.user.edit.scenario.section')
    @include('panel.user.edit.form-eighty.section')
    @include('panel.user.edit.changePassword')

@endsection



@push('js')
    <!-- Third Party js-->
    <script src="{{ asset("assets/panel/libs/x-editable/x-editable.min.js") }}"></script>
    <script src="{{ asset("assets/panel/js/pages/form-xeditable.init.js") }}"></script>

    <script>
        let familyContentSection = $("#familyContentSection");
        let ContentSectionLoading = familyContentSection.find('#loading');
        let ContentSectionPersonalInformation = familyContentSection.find('#personal-information');
        let ContentSectionMoreInformation = familyContentSection.find('#more-information');

        let familyContent = $('div#familyContent');
        let sidebarFamily = $('div#sidebarFamily');
        let BASE_URL = "{{ url('/') }}";
        let Supervisor = {{ $user->id }};
        let UserId = {{ $user->id }};
        let OpenRow = 0;
        let visaID = 0;
        let CountryList = null;
        let addNewLocation = true;
        let rejectedMediaId = rejectedMediaableId = mediaCategory = null;


        // $('.urlAddParameterInUserEditTab').change(function (e) {
        //     urlAddParameter($(this).attr('data-name'), $(this).val());
        // });


        $(document).ready(function(){
            let TAB_ID = GetTabIdFromUrl();
            sectionBox($('.menu-item').find('.'+TAB_ID),TAB_ID)
            setTab($('.menu-item').find('.'+TAB_ID),TAB_ID)
        });

        function GetTabIdFromUrl(){
            const urlParams = new URLSearchParams(window.location.search);
            TAB_ID = urlParams.get('tab_id')??'identity-information';
            return TAB_ID;
        }

        function getUrlParameterInUser(){
            const urlParams = new URLSearchParams(window.location.search);
            TAB_ID = urlParams.get('tab_id')??'identity-information';
            console.log(TAB_ID);
            sectionBox($('.menu-item').find('.'+TAB_ID),TAB_ID)
            setTab($('.menu-item').find('.'+TAB_ID),TAB_ID)
        }

        function chackNewPassword() {
            let Password = $("#changePassword").find('#password').val();
            let rePassword = $("#changePassword").find('#re-password').val();
            if (Password.length < 6) {
                return null;
            }
            if (Password == rePassword) {
                $("#changePassword").find('form button').prop('disabled', false)
            } else {
                $("#changePassword").find('form button').prop('disabled', true)

            }
        }

        function updatePassword() {
            loading(1);
            let fd = new FormData();
            fd.append('password', $("#changePassword").find('#password').val());
            fd.append('_method', "put");
            fd.append('_token', '{{ csrf_token() }}');
            let formSubmitUrl = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    loading(-1);
                    $("#changePassword").modal('hide');
                    flash('{{__("update successfully")}}', 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function TabStatus(id, status) {
            let tagID = '#' + id;
            let Item = '';
            switch (status) {
                case "pending":
                    Item = `<span class="d-inline-block p-1 top-0 end-0 border border-light rounded-circle bg-soft-warning itemTabStatus"><i class="mdi mdi-clock-outline text-warning"></i></span>`;
                    break;
                case "rejected":
                    Item = `<span class="d-inline-block p-1 top-0 end-0 border border-light rounded-circle bg-soft-danger itemTabStatus"><i class="mdi mdi-window-close text-danger"></i></span>`;
                    break;
                case "more_docs":
                    Item = `<span class="d-inline-block p-1 top-0 end-0 border border-light rounded-circle bg-soft-info itemTabStatus"><i class="mdi mdi-clock-outline text-info"></i></span>`;
                    break;
                case "accepted":
                    Item = `<span class="d-inline-block p-1 top-0 end-0 border border-light rounded-circle bg-soft-success itemTabStatus"><i class="mdi mdi-check text-success"></i></span>`;
                    break;
                case "not_send":
                    Item = `<span class="d-inline-block p-1 top-0 end-0 border border-light rounded-circle bg-light itemTabStatus"><i class="mdi mdi-check"></i></span>`;
                    break;
                default:
                    Item = '';
                    break;
            }
            $(tagID).html(Item)
        }

        function changeUserStatus(key, value, reloadSection = '') {
            let url = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            let data = key + '=' + value;
            ajaxSender(url, 'post', 'PATCH', data, function (res) {
                switch (reloadSection) {
                    case "Language":
                        getLanguageStatusData();
                        getIdentityInformationData()
                        break;
                    case "Educational":
                        getIdentityInformationData()
                        getEducationalStatusData();
                        break
                    case "WorkExperience":
                        getIdentityInformationData()
                        getWorkExperienceData();
                        break;
                    case 'gap':
                        getIdentityInformationData();
                        getGapData();
                        break;
                    case "finalWorkExperience":
                        getIdentityInformationData()
                        getFinalWorkExperienceData();
                        break;
                    case "certificate":
                        getIdentityInformationData()
                        getCertificateData();
                        break;
                }
                flash('{{__("update successfully")}}', 'success');
            });
        }

        function generateSectionStatusItems(listItems, selected, keyParam, where) {
            let row = '';
            if (listItems.includes(selected)) {
                if (selected == "pending") {
                    row += '<button type="button" class="btn btn-soft-warning dropdown-toggle my-1"  data-bs-toggle="dropdown">';
                    row += "{{ __("Pending") }}";
                }
                if (selected == "accepted") {
                    row += '<button type="button" class="btn btn-soft-success dropdown-toggle my-1"  data-bs-toggle="dropdown">';
                    row += "{{ __("Accepted") }}";
                }
                if (selected == "more_docs") {
                    row += '<button type="button" class="btn btn-soft-info dropdown-toggle my-1"  data-bs-toggle="dropdown">';
                    row += "{{ __("More_docs") }}";
                }
                if (selected == "rejected") {
                    row += '<button type="button" class="btn btn-soft-danger dropdown-toggle my-1"  data-bs-toggle="dropdown">';
                    row += "{{ __("Rejected") }}";
                }
            } else {
                row += '<button type="button" class="btn btn-soft-secondary dropdown-toggle my-1"  data-bs-toggle="dropdown">';
                row += "{{ __("Not_send") }}";
            }
            row += '<i class="mdi mdi-chevron-down"></i>';
            row += '</button>';
            row += '<div class="dropdown-menu rounded-3">';
            if (listItems.length > 0) {
                $.each(listItems, function (key, value) {
                    if (value == "pending") {
                        let onclick = "changeUserStatus('" + keyParam + "','pending','" + where + "')";
                        row += '<a class="dropdown-item rounded-3 text-warning" onclick="' + onclick + '"  href="javascript: void(0);">';
                        row += '{{ __("Pending") }}';
                        row += '</a>';
                    }
                    if (value == "accepted") {
                        let onclick = "changeUserStatus('" + keyParam + "','accepted','" + where + "')";
                        row += '<a class="dropdown-item rounded-3 text-success" onclick="' + onclick + '"  href="javascript: void(0);">';
                        row += '{{ __("Accepted") }}';
                        row += '</a>';
                    }
                    if (value == "more_docs") {
                        let onclick = "changeUserStatus('" + keyParam + "','more_docs','" + where + "')";
                        row += '<a class="dropdown-item rounded-3 text-info" onclick="' + onclick + '"  href="javascript: void(0);">';
                        row += '{{ __("wait for more docs") }}';
                        row += '</a>';
                    }
                    if (value == "rejected") {
                        let onclick = "changeUserStatus('" + keyParam + "','rejected','" + where + "')";
                        row += '<a class="dropdown-item rounded-3 text-danger" onclick="' + onclick + '"  href="javascript: void(0);">';
                        row += '{{__("Rejected")}}';
                        row += '</a>';
                    }

                })
            }
            row += '</div>';
            return row;
        }

        //get data of user family by userID from api and inner HTML in div#familyContent
        function showContent(object, userID, supervisor = false,openTab = false) {
            $('.menu-bar a').removeClass('active');
            UserId = $(object).data('id') ?? (Supervisor ?? null);
            $(sidebarFamily).find('.sw-user-list,.sw-parent-user').removeClass('active');
            $(object).addClass('active');
            supervisor ? $(sidebarFamily).find('.sw-parent-user').addClass('active') : null;
            familyContentSection.removeClass('d-none');
            familyContent.html(familyContentSection);

            supervisor
                ? ContentSectionPersonalInformation.find('a#deleteUserFromFamilyBTN').addClass('d-none')
                : ContentSectionPersonalInformation.find('a#deleteUserFromFamilyBTN').removeClass('d-none')


            ContentSectionPersonalInformation.find('a#deleteUserFromFamilyBTN').attr('data-user-main-id', Supervisor)

            ContentSectionPersonalInformation.find('input#chooseAvatarNavBarInp').attr('data-user-id', userID)
            ContentSectionPersonalInformation.find('a#deleteUserFromFamilyBTN').attr('data-related-user-id', UserId)
            ContentSectionPersonalInformation.find('a#deleteUserFromFamilyBTN').attr('data-type', $(object).data('type') ?? '')

            ContentSectionMoreInformation.find('ul.nav-pills li a').removeClass('active');
            ContentSectionMoreInformation.find('div.tab-content div.tab-pane').removeClass('show active');

            if(openTab){
                ContentSectionMoreInformation.find('a[href="#tab1"]').trigger("mouseup").addClass('active');
            }

        }

        showContent(null, UserId, true);

        function sectionBox(object, position) {
            let template = $('#' + position).html();
            ContentSectionMoreInformation.find('.tab-content').html(template);
            GetLocationList(object, position);
            reloadSelect2();
        }

        function setTab(object, position) {
            $('.link').removeClass('active');
            let objectElement = $(object);
            switch (position) {
                case 'identity-information':
                    getIdentityInformationData();
                    $(object).addClass('active');
                    break;
                case 'language-status':
                    getDocumentCategory(position);
                    getLanguageStatusData();
                    $(object).addClass('active');
                    break;
                case 'educational-status':
                    getDocumentCategory(position);
                    getEducationalStatusData();
                    $(object).addClass('active');
                    break;
                case 'work-experience':
                    getDocumentCategory(position);
                    getWorkExperienceData();
                    $(object).addClass('active');
                    break;
                case 'gap':
                    getDocumentCategory(position);
                    getGapData();
                    $(object).addClass('active');
                    break;
                case 'final-work-experience':
                    getDocumentCategory(position);
                    getFinalWorkExperienceData();
                    $(object).addClass('active');
                    break;
                case 'certificate':
                    getCertificateData();
                    $(object).addClass('active');
                    break;
                case 'scenario':
                    getScenarioData();
                    $(object).addClass('active');
                    break;
                case 'previous-actions':
                    getPreviousActionsData();
                    $(object).addClass('active');
                    break;
                case 'further-information':
                    getFurtherInformation();
                    $(object).addClass('active');
                    break;
                case 'formeighty':
                    var userID = objectElement.attr('');
                    objectElement.addClass('active');
                    // * getFormEightyData() is defined in views/panel/user/edit/form-eighty/section.blade.php
                    getFormEightyData(userID);
                    break;
                default:
                    alert('noting to show!')
            }
        }

        function getDocumentCategory(category) {
            let cat = '';
            switch (category) {
                case 'work-experience':
                    cat = 'work_experience';
                    break;
                case 'final-work-experience':
                    cat = 'work_experience';
                    break;
                case 'language-status':
                    cat = 'language_certificate';
                    break;
                case 'gap':
                    cat = 'gap';
                    break;
                case 'educational-status':
                    cat = 'education';
                    break;
                case 'certificate':
                    cat = 'certificate';
                    break;
            }
            let url = '{{ url('/') }}/api/panel/v1/documents?category=' + cat;
            ajaxSender(url, 'get', 'get', '', function (response) {
                let res = response.data;
                localStorage.setItem('document_category', JSON.stringify(res));
            });
        }

        function generateDocumentCategorySelectOption(list = null, selected = null, section = '',) {
            let categories = list ?? JSON.parse(localStorage.getItem('document_category'));
            let row = '';
            row += '<option hidden value="">{{ __("Please choose") }}</option>'
            categories.map((item) => (
                row += '<option ' + isSelected(item.id, selected) + ' value="' + item.id + '" data-mimes="' + item.mimes + '" data-max-size="' + item.max_size + '">' + item.name + '</option>'
            ));
            return row;

        }

        function documentCategorySelectedItem(object) {
            let category = $(object).attr('data-category');
            let mediaable_id = $(object).attr('data-mediaable_id');
            let document_ids = $(object).val();
            OpenRow = $(object).attr('data-id');
            generateMediaItem(category, mediaable_id, document_ids)
        }

        function generateMediaItem(category, mediaable_id, document_id) {
            let url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/user-medias";
            let para = "&category=" + category + "&mediaable_id=" + mediaable_id + "&document_id=" + document_id;
            ajaxSender(url, 'post', 'post', para, function (res) {
                switch (category) {
                    case 'work_experience':
                        getWorkExperienceData();
                        break;
                    case 'final_work_experience':
                        getFinalWorkExperienceData();
                        break;
                    case 'certificate':
                        getCertificateData();
                        break;
                    case 'language_certificate':
                        getLanguageStatusData();
                        break;
                    case 'education':
                        getEducationalStatusData();
                        break;
                    default:
                        break;
                }

            });
        }

        function reloadXEditable(name = "Description", title = "Description", type = "text", pk = 1, inputclass = "form-control-sm form-control") {
            $(".media-file-editable").editable({
                type: type,
                pk: pk,
                name: name,
                title: title,
                mode: "inline",
                inputclass: inputclass,
                success: function (response, newValue) {
                    let category = $(this).attr('data-category');
                    let user_id = $(this).attr('data-user-id');
                    let status = $(this).attr('data-status');
                    let media_id = $(this).attr('data-media-id');
                    let mediaable_id = $(this).attr('data-row-id');
                    UpdateMediaStatus(category, status, media_id, mediaable_id, newValue)
                }
            });
        }

        function mediaUpload(object) {
            let category = $(object).attr('data-category');
            let user_id = $(object).attr('data-user-id');
            let status = $(object).attr('data-status');
            let media_id = $(object).attr('data-media-id');
            let mediaable_id = $(object).attr('data-row-id');
            OpenRow = $(object).attr('data-row-id');

            let files = $(object)[0].files ?? [];
            if (files[0]) {
                let form = $(object);
                let fd = new FormData();
                fd.append('file', files[0]);
                fd.append('_method', "PATCH");
                fd.append('_token', '{{ csrf_token() }}');
                fd.append('status', status);
                fd.append('media_id', media_id);

                let formSubmitUrl = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/user-medias/" + media_id;
                $.ajax({
                    url: formSubmitUrl,
                    type: 'post',
                    data: fd,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        flash('{{__("update successfully")}}', 'success');
                        switch (category) {
                            case 'work_experience':
                                editWorkExperience(workExperienceID);
                                break;
                            case 'final_work_experience':
                                getFinalWorkExperienceData();
                                editFinalWorkExperience(finalWorkExperienceID);
                                break;
                            case 'certificate':
                                getCertificateData();
                                editCertificate(certificateID);
                                break;
                            case 'language_certificate':
                                getLanguageStatusData();
                                editLang(langID);
                                break;
                            case 'education':
                                getEducationalStatusData();
                                editEducation(educationID);
                                break;
                            case 'user':
                                getIdentityInformationData();
                                break;
                            case 'military':
                                getIdentityInformationData();
                                break;
                            case 'gap':
                                editGap(mediaable_id);
                                getGapData();
                                break;
                            case 'user_visa_history':
                                visaOldTripModal(prevActionID);
                                FurtherInformationVisasAndOldTrips();
                                break;
                            case 'user_assessment':
                                AssessmentsModal(AssessmentID);
                                FurtherInformationAssessments();
                                break;
                            default:
                                break;
                        }
                    },
                    error: function (data) {
                        $.each(data.responseJSON.errors, function (key, value) {
                            flash(value[0], 'error');
                        });
                    },
                });
            }
        }


        function changeMediaStatus(object) {
            let category = $(object).attr('data-category');
            mediaCategory = $(object).attr('data-category');
            let user_id = $(object).attr('data-user-id');
            let status = $(object).attr('data-status');
            let media_id = $(object).attr('data-media-id');
            rejectedMediaId = $(object).attr('data-media-id');
            let mediaable_id = $(object).attr('data-row-id');
            rejectedMediaableId = $(object).attr('data-row-id');

            OpenRow = $(object).attr('data-row-id');

            if (status == "rejected") {
                $("#reject-modal").modal('show');
            } else {
                UpdateMediaStatus(category, status, media_id, mediaable_id, "");
            }
        }

        function rejectMedia(text) {
            UpdateMediaStatus(mediaCategory, "rejected", rejectedMediaId, rejectedMediaableId, text);
            $("#reject-modal").modal('hide');
            tinymce.activeEditor.setContent('');
            $('#rejectedText').val('');
        }

        function UpdateMediaStatus(category, status, media_id, mediaable_id, reject_note = '') {
            loading(+1)
            let fd = new FormData();
            fd.append('_method', "PATCH");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('media_id', media_id);
            fd.append('mediaable_id', mediaable_id);
            fd.append('status', status);
            fd.append('category', category);
            if(status == "accepted" || status == "accepted_send_translation"){
                fd.append('reject_note', "");
            }else if (status == "rejected" && reject_note != '' && reject_note != null) {
                fd.append('reject_note', reject_note);
            }
            let formSubmitUrl = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/user-medias/" + media_id;
            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    flash('{{__("update successfully")}}', 'success');
                    loading(-1)
                    // for note history
                    if (response.data)
                    {
                        addToGlobalUserMedia([response.data],true);
                    }

                    switch (category) {
                        case 'work_experience':
                            editWorkExperience(mediaable_id);
                            break;
                        case 'final_work_experience':
                            getFinalWorkExperienceData();
                            editFinalWorkExperience(mediaable_id);
                            break;
                        case 'certificate':
                            getCertificateData();
                            editCertificate(mediaable_id);
                            break;
                        case 'language_certificate':
                            getLanguageStatusData();
                            editLang(langID);
                            break;
                        case 'education':
                            getEducationalStatusData();
                            editEducation(educationID);
                            break;
                        case 'user':
                            getIdentityInformationData();
                            break;
                        case 'military':
                            getIdentityInformationData();
                            break;
                        case 'gap':
                            editGap(mediaable_id);
                            getGapData();
                            break;
                        case 'user_visa_history':
                            visaOldTripModal(prevActionID);
                            FurtherInformationVisasAndOldTrips();
                            break;
                        case 'user_assessment':
                            AssessmentsModal(AssessmentID);
                            FurtherInformationAssessments();
                            break;
                        default:
                            break;
                    }
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1)
                        flash(value[0], 'error');
                    });
                },
            });
        }

        //delete from family
        function deleteUserFromFamily(object) {
            let mainUserID = $(object).attr('data-user-main-id');
            let relatedUserID = $(object).attr('data-related-user-id');
            let type = $(object).attr('data-type');
            let url = '{{url('/')}}/api/panel/v1/user/' + mainUserID + '/family/' + relatedUserID + '?type=' + type
            $.confirm({
                title: '{{ __("Are you sure to delete this relationship?") }}',
                content: '',
                buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        title: '{{ __("Delete") }}',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            ajaxSender(url, 'post', 'DELETE', '', function (res) {
                                flash('{{__("delete successfully")}}', 'success');
                                getSidebarUser();
                                delayToRun(function () {
                                    $("#sidebarFamily").find('.mainUserEditShow').trigger("click").addClass('active');
                                }, 500)
                            });
                        }
                    },
                    cancel: {
                        title: '{{ __("Cancel") }}',
                        text: '{{ __("Cancel") }}',
                        action: function () {
                        },
                    }
                }
            });

        }

        function uplodaAvatar(object) {
            loading(1);
            let userId = $(object).attr('data-user-id');
            let formSubmitUrl = '{{ url('/') }}/api/panel/v1/user/' + userId;
            let fd = new FormData();
            let avatar_files = $(object)[0].files ?? [];
            if (avatar_files[0]) {
                fd.append('avatar', avatar_files[0]);
            }
            fd.append('_method', "put");
            fd.append('_token', '{{ csrf_token() }}');
            $.ajax({
                url: formSubmitUrl,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    getSidebarUser();
                    getIdentityInformationData();
                    delayToRun(function () {
                        $("#sidebarFamily").find('.sw-user-list[data-id="' + UserId + '"]').addClass('active');
                    }, 500)
                    loading(-1);
                    flash('{{__("update successfully")}}', 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }


    </script>

    @include('panel.user.edit.locationList')
@endpush

