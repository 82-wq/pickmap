<div class="card">
    <div class="card-body sw-parent-user rounded-3 p-2">
        <div id="main-user">
            <div class="d-flex align-items-center gap-3 pb-2 mb-2 border-bottom">
                <img class="rounded-3 avatar"
                     src=""
                     width="80px"
                     height="80px"
                     alt="">
                <div class="flex-fill">
                    <div class=" d-flex justify-content-between align-items-center">
                        <h4 class="text-muted mb-2 mt-0 fw-bold full_name">{{ $user->full_name }}</h4>
                        <div class="dropdown dropdown-menu-end">
                            <h4 class="text-muted me-1" id="settingButton1"
                                data-bs-toggle="dropdown" aria-expanded="false"><i class="fe-settings"></i></h4>
                            <ul class="dropdown-menu"
                                aria-labelledby="settingButton1">
                                <li>
                                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                       data-user-id="{{ $user->id ?? 0 }}"
                                       data-bs-target="#settingPermissionModal"><i
                                            class="fe-lock"></i>{{ __("Permissions") }}</a>
                                </li>
                                <hr class="my-1">
                                <li>
                                    <a class="dropdown-item"
                                       href="{{ !empty($user) ? route('users.show',$user).'?autoLogin=yes' : "#" }}">
                                        <i class="fe-log-in"></i>
                                        {{ __("Auto login") }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
{{--                    <h6 class="mb-1 text-muted">{{ __("Registration time") }}</h6>--}}
                    <h5 class="my-0 text-secondary registration_time"></h5>

                </div>
            </div>
            <div class="d-flex align-items-center">
                <div class="flex-fill applies_list d-flex gap-2 flex-wrap"></div>
                <span class="text-muted px-2 mainUserEditShow text-nowrap"
                      onclick="showContent(this,{{ $user->id ?? 0 }},true,true)"><small>{{ __("Edit") }}</small> <i
                        class="mdi mdi-arrow-left"></i></span>
            </div>
        </div>
    </div>
</div>


<div class="card">
    <div class="card-body py-2">
        <div class="row">
            <div class="col">
                <div class="sw-users mb-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="text-muted">{{ __("Spouse") }}</h5>
                        <a href="javascript:void(0);"
                           data-bs-toggle="modal"
                           data-type="partner"
                           data-main-user-id="{{$user->id}}"
                           data-bs-target="#addUserToFamilyModal"
                           id="addPartnerToFamilyBTN"
                           data-bs-whatever="add-partner"><h3 class="text-primary"><i class="mdi mdi-plus"></i></h3></a>
                    </div>
                    <div id="partner">

                    </div>
                    <hr>
                </div>

                <div class="sw-users mb-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="text-muted">{{ __("children") }}</h5>
                        <a href="javascript:void(0);"
                           data-bs-toggle="modal"
                           data-type="child"
                           data-main-user-id="{{$user->id}}"
                           data-bs-target="#addUserToFamilyModal"
                           id="addChildToFamilyBTN"
                           data-bs-whatever="add-child"><h3 class="text-primary"><i class="mdi mdi-plus"></i></h3></a>
                    </div>
                    <div id="children">

                    </div>
                    <hr>
                </div>

                <div class="sw-users mb-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="text-muted">{{ __("Father") }}</h5>
                        <a href="javascript:void(0);"
                           data-bs-toggle="modal"
                           data-type="father"
                           data-main-user-id="{{$user->id}}"
                           data-bs-target="#addUserToFamilyModal"
                           id="addFatherToFamilyBTN"
                           data-bs-whatever="add-father"><h3 class="text-primary"><i class="mdi mdi-plus"></i></h3></a>
                    </div>
                    <div id="father"></div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="text-muted">{{ __("Mother") }}</h5>
                        <a href="javascript:void(0);"
                           data-bs-toggle="modal"
                           data-type="mother"
                           data-main-user-id="{{$user->id}}"
                           data-bs-target="#addUserToFamilyModal"
                           id="addMotherToFamilyBTN"

                           data-bs-whatever="add-mother"><h3 class="text-primary"><i class="mdi mdi-plus"></i></h3></a>
                    </div>
                    <div id="mother"></div>
                    <hr>
                </div>

                <div class="sw-users mb-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="text-muted">{{ __("sister and brother") }}</h5>
                    </div>
                    <div id="siblings"></div>
                    <hr>
                </div>

            </div>
        </div>
    </div>
    <!-- end card-body -->
</div>

@include('panel.user.edit.addUserToFamilyModal')
@include('panel.user.createUserModal2')
@include('panel.user.edit.settingPermissionModal')


@push('js')
    <script>
        getSidebarUser();

        function getSidebarUser() {
            loading(1);
            let url = "/api/panel/v1/user/{{ $user->id }}/family";
            ajaxSender(url, 'get', 'get', '', function (res) {
                let result = res.data;
                let MainUser = $("#main-user");
                MainUser.find('.avatar').attr('src', result.avatar_url)
                MainUser.find('.full_name').html(result.full_name)
                MainUser.find('.full_name').html(result.full_name)
                MainUser.find('.registration_time').html(result.created_at ?? '')
                MainUser.find('.applies_list').html(makeAppliesItem(result.applies))
                $('#UserUpdatedAt').html(result.updated_at)
                // Make And User partner
                if (result.partner != null) {
                    $("#partner").html(makeUser(result.partner, 'partner'));
                    $("#addPartnerToFamilyBTN").addClass('d-none')
                } else {
                    $("#partner").html('')
                    $("#addPartnerToFamilyBTN").removeClass('d-none')
                }
                // Make And User children
                if (result.children != null) {
                    $("#children").html(makeUsers(result.children, 'child'));
                }
                // Make And User father
                if (result.father != null) {
                    $("#father").html(makeUser(result.father, 'father'));
                    $("#addFatherToFamilyBTN").addClass('d-none')
                } else {
                    $("#father").html('');
                    $("#addFatherToFamilyBTN").removeClass('d-none')
                }
                // Make And User mother
                if (result.mother != null) {
                    $("#mother").html(makeUser(result.mother, 'mother'));
                    $("#addMotherToFamilyBTN").addClass('d-none')
                } else {
                    $("#mother").html('');
                    $("#addMotherToFamilyBTN").removeClass('d-none')
                }
                // Make And User children
                $("#siblings").html(makeUsers(result.siblings));
                    loading(-1);
            });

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
                let row = '';
                row += '<div class="sw-user-list d-flex justify-content-between align-items-center"  data-type="' + type + '" data-id="' + data?.id + '" onclick="showContent(this,' + data?.id + ',false,true)">';
                row += '<div class="d-flex align-items-center gap-2">';
                row += '<img style="width: 60px;height: 60px;" src="' + data?.avatar_url + '" alt="">';
                row += '<div>';
                row += '<h5 class="mt-0 mb-1">' + data?.full_name + '</h5>';
                row += '<div class="d-flex align-items-center gap-2">' + makeAppliesItem(data?.applies ?? []) + ' </div>';
                row += '</div> </div>';
                row += '<span class="text-muted"><small>{{__("edit")}}</small> <i class="mdi mdi-arrow-left"></i></span>';
                row += '</div></div>';
                return row;
            }

            function makeAppliesItem(data) {
                let applies = '';
                // console.log("asa",data);
                data.forEach((element) => {
                    applies += '<a href="/applies/'+element.id +'?section=filenote&visa_id='+ element.visa_id +'&user_id='+UserId+'&apply_id='+element.id +'" class="fs-6 text-muted border rounded-2 px-1">' + element.visa + '  <i class="mdi mdi-arrow-left"></i></a>';
                });
                return applies;
            }
        }
    </script>
@endpush

