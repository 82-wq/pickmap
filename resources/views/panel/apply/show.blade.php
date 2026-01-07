@extends(panelBladeType(), ["page_title"=> __('Apply')])

@php
    $roles = ['executionAgentSkillSponsership','executionSponsership','executionAgent188&888','executionAgentStudent&Operator','executionAgentSkill&Operator','executionAgentStudent','executionAgentSkill&Student','executionAgentSkill','executionAgent888Limit','executionAgent888','executionAgent188','executionAgent','admin','superAdmin'];

    $authRole = auth()->user()->roles->pluck('name')->toArray();
@endphp

@section('content')

    <div class="container-fluid">
        @component('components.html.breadcrumb',[
             'active'=> __("File Information"),
             'activeDescription'=> $apply->file_number,
             'items' => [
                 ['title'=>__('Apply'),'url' => route('applies.index')]
             ],
        ])@endcomponent
        <div class="row">
            <div class="col-lg-3 col-xl-3">
                @include('panel.apply.part.sidebar')
            </div>

            <div class="col-lg-9 col-xl-9">
                @if(isset($apply) &&  $apply->stopped_by_finance_count > 0)
                    <div class="alert alert-danger rounded-xl py-3 font-20 d-block d-none" id="ApplyFinanceStatusAlert">
                        <img src="/assets/panel/images/close-icon.png" alt="">
                        وضعیت اجرایی پرونده به حالت تعلیق درآمده است.
                    </div>
                @endif
                @include('panel.apply.part.topbar')

                @if(request()->get('section') == 'workExperience')
                    @include('panel.apply.edit.work-experiences.user-work-experiences')
                @elseif(request()->get('section') == 'finalWorkExperience')
                    @include('panel.apply.edit.final-work-experience.user-final-work-experiences')
                @elseif(request()->get('section') == 'certificate')
                    @include('panel.apply.edit.certificate.user-certificates')
                @elseif(request()->get('section') == 'gap')
                    @include('panel.apply.edit.gap.user-gap')
                @elseif(request()->get('section') == 'invitation-V2')
                    @include('panel.apply.edit.invitation-V2.section')
                @elseif(request()->get('section') == 'apply-assessment')
                    @include('panel.apply.edit.apply-assessment.section')
                @elseif(request()->get('section') == 'ticket')
                    @include('panel.apply.edit.ticket.user-ticket')
                @elseif(request()->get('section') == 'survey')
                    @include('panel.apply.edit.survey.user-survey')
                @elseif(request()->get('section') == 'contract-information')
                    @include('panel.apply.edit.contract-information.contract-information')
                @elseif(request()->get('section') == 'apply')
                    @include('panel.apply.edit.apply.apply-edit-form')
                @elseif(request()->get('section') == 'eoi')
                    @include('panel.apply.edit.eoi.section')
                @elseif(request()->get('section') == 'action-plan')
                    @include('panel.apply.edit.action-plan.section')
                @elseif(request()->get('section') == 'visa')
                    @include('panel.apply.edit.visa.visa-information-section')
                @elseif(request()->get('section') == 'sponsorinfo')
                    @include('panel.apply.edit.sponsorinfo.sponsor-info-section')
                @else
                    @include('panel.'.request()->get('section','filenote').'.section')
                @endif

                {{--                @if(isset($apply) &&  $apply->stopped_by_finance_count > 0 && !empty(array_intersect($authRole, $roles)))--}}
                {{--                    @if(request()->get('section') == 'workExperience')--}}
                {{--                        @include('panel.apply.edit.work-experiences.user-work-experiences')--}}
                {{--                    @elseif(request()->get('section') == 'finalWorkExperience')--}}
                {{--                        @include('panel.apply.edit.final-work-experience.user-final-work-experiences')--}}
                {{--                    @elseif(request()->get('section') == 'certificate')--}}
                {{--                        @include('panel.apply.edit.certificate.user-certificates')--}}
                {{--                    @elseif(request()->get('section') == 'gap')--}}
                {{--                        @include('panel.apply.edit.gap.user-gap')--}}
                {{--                    @elseif(request()->get('section') == 'invitation-V2')--}}
                {{--                        @include('panel.apply.edit.invitation-V2.section')--}}
                {{--                    @elseif(request()->get('section') == 'apply-assessment')--}}
                {{--                        @include('panel.apply.edit.apply-assessment.section')--}}
                {{--                    @elseif(request()->get('section') == 'ticket')--}}
                {{--                        @include('panel.apply.edit.ticket.user-ticket')--}}
                {{--                    @elseif(request()->get('section') == 'survey')--}}
                {{--                        @include('panel.apply.edit.survey.user-survey')--}}
                {{--                    @else--}}
                {{--                        @include('panel.'.request()->get('section','filenote').'.section')--}}
                {{--                    @endif--}}
                {{--                @else--}}
                {{--                    @if(isset($apply) &&  $apply->stopped_by_finance_count==0 && request()->get('section') == 'workExperience')--}}
                {{--                        @include('panel.apply.edit.work-experiences.user-work-experiences')--}}
                {{--                    @elseif(isset($apply) &&  $apply->stopped_by_finance_count==0 && request()->get('section') == 'finalWorkExperience')--}}
                {{--                        @include('panel.apply.edit.final-work-experience.user-final-work-experiences')--}}
                {{--                    @elseif(isset($apply) &&  $apply->stopped_by_finance_count==0 && request()->get('section') == 'certificate')--}}
                {{--                        @include('panel.apply.edit.certificate.user-certificates')--}}
                {{--                    @elseif(isset($apply) &&  $apply->stopped_by_finance_count==0 && request()->get('section') == 'gap')--}}
                {{--                        @include('panel.apply.edit.gap.user-gap')--}}
                {{--                    @elseif(isset($apply) &&  $apply->stopped_by_finance_count==0 && request()->get('section') == 'invitation-V2')--}}
                {{--                        @include('panel.apply.edit.invitation-V2.section')--}}
                {{--                    @elseif(isset($apply) &&  $apply->stopped_by_finance_count==0 && request()->get('section') == 'apply-assessment')--}}
                {{--                        @include('panel.apply.edit.apply-assessment.section')--}}
                {{--                    @elseif(request()->get('section') == 'ticket')--}}
                {{--                        @include('panel.apply.edit.ticket.user-ticket')--}}
                {{--                    @elseif(isset($apply) &&  $apply->stopped_by_finance_count==0 && request()->get('section') == 'survey')--}}
                {{--                        @include('panel.apply.edit.survey.user-survey')--}}
                {{--                    @else--}}
                {{--                        @if(request()->get('section') == 'filenote')--}}
                {{--                            @include('panel.filenote.section')--}}
                {{--                        @else--}}
                {{--                            @if(isset($apply) &&  $apply->stopped_by_finance_count == 0)--}}
                {{--                                @include('panel.'.request()->get('section','filenote').'.section')--}}
                {{--                            @endif--}}
                {{--                        @endif--}}
                {{--                    @endif--}}
                {{--                @endif--}}

            </div>
        </div>
    </div>


    @can('addresses.index')
        <!-- start address modals -->
        @include('panel.address.showAddressListModal')
        @include('panel.address.changeStatusAddressModal',['tableId'=>'showAddressListTable'])
        @include('panel.address.createAddressModal',['tableId'=>'showAddressListTable'])
        <!-- end address modals -->
    @endcan
    <!-- start trello modal -->
    {{--    @include('panel.trello.showTrelloModal')--}}
    <!-- end trello modal -->

    <!-- include mobile bottom menu -->

    @include('panel.apply.part.bottomMenu')
    @include('panel.apply.quickAdminMissionModal')
    @include('panel.user-v2.edit.locationList')
    @include('panel.user-v2.edit.mediaRejectedModal')
