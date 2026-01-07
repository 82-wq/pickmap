@extends(panelBladeType(), ["page_title"=> __('City')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"Name of university/school", "data"=> "institute_name", "className"=> "text-center"],
        ["name"=>"Campus name", "data"=> "name", "className"=> "text-center"],
        ["name"=>"min cost dorm", "data"=> "min_cost_dorm", "className"=> "text-center"],
        ["name"=>"max cost dorm", "data"=> "max_cost_dorm", "className"=> "text-center"],
        ["name"=>"week", "data"=> "number_of_weeks", "className"=> "text-center"],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

@section('content')
    <div class="container-fluid">

        @component('components.html.breadcrumb',[
            'active'=> __('City') ,
        ])@endcomponent

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',['name'=>'campuses'])
                        <div class="row mb-2">
                            <div class="col-sm-12">
                                <div id="actions" class="row filter_box filter-select-row">
                                    <div class="col-md-5 mt-1 mb-1">
                                        <label for="country_id">{{ __("Country") }}</label>
                                        <select class="select2 form-control country_id urlAddParameter" id="country_id"
                                                name="country_id" onchange=getstatelist(this)  data-filter="true"></select>
                                    </div>
                                    <div class="col-md-5 mt-1 mb-1">
                                        <label for="state_id">{{ __("State") }}</label>
                                        <select class="select2 form-control state_id urlAddParameter" id="state_id"
                                                name="state_id"
                                                data-filter="true"></select>
                                    </div>
                                    <div class="col-md-2 mt-1 mb-1 d-grid">
                                        <label for=""><br></label>
                                        <a href="{{ route('campuses.index')  }}" class="btn btn-outline-danger waves-effect waves-light btn-block">{{ __("Delete All Filter") }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('campuses.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('js')
    <script rel="script" type="text/javascript">
        $(document).ready(function () {
            {{--countryList({{ !empty(request()->country_id) ? request()->country_id : null }});--}}
            {{--@if(!empty(request()->country_id))--}}
            {{--stateList({{ request()->country_id  }},{{ request()->state_id }});--}}
            {{--@endif--}}

            getCountryList({{ old("country_id",(!empty(request()->country_id) ? request()->country_id : null)) }});
            @if(!empty(request()->country_id))
            stateList({{ request()->country_id  }},{{ request()->state_id }})
            @endif
            $('#country_id').select2();
            $('#state_id').select2();
        });

        function getCountryList(selected){
            $.ajax({
                method: "get",
                url: '{{ url('/api/panel/v1/country') }}',
                data: '',
                dataType: "json",

                success: function (response, status, xhr) {
                    let row = '<option value="" hidden>All items</option>';


                    $.each(response.data, function (key,value){
                        row += '<option value="'+value.id+'" '+ (value.id == selected ? 'selected' : '') +'>'+value.full_name+'</option>';
                    })
                    $("#country_id").html(row).select2();
                },

            });
        }


        function getstatelist(object,selected){
            let country_id = $(object).val();
            let url = '{{ url('/api/panel/v1/country/') }}/'+country_id+'/state';
            $.ajax({
                method: "get",
                url: url,
                data: '',
                dataType: "json",

                success: function (response, status, xhr) {
                    let row = '<option value="" hidden>All items</option>';
                    $.each(response.data, function (key,value){
                        row += '<option value="'+value.id+'" '+ (value.id == selected ? 'selected' : '') +'>'+value.full_name+'</option>';
                    });
                    $("#state_id").html(row).select2();
                },

            });
        }

    </script>
@endpush
