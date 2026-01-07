<div class="modal fade"
     id="quickAdminMissionModal"
     data-bs-keyboard="false"
     role="dialog"
     aria-labelledby="quickAdminMissionModalTitle"
     aria-hidden="true">
    <div class="modal-dialog modal-xl"
         role="document">
        <div class="modal-content"
             id="quickAdminMissionModal-parent">
            <div class="modal-header">
                <h5 class="modal-title"
                    id="staticBackdropLabel">  {{ __("Admin Step") }}</h5>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">


                <ul class="nav nav-tabs nav-bordered nav-justified quickAdminMissionModalGroup">
                    <li>
                        <span class="d-block text-center p-2 ">

                        <div class=" spinner-border text-primary m-2"
                             role="status"
                             style="    width: 20px;height: 20px;
    float: right;
    top: -13px;
    position: relative;">
                        </div>
                            {{ __("Loading data") }} ...

                            </span>
                    </li>
                </ul>


                <div class="tab-content pt-0 quickAdminMissionModalMission">


                    <div class="tab-pane active"
                         id="group-1">
                        <div class="accordion custom-accordion"
                             id="custom-accordion-one">

                        </div>

                    </div>


                </div>


            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        const quickAdminMissionModalParent = $('#quickAdminMissionModal-parent');
        $('#quickAdminMissionModal').on('shown.bs.modal', function (event) {
            quickAdminMissionModalGetData();
        })

        function quickAdminMissionModalGetData(G_ID=0,M_ID=0) {
            let url = '{{ url('/') }}/api/panel/v1/admin_job?apply_id={{ $apply->id }}'
            ajaxSender(url, 'get', 'get', '', function (res) {
                let data = res.data;
                console.log(data)
                if (data.length > 0) {
                    quickAdminMissionModalParent.find('.quickAdminMissionModalGroup').html(generateQuickAdminMissionModalGroup(data));

                    quickAdminMissionModalParent.find('.quickAdminMissionModalMission').html(generateQuickAdminMissionModalMission(data));
                }
            })
            function generateQuickAdminMissionModalGroup(data) {
                let key = 0;
                let row = '';
                data.map(value => row += generateItem(value));
                return row;

                function generateItem(data) {
                    let row = '';
                    row += '<li class="nav-item">';
                    row += '<a href="#group-' + data.group_id + '" data-bs-toggle="tab" aria-expanded="false" class="nav-link d-flex align-items-center justify-content-center gap-2 py-3 ' + (G_ID == data.group_id ? "active" : (key == 0 ? "active" : ""))  + '">';
                    row += '<img src="' + data.image_url + '" width="24px" height="24px" alt="">';
                    row += '<span>' + data.full_label + '</span>';
                    row += '</a>';
                    row += '</li>';
                    key++;
                    return row;
                }

            }


            function generateQuickAdminMissionModalMission(data) {
                let GROUP_ID = 0;
                let Mission_ID = 0;
                let Apply_ID = {{ $apply->id }};
                let key = 0;
                let row = '';
                data.map(value => row += generateTabItem(value));
                return row;

                function generateTabItem(data) {
                    GROUP_ID = data.group_id;
                    let row = '';
                    row = '<div class="tab-pane ' + (G_ID == data.group_id ? "active" : (key == 0 ? "active" : "")) + '" id="group-' + data.group_id + '">';
                    if (data.structure.length > 0) {
                        row += '<div class="accordion custom-accordion py-1" id="custom-accordion-' + data.group_id + '">';
                        row += generateStructure(data.structure);
                        row += '</div>'
                    }
                    row += '</div>';
                    key++;
                    return row;
                }

                function generateStructure(data) {
                    let row = '';
                    data.map((value,key) => row += generateItem(value,key));

                    return row;

                    function generateItem(data,key) {
                        Mission_ID = data.structure_id;
                        let row = '';
                        row += '<div class="card mb-0">';
                        row += '<div class="card-header cursor-pointer mx-2 my-1 p-0">';
                        row += '<h5 class="m-0 position-relative">';
                        row += '<a class="custom-accordion-title text-reset collapsed d-block px-3 py-2" data-bs-toggle="collapse" href="#collapse' + data.structure_id + '" aria-expanded="false" aria-controls="collapse' + data.structure_id + '"> ' + (++key)+'- '+data.full_name + '<i class="mdi mdi-chevron-down accordion-arrow px-2"></i></a>';
                        row += '</h5>';
                        row += '</div>';
                        row += '<div id="collapse' + data.structure_id + '" class="collapse border mx-2 mb-1 '+(M_ID == data.structure_id ? "show" : "")+'" style="margin-top: -0.375rem;" data-bs-parent="#custom-accordion-' + GROUP_ID + '" style="">';
                        row += '<div class="card-body py-1">';
                        row += generateAdminStep(data.admin_step);
                        row += '</div>';
                        row += '</div>';
                        row += '</div>';
                        return row;
                    }
                }

                function generateAdminStep(data) {
                    // console.log(data)
                    let row = '';
                    data.map((value, key) => row += generateItem(value,key));
                    return row;

                    function generateItem(value,key) {
                        let row = '';
                        row += '<div class="row justify-content-between align-items-center border-bottom border-light py-2">';
                        row += '<div class="col-md-8 col-12 checkbox checkbox-primary cursor-pointer d-flex align-items-center">';
                        // row += '<input id="admin_item_' + value.id + '" type="checkbox" data-status="' + value.status + '" data-form-id="' + value.id + '" data-Mission_ID="' + Mission_ID + '" data-Apply_ID="' + Apply_ID + '" data-GROUP_ID="' + GROUP_ID + '" name="item" value="1" ' + (value.value == 1 ? "checked=checked" : "") + ' onchange="quickAdminMissionsFormDoneSend(this);">';
                        row += '<label for="admin_item_' + value.id + '" id="Label_admin_item_' + value.id + '" class="font-14 px-2  ' + (value.value == 1 ? "checkedItem" : "") + '">' + (++key)+'- '+ value.full_label + '</label>';
                        row += '</div>';
                        row += '<div class="col-md-2 col-6 d-flex align-items-center justify-content-start">';
                        if (value.expert != null) {
                            row += '<img width="35px" height="35px" class="img-circle rounded-circle" src="' + value.expert.avatar_url + '" alt="" title="">';
                            row += '<div class="ps-2 text-start">';
                            row += '<span>' +value.expert.full_name + '</span>';
                            row += '</div>';
                        }

                        row += '</div>';
                        row += '<div class="col-md-2 col-6 d-flex align-items-center justify-content-start">';
                        if (value.updated_user != null) {
                            row += '<img width="35px" height="35px" class="img-circle rounded-circle" src="' + value.updated_user.avatar_url + '" alt="" title="">';
                            row += '<div class="ps-2 text-start">';
                            row += '<span>' + value.updated_user.full_name + '</span>';
                            row += '<span class="d-block font-12" dir="ltr">' + value.updated_at + '</span>';
                            row += '</div>';
                        }
                        row += '</div>';
                        row += '</div>';
                        return row;
                    }
                }
            }
        }

        function quickAdminMissionsFormDoneSend(object) {
            let BASE_URL = '{{ url('/api/panel/v1/apply/') }}';
            let checked = false;
            $(object).is(":checked") ? checked = true : checked = false;
            let form_id = $(object).attr('data-form-id');
            let status = $(object).attr('data-status');
            let Group_ID = $(object).attr('data-Group_ID');
            let Mission_ID = $(object).attr('data-Mission_ID');
            let Apply_ID = $(object).attr('data-Apply_ID');
            $("#Label_admin_item_" + form_id).append('<div class="spinner-border spinner-border-sm text-warning" style="width: 12px;height: 12px;margin: 0px 10px;" role="status"><span class="sr-only">Loading...</span></div>');
            let url = BASE_URL + '/' + Apply_ID + '/group/' + Group_ID + '/mission/' + Mission_ID + '/adminstep/' + form_id;
            let parameter = 'status=' + checked + '&form_id=' + form_id;
            ajaxSender(url, 'post', 'PATCH', parameter, function (response) {
                quickAdminMissionModalGetData(Group_ID,Mission_ID);
                flash('{{__("updated successfully")}}');
            });
        }

    </script>
@endpush
