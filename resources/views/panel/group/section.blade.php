<div class="card" id="group-parent">
    <div class="card-body">
        <!-- cta -->
        <div class="row">
            <div class="col">

                <div class="d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-white waves-effect me-3 ms-0" id="back-btn" disabled="disabled">
                        <i class="fe-chevron-right"></i>
                        {{--                        <i class="fe-rotate-ccw"></i>--}}
                        <p class="mb-0">{{ __("back") }}</p>
                    </button>
                    <div class="flex-fill">
                        <h4 class="page-title mt-0">{{ __("File steps") }}</h4>
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item active" id="group_name">{{__('Choose one of the groups below')}}</li>
                            <li class="breadcrumb-item" id="parent_name"></li>
                            <li class="breadcrumb-item d-none" id="child_name"></li>
                        </ol>
                    </div>
                    <div class="btn-group">
                        <button class="btn btn-primary waves-effect waves-light ms-0 me-1"
                                id="adminMissionModalBTN"
                                type="button" data-bs-toggle="modal" data-bs-target="#adminMissionModal">
                            {{ __("Admin missions") }}
                        </button>
                        <button class="btn btn-primary rounded waves-effect waves-light ms-0 me-1"
                                id="addNewGroupToApplyModalBTN"
                                type="button" data-bs-toggle="modal" data-bs-target="#addNewGroupToApplyModal">
                            <i class="fe-plus"></i>{{ __("Add new group") }}
                        </button>

                    </div>
                </div>

                <hr>
            </div>
        </div>
        <div class="row">
            <div class="d-flex flex-wrap GroupContent" id="GroupContent"></div>
        </div>
    </div>
</div>

@include('panel.group.addNewGroupToApplyModal')
@include('panel.group.adminMissionModal')
@include('panel.group.missionsFormModal')
@include('panel.group.missionsFormDoneModal')

@push('css')
    <style>
        .pointer-events-none {
            pointer-events: none;
        }

        #missionsFormModal-parent .nav-link.active {
            color: #ffffff !important;
        }

        .opacity-3 {
            opacity: 0.3;
        }

        #missionsFormDoneModal-parent .nav-link.active {
            color: #ffffff !important;
        }

        .my-group-item {
            position: relative;
            width: 31%;
            min-width: 220px;
            background-color: #fff;
        }

        .modal .my-group-item {
            width: calc(33.33% - 1.5rem);
        }

        .my-group-item:not(.active) {
            filter: grayscale(1) opacity(0.7);
        }

        .my-group-item-effect:hover {
            border-color: #6658dd !important;
            transition: border-color 1s ease;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgb(241 85 108 / 50%);
            }

            100% {
                box-shadow: 0 0 0 10px rgb(241 85 108 / 0%);
            }
        }

        .pulse {
            animation-duration: 1s;
            animation-name: pulse;
            animation-iteration-count: infinite;
        }
        .form-check-input-opacity-1{
            opacity: 1 !important;
        }
        .label-item{
            font-weight: 700 !important;
            margin-inline-end: 3px;
        }
    </style>
@endpush

