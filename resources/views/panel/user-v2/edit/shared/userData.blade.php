<div class="card mb-2">
    <div class="card-body">
        <div class="row">
            <div class="col-lg-6">
                <div class="d-flex gap-2 mb-2">
                    <div class="position-relative border border-light rounded-pill" style="width: 85px;height: 85px">
                        <img src="" id="MainUserAvatar" class="d-block w-100 rounded-3 h-100" alt="" >
                        <label  style="width: 25px;height: 25px;margin: 0; bottom: -10px;left: -10px" class="position-absolute   bg-secondary text-white rounded-pill d-block text-center">
                            <i class="fa fa-pencil-alt font-11"></i>
                            <input type="file" name="avatar" onchange="uploadAvatar(this)" id="chooseAvatarNavBarInp" class="d-none chooseAvatarNavBar">
                        </label>
                    </div>
                    <div class="d-grid align-content-between">
                       <div>
                           <h3 id="MainUserFullName" class="m-0 mb-1">....</h3>
                           <span>
                               آخرین به روزرسانی:
                               <span id="MainUserUpdatedAt" class="text-muted font-12">....</span>
                           </span>
                       </div>
                        <div class="d-flex gap-2">
                            @hasrole(['superAdmin'])
                                <div>
                                    <a href="javascript:void(0);"
                                       onclick="QuickLogin()"
                                       class="font-12 ps-1">
                                        <i class="fas fa-angle-right"></i>
                                        {{ __("Quick login") }}</a>
                                </div>
                            @endhasrole
                            @hasrole(['superAdmin','autoLoginByClientWebApp'])
                                <div>
                                    <a href="javascript:void(0);"
                                       onclick="LoginByClientApp()"
                                       class="font-12 ps-1">
                                        <i class="fas fa-angle-right"></i>
                                        {{ __("Login By Client App") }}</a>
                                </div>
                            @endhasrole
                            @hasrole(['superAdmin','autoLoginByClientWebApp'])
                                <div>
                                    <a href="javascript:void(0);"
                                       onclick="LoginByClientAppV2()"
                                       class="font-12 ps-1">
                                        <i class="fas fa-angle-right"></i>
                                        {{ __("Login By Client App") }} V2</a>
                                </div>
                            @endhasrole
                            @hasrole(['superAdmin'])
                                <div >
                                    <a href="javascript:void(0);" id="MainUserPermission" data-user-id="" data-bs-toggle="modal" data-bs-target="#settingPermissionModal" class="font-12">
                                        <i class="fas fa-shield-alt"></i>
                                        {{ __("Permission") }}</a>
                                </div>
                            @endhasrole
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div id="residence_status" class="d-flex justify-content-end">

                </div>
            </div>

        </div>
    </div>
</div>

<div class="d-flex justify-content-start gap-2  mb-2" >
    <span class=""><b>{{ __("Applies") }}:</b></span>
    <div  id="MainUseApplies" class="d-flex gap-2 justify-content-start"></div>
</div>
