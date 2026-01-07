<?php

namespace App\Http\Requests\Api\Application\V3\UserMedia;

use App\Constants\CategoryConstant;
use App\Constants\UserMediaConstant;
use App\Models\Education;
use App\Models\LanguageCertificate;
use App\Models\User;
use App\Models\UserMedia;
use App\Models\WorkExperience;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\File;
use Illuminate\Http\UploadedFile;

class UpdateRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->handleStringFile();

        $this->merge([
            'id'          => $this->route('user_media'),
        ]);

        if (!$this->has('user_id')) {
            $this->merge([
                'user_id' => auth()->id()
            ]);
        }
        $userMedia = UserMedia::query()->with('document')->where('id', $this->id)->first();
        if (empty($userMedia->document->need_confirm_by_user) || !$userMedia->document->need_confirm_by_user){
            $this->merge([
                'status'      => UserMediaConstant::STATUS_PENDING,
            ]);
        }

        if (!empty($userMedia)) {
            $this->merge([
                'mediaable_id'         => $userMedia->mediaable_id,
                'model'                => $userMedia->mediaable_type,
                'need_confirm_by_user' => $userMedia->document->need_confirm_by_user,
                'prev_status'          => $userMedia->status
            ]);
        }

    }

    public function rules()
    {
        //check user family access
        $user = User::findOrFail(auth()->id());
        $user->getUserOrUserFamilyByRequest(request());

        $mediaableExistRule = null;
        $mediaableColumn = null;
        if ($this->has('model')) {
            if ($this->isUserModel()) {
                $mediaableExistRule = '';
                $mediaableColumn = 'user_id';
            }
            else {
                $mediaableColumn = 'mediaable_id';
                $mediaableExistRule = Rule::exists(app($this->model)->getTable(), 'id')->where('user_id', $this->user_id);
            }
        }

        $rules = [
            'user_id'      => ['required', 'exists:users,id'],
            'id'           => [
                'required',
                Rule::exists('user_medias', 'id')->where('mediaable_id', $this[$mediaableColumn])
            ],
            'model'        => 'required',
            'mediaable_id' => [
                'required',
                $mediaableExistRule
            ],
        ];

        if (!empty($this->need_confirm_by_user) && $this->need_confirm_by_user) {
            if ($this->prev_status != 'accepted'){
                $rules = array_merge($rules, [
                    'status'      => 'required|in:accepted,rejected,pending,accepted_send_translation',
                    'reject_note' => 'required_if:status,rejected',
                ]);
            }else{
                $rules = array_merge($rules, [
                    'status'      => 'required|in:accepted,pending,accepted_send_translation',
                ]);
            }
        }
        else {
            $rules = array_merge($rules, [
                'file' => 'required|file|mimes:pdf,jpeg,png,jpg,docx|max:5000000',
            ]);
        }

        return $rules;
    }

    private function isUserModel(): bool
    {
        return $this->has('model') && $this->model == CategoryConstant::MODELS[CategoryConstant::DOCUMENTS_USER_KEY];
    }

    public function checkFileHasValidType()
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $file_content = $this->file;
        $content_mime_type = finfo_buffer($finfo, $file_content);
        finfo_close($finfo);

        return in_array($content_mime_type,['application/pdf','application/docx','image/jpeg','image/jpg','image/png','text/plain','application/vnd.openxmlformats-officedocument.wordprocessingml.document']);
    }

	public function handleStringFile()
	{
		if (! $this->is_web)
			return false;

        $fileContent = base64_decode($this->file);
		$finfo = new \finfo(FILEINFO_MIME_TYPE);
		$mimeType = $finfo->buffer($fileContent);
		$this->file('');
		$ext = [
			'application/pdf' => 'pdf',
			'application/docx' => 'docx',
			'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
			'image/jpg'       => 'jpg',
			'image/jpeg'      => 'jpg',
			'image/png'       => 'png',
			'text/plain'       => 'docx',
		];

		$path = public_path('/rm-file.'.$ext[$mimeType]);
		file_put_contents($path,$fileContent);
		$file = new File($path);


		$uploadedFile = new UploadedFile(
			$file->getPathname(),
			$file->getFilename(),
			$file->getMimeType(),
			0,
			true,
		);

		$this->files->set('file',$uploadedFile);
		$this->merge(['file' => $uploadedFile]);
	}

}
