@php
    $applies = App\Models\Apply::query()->with(['user:id,first_name,last_name','visa'])
    ->select(['id','user_id','file_number','visa_id'])->get();
    $items = [];
    foreach($applies as $applyItem){
        if (! $applyItem->user)
            continue;

        $visaName = $applyItem->visa ? $applyItem->visa->name : '---';
        $firstName = $applyItem->user->first_name ?: '';
        $lastName = $applyItem->user->last_name ?: '';
        $value =  $firstName . ' '.$lastName." : ".$visaName;
        $items += [$applyItem->id => $value];
    }
@endphp
@component('components.form.select',[
    "filter" => false,
    "label"  => "Apply",
    "items"  => $items,
    "name"   => "apply_id",
    'itemsKeyValue' => true,
    'onchange' => 'updateSelectApply()'
])@endcomponent
