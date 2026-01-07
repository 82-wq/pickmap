@push('css')
    <link rel="stylesheet" href="{{ asset('assets/panel/libs/treeview/style.css') }}">
@endpush

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        @component('components.html.button',[
                            'modal' => true,
                            'btnClass' => 'btn-danger',
                            'icon' => 'fe-plus',
                            'title' => 'Create new',
                            'target' => 'createLabelModal'
                        ])@endcomponent
                        <button type="button" onclick="updateItemTree();"
                                class="btn btn-success waves-effect width-md waves-light">
                            {{ __("Save And Update") }}
                        </button>
                    </div>
                    <h4 class="page-title">{{ __('Tree view') }}</h4>
                </div>
            </div>
            <div class="col-md-12">
                <div id="dragTree"></div>
            </div>
        </div>
    </div>
</div>

@include('panel.label.createLabelModal')

@push('js')
    <script src="{{ asset('assets/panel/libs/treeview/jstree.min.js') }}"></script>
    <script>
        $("#dragTree").jstree({
            core: {
                check_callback: true,
                themes: {responsive: 1, variant: "large"},
                data:  {!! collect($labels)->toJson(JSON_UNESCAPED_UNICODE) !!},
            },
            types: {default: {icon: "fa fa-plus"}},
            plugins: ["dnd", "types"]
        }).bind("loaded.jstree", function (event, data) {
            $(this).jstree("open_all");
        });

        function updateItemTree() {
            var json = $("#dragTree").jstree(true).get_json('#', {flat: true});
            var parameter = 'data=' + JSON.stringify(json);
            ajaxSender('{{ route('labels.update',['label'=>1]) }}?visa_id={{ $visa->id }}', 'post', 'PATCH', parameter, function (response) {
                flash('{{ __("Save And Update") }}');
            });
        }
    </script>
@endpush
