@extends(panelBladeType(), ["page_title"=> __('Groups')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"Name", "data"=> "name", "className"=> "text-center"],
        ["name"=>"English name", "data"=> "en_name", "className"=> "text-center"],
        ["name"=>"Visa", "data"=> 'visas', "className"=> "text-center", "bSortable"=> false],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
             'active'=> __("Group information"),
             'items' => [
                 ['title'=>__('Groups'),'url' => route('groups.index')]
             ],
        ])@endcomponent
        <div class="row">
            <!-- task details -->
            <div class="col-xl-4 col-lg-5 col-md-12" id="head-parent">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h4 class="page-title flex-fill mb-3">{{ __("Head of categories") }}</h4>
                                <div class="col-12 mb-3">
                                    @component('components.form.input',[
                                        'name'=>'headMissionSearch',
                                        'placeholder' => 'Add group heads among missions',
                                        'class' => 'js-filter-input-form  ',
                                        'autocomplete' => 'off',
                                        'dropdown' => true,
                                    ])@endcomponent
                                </div>

                                <ul id="HeadMissionList" class="list-unstyled"></ul>

                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <!-- end card-body -->
                </div>
                <!-- end card-->
            </div>
            <!-- end col -->

            <div class="col-xl-8 col-lg-7 col-md-12">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card text-white text-xs-center" id="group-content">
                            <div class="card-body">
                                <h4 class="page-title"></h4>
                                <h5 class="text-muted fw-light">
                                    سردسته موردنظر خود را انتخاب نمایید
                                </h5>
                                <hr>
                                <div class="row mt-4 py-4">

                                    <div class="col text-center">

                                        <img src="{{ asset('assets/panel/images/not-found.svg') }}" alt="">

                                        <h3 class="mt-4">مدیریت دسته‌های گروه</h3>
                                        <p class="text-muted mb-3">از بین سردسته‌ها یک مورد را انتخاب کنید</p>

                                        <button type="button"
                                                onclick="runAnimation('head-parent', 'animate__shakeY');"
                                                class="btn btn-lg btn-success waves-effect waves-ligh">
                                            <i class="fe-edit"></i>
                                            انتخاب سردسته
                                        </button>
                                    </div>
                                </div>
                                <!-- end row -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('panel.group.deleteModal')
    @include('panel.group.doneModal')
    @include('panel.group.automaticConfirmationModal')
    @include('panel.group.formBuilderModal')
    @include('panel.group.addExpertToMissionModal')
@endsection

@push('css')
    {{--    <link href="{{ asset('assets/panel/libs/quill/quill.core.css') }}" rel="stylesheet" type="text/css" />--}}
    {{--    <link href="{{ asset('assets/panel/libs/quill/quill.bubble.css') }}" rel="stylesheet" type="text/css" />--}}
    <style>
        div.list-item.bg-purple {
            background-color: #6658dd !important;
            color: #fff !important;
        }

        div.list-item.bg-purple button {
            color: #fff !important;
        }

        div.list-item.bg-purple button.btn-white:focus {
            color: #6658dd !important;
        }

        .bg-placeholder {
            background-color: #fff !important;
            border: 2px dashed rgb(247 184 75 / 30%) !important;
        }

        .unselected-list .bg-light {
            background-color: transparent !important;
            border-bottom: 1px solid #f3f7f9;
            margin-bottom: 0 !important;
        }


        .task-item:before {
            top: calc(50% - 10px) !important;
            line-height: 1 !important;
        }

        .list-icon {
            width: 60px;
            min-width: 60px;
            margin: 0 15px;
            text-align: center;
        }

        .list-icon i {
            opacity: .3;
            color: #6658dd;
            font-size: 24px;
        }

        .list-icon small {
            display: block;
            font-size: 10px;
            padding: 0 5px;
            margin-top: -13px;
            border-radius: 50px;
            background-color: hsl(246deg 66% 61% / 10%);
        }
    </style>
@endpush

