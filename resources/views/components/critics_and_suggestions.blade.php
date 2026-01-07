@can('critics-and-suggestions.index')
    <div class="row d-none">
        <div class="col-12">
            <div class="card rounded-3 p-3 mb-3">
                <h5 class="fw-semibold mb-2">{{ __('Critics and suggestions') }}</h5>
                <div class="card-body">
                    @include('components.html.datatable',['columns'=> [
                        ["name" => "ID",        "data" => "id", "className"=> "text-center"],
                        ["name" => "Name",    "data"=> 'name', "className"=> "text-center"],
                        ["name" => "Content",    "data"=> 'content', "className"=> "text-center"],
                        ["name" => "Status",    "data"=> 'status', "className"=> "text-center"],
                        ["name" => "Action",    "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
                    ],'route' => MakeUrl('critics-and-suggestions.index'),'id'=>'criticsAndSuggestionsTable'])
                </div>
            </div>
        </div>
    </div>
@endcan
@can('critics-and-suggestions.index')
    @include('panel.criticsAndSuggestions.criticsAndSuggestionsShowModal')
@endcan
@push('js')
    @can('critics-and-suggestions.index')
        <script>
            function show_modal_data(id) {
                $("#criticsAndSuggestionsShowModal").find("input#id").val(id);
                $("#criticsAndSuggestionsShowModal").modal('show');
            }
        </script>
    @endcan
@endpush
