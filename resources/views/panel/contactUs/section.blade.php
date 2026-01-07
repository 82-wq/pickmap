@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"Contact with", "data"=> 'contact_with', "className"=> "text-center"],
        ["name"=>"Text", "data"=> 'context', "className"=> "text-center"],
        ["name"=>"Status", "data"=> 'status', "className"=> "text-center"],
        ["name"=>"Created at", "data"=> 'show_created_at', "className"=> "text-center"],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp


<div class="card">
    <div class="card-body">
        @include('panel.contactUs.filter',['showUserList'=>false,'showVisaList'=>false])
    @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('contactus.index'),])@endcomponent
    </div>
</div>

@include('panel.contactUs.showContactUsModal')


