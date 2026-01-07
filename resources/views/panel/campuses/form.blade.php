@extends(panelBladeType(), ["page_title"=> (isset($campus) ? __("Campus name") : __("Campus name"))])

@section('content')

    <div class="container-fluid">

        @component('components.html.breadcrumb',[
            'active'=> __("Campus name") ,
            'items' => [
                ['title'=>__('Campus name'),'url'=>route('campuses.index')]
            ],
        ])@endcomponent

        <div class="row">
            <div class="col-12">
                <div class="card">



                    <div class="card-body" id="edit-city-form-section">

                        @if($errors->any())
                            <ul class="list-group list-group-flush">
                                @foreach ($errors->all() as $error)
                                    <li class="list-group-item text-danger">{{ $error  }}</li>
                                @endforeach
                            </ul>
                        @endif

                        <form action="{{ isset($campus) ? route('campuses.update', $campus) : route('campuses.store') }}" method="post" id="quickForm">
                            @csrf
                            @if(isset($campus))
                                @method('patch')
                                <input type="hidden" name="id" id="id" value="{{ $campus->id }}">
                            @endif
                            <div class="row filter-select-row">
                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($campus) ? $campus : NULL,
                                         'name' => 'name',
                                         'label' => 'Name',
                                         'required' => 'required'
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.select',[
                                        'label' => 'Institute',
                                        'name' => 'institute_id',
                                        'class' => 'institute_id',
                                        'required' => 'required',
                                        'itemsKeyValue'=>true,
                                        'items'    => \App\Models\Institute::query()->get()->pluck('name','id')
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($campus) ? $campus : NULL,
                                         'name' => 'min_cost_dorm',
                                         'label' => 'min cost dorm',
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($campus) ? $campus : NULL,
                                         'name' => 'max_cost_dorm',
                                         'label' => 'max cost dorm',
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($campus) ? $campus : NULL,
                                         'name' => 'number_of_weeks',
                                         'label' => 'week',
                                    ])@endcomponent
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-sm-12 d-flex justify-content-between">
                                    <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                                    @include('components.form.activities',['object'=>(isset($campus) ? $campus : null)])
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection


@push('js')
    <script>
        const parentCityFormSection = $("#edit-city-form-section");
        let CountryIDEditApply = {{ isset($campus) ? $campus->country_id : 0}};
        let StateIDEditApply = {{ isset($campus) ? $campus->state_id : 0 }};
        let CityIDEdit = {{ isset($campus) ? $campus->city_id : 0 }};

        $(document).ready(function () {
            getCountryListEditCity()
            getStateListEditCity()
            getCityList(false)
        })
        function getCountryListEditCity() {
            let selected = CountryIDEditApply;
            $.ajax({
                method: "get",
                url: '{{ url('/api/panel/v1/country') }}',
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option hidden> choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option '+ (value.id == selected ? "selected" : "") +' value="' + value.id + '">' + value.full_name + '</option>';
                    })
                    parentCityFormSection.find(".country_id").html(row).select2();
                },

            });
        }

        function getStateListEditCity(object) {
            CountryIDEditApply = object ? $(object).val() : CountryIDEditApply;
            let selected = StateIDEditApply;
            let url = '{{ url('/api/panel/v1/country') }}/' + CountryIDEditApply + '/state';
            $.ajax({
                method: "get",
                url: url,
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option hidden> choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option '+ (value.id == selected ? "selected" : "") +' value="' + value.id + '">' + value.full_name + '</option>';
                    })
                    parentCityFormSection.find(".state_id").html(row).select2();
                },

            });
        }


        function getCityList(object = null) {

            StateIDEditApply = object ? $('.state_id').val() : StateIDEditApply;
            let selected = CityIDEdit;
            let url = '/api/panel/v1/state/' + StateIDEditApply + '/city';
            console.log(StateIDEditApply,selected,url)
            $.ajax({
                method: "get",
                url: url,
                data: '',
                dataType: "json",

                success: function (response) {
                    let row = '<option value="" hidden> choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option value="' + value.id + '"' + (selected == value.id ? 'selected' : '') + '>' + value.full_name + '</option>';
                    })
                    parentCityFormSection.find(".city_id").html(row).select2();
                },

            });
        }

        $('.state_id').on('change',function (){
            getCityList(true)
        });

    </script>

@endpush
