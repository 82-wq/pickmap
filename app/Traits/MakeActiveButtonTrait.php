<?php


namespace App\Traits;


use App\Constants\RoleConstant;
use App\Models\Apply;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


trait MakeActiveButtonTrait
{
    public function makeButton($id, $baseRoute, array $methods = ['show', 'edit', 'destroy', 'modal'])
    {
        $text = '';
        if (in_array('modal', $methods)) {
            $text .= $this->showModalData($baseRoute, $id);
        }
        if (in_array('show', $methods)) {
            $text .= $this->showButton($baseRoute, $id);
        }
        if (in_array('edit', $methods)) {
            $text .= $this->editButton($baseRoute, $id);
        }
        if (in_array('destroy', $methods)) {
            $text .= $this->deleteButton($baseRoute, $id);
        }
        return $text;
    }

    public function showModalData($baseRoute, $id)
    {
        /** @var User $user */
        $show = $baseRoute . '.show';
        $user = Auth::User();
        $button = '';
        if (($user->hasRole(RoleConstant::SUPER_ADMIN) || $user->can($show))) {
            $button = '<a class="action-icon btn-modal" href="javascript:void(0);" onclick="show_modal_data(' . $id . ')" title="show" data-toggle="modal" data-target="#showModalData"><i class="ti-info-alt"></i></a>';
        }
        return $button;
    }

    public function showButton($baseRoute, $id, $queryString = '')
    {
        /** @var User $user */
        $show = $baseRoute . '.show';
        $user = Auth::User();
        $button = '';
        if (($user->hasRole(RoleConstant::SUPER_ADMIN) || $user->can($show))) {
            $button = '<a class="action-icon btn-show" href="' . route($show, $id) . $queryString . '" title="show"><i class="ti-info-alt"></i></a>';
        }
        return $button;
    }

    public function editButton($baseRoute, $id)
    {
        /** @var User $user */
        $edit = $baseRoute . '.edit';
        $user = Auth::User();
        $button = '';
        if (($user->hasRole(RoleConstant::SUPER_ADMIN) || $user->can($edit))) {
            $button = '<a class="action-icon btn-edit" href="' . route($edit, $id) . '" title="edit" ><i class="ti-write "></i></a>';
        }
        return $button;
    }

    public function deleteButton($baseRoute, $id)
    {
        /** @var User $user */
        $destroy = $baseRoute . '.destroy';
        $user = Auth::User();
        $button = '';
        if (($user->hasRole(RoleConstant::SUPER_ADMIN) || $user->can($destroy))) {
            $button = '<a class="action-icon btn-delete" data-id="' . $id . '" href="javascript:void(0);" data-href="' . route($destroy, $id) . '" title="delete" id="btn_row_' . $id . '" onclick="deleteRow(' . $id . ')"><i class="ti-trash "></i></a>';
        }
        return $button;
    }

    public function userButton($user_id, $user_full_name, $type = 'show')
    {
        /** @var User $user */
        $user = Auth::User();
        $route = ($type == 'show') ? 'users.show' : 'users.edit';
        if (($user->hasRole(RoleConstant::SUPER_ADMIN) || $user->can($route))) {
            $button = '<a class="text-decoration-none" href="' . route($route, $user_id) . '">' . $user_full_name . '</a>';
        }
        else {
            $button = $user_full_name;
        }
        return $button;
    }

    public function userV2Button($user_id, $user_full_name, $type = 'show')
    {
        /** @var User $user */
        $user = Auth::User();
        $route = ($type == 'show') ? 'users-v2.show' : 'users-v2.edit';
        if (($user->hasRole(RoleConstant::SUPER_ADMIN) || $user->can($route))) {
            $button = '<a class="text-decoration-none" href="' . route($route, $user_id) .'?user_id='.$user_id. '&section=identityInformation">' . $user_full_name . '</a>';
        }
        else {
            $button = $user_full_name;
        }
        return $button;
    }

