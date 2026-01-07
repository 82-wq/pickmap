<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EOILog extends Model
{

    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'eoi_logs';
    /**
     * @var array
     */
    protected $guarded = [];

    /**
     * columns of DB.eoi_logs
     * @return string[]
     */
    public static function columns() : array
    {
        $columns = [
            'eoi_id',
            'operator_id',
            'last_update',
            'eoi_file',
            'eoi_point_file',
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }
        return $columns;
    }
    protected $appends = ['show_created_at', 'show_updated_at','eoi_file_url','eoi_point_file_url','show_last_update'];


    /**
     * @return string
     */
    public function getEoiFileUrlAttribute()
    {
        if(!empty($this->eoi_file))
            return url($this->eoi_file).'?_t='.time();
        return null;
    }

    /**
     * @return string
     */
    public function getEoiPointFileUrlAttribute()
    {
        if(!empty($this->eoi_point_file))
            return url($this->eoi_point_file).'?_t='.time();
        return null;
    }


    /**
     * @return string
     */
    public function getShowLastUpdateAttribute()
    {
        if(!empty($this->last_update))
            return Carbon::createFromFormat( 'Y-m-d', $this->last_update)->setTimezone('Asia/Tehran')->format('Y/m/d');
        return null;
    }

    /**
     * @return string
     */
    public function getShowCreatedAtAttribute()
    {
        if(!empty($this->created_at))
            return Carbon::createFromFormat( 'Y-m-d H:i:s', $this->created_at)->setTimezone('Asia/Tehran')->format('Y/m/d');
        return null;
    }

    /**
     * @return string
     */
    public function getShowUpdatedAtAttribute()
    {
        if(!empty($this->created_at))
            return Carbon::createFromFormat( 'Y-m-d H:i:s', $this->updated_at)->setTimezone('Asia/Tehran')->format('Y/m/d');
        return null;
    }

    /**
     * @return BelongsTo
     */
    public function eoi() : BelongsTo
    {
        return $this->belongsTo(EOI::class,'eoi_id');
    }

    /**
     * @return BelongsTo
     */
    public function operator() : BelongsTo
    {
        return $this->belongsTo(User::class,'operator_id');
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
        if (!empty($request->eoi_id)) {
            $q->where('eoi_id', $request->eoi_id);
        }
        if (!empty($request->operator_id)) {
            $q->where('operator_id', $request->operator_id);
        }
        return $q;
    }
}
