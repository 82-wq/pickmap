@can('calls.index')

    @php
        $columns = [
           ["name"=>"ID", "data"=> "id","className"=> "text-center"],
           ["name"=>"Client name", "data"=> "user_id","className"=> "text-center"],
           ["name"=>"Visa Name", "data"=> "visa_id","className"=> "text-center"],
           ["name"=>"Contact with", "data"=> "contact_with","className"=> "text-center"],
           ["name"=>"Date", "data"=> "date","className"=> "text-center"],
           ["name"=>"Is call", "data"=> "is_call","className"=> "text-center"],
           ["name"=>"Action", "data"=> "action","className"=> "text-center", "bSortable" => false]
       ];
    @endphp

    <div class="card">
        <div class="card-body">
            <h4 class="header-title mb-2">{{ __('Calls') }}</h4>
            @component('components.html.datatable',[
                'id' => "Calls",
                'columns' => $columns,
                'table' => 'CallsDashboardListCard',
                'route'=>MakeUrl('calls.index'),
                ])@endcomponent
        </div>
    </div>

    @include('panel.call.showCallModal')
    @include('panel.call.createCallModal')

@endcan