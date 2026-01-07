@can('matris-kambera.index')
    <div class="col-12">
        <div class="card rounded-3 p-3 mb-3">
            <h5 class="fw-semibold mb-2">{{ __('Matris kambera report') }}</h5>
            <div class="card-body">
                @include('components.html.datatable',['columns'=> [
                    ["name" => "ID",        "data" => "id", "className"=> "text-center", "bSortable"=> false],
                    ["name" => "Name",    "data"=> 'name', "className"=> "text-center", "bSortable"=> false],
                    ["name" => "Date",    "data"=> 'date', "className"=> "text-center", "bSortable"=> false],
                    ["name" => "Remaining day",    "data"=> 'show_add_month_to_date', "className"=> "text-center", "bSortable"=> false],
                    ["name" => "Action",    "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
                ],'route' => MakeUrl('matris-kambera.datatable'),'id'=>'matrisKamberaReportTable'])
            </div>
        </div>
    </div>
@endcan

@push('js')
    @can('matris-kambera.index')
        <script>
            function show_modal_matris_kambra_data(id) {
                $.confirm({
                    title: '{{ __("Checked out?") }}',
                    content: '',
                    buttons: {
                        confirm: {
                            text: "{{ __("Yes") }}",
                            btnClass: 'btn-success', action: function () {
                                let url = '{{ url('/matris-kambera') }}/'+id;
                                ajaxSender(url, 'post', 'PATCH', null, function (response) {
                                    flash(response.message, 'success');
                                    $('#matrisKamberaReportTable').DataTable().ajax.reload();
                                });
                            }
                        },
                        cancel: {
                            text: "{{ __("No") }}",
                            action:function () {
                            }
                        },
                    }
                });
            }
        </script>
    @endcan
@endpush

