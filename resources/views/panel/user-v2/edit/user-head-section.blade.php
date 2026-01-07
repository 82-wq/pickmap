<div class="d-flex align-items-center border-bottom border-light shadow gap-3 p-2 pe-4"  style="border-radius: 20px 20px 0 0" >
    <div class="avatarBox">
        <img id="user_avatar" width="85px" height="85px" alt="">
    </div>
    <div class="flex-fill">
        <div class="d-flex align-items-center gap-2 mt-2">
            <h4 class="mt-0 mb-0" id="full_name"></h4>
            <div class="text-muted mt-0 text-end font-18 fw-lighter " id="residence_status_box"></div>
            <a class="btn btn-sm btn-outline-danger border-0  mb-0" id="deleteUserFromFamilyBTN" data-user-main-id=""
               data-related-user-id="" data-type="" onclick="deleteUserFromFamily(this)"
               href="javascript:void(0)"><i class="mdi mdi-account-minus"></i> {{ __("Delete the relationship") }}</a>
        </div>
        <div class="d-flex align-items-center gap-2 mt-2">
            <label class="btn btn-light btn-sm">
                {{__('change profile image')}}
                <input type="file" name="avatar" onchange="uplodaAvatar(this)" id="chooseAvatarNavBarInp" class="d-none chooseAvatarNavBar">
            </label>
        </div>
    </div>
    <div class="flex-fill align-items-start d-none">
        <div class="text-muted mt-0 text-end font-18 fw-lighter mb-4" id=""></div>
        <div class=""></div>
    </div>
    <div class="flex-fill d-none">
        <h6 class="text-muted mt-0" id="full_partner_name"></h6>
        <h4 class="mb-0 " id="children_names"></h4>
    </div>
    <div class="d-flex d-none gap-1">
        @include('panel.user.edit.user-change.section')
        @include('panel.user.edit.australian-families.section')
    </div>
</div>
