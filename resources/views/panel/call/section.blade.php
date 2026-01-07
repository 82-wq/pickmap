@php
    $columns = [
       ["name"=>"ID", "data"=> "id","className"=> "text-center"],
       ["name"=>"Visa Name", "data"=> "visa_id","className"=> "text-center"],
       ["name"=>"Contact with", "data"=> "contact_with","className"=> "text-center"],
       ["name"=>"Date", "data"=> "date","className"=> "text-center"],
       ["name"=>"Is call", "data"=> "is_call","className"=> "text-center"],
       ["name"=>"Action", "data"=> "action","className"=> "text-center", "bSortable" => false]
   ];
@endphp

<div class="card">
    <div class="card-body">
        @include('components.html.create_button',[
            'name'=>'calls',
            'modal' => true,
            'target' => 'createCallModal'
        ])
        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('calls.index')])@endcomponent
    </div>
</div>
@include('panel.call.showCallModal')
@include('panel.call.createCallModal')

