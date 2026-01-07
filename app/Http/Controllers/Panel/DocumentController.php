<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\DocumentRequest;
use App\Models\Document;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;


class DocumentController extends Controller
{

    protected $feature = 'documents';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array|Application|Factory|View
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        } else {
            return view('panel.document.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Application|Factory|View|Response
     */
    public function create()
    {
        return view('panel.document.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param DocumentRequest $request
     *
     * @return Application|RedirectResponse|Redirector|int
     */
    public function store(DocumentRequest $request)
    {
        Document::create(MagicQuery(Document::columns(), $request, collect(null)));
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Application|Factory|View|Response
     */
    public function show($id)
    {
        $document = Document::where('id', $id)->first();
        return success_true($document);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Application|Factory|View|Response
     */
    public function edit($id)
    {
        $document = Document::where('id', $id)->with(['visas'])->first();
        return view('panel.document.form', ['document' => $document]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param DocumentRequest $request
     * @param Document $event
     *
     * @return Application|RedirectResponse|Response|Redirector
     */
    public function update(DocumentRequest $request, Document $document)
    {
        $document->update(MagicQuery(Document::columns(), $request, collect($document)));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Document $event
     *
     * @return int
     */
    public function destroy(Document $document)
    {
        $document->delete();
        return checkBack("destroy");
    }

    public function listJson(Request $request)
    {
        $documents = Document::Filter($request)->get();
        return success_true($documents);
    }


    public function infoJson(Request $request)
    {
        return null;
        return success_true($form);
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Document::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Document::WhereLike($request->search['value']);
        }
//        $country_id = $request->category_id;
//        $visa_id = $request->visa_id;
//        $q = $q
//            ->join('categories', 'documents.category_id', '=', 'categories.id')
//            ->join('visa_category', 'categories.id', '=', 'visa_category.category_id')
//            ->join('visas', 'visa_category.visa_id', '=', 'visas.id')
//            ->when($country_id, function ($query) use ($country_id) {
//                return $query->where('categories.id', '=', $country_id);
//            })
//            ->when($visa_id, function ($query) use ($visa_id) {
//                return $query->where('visas.id', '=', $visa_id);
//            });

        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id' => ($key + 1),
                    'need_confirm_by_user' => ($value->need_confirm_by_user === 1 ? '<i class="mdi mdi-check text-success fs-3"></i>' : ''),
                    'category_id' => !empty($value->category) ? $value->category->full_name : '',
                    'name' => $value->full_name,
                    'visas' => $this->checkVisaName($value),
                    'type' => $value->type,
                    'mimes' => $value->mimes,
                    'max_size' => formatBytes($value->max_size),
                    'action' => $this->makeButton($value->id, 'documents', ['edit', 'destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

    private function checkVisaName($value)
    {
        return  !empty($value->category) ? $value->category->visas()->pluck('name') : '';

    }
}
