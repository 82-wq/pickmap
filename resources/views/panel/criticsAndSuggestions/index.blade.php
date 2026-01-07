@extends(panelBladeType(), ["page_title"=> __('Critics and suggestions')])

@php
    $columns = [
        ["name" => "ID",        "data" => "id", "className"=> "text-center"],
        ["name" => "Name",    "data"=> 'name', "className"=> "text-center"],
        ["name" => "Content",    "data"=> 'content', "className"=> "text-center"],
        ["name" => "Status",    "data"=> 'status', "className"=> "text-center"],
        ["name" => "Action",    "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp
@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Critics and suggestions') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.criticsAndSuggestions.filter',['showUserList'=>true])
                        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('critics-and-suggestions.index'),'id'=>'criticsAndSuggestionsTable'])
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('panel.criticsAndSuggestions.criticsAndSuggestionsShowModal')
@endsection

@push('js')

    <script>
        function show_modal_data(id){
            $("#criticsAndSuggestionsShowModal").find("input#id").val(id);
            $("#criticsAndSuggestionsShowModal").modal('show');
        }
    </script>
@endpush

