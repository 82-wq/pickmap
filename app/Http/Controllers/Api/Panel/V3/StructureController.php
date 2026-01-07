<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\structureLabelResource;
use App\Http\Resources\Panel\V3\UserResource;
use App\Models\Apply;
use App\Models\Invitation;
use App\Models\Structure;
use App\Models\structureLabel;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;


class StructureController extends Controller
{

    protected $feature = 'structures';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function update($id, Request $request)
    {
        $structure = Structure::query()->where(['id'=>$id])->firstOrFail();
        if($request->get('update_where') && $request->get('update_where') == 'structure_label_id'){
            $structure->structure_label_id = $request->get('structure_label_id');
            $structure->save();
        }
        return success_true(true);
    }

}
