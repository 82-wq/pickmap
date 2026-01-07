@extends(panelBladeType(), ["page_title"=> (isset($institute) ? __("Name of university/school") : __("Name of university/school"))])

@section('content')

    <div class="container-fluid">

		@component('components.html.breadcrumb',[
    		'active'=> __("Name of university/school") ,
    		'items' => [
    			['title'=>__('Institute'),'url'=>route('institutes.index')]
    		],
    	])@endcomponent

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body " id="edit-city-form-section">
                        <form action="{{ isset($institute) ? route('institutes.update', $institute) : route('institutes.store') }}" method="post" id="quickForm" enctype="multipart/form-data">
                            @csrf
                            @if(isset($institute))
                                @method('patch')
                                <input type="hidden" name="id" id="id" value="{{ $institute->id }}">
                            @endif
							<div class="row filter-select-row">
                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'name',
                                         'label' => 'Name',
                                         'required' => 'required'
                                    ])@endcomponent
                                </div>

								<div class="col-sm-3">
									@component('components.form.select',[
                                        'label' => 'Choose country',
                                        'name' => 'country_id',
                                        'class' => 'country_id',
                                        'required' => 'required',
                                         'onchange' => 'getStateListEditCity(this);'
                                    ])@endcomponent
								</div>
								<div class="col-sm-3">
									@component('components.form.select',[
                                        'label' => 'Choose state',
                                        'name' => 'state_id',
                                        'class' => 'state_id',
                                        'required' => 'required',
                                          'onchange' => 'getCityList(this);',
                                    ])@endcomponent
								</div>
                                <div class="col-sm-3">
                                    @component('components.form.select',[
                                        'object' => isset($institute) ? $institute : NULL,
                                        'label' => 'Choose city',
                                        'name' => 'city_id',
                                        'class' => 'city_id',
                                        'required' => 'required'
                                    ])@endcomponent
                                </div>

								<div class="col-sm-3">
									@component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'contact_person_firstname',
                                         'label' => 'contact person firstname',
                                    ])@endcomponent
								</div>

                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'contact_person_lastname',
                                         'label' => 'contact person lastname',
                                    ])@endcomponent
                                </div>


                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'contact_person_email',
                                         'label' => 'contact person email',
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'contact_person_phone',
                                         'label' => 'contact person phone',
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.select',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'type',
                                         'items' => ['university' => 'university','college' => 'college','school' => 'school','institute' => 'institute'],
                                         'label' => 'Type',
                                         'required' => 'required'
                                    ])@endcomponent
                                </div>


                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'code',
                                         'label' => 'Code',
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'site_address',
                                         'label' => 'site address',
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'world_rank',
                                         'label' => 'world rank',
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'country_rank',
                                         'label' => 'country rank',
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'iran_rank',
                                         'label' => 'iran rank',
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'rank_link',
                                         'label' => 'rank link',
                                    ])@endcomponent
                                </div>


                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'campuses',
                                         'label' => 'Campus name',
                                    ])@endcomponent
                                </div>


                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'bachelor_average_tuition_description',
                                         'label' => 'bachelor average tuition description',
                                    ])@endcomponent
                                </div>


                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'master_average_tuition',
                                         'label' => 'master average tuition',
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'number_of_int_students',
                                         'label' => 'number of int students',
                                    ])@endcomponent
                                </div>


                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'founded',
                                         'label' => 'founded',
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'number_of_students',
                                         'label' => 'number of students',
                                    ])@endcomponent
                                </div>

                                <div class="col-md-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                        'name' => 'latitude',
                                        'label' => 'latitude',
                                        'attributes' => 'dir=ltr ',
                                    ])@endcomponent
                                </div>

                                <div class="col-md-3">
                                    @component('components.form.input',[
                                        'object' => isset($institute) ? $institute : NULL,
                                        'name' => 'longitude',
                                        'label' => 'longitude',
                                        'attributes' => 'dir=ltr ',
                                    ])@endcomponent
                                </div>


                                <div class="col-sm-6">
                                    @component('components.form.textarea',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'description',
                                         'label' => 'Description',
                                         'class' => 'text-editor',
                                         'attributes'=>'rows=8 '
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-6">
                                    @component('components.form.textarea',[
                                        'object' => isset($institute) ? $institute : NULL,
                                         'name' => 'facility',
                                         'label' => 'facility',
                                         'class' => 'text-editor',
                                         'attributes'=>'rows=8 '
                                    ])@endcomponent
                                </div>


							</div>

                            <div class="row">
								<div class="col-sm-12 d-flex justify-content-between">
									<button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
									@include('components.form.activities',['object'=>(isset($institute) ? $institute : null)])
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
        let CountryIDEditApply = {{ isset($institute) ? $institute->country_id : 0}};
        let StateIDEditApply = {{ isset($institute) ? $institute->state_id : 0 }};
        let CityIDEdit = {{ isset($institute) ? $institute->city_id : 0 }};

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
            console.log(1)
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
