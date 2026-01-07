@push('css')
    <link rel="stylesheet" href="{{ asset('assets/panel/libs/treeview/style.css') }}">
@endpush

<div class="modal fade" id="showTreeViewModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document" >
        <div class="modal-content" id="modal_body" style="min-height: 500px">
            <div class="modal-header">
                <span class="page-title">{{ __('Tree view') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="item-tree-view-info-modal-body" dir="ltr">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div id="dragTree"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@push('js')

    <script src="{{ asset('assets/panel/libs/treeview/jstree.min.js') }}"></script>

    <script>
        $('#showTreeViewModal').on('show.bs.modal', function (event) {
            const parent = $('#item-tree-view-info-modal-body');
            const id = $(event.relatedTarget).data('id');
            const fullUrl = "{{ route('visas.list') }}/?id={{ request()->get('visa_id') }}";
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                let items =  data.accountingSteps;
                $("#dragTree").jstree({
                    core : {
                        check_callback: true,
                        themes: {responsive: 1, variant: "large"},
                        data: items,
                    },
                    types: {default: {icon: "fa fa-plus"}},
                    plugins: ["dnd", "types"]
                });
            });
        });
    </script>
@endpush