@push('js')
    <script>
        let GroupParent = $("#group-parent");
        let BackBtn = GroupParent.find("#back-btn");
        let addNewGroupToApplyModalBTN = GroupParent.find("#addNewGroupToApplyModalBTN");
        let adminMissionModalBTN = GroupParent.find("#adminMissionModalBTN");
        let BASE_URL = '{{ url("/api/panel/v1/apply/") }}';
        var Apply_ID = 0;
        var Visa_ID = 0;
        var User_ID = 0;
        var Group_ID = 0;
        var Mission_ID = 0;
        var Structure_id = 0;
        var MissionStructureName = '';

        $(document).ready(function () {
            GetParameterFromUrl();
            GroupListGet();
            runTooltip();
            //$("#addNewGroupToApplyModalBTN").trigger("click");
        });

        function runTooltip() {
            $('[data-toggle="tooltip"]').tooltip()
        }

        function GetParameterFromUrl() {
            let urlParams = new URLSearchParams(window.location.search);
            Apply_ID = urlParams.get('apply_id');
            Visa_ID = urlParams.get('visa_id');
            User_ID = urlParams.get('user_id');
        }

        // ------------------------------------------------------------------------
        // ------------------------------ Group -----------------------------------
        // ------------------------------------------------------------------------
        function GroupListGet() {
            addNewGroupToApplyModalBTN.fadeIn();
            adminMissionModalBTN.fadeOut();
            GroupParent.find('.GroupContent').html(loadingGif());
            GroupParent.find('#parent_name').html('').addClass('d-none');

            let url = BASE_URL + '/' + Apply_ID + '/group';
            ajaxSender(url, 'get', 'get', '', function (response) {
                let data = response.data;
                delayToRun(function () {
                GroupParent.find('#GroupContent').html(generateGroupItem(data));
                GroupParent.find('#group_name').html("{{__('Select one of the groups below')}}");
                runTooltip();
                },0);
            });

            function generateGroupItem(data) {
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, value) {

                        row += '<div class="position-relative my-group-item text-center border border-3  border-light p-3 pb-5 pt-4 mb-3 me-3  my-group-item-effect' + (value.status === 'open' ? ' active ' : '') + '" id="popover-container-' + value.group_id + '">';
                        row += '<a href="javascript:void(0);" class="d-block" onclick="ParentListGet(' + value.group_id + ');">';

                        row += '<img src="' + value.image_url + '" width="60px" height="60px" class="mb-2">';
                        row += '<h5>' + value.full_label + '</h5>';

                        row += '<h5 class="m-0">';
                        //row += '<span class="badge badge-soft-danger"><small>جدید</small></span>';
                        if (value.show_badge > 0) {
                            row += '<span class="badge bg-danger">' + value.show_badge + '</span>';
                        }
                        row += '</h5>';
                        row += '</a>';
                        row += '<div class="d-flex justify-content-between align-items-center position-absolute bottom-0 start-0 w-100 p-2 bg-light">';
                        row += '<div class="w-75 d-flex flex-fill">';
                        row += '<span  class="mx-2">{{ __("Status") }}:</span>';
                        row += '<div class="form-check form-switch">';
                        row += '<input type="checkbox" data-group-status="' + value.status + '"  onchange="GroupChangeStatus(this);" data-group-id="' + value.group_id + '" class="form-check-input" id="customSwitch' + value.group_id + '" ' + (value.status === 'open' ? 'checked' : '') + ' >';
                        row += '<label class="form-check-label ' + (value.status === 'open' ? 'text-success' : 'text-secondary') + '" for="customSwitch' + value.group_id + '"><small>' + (value.status === 'open' ? '{{ __("Active") }}' : '{{ __("Not Active") }}') + ' </small></label>';
                        row += '</div>';
                        row += '</div>';
                        row += '<button type="button" class="btn btn-sm btn-danger waves-effect waves-light p-1 lh-1" data-bs-target="#delete-group" data-bs-toggle="modal" onclick="GroupDel(' + value.group_id + ');">';
                        row += '<i class="fe-trash"></i>';
                        row += '</button>';
                        row += ' </div>';
                        if (value.status === 'close') {
                            row += '<button type="button" class="btn btn-lg position-absolute top-0 end-0 p-2 lh-1"  data-toggle="tooltip" data-placement="top" title="' + value.reject_note + '">';
                            row += '<i class="fe-info"></i>';
                            row += '</button>';
                        }
                        row += '</div>';


                    });
                } else {
                    row += 'oh noo oh no oh no no no no';
                }
                return row;
            }

            function createItem() {
                return true;
            }
        }

        function GroupDel(id) {
            let url = BASE_URL + '/' + Apply_ID + '/group/' + id;
            //console.log(url);
            $.confirm({
                title: '{{ __("Delete this group from the file?") }}',
                content: '{{ __("If this group has not a subset, you can delete it") }}',
                type: 'red',
                typeAnimated: true,
                draggable: true,
                dragWindowBorder: false,
                buttons: {
                    confirm: {
                        text: '{{ __("Delete") }}',
                        btnClass: 'btn-red',
                        action: function () {
                            ajaxSender(url, 'DELETE', 'DELETE', '', function (response) {
                                let data = response.data;
                                flash('{{ __("Successfully removed") }}');
                                GroupListGet();
                            });
                        }
                    },
                    cancel: {
                        text: '{{ __("Cancel") }}',
                        btnClass: '',
                        action: function () {
                        }
                    },
                }
            });

        }

        function GroupChangeStatus(object) {
            let oldState = !$(object).is(':checked');
            let status = $(object).attr('data-group-status');
            let content = '<form action="" class="formName pt-2">';
            content += '<div class="form-group text-center">';
            content += '<i class="dripicons-warning text-warning d-block " style="font-size:36px"></i>';
            content += '<span class="d-block" style="font-size:16px">{{ __("Enter the reason for the group status change") }}</span>';
            content += '<textarea type="text" rows="5" class="name form-control" dir="auto" required ' + ((status === "close") ? "disabled=disabled" : "") + '></textarea>';
            content += '</div>';
            content += '</form>';

            let changeStatusBTN = "{{ __("Change status to") }} " + ((status === "close") ? "{{ __("active") }}" : "{{ __("inactive") }}");
            $.confirm({
                title: '',
                content: content,
                buttons: {
                    formSubmit: {
                        text: changeStatusBTN,
                        btnClass: (status === "close") ? 'btn-success' : 'btn-danger',
                        action: function () {
                            var reject_note = this.$content.find('.name').val();
                            if (status === "open") {
                                if (reject_note.length === 0) {
                                    flash('{{__("Write down the reason for your deactivation")}}', 'error')
                                    return false;
                                } else {
                                    let url = BASE_URL + '/' + Apply_ID + '/group/' + $(object).attr('data-group-id');
                                    let param = 'reject_note=' + reject_note + '&status=' + (!oldState === true ? 'open' : 'close');
                                    ajaxSender(url, 'post', 'PATCH', param, function (response) {
                                        let data = response.data;
                                        GroupListGet();
                                    });
                                }
                            } else {
                                let url = BASE_URL + '/' + Apply_ID + '/group/' + $(object).attr('data-group-id');
                                let param = 'reject_note=' + reject_note + '&status=' + (!oldState === true ? 'open' : 'close');
                                ajaxSender(url, 'post', 'PATCH', param, function (response) {
                                    let data = response.data;
                                    GroupListGet();
                                });
                            }
                        }
                    },
                    cancel: {
                        text: '{{ __("Cancel") }}',
                        action: function () {
                            $(object).attr('checked', 'checked');
                            $(object).prop('checked', oldState);
                        }
                    },
                },
                onContentReady: function () {
                    // bind to events
                    var jc = this;
                    this.$content.find('form').on('submit', function (e) {
                        // if the user submits the form by pressing enter in the field.
                        e.preventDefault();
                        jc.$$formSubmit.trigger('click'); // reference the button and click it
                    });
                }
            });

        }

        // ------------------------------------------------------------------------
        // ------------------------------ Parent ----------------------------------
        // ------------------------------------------------------------------------
        function ParentListGet(group_id) {
            Group_ID = group_id;
            BackBtn.attr('onclick', 'GroupListGet()');
            BackBtn.removeAttr('disabled');
            addNewGroupToApplyModalBTN.fadeOut();
            adminMissionModalBTN.fadeOut();
            GroupParent.find('#GroupContent').html(loadingGif());
            GroupParent.find('#parent_name').html('').addClass('d-none');
            // GroupParent.find('#parent_name');

            // get group information
            let ShowGroupURL = BASE_URL + '/' + Apply_ID + '/group/' + Group_ID;
            ajaxSender(ShowGroupURL, 'get', 'get', '', function (response) {
                let data = response.data;
                GroupParent.find('#group_name').html(data.full_label);

            });

            //get group missions
            let url = BASE_URL + '/' + Apply_ID + '/group/' + Group_ID + '/mission';
            ajaxSender(url, 'get', 'get', '', function (response) {
                let data = response.data;

                delayToRun(function () {
                GroupParent.find('#GroupContent').html(generateParentItem(data));
                runTooltip();
                }, 1000);
            });

            function generateParentItem(data) {
                let row = '';
                if (data.length > 0) {

                    $.each(data, function (key, value) {
                        row += '<div class="row col-12"  id="parentItem-' + value.id + '">';
                        row += '<div class="d-flex justify-content-between align-items-center mb-2 px-2 py-1 border border-2 border-light text-dark">';
                        row += '<div class="d-flex justify-content-between align-items-center flex-fill ms-2 me-0">';
                        row += '<div>';
                        row += (key+1)+' - ';
                        row += '<h5 class="d-inline-block">' + value.full_name + '</h5>';
                        row += '<span class="mx-1 text-secondary">(' + value.all_step_badge + ')</span>';
                        if (value.waiting_count_badge > 0) {
                            row += '<span class="badge bg-danger ms-1 font-12">' + value.waiting_count_badge + '</span>';
                        }
                        row += '</div>';
                        row += '<h5 class="m-0">';
                        row += '<span class="badge badge-soft-secondary"> ' + value.sending_count_badge + ' {{ __("Form From") }} ' + value.all_step_badge + ' <small> {{ __("Form Completed") }}</small></span>';
                        //row += '<span class="badge bg-danger">2</span>';
                        row += '</h5>';
                        row += '</div>';
                        row += '<div class="btn-group btn-group-200 ms-2">';
                        row += '<button class="btn btn-link btn-sm btn-soft-primary waves-effect p-1" onclick="MissionGet(' + value.id + ')" type="button">';
                        row += '<small>{{ __("Show") }}</small><i class="fe-eye mx-1"></i>';
                        row += '</button>';
                        row += '</div>';
                        row += '</div>';
                        row += '</div>';
                    });
                } else {
                    row += 'oh noo oh no oh no no no no';
                }
                return row;
            }
        }


        //--------------------------------------------------------------------
        //------------------------- get mission item -------------------------
        //--------------------------------------------------------------------
        function MissionGet(mission_id) {
            Mission_ID = mission_id;
            BackBtn.attr('onclick', 'ParentListGet(' + Group_ID + ')');
            adminMissionModalBTN.fadeIn();
            GroupParent.find('#GroupContent').html(loadingGif());


            // get parent information
            let ShowGroupURL = BASE_URL + '/' + Apply_ID + '/group/' + Group_ID + '/mission/' + Mission_ID;
            ajaxSender(ShowGroupURL, 'get', 'get', '', function (response) {
                let data = response.data;
                GroupParent.find('#parent_name').html(data.full_name).removeClass('d-none');
            });


            let url = BASE_URL + '/' + Apply_ID + '/group/' + Group_ID + '/mission/' + Mission_ID + '/structure';
            ajaxSender(url, 'get', 'get', '', function (response) {
                let data = response.data;
                //console.log(data)
                delayToRun(function () {
                GroupParent.find('#GroupContent').html(generateParentItem(data));
                runTooltip();
                }, 1000);
            });

            function generateParentItem(data) {
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        row += '<div class="row col-12"  id="mission-' + value.id + '">';
                        row += '<div class="d-flex justify-content-between align-items-center mb-2 px-2 py-1 border border-2 border-light text-dark">';
                        row += '<div class="d-flex justify-content-between align-items-center flex-fill ms-2 me-0">';
                        row += '<div>';
                        row += (key+1)+' - ';
                        row += '<h5 class="d-inline-block mission-title">' + value.full_name + '</h5>';
                        if (value.show_badge > 0) {
                            row += '<span class="badge bg-danger ms-1 font-12">' + value.show_badge + '</span>';
                        }
                        row += '</div>';
                        row += '<h5 class="m-0">';

                        if (value.status && value.status === 'notSend') {
                            row += '<span class="badge bg-light text-muted mx-1">';
                            if (value.show_badge && value.show_badge > 0) {
                                row += '<small class=" ms-1">' + value.show_badge + '{{ __("Item") }} </small>';
                            }
                            row += '<span class="">{{__("Not Send")}}</span>';
                            row += '</span>';
                        }
                        if (value.status && value.status === 'accepted') {
                            row += '<span class="badge bg-success mx-1">';
                            if (value.show_badge && value.show_badge > 0) {
                                row += '<small class=" ms-1">' + value.show_badge + '{{ __("Item") }} </small>';
                            }
                            row += '<span class="">{{__("Accepted")}}</span>';
                            row += '</span>';
                        }
                        if (value.status && value.status === 'waiting') {
                            row += '<span class="badge bg-warning mx-1">';
                            if (value.show_badge && value.show_badge > 0) {
                                row += '<small class=" ms-1">' + value.show_badge + '{{ __("Item") }} </small>';
                            }
                            row += '<span class="">{{ __("Awaiting approval") }}</span>';
                            row += '</span>';
                        }
                        if (value.status && value.status === 'notAccepted') {
                            row += '<span class="badge bg-danger mx-1">';
                            if (value.show_badge && value.show_badge > 0) {
                                row += '<small class=" ms-1">' + value.show_badge + '{{ __("Item") }} </small>';
                            }
                            row += '<span class="">{{ __("Not accepted") }} </span>';
                            row += '</span>';
                        }

                        row += '</h5>';
                        row += '</div>';
                        row += '<div class="btn-group btn-group-200 ms-2">';
                        row += '<button class="btn btn-link btn-sm btn-soft-primary waves-effect px-1" data-structure-id="' + value.id + '" onclick="FormCheckOpenModal(this);" type="button" >';
                        row += '<small>{{ __("Show") }}</small><i class="fe-eye ms-1"></i>';
                        row += '</button>';
                        row += '</div>';
                        row += '</div>';
                        row += '</div>';
                    });
                } else {
                    row += 'oh noo oh no oh no no no no';
                }
                return row;
            }
        }


        //--------------------------------------------------------------------
        //--------------------------- form modal -----------------------------
        //--------------------------------------------------------------------
        function FormCheckOpenModal(object) {
            Structure_id = $(object).attr('data-structure-id');
            MissionStructureName = $(object).closest('div#mission-' + Structure_id).find('.mission-title').html();
            let isDone = false;
            let url = BASE_URL + '/' + Apply_ID + '/group/' + Group_ID + '/mission/' + Mission_ID + '/structure/' + Structure_id + '/form';
            ajaxSender(url, 'get', 'get', '', function (response) {
                let data = response.data;
                $.each(data, function (key, value) {
                    isDone = value.type === "done" && !isDone;
                });
                delayToRun(function () {
                    isDone ? $("#missionsFormDoneModal").modal("show") : $("#missionsFormModal").modal("show");
                }, 200);
            });
        }


    </script>
    {{--    data-bs-toggle="modal" data-bs-target="#missionsFormModal"--}}
@endpush
