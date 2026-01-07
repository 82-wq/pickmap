<?php

namespace App\Http\Resources\Application\V3;

use Illuminate\Http\Resources\Json\JsonResource;

class BellResource extends JsonResource
{
    public $lang;

    public function LangInfo($lang)
    {
        $this->lang = $lang;
        return $this;
    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'visa_name'   => !empty($this->visa) ? $this->visa->name : "",
            'full_title'  => $this->full_title,
            'full_text'   => $this->full_text,
            'type'        => $this->type,
            'is_read'     => (boolean)$this->is_read,
            'created_age' => date_ago($this->show_date, $this->lang),
            'created_at'  => changeDateFormat($this->created_at, 'Y-m-d H:i a'),
        ];
    }
}