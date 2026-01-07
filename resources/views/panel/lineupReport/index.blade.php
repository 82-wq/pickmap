@extends(panelBladeType(), ["page_title"=> __('Apply Lineup')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id","className"=> "text-center"],
        ["name"=>"Client name", "data"=> "apply_id","className"=> "text-center","bSortable" => false],
        ["name"=>"Visa", "data"=> "visa","className"=> "text-center", "bSortable" => false],
        ["name"=>"Contract package", "data"=> "package","className"=> "text-center", "bSortable" => false],
        ["name"=>"Operator", "data"=> "operator_id","className"=> "text-center","bSortable" => false],
        ["name"=>"Important date title", "data"=> "lineup_id","className"=> "text-center","bSortable" => false],
        ["name"=>"Date", "data"=> "date","className"=> "text-center","bSortable" => false],
        ["name"=>"Action", "data"=> "action","className"=> "text-center", "bSortable" => false]
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Apply Lineup'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.lineupReport.filter',['showUserList'=>true,'showVisaList'=>true])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('lineupreport.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.applyLineup.showApplyLineupModal')
@endsection


@push('js')
    <script>

        $(".visa_id").change(function (e) {
            let visa_id = $(this).val();

            let url2 = '/api/panel/v1/contract-packages?visa_id=' + visa_id;
            ajaxSender(url2, 'get', 'get', '', function (res) {

                // Empty select
                // $(ApplyIndexParent).find('select#contract_package_id_filter').empty().trigger("change");

                let rows = '<option value="">{{ __("Please Choose") }}</option>'
                $.each(res.data, function (key, value) {
                    rows += `<option value="${value.id}">${value.fa_name}</option>`
                })

                // Append select
                $('select#contract_package_id_filter').html(rows).select2();
            });
        })
    </script>
@endpush
