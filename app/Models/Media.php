<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Activity;

/**
 * Class Media
 * This is the model class for table "medias"
 *
 * @property int                        $id
 * @property int|null                   $apply_id
 * @property int                        $user_id
 * @property int|null                   $visa_id
 * @property int|null                   $document_id
 * @property string|null                $path
 * @property string                     $status
 * @property string|null                $note
 * @property mixed|null                 $created_at
 * @property mixed|null                 $updated_at
 * @property-read Collection|Activity[] $activities
 * @property-read int|null              $activities_count
 * @property-read Document|null         $document
 * @property-read string                $document_name
 * @property-read string|null           $show_created_at
 * @property-read string|null           $show_updated_at
 * @property-read string|null           $url
 * @property-read User                  $user
 * @property-read Visa|null             $visa
 * @method static Builder|Media newModelQuery()
 * @method static Builder|Media newQuery()
 * @method static Builder|Media query()
 * @method static Builder|Media whereApplyId($value)
 * @method static Builder|Media whereCreatedAt($value)
 * @method static Builder|Media whereDocumentId($value)
 * @method static Builder|Media whereId($value)
 * @method static Builder|Media whereNote($value)
 * @method static Builder|Media wherePath($value)
 * @method static Builder|Media whereStatus($value)
 * @method static Builder|Media whereUpdatedAt($value)
 * @method static Builder|Media whereUserId($value)
 * @method static Builder|Media whereVisaId($value)
 * @property string|null $status_submit
 * @property string|null $admin_note
 * @property int|null $new_doc_id
 * @property int|null $new_user_id
 * @property int|null $is_for_user
 * @property string|null $relationship
 * @property int|null $expert_id
 * @property int|null $is_okey
 * @property int $is_convert
 * @property-read \App\Models\Document|null $new_document
 * @property-read \App\Models\User|null $new_user
 * @method static Builder|Media whereAdminNote($value)
 * @method static Builder|Media whereExpertId($value)
 * @method static Builder|Media whereIsConvert($value)
 * @method static Builder|Media whereIsForUser($value)
 * @method static Builder|Media whereIsOkey($value)
 * @method static Builder|Media whereNewDocId($value)
 * @method static Builder|Media whereNewUserId($value)
 * @method static Builder|Media whereRelationship($value)
 * @method static Builder|Media whereStatusSubmit($value)
 * @mixin Eloquent
 */
class Media extends Model
{
    protected $table = 'medias';

    public $timestamps = TRUE;

    protected $guarded = [];

    protected $casts = [
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];



    public static function columns()
    {
        $columns = ['apply_id', 'user_id', 'visa_id', 'document_id', 'path', 'status', 'status_submit', 'note','admin_note'];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    public $appends = ['url', 'document_name', 'show_created_at', 'show_updated_at'];

    /**
     * @return string|null
     */
    public function getShowCreatedAtAttribute()
    {
        return $this->created_at ? changeDateFormat($this->created_at, UserCustomFormat()) : '';
    }

    /**
     * @return string|null
     */
    public function getShowUpdatedAtAttribute()
    {
        return $this->updated_at ? changeDateFormat($this->updated_at, UserCustomFormat()) : '';
    }

    /**
     * @return string|null
     */
    public function getUrlAttribute()
    {
        return !empty($this->path) ? (url('/') . '/' . $this->path . '?_t='.time()) : null;
    }

    /**
     * @return string
     */
    public function getDocumentNameAttribute()
    {
        return !empty($this->document) ? $this->document->full_name : '';
    }

    /**
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo
     */
    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visa_id');
    }

    /**
     * @return BelongsTo
     */
    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
    }




    //movagat
    /**
     * @return BelongsTo
     */
    public function new_document()
    {
        return $this->belongsTo(Document::class, 'new_doc_id');
    }
    /**
     * @return BelongsTo
     */
    public function new_user()
    {
        return $this->belongsTo(User::class, 'new_user_id');
    }









    /**
     * Scope a query to only include popular users.
     *
     * @param string $keyword
     * @param array  $columns
     *
     * @return Builder
     */
    public static function WhereLike($keyword = '', $columns = ['text'])
    {
        return self::Filter(request())->where(function (Builder $q) use ($keyword, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$keyword}%");
            }
        });
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param       $request
     * @param array $columns
     *
     * @return Builder
     */
    public static function Filter($request, $columns = ['*'])
    {
        $q = self::query()->select($columns);
        if (!empty($request->id)) {
            $q->where('id', $request->id);
        }
        if ($request->is_chunk_apply) {
            $q->whereIn('apply_id', $request->chunk_list_apply_ids);
        }
        if (!empty($request->user_id)) {
            $q = $q->where('user_id', $request->user_id);
        }
        if (!empty($request->visa_id)) {
            $q = $q->where('visa_id', $request->visa_id);
        }
        if (!empty($request->category_id)) {
            $ids = Document::where('category_id', $request->category_id)->pluck('id');
            $q = $q->whereIn('document_id', $ids);
        }
        if (!empty($request->status)) {
            $q = $q->where('status', $request->status);
        }
        if (!empty($request->status_submit)) {
            $q = $q->where('status_submit', $request->status_submit);
        }
        return $q;
    }

}
