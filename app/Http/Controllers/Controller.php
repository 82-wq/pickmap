<?php

namespace App\Http\Controllers;

use App\Traits\MakeActiveButtonTrait;
use App\Traits\MakeHtmlTagTrait;
use App\Traits\MakeSpanColorTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests,MakeActiveButtonTrait,MakeSpanColorTrait,MakeHtmlTagTrait;

	protected $feature = '';

	public function __construct()
	{
		if(!empty($this->feature)){
			$this->middleware(["permission:$this->feature.index"])->only(['index']);
			$this->middleware(["permission:$this->feature.show"])->only(['show']);
			$this->middleware(["permission:$this->feature.create"])->only(['create', 'store']);
			$this->middleware(["permission:$this->feature.edit"])->only(['edit', 'update']);
			$this->middleware(["permission:$this->feature.destroy"])->only(['destroy']);
		}
        $this->middleware('ChangeAllFormat');
    }
}
