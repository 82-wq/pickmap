@extends(panelBladeType(), ["page_title"=> __("User Info")])

@push('css')

    {{--    @livewireStyles--}}
    <style>
        .user-family-item:hover {
            background: #f5f9f7;
        }

        .deleteUserRelationIcon:hover {
            display: inline-block;
            transform: scale(1.2);
            color: red !important;
        }

        #rejected_note_history pre {
            overflow-x: auto;
            white-space: pre-wrap;
            white-space: -moz-pre-wrap;
            white-space: -pre-wrap;
            white-space: -o-pre-wrap;
            word-wrap: break-word;
        }
    </style>
@endpush


@section('content')

    <div class="container-fluid" x-data="UserShowProfileObject">
        <div class="row">
            <div class="col-12">
                @include('panel.user-v2.edit.shared.topbar',['user'=>$user])
            </div>
        </div>
        <div class="row">
            <div class="col-lg-2">
                @include('panel.user-v2.edit.shared.sidebar')
            </div>
            <div class="col-lg-10" id="UserContent">

                @include('panel.user-v2.edit.shared.userData',['user'=>$user])

                @if(request()->get('section') == 'identityInformation')
                    @include('panel.user-v2.edit.identity-information.user-identityInformation')
                @elseif(request()->get('section') == 'military')
                    @include('panel.user-v2.edit.military.user-military')
                @elseif(request()->get('section') == 'oldPassport')
                    @include('panel.user-v2.edit.old-passport.user-oldPassport')
                @elseif(request()->get('section') == 'language')
                    @include('panel.user-v2.edit.language-certificates.user-language-certificate')
                @elseif(request()->get('section') == 'educations')
                    @include('panel.user-v2.edit.educations.user-educations')
                @elseif(request()->get('section') == 'workExperience')
                    @include('panel.user-v2.edit.work-experiences.user-work-experiences')
                @elseif(request()->get('section') == 'finalWorkExperience')
                    @include('panel.user-v2.edit.final-work-experience.user-final-work-experiences')
                @elseif(request()->get('section') == 'certificate')
                    @include('panel.user-v2.edit.certificate.user-certificates')
                @elseif(request()->get('section') == 'form80')
                    @include('panel.user-v2.edit.form-eighty.user-form80')
                @elseif(request()->get('section') == 'assessmentsMade')
                    @include('panel.user-v2.edit.assessmentsMade.user-assessmentsMade')
                @elseif(request()->get('section') == 'scenario')
                    @include('panel.user-v2.edit.scenario.user-scenario')
                @elseif(request()->get('section') == 'gap')
                    @include('panel.user-v2.edit.gap.user-gap')
                @elseif(request()->get('section') == 'visaOldTravels')
                    @include('panel.user-v2.edit.visaOldTravels.user-visaOldTravels')
                @elseif(request()->get('section') == 'address')
                    @include('panel.user-v2.edit.address.user-address')
                @elseif(request()->get('section') == 'citizenship')
                    @include('panel.user-v2.edit.citizenship.user-citizenship')
                @elseif(request()->get('section') == 'assessments')
                    @include('panel.user-v2.edit.assessments.user-assessments')
                @elseif(request()->get('section') == 'permanentResidency')
                    @include('panel.user-v2.edit.permanentResidency.user-permanentResidency')
                @elseif(request()->get('section') == 'birthCertificateChange')
                    @include('panel.user-v2.edit.birthCertificateChange.user-birthCertificateChange')
                @elseif(request()->get('section') == 'relativesLivingInAustralia')
                    @include('panel.user-v2.edit.relativesLivingInAustralia.user-relativesLivingInAustralia')
                @elseif(request()->get('section') == 'trip-history')
                    @include('panel.user-v2.edit.trip-history.user-tripHistory')
                @else
                    @include('panel.user-v2.edit.shared.sectionNotFound')
                @endif
            </div>
        </div>
    </div>


    @include('panel.user-v2.edit.mediaRejectedModal')
    @include('panel.user-v2.edit.shared.settingPermissionModal')
    @include('panel.user-v2.edit.shared.addUserToFamilyModal')
    @include('panel.user-v2.createUserModal2')
@endsection



