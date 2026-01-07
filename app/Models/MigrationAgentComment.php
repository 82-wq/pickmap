<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 *
 */
class MigrationAgentComment extends Model
{
    use HasFactory;
    protected $table = 'migration_agent_comments';
    public $guarded = [];
    protected $fillable = [
        'business_information_id',
        'subject',
        'department',
        'time',
        'creator_id',
        'using_date',
    ];

    public static function columns(array $array = []) : array
    {
        $columns = [
            'business_information_id',
            'subject',
            'department',
            'time',
            'creator_id',
            'using_date',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }

    protected $appends = [
        'show_using_date',
    ];

    /**
     * convert Date to custom show date Y/m/d
     * @return string|null
     */
    public function getShowUsingDateAttribute()
    {
        if(!empty($this->using_date))
            return changeDateFormat($this->using_date, UserCustomFormat(),'Y-m-d');
        return null;
    }


    /**
     * relation to business_information Table business_information.id == migration_agent_comments.business_information_id
     * @return BelongsTo
     */
    public function businessInformation() : BelongsTo
    {
        return $this->belongsTo(BusinessInformation::class,'business_information_id');
    }


    /**
     * relation to users Table users.id == migration_agent_comments.creator_id
     * @return BelongsTo
     */
    public function creator() : BelongsTo
    {
        return $this->belongsTo(User::class,'creator_id');
    }
    /**
     * Scope a query to only include popular users.
     * Filter Query by parameters in Request => $request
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
        if (!empty($request->business_information_id)) {
            $q->where('business_information_id', $request->business_information_id);
        }
        if (!empty($request->creator_id)) {
            $q->where('creator_id', $request->creator_id);
        }
        return $q;
    }
}
