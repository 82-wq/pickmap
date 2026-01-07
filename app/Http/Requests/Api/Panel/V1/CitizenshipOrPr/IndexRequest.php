<?php

namespace App\Http\Requests\Api\Panel\V1\CitizenshipOrPr;

use App\Http\Requests\Api\Application\V3\CitizenshipOrPr\IndexRequest as ParentIndexRequest;

class IndexRequest extends ParentIndexRequest
{
    public function rules(): array
    {
        return parent::rules();
    }
}