@push('js')
    {{--    @livewireScripts--}}
    @include('panel.user-v2.edit.locationList')
    <script>
        function UserShowProfileObject(){
            return {

            };
        }
    </script>
    <script>
        let UserSideBarMenu = $("#UserSideBarMenu");
        let UserTopBarMenu = $("#UserTopBarMenu");
        let UserContent = $("#UserContent");
        let UserId = "{{ request()->has('family_id') ? request()->get('family_id') : request()->get('user_id') }}";
        let OpenRow = 0;


        $(document).ready(function () {
            // $(document).on("ajaxStart", function () {
            //     $('.loaderParent').removeClass('d-none')
            // });
            // $(document).on("ajaxStop", function () {
            //     $('.loaderParent').addClass('d-none')
            // });
            getTopBarPanelUser();
        })

        //User Main
        function SetNewUserId(NewUserID) {
            UserId = NewUserID;
        }

        function changeUser(object) {
            let MainUrl = "{{ url('/') }}";
            let user_id = "{{ request()->get('user_id') }}"
            let section = "{{ request()->get('section','identityInformation') }}"
            let family_id = $(object).attr("data-user-id");
            let RedirectURL = `${MainUrl}/users-v2/${family_id}/edit?user_id=${family_id}&section=${section}`;
            $.confirm({
                title: '{{ __("Display the information of the selected user?") }}',
                content: '',
                type: 'purple',
                typeAnimated: true,
                buttons: {
                    confirm: {
                        text: "{{__("Yes")}}",
                        btnClass: 'btn-purple', action: function () {
                            window.location.href = RedirectURL;
                        }
                    },
                    cancel: {
                        text: "{{__("No")}}",
                        action: function () {
                        },
                    }
                }
            });

        }

        function QuickLogin() {
            let redirectURL = `{{url('/')}}/users/${UserId}?autoLogin=yes`;
            $.confirm({
                title: '{{ __("Log in as selected user?") }}',
                content: '',
                type: 'green',
                typeAnimated: true,
                buttons: {
                    confirm: {
                        text: "{{__("Yes")}}",
                        btnClass: 'btn-success', action: function () {
                            window.location.href = redirectURL;
                        }
                    },
                    cancel: {
                        text: "{{__("No")}}",
                        action: function () {
                        },
                    }
                }
            });
        }


        function LoginByClientApp(){
            window.location.href = `{{url('/')}}/users/${UserId}?autoLoginClientApp=yes`;
        }
        function LoginByClientAppV2(){
            window.location.href = `{{url('/')}}/users/${UserId}?autoLoginClientAppV2=yes`;
        }

        function getTopBarPanelUser() {

            let url = `/api/panel/v1/user/${UserId}/family`;
            UserTopBarMenu.find('#MainUserFullName').html(loadingSpinner())
            ajaxSender(url, 'get', 'get', '', function (res) {
                let result = res.data;
                UserTopBarMenu.find('#MainUserAvatar').attr('src', result.avatar_url)
                UserTopBarMenu.find('#MainUserFullName').html(result.full_name)
                UserTopBarMenu.find('#MainUserUpdatedAt').html(result.updated_at ?? '')
                    .find('#MainUserPermission').attr('data-user-id', UserId)

                UserContent.find('#MainUserFullName').html(result.full_name)
                UserContent.find('#MainUserUpdatedAt').html(result.updated_at ?? '')
                    .find('#MainUserPermission').attr('data-user-id', UserId)
                UserContent.find('#MainUserAvatar').attr('src', result.avatar_url)
                UserContent.find('#MainUseApplies').html(makeAppliesItem(result.applies))
                UserContent.find('#residence_status').html(makeResidenceStatusItem(result.residence_status))

                let family = '';
                if (result.partner != null)
                    family += makeUser(result.partner, 'partner');
                if (result.children != null)
                    family += makeUsers(result.children, 'child');
                if (result.father != null)
                    family += makeUser(result.father, 'father');
                if (result.mother != null)
                    family += makeUser(result.mother, 'mother');
                family += makeUsers(result.siblings);

                UserTopBarMenu.find("#MainUserFamilyList").html(family);
                loading(-1);
            });

            function makeResidenceStatusItem(residence_status) {
                if (residence_status == 'offshore') {
                    return `<span class="badge badge-soft-success rounded-3  py-1 px-2"><i class="fa fa-home"></i> {{ __("offshore") }}</span>`;

                } else if (residence_status == 'onshore') {
                    return `<span class="badge badge-soft-primary rounded-3  py-1 px-2"><i class="fa fa-home"></i> {{ __("onshore") }}</span>`;
                } else {
                    return "";
                }
            }

            function makeUsers(users, type) {
                let result = '';
                if (users?.length > 0) {
                    $.each(users, function (key, value) {
                        result += makeUser(value, type);
                    })
                }
                return result;
            }

            function makeUser(data, type) {
                let tt = "{{ __("Unknown") }}";
                type == 'partner'
                    ? tt = "{{__("partner")}}"
                    : type == 'child'
                        ? tt = "{{ __("child") }}"
                        : type == 'father'
                            ? tt = "{{ __("Father") }}"
                            : type == 'mother'
                                ? tt = "{{ __("Mother") }}"
                                : ""
                let row = '';
                let redirectURL = `{{ url('/') }}/users-v2/${data?.id}/edit?section=identityInformation&user_id=${data?.id}`;
                row += `<div class="col-12 col-md-3 d-flex justify-content-between align-items-center me-2 user-family-item p-2" onclick="function(event){event.preventDefault();}">
                            <div class="d-flex align-items-center gap-2 cursor-pointer" >
                                <img class="rounded-3" style="width: 60px;height: 60px;" src="${data?.avatar_url}" alt="">
                                <div>
                                    <h5 class="mt-0 mb-1" data-type="${type}" data-user-id="${data?.id}" id="User-${data.id}">
                                        <a href="${redirectURL}" target="_blank">${data?.full_name}</a>
                                    </h5>
                                    <span class="mt-0 mb-1">
                                        <a href="javascript:void(0)"  data-type="${type}" class="text-muted font-12 deleteUserRelationIcon transition_50" data-user-id="${data?.id}" onclick="deleteUserFromFamily(this)"><i class="fa fa-trash-alt"></i></a>
                                        ${tt}
                                    </span>
                                </div>
                            </div>
                        </div>`;
                return row;
            }

            function makeAppliesItem(data) {
                let applies = '';
                // console.log("asa",data);
                data.forEach((element) => {
                    let href = `/applies/${element.id}?section=filenote&visa_id=${element.visa_id}&user_id=${UserId}&apply_id=${element.id}`;
                    applies += `<a href="${href}" target="_blank" class="badge bg-white text-primary px-1 font-12 rounded-pill d-flex align-items-center justify-content-between">
                    <div>
                        <span class="d-block mb-1 font-12 text-right">${element.visa}</span>
                        <span class="font-10 text-muted d-block">(${element.file_number})</span>
                    </div>
                    <div>
                        <i class="fas fa-angle-left mx-1"></i>
                    </div>
                    </a>`;
                });
                return applies;
            }
        }

        function uploadAvatar(object) {
            loading(1);
            let formSubmitUrl = '{{ url('/') }}/api/panel/v1/user/' + UserId;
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
                    getTopBarPanelUser();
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

        function deleteUserFromFamily(object) {

            let relatedUserID = $(object).attr('data-user-id');
            let type = $(object).attr('data-type');
            let url = '{{url('/')}}/api/panel/v1/user/' + UserId + '/family/' + relatedUserID + '?type=' + type
            $.confirm({
                title: '{{ __("Are you sure to delete this relationship?") }}',
                content: '',
                type: 'red',
                typeAnimated: true,
                buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        title: '{{ __("Delete") }}',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            ajaxSender(url, 'post', 'DELETE', '', function (res) {
                                flash('{{__("delete successfully")}}', 'success');
                                getTopBarPanelUser();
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


        //template


        //media
        function GetMediaList(category, tagName, rowId) {
            let docUrl = `/api/panel/v1/categories?category=${category}&with_documents=1`;
            ajaxSender(docUrl, 'get', 'get', '', function (res) {
                let row = `
                <div class='mb-2 mx-1 mt-1' style="width:calc(100% - 10px);overflow:auto">
                    <input
                      onclick='this.select()'
                      onkeyup='MediaListFilterItem(this)' data-category='${category}' id='search-${category}-field'
                      class='form-control form-control-sm w-100 bg-light rounded-3 ${document.dir === "rtl" ? "rtl" : "ltr"}'
                      style="font-size:13px !important;padding:7px 10px !important"
                      placeholder='{{__("Search in list")}}...' type='text'>
                    </input>
                    </div>`
                row += '<div style="height: 300px;width:500px;overflow: auto">';
                if (res.data?.length === 0) {
                    row = "<div class='text-center py-2'>{{__("Nothing found")}}</div>";
                } else {
                    res.data?.forEach(function (item, index) {
                        let sub = "";
                        item.documents && item.documents?.forEach(function (subEle) {
                            sub += `
                                <label for="document_id_${subEle.id}-media-box" class="dropdown-item rounded-2 mb-1" >
                                    <input type="checkbox" name="document_id_${subEle.id}-media-box"
                                        ${JSON.parse(localStorage.getItem('MediaSelectedIds')).length > 0 ? (JSON.parse(localStorage.getItem('MediaSelectedIds')).includes(subEle.id) ? 'checked=checked' : '') : ''}
                                        data-id="${subEle.id}" data-media-id="${subEle.id}" data-category="${category}" data-rowId="${rowId}"
onchange="($(this).is(':checked') ? StoreMediaForRows(this) : console.log(false))" id="document_id_${subEle.id}-media-box">
                                    ${subEle.name}
                                    <span></span>
                                </label>
                            `
                        })
                        row += `  <div id="accordion">
                                    <div class="dropdown-item-${category}">
                                      <div>
                                        <div class="dropdown-item rounded-2 justify-content-between cursor-pointer fw-bold bg-light mb-1" style="display: flex;padding: 15px !important;" data-bs-toggle="collapse" href="#${category + index}">
                                            <div>

                                                ${item.name}
                                            </div>
                                            <div>
                                                <i class="fa fa-caret-down"></i>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="px-2 collapse" id="${category + index}" data-bs-parent="#accordion">
                                        ${sub}
                                      </div>
                                    </div>`
                    })
                }
                row += '</div>';
                $(tagName).html(row);
            })
        }

        function MediaListFilterItem(object) {
            let value = $(object).val().toLowerCase();
            let category = $(object).attr('category')
            $(".dropdown-item-" + category).filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }

        function StoreMediaForRows(object) {
            let id = $(object).attr("data-id")
            let category = $(object).attr("data-category")
            let rowId = $(object).attr("data-rowId")


            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data?.append('category', category);
            data?.append('mediaable_id', rowId);
            data?.append('document_id', id);
            openLoading(true);
            $(object).closest('label').find('span').html(loadingSpinner())
            flash('در حال افزودن فایل...', 'warning');
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false);
                    switch (category) {
                        case 'user':
                            GetUserIdentityInformationData();
                            break;
                        case 'user_visa_history':
                            getVisaOldTravelData();
                            FetchDataVisaOldTravelsEditModal(rowId);
                            break;
                        case 'military':
                            GetUserMilitaryData();
                            break;
                        case 'language_certificate':
                            GetLanguageCertificateData();
                            EditLanguageData(rowId);
                            break;
                        case 'work_experience':
                            getFinalWorkExperienceData();
                            EditFinalWorkExperienceData(rowId);
                            break;
                        case 'education':
                            GetEducationData();
                            EditEducationData(rowId);
                            break;
                        case 'certificate':
                            GetCertificateData();
                            EditCertificateData(rowId);
                            break;
                        default:
                            break;
                    }
                    $(object).closest('label').find('span').html('')
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        openLoading(false);
                        $(object).closest('label').find('span').html('')
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function generateMediaRowsMain(data, category, rowId, mainData) {
            // console.log(data)
            let mediaStatus = ['pending', 'accepted', 'rejected', 'accepted_send_translation']
            let row = '<div class="col-12 mb-3 p-0">';
            row += '<table class="table table-centered mb-0">';
            row += '<tbody>';
            if (data?.length === 0) {
                row += "<tr>";
                row += "<td colspan='2'><div class='text-center py-2'>{{__("Nothing found")}}</div></td>";
                row += "<tr>";
            } else {
                $.each(data, function (k, v) {
                    row += `<tr data-row-id='${v.id}'>`;
                    row += '<td style="width: 200px; max-width: 200px;"><h5 class="d-flex align-items-center gap-2 my-0"><i class="far fa-file-pdf fs-3"></i>' + v.full_name + '</h5><span style="font-size: 11px">' + v.updated_at + ' <span>(' + v.updated_at_jalali + ')</span></span></td>';
                    row += '<td style="min-width: 150px" class="d-flex justify-content-between align-items-center flex-wrap">';
                    //start status
                    row += '<div class="btn-group btn-group-sm">';
                    if (mediaStatus.includes(v.status)) {
                        if (v.status == 'pending') {
                            row += '<button type="button" class="btn btn-soft-warning rounded-pill  dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Pending") }}<i class="mdi mdi-chevron-down"></i></button>';
                        } else if (v.status == 'accepted') {
                            row += '<button type="button" class="btn btn-soft-success rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Accepted") }}<i class="mdi mdi-chevron-down"></i></button>';
                        } else if (v.status == 'rejected') {
                            row += '<button type="button" class="btn btn-soft-danger rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Rejected") }}<i class="mdi mdi-chevron-down"></i></button>';
                        } else if (v.status == 'accepted_send_translation') {
                            row += '<button type="button" class="btn btn-soft-info rounded-pill dropdown-toggle my-1" data-bs-toggle="dropdown">{{ __("Accepted and send to translation") }}<i class="mdi mdi-chevron-down"></i></button>';
                        }
                    } else {
                        row += '<div type="button" class="bg-light py-1 px-2 rounded-pill my-1">{{ __("No media") }}</div>';
                    }
                    row += '<div class="dropdown-menu rounded-3">';

                    $.each(mediaStatus, function (key2, value2) {
                        if (value2 == "pending") {
                            row += '<a class="dropdown-item rounded-3 text-warning" onClick="changeMediaStatus(this)" data-category="' + category + '" data-row-id="' + rowId + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Pending") }}</a>';
                        }
                        if (value2 == "accepted") {
                            row += '<a class="dropdown-item rounded-3 text-success" onClick="changeMediaStatus(this)" data-category="' + category + '" data-row-id="' + rowId + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted") }}</a>';
                        }
                        if (value2 == "rejected") {
                            // use this button for showHistory() note
                            row += '<a class="dropdown-item rounded-3 text-danger" onClick="changeMediaStatus(this);showHistoryMediaRejectedModal(this)" data-category="' + category + '" data-row-id="' + rowId + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Rejected") }}</a>';
                        }
                        if (value2 == "accepted_send_translation") {
                            row += '<a class="dropdown-item rounded-3 text-info" onClick="changeMediaStatus(this);" data-category="' + category + '" data-row-id="' + rowId + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted and send to translation") }}</a>';
                        }
                    })
                    row += '</div>';
                    row += '</div>';

                    //end status
                    row += '<div class="d-flex align-items-center justify-content-start reject_note ' + (v.reject_note == null ? "d-none" : "") + '">';
                    row += `<div class="text-danger">${
                        v.status !== "accepted"
                            ? v.status !== "accepted_send_translation"
                                ? v.reject_note
                                : "" : ""}</div>`
                    row += '</div>';

                    row += '<div class="d-flex align-items-center justify-content-end gap-2">';

                    if (mainData?.mediasArchive?.length > 0) {
                        let mediasArchive = mainData?.mediasArchive.filter((MeArID) => MeArID.document_id == v.document_id).sort((a, b) => b.id - a.id);
                        if (mediasArchive.length > 0) {
                            row += '<a href="javascript:void(0)" style="margin-top: -7px;" onclick=openWindow("' + mediasArchive[0].file_url + '") class="text-secondary font-22 h-color-red ' + (mediasArchive[0].file_url != null ? '' : 'disabled') + '" ' + (mediasArchive[0].file_url != null ? '' : 'disabled') + '><img src="{{ asset('/assets/panel/images/torn.svg') }}" width="15px"></a>';
                        }
                    }

                    if (v.file_url) {
                        row += `<a href="${v.file_url}" download="${(v?.en_name + '.' + v?.mimes)}" class="text-secondary font-18 h-color-red"><i class="fa fa-download"></i></a>`;

                        row += '<a href="javascript:void(0)" onclick=openWindow("' + v.file_url + '") class="text-secondary font-22 h-color-red ' + (v.file_url != null ? '' : 'disabled') + '" ' + (v.file_url != null ? '' : 'disabled') + '><i class="fe-eye"></i></a>';
                    }
                    row += '<label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px"><i class="fa fa-upload"></i>  {{__('Upload file')}} '
                    row += '<input onchange="mediaUpload(this)" data-icon="true" data-category="' + category + '" data-row-id="' + rowId + '" data-user-id="' + UserId + '" data-status="pending" data-media-id="' + v.id + '" type="file" id="file_' + v.id + '" name="file_' + v.id + '" class="form-control border d-none" style="width: 110px;">';
                    row += '</label>'
                    row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" data-href="/api/panel/v1/user/${UserId}/user-medias/${v.id}"; data-media-id="${v.id}" onclick="openModalDelMedia(this)"></i>`

                    row += '</div>';

                    row += '</td>';

                    row += "</tr>";
                })
            }
            row += '</tbody>';
            row += '</table>';
            row += '</div>';

            return row;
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
                            case 'user':
                                GetUserIdentityInformationData();

                                break;
                            case 'military':
                                GetUserMilitaryData();
                                break;

                            case 'language_certificate':
                                GetLanguageCertificateData();
                                EditLanguageData(langID);
                                break;

                            case 'work_experience':
                                getFinalWorkExperienceData();
                                EditFinalWorkExperienceData(mediaable_id);
                                break;
                            // case 'final_work_experience':
                            //     getFinalWorkExperienceData();
                            //     EditFinalWorkExperienceData(mediaable_id);
                            //     break;
                            case 'certificate':
                                getCertificateData();
                                EditEducationData(certificateID);
                                break;

                            case 'education':
                                GetEducationData();
                                EditEducationData(mediaable_id);
                                break;

                            case 'gap':
                                editGap(mediaable_id);
                                getGapData();
                                break;
                            case 'user_visa_history':
                                FetchDataVisaOldTravelsEditModal(mediaable_id);
                                getVisaOldTravelData();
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

        function openModalDelMedia(object) {
            let href = $(object).attr('data-href');
            $.confirm({
                title: '{{ __("Delete this item?") }}', content: '', buttons: {
                    confirm: {
                        text: '{{ __("Delete") }}',
                        btnClass: 'btn-danger',
                        action: function () {
                            ajaxSender(href, 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(object).closest('tr').remove();
                            });
                        }
                    },
                    cancel: {
                        text: '{{ __("No") }}',
                        action: function () {
                        },
                    }
                }
            });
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
                $("#mediaRejectedModal").modal('show');
            } else {
                UpdateMediaStatus(category, status, media_id, mediaable_id, "");
            }
        }

        function rejectMedia(text) {
            UpdateMediaStatus(mediaCategory, "rejected", rejectedMediaId, rejectedMediaableId, text);
            $("#mediaRejectedModal").modal('hide');
            tinymce.activeEditor.setContent('');
            $('#rejectedText').val('');
        }

        function UpdateMediaStatus(category, status, media_id, mediaable_id, reject_note = '') {
            openLoading(true)
            let fd = new FormData();
            fd.append('_method', "PATCH");
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('media_id', media_id);
            fd.append('mediaable_id', mediaable_id);
            fd.append('status', status);
            fd.append('category', category);
            if (status == "accepted" || status == "accepted_send_translation") {
                fd.append('reject_note', "");
            } else if (status == "rejected" && reject_note != '' && reject_note != null) {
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
                    openLoading(false)
                    // // for note history
                    // if (response.data)
                    // {
                    //     addToGlobalUserMedia([response.data],true);
                    // }

                    switch (category) {
                        case 'user':
                            GetUserIdentityInformationData();
                            break;
                        case 'military':
                            GetUserMilitaryData();
                            break;
                        case 'language_certificate':
                            GetLanguageCertificateData();
                            EditLanguageData(langID);
                            break;

                        case 'work_experience':
                            getFinalWorkExperienceData();
                            EditFinalWorkExperienceData(mediaable_id);
                            break;
                        case 'final_work_experience':
                            getFinalWorkExperienceData();
                            editFinalWorkExperience(mediaable_id);
                            break;
                        case 'certificate':
                            getCertificateData();
                            editCertificate(mediaable_id);
                            break;

                        case 'education':
                            GetEducationData();
                            EditEducationData(mediaable_id);
                            break;


                        case 'gap':
                            editGap(mediaable_id);
                            getGapData();
                            break;
                        case 'user_visa_history':
                            FetchDataVisaOldTravelsEditModal(mediaable_id);
                            getVisaOldTravelData();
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
                        openLoading(false)
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function showHistoryMediaRejectedModal(object) {
            let related_user_id = $(object).attr('data-user-id');
            let related_id = $(object).attr('data-media-id');
            let parent = $("#mediaRejectedModal").find("#rejected_note_history");
            parent.html(loadingHtml());
            let URL = `{{ url('/api/panel/v3/descriptions') }}?related_id=${related_id}&related_user_id=${related_user_id}`;
            ajaxSender(URL, 'get', 'get', '', function (res) {
                let {data} = res;
                if (data?.length == 0) return parent.html(emptyList('{{ __("Empty") }}'));
                let row = ``;
                data?.map((item) => row += generateItem(item))
                parent.html(row);
                function generateItem(item) {
                    return `<div class="row border-bottom py-2 px-2 mb-1">
                           <div class="col-12 d-flex justify-content-between align-items-center mb-1">
                            <div>
                                <div class="d-flex justify-content-start gap-1 align-items-center">
                                    <img src="${item?.creator?.avatar_url}" class="avatar-xs rounded-circle" alt="${item?.creator?.full_name}">
                                    <span class="font-12">${item?.creator?.full_name}</span>
                                </div>
                            </div>
                            <div><span class="font-10">${item?.created_at_jalali}</span></div>
                        </div>
                        <div class="col-12 text-wrap px-4">${item?.description}</div>

                    </div>`;
                }
            });


        }

        //section status
        function GenerateSectionStatus(section, listStatus, selected, tag) {
            let ele = '';
            switch (selected) {
                case "accepted":
                    ele += `
                                <button type="button" class="btn btn-soft-success dropdown-toggle my-1" data-bs-toggle="dropdown">
                                    {{ __("Accepted") }}
                    <i class="mdi mdi-chevron-down"></i>
                </button>
                <div class="dropdown-menu rounded-3">`
                    break;
                case "pending":
                    ele += `
                                <button type="button" class="btn btn-soft-warning dropdown-toggle my-1" data-bs-toggle="dropdown">
                                    {{ __("Pending") }}
                    <i class="mdi mdi-chevron-down"></i>
               </button>
               <div class="dropdown-menu rounded-3">`
                    break;
                case "rejected":
                    ele += `
                                <button type="button" class="btn btn-soft-danger dropdown-toggle my-1" data-bs-toggle="dropdown">
                                    {{ __("Rejected") }}
                    <i class="mdi mdi-chevron-down"></i>
                </button>
                <div class="dropdown-menu rounded-3">`
                    break;
                case "more_docs":
                    ele += `
                                <button type="button" class="btn btn-soft-info dropdown-toggle my-1" data-bs-toggle="dropdown">
                                    {{ __("more_docs") }}
                    <i class="mdi mdi-chevron-down"></i>
                </button>
                <div class="dropdown-menu rounded-3">`
                    break;
                case "not_send":
                    ele += `
                                <button type="button" class="btn btn-soft-secondary dropdown-toggle my-1" data-bs-toggle="dropdown">
                                    {{ __("not_send") }}
                    <i class="mdi mdi-chevron-down"></i>
                </button>
                <div class="dropdown-menu rounded-3">`
                    break;
                default:
                    ele += `
                                <button type="button" class="btn btn-soft-secondary dropdown-toggle my-1" data-bs-toggle="dropdown">
                                    {{ __("not_send") }}
                    <i class="mdi mdi-chevron-down"></i>
                </button>
                <div class="dropdown-menu rounded-3">`
                    break;
            }
            listStatus.forEach(function (item) {
                if (item == "pending") {
                    ele += `<a class="dropdown-item rounded-3 text-warning"
                    data-section="${section}"
                                data-status="pending"
                                 onclick="changeSectionStatus(this)"
                                 href="javascript: void(0);">
                            {{ __("Pending") }}
                    </a>`
                } else if (item == "accepted") {
                    ele += `<a class="dropdown-item rounded-3 text-success"
                                data-section="${section}"
                                data-status="accepted"
                                 onclick="changeSectionStatus(this)"
                                 href="javascript: void(0);">
                            {{ __("Accepted") }}
                    </a>`
                } else if (item == "more_docs") {
                    ele += `<a class="dropdown-item rounded-3 text-info"
                    data-section="${section}"
                                data-status="more_docs"
                                onclick="changeSectionStatus(this)"
                                href="javascript: void(0);">
                            {{ __("more_docs") }}
                    </a>`
                } else if (item == "rejected") {
                    ele += `<a class="dropdown-item rounded-3 text-danger"
                    data-section="${section}"
                                data-status="rejected"
                                onclick="changeSectionStatus(this)"
                                href="javascript: void(0);">
                            {{ __("Rejected") }}
                    </a>`
                }
            })
            ele += `</div>`
            $(tag).html(ele);
        }

        function changeSectionStatus(object) {
            let url = '{{ url('/') }}/api/panel/v1/user/' + UserId;
            let section = $(object).attr('data-section');
            let status = $(object).attr('data-status');
            let data = section + '=' + status;
            ajaxSender(url, 'post', 'PATCH', data, function (res) {
                switch (section) {
                    case "language_certificate_status":
                        GetLanguageCertificateData();
                        break;
                    case "education_status":
                        GetEducationData();
                        break
                    case 'gap_status':
                        getGapData();
                        break;
                    case "work_experience_status":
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


        //delete row item
        function DeleteRowItem(object) {
            let href = $(object).attr('data-href');
            let section = $(object).attr('data-section');
            $.confirm({
                title: '{{ __("Delete this item?") }}', content: '', buttons: {
                    confirm: {
                        text: "{{ __("Yes") }}",
                        btnClass: 'btn-danger', action: function () {
                            let data = new FormData;
                            data.append('_token', '{{ csrf_token() }}');
                            data.append('_method', "DELETE");
                            $.ajax({
                                url: href,
                                type: 'delete',
                                data: data,
                                contentType: false,
                                processData: false,
                                success: function (response) {
                                    flash(response.message, 'success');
                                    switch (section) {
                                        case 'tripHistory':
                                            getTripHistoryData();
                                            break;
                                        case 'relativesLivingInAustralia':
                                            GetRelativesLivingInAustraliaData();
                                            break;
                                        case 'birthCertificateChange':
                                            GetBirthCertificateChangeData();
                                            break;
                                        case 'permanentResidency':
                                            getPermanentResidencyData();
                                            break;
                                        case 'assessments':
                                            GetAssessmentsData();
                                            break;
                                        case 'citizenship':
                                            getCitizenshipData();
                                            break;
                                        case 'address':
                                            getAddressData();
                                            break;
                                        case 'user':
                                            GetUserIdentityInformationData();
                                            break;
                                        case 'military':
                                            GetUserMilitaryData();
                                            break;
                                        case 'language':
                                            GetLanguageCertificateData();
                                            break;

                                        case 'work_experience':
                                            getWorkExperienceData();
                                            break;
                                        case 'final_work_experience':
                                            getFinalWorkExperienceData();
                                            break;
                                        case 'certificate':
                                            GetCertificateData();
                                            break;

                                        case 'education':
                                            GetEducationData();
                                            break;

                                        case 'AssessmentsMade':
                                            GetAssessmentsMade();
                                            break;

                                        case 'gap':
                                            getGapData();
                                            break;
                                        case 'visaOldTravels':
                                            getVisaOldTravelData();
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
                    }, cancel: {
                        text: "{{ __("No") }}",
                        action: function () {
                        }
                    },
                }
            });
        }

        //counter section status
        function generateSpanCounter(tagId, danger = 0, warning = 0, success = 0) {
            let row = ``;
            if (warning > 0) {
                row += `<span class="alert-warning rounded-1 d-inline-block font-12 p-1 text-center w-20px h-20px me-1">${warning}</span>`;
            }
            if (danger > 0) {
                row += `<span class="alert-danger rounded-1 d-inline-block font-12 p-1 text-center w-20px h-20px me-1">${danger}</span>`;
            }
            if (success > 0) {
                row += `<span class="alert-success rounded-1 d-inline-block font-12 p-1 text-center w-20px h-20px me-1">${success}</span>`;
            }

            $("#" + tagId).html(row);
        }

        // function addToGlobalUserMedia(originalListOfMedias = [], override = false) {
        //     if (!originalListOfMedias || originalListOfMedias == []) {
        //         return false;
        //     }
        //
        //     var listOfMedias = $.extend(true, [], originalListOfMedias);
        //
        //
        //     if (window._userMedia) {
        //
        //         // remove object of already exists in _userMedia
        //         for (userMediaItem in window._userMedia) {
        //             listOfMedias.map((item, index) => {
        //                 if (item.id == window._userMedia[userMediaItem].id) {
        //
        //                     if (override) {
        //                         window._userMedia.splice(userMediaItem, 1)
        //                     } else {
        //                         listOfMedias.splice(index, 1);
        //                     }
        //                 }
        //             });
        //         }
        //
        //         window._userMedia = [...window._userMedia, ...listOfMedias];
        //     } else {
        //         window._userMedia = listOfMedias;
        //     }
        // }

        {{--function generateRejectedNoteHistory(data){--}}
        {{--    if(data.length == 0) return emptyList('{{ __("Empty") }}');--}}
        {{--    let row = `<ul>`;--}}
        {{--    data.map((item) => row += generateRow(item))--}}
        {{--    row += `</ul>`;--}}
        {{--    return row;--}}

        {{--    function generateRow(data){--}}
        {{--        return `<li>--}}
        {{--            <p>${data.description}</p>--}}
        {{--            <p>${data.created_at}</p>--}}
        {{--        </li>`--}}
        {{--    }--}}
        {{--}--}}
    </script>
@endpush

