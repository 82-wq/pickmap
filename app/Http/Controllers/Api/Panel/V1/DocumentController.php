<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\CategoryConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\DocumentableIndexRequest;
use App\Http\Resources\Panel\V1\CategoryResource;
use App\Http\Resources\Panel\V1\DocumentResource;
use App\Models\Category;
use App\Models\Document;
use App\Models\Visa;
use Illuminate\Database\Eloquent\Builder;

class DocumentController extends Controller
{
    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index']);
        parent::__construct();
    }

    public function index(DocumentableIndexRequest $documentableIndexRequest)
    {
        $category_model_name = CategoryConstant::DOCUMENTS[$documentableIndexRequest->category];
        $q = Category::query()->where('model_name', $category_model_name);

        if (!empty($documentableIndexRequest->category_id)) {
            $q->where('id', $documentableIndexRequest->category_id);
        }
        elseif ($documentableIndexRequest->category == CategoryConstant::DOCUMENTS_VISA_KEY && !empty($documentableIndexRequest->visa_id)) {
            $visa = Visa::where('id', $documentableIndexRequest->visa_id)->with('category')->first();
            $categories_id = $visa->category->pluck('id');
            $q->whereIn('id', $categories_id);
        }


        if ($documentableIndexRequest->category_name) {
            $keyword = $documentableIndexRequest->category_name;
            $documentList = $q->with([
                'documents' => function ($q2) use ($keyword) {
                    $q2->where(function (Builder $q2) use ($keyword) {
                        $q2->where('name', 'LIKE', "%{$keyword}%");
                        $q2->orWhere('en_name', 'LIKE', "%{$keyword}%");
                    });
                }
            ])->get();
        }
        else {
            $documentList = $q->with('documents')->get();
        }

        return DocumentResource::collection($documentList->pluck('documents')->collapse()->sortBy('name'));
    }

}