    public function applyButton($data, $user_full_name, $section = 'filenote', $type = 'show',$apply_id = null)
    {
        if(empty($apply_id)){
            $apply_id = !empty($data->apply_id) ? $data->apply_id : null;
        }
        $user_id = !empty($data->user_id) ? $data->user_id : null;
        $visa_id = !empty($data->visa_id) ? $data->visa_id : null;
        /** @var User $user */
        $user = Auth::User();
        $route = ($type == 'show') ? 'applies.show' : 'applies.edit';
        if (empty($apply_id)) {
            $apply = Apply::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->first();
            $apply_id = !empty($apply->id) ? $apply->id : null;
        }
        if (($user->hasRole(RoleConstant::SUPER_ADMIN) || $user->can($route)) && !empty($apply_id)) {
            $button = '<a class="text-decoration-none" href="' . route($route, $apply_id) . '?section=' . $section . '&visa_id=' . $visa_id . '&user_id=' . $user_id . '&apply_id=' . $apply_id . '">' . $user_full_name . '</a>';
        }
        else {
            $button = $user_full_name;
        }
        return $button;
    }

    public function applyButtonWithVisaName($apply, $section = 'filenote', $type = 'show')
    {
        $apply_id = !empty($apply->id) ? $apply->id : null;
        $user_id = !empty($apply->user_id) ? $apply->user_id : null;
        $visa_id = !empty($apply->visa_id) ? $apply->visa_id : null;
        /** @var User $user */
        $user = Auth::User();
        $route = ($type == 'show') ? 'applies.show' : 'applies.edit';
        $button = '';
        if (($user->hasRole(RoleConstant::SUPER_ADMIN) || $user->can($route)) && !empty($apply_id)) {
            $button = '<a href="' . route($route, $apply_id) . '?section=' . $section . '&visa_id=' . $visa_id . '&user_id=' . $user_id . '&apply_id=' . $apply_id . '" class="badge position-relative d-inline-flex align-items-center justify-content-center bg-soft-primary p-1 rounded me-2 mb-1 text-primary font-14" target="_blank"><i class="fe-link text-primary me-1"></i> '. $apply->visa->name.'</a>';
        }
        return $button;
    }

    public function visaButton($visa_id, $visa_name, $type = 'show')
    {
        /** @var User $user */
        $user = Auth::User();
        $route = ($type == 'show') ? 'visas.show' : 'visas.edit';
        if (($user->hasRole(RoleConstant::SUPER_ADMIN) || $user->can($route))) {
            $button = '<a class="text-decoration-none" href="' . route($route, ['visa' => $visa_id]) . '?section=label&file=section&visa_id=' . $visa_id . '">' . $visa_name . '</a>';
        }
        else {
            $button = $visa_name;
        }
        return $button;
    }

    public function fileManagerButton($url, $text = null)
    {
        $text = !empty($text) ? $text : __("Show File");
        if (!empty($url)) {
            $href = '<a href="' . url('/filemanager') . '/' . $url . '" target="_blank">' . $text . '</a>';
        }
        else {
            $href = $text;
        }
        return $href;
    }

    public function linkButton($url, $text = null)
    {
        $text = !empty($text) ? $text : __("Show File");
        if (!empty($url)) {
            $href = '<a href="' . $url . '" target="_blank">' . $text . '</a>';
        }
        else {
            $href = $text;
        }
        return $href;
    }


    public function showModalButton($id, $targetModal, $route, $class = 'btn-modal', $icon = 'ti-info-alt', $text = null)
    {
        /** @var User $user */
        $aText = !empty($text) ? $text : "<i class='" . $icon . "'></i>";
        $user = Auth::User();
        if (($user->hasRole(RoleConstant::SUPER_ADMIN) || $user->can($route))) {
            $button = "<a class='action-icon " . $class . "' href='javascript:void(0);' data-id='" . $id . "' data-bs-toggle='modal' data-bs-target='#" . $targetModal . "'>" . $aText . "</a>";
        }
        else {
            $button = "";
        }
        return $button;
    }

    public function showUploadButton($id, $route, $class = '', $icon = 'fe-upload-cloud', $text = null)
    {
        /** @var User $user */
        $aText = !empty($text) ? $text : "<i class='" . $icon . "'></i>";
        $user = Auth::User();
        if (($user->hasRole(RoleConstant::SUPER_ADMIN) || $user->can($route))) {
            $button = "<a class='action-icon upload-media" . $class . "' href='javascript:void(0);'  data-id='" . $id . "'>" . $aText . "</a>
<input type='file' data-url='" . route("admin_media.update", $id) . "' class='d-none upload-media' id='" . $id . "'/>
";
        }
        else {
            $button = "";
        }
        return $button;
    }

    public function MakeRoleButton($roles)
    {
        $button = '';
        foreach ($roles as $role) {
            $button .= "<a class='action-icon' href='" . route('roles.edit', ['role' => $role->id]) . "'>" . $this->makeSpan($role->name, 'text') . "</a>";
        }
        return $button;
    }
}
