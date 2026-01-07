<?php

namespace App\Http\Resources\Application\V3;

use App\Models\Structure;
use App\Models\UserStructure;
use Illuminate\Http\Resources\Json\ResourceCollection;

class GroupCollection extends ResourceCollection
{

    public function boot()
    {
        StructureCollection::withoutWrapping();
    }


    public $lang;
    public $apply_id;
    public $user_id;

    public function LangInfo($lang)
    {
        $this->lang = $lang;
        return $this;
    }

    public function moreInfo($apply_id, $user_id)
    {
        $this->apply_id = $apply_id;
        $this->user_id = $user_id;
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
        if (!empty($this->collection[0])) {
            $data = $this->collection->map(function ($item) use ($request) {
                $structure = Structure::where(['group_id' => $item->id, 'for' => 'client'])->get();
                $structureIds = $structure->where('parent_id', '!=', 0)->whereNotNull('form_id')->pluck('id');

                $userValue = UserStructure::where([
                    'apply_id' => $this->apply_id,
                    'user_id'  => $this->user_id
                ])->whereIn('structure_id', $structureIds)->select('apply_id', 'user_id', 'structure_id', 'status')->get();
                $AllForm = $structureIds->count();

                $AllFormSend = $userValue->count();
                $AllFormAccepted = $userValue->where('status', 'accepted')->count();
                $AllFormWaiting = $userValue->where('status', 'waiting')->count();
                $AllFormNotAccepted = $userValue->where('status', 'notAccepted')->count();
                $AllFormNotSend = $AllForm - $AllFormSend;
                return [
                    'id'              => $item->id,
                    'image_url'       => $item->image_url,
                    'full_name'       => $this->lang == 'en' ? $item->en_name : $item->name,
                    'status'          => $item->pivot->status,
                    'reject_note'     => $item->pivot->reject_note,
                    'structure_count' => [
                        'all'                   => $structure->count(),
                        'show_badge'            => $AllFormNotAccepted,
                        'parent'                => $structure->where('parent_id', 0)->count(),
                        'mission'               => $structure->where('parent_id', '!=', 0)->whereNull('form_id')->count(),
                        'all_form'              => $AllForm,
                        'all_form_send'         => $AllFormSend,
                        'all_form_waiting'      => $AllFormWaiting,
                        'all_form_not_accepted' => $AllFormNotAccepted,
                        'all_form_accepted'     => $AllFormAccepted,
                        'all_form_not_send'     => $AllFormNotSend,
                    ]
                ];
            });
        }
        return $data;
    }
    // 'product' => new ProductResource($item->product),

}
