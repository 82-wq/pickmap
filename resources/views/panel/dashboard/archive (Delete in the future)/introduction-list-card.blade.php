@can('introductions.index')
    @php
        $columns = [
            ["name"=>"ID","data"=> "id", "className"=> "text-center"],
            ["name"=>"Full Name","data"=> 'full_name', "className"=> "text-center"],
            ["name"=>"Status","data"=> 'status', "className"=> "text-center"],
            ["name"=>"Action","data"=> 'action', "className"=> "text-center", "bSortable"=> false],
         ];
    @endphp


    <div class="card ">
        <div class="card-body">
            <h4 class="header-title mb-2">{{ __('Introduction') }}</h4>
            @include('components.html.datatable',[
                'id' => "Introduction",
                'columns'=>$columns,
                'table' => 'IntroductionDashboardListCard',
                'route' => MakeUrl('introductions.index'),
                //'parameter'=>['status'=>'waiting']
                ])
        </div>
    </div>

    @include('panel.introduction.changeStatusIntroductionModal')

@endcan
