<?php

namespace App\Http\Controllers\Panel;

use App\Http\Requests\Panel\CategoryRequest;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Routing\Redirector;


class CategoryController extends Controller
{
    protected $feature = 'countries';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return array|Application|Factory|View
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.category.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Application|Factory|View|Response
     */
    public function create()
    {
        return view('panel.category.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param CategoryRequest $request
     * @return RedirectResponse
     */
    public function store(CategoryRequest $request)
    {
        $category = Category::create(MagicQuery(Category::columns(), $request, collect(null)));
        $category->visas()->detach();
        $category->visas()->sync($request->visa_id);
//        if(in_array($request->model_name, ['documents_visa', 'lineups','documents_work_experience'])) {
//        } else {
//        }

        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return void
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Application|Factory|View|Response
     */
    public function edit($id)
    {
        $category = Category::where('id', $id)->first();
        return view('panel.category.form', ['category' => $category]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param Category $category
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function update(Request $request, Category $category)
    {
        $category->update(MagicQuery(Category::columns(), $request, collect($category)));

        $category->visas()->detach();
        $category->visas()->sync($request->visa_id);

//        if(in_array($request->model_name, ['documents_visa', 'lineups'])) {
//            $category->visas()->sync($request->visa_id);
//        } else {
//            $category->visas()->detach();
//        }

        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Category $category
     *
     * @return Application|JsonResponse|RedirectResponse|Redirector|int
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return checkBack("destroy");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Category::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Category::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'           => ($key + 1),
                    'name'         => $value->full_name,
                    'visas'         => $this->checkVisaName($value),
                    'model_name'   => $value->model_name,
                    'action'       => $this->makeButton($value->id, 'categories', ['edit', 'destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }


    private function checkVisaName($category){
        if(in_array($category->model_name, ['documents_visa', 'lineups'])) {
             return $category->visas()->pluck('name');
        }
        return '';
    }
}
