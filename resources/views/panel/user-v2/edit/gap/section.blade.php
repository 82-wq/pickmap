@push('js')
    <script type="text/template"
            id="gap">
        @include('panel.user.edit.gap.GapFormModal')

        <div class="modal fade" id="gap-del-modal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="exampleModalLabel">{{__("Delete")}}</h5>
                    </div>
                    <div class="modal-body">{{__("Are you sure?")}}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark"
                                onclick="$('#gap-del-modal').modal('hide')"
                                data-dismiss="modal">{{__("Close")}}</button>
                        <button type="button" class="btn btn-danger send-del-req"
                                onclick="deleteGap()">{{__("Yes")}}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane gap show active"
             id="GapContent">
            <div class="d-flex align-items-center pt-3 pb-4 justify-content-start">
                <h3 class="fw-bold">{{ __("User panel other") }}</h3>
                <div class="ms-auto d-flex align-items-center gap-1">
                    <button class="btn btn-primary"
                            onclick="addGap()">
                        <i class="fe-plus"></i>
                        {{ __("Add") }}
                        <i></i>
                    </button>
                    <div class="d-flex align-items-center gap-1 "
                         id="gap-status"></div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-3 d-none"
                     id="has_gap_experience">
                    <div class="bg-soft-primary rounded-3 px-3 py-2">
                        <h4 class="d-flex align-items-center gap-1">
                            <i class="fe-check-square text-primary"></i>
                            <small>{{ __("The user has declared that he has a gap history") }}</small>
                        </h4>
                    </div>
                </div>
                <div class="">
                    <div id="gap-container" class="ms-0 mb-3"></div>
                </div>
            </div>
        </div>
    </script>
    <script>
        // ----------------------------
        // ------gap EXPERIENCE-------
        // ----------------------------

        var GapID = 0;



        //get data
        function getGapData() {
            loading(1);
            let GetDataUrl = '/api/panel/v1/user/' + UserId + '/gaps';
            ajaxSender(GetDataUrl, 'get', 'get', '', function (res) {
                let GapData = res.data.gaps;
                let GapStatusList = res.data.status;
                let GapStatus = res.data.gap_status;
                $("#gap-status").html(generateSectionStatusItems(GapStatusList, GapStatus, 'gap_status', 'gap'))
                $("#gap-container").html(generateRows(GapData));
                if (res.data.is_gap_experience_force) {
                    $('#is_gap_experience_force').removeClass('d-none');
                    $('#is_gap_experience_force_check').prop('checked', true);
                } else {
                    $('#is_gap_experience_force').addClass('d-none');
                    $('#is_gap_experience_force_check').prop('checked', false);
                }
                loading(-1);
            })

            function generateRows(data) {
                let row = '';
                data.forEach((item) => {
                    let doc = "";
                    if(item?.medias){
                        item?.medias?.forEach((ele)=> {
                            doc += `<div class="text-white fw-light ${ele.status === "accepted" ? "bg-success" : ele.status === "rejected" ? "bg-danger" : ele.status === "pending" ? "bg-warning" :"bg-secondary" } px-1 rounded-pill">${ele.full_name}</div>`
                        })
                    }
                    row += `
                    <div class="mb-2 cursor-pointer" onclick="editGap(${item.id})" >
                        <div class="border rounded-3 p-3 bg-light shadow-hover gap-exp-box-${item.id}">
                            <div class="mb-2 d-flex">
                                <div class="fw-semibold text-dark my-0 py-1 text-truncate w-100 text-nowrap" style="font-size:18px">${item.title}</div>
                            </div>

                            <div class="d-flex align-items-center flex-wrap justify-content-start" style="gap: 20px 20px; ">
                                <div>
                                    <div class="text-muted text-nowrap" style="font-size:12px">{{ __("Start date") }}</div>
                                    <div class="text-dark text-nowrap" style="font-size:16px">
                                    ${item.from_date ?? '--'}
                                    <span class="more-info-text d-block font-11 ">${item.from_date_jalali ?? '--'}</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-muted text-nowrap" style="font-size:12px">
                                     {{ __("End date") }}
                                        </div>
                                                        <div class="text-dark text-nowrap" style="font-size:16px">
                                    ${item.to_date ?? '--'}
                                     <span class="more-info-text d-block font-11 ">${item.to_date_jalali ?? '--'}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-end mt-2">
                                <div>
                                    ${doc && (`<div class="d-flex gap-1 flex-wrap">${doc}</div>`)}
                                </div>
                                <div class="d-flex gap-1">
                                    <div onclick="editGap(${item.id})"><img src="/assets/images/icon/pen.svg"></div><div class="d-flex"></div>
                                    <div class="dropdown">
                                        <i class="fe-more-vertical p-1" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                           aria-haspopup="true" onclick="event.stopPropagation()" aria-expanded="false">
                                        </i>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                           <button type="button" class="dropdown-item" onclick="deleteGapModal(${item.id})">
                                                {{__("Delete")}}
                                           </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>`
                })

                return row;
            }
        }

        function deleteGapModal(id){
            $('#gap-del-modal').modal('show');
            $('#gap-del-modal').find('.send-del-req').attr('onclick','deleteGap('+id+')');
        }

        //delete done
        function deleteGap(id) {
            loading(1);
            let url = "/api/panel/v1/user/" + UserId + "/gaps/" + id;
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
                    getGapData();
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
            $('#gap-del-modal').modal('hide');
        }

        //form helper
        function checkIsUntilGapNow(object) {
            if ($(object).is(':checked')) {
                $('#gapForModalBody').find("#to_date_gapModal").val('').prop('disabled',true);
            } else {
                $('#gapForModalBody').find("#to_date_gapModal").val('').prop('disabled',false);
            }
        }

        //save & update Gap DONE!
        function saveGapForm() {
            let parent = $("#gapForModalBody");
            let id = parent.find('input[name="id"]').val();
            let Url = '/api/panel/v1/user/' + UserId + '/gaps'; // for create
            let method = 'POST';
            let mode = 'add';
            if (id > 0) {
                Url = '/api/panel/v1/user/' + UserId + '/gaps/' + id; // for update
                method = 'PUT';
                mode = 'update';
            }

            let data = new FormData;
            let is_until_now = parent.find('input[name="is_until_now"]').is(":checked");
            if (!is_until_now) {
                data.append("to_date", parent.find('#to_date_gapModal').val());
            }
            data.append("title", parent.find('#title').val());
            data.append("from_date", parent.find('#from_date_gapModal').val());
            data.append("is_until_now", (is_until_now ? 1 : 0));
            data.append("description", parent.find('#description').val());
            data.append('_token', '{{ csrf_token() }}');
            data.append("_method", method);
            //send req
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getGapData();
                    $("#GapFormModal").modal('hide');
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        //open modal gap in add mode DONE!
        function addGap() {
            $("#GapFormModal").modal('show');
            $("#GapFormModal").find('form')[0].reset();
            $('#GapFormModal').find(".alert-text-input").text('');
            $("#GapFormModal").find('input[name="id"]').val(0);
            $("#GapFormModal").find('.modal-title').html("{{__("Create user panel other")}}");
            $("#GapFormModal").find('.modal-media').addClass('d-none');
            $("#GapFormModal").find('.modal-media').addClass('d-none');
            $("#GapFormModal").find('input[name="is_until_now"]').prop('checked', false);
            $('#GapFormModal').find("#to_date_gapModal").prop('disabled',false);
        }

        function filterItemGap(object) {
            let value = $(object).val().toLowerCase();
            $(".dropdown-item-gap").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }

        function editGap(id) {
            GapID = id;
            let Url = '/api/panel/v1/user/' + UserId + '/gaps';
            $("#GapFormModal").modal('show');
            $("#GapFormModal").find('.modal-title').html("{{__("Edit other")}}");
            ajaxSender(Url, 'get', 'get', '', function (res) {
                res.data.gaps.filter((item) => (item.id == id ? SetData(item) : null));
            })
            getDocument(id);
            // $("#GapFormModal").forEach(".datepicker", "focusin", function(){
            //     $(this).datepicker();
            // });
            // reloadDatepicker('dd/mm/yyyy')

            function getDocument(GapID) {
                let docUrl = '/api/panel/v1/categories?category=gap&with_documents=1';
                ajaxSender(docUrl, 'get', 'get', '', function (res) {
                    let row = `
                    <div class='mb-2 mx-1 mt-1' style="width:calc(100% - 10px);overflow:auto">
                        <input
                            onclick='this.select()'
                            onkeyup='filterItemGap(this)' id='filter-gap'
                            style="font-size: 13px !important;padding:7px 10px !important";
                            class='form-control form-control-sm p-1 w-100 bg-light rounded-3 ${document.dir === "rtl" ? "rtl" : "ltr"}'
                            placeholder='{{__("Search in list")}}...' type='text'>
                        </input>
                    </div>`;
                    row += '<div style="height: 300px;width: 500px;overflow: auto">';
                    if (res.data.length === 0) {
                        row += "<div class='text-center py-2 w-100'>{{__("Nothing found")}}</div>";
                    } else {
                        res.data.forEach(function (item,index) {
                            let sub ="";
                            item.documents && item.documents?.forEach(function (subEle){
                                sub+= `
                                <a onclick="selectGapDocument(${subEle.id})" href="javascript: void(0);" class="dropdown-item rounded-2 mb-1" >
                                    ${subEle.name}
                                </a>
                            `
                            })
                            row += `  <div id="accordion">
                                    <div class="dropdown-item-gap">
                                      <div>
                                        <div class="dropdown-item rounded-2 justify-content-between cursor-pointer fw-bold bg-light mb-1" style="display: flex;padding: 15px !important;" data-bs-toggle="collapse" href="#gap${index}">
                                            <div>
                                                ${item.name}
                                            </div>
                                            <div>
                                                <i class="fa fa-caret-down"></i>
                                            </div>
                                        </div>
                                      </div>
                                      <div class="px-2 collapse" data-bs-parent="#accordion" id="gap${index}" >
                                        ${sub}
                                      </div>
                                    </div>`
                        })
                    }
                    row += '</div>';
                    $("#GapFormModal").find("#gap-doc").html(row);
                })
            }



            function SetData(data) {
                let is_until_now = false;
                if (data.is_until_now == 1) is_until_now = true;
                $("#GapFormModal").find('input[name="id"]').val(data.id);
                $("#GapFormModal").find('input[name="title"]').val(data.title);
                $("#GapFormModal").find('input[name="from_date"]').val(data.from_date);
                $("#GapFormModal").find('#from_date_gapModal-alert-text').text(data.from_date_jalali);
                if (is_until_now) {
                    $("#GapFormModal").find('input[name="to_date"]').val('').prop('disabled',true);
                } else {
                    $("#GapFormModal").find('input[name="to_date"]').prop('disabled',false);
                }
                $("#GapFormModal").find('input[name="to_date"]').val(is_until_now ? '' : data.to_date);
                $("#GapFormModal").find('#to_date_gapModal-alert-text').text(is_until_now ? '' : data.to_date_jalali);
                $("#GapFormModal").find('input[name="is_until_now"]').prop('checked', is_until_now);
                $("#GapFormModal").find('textarea[name="description"]').val(data.description);
                $("#GapFormModal").find('.modal-media').removeClass('d-none')
                $("#GapFormModal").find('.mediaContent').html(generateGapMediaInModal(data.medias, data.id))
            }

            function generateGapMediaInModal(data, GapID) {
                let mediaStatus = ['pending', 'accepted', 'rejected']
                let row = '<div class="col-12 mb-3">';
                row += '<table class="table table-centered mb-0">';
                row += '<thead><tr><th>{{ __("File name") }}</th><th class="text-start">{{ __("Action") }}</th></tr></thead>';
                row += '<tbody>';
                if (data.length === 0) {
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
                                row += '<a class="dropdown-item rounded-3 text-warning" onClick="changeMediaStatus(this)" data-category="gap" data-row-id="' + GapID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Pending") }}</a>';
                            }
                            if (value2 == "accepted") {
                                row += '<a class="dropdown-item rounded-3 text-success" onClick="changeMediaStatus(this)" data-category="gap" data-row-id="' + GapID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Accepted") }}</a>';
                            }
                            if (value2 == "rejected") {
                                row += '<a class="dropdown-item rounded-3 text-danger" onClick="changeMediaStatus(this);showHistory('+v.id+')" data-category="gap" data-row-id="' + GapID + '" data-user-id="' + UserId + '" data-status="' + value2 + '" data-media-id="' + v.id + '" href="javascript: void(0);">{{ __("Rejected") }}</a>';
                            }
                        })
                        row += '</div>';
                        row += '</div>';

                        //end status
                        row += '<div class="d-flex align-items-center justify-content-start reject_note ' + (v.reject_note == null ? "d-none" : "") + '">';
                        {{--row += '<a href="javascript:void(0)" class="editable editable-click editable-unsaved media-file-editable me-auto m-2" style="background-color: rgba(0, 0, 0, 0);min-height:15px;font-size:14px;color:red;font-weight:300;border-bottom-color:red !important" data-type="text" data-pk="1"  data-category="gap" data-row-id="' + GapID + '" data-user-id="' + UserId + '" data-status="rejected" data-media-id="' + v.id + '" data-emptytext="{{ __("Click to enter the text (reason for rejection)") }}" data-title="{{ __('Reject note') }}">' + (v.reject_note != null ? v.reject_note : "") + '</a>';--}}
                        row+=`<div class="text-danger">${v.status !== "accepted" ? v.reject_note : ""}</div>`
                        row += '</div>';

                        row += '<div class="d-flex align-items-center justify-content-end gap-2">';
                        if (v.file_url) {
                            row += '<a href="javascript:void(0)" onclick=openWindow("' + v.file_url + '") class="text-secondary font-22 h-color-red ' + (v.file_url != null ? '' : 'disabled') + '" ' + (v.file_url != null ? '' : 'disabled') + '><i class="fe-eye"></i></a>';
                        }
                        row += '<label class="border px-2 py-1 bg-light cursor-pointer text-nowrap" style="border-radius:10px"><i class="fa fa-upload"></i>  {{__('Upload file')}} '
                        row += '<input onchange="mediaUpload(this)" data-icon="true" data-category="gap" data-row-id="' + GapID + '" data-user-id="' + UserId + '" data-status="pending" data-media-id="' + v.id + '" type="file" id="file_' + v.id + '" name="file_' + v.id + '" class="form-control border d-none" style="width: 110px;">';
                        row += '</label>'
                        row += `<i class="mdi mdi-trash-can-outline text-danger fs-3 cursor-pointer" onclick="openDelMediaGap(${v.id})"></i>`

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
        }


        function selectGapDocument(id) {
            loading(1);
            let Url = '/api/panel/v1/user/' + UserId + '/user-medias';
            let data = new FormData;
            data.append('category', 'gap');
            data.append('mediaable_id', GapID);
            data.append('document_id', id)
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    editGap(GapID);
                    getGapData();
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


        //delete media Gap
        function openDelMediaGap(mediaID){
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
                                editGap(GapID);
                                getGapData();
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
    </script>
@endpush

