<?php

namespace App\Http\Controllers\Panel;

use App\Http\Requests\Panel\NoteRequest;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{

    protected $feature = 'notes';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.note.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param NoteRequest $request
     *
     * @return void
     */
    public function store(NoteRequest $request)
    {
        Note::create($request->validated());
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Note|Note[]|Collection|Model|null
     */
    public function show($id)
    {
        return  Note::where('id',$id)->with('visa')->first();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return void
     */
    public function edit($id)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param NoteRequest $request
     * @param Note        $note
     *
     * @return void
     */
    public function update(NoteRequest $request)
    {
        $note = Note::findOrFail($request->id);
        $note->update($request->validated());
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Note $note
     *
     * @return bool
     */
    public function destroy(Note $note)
    {
        $note->delete();
        return checkBack("delete");
    }

    public function dataTable($request)
    {
        $q = Note::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Note::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->with(['user', 'visa'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'           => ($key + 1),
                    'user_id'      => $this->applyButton($value, $value->user->full_name,'note'),
                    'visa_id'      => $this->visaButton($value->visa->id, $value->visa->full_en_name),
                    'text'         => $this->makeTooltip($value->text, 90),
                    'title'        => $this->makeTooltip($value->title, 50),
                    'date_written' => $value->show_date_written,
                    'for'          => $value->show_for,
                    'is_seen'      => $this->makeSpan($value->show_is_read, 'bg-soft'),
                    'action'       => $this->showModalButton($value->id,'noteShowModal','notes.show') . $this->makeButton($value->id, 'notes', ['destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

    private function isSeen($value) {
        if($value) {
           return '<i class="fa fa-check"></i>';
        } else {
            return '';
        }
    }

}
