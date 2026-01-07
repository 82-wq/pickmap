<?php

namespace App\Http\Resources\Panel\V1;

use App\Constants\UserConstant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class UserSimpleCollection extends ResourceCollection
{

    protected $main_user;

    public function setMainUser($main_user): UserSimpleCollection
    {
        $this->main_user = $main_user;
        return $this;
    }

    public function with($request)
    {
        return [
            'status'  => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        if (empty($this->collection)) return [];
        return $this->collection->map(function ($item) {
            return (new UserSimpleResource($item))->setMainUser($this->main_user);
        });
    }
}