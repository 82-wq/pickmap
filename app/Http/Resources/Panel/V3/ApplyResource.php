<?php

namespace App\Http\Resources\Panel\V3;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ApplyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function with($request)
    {
        return [
            'status'  => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        return [
            'id' => (int) $this->id,
            'user_id' => (int) $this->user_id,
            'user' => !empty($this->user) ? new UserSummeryResource($this->user) : null,
            'operator' => !empty($this->operator) ? new UserSummeryResource($this->operator) : null,
            'user_partner' => !empty($this->user) && !empty($this->user->partner) ? new UserSummeryResource($this->user->partner) : null,
            'visa_id' => (int) $this->visa_id,
            'visa' => !empty($this->visa) ? new VisaSummeryResource($this->visa) : null,
            'label_id' => (int) $this->label_id,
            'state_id' => (int) $this->state_id,
            'state' => !empty($this->state) ? new StateSummeryResource($this->state) : null,
            'label' => !empty($this->label) ? new LabelSummeryResource($this->label) : null,
            'file_number' => $this->file_number,
            'is_active' => $this->is_active,
            'status' => $this->status,
            'status_fa' => $this->status_fa,
            'stopped_by_finance' => (boolean) $this->stopped_by_finance,
            'show_case_number' => $this->show_case_number,
            'package' => !empty($this->package) ?ContractPackageResource::make($this->package) : null,
            'permissions' => $this->checkPermission(),
        ];
    }

    private function checkPermission(){
        $user = Auth::user();
        $destroy = false;
        $show = false;
        $edit = false;
        $role = $user->roles->pluck('name')->toArray();
        if(in_array('superAdmin', $role)){
            return  ['delete'=>true,'show'=>true,'edit'=>true];
        }
//        $permissions = auth()->user()->permissions()->pluck('name')->toArray();
        $permissions =  $user->getAllPermissions()->pluck('name')->toArray();
//        dd($permissions);
        if(in_array('applies.destroy', $permissions)){
            $destroy = true;
        }
        if(in_array('applies.show', $permissions)){
            $show = true;
//            dd($show);
        }
        if(in_array('applies.edit', $permissions)){
            $edit = true;
        }
        return  ['delete'=>$destroy,'show'=>$show,'edit'=>$edit];
    }
}
