
@extends(panelBladeType(), ["page_title"=> (isset($city) ? __("Edit City") : __("Create New City"))])

@section('content')

    <div class="container-fluid">

		@component('components.html.breadcrumb',[
    		'active'=> (isset($city) ? __("Edit City") : __("Create New City")) ,
    		'items' => [
    			['title'=>__('City'),'url'=>route('cities.index')]
    		],
    	])@endcomponent

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body" id="edit-city-form-section">
                        <form action="{{ isset($city) ? route('cities.update', $city) : route('cities.store') }}" method="post" id="quickForm" enctype="multipart/form-data">
                            @csrf
                            @if(isset($city))
                                @method('patch')
                                <input type="hidden" name="id" id="id" value="{{ $city->id }}">
                            @endif
							<div class="row filter-select-row">
								<div class="col-sm-3">
									@component('components.form.select',[
                                        'label' => 'Choose country',
                                        'name' => 'country_id',
                                        'class' => 'country_id',
                                        'required' => 'required',
                                         'attributes' => 'onchange=getStateListEditCity(this) '
                                    ])@endcomponent
								</div>
								<div class="col-sm-3">
									@component('components.form.select',[
                                        'label' => 'Choose state',
                                        'name' => 'state_id',
                                        'class' => 'state_id',
                                        'required' => 'required'
                                    ])@endcomponent
								</div>
								<div class="col-sm-3">
									@component('components.form.input',[
                                        'object' => isset($city) ? $city : NULL,
                                         'name' => 'name',
                                         'label' => 'Name',
                                         'required' => 'required'
                                    ])@endcomponent
								</div>
                                <div class="col-md-3">
                                    @component('components.form.input',[
                                        'object' => isset($city) ? $city : NULL,
                                        'name' => 'state_code',
                                        'label' => 'state_code',
                                        'attributes' => 'dir=ltr ',
                                    ])@endcomponent
                                </div>
                                <div class="col-md-3">
                                    @component('components.form.input',[
                                        'object' => isset($city) ? $city : NULL,
                                        'name' => 'country_code',
                                        'label' => 'country_code',
                                        'attributes' => 'dir=ltr ',
                                    ])@endcomponent
                                </div>
                                <div class="col-md-3">
                                    @component('components.form.input',[
                                        'object' => isset($city) ? $city : NULL,
                                        'name' => 'latitude',
                                        'label' => 'latitude',
                                        'attributes' => 'dir=ltr ',
                                    ])@endcomponent
                                </div>
                                <div class="col-md-3">
                                    @component('components.form.input',[
                                        'object' => isset($city) ? $city : NULL,
                                        'name' => 'longitude',
                                        'label' => 'longitude',
                                        'attributes' => 'dir=ltr ',
                                    ])@endcomponent
                                </div>
							</div>
                            <div class="form-group">
                                <div class="checkbox checkbox-primary">
                                    <input id="flag"
                                           type="checkbox"
                                           name="flag"
                                           value="{{ TRUE }}"
                                           @if(isset($city) && $city->flag == TRUE) checked @endif >
                                    <label for="flag">{{ __("Is Visible For User") }}؟</label>
                                </div>
                                @include('components.form.error',['name'=>'flag'])
                            </div>

                            <div class="row">
								<div class="col-sm-12 d-flex justify-content-between">
									<button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
									@include('components.form.activities',['object'=>(isset($city) ? $city : null)])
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
        let CountryIDEditApply = {{ isset($city) ? $city->country_id : 0}};
        let StateIDEditApply = {{ isset($city) ? $city->state_id : 0 }};

        $(document).ready(function () {
            getCountryListEditCity()
            getStateListEditCity()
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

    </script>

@endpush
