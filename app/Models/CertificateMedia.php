<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\CertificateMedia
 *
 * @property-read \App\Models\Certificate|null $certificate
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Description> $descriptions
 * @property-read int|null $descriptions_count
 * @property-read mixed $file_url
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateMedia newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateMedia newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CertificateMedia query()
 * @mixin \Eloquent
 */
class CertificateMedia extends Model
{
    protected $table = 'certificate_media';

    protected $fillable  = ['id'];

    public static function columns(array $array = [])
    {
        $columns = [
            'certificate_id',
            'title',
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


    public function certificate()
    {
        return $this->belongsTo(Certificate::class, 'certificate_id');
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
