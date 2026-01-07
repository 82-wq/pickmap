<?php
//
//namespace App\Http\Livewire\UserV2;
//
//use App\Models\User;
//use Livewire\Component;
//
//class UserCertificates extends Component
//{
//    public $user;
//    protected $listeners = ['update'];
//
//    public function rules()
//    {
//        return [
//            'title' => 'string',
//        ];
//    }
//
//    public function mount($userID)
//    {
//        $this->user = User::findOrFail($userID);
//    }
//
//    public function update($formData)
//    {
//        dd($formData);
//    }
//
//    public function render()
//    {
//        $user = $this->user;
//        $list = $user->certificate;
//        return view('panel.user-v2.edit.certificate.user-certificates',['list'=>$list]);
//    }
//}