@endsection


@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}"
            type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>

    <script>
        let ModalOpenId = '';
        $(document).ready(function () {
            // modal_open_id
            let urlParams = new URLSearchParams(window.location.search);
            ModalOpenId = urlParams.get('modal_open_id');
            delayToRun(function () {
                $("#" + ModalOpenId).modal("show");
                urlParams.delete('modal_open_id');
            }, 700)
        });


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
                                <a onclick="StoreMediaForRows(${subEle.id},'${category}',${rowId})" href="javascript: void(0);" class="dropdown-item rounded-2 mb-1" >
                                    ${subEle.name}
                                </a>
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

        function StoreMediaForRows(id, category, rowId) {
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data?.append('category', category);
            data?.append('mediaable_id', rowId);
            data?.append('document_id', id);
            openLoading(true);
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false);
                    switch (category) {
                        case 'user_visa_history':
                            getVisaOldTravelData();
                            FetchDataVisaOldTravelsEditModal(rowId);
                            break;
                        case 'military':
                            GetUserMilitaryData();
                            break;
                        case 'certificate':
                            GetCertificateData();
                            EditCertificate(certificateID);
                            break;
                        case 'work_experience':
                            getFinalWorkExperienceData();
                            EditFinalWorkExperienceData(rowId);
                            break;
                        default:
                            break;
                    }
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        openLoading(false);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function generateMediaRowsMain(data, category, rowId, mainData) {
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
                            row += '<a class="dropdown-item rounded-3 text-danger" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="' + category + '" data-row-id="' + rowId + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Rejected") }}</a>';
                        }
                        if (value2 == "accepted_send_translation") {
                            row += '<a class="dropdown-item rounded-3 text-info" onClick="changeMediaStatus(this);showHistory(' + v.id + ')" data-category="' + category + '" data-row-id="' + rowId + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted and send to translation") }}</a>';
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
                    if (v.file_url) {
                        row += `<a href="${v.file_url}" class="text-secondary font-18 h-color-red"><i class="fa fa-download"></i></a>`;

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
                                GetCertificateData();
                                EditCertificate(certificateID);
                                break;

                            case 'education':
                                getEducationalStatusData();
                                editEducation(educationID);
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
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender(href, 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(object).closest('tr').remove();
                            });
                        }
                    }, cancel: function () {
                    },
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
                            GetCertificateData();
                            EditCertificate(mediaable_id);
                            break;

                        case 'education':
                            getEducationalStatusData();
                            editEducation(educationID);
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
                                        case 'language_certificate':
                                            GetLanguageCertificateData();
                                            EditLanguageData(langID);
                                            break;

                                        case 'work_experience':
                                            getWorkExperienceData();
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
                                            getEducationalStatusData();
                                            editEducation(educationID);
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

    </script>

@endpush