@push('js')

    <script type="text/template" id="content-empty-data">
        <div class="card-body">
            <h4 class="page-title"></h4>
            <h5 class="text-muted fw-light">
                سردسته موردنظر خود را انتخاب نمایید
            </h5>
            <hr>
            <div class="row mt-4 py-4">

                <div class="col text-center">

                    <img src="{{ asset('assets/panel/images/not-found.svg') }}" alt="">

                    <h3 class="mt-4">مدیریت دسته‌های گروه</h3>
                    <p class="text-muted mb-3">از بین سردسته‌ها یک مورد را انتخاب کنید</p>

                    <button type="button"
                            onclick="runAnimation('head-parent', 'animate__shakeY');"
                            class="btn btn-lg btn-success waves-effect waves-ligh">
                        <i class="fe-edit"></i>
                        انتخاب سردسته
                    </button>
                </div>
            </div>
            <!-- end row -->
        </div>
    </script>

    <script type="text/template" id="content-data">
        <div class="card-body">
            <div class="row">
                <div class="col-sm-6">
                    <h4 class="page-title">{{ __("Edit the order of options") }}</h4>
                    <h5 class="text-muted fw-light" id="box-title"></h5>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex justify-content-end gap-2">

                        <div style="width: 200px!important;">
                            <select class="form-control select2" name="structure_label_id"
                                    id="structure_label_id"></select>
                        </div>
                        <button class="btn btn-soft-danger" id="deleteMissionHeadBTN" onclick="deleteHead();">
                            <i class="fe-trash me-1"></i>
                            {{ __("Delete") }}
                        </button>

                    </div>
                </div>
            </div>
            <hr>
            <div class="row mt-4">
                <div class="col">
                    <!-- admin tasks -->
                    <div class="mt-4">
                        <div class="d-flex">
                            <a class="text-dark flex-fill" data-bs-toggle="collapse" href="#userMission"
                               aria-expanded="false" aria-controls="userMission">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-chevron-down font-18"></i>
                                    {{ __("Client steps") }}
                                    <span class="text-muted font-14 badge badge-secondary"
                                          id="box_children_client_count">(0)</span>
                                </h5>
                            </a>

                            <div class="dropdown" style="width: 400px">
                                @component('components.form.input',[
                                    'name'=>'mission_user_parent',
                                    'placeholder' => 'Add',
                                    'class' => 'js-filter-input-form  ',
                                    'autocomplete' => 'off',
                                    'dropdown' => true,
                                ])@endcomponent
                            </div>
                        </div>

                        <div class="collapse show" id="userMission">
                            <div class="card mb-0 shadow-none">
                                <div class="card-body pb-0" id="task-list-user">
                                    <ul id="sortableUserMissions" class="list-unstyled"></ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- admin tasks -->
                    <div class="mt-4">
                        <div class="d-flex">
                            <a class="text-dark flex-fill" data-bs-toggle="collapse" href="#adminMission"
                               aria-expanded="false" aria-controls="adminMission">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-chevron-down font-18"></i>
                                    {{ __("Admin steps") }}
                                    <span class="text-muted font-14 badge badge-secondary"
                                          id="box_children_admin_count">(0)</span>
                                </h5>
                            </a>

                            <div class="dropdown" style="width: 400px">
                                @component('components.form.input',[
                                 'name'=>'mission_admin_parent',
                                 'placeholder' => 'Add',
                                 'class' => 'js-filter-input-form  ',
                                 'autocomplete' => 'off',
                                 'dropdown' => true,
                             ])@endcomponent
                            </div>
                        </div>

                        <div class="collapse show" id="adminMission">
                            <div class="card mb-0 shadow-none">
                                <div class="card-body pb-0" id="task-list-admin">
                                    <ul id="sortableAdminMissions" class="list-unstyled"></ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </script>


    <script src="{{ asset('assets/panel/libs/jqueryui/1.13.1/jquery-ui.js') }}"></script>

    <script>
        //parent side bar
        let BASE_URL = "{{ url('/api/panel/v1/group/') }}";
        let BASE_URL_MISSION = "{{ url('/api/panel/v1/mission/') }}";
        let GroupID = {{$group->id}};
        let ParentMissionID = 0;
        let ParentStructureID = 0;
        let ExpertListArray;

        let HeadParent = $("#head-parent");
        //list head mission
        let HeadMissionList = HeadParent.find("#HeadMissionList");
        //if head list is empty show this
        let HeadListEmpty = '<div class="empty-list"><div class="bg-white border-warning bg-placeholder text-muted p-2 mb-2"><div class="d-flex justify-content-between align-items-center"><span class="text-secondary"><i class="fe-info text-warning mx-1"></i>{{ __("No leader selected for this group") }}</span></div></div></div>';


        $(document).ready(function () {
            HeadGetMissions();
            HeadGetMissionList();
            ExpertList();
        });

        //-----------------------------------------------------------------------------------------------
        //-------------------------------  Expert -------------------------------------------------------
        //-----------------------------------------------------------------------------------------------
        function ExpertList() {
            ajaxSender("{{ url('/api/panel/v1/expert') }}", 'get', 'get', '', function (response) {
                ExpertListArray = response.data;
                localStorage.setItem('ExpertList', JSON.stringify(ExpertListArray));
            });
        }


        //-----------------------------------------------------------------------------------------------
        //-------------------------------  Head  --------------------------------------------------------
        //-----------------------------------------------------------------------------------------------
        //get list of missions
        //req & get parent list of missions
        function HeadGetMissions() {
            ajaxSender(BASE_URL_MISSION, 'get', 'get', '?is_head=1', function (response) {
                HeadParent.find("#headMissionSearch-dropdown-menu").html(generateDropdownMissionItem(response.data, 'head'));
            });
        }

        function HeadGetMissionList() {
            //list of mission in head box
            HeadMissionList.html(loadingHtml());
            let HeadMissionUrl = BASE_URL + "/" + GroupID + "/mission";
            ajaxSender(HeadMissionUrl, 'get', 'get', '', function (response) {
                HeadMissionList.html(HeadMissionGenerateItem(response.data));
                //runAnimation('liheadId0','animate__fadeInDown')
                HeadMissionSort();
            });

            //generate list of mission in head list box (side bar)
            function HeadMissionGenerateItem(data) {
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        let array = {
                            'full_name': value.full_name,
                            'structure_id': value.structure_id,
                            'mission_id': value.mission_id,
                            'position': value.position
                        };
                        row += HeadCreateMissionRow(array);
                    });
                } else {
                    row += HeadListEmpty;
                }
                return row;
            }

            //sortable head
            function HeadMissionSort() {
                HeadMissionList.sortable({
                    update: function (event, ui) {
                        var currentId = $($(ui)[0].item).attr('data-structure-id') ? $($(ui)[0].item).attr('data-structure-id') : 1;
                        // console.log("HeadMissionSort");
                        var idsInOrder = HeadMissionList.sortable('toArray', {attribute: 'data-structure-id'});
                        var arr = [];
                        let ii = 1;
                        $.each(idsInOrder, function (key, value) {
                            arr.push({'structure_id': parseInt(value), 'position': parseInt(ii++)});
                        });
                        let HeadUpdateMissionSort = BASE_URL + "/" + GroupID + "/mission/" + currentId;
                        let HeadMissionSortParameter = JSON.stringify({"rows": arr});
                        ajaxSenderJson(HeadUpdateMissionSort, 'post', 'PATCH', HeadMissionSortParameter, function (res) {
                            flash('{{ __("DONE!")}}');
                        });

                    },
                    axis: "y",
                    delay: 100,
                    opacity: 0.5,
                    cursor: "move",
                    key: "sort",
                    helper: "clone",
                    forceHelperSize: true
                });
            }
        }

        //generate single head list of mission row
        function HeadCreateMissionRow(array) {
            let thisRowId = 'liheadId' + array.position;
            let row = '<li id="' + thisRowId + '"   data-structure-id="' + array.structure_id + '">';
            row += '<div class="list-item bg-light p-2 mb-2 rounded-3 shadow-sm" data-structure-id="' + array.structure_id + '">';
            row += '<div class="d-flex justify-content-between align-items-center task-item">';
            row += '<span class="ms-2 me-0 " >' + array.full_name + '</span>';
            row += '<button type="button " onclick="contentGet(this,' + array.structure_id + ',' + array.mission_id + ');" class="btn btn-white btn-sm">{{ __("Show options below") }}</button>';
            row += '</div>';
            row += '</div>';
            row += '</li>';
            return row;
        }

        function deleteHead(object, structure_id) {
            var DeleteURLHead = BASE_URL + '/' + GroupID + '/mission/' + ParentMissionID + '?structure_id=' + structure_id;
            ajaxSender(DeleteURLHead, 'DELETE', 'DELETE', '', function (response) {
                HeadGetMissionList();
                $("#group-content").html($('#content-empty-data').html());
            });
        }


        //-----------------------------------------------------------------------------------------------
        //-------------------------------  Content ------------------------------------------------------
        //-----------------------------------------------------------------------------------------------
        let GroupContent = $("#group-content");
        let UserMission = '';
        let UserListEmpty = '<li><div class="row bg-white bg-placeholder p-2 mb-2"><div class="d-flex justify-content-between align-items-center"><span class="text-secondary"><i class="fe-info text-warning me-1"></i>{{ __("No mission added for user!") }}</span></div></div></li>';

        let AdminMission = '';
        let AdminListEmpty = '<li><div class="row bg-white bg-placeholder p-2 mb-2"><div class="d-flex justify-content-between align-items-center"><span class="text-secondary"><i class="fe-info text-warning me-1"></i>{{ __("No missions added for admin!") }}</span></div></div></li>';


        async function contentGet(object, structure_id, mission_id) {
            ParentStructureID = structure_id;
            ParentMissionID = mission_id;
            HeadMissionList.find('div.list-item').removeClass('bg-purple');
            $(object).closest('div.list-item').toggleClass('bg-purple');
            contentGetMission();
        }

        //get list of missions
        function getListOfMissionsSelect() {
            ajaxSender(BASE_URL_MISSION, 'get', 'get', '', function (response) {
                GroupContent.find("#mission_user_parent-dropdown-menu").html(generateDropdownMissionItem(response.data, 'user'));
                GroupContent.find("#mission_admin_parent-dropdown-menu").html(generateDropdownMissionItem(response.data, 'admin'));
            });
        }

        function contentGetMission() {
            let getMissionContentUrl = BASE_URL + "/" + GroupID + '/mission/' + ParentMissionID + '/structure';
            let structure_label_id = 0;
            let structure_id = 0;
            GroupContent.find("select#structure_label_id").removeAttr('onchange');
            GroupContent.html(loadingHtml())

            ajaxSender(getMissionContentUrl, 'get', 'get', '', function (response) {
                var template = $('#content-data').html();
                structure_id = response?.data?.structure_id;
                structure_label_id = response?.data?.structure_label_id;
                GroupContent.html(template);
                //add title to box h5
                GroupContent.find("h5#box-title").html(response.data.full_name);
                GroupContent.find("span#box_children_client_count").html('(' + response.data.children_client_count + ')');
                GroupContent.find("span#box_children_admin_count").html('(' + response.data.children_admin_count + ')');

                var onclick = "deleteHead(this," + response.data.structure_id + ")";
                GroupContent.find("button#deleteMissionHeadBTN").attr('onclick', onclick)

                UserMission = $("#userMission");
                AdminMission = $("#adminMission");
                getListOfMissionsSelect();
                UserMissionGet(response.data.children_client);
                AdminMissionGet(response.data.children_admin);
                getStructureLabel();
            });

            function getStructureLabel(){
                ajaxSender(`{{ url('/api/panel/v3/structure-labels') }}`, 'get', 'get', '', function (response) {
                    let data = response?.data;
                    if (data.length == 0) return '';
                    let row = '';
                    $.each(data, function (key, value) {
                        row += `<option value="${value.id}"
                                    data-title="${value.title}"
                                    data-en-name="${value.en_title}"
                                    data-structure-id="${structure_id}"
                                    ${value.id == structure_label_id ? 'selected' : ''}>
                                    ${value.full_name}
                            </option>`;
                    });
                    GroupContent.find("select#structure_label_id").html(row).select2();
                    GroupContent.find("select#structure_label_id").val(structure_label_id).change();
                    GroupContent.find("select#structure_label_id").attr('onchange', 'updateStructureLabelId(this)');
                });
                reloadSelect2()
            }


        }

        function updateStructureLabelId(object) {
            let item = $(object).find(":selected");
            let value = $(object).val();
            let structure_id = $(item).attr('data-structure-id')
            let data = new FormData();
            let url = `{{ url('/') }}/api/panel/v3/structure/${structure_id}`;
            data.append('_token', '{{ csrf_token() }}');
            data.append('id', structure_id);
            data.append('structure_label_id', value);
            data.append('update_where', 'structure_label_id');
            data?.append('_method', "PUT");

            $.ajax({
                url: url,
                processData: false,
                contentType: false,
                enctype: 'multipart/form-data',
                type: 'post',
                data: data,
                success: function (response) {
                    flash(response.data, 'success')
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        //-----------------------------------------------------------------------------------------------
        //-------------------------------   UserMission -------------------------------------------------
        //-----------------------------------------------------------------------------------------------
        function UserMissionGet(data) {

            UserMission.find("ul#sortableUserMissions").html(UserGenerateMissions(data));
            //runAnimation('liUserItemID0','animate__fadeInDown')
            UserMissionSort();

            function UserGenerateMissions(data) {
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        row += UserCreateMissionNewRow(value);
                    });
                } else {
                    row += UserListEmpty;
                }
                return row;
            }

            function UserMissionSort() {
                $("#sortableUserMissions").sortable({
                    update: function (event, ui) {
                        var currentId = $($(ui)[0].item).attr('data-structure-id') ? $($(ui)[0].item).attr('data-structure-id') : 1;
                        var idsInOrder = $("#sortableUserMissions").sortable('toArray', {attribute: 'data-structure-id'});
                        var arr = [];
                        let ii = 1;
                        $.each(idsInOrder, function (key, value) {
                            arr.push({'structure_id': value, 'position': parseInt(ii++)});
                        });
                        let UserUpdateMissionSortURL = BASE_URL + "/" + GroupID + "/mission/" + ParentMissionID + "/structure/" + currentId;
                        let UserMissionSortParameter = JSON.stringify({"rows": arr});
                        ajaxSenderJson(UserUpdateMissionSortURL, 'post', 'PATCH', UserMissionSortParameter, function (res) {
                            flash('{{ __("DONE!")}}');
                        });
                    },
                    axis: "y",
                    delay: 100,
                    opacity: 0.5,
                    cursor: "move",
                    key: "sort",
                    helper: "clone",
                    forceHelperSize: true
                });
            }
        }

        function UserCreateMissionNewRow(array) {
            // let row = '<li class="ui-sortable-handle" data-array="'+JSON.stringify(array)+'">';
            let thisID = 'liUserItemID' + array.position;
            let row = "<li id='" + thisID + "' class='ui-sortable-handle' data-structure-id='" + array.structure_id + "' data-array='" + JSON.stringify(array) + "'>";
            row += '<div class="row bg-light p-2 mb-2">';
            row += '<div class="d-flex text-secondary justify-content-between align-items-center task-item">';
            row += '<span class="ms-2 me-0">' + array.full_name + '</span>';

            row += '<div class="btn-group align-items-center">';
            if (array.automatic_confirmation == true) {
                row += '<div dir="ltr" class="text-success" style="width: 46px;">';
                row += '<span class="font-12"><i class="fe-check-circle"></i> {{ __("Auto") }}</span>';
                row += '</div>';
            }

            row += '<div style="min-width: 130px" class="px-1">';
            if (array.form_is_done == true) {
                row += '<span class="btn d-block w-100 btn-soft-success btn-sm ms-1 me-0 disabled" disabled>{{__("Confirmation mode")}}</span>';
            } else if (!array.form_is_done & array.form_object_count > 0) {
                row += '<button type="button" class="btn d-block w-100 btn-blue btn-sm ms-1 me-0" data-bs-toggle="modal" data-bs-target="#form-builder" data-mission-id="' + array.mission_id + '" data-where="client" data-structure-id="' + array.structure_id + '">';
                row += 'نمایش فرم';
                row += '<span class="badge badge-outline-light ms-1 me-0">' + array.form_object_count + '</span>';
                row += '</button>';
            } else {
                row += '<span class="btn d-block w-100 btn-danger btn-sm ms-1 me-0">{{__("First choose type of form")}}</span>';
            }

            row += '</div>'

            row += '<button class="btn btn-white btn-sm dropdown-toggle ms-1 me-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ __("Operations") }}<i class="mdi mdi-chevron-down"></i></button>';
            row += '<div class="dropdown-menu py-2">';

            if (array.form_object_count == 0) {
                row += '<button type="button" class="dropdown-item btn-outline-success waves-effect waves-light  py-1" data-bs-toggle="modal" data-bs-target="#done-modal" data-mission-id="' + array.mission_id + '" data-where="client" data-structure-id="' + array.structure_id + '">{{__("Confirmation form")}}</button>';
            }

            if (array.form_object_count == 0) {
                row += '<button type="button" class="dropdown-item btn-outline-blue waves-effect waves-light  py-1" href="#" data-bs-toggle="modal" data-bs-target="#form-builder" data-mission-id="' + array.mission_id + '" data-where="client" data-structure-id="' + array.structure_id + '">{{__("Advanced form builder")}}</button>';
            }

            if (array.form_object_count > 0) {
                row += '<button type="button" class="dropdown-item btn-outline-success waves-effect waves-light py-1"  data-bs-toggle="modal" data-bs-target="#automaticConfirmationModal" data-mission-id="' + array.mission_id + '" data-edit="1" data-automatic-confirmation="' + array.automatic_confirmation + '" data-where="client" data-structure-id="' + array.structure_id + '">{{ __("Automatic confirmation") }}</button>';
            }

            row += '<div class="dropdown-divider"></div>';
            row += '<button type="button" class="dropdown-item text-danger waves-effect waves-light" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#delete-modal" data-mission-id="' + array.mission_id + '" data-where="client" data-structure-id="' + array.structure_id + '">{{__("Delete")}}</button>';
            row += '</div>';
            row += '</div>';
            row += '</div>';
            row += '</li>';
            return row;
        }


        //-----------------------------------------------------------------------------------------------
        //-------------------------------   AdminMission ------------------------------------------------
        //-----------------------------------------------------------------------------------------------

        function AdminMissionGet(data) {
            AdminMission.find("ul#sortableAdminMissions").html(AdminMissionItem(data));
            //runAnimation('liAdminItemID0','animate__fadeInDown')
            AdminMissionSort();

            function AdminMissionItem(data) {
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        row += AdminCreateMissionNewRow(value);
                    });
                } else {
                    row += AdminListEmpty;
                }
                return row;
            }

            function AdminMissionSort() {
                $("#sortableAdminMissions").sortable({
                    update: function (event, ui) {
                        var currentId = $($(ui)[0].item).attr('data-structure-id') ? $($(ui)[0].item).attr('data-structure-id') : 1;
                        var idsInOrder = $("#sortableAdminMissions").sortable('toArray', {attribute: 'data-structure-id'});
                        var arr = [];
                        let ii = 1;
                        $.each(idsInOrder, function (key, value) {
                            arr.push({'structure_id': value, 'position': parseInt(ii++)});
                        });
                        // console.log(arr);
                        let AdminUpdateMissionSortURL = BASE_URL + "/" + GroupID + "/mission/" + ParentMissionID + "/structure/" + currentId;
                        let AdminMissionSortParameter = JSON.stringify({"rows": arr});
                        ajaxSenderJson(AdminUpdateMissionSortURL, 'post', 'PATCH', AdminMissionSortParameter, function (res) {
                            flash('{{ __("DONE!")}}');
                        });
                    },
                    axis: "y",
                    delay: 100,
                    opacity: 0.5,
                    cursor: "move",
                    key: "sort",
                    helper: "clone",
                    forceHelperSize: true
                });
            }
        }

        //generate single Admin mission row
        function AdminCreateMissionNewRow(array) {
            // console.log(array)
            let thisRowId = 'liAdminItemID' + array.position;
            let row = "<li id='" + thisRowId + "' data-structure-id='" + array.structure_id + "' data-array='" + JSON.stringify(array) + "'>";
            row += '<div class="row bg-light p-2 mb-2">';
            row += '<div class="d-flex text-secondary justify-content-between align-items-center task-item">';
            row += '<span class="ms-2 me-0">' + array.full_name + '</span>';


            row += '<div class="btn-group align-items-center">';

            row += '<div class="mx-2">';
            if (array.form_is_done == true) {
                row += '<span class="btn d-block w-100 btn-soft-success btn-sm ms-1 me-0 disabled" disabled>{{__("Confirmation mode")}}</span>';
            } else {
                row += '<span class="btn d-block w-100 btn-danger btn-sm ms-1 me-0">{{__("First choose type of form")}}</span>';
            }
            row += '</div>';

            if (array.expert != null) {
                row += '<div class="me-3 ms-0" id="tooltips-user" data-bs-toggle="modal" data-id="100" data-bs-target="#add-export-modal" style="">';
                row += ' <img src="' + array.expert.avatar_url + '" alt="image" class="avatar-xs rounded-circle" title="' + array.expert.full_name + '" data-bs-toggle="modal" data-bs-target="#addExpertToMissionModal" data-mission-id="' + array.mission_id + '" data-where="admin" data-structure-id="' + array.structure_id + '" data-expert-id="' + array.expert.id + '">';
                row += '</div>';
            } else {
                row += '<button type="button" class="btn btn-sm btn-outline-blue rounded-pill waves-effect waves-light me-3 ms-0 show" style="width: 24px;height: 24px;padding: 0;font-size: 16px" data-bs-toggle="modal" data-bs-target="#addExpertToMissionModal" data-mission-id="' + array.mission_id + '" data-where="admin" data-structure-id="' + array.structure_id + '" data-expert-id="0">+</button>'
            }
            row += '<div class="action">';
            row += '<button class="btn btn-white btn-sm dropdown-toggle ms-1 me-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ __("Operations") }}<i class="mdi mdi-chevron-down"></i></button>';
            row += '<div class="dropdown-menu py-2">';
            if (array.form_object_count == 0) {
                row += '<button type="button" class="dropdown-item btn-outline-success waves-effect waves-light  py-1" data-bs-toggle="modal" data-bs-target="#done-modal" data-mission-id="' + array.mission_id + '" data-where="admin" data-structure-id="' + array.structure_id + '">{{__("Confirmation form")}}</button>';
            }
            row += '<button type="button" class="dropdown-item text-danger waves-effect waves-light" href="#" data-bs-toggle="modal" data-bs-target="#delete-modal" data-mission-id="' + array.mission_id + '" data-where="admin" data-structure-id="' + array.structure_id + '">{{ __("Delete") }}</button></div>';
            row += '</div>';
            row += '</div>';
            row += '</div>';
            row += '</div>';
            row += '</li>';

            return row;
        }

        //-----------------------------------------------------------------------------------------------
        //-------------------------------   Other function ----------------------------------------------
        //-----------------------------------------------------------------------------------------------
        //adding mission to head list
        function addMission(object, position) {
            let tag = $(object).closest('a.js-box-content-item');
            let id = tag.attr('data-id');
            let where = tag.attr('data-where');
            if (position === 'head') {
                let AddMissionUrl = BASE_URL + "/" + GroupID + "/mission";
                let AddMissionParameter = "mission_id=" + id;
                ajaxSender(AddMissionUrl, 'post', 'post', AddMissionParameter, function (response) {
                    HeadGetMissionList();
                });
            } else if (position === "user") {
                let AddMissionUrl = BASE_URL + "/" + GroupID + '/mission/' + ParentMissionID + '/structure';
                let AddMissionParameter = "type=client" + "&structure_id=" + id;
                ajaxSender(AddMissionUrl, 'post', 'post', AddMissionParameter, function (response) {
                    contentGetMission();
                });
            } else if (position === "admin") {
                let AddMissionUrl = BASE_URL + "/" + GroupID + '/mission/' + ParentMissionID + '/structure';
                let AddMissionParameter = "type=admin" + "&structure_id=" + id;
                ajaxSender(AddMissionUrl, 'post', 'post', AddMissionParameter, function (response) {
                    contentGetMission();
                });

            }
        }

        //generate list of select option mission in search box dropdown (side bar)
        function generateDropdownMissionItem(data, position) {
            let row = '';
            if (data.length > 0) {
                $.each(data, function (key, value) {
                    row += '<a class="d-block text-decoration-none p-2 border-bottom js-box-content-item" data-where="' + position + '" data-id="' + value.id + '" data-fa="' + value.name + '" data-en="' + value.en_name + '" data-search="' + value.full_name + '">';
                    row += '<div class="d-flex justify-content-between align-items-center">';
                    row += '<span>' + value.full_name + '</span>';
                    row += '<button type="button" onclick="addMission(this,&quot;' + position.toString() + '&quot;);" class="btn btn-primary btn-sm waves-effect"><i class="fe-plus"></i></button>';
                    row += '</div>';
                    row += '</a>';
                });
            }
            return row;
        }

        function ajaxSenderJson(url, type = 'get', method = 'post', parameter = null, callback, loading = true, json = false) {
            var settings = {
                "url": url,
                "type": type,
                "method": method,
                "timeout": 0,
                "headers": {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content'),
                    "Authorization": 'Bearer ' + $('meta[name="api_token"]').attr('content'),
                    "Accept": "application/json",
                    "Content-Type": "application/json"
                },
                "data": parameter,
            };
            flash('{{ __("processing ...") }}', 'info')
            $.ajax(settings).done(function (response) {
                callback(response);
            });
        }


    </script>

@endpush


