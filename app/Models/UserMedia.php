<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\UserMedia
 *
 * @property int $id
 * @property int $document_id
 * @property string $mediaable_type
 * @property int $mediaable_id
 * @property int|null $apply_id
 * @property string|null $note_history
 * @property string|null $file
 * @property string|null $status
 * @property string|null $reject_note
 * @property string|null $admin_note
 * @property string|null $user_note
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Apply|null $apply
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Description> $descriptions
 * @property-read int|null $descriptions_count
 * @property-read \App\Models\Document|null $document
 * @property-read mixed $file_url
 * @property-read Model|\Eloquent $mediaable
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereAdminNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereDocumentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereMediaableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereMediaableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereNoteHistory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserMedia whereUserNote($value)
 * @mixin \Eloquent
 */
class UserMedia extends Model
{

    protected $table = 'user_medias';

    public static function columns(array $array = [])
    {
        $columns = [
            'document_id',
            'mediaable_id',
            'mediaable_type',
            'file',
            'status',
            'reject_note',
            'admin_note',
            'user_note'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];

    protected $appends = [
        'file_url'
    ];

    protected function asJson($value)
    {
        return json_encode($value,JSON_UNESCAPED_UNICODE);
    }

    public function getFileUrlAttribute()
    {
        return !empty($this->file) ? url('/') . '/' . $this->file . '?_t='.time() : null;
    }


    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

    public function mediaable()
    {
        return $this->morphTo();
    }

    public function apply()
    {
        return $this->belongsTo(Apply::class);
    }

    static function handleMediaHistory($oldData)
    {
        $noteHistory = json_decode($oldData['note_history']) ;
        $createdAt = $oldData['updated_at'];
        $createdAtJalali = jdate($createdAt)->format('Y-m-d');

        // YOU ALSO CAN ADD OTHER NOTE TYPE LIKE BELOW CODE TO $data
        // ... 'admin_note' => []
        $data = [ 'reject' => [] ];
        $note = ['message' => $oldData['reject_note'],'date' =>$createdAt  , 'date_jalali' => $createdAtJalali];

        if ($noteHistory && is_object($noteHistory))
        {
            $alreadyExists = false;
            foreach ($noteHistory->reject as $noteHistoryItem)
            {
                if ($noteHistoryItem->message == $oldData['reject_note'] && $noteHistoryItem->date_jalali == $createdAtJalali)
                    $alreadyExists = true;
            }

            if (! $alreadyExists)
                $noteHistory->reject[] = $note;

            $data = $noteHistory;
        }
        else
            $data['reject'][] = $note;




        return $data;
    }

    public function descriptions()
    {
        return $this->morphMany(Description::class, 'related');
    }

    public function createDescription($description,$related_user_id,$apply_id = null,$dateTime = null)
    {
        $user = auth()->user();
        $data = ['description' => $description,'related_user_id' => $related_user_id,'creator_id' => $user->id];
        if ($apply_id)
            $data['apply_id'] = $apply_id;

        if ($dateTime)
        {
            $data['created_at'] = $dateTime;
            $data['updated_at'] = $dateTime;
        }

        return $this->descriptions()->create($data);
    }
}
