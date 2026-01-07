@extends(panelBladeType(), ["page_title"=> __('Apply')])

@php
    $columns = [
         ["name"=> "ID", "data"=> "id", "className"=> "text-center", "bSortable"=> false],
         ["name"=> "Client name", "data"=> "user_id", "className"=> "text-center", "bSortable"=> false],
         ["name"=> "Visa", "data"=> "visa_id", "className"=> "text-center", "bSortable"=> true],
         ["name"=> "Contract type", "data"=> "contract_type", "className"=> "text-center", "bSortable"=> true],
         ["name"=> "Apply Step", "data"=> "label_id",    "className"=> "text-center", "bSortable"=> true],
         ["name"=> "Initial 5X credit", "data"=> "gift_wallet", "className"=> "text-center", "bSortable"=> true],
         ["name"=> "Remaining 5X credit", "data"=> "residual_credit", "className"=> "text-center", "bSortable"=> false],
         ["name"=> "State", "data"=> "state_id",    "className"=> "text-center", "bSortable"=> false],
         ["name"=> "Status", "data"=> "status",      "className"=> "text-center", "bSortable"=> true],
         ["name"=> "action", "data"=> "action",      "className"=> "text-center", "bSortable"=> false],
     ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Apply') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',['name'=>'applies'])
                        @include('panel.apply.filter',['showUserList'=>false,'showVisaList'=>true,'with_out'=>true,'status'=>true])
                        @component('components.html.datatable',['columns' => $columns, 'route' => MakeUrl('applies.index',['user_name','visa_id','status_id','country_id','state_id'])])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script rel="script" type="text/javascript">

        $('.urlAddParameterFilterApply').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            table.data(urlParameterListObject()).ajax.reload(null, false);
        });


        $(document).ready(function () {
            {{--visaList({{ request()->has('visa_id') ? request()->get('visa_id') : '' }});--}}
            {{--countryList({{ request()->has('country_id') ? request()->get('country_id') : 3 }});--}}
            {{--stateList({{ request()->has('country_id') ? request()->get('country_id') : 3 }},{{ request()->get('state_id') }})--}}
        });
    </script>
@endpush
