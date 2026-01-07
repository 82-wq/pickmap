@php
    $columns = [
        ["name" => "ID",        "data" => "id", "className"=> "text-center"],
        ["name" => "Content",    "data"=> 'content', "className"=> "text-center"],
        ["name" => "Status",    "data"=> 'status', "className"=> "text-center"],
        ["name" => "Action",    "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp


<div class="card">
    <div class="card-body">
        @include('panel.criticsAndSuggestions.filter',['showUserList'=>false])
        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('critics-and-suggestions.index'),])@endcomponent
    </div>
</div>

@include('panel.criticsAndSuggestions.criticsAndSuggestionsShowModal')
@push('js')

    <script>
        function show_modal_data(id){
            $("#criticsAndSuggestionsShowModal").find("input#id").val(id);
            $("#criticsAndSuggestionsShowModal").modal('show');
        }
    </script>
@endpush

