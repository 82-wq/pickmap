<?php

namespace App\Http\Resources\Panel\V1;

use Illuminate\Http\Resources\Json\ResourceCollection;

class GroupMoreInfoUserCollection extends ResourceCollection
{
    public $lang;

    public function LangInfo($lang)
    {
        $this->lang = $lang;
        return $this;
    }



    public function toArray($request)
    {
        $data = NULL;
        $result = [];
        if (!empty($this->collection[0])) {
            $data = $this->collection->map(function ($item) use ($request) {
                $user = $item->user;
                $apply = $item->apply;
                $result['full_name'] = $user->full_name;
                $result['avatar_url'] = $user->avatar_url;
                $result['link'] = !empty($apply) ? route('applies.show', $apply->id) . '?section=filenote&visa_id=' . $apply->visa_id . '&user_id=' . $user->id .'&apply_id=' . $apply->id : '#';
                return $result;
            });
        }
        return $data;
    }
}
