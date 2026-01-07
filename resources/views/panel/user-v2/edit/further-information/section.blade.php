@push('js')
    @include('panel.user.edit.australian-families.section')
    @include('panel.user.edit.further-information.visaOldTripModal')
    @include('panel.user.edit.further-information.CitizenshipModal')
    @include('panel.user.edit.further-information.PermanentResidencyModal')
    @include('panel.user.edit.further-information.AssessmentsModal')
    @can('addresses.index')
        <!-- start address modals -->
        @include('panel.address.createAddressModal')
        @include('panel.address.changeStatusAddressModal')
        <!-- end address modals -->
    @endcan


    <div class="modal fade" id="VisasAndOldTripsDeleteModal" tabindex="-1" role="dialog" aria-hidden="true">

        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
                </div>
                <div class="modal-body">
                    {{__("Are you sure?")}}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-dark"
                            onclick="$('#VisasAndOldTripsDeleteModal').modal('hide')"
                            data-dismiss="modal">{{__("Close")}}
                    </button>
                    <button type="button" class="btn btn-danger del"
                            onclick="VisasAndOldTripsDelete(id)">{{__("Yes")}}</button>
                </div>
            </div>
        </div>
    </div>


    <script type="text/template" id="further-information">

        <div class="tab-pane further-information show active">
            <div class="row pt-4">
                <div class="accordion custom-accordion" id="custom-accordion-one">
                    <div class="card  mb-0  ">
                        <div class="card-header  bg-white border-bottom border-light" id="headingOne">
                            <h5 class="m-0 position-relative">
                                <a class="d-flex justify-content-between custom-accordion-title text-reset d-block collapsed "
                                   data-bs-toggle="collapse"
                                   href="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                   <span>
                                       <i class=" fas fa-plane-departure"></i>
                                        {{ __("Visas or Travels of the last 10 years") }}
                                   </span>
                                    <span class="flex justify-content-end align-items-center">
                                        <div class="d-inline counter-items" id="visas-old-trips-counter"></div>

                                       <span>
                                            <i class="mdi mdi-chevron-down accordion-arrow position-relative"></i>
                                       </span>
                                    </span>
                                </a>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse" aria-labelledby="headingOne"
                             data-bs-parent="#custom-accordion-one" style="">
                            <div class="card-body">
                                <div class="visas-old-trips">
                                    <div class="d-flex align-items-center pt-3 pb-4 justify-content-start gap-2">
                                        <span></span>
                                        <div class="ms-auto d-flex align-items-center gap-1">
                                            <button class="btn btn-primary"
                                                    onclick="visaOldTripModal(0)">
                                                <i class="fe-plus"></i>
                                                {{__("Add")}}
                                                <i></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="row visas-old-trips-content"></div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-0 ">
                        <div class="card-header  bg-white border-bottom border-light" id="headingTwo">
                            <h5 class="m-0 position-relative">
                                <a class="d-flex justify-content-between custom-accordion-title text-reset d-block collapsed "
                                   data-bs-toggle="collapse"
                                   href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                   <span>
                                       <i class="fas fa-edit"></i>
                                        {{ __("Birth certificate change") }}
                                   </span>
                                    <span class="flex justify-content-end align-items-center">
                                        <div class="d-inline counter-items" id="birth-certificate-change-counter"></div>
                                       <span>
                                            <i class="mdi mdi-chevron-down accordion-arrow position-relative"></i>
                                       </span>
                                    </span>
                                </a>
                            </h5>
                        </div>

                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                             data-bs-parent="#custom-accordion-two" style="">
                            <div class="card-body">
                                <div class="birth-certificate-change">
                                    <div class="d-flex align-items-center pt-3 pb-4 justify-content-start gap-2">
                                        <h3 class="fw-bold">{{ __("Birth certificate change") }}</h3>
                                        <div class="ms-auto d-flex align-items-center gap-1">
                                            <button class="btn btn-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#scrollable-user-change-modal"
                                                    onclick="openUserChangeModal()">
                                                <i class="fe-plus"></i>
                                                {{__("Add")}}
                                                <i></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row birth-certificate-change-content"></div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-0 ">
                        <div class="card-header  bg-white border-bottom border-light" id="headingThree">
                            <h5 class="m-0 position-relative">
                                <a class="d-flex justify-content-between custom-accordion-title text-reset d-block collapsed "
                                   data-bs-toggle="collapse"
                                   href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    <span>
                                        <i class="fas fa-users"></i>
                                        {{ __("Relatives living in Australia") }}
                                    </span>
                                    <span class="flex justify-content-end align-items-center">
                                         <div class="d-inline counter-items" id="relatives-living-in-Australia-counter"> </div>

                                       <span>
                                            <i class="mdi mdi-chevron-down accordion-arrow position-relative"></i>
                                       </span>
                                    </span>
                                </a>
                            </h5>
                        </div>

                        <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                             data-bs-parent="#custom-accordion-three" style="">
                            <div class="card-body">
                                <div class="relatives-living-in-Australia">
                                    <div class="d-flex align-items-center pt-3 pb-4 justify-content-start gap-2">
                                        <h3 class="fw-bold"></h3>
                                        <div class="ms-auto d-flex align-items-center gap-1">
                                            <button class="btn btn-primary"
                                                    data-bs-toggle="modal" data-bs-target="#scrollable-modal"
                                                    onclick="openAuFamilyModal()">
                                                <i class="fe-plus"></i>
                                                {{__("Add")}}
                                                <i></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row relatives-living-in-Australia-content"></div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-0 ">
                        <div class="card-header  bg-white border-bottom border-light" id="headingFour">
                            <h5 class="m-0 position-relative">
                                <a class="d-flex justify-content-between custom-accordion-title text-reset d-block collapsed "
                                   data-bs-toggle="collapse"
                                   href="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    <span>
                                        <i class=" fas fa-home"></i>
                                        {{ __("Permanent residency") }}
                                    </span>
                                    <span class="flex justify-content-end align-items-center">
                                        <div class="d-inline counter-items" id="permanent-residency-counter"></div>
                                       <span>
                                            <i class="mdi mdi-chevron-down accordion-arrow position-relative"></i>
                                       </span>
                                    </span>
                                </a>
                            </h5>
                        </div>

                        <div id="collapseFour" class="collapse" aria-labelledby="headingFour"
                             data-bs-parent="#custom-accordion-four" style="">
                            <div class="card-body">
                                <div class="permanent-residency">
                                    <div class="d-flex align-items-center pt-3 pb-4 justify-content-start gap-2">
                                        <span></span>
                                        <div class="ms-auto d-flex align-items-center gap-1">
                                            <button class="btn btn-primary"
                                                    onclick="PermanentResidencyModal(0)">
                                                <i class="fe-plus"></i>
                                                {{__("Add")}}
                                                <i></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="row permanent-residency-content"></div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-0 ">
                        <div class="card-header  bg-white border-bottom border-light" id="headingFive">
                            <h5 class="m-0 position-relative">
                                <a class="d-flex justify-content-between custom-accordion-title text-reset d-block collapsed "
                                   data-bs-toggle="collapse"
                                   href="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    <span>
                                        <i class="fas fa-shopping-bag"></i>
                                        {{ __("Assement") }}
                                    </span>
                                    <span class="flex justify-content-end align-items-center">
                                         <div class="d-inline counter-items" id="assessments-counter"></div>

                                       <span>
                                            <i class="mdi mdi-chevron-down accordion-arrow position-relative"></i>
                                       </span>
                                    </span>
                                </a>
                            </h5>
                        </div>

                        <div id="collapseFive" class="collapse" aria-labelledby="headingFive"
                             data-bs-parent="#custom-accordion-five" style="">
                            <div class="card-body">
                                <div class="assessments">
                                    <div class="d-flex align-items-center pt-3 pb-4 justify-content-start gap-2">
                                        <h3 class="fw-bold"></h3>
                                        <div class="ms-auto d-flex align-items-center gap-1">
                                            <button class="btn btn-primary"
                                                    onclick="AssessmentsModal(0)">
                                                <i class="fe-plus"></i>
                                                {{__("Add")}}
                                                <i></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row assessments-content"></div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-0 ">
                        <div class="card-header  bg-white border-bottom border-light" id="headingSix">
                            <h5 class="m-0 position-relative">
                                <a class="d-flex justify-content-between custom-accordion-title text-reset d-block collapsed "
                                   data-bs-toggle="collapse"
                                   href="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                    <span>
                                        <i class="fas fa-passport"></i>
                                        {{ __("Citizenship") }}
                                    </span>
                                    <span class="flex justify-content-end align-items-center">
                                        <div class="d-inline counter-items" id="citizenship-counter"></div>

                                       <span>
                                            <i class="mdi mdi-chevron-down accordion-arrow position-relative"></i>
                                       </span>
                                    </span>
                                </a>
                            </h5>
                        </div>

                        <div id="collapseSix" class="collapse" aria-labelledby="headingSix"
                             data-bs-parent="#custom-accordion-six" style="">
                            <div class="card-body">
                                <div class="citizenship">
                                    <div class="d-flex align-items-center pt-3 pb-4 justify-content-start gap-2">
                                        <span></span>
                                        <div class="ms-auto d-flex align-items-center gap-1">
                                            <button class="btn btn-primary"
                                                    onclick="CitizenshipModal(0)">
                                                <i class="fe-plus"></i>
                                                {{__("Add")}}
                                                <i></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="row citizenship-content"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-0 shadow-none">
                        <div class="card-header  bg-white border-bottom border-light" id="headingSeven">
                            <h5 class="m-0 position-relative">
                                <a class="d-flex justify-content-between custom-accordion-title text-reset d-block collapsed "
                                   data-bs-toggle="collapse"
                                   href="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                    <span>
                                        <i class="fas fa-passport"></i>
                                        {{ __("Address") }}
                                    </span>
                                    <span class="flex justify-content-end align-items-center">
                                        <div class="d-inline counter-items" id="address-counter"></div>

                                       <span>
                                            <i class="mdi mdi-chevron-down accordion-arrow position-relative"></i>
                                       </span>
                                    </span>
                                </a>
                            </h5>
                        </div>

                        <div id="collapseSeven" class="collapse " aria-labelledby="headingSeven"
                             data-bs-parent="#custom-accordion-seven" style="">
                            <div class="card-body">
                                <div class="userAddress">
                                    <div class="d-flex align-items-center pt-3 pb-4 justify-content-start gap-2">
                                        <span></span>
                                        <div class="ms-auto d-flex align-items-center gap-1">
                                            <button class="btn btn-primary"
                                                    onclick="$('#createAddressModal').modal('show');">
                                                <i class="fe-plus"></i>
                                                {{__("Add")}}
                                                <i></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="row address-content">

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </script>

    <script>
        let prevActionID = 0;
        let AssessmentID = 0;

        let ParentFurtherInformation = $(".further-information");

        function getFurtherInformation() {
            // $('.counter-items').html(`<div class="spinner-border spinner-border-sm" role="status"></div>`);
            $('.counter-items').html(`<div class="spinner-grow spinner-grow-sm m-2" role="status"></div>`);
            FurtherInformationVisasAndOldTrips();
            FurtherInformationBirthCertificateChange();
            FurtherInformationRelativesLivingInAustralia();
            FurtherInformationAssessments();
            FurtherInformationCitizenship();
            FurtherInformationPermanentResidency();
            FurtherInformationAddress();
        }

        function generateSpanCounter(tagId, danger = 0, warning = 0, success = 0){
            let row = ``;
            if(warning > 0){
                row += `<span class="alert-warning rounded-1 d-inline-block font-12 p-1 text-center w-20px h-20px me-1">${warning}</span>`;
            }
            if(danger > 0){
                row += `<span class="alert-danger rounded-1 d-inline-block font-12 p-1 text-center w-20px h-20px me-1">${danger}</span>`;
            }
            if(success > 0){
                row += `<span class="alert-success rounded-1 d-inline-block font-12 p-1 text-center w-20px h-20px me-1">${success}</span>`;
            }

            $("#"+tagId).html(row);
        }

        function selectGapDocument(id) {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data?.append('category', 'prevAction');
            data?.append('mediaable_id', GapID);
            data?.append('document_id', id)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    editGap(GapID)
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }


        function getDocumentPrevAction() {
            let docUrl = '/api/panel/v1/categories?category=user_visa_history&with_documents=1';
            ajaxSender(docUrl, 'get', 'get', '', function (res) {
                let row = `
                    <div class='mb-2 mx-1 mt-1' style="width:calc(100% - 10px);overflow:auto">
                        <input onclick='this.select()'
                            onkeyup='filterItemPrevAction(this)'
                            style="font-size: 13px !important;padding:7px 10px !important";
                            class='form-control form-control-sm p-1 w-100 bg-light rounded-3 ${document.dir === "rtl" ? "rtl" : "ltr"}'
                            placeholder='{{__("Search in list")}}...' type='text'>
                        </input>
                    </div>`;
                row += '<div style="height: 300px;width: 500px;overflow: auto">';
                if (res?.data?.length === 0) {
                    row += "<div class='text-center py-2 w-100'>{{__("Nothing found")}}</div>";
                } else {
                    res?.data?.forEach(function (item, index) {
                        let sub = "";
                        item.documents && item.documents?.forEach(function (subEle) {
                            sub += `
                                <a onclick="selectPrevActionDocument(${subEle.id})" href="javascript: void(0);" class="dropdown-item rounded-2 mb-1" >
                                    ${subEle.name}
                                </a>
                            `
                        })
                        row += `  <div id="accordion">
                                    <div class="dropdown-item-gap">
                                      <div>
                                        <div class="dropdown-item rounded-2 justify-content-between cursor-pointer fw-bold bg-light mb-1" style="display: flex;padding: 15px !important;" data-bs-toggle="collapse" href="#prev-action${index}">
                                            <div>
                                                ${item.name}
                                            </div>
                                            <div>
                                                <i class="fa fa-caret-down"></i>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="px-2 collapse" data-bs-parent="#accordion" id="prev-action${index}" >
                                        ${sub}
                                      </div>
                                    </div>`
                    })
                }
                row += '</div>';
                $("#prev-action-doc").html(row);
            })
        }


        function generatePrevActionMediaInModal(data, GapID) {
            let mediaStatus = ['pending', 'accepted', 'rejected']
            let row = '<div class="col-12 mb-3">';
            row += '<table class="table table-centered mb-0">';
            row += '<thead><tr><th>{{ __("File name") }}</th><th class="text-start">{{ __("Action") }}</th></tr></thead>';
            row += '<tbody>';
            if (data?.length === 0) {
                row += "<tr>";
                row += "<td colspan='2'><div class='text-center py-2'>{{__("Nothing found")}}</div></td>";
                row += "<tr>";
            } else {
                $.each(data, function (k, v) {
                    row += "<tr>";
                    row += '<td style="width: 200px; max-width: 200px;"><h5 class="d-flex align-items-center gap-2 my-0"><i class="far fa-file-pdf fs-3"></i>' + v.full_name + '</h5></td>';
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
                        }
                    } else {
                        row += '<div type="button" class="bg-light py-1 px-2 rounded-pill my-1">{{ __("No media") }}</div>';
                    }
                    row += '<div class="dropdown-menu rounded-3">';

                    $.each(mediaStatus, function (key2, value2) {
                        if (value2 == "pending") {
                            row += '<a class="dropdown-item rounded-3 text-warning" onClick="changeMediaStatus(this)" data-category="user_visa_history" data-row-id="' + prevActionID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Pending") }}</a>';
                        }
                        if (value2 == "accepted") {
                            row += '<a class="dropdown-item rounded-3 text-success" onClick="changeMediaStatus(this)" data-category="user_visa_history" data-row-id="' + prevActionID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted") }}</a>';
                        }
                        if (value2 == "rejected") {
                            row += '<a class="dropdown-item rounded-3 text-danger" onClick="changeMediaStatus(this);showHistory('+v.id+')" data-category="user_visa_history" data-row-id="' + prevActionID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Rejected") }}</a>';
                        }
                    })
                    row += '</div>';
                    row += '</div>';

                    //end status
                    row += '<div class="d-flex align-items-center justify-content-start reject_note ' + (v.reject_note == null ? "d-none" : "") + '">';
                    {{--row += '<a href="javascript:void(0)" class="editable editable-click editable-unsaved media-file-editable me-auto m-2" style="background-color: rgba(0, 0, 0, 0);min-height:15px;font-size:14px;color:red;font-weight:300;border-bottom-color:red !important" data-type="text" data-pk="1"  data-category="gap" data-row-id="' + GapID + '" data-user-id="' + UserId + '" data-status="rejected" data-media-id="' + v.id + '" data-emptytext="{{ __("Click to enter the text (reason for rejection)") }}" data-title="{{ __('Reject note') }}">' + (v.reject_note != null ? v.reject_note : "") + '</a>';--}}
                        row += `<div class="text-danger">${v.status !== "accepted" ? v.reject_note : ""}</div>`
                    row += '</div>';

                    row += '<div class="d-flex align-items-center justify-content-end gap-2">';
                    if (v.file_url) {
                        row += '<a href="javascript:void(0)" onclick=openWindow("' + v.file_url + '") class="text-secondary font-22 h-color-red ' + (v.file_url != null ? '' : 'disabled') + '" ' + (v.file_url != null ? '' : 'disabled') + '><i class="fe-eye"></i></a>';
                    }
                    row += '<label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px"><i class="fa fa-upload"></i>  {{__('Upload file')}} '
                    row += '<input onchange="mediaUpload(this)" data-icon="true" data-category="user_visa_history" data-row-id="' + prevActionID + '" data-user-id="' + UserId + '" data-status="pending" data-media-id="' + v.id + '" type="file" id="file_' + v.id + '" name="file_' + v.id + '" class="form-control border d-none" style="width: 110px;">';
                    row += '</label>'
                    row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaPrevAction(${v.id})"></i>`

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


        function filterItemPrevAction(object) {
            let value = $(object).val().toLowerCase();
            $(".dropdown-item-gap").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }

        function openDelMediaPrevAction(mediaID) {
            $.confirm({
                title: '{{ __("Are you sure to delete this item?") }}',
                content: '',
                buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        title: '{{ __("Delete") }}',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            let url = "/api/panel/v1/user/" + UserId + "/user-medias/" + mediaID;
                            ajaxSender(url, 'post', 'DELETE', '', function (res) {
                                flash('{{__("delete successfully")}}', 'success');
                                visaOldTripModal(prevActionID);
                                FurtherInformationVisasAndOldTrips();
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

        function selectPrevActionDocument(id) {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data?.append('category', 'user_visa_history');
            data?.append('mediaable_id', prevActionID);
            data?.append('document_id', id)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    visaOldTripModal(prevActionID);
                    FurtherInformationVisasAndOldTrips();
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }


        // Old Visas And Trips
        {{--function FurtherInformationVisasAndOldTrips() {--}}
        {{--    let parentContent = $(".further-information").find('.visas-old-trips-content');--}}
        {{--    $(parentContent).html(loadingHtml());--}}
        {{--    let url = '/api/panel/v1/user/' + UserId + '/visa-histories';--}}
        {{--    ajaxSender(url, 'get', 'get', '', function (res) {--}}
        {{--        let data = res.data;--}}
        {{--        getDocumentPrevAction();--}}
        {{--        generateSpanCounter('visas-old-trips-counter',data.filter(item => item.is_rejected == false).length,0,data.filter(item => item.is_rejected == true).length)--}}
        {{--        parentContent.html(generateVisasRows(data));--}}
        {{--    });--}}

        {{--    function generateVisasRows(data) {--}}
        {{--        let row = '';--}}
        {{--        if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');--}}
        {{--        data?.map((item) => row += generateRow(item));--}}
        {{--        return row;--}}

        {{--        function generateRow(data) {--}}
        {{--            let doc = "";--}}
        {{--            if (data?.medias) {--}}
        {{--                data?.medias?.forEach((ele) => {--}}
        {{--                    doc += `<div class="text-white fw-light ${ele.status === "accepted" ? "bg-success" : ele.status === "rejected" ? "bg-danger" : ele.status === "pending" ? "bg-warning" : "bg-secondary"} px-1 rounded-pill">${ele.full_name}</div>`--}}
        {{--                })--}}
        {{--            }--}}
        {{--            let row = ``;--}}
        {{--            row += `<div class="col-12 col-sm-4">`;--}}
        {{--            row += `<div class="card px-3 py-3 bg-light">`;--}}
        {{--            row += `<div class="">`;--}}
        {{--            row += `<div class="d-flex align-items-center justify-content-start gap-2">`;--}}
        {{--            row += `<span class="fw-bold text-dark">` + data?.visa_type + ` - ` + data?.country?.full_name + `</span>`;--}}
        {{--            if (data?.is_rejected == true) {--}}
        {{--                row += `<span class="font-12 text-warning"><i class="fa fa-exclamation-circle"></i>{{__("rejected")}}</span>`;--}}
        {{--            }--}}
        {{--            if (data?.is_rejected == false) {--}}
        {{--                row += `<span class="font-12 text-success"><i class="fa fa-check-circle"></i></span>`;--}}
        {{--            }--}}
        {{--            row += `<div class="ms-auto d-flex align-items-center gap-1">`;--}}
        {{--            row += `<a href="javascript:void(0)" onclick="visaOldTripModal(` + data?.id + `)" class="text-primary"><i class="fe-edit-1"></i></a>`;--}}
        {{--            row += `<a href="javascript:void(0)" onclick="VisasAndOldTripsDeleteModal(` + data?.id + `)"  class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `<div class="row">`;--}}
        {{--            if (data?.state) {--}}
        {{--                row += `<div class="col-sm-6 pt-2  text-start">`;--}}
        {{--                row += `<span class="d-block font-12 text-muted">{{ __("State") }}</span>`;--}}
        {{--                row += `<span class="d-block font-16">` + data?.state.full_name + `</span>`;--}}
        {{--                row += `</div>`;--}}
        {{--            }--}}
        {{--            if (data?.get_at) {--}}
        {{--                row += `<div class="col-sm-6 pt-2  text-start">`;--}}
        {{--                row += `<span class="d-block font-12 text-muted">{{ __("Get at") }}</span>`;--}}
        {{--                row += `<span class="d-block font-16">` + data?.get_at + `</span>`;--}}
        {{--                row += `<span class="d-block font-13">` + data?.get_at_jalali + `</span>`;--}}
        {{--                row += `</div>`;--}}
        {{--            }--}}
        {{--            if (data?.enter_country_at) {--}}
        {{--                row += `<div class="col-sm-6 pt-2  text-start">`;--}}
        {{--                row += `<span class="d-block font-12 text-muted">{{ __("Enter country at") }}</span>`;--}}
        {{--                row += `<span class="d-block font-16">` + data?.enter_country_at + `</span>`;--}}
        {{--                row += `<span class="d-block font-13">` + data?.enter_country_at_jalali + `</span>`;--}}
        {{--                row += `</div>`;--}}
        {{--            }--}}
        {{--            if (data?.exit_country_at) {--}}
        {{--                row += `<div class="col-sm-6 pt-2  text-start">`;--}}
        {{--                row += `<span class="d-block font-12 text-muted">{{ __("Exit country at") }}</span>`;--}}
        {{--                row += `<span class="d-block font-16">` + data?.exit_country_at + `</span>`;--}}
        {{--                row += `<span class="d-block font-13">` + data?.exit_country_at_jalali + `</span>`;--}}
        {{--                row += `</div>`;--}}
        {{--            }--}}
        {{--            if (data?.rejected_at) {--}}
        {{--                row += `<div class="col-sm-6 pt-2  text-start">`;--}}
        {{--                row += `<span class="d-block font-12 text-muted">{{ __("Rejected at") }}</span>`;--}}
        {{--                row += `<span class="d-block font-16">` + data?.rejected_at + `</span>`;--}}
        {{--                row += `<span class="d-block font-13">` + data?.rejected_at_jalali + `</span>`;--}}
        {{--                row += `</div>`;--}}
        {{--            }--}}

        {{--            row += `</div>`;--}}
        {{--            row += '<div class="d-flex gap-1 flex-wrap pt-2">'--}}
        {{--            row += doc--}}
        {{--            row += '</div>';--}}
        {{--            row += '</div>';--}}
        {{--            row += `</div>`;--}}
        {{--            return row;--}}
        {{--        }--}}
        {{--    }--}}
        {{--}--}}

        {{--function changeYesNoButtonHasAssessment() {--}}
        {{--    let yesBtn = $('input#has-assessment-yes');--}}
        {{--    let noBtn = $('input#has-assessment-no');--}}
        {{--    if ($(yesBtn).is(':checked')) {--}}
        {{--        yesBtn.parent().addClass('btn-primary');--}}
        {{--        yesBtn.parent().removeClass('btn-soft-primary');--}}
        {{--        noBtn.parent().removeClass('btn-primary');--}}
        {{--        noBtn.parent().addClass('btn-soft-primary');--}}
        {{--    } else if ($(noBtn).is(':checked')) {--}}
        {{--        noBtn.parent().addClass('btn-primary');--}}
        {{--        noBtn.parent().removeClass('btn-soft-primary');--}}
        {{--        yesBtn.parent().removeClass('btn-primary');--}}
        {{--        yesBtn.parent().addClass('btn-soft-primary');--}}
        {{--    } else {--}}
        {{--        noBtn.parent().removeClass('btn-primary');--}}
        {{--        noBtn.parent().addClass('btn-soft-primary');--}}
        {{--        yesBtn.parent().removeClass('btn-primary');--}}
        {{--        yesBtn.parent().addClass('btn-soft-primary');--}}
        {{--    }--}}
        {{--}--}}

        {{--function changeYesNoButtonVisaAndTrip() {--}}
        {{--    let modalParent = $("#visaOldTripModal");--}}
        {{--    let yesBtn = modalParent.find('input#visa-rejected-yes');--}}
        {{--    let noBtn = modalParent.find('input#visa-rejected-no');--}}
        {{--    if ($(yesBtn).is(':checked')) {--}}
        {{--        yesBtn.parent().addClass('btn-primary');--}}
        {{--        yesBtn.parent().removeClass('btn-soft-primary');--}}
        {{--        noBtn.parent().removeClass('btn-primary');--}}
        {{--        noBtn.parent().addClass('btn-soft-primary');--}}

        {{--        //change inputs--}}
        {{--        // modalParent.find('input,select,textarea').closest('div.col-12').removeClass('d-none');--}}
        {{--        modalParent.find('input#rejected_at').closest('div.col-12').removeClass('d-none');--}}
        {{--        modalParent.find('input#reject_reason').closest('div.col-12').removeClass('d-none');--}}

        {{--        modalParent.find('select#visaOldTripState').closest('div.col-12').addClass('d-none');--}}
        {{--        modalParent.find('select#visaOldTripCity').closest('div.col-12').addClass('d-none');--}}
        {{--        modalParent.find('input#get_at').closest('div.col-12').addClass('d-none');--}}
        {{--        modalParent.find('input#enter_country_at').closest('div.col-12').addClass('d-none');--}}
        {{--        modalParent.find('input#exit_country_at').closest('div.col-12').addClass('d-none');--}}
        {{--        modalParent.find('select#families').closest('div.col-12').addClass('d-none');--}}
        {{--        modalParent.find('input#travel_reason').closest('div.col-12').addClass('d-none');--}}


        {{--    } else if ($(noBtn).is(':checked')) {--}}
        {{--        noBtn.parent().addClass('btn-primary');--}}
        {{--        noBtn.parent().removeClass('btn-soft-primary');--}}
        {{--        yesBtn.parent().removeClass('btn-primary');--}}
        {{--        yesBtn.parent().addClass('btn-soft-primary');--}}

        {{--        //change inputs--}}
        {{--        // modalParent.find('input,select,textarea').closest('div.col-12').removeClass('d-none');--}}
        {{--        modalParent.find('input#rejected_at').closest('div.col-12').addClass('d-none');--}}
        {{--        modalParent.find('input#reject_reason').closest('div.col-12').addClass('d-none');--}}

        {{--        modalParent.find('select#visaOldTripState').closest('div.col-12').removeClass('d-none');--}}
        {{--        modalParent.find('select#visaOldTripCity').closest('div.col-12').removeClass('d-none');--}}
        {{--        modalParent.find('input#get_at').closest('div.col-12').removeClass('d-none');--}}
        {{--        modalParent.find('input#enter_country_at').closest('div.col-12').removeClass('d-none');--}}
        {{--        modalParent.find('input#exit_country_at').closest('div.col-12').removeClass('d-none');--}}
        {{--        modalParent.find('select#families').closest('div.col-12').removeClass('d-none');--}}
        {{--        modalParent.find('input#travel_reason').closest('div.col-12').removeClass('d-none');--}}
        {{--    } else {--}}
        {{--        yesBtn.parent().removeClass('btn-primary');--}}
        {{--        yesBtn.parent().addClass('btn-soft-primary');--}}
        {{--        noBtn.parent().removeClass('btn-primary');--}}
        {{--        noBtn.parent().addClass('btn-soft-primary');--}}
        {{--    }--}}
        {{--}--}}

        {{--function visaOldTripModal(id) {--}}
        {{--    $('input#has-assessment-yes').prop('checked', false);--}}
        {{--    $('input#has-assessment-no').prop('checked', false);--}}
        {{--    changeYesNoButtonHasAssessment();--}}
        {{--    prevActionID = id;--}}
        {{--    let modalParent = $("#visaOldTripModal");--}}
        {{--    $("#visaOldTripModal").find('form')[0].reset();--}}
        {{--    $("#visaOldTripModal").find('.alert-text-input').text('');--}}
        {{--    $('#visaOldTripCountry').val("").change();--}}
        {{--    $('#visaOldTripState').html('');--}}
        {{--    $('#visaOldTripCity').html('');--}}
        {{--    $('.modal-media').hide();--}}
        {{--    modalParent.modal('show');--}}
        {{--    $("#visaOldTripModal").find("select#families").select2({--}}
        {{--        tags: true,--}}
        {{--        tokenSeparators: [',']--}}
        {{--    });--}}
        {{--    if (id > 0) {--}}
        {{--        $('.modal-media').show();--}}
        {{--        modalParent.find('.modal-title').html("{{ __("Edit") }}");--}}
        {{--        let url = '/api/panel/v1/user/' + UserId + '/visa-histories';--}}
        {{--        ajaxSender(url, 'get', 'get', '', function (res) {--}}
        {{--            $.each(res.data, function (key, data) {--}}
        {{--                if (data?.id == id) {--}}
        {{--                    console.log(data)--}}
        {{--                    $('#mediaContentPrevAction').html(generatePrevActionMediaInModal(data?.medias, data?.id))--}}

        {{--                    if (data?.is_rejected) {--}}
        {{--                        modalParent.find('#visa-rejected-yes').trigger('click');--}}
        {{--                    } else {--}}
        {{--                        modalParent.find('#visa-rejected-no').trigger('click');--}}
        {{--                    }--}}

        {{--                    if (data?.has_assessment === true) {--}}
        {{--                        modalParent.find('#has-assessment-yes').trigger('click');--}}
        {{--                    } else if (data?.has_assessment === false) {--}}
        {{--                        modalParent.find('#has-assessment-no').trigger('click');--}}
        {{--                    } else if (data?.has_assessment === null) {--}}

        {{--                    }--}}

        {{--                    runLocationChanges(--}}
        {{--                        data?.country?.id,--}}
        {{--                        data?.state?.id,--}}
        {{--                        data?.city?.id,--}}
        {{--                        $('#visaOldTripCountry'),--}}
        {{--                        $('#visaOldTripState'),--}}
        {{--                        $('#visaOldTripCity')--}}
        {{--                    );--}}
        {{--                    modalParent.find('input[name="id"]').val(data?.id);--}}
        {{--                    modalParent.find('input[name="visa_type"]').val(data?.visa_type);--}}
        {{--                    modalParent.find('input[name="get_at"]').val(data?.get_at);--}}
        {{--                    modalParent.find('#get_at-alert-text').text(data?.get_at_jalali);--}}
        {{--                    modalParent.find('input[name="reject_reason"]').val(data?.reject_reason);--}}
        {{--                    modalParent.find('input[name="rejected_at"]').val(data?.rejected_at);--}}
        {{--                    modalParent.find('#rejected_at-alert-text').text(data?.rejected_at_jalali);--}}
        {{--                    modalParent.find('input[name="enter_country_at"]').val(data?.enter_country_at);--}}
        {{--                    modalParent.find('#enter_country_at-alert-text').text(data?.enter_country_at_jalali);--}}
        {{--                    modalParent.find('input[name="exit_country_at"]').val(data?.exit_country_at);--}}
        {{--                    modalParent.find('#exit_country_at-alert-text').text(data?.exit_country_at_jalali);--}}
        {{--                    modalParent.find('input[name="travel_reason"]').val(data?.travel_reason);--}}
        {{--                    if (data?.families) {--}}
        {{--                        let families = data?.families.split(",");--}}
        {{--                        let opt = '';--}}
        {{--                        if (families.length > 0) {--}}
        {{--                            $.each(families, function (key, item) {--}}
        {{--                                opt += '<option value="' + item + '" selected>' + item + '</option>';--}}
        {{--                            })--}}
        {{--                        }--}}
        {{--                        modalParent.find('select#families').html(opt).change();--}}
        {{--                    } else {--}}
        {{--                        modalParent.find('select#families').html('').change();--}}

        {{--                    }--}}
        {{--                }--}}
        {{--            })--}}
        {{--        });--}}
        {{--    } else {--}}
        {{--        modalParent.find('.modal-title').html("{{ __("Create") }}")--}}
        {{--        modalParent.find('input[name="id"]').val(0);--}}
        {{--        modalParent.find('#visa-rejected-no').trigger('click');--}}
        {{--        modalParent.find('select#families').html('').change();--}}
        {{--        runLocationChanges();--}}
        {{--    }--}}
        {{--}--}}

        {{--function saveVisasAndOldTripForm(object) {--}}
        {{--    let modalParent = $("#visaOldTripModal");--}}
        {{--    let url = "";--}}
        {{--    let data = new FormData();--}}

        {{--    data?.append('visa_type', modalParent.find('input[name="visa_type"]').val())--}}
        {{--    data?.append('country_id', modalParent.find('select[name="country_id"]').val())--}}

        {{--    if ($('#has-assessment-yes').is(':checked')) {--}}
        {{--        data?.append("has_assessment", "1");--}}
        {{--    }--}}

        {{--    if ($('#has-assessment-no').is(':checked')) {--}}
        {{--        data?.append("has_assessment", "0");--}}
        {{--    }--}}

        {{--    if ($(modalParent).find('#visa-rejected-yes').is(':checked')) {--}}
        {{--        data?.append("is_rejected", "1");--}}
        {{--        data?.append('rejected_at', modalParent.find('input[name="rejected_at"]').val())--}}
        {{--        data?.append('reject_reason', modalParent.find('input[name="reject_reason"]').val())--}}

        {{--    } else if ($(modalParent).find('#visa-rejected-no').is(':checked')) {--}}
        {{--        data?.append("is_rejected", "0");--}}
        {{--        data?.append('state_id', modalParent.find('select[name="state_id"]').val())--}}
        {{--        data?.append('city_id', modalParent.find('select[name="city_id"]').val())--}}
        {{--        data?.append('get_at', modalParent.find('input[name="get_at"]').val())--}}
        {{--        data?.append('enter_country_at', modalParent.find('input[name="enter_country_at"]').val())--}}
        {{--        data?.append('exit_country_at', modalParent.find('input[name="exit_country_at"]').val())--}}
        {{--        data?.append('families', modalParent.find('select#families').val())--}}
        {{--        data?.append('travel_reason', modalParent.find('input[name="travel_reason"]').val())--}}
        {{--    }--}}

        {{--    if ($(modalParent).find('input#id').val() == 0) {--}}
        {{--        url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/visa-histories";--}}
        {{--        data?.append('_method', "POST");--}}
        {{--        data?.append('_token', '{{ csrf_token() }}');--}}
        {{--    } else {--}}
        {{--        url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/visa-histories/" + $(modalParent).find('input#id').val();--}}
        {{--        data?.append('_method', "PUT");--}}
        {{--        data?.append('_token', '{{ csrf_token() }}');--}}
        {{--    }--}}

        {{--    loading(1);--}}
        {{--    $.ajax({--}}
        {{--        url: url,--}}
        {{--        type: 'post',--}}
        {{--        data: data,--}}
        {{--        contentType: false,--}}
        {{--        processData: false,--}}
        {{--        success: function (response) {--}}
        {{--            let modalParent = $("#visaOldTripModal");--}}
        {{--            $("#visaOldTripModal").find('form')[0].reset();--}}
        {{--            $('#visaOldTripCountry').val("").change();--}}
        {{--            $('#visaOldTripState').html('');--}}
        {{--            $('#visaOldTripCity').html('');--}}
        {{--            modalParent.modal('hide');--}}
        {{--            loading(-1);--}}
        {{--            flash(response.message, 'success');--}}
        {{--            FurtherInformationVisasAndOldTrips();--}}
        {{--        },--}}
        {{--        error: function (data) {--}}
        {{--            $.each(data?.responseJSON.errors, function (key, value) {--}}
        {{--                loading(-1);--}}
        {{--                flash(value[0], 'error');--}}
        {{--            });--}}
        {{--        },--}}
        {{--    });--}}
        {{--}--}}

        {{--function VisasAndOldTripsDeleteModal(id) {--}}
        {{--    $("#VisasAndOldTripsDeleteModal").modal('show');--}}
        {{--    $("#VisasAndOldTripsDeleteModal").find('button.del').attr('onclick', 'VisasAndOldTripsDelete(' + id + ')');--}}
        {{--}--}}

        {{--function VisasAndOldTripsDelete(id) {--}}
        {{--    loading(1);--}}
        {{--    let url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/visa-histories/" + id;--}}
        {{--    let data = new FormData;--}}
        {{--    data?.append('_token', '{{ csrf_token() }}');--}}
        {{--    data?.append('_method', "DELETE");--}}
        {{--    $.ajax({--}}
        {{--        url: url,--}}
        {{--        type: 'delete',--}}
        {{--        data: data,--}}
        {{--        contentType: false,--}}
        {{--        processData: false,--}}
        {{--        success: function (response) {--}}
        {{--            $('#VisasAndOldTripsDeleteModal').modal('hide');--}}
        {{--            loading(-1);--}}
        {{--            FurtherInformationVisasAndOldTrips();--}}
        {{--            flash(response.message, 'success');--}}
        {{--        },--}}
        {{--        error: function (data) {--}}
        {{--            $.each(data?.responseJSON.errors, function (key, value) {--}}
        {{--                loading(-1);--}}
        {{--                flash(value[0], 'error');--}}
        {{--            });--}}
        {{--        },--}}
        {{--    });--}}
        {{--}--}}

        //birth certificate change
        {{--function FurtherInformationBirthCertificateChange() {--}}
        {{--    let parentContent = $(".further-information").find('.birth-certificate-change-content');--}}
        {{--    $(parentContent).html(loadingHtml());--}}
        {{--    let url = '/api/panel/v1/user/' + UserId + '/user-changes';--}}
        {{--    ajaxSender(url, 'get', 'get', '', function (res) {--}}
        {{--        let data = res.data;--}}
        {{--        generateSpanCounter('birth-certificate-change-counter', 0, 0, data.length)--}}
        {{--        parentContent.html(generateBirthCertificateChangeRows(data));--}}
        {{--    });--}}

        {{--    function generateBirthCertificateChangeRows(data) {--}}
        {{--        let row = '';--}}
        {{--        if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');--}}
        {{--        data?.map(item => row += generateRow(item));--}}
        {{--        return row;--}}

        {{--        function generateRow(data) {--}}
        {{--            let row = ``;--}}
        {{--            row += `<div class="col-12 col-sm-4">`;--}}
        {{--            row += `<div class="card px-3 py-3 bg-light border-light">`;--}}
        {{--            row += `<div class="">`;--}}
        {{--            row += `<div class="d-flex align-items-center justify-content-start gap-2">`;--}}
        {{--            if (data?.type == 'first_name') {--}}
        {{--                row += `<span class="fw-bold text-dark">{{ __("First name") }}</span>`;--}}
        {{--            } else if (data?.type == 'last_name') {--}}
        {{--                row += `<span class="fw-bold text-dark">{{ __("Last name") }}</span>`;--}}
        {{--            } else if (data?.type == 'birth_date') {--}}
        {{--                row += `<span class="fw-bold text-dark">{{ __("Birthdate") }}</span>`;--}}
        {{--            } else {--}}
        {{--                row += `<span class="fw-bold text-dark">----------</span>`;--}}
        {{--            }--}}
        {{--            row += `<div class="ms-auto d-flex align-items-center gap-1">`;--}}
        {{--            row += `<a href="javascript:void(0)" onclick="editUserChange(` + data?.id + `)" class="text-primary"><i class="fe-edit-1"></i></a>`;--}}
        {{--            row += `<a href="javascript:void(0)" onclick="openDeleteUserChangeModal(` + data?.id + `)"  class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `<div class="row">`;--}}
        {{--            row += `<div class="col-sm-12 pt-2">--}}
        {{--                        <div class="d-flex align-items-center gap-1">--}}
        {{--                            <span class=" font-16 ltr">` + data?.old + `</span>--}}
        {{--                            <span class=" font-14"><i class="fe-arrow-left"></i></span>--}}
        {{--                            <span class=" font-16 ltr">` + data?.new + `</span>--}}
        {{--                        </div>--}}
        {{--                    </div>`--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            return row;--}}
        {{--        }--}}

        {{--    }--}}
        {{--}--}}

        // relatives living in Australia
        {{--function FurtherInformationRelativesLivingInAustralia() {--}}
        {{--    let parentContent = $(".further-information").find('.relatives-living-in-Australia-content');--}}
        {{--    $(parentContent).html(loadingHtml());--}}
        {{--    let url = '/api/panel/v1/user/' + UserId + '/australian-families';--}}
        {{--    ajaxSender(url, 'get', 'get', '', function (res) {--}}
        {{--        let data = res.data;--}}
        {{--        generateSpanCounter('relatives-living-in-Australia-counter', 0, 0, data.length)--}}

        {{--        parentContent.html(generateRelativesLivingInAustraliaRows(data));--}}
        {{--    });--}}

        {{--    function generateRelativesLivingInAustraliaRows(data) {--}}
        {{--        let row = '';--}}
        {{--        if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');--}}
        {{--        data?.map((item) => row += generateRow(item));--}}
        {{--        return row;--}}

        {{--        function generateRow(data) {--}}
        {{--            let row = ``;--}}
        {{--            row += `<div class="col-12 col-sm-4">`;--}}
        {{--            row += `<div class="card px-3 py-3 bg-light border-light">`;--}}
        {{--            row += `<div class="">`;--}}
        {{--            row += `<div class="d-flex align-items-center justify-content-start gap-2">`;--}}
        {{--            row += `<span class="fw-bold text-dark">` + (--}}
        {{--                data?.relation === "father" ? "{{__("Father")}}"--}}
        {{--                    : data?.relation === "mother" ? "{{__("Mother")}}"--}}
        {{--                        : data?.relation === "brother" ? "{{__("Brother")}}"--}}
        {{--                            : data?.relation === "sister" ? "{{__("Sister")}}"--}}
        {{--                                : data?.relation === "grand_father" ? "{{__("Grand father")}}"--}}
        {{--                                    : data?.relation === "grand_mother" ? "{{__("Grand mother")}}"--}}
        {{--                                        : data?.relation === "fathers_brother" ? "{{__("Fathers brother")}}"--}}
        {{--                                            : data?.relation === "mothers_brother" ? "{{__("Mothers brother")}}"--}}
        {{--                                                : data?.relation === "fathers_sister" ? "{{__("Fathers sister")}}"--}}
        {{--                                                    : data?.relation === "mothers_sister" ? "{{__("Mothers sister")}}" : ""--}}
        {{--            ) + `-` + data?.first_name + ' ' + data?.last_name + `</span>`;--}}
        {{--            row += `<div class="ms-auto d-flex align-items-center gap-1">`;--}}
        {{--            row += `<a href="javascript:void(0)" onclick="editAuFamily(` + data?.id + `)" class="text-primary"><i class="fe-edit-1"></i></a>`;--}}
        {{--            row += `<a href="javascript:void(0)" onclick="showDeleteAufamilyModal(` + data?.id + `)"  class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `<div class="row">`;--}}
        {{--            if (data?.state) {--}}
        {{--                row += `<div class="col-sm-6 pt-2  text-start">`;--}}
        {{--                row += `<span class="d-block font-12 text-muted">{{ __("State") }}</span>`;--}}
        {{--                row += `<span class="d-block font-16">` + data?.state.full_name + `</span>`;--}}
        {{--                row += `</div>`;--}}
        {{--            }--}}
        {{--            if (data?.city) {--}}
        {{--                row += `<div class="col-sm-6 pt-2  text-start">`;--}}
        {{--                row += `<span class="d-block font-12 text-muted">{{ __("City") }}</span>`;--}}
        {{--                row += `<span class="d-block font-16">` + data?.city.full_name + `</span>`;--}}
        {{--                row += `</div>`;--}}
        {{--            }--}}

        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            return row;--}}
        {{--        }--}}
        {{--    }--}}
        {{--}--}}

        //assesment
        function AssessmentsModal(id) {
            reloadDatepicker('dd/mm/yyyy')
            let modalParent = $("#AssessmentsModal");
            $("#AssessmentsModal").find('form')[0].reset();
            $("#AssessmentsModal").find('.alert-text-input').text('');
            modalParent.modal('show');
            AssessmentID = id;
            if (id > 0) {
                modalParent.find('.modal-title').html("{{ __("Edit") }}");
                let url = '/api/panel/v1/user/' + UserId + '/assessments/';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    let data = res.data.filter(item => item.id == id)[0];
                    $('#mediaContentAssessment').html(generateAssessmentMediaInModal(data?.medias, data?.id))
                    modalParent.find('input[name="id"]').val(data?.id);
                    modalParent.find('input[name="assessment_date"]').val(data?.assessment_date);
                    modalParent.find('#assessment_date-alert-text').text(data?.assessment_date_jalali);
                    modalParent.find('input[name="assessment_organization"]').val(data?.assessment_organization);
                    modalParent.find('input[name="course_code"]').val(data?.course_code);

                });
            } else {
                modalParent.find('.modal-title').html("{{ __("Create") }}")
                modalParent.find('input[name="id"]').val(0);
            }


        }


        function getDocumentAssessments() {
            let docUrl = '/api/panel/v1/categories?category=user_assessment&with_documents=1';
            ajaxSender(docUrl, 'get', 'get', '', function (res) {
                let row = `
                    <div class='mb-2 mx-1 mt-1' style="width:calc(100% - 10px);overflow:auto">
                        <input onclick='this.select()'
                            onkeyup='filterItemAssessment(this)'
                            style="font-size: 13px !important;padding:7px 10px !important";
                            class='form-control form-control-sm p-1 w-100 bg-light rounded-3 ${document.dir === "rtl" ? "rtl" : "ltr"}'
                            placeholder='{{__("Search in list")}}...' type='text'>
                        </input>
                    </div>`;
                row += '<div style="height: 300px;width: 500px;overflow: auto">';
                if (res?.data?.length === 0) {
                    row += "<div class='text-center py-2 w-100'>{{__("Nothing found")}}</div>";
                } else {
                    res?.data?.forEach(function (item, index) {
                        let sub = "";
                        item.documents && item.documents?.forEach(function (subEle) {
                            sub += `
                                <a onclick="selectAssessmentDocument(${subEle.id})" href="javascript: void(0);" class="dropdown-item rounded-2 mb-1" >
                                    ${subEle.name}
                                </a>
                            `
                        })
                        row += `  <div id="accordion">
                                    <div class="dropdown-item-gap">
                                      <div>
                                        <div class="dropdown-item rounded-2 justify-content-between cursor-pointer fw-bold bg-light mb-1" style="display: flex;padding: 15px !important;" data-bs-toggle="collapse" href="#prev-action${index}">
                                            <div>
                                                ${item.name}
                                            </div>
                                            <div>
                                                <i class="fa fa-caret-down"></i>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="px-2 collapse" data-bs-parent="#accordion" id="prev-action${index}" >
                                        ${sub}
                                      </div>
                                    </div>`
                    })
                }
                row += '</div>';
                $("#assessment-doc").html(row);
            })
        }


        function filterItemAssessment(object) {
            let value = $(object).val().toLowerCase();
            $(".dropdown-item-gap").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }

        function selectAssessmentDocument(id) {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data?.append('category', 'user_assessment');
            data?.append('mediaable_id', AssessmentID);
            data?.append('document_id', id)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    AssessmentsModal(AssessmentID);
                    FurtherInformationAssessments();
                    loading(-1);
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function generateAssessmentMediaInModal(data, GapID) {
            let mediaStatus = ['pending', 'accepted', 'rejected']
            let row = '<div class="col-12 mb-3">';
            row += '<table class="table table-centered mb-0">';
            row += '<thead><tr><th>{{ __("File name") }}</th><th class="text-start">{{ __("Action") }}</th></tr></thead>';
            row += '<tbody>';
            if (data?.length === 0) {
                row += "<tr>";
                row += "<td colspan='2'><div class='text-center py-2'>{{__("Nothing found")}}</div></td>";
                row += "<tr>";
            } else {
                $.each(data, function (k, v) {
                    row += "<tr>";
                    row += '<td style="width: 200px; max-width: 200px;"><h5 class="d-flex align-items-center gap-2 my-0"><i class="far fa-file-pdf fs-3"></i>' + v.full_name + '</h5></td>';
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
                        }
                    } else {
                        row += '<div type="button" class="bg-light py-1 px-2 rounded-pill my-1">{{ __("No media") }}</div>';
                    }
                    row += '<div class="dropdown-menu rounded-3">';

                    $.each(mediaStatus, function (key2, value2) {
                        if (value2 == "pending") {
                            row += '<a class="dropdown-item rounded-3 text-warning" onClick="changeMediaStatus(this)" data-category="user_assessment" data-row-id="' + AssessmentID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Pending") }}</a>';
                        }
                        if (value2 == "accepted") {
                            row += '<a class="dropdown-item rounded-3 text-success" onClick="changeMediaStatus(this)" data-category="user_assessment" data-row-id="' + AssessmentID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted") }}</a>';
                        }
                        if (value2 == "rejected") {
                            row += '<a class="dropdown-item rounded-3 text-danger" onClick="changeMediaStatus(this);showHistory('+v.id+')" data-category="user_assessment" data-row-id="' + AssessmentID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Rejected") }}</a>';
                        }
                    })
                    row += '</div>';
                    row += '</div>';

                    //end status
                    row += '<div class="d-flex align-items-center justify-content-start reject_note ' + (v.reject_note == null ? "d-none" : "") + '">';
                    {{--row += '<a href="javascript:void(0)" class="editable editable-click editable-unsaved media-file-editable me-auto m-2" style="background-color: rgba(0, 0, 0, 0);min-height:15px;font-size:14px;color:red;font-weight:300;border-bottom-color:red !important" data-type="text" data-pk="1"  data-category="gap" data-row-id="' + GapID + '" data-user-id="' + UserId + '" data-status="rejected" data-media-id="' + v.id + '" data-emptytext="{{ __("Click to enter the text (reason for rejection)") }}" data-title="{{ __('Reject note') }}">' + (v.reject_note != null ? v.reject_note : "") + '</a>';--}}
                        row += `<div class="text-danger">${v.status !== "accepted" ? v.reject_note : ""}</div>`
                    row += '</div>';

                    row += '<div class="d-flex align-items-center justify-content-end gap-2">';
                    if (v.file_url) {
                        row += '<a href="javascript:void(0)" onclick=openWindow("' + v.file_url + '") class="text-secondary font-22 h-color-red ' + (v.file_url != null ? '' : 'disabled') + '" ' + (v.file_url != null ? '' : 'disabled') + '><i class="fe-eye"></i></a>';
                    }
                    row += '<label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px"><i class="fa fa-upload"></i>  {{__('Upload file')}} '
                    row += '<input onchange="mediaUpload(this)" data-icon="true" data-category="user_assessment" data-row-id="' + AssessmentID + '" data-user-id="' + UserId + '" data-status="pending" data-media-id="' + v.id + '" type="file" id="file_' + v.id + '" name="file_' + v.id + '" class="form-control border d-none" style="width: 110px;">';
                    row += '</label>'
                    row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaAssessment(${v.id})"></i>`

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

        function openDelMediaAssessment(mediaID) {
            $.confirm({
                title: '{{ __("Are you sure to delete this item?") }}',
                content: '',
                buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        title: '{{ __("Delete") }}',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            let url = "/api/panel/v1/user/" + UserId + "/user-medias/" + mediaID;
                            ajaxSender(url, 'post', 'DELETE', '', function (res) {
                                flash('{{__("delete successfully")}}', 'success');
                                AssessmentsModal(AssessmentID);
                                FurtherInformationAssessments();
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

        function saveAssessmentsForm(object) {
            let modalParent = $("#AssessmentsModal");
            let url = "";
            let data = new FormData();
            data?.append('assessment_date', modalParent.find('input[name="assessment_date"]').val())
            data?.append('assessment_organization', modalParent.find('input[name="assessment_organization"]').val())
            data?.append('course_code', modalParent.find('input[name="course_code"]').val())
            // data?.append('type', 'citizenship')
            // data?.append('status', 'templates')

            if ($(modalParent).find('input#id').val() == 0) {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/assessments";
                data?.append('_method', "POST");
                data?.append('_token', '{{ csrf_token() }}');
            } else {
                url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/assessments/" + $(modalParent).find('input#id').val();
                data?.append('_method', "PUT");
                data?.append('_token', '{{ csrf_token() }}');
            }

            loading(1);
            $.ajax({
                url: url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    let modalParent = $("#AssessmentsModal");
                    $("#AssessmentsModal").find('form')[0].reset();
                    modalParent.modal('hide');
                    loading(-1);
                    flash(response.message, 'success');
                    FurtherInformationAssessments();
                },
                error: function (data) {
                    $.each(data?.responseJSON.errors, function (key, value) {
                        loading(-1);
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function openDeleteAssessmentsModal(id) {
            let url = '{{url('/')}}/api/panel/v1/user/' + UserId + '/assessments/' + id;
            $.confirm({
                title: '{{ __("Delete this item?") }}',
                content: '',
                buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        title: '{{ __("Delete") }}',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            ajaxSender(url, 'post', 'DELETE', '', function (res) {
                                flash('{{__("delete successfully")}}', 'success');
                                FurtherInformationAssessments();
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

        function FurtherInformationAssessments() {
            let parentContent = $(".further-information").find('.assessments-content');
            $(parentContent).html(loadingHtml());
            let url = '/api/panel/v1/user/' + UserId + '/assessments';
            ajaxSender(url, 'get', 'get', '', function (res) {
                let data = res.data;
                getDocumentAssessments();
                generateSpanCounter('assessments-counter', 0, 0, data.length)
                parentContent.html(generateUserAssessmentsRows(data));
            });

            function generateUserAssessmentsRows(data) {
                let row = '';
                if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');
                data?.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    let row = ``;
                    row += `<div class="col-12 col-sm-4">`;
                    row += `<div class="card px-3 py-3 bg-light border-light">`;
                    row += `<div class="">`;
                    row += `<div class="d-flex align-items-center justify-content-start gap-2">`;
                    if (data?.course_code) {
                        row += `<span class="fw-bold text-dark">کد رشته: ${data.course_code}</span>`;
                    } else {
                        row += `<span class="fw-bold text-dark">----------</span>`;
                    }
                    row += `<div class="ms-auto d-flex align-items-center gap-1">`;
                    row += `<a href="javascript:void(0)" onclick="AssessmentsModal(` + data?.id + `)" class="text-primary"><i class="fe-edit-1"></i></a>`;
                    row += `<a href="javascript:void(0)" onclick="openDeleteAssessmentsModal(` + data?.id + `)"  class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `</div>`;
                    row += `<div class="row">`;
                    if (data?.assessment_organization) {
                        row += `<div class="col-sm-6 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("Organization") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.assessment_organization + `</span>`;
                        row += `</div>`;
                    }
                    if (data?.assessment_date) {
                        row += `<div class="col-sm-6 pt-2  text-start">`;
                        row += `<span class="d-block font-12 text-muted">{{ __("Date Received") }}</span>`;
                        row += `<span class="d-block font-16">` + data?.assessment_date + `</span>`;
                        row += `<span class="d-block font-13">` + data?.assessment_date_jalali + `</span>`;
                        row += `</div>`;
                    }
                    row += `</div>`;
                    row += `</div>`;
                    row += `</div>`;
                    return row;
                }
            }
        }


        //citizenship
        {{--function CitizenshipModal(id) {--}}
        {{--    reloadDatepicker('yyyy-mm-dd')--}}
        {{--    let modalParent = $("#CitizenshipModal");--}}
        {{--    $("#CitizenshipModal").find('form')[0].reset();--}}
        {{--    $("#CitizenshipModal").find('.alert-text-input').text('');--}}
        {{--    $('#CitizenshipCountry').val("").change();--}}
        {{--    modalParent.modal('show');--}}
        {{--    if (id > 0) {--}}
        {{--        modalParent.find('.modal-title').html("{{ __("Edit") }}");--}}
        {{--        let url = '/api/panel/v1/user/' + UserId + '/citizenship/' + id;--}}
        {{--        ajaxSender(url, 'get', 'get', '', function (res) {--}}
        {{--            let data = res.data[0];--}}
        {{--            runLocationChanges(--}}
        {{--                data?.country?.id,--}}
        {{--                data?.state?.id,--}}
        {{--                data?.city?.id,--}}
        {{--                $('#CitizenshipCountry'),--}}
        {{--                $('#CitizenshipState'),--}}
        {{--                $('#CitizenshipCity')--}}
        {{--            );--}}
        {{--            modalParent.find('input[name="id"]').val(data?.id);--}}
        {{--            modalParent.find('input[name="start_date"]').val(data?.start_date);--}}
        {{--            modalParent.find('#start_date-alert-text').text(data?.start_date_jalali);--}}
        {{--            modalParent.find('input[name="end_date"]').val(data?.end_date);--}}
        {{--            modalParent.find('#end_date-alert-text').text(data?.end_date_jalali);--}}
        {{--        });--}}
        {{--    } else {--}}
        {{--        modalParent.find('.modal-title').html("{{ __("Create") }}")--}}
        {{--        modalParent.find('input[name="id"]').val(0);--}}
        {{--        runLocationChanges();--}}
        {{--    }--}}
        {{--}--}}

        {{--function saveCitizenshipForm(object) {--}}
        {{--    let modalParent = $("#CitizenshipModal");--}}
        {{--    let url = "";--}}
        {{--    let data = new FormData();--}}
        {{--    data?.append('country_id', modalParent.find('select[name="country_id"]').val())--}}
        {{--    data?.append('start_date', modalParent.find('input[name="start_date"]').val())--}}
        {{--    data?.append('end_date', modalParent.find('input[name="end_date"]').val())--}}
        {{--    data?.append('type', 'citizenship')--}}
        {{--    data?.append('status', 'accepted')--}}

        {{--    if ($(modalParent).find('input#id').val() == 0) {--}}
        {{--        url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/citizenship";--}}
        {{--        data?.append('_method', "POST");--}}
        {{--        data?.append('_token', '{{ csrf_token() }}');--}}
        {{--    } else {--}}
        {{--        url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/citizenship/" + $(modalParent).find('input#id').val();--}}
        {{--        data?.append('_method', "PUT");--}}
        {{--        data?.append('_token', '{{ csrf_token() }}');--}}
        {{--    }--}}

        {{--    loading(1);--}}
        {{--    $.ajax({--}}
        {{--        url: url,--}}
        {{--        type: 'post',--}}
        {{--        data: data,--}}
        {{--        contentType: false,--}}
        {{--        processData: false,--}}
        {{--        success: function (response) {--}}
        {{--            let modalParent = $("#CitizenshipModal");--}}
        {{--            $("#CitizenshipModal").find('form')[0].reset();--}}
        {{--            $('#CitizenshipCountry').val("").change();--}}
        {{--            modalParent.modal('hide');--}}
        {{--            loading(-1);--}}
        {{--            flash(response.message, 'success');--}}
        {{--            FurtherInformationCitizenship();--}}
        {{--        },--}}
        {{--        error: function (data) {--}}
        {{--            $.each(data?.responseJSON.errors, function (key, value) {--}}
        {{--                loading(-1);--}}
        {{--                flash(value[0], 'error');--}}
        {{--            });--}}
        {{--        },--}}
        {{--    });--}}
        {{--}--}}

        {{--function openDeleteCitizenshipModal(id) {--}}
        {{--    let url = '{{url('/')}}/api/panel/v1/user/' + UserId + '/citizenship/' + id;--}}
        {{--    $.confirm({--}}
        {{--        title: '{{ __("Delete this item?") }}',--}}
        {{--        content: '',--}}
        {{--        buttons: {--}}
        {{--            confirm: {--}}
        {{--                btnClass: 'btn-danger',--}}
        {{--                title: '{{ __("Delete") }}',--}}
        {{--                text: '{{ __("Delete") }}',--}}
        {{--                action: function () {--}}
        {{--                    ajaxSender(url, 'post', 'DELETE', '', function (res) {--}}
        {{--                        flash('{{__("delete successfully")}}', 'success');--}}
        {{--                        FurtherInformationCitizenship();--}}
        {{--                    });--}}
        {{--                }--}}
        {{--            },--}}
        {{--            cancel: {--}}
        {{--                title: '{{ __("Cancel") }}',--}}
        {{--                text: '{{ __("Cancel") }}',--}}
        {{--                action: function () {--}}
        {{--                },--}}
        {{--            }--}}
        {{--        }--}}
        {{--    });--}}
        {{--}--}}

        {{--function FurtherInformationCitizenship() {--}}
        {{--    let parentContent = $(".further-information").find('.citizenship-content');--}}
        {{--    $(parentContent).html(loadingHtml());--}}
        {{--    let url = '/api/panel/v1/user/' + UserId + '/citizenship?type=citizenship';--}}
        {{--    ajaxSender(url, 'get', 'get', '', function (res) {--}}
        {{--        let data = res.data;--}}
        {{--        generateSpanCounter(--}}
        {{--            'citizenship-counter',--}}
        {{--            data.filter(item=>item.status == 'failed').length,--}}
        {{--            data.filter(item=>item.status == 'waiting').length,--}}
        {{--            data.filter(item=>item.status == 'accepted').length)--}}
        {{--        parentContent.html(generateCitizenshipRows(data));--}}
        {{--    });--}}

        {{--    function generateCitizenshipRows(data) {--}}
        {{--        let row = '';--}}
        {{--        if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');--}}
        {{--        data?.map((item) => row += generateRow(item));--}}
        {{--        return row;--}}

        {{--        function generateRow(data) {--}}
        {{--            let row = ``;--}}
        {{--            row += `<div class="col-12 col-sm-4">`;--}}
        {{--            row += `<div class="card px-3 py-3 bg-light border-light">`;--}}
        {{--            row += `<div class="">`;--}}
        {{--            row += `<div class="d-flex align-items-center justify-content-start gap-2">`;--}}
        {{--            if (data?.country) {--}}
        {{--                row += `<span class="fw-bold text-dark">{{ __("Citizenship") }} ${data.country.full_name}</span>`;--}}
        {{--            } else {--}}
        {{--                row += `<span class="fw-bold text-dark">----------</span>`;--}}
        {{--            }--}}
        {{--            row += `<div class="ms-auto d-flex align-items-center gap-1">`;--}}
        {{--            row += `<a href="javascript:void(0)" onclick="CitizenshipModal(` + data?.id + `)" class="text-primary"><i class="fe-edit-1"></i></a>`;--}}
        {{--            row += `<a href="javascript:void(0)" onclick="openDeleteCitizenshipModal(` + data?.id + `)"  class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `<div class="row">`;--}}
        {{--            if (data?.start_date) {--}}
        {{--                row += `<div class="col-sm-6 pt-2  text-start">`;--}}
        {{--                row += `<span class="d-block font-12 text-muted">{{ __("Start date") }}</span>`;--}}
        {{--                row += `<span class="d-block font-16">` + data?.start_date + `</span>`;--}}
        {{--                row += `<span class="d-block font-13">` + data?.start_date_jalali + `</span>`;--}}
        {{--                row += `</div>`;--}}
        {{--            }--}}
        {{--            if (data?.end_date) {--}}
        {{--                row += `<div class="col-sm-6 pt-2  text-start">`;--}}
        {{--                row += `<span class="d-block font-12 text-muted">{{ __("End date") }}</span>`;--}}
        {{--                row += `<span class="d-block font-16">` + data?.end_date + `</span>`;--}}
        {{--                row += `<span class="d-block font-13">` + data?.end_date_jalali + `</span>`;--}}
        {{--                row += `</div>`;--}}
        {{--            }--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            return row;--}}
        {{--        }--}}
        {{--    }--}}
        {{--}--}}

        //Permanent residency => اقامت داعم
        {{--function PermanentResidencyModal(id) {--}}
        {{--    reloadDatepicker('yyyy-mm-dd')--}}
        {{--    let modalParent = $("#PermanentResidencyModal");--}}
        {{--    $("#PermanentResidencyModal").find('form')[0].reset();--}}
        {{--    $("#PermanentResidencyModal").find('.alert-text-input').text('');--}}
        {{--    $('#PermanentResidencyCountry').val("").change();--}}
        {{--    modalParent.modal('show');--}}
        {{--    if (id > 0) {--}}
        {{--        modalParent.find('.modal-title').html("{{ __("Edit") }}");--}}
        {{--        let url = '/api/panel/v1/user/' + UserId + '/citizenship/' + id + '?type=pr';--}}
        {{--        ajaxSender(url, 'get', 'get', '', function (res) {--}}
        {{--            let data = res.data[0];--}}
        {{--            runLocationChanges(--}}
        {{--                data?.country?.id,--}}
        {{--                data?.state?.id,--}}
        {{--                data?.city?.id,--}}
        {{--                $('#PermanentResidencyCountry'),--}}
        {{--                $('#PermanentResidencyState'),--}}
        {{--                $('#PermanentResidencyCity')--}}
        {{--            );--}}
        {{--            modalParent.find('input[name="id"]').val(data?.id);--}}
        {{--            // modalParent.find('input[name="start_date"]').val(data?.start_date);--}}
        {{--            // modalParent.find('input[name="end_date"]').val(data?.end_date);--}}
        {{--        });--}}
        {{--    } else {--}}
        {{--        modalParent.find('.modal-title').html("{{ __("Create") }}")--}}
        {{--        modalParent.find('input[name="id"]').val(0);--}}
        {{--        runLocationChanges();--}}
        {{--    }--}}
        {{--}--}}

        {{--function savePermanentResidencyForm(object) {--}}
        {{--    let modalParent = $("#PermanentResidencyModal");--}}
        {{--    let url = "";--}}
        {{--    let data = new FormData();--}}
        {{--    data?.append('country_id', modalParent.find('select[name="country_id"]').val())--}}
        {{--    // data?.append('start_date', modalParent.find('input[name="start_date"]').val())--}}
        {{--    // data?.append('end_date', modalParent.find('input[name="end_date"]').val())--}}
        {{--    data?.append('type', 'pr')--}}
        {{--    data?.append('status', 'accepted')--}}

        {{--    if ($(modalParent).find('input#id').val() == 0) {--}}
        {{--        url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/citizenship";--}}
        {{--        data?.append('_method', "POST");--}}
        {{--        data?.append('_token', '{{ csrf_token() }}');--}}
        {{--    } else {--}}
        {{--        url = "{{ url('/') }}/api/panel/v1/user/" + UserId + "/citizenship/" + $(modalParent).find('input#id').val();--}}
        {{--        data?.append('_method', "PUT");--}}
        {{--        data?.append('_token', '{{ csrf_token() }}');--}}
        {{--    }--}}

        {{--    loading(1);--}}
        {{--    $.ajax({--}}
        {{--        url: url,--}}
        {{--        type: 'post',--}}
        {{--        data: data,--}}
        {{--        contentType: false,--}}
        {{--        processData: false,--}}
        {{--        success: function (response) {--}}
        {{--            let modalParent = $("#PermanentResidencyModal");--}}
        {{--            $("#PermanentResidencyModal").find('form')[0].reset();--}}
        {{--            $('#PermanentResidencyCountry').val("").change();--}}
        {{--            modalParent.modal('hide');--}}
        {{--            loading(-1);--}}
        {{--            flash(response.message, 'success');--}}
        {{--            FurtherInformationPermanentResidency();--}}
        {{--        },--}}
        {{--        error: function (data) {--}}
        {{--            $.each(data?.responseJSON.errors, function (key, value) {--}}
        {{--                loading(-1);--}}
        {{--                flash(value[0], 'error');--}}
        {{--            });--}}
        {{--        },--}}
        {{--    });--}}
        {{--}--}}

        {{--function openDeletePermanentResidencyModal(id) {--}}
        {{--    let url = '{{url('/')}}/api/panel/v1/user/' + UserId + '/citizenship/' + id;--}}
        {{--    $.confirm({--}}
        {{--        title: '{{ __("Delete this item?") }}',--}}
        {{--        content: '',--}}
        {{--        buttons: {--}}
        {{--            confirm: {--}}
        {{--                btnClass: 'btn-danger',--}}
        {{--                title: '{{ __("Delete") }}',--}}
        {{--                text: '{{ __("Delete") }}',--}}
        {{--                action: function () {--}}
        {{--                    ajaxSender(url, 'post', 'DELETE', '', function (res) {--}}
        {{--                        flash('{{__("delete successfully")}}', 'success');--}}
        {{--                        FurtherInformationPermanentResidency();--}}
        {{--                    });--}}
        {{--                }--}}
        {{--            },--}}
        {{--            cancel: {--}}
        {{--                title: '{{ __("Cancel") }}',--}}
        {{--                text: '{{ __("Cancel") }}',--}}
        {{--                action: function () {--}}
        {{--                },--}}
        {{--            }--}}
        {{--        }--}}
        {{--    });--}}
        {{--}--}}

        {{--function FurtherInformationPermanentResidency() {--}}
        {{--    let parentContent = $(".further-information").find('.permanent-residency-content');--}}
        {{--    $(parentContent).html(loadingHtml());--}}
        {{--    let url = '/api/panel/v1/user/' + UserId + '/citizenship?type=pr';--}}
        {{--    ajaxSender(url, 'get', 'get', '', function (res) {--}}
        {{--        let data = res.data;--}}
        {{--        generateSpanCounter(--}}
        {{--            'permanent-residency-counter',--}}
        {{--            data.filter(item=>item.status == 'failed').length,--}}
        {{--            data.filter(item=>item.status == 'waiting').length,--}}
        {{--            data.filter(item=>item.status == 'accepted').length)--}}
        {{--        parentContent.html(generateCitizenshipRows(data));--}}
        {{--    });--}}

        {{--    function generateCitizenshipRows(data) {--}}
        {{--        let row = '';--}}
        {{--        if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');--}}
        {{--        data?.map((item) => row += generateRow(item));--}}
        {{--        return row;--}}

        {{--        function generateRow(data) {--}}
        {{--            let row = ``;--}}
        {{--            row += `<div class="col-12 col-sm-4">`;--}}
        {{--            row += `<div class="card px-3 py-3 bg-light border-light">`;--}}
        {{--            row += `<div class="">`;--}}
        {{--            row += `<div class="d-flex align-items-center justify-content-start gap-2">`;--}}
        {{--            if (data?.country) {--}}
        {{--                row += `<span class="fw-bold text-dark">{{ __("Citizenship") }} ${data.country.full_name}</span>`;--}}
        {{--            } else {--}}
        {{--                row += `<span class="fw-bold text-dark">----------</span>`;--}}
        {{--            }--}}
        {{--            row += `<div class="ms-auto d-flex align-items-center gap-1">`;--}}
        {{--            row += `<a href="javascript:void(0)" onclick="CitizenshipModal(` + data?.id + `)" class="text-primary"><i class="fe-edit-1"></i></a>`;--}}
        {{--            row += `<a href="javascript:void(0)" onclick="openDeletePermanentResidencyModal(` + data?.id + `)"  class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `<div class="row">`;--}}
        {{--            if (data?.start_date) {--}}
        {{--                row += `<div class="col-sm-6 pt-2  text-start">`;--}}
        {{--                row += `<span class="d-block font-12 text-muted">{{ __("Start date") }}</span>`;--}}
        {{--                row += `<span class="d-block font-16">` + data?.start_date + `</span>`;--}}
        {{--                row += `</div>`;--}}
        {{--            }--}}
        {{--            if (data?.end_date) {--}}
        {{--                row += `<div class="col-sm-6 pt-2  text-start">`;--}}
        {{--                row += `<span class="d-block font-12 text-muted">{{ __("End date") }}</span>`;--}}
        {{--                row += `<span class="d-block font-16">` + data?.end_date + `</span>`;--}}
        {{--                row += `</div>`;--}}
        {{--            }--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            return row;--}}
        {{--        }--}}
        {{--    }--}}
        {{--}--}}



        //address
        {{--function FurtherInformationAddress(){--}}
        {{--    let parentContent = $(".further-information").find('.address-content');--}}
        {{--    $(parentContent).html(loadingHtml());--}}
        {{--    let url = '/api/panel/v1/addresses?user_id='+UserId;--}}
        {{--    ajaxSender(url, 'get', 'get', '', function (res) {--}}
        {{--        let data = res.data;--}}
        {{--        // getDocumentAssessments();--}}
        {{--        generateSpanCounter('address-counter', 0, 0, data.length)--}}
        {{--        parentContent.html(generateUserAddressRows(data));--}}
        {{--    });--}}

        {{--    function generateUserAddressRows(data) {--}}
        {{--        let row = '';--}}
        {{--        if (data?.length == 0) return emptyList('{{ __("List is empty!") }}');--}}
        {{--        data?.map((item) => row += generateRow(item));--}}
        {{--        return row;--}}

        {{--        function generateRow(data) {--}}
        {{--            let row = ``;--}}
        {{--            row += `<div class="col-12 ">`;--}}
        {{--                row += `<div class="card px-3 py-3 bg-light border-light">`;--}}
        {{--                    row += `<div class="">`;--}}
        {{--                        row += `<div class="d-flex align-items-center justify-content-start gap-2">`;--}}

        {{--                            row += `<div class="ms-auto d-flex align-items-center gap-1">`;--}}
        {{--                                row += `<a href="javascript:void(0)" onclick="changeStatusAddressModalOpen(` + data?.id + `)" data-id="`+data?.id+`" data-bs-toggle2="modal" data-bs-target2="#changeStatusAddressModal" class="text-primary"><i class="fe-edit-1"></i></a>`;--}}
        {{--                                row += `<a href="javascript:void(0)" onclick="openDeleteAddressModal(` + data?.id + `)"  class="text-primary ps-1"><i class="fe-trash-2"></i></a>`;--}}
        {{--                            row += `</div>`;--}}
        {{--                        row += `</div>`;--}}
        {{--                    row += `</div>`;--}}
        {{--                    row += `<div class="row mt-2">`;--}}
        {{--                    row += `<p class="text-left">`;--}}
        {{--                        if (data?.address) {--}}
        {{--                            row += `<span class="fw-bold text-dark">${data.address}</span>`;--}}
        {{--                        } else {--}}
        {{--                            row += `<span class="fw-bold text-dark">----------</span>`;--}}
        {{--                        }--}}
        {{--                        if (data?.status == 'notAccepted') {--}}
        {{--                            row += `<span class="font-12 d-inline text-warning mx-2"><i class="fa fa-exclamation-circle"></i>rejected</span>`;--}}
        {{--                        }--}}
        {{--                        if (data?.status == 'waiting') {--}}
        {{--                            row += `<span class="font-12 d-inline text-info mx-2"><i class="fa fa-info-circle"></i>waiting</span>`;--}}
        {{--                        }--}}
        {{--                        if (data?.status == 'accepted') {--}}
        {{--                            row += `<span class="font-12 d-inline text-success mx-2"><i class="fa fa-check-circle"></i></span>`;--}}
        {{--                        }--}}
        {{--                    row += `</p>`;--}}
        {{--                    row += `</div>`;--}}
        {{--                    row += `<div class="row" dir="ltr">`;--}}
        {{--                            if (data?.from_date) {--}}
        {{--                                row += `<div class="col-sm-3 pt-2  text-left">`;--}}
        {{--                                row += `<span class="d-block font-12 text-muted">From date</span>`;--}}
        {{--                                row += `<span class="d-block font-16">` + data?.from_date + `</span>`;--}}
        {{--                                row += `<span class="d-block font-13">` + data?.show_from_date_jalali + `</span>`;--}}
        {{--                                row += `</div>`;--}}
        {{--                            }--}}
        {{--                            if (data?.from_date) {--}}
        {{--                                row += `<div class="col-sm-3 pt-2  text-left">`;--}}
        {{--                                row += `<span class="d-block font-12 text-muted">To date</span>`;--}}
        {{--                                row += `<span class="d-block font-16">` + data?.to_date + `</span>`;--}}
        {{--                                row += `<span class="d-block font-13">` + data?.show_to_date_jalali + `</span>`;--}}
        {{--                                row += `</div>`;--}}
        {{--                            }--}}
        {{--                            if (data?.country && data?.state && data?.city) {--}}
        {{--                                row += `<div class="col-3 pt-2  text-left">`;--}}
        {{--                                row += `<span class="d-block font-12 text-muted">Location</span>`;--}}
        {{--                                row += `<span class="d-inline font-16">` + data?.country.name+', ' + `</span>`;--}}
        {{--                                row += `<span class="d-inline font-16">` + data?.state.name+', ' + `</span>`;--}}
        {{--                                row += `<span class="d-inline font-16">` + data?.city.name+'' + `</span>`;--}}
        {{--                                row += `</div>`;--}}
        {{--                            }--}}
        {{--                            if (data?.zip_code) {--}}
        {{--                                row += `<div class="col-3 pt-2  text-left">`;--}}
        {{--                                row += `<span class="d-block font-12 text-muted">zip code</span>`;--}}
        {{--                                row += `<span class="d-inline font-16">` + data?.zip_code +', ' + `</span>`;--}}
        {{--                                row += `</div>`;--}}
        {{--                            }--}}

        {{--                    row += `</div>`;--}}
        {{--                row += `</div>`;--}}
        {{--            row += `</div>`;--}}
        {{--            return row;--}}
        {{--        }--}}
        {{--    }--}}
        {{--}--}}

        {{--function openDeleteAddressModal(id){--}}
        {{--    let url = '{{url('/')}}/api/panel/v1/addresses/' + id;--}}
        {{--    $.confirm({--}}
        {{--        title: '{{ __("Delete this item?") }}',--}}
        {{--        content: '',--}}
        {{--        buttons: {--}}
        {{--            confirm: {--}}
        {{--                btnClass: 'btn-danger',--}}
        {{--                title: '{{ __("Delete") }}',--}}
        {{--                text: '{{ __("Delete") }}',--}}
        {{--                action: function () {--}}
        {{--                    ajaxSender(url, 'post', 'DELETE', '', function (res) {--}}
        {{--                        flash('{{__("delete successfully")}}', 'success');--}}
        {{--                        FurtherInformationAddress();--}}
        {{--                    });--}}
        {{--                }--}}
        {{--            },--}}
        {{--            cancel: {--}}
        {{--                title: '{{ __("Cancel") }}',--}}
        {{--                text: '{{ __("Cancel") }}',--}}
        {{--                action: function () {--}}
        {{--                },--}}
        {{--            }--}}
        {{--        }--}}
        {{--    });--}}
        {{--}--}}
    </script>
@endpush
