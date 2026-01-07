<?php

namespace App\Http\Resources\Panel\V1;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplyMediaResource extends JsonResource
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
        $document = $this->document;
        $user = $this->mediaable;
        $category = !empty($document) ? $this->document->category : '';
        return [
            'media_id'             => $this->id,
            'apply_id'             => $this->apply_id,
            'category_id'          => !empty($category->id) ? $category->id : 0,
            'category_full_name'   => !empty($category->full_name) ? $category->full_name : __("deleted"),
            'user_id'              => !empty($user->id) ? $user->id : 0,
            'user_full_name'       => !empty($user->full_name) ? $user->full_name : __("deleted"),
            'document_id'          => !empty($document->id) ? $document->id : 0,
            'document_full_name'   => !empty($document->full_name) ? $document->full_name : __("deleted"),
            'file_url'             => $this->file_url,
            'status'               => !empty($this->status) ? $this->status : 'notsend',
            'status_full'          => !empty($this->status) ? __($this->status) : __('notsend'),
            'status_color'         => $this->makeColor($this->status),
            'reject_note'          => $this->reject_note,
            'admin_note'           => $this->admin_note,
            'user_note'            => $this->user_note,
            'need_confirm_by_user' => $document->need_confirm_by_user,
            'created_at'           => $this->created_at,
            'updated_at'           => $this->updated_at,
        ];
    }


    public function makeColor($status)
    {
        $colors = [
            'pending'  => 'blue',
            'accepted' => 'success',
            'rejected' => 'danger',
        ];
        $color = isset($colors[$status]) ? $colors[$status] : 'secondary';
        return $color;
    }


}