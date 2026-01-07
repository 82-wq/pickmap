<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\ResourceCollection;

class RoleCollection extends ResourceCollection
{
    public $userRoles = [];

    public function userPermission($userRoles)
    {
        $this->userRoles = $userRoles;
        return $this;
    }

    /**
     * Transform the resource collection into an array.
     *
     * @param \Illuminate\Http\Request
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
        $data = NULL;
        $result = [];
        if (!empty($this->collection[0])) {
            $data = $this->collection->map(function ($item) use ($request) {
                $result['id'] = $item->id;
                $result['name'] = $item->name;
                $result['guard_name'] = $item->guard_name;
                $result['selected'] = in_array($item->id, $this->userRoles) ? true : false;
                return $result;
            });
        }
        return $data;
    }

}
