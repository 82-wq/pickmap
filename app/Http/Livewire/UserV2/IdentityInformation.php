<?php
//
//namespace App\Http\Livewire\UserV2;
//
//use App\Models\User;
//use Illuminate\Http\Request;
//use Livewire\Component;
//
//class IdentityInformation extends Component
//{
//    public $user;
//    public $first_name;
//
//    protected $listeners = ['update'];
//
//    public function rules()
//    {
//        return [
//            'first_name' => 'string',
//        ];
//    }
//
//    public function mount($userID)
//    {
//        $this->user = User::findOrFail($userID);
//
//    }
//
//    public function update($formData)
//    {
//        $user = User::query()->where('id',$formData['id'])->first();
//        $userColumns = User::columns();
//        foreach ($userColumns as $col){
//            if (array_key_exists($col, $formData)) {
//                $user->{$col} = $formData[$col];
//            }
//        }
//        $user->save();
//    }
//
//    public function render()
//    {
//        return view('panel.user-v2.edit.identity-information.user-identityInformation', ['user' => $this->user]);
//    }
//}
