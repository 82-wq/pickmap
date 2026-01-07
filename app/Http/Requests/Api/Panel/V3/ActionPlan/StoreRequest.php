<?php

namespace App\Http\Requests\Api\Panel\V3\ActionPlan;

use App\Constants\ActionPlanConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
//        if (!is_array($this->get('tags'))) {
//            $this->merge(['tags' => json_decode($this->get('tags'))]);
//        }

        // set creator_id
        $this->merge(['creator_id' => auth()->id()]);
        $this->merge(['description' => FixFroalaEditorContent($this->description)]);
        $this->merge(['deadline_date' => Carbon::parse($this->deadline_date)->endOfDay()]);

        // set timezone to deadline_date
//        if (!empty(auth()->User()->timezone)) {
//            $timezone = auth()->User()->timezone;
//        }
//        else {
//            $timezone = 'Asia/Tehran';
//        }
//        $deadlineDate = strtotime($this->get('deadline_date',now()->format('Y-m-d H:i:s')). ' ' . $timezone);
//        $this->merge(['deadline_date' => date('Y-m-d H:i:s',$deadlineDate)]);
    }

    public function rules()
    {
        return [
            'tags' => 'nullable|array', // del
            'file' => 'nullable', //convert to multi
            'type' => 'required|in:'.implode(',',ActionPlanConstant::TYPES),
            'apply_id' => ['required', Rule::exists('applies', 'id')->where('user_id', $this->get('client_id'))], //done
            'client_id' => 'required|numeric|exists:users,id', // done
            'creator_id' => 'required', //done
            'description' => 'required|string',
            'priority' => 'required|in:'.implode(',',ActionPlanConstant::Prioritis),
            'deadline_date' => 'required|date'
        ];
    }
}
