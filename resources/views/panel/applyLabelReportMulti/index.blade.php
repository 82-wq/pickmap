@extends(panelBladeType(), ["page_title"=> __('Reporting based on file card')])

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Reporting based on file card'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.applyLabelReport.filter',['showVisaList'=>true])
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('panel.applyLabelReportMulti.showOperatorUserReportModal')
@endsection

@push('js')
    <script>
        $("select#visa_id").on("change", function (event) {
            console.log('visa changes')
        });
    </script>
@endpush
