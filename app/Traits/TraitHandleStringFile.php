<?php

namespace App\Traits;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\File;
// این کد فقط برای ریکوپست ها قابل استفاده است
// just you can use in request classes
trait TraitHandleStringFile
{

    public function handleStringFile($inputName = 'file',$isArray = false)
	{
		if (! $this->is_web )
			return false;


		// more used for StructureController.php
		if ($isArray)
		{
			$files = $this->all()[$inputName];
			foreach ($files as $key => $value)
			{
				// cehck if is pure text ignore it
				if (strlen($value) > 900)
				{
					$value = $this->handleFile($value);
				}
				$files[$key] = $value;
			}

			$this->merge([$inputName => $files]);

		}
		else
		{
			if ( ! is_string( $this->get($inputName) ) )
            	return false;

			$fileContent = $this->all()[$inputName];
			$uploadedFile = $this->handleFile($fileContent);
			$this->merge([$inputName => $uploadedFile]);
		}

	}

	public function handleFile($fileContent)
	{
		$finfo = new \finfo(FILEINFO_MIME_TYPE);
		$mimeType = $finfo->buffer($fileContent);
		$ext = [
            'application/pdf' => 'pdf',
            'application/docx' => 'docx',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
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

		return $uploadedFile;
	}

    public function newStore($path ,$inputName)
    {
        $fileRequest = $this->is_web ? $this->get($inputName) : $this->file($inputName);
        return $fileRequest->store($path, ['disk' => 'uploads']);
    }
}
