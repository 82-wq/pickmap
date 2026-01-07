<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\CategoryConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\CategoryIndexRequest;
use App\Http\Resources\Panel\V1\CategoryResource;
use App\Models\Category;
use App\Models\Visa;

class CategoryController extends Controller
{
    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index']);
        parent::__construct();
    }

    public function index(CategoryIndexRequest $categoryIndexRequest)
    {
        // check model name
        if($categoryIndexRequest->model_name === 'lineups') {
            $category_model_name = CategoryConstant::LINEUPS;
        } else {
            // documents_visa
            $category_model_name = CategoryConstant::DOCUMENTS[$categoryIndexRequest->category];
        }

        $q = Category::where('model_name', $category_model_name)->orderBy('name');
        if ($categoryIndexRequest->category == CategoryConstant::DOCUMENTS_VISA_KEY && !empty($categoryIndexRequest->visa_id)) {
            $visa = Visa::where('id', $categoryIndexRequest->visa_id)->with(['category'])->first();
            $categories_id = $visa->category->pluck('id');
            $q->whereIn('id', $categories_id);
        }

        $categoryList = $q->get();
        if ($categoryIndexRequest->has('with_documents') && $categoryIndexRequest->with_documents){
            $categoryList->load(['documents' => function($query){
                return $query->with(['visas'])->orderBy('name');
            }]);
        }

        return CategoryResource::collection($categoryList);
    }

}
