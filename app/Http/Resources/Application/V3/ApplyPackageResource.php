<?php

namespace App\Http\Resources\Application\V3;

use App\Http\Resources\Panel\V1\CertificateMediaResource;
use App\Http\Resources\Panel\V1\VisaSimpleResource;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplyPackageResource extends JsonResource
{

    public function with($request)
    {
        return [
            'status' => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        return [
            'en_name' => $this->en_name,
            'fa_name' => $this->fa_name,
            'packages_image' => $this->packages_image_url,
            'description' => $this->description,
        ];
    }
}
