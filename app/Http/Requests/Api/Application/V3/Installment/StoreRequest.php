<?php

namespace App\Http\Requests\Api\Application\V3\Installment;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;
use Illuminate\Http\File;
use Illuminate\Http\UploadedFile;
/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class StoreRequest extends BaseRequest
{
    protected function prepareForValidation()
    {
        $this->handleStringFile();
    }


    public function rules()
    {
        $user_id = auth()->id();
        $rules['installment_id'] = [
            'required',
            Rule::exists('installments', 'id')->where(function ($query) use ($user_id) {
                return $query->where('status', 'AskingForPayment')->orWhere('status', 'DifficultyPaying')->where('user_id', $user_id);
            })
        ];
        $rules['image'] = ["required", "file", "mimes:jpeg,jpg,png","max:10240"];
        $rules['description'] = ["nullable", "string", "max:255"];
        return $rules;
    }

    public function handleStringFile()
	{
		if (! $this->is_web) 
			return false;

		$fileContent = $this->image;
		$finfo = new \finfo(FILEINFO_MIME_TYPE);
		$mimeType = $finfo->buffer($fileContent);
		$ext = [
			'application/pdf' => 'pdf',
			'image/jpg'       => 'jpg',
			'image/jpeg'      => 'jpg',
			'image/png'       => 'png',
		];

		$path = public_path('/rm-installment-file.'.$ext[$mimeType]);        
		file_put_contents($path,$fileContent);
		$file = new File($path);

		
		$uploadedFile = new UploadedFile(
			$file->getPathname(),
			$file->getFilename(),
			$file->getMimeType(),
			0,
			true,
		);        
		
		$this->files->set('image',$uploadedFile);        
		$this->merge(['image' => $uploadedFile]);
	}    
}