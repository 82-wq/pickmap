<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\EOI_Invitation
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $operator_id
 * @property int $apply_id
 * @property string|null $eoi_update_date
 * @property string|null $description_eoi
 * @property string|null $description_invitation
 * @property string|null $date_initial_invitation
 * @property string|null $eoi_file
 * @property string|null $eoi_point_file
 * @property string|null $date_received
 * @property string|null $course_code
 * @property int|null $state_id
 * @property int|null $pure_score
 * @property string|null $subclass
 * @property string $status
 * @property int|null $parent_id
 * @property string|null $username
 * @property string|null $password
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, EOI_Invitation> $eoiUpdateHistory
 * @property-read int|null $eoi_update_history_count
 * @property-read \App\Models\State|null $state
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation query()
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereApplyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereCourseCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereDateInitialInvitation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereDateReceived($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereDescriptionEoi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereDescriptionInvitation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereEoiFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereEoiPointFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereEoiUpdateDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereOperatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation wherePureScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereSubclass($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EOI_Invitation whereUsername($value)
 * @mixin \Eloquent
 */
class EOI_Invitation extends Model
{
    use HasFactory;

    protected $table   = 'eoi_invitations';
    protected $guarded = [];

    const VISA_LIST = ['189','190','491','491 Family sponsor','Federal'];

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function getStateName()
    {
        return $this->state()->first()->name;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getEoiFileAttribute()
    {
        return str_ireplace('public','storage',$this->attributes['eoi_file']);
    }


    public function getEoiPointFileAttribute()
    {
        return str_ireplace('public','storage',$this->attributes['eoi_point_file']);
    }


    public function fullName()
    {
        $user = $this->user()->select(['first_name','last_name'])->first();
        return $user->first_name.' '.$user->last_name;
    }

    public function eoiUpdateHistory()
    {
        return $this->hasMany(self::class,'parent_id');
    }

}
