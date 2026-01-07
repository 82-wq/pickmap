<?php

namespace App\Models;

use App\Constants\LanguageCertificateConstant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\LanguageCertificate
 *
 * @property int $id
 * @property int $user_id
 * @property string $type
 * @property string|null $exam_reference_number
 * @property float|null $overall
 * @property float|null $reading
 * @property float|null $writing
 * @property float|null $listening
 * @property float|null $speaking
 * @property string $status
 * @property string|null $reject_note
 * @property string|null $get_certificate_at
 * @property string|null $certificate_expired_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read mixed $show_certificate_expired_at
 * @property-read mixed $show_get_certificate_at
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMedia> $userMedias
 * @property-read int|null $user_medias_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserMediaArchive> $userMediasArchive
 * @property-read int|null $user_medias_archive_count
 * @method static \Database\Factories\LanguageCertificateFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate query()
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereCertificateExpiredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereExamReferenceNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereGetCertificateAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereListening($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereOverall($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereReading($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereRejectNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereSpeaking($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LanguageCertificate whereWriting($value)
 * @mixin \Eloquent
 */
class LanguageCertificate extends Model
{
    use HasFactory;
    protected $table = 'language_certificates';

    public static function columns(array $array = [])
    {
        $columns = [
            'user_id',
            'type',
            'exam_reference_number',
            'overall',
            'reading',
            'writing',
            'listening',
            'speaking',
            'status',
            'reject_note',
            'get_certificate_at',
            'certificate_expired_at'
        ];
        if (!empty($array[0])) {
            $columns = array_merge($columns, $array);
        }

        return $columns;
    }

    protected $guarded = [];

    protected $appends = [
        'show_get_certificate_at',
        'show_certificate_expired_at',
    ];

    public function getShowGetCertificateAtAttribute()
    {
        return changeDateFormat($this->get_certificate_at, UserCustomFormat());
    }

    public function getShowCertificateExpiredAtAttribute()
    {
        return changeDateFormat($this->certificate_expired_at, UserCustomFormat());
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userMedias()
    {
        return $this->morphMany(UserMedia::class,'mediaable');
    }

    public function userMediasArchive()
    {
        return $this->morphMany(UserMediaArchive::class, 'mediaable');
    }


    public function getState()
    {
        if(empty($this->get_certificate_at)) return null;
        $get_date = new Carbon($this->get_certificate_at);

        if ($get_date->greaterThan(Carbon::now())){
            return LanguageCertificateConstant::getState(LanguageCertificateConstant::STATE_FUTURE);
        }

        if (empty($this->certificate_expired_at)) return null;
        $expire_date = new Carbon($this->certificate_expired_at);
        if ($expire_date->greaterThan(Carbon::now())){
            return LanguageCertificateConstant::getState(LanguageCertificateConstant::STATE_ACTIVE);
        }else{
            return LanguageCertificateConstant::getState(LanguageCertificateConstant::STATE_EXPIRED);
        }
    }

    public function langStatusActive()
    {
        if(empty($this->get_certificate_at)) return null;
        $get_date = new Carbon($this->get_certificate_at);

        if ($get_date->greaterThan(Carbon::now())){
            return [
                'value' => LanguageCertificateConstant::STATE_FUTURE,
                'label' => 'درحال دریافت مدرک',
            ];
        }

        if (empty($this->certificate_expired_at)) return null;
        $expire_date = new Carbon($this->certificate_expired_at);
        if ($expire_date->greaterThan(Carbon::now())){
            return [
                'value' => LanguageCertificateConstant::STATE_ACTIVE,
                'label' => 'مدرک دارای اعتبار',
            ];
        }else{
            return [
                'value' => LanguageCertificateConstant::STATE_EXPIRED,
                'label' => 'مدرک منقضی شده',
            ];
        }
    }
}
