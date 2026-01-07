@extends(panelBladeType(), ["page_title"=> (isset($state) ? __("Edit State") : __("Create New State"))])

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
    		'active'=> (isset($state) ? __("Edit State") : __("Create New State")) ,
    		'items' => [
    			['title'=>__('State'),'url'=>route('states.index')]
    		],
    	])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body" id="edit-state-form-section">
                        <form action="{{ isset($state) ? route('states.update', $state) : route('states.store') }}" method="post"
                              id="quickForm"
                              enctype="multipart/form-data">
                            @csrf
                            @if(isset($state))
                                @method('patch')
                                <input type="hidden" name="id" id="id" value="{{ $state->id}}">
                            @else
                                @method('post')
                            @endif
                            <input type="hidden" name="redirectBack" value="{{ url()->previous() }}">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-3">
                                        @component('components.form.select',[
                                          'label' => 'Choose country',
                                          'name' => 'country_id',
                                          'class' => 'country_id',
                                          'required' => 'required'
                                      ])@endcomponent
                                    </div>

                                    <div class="col-sm-3">
                                        @component('components.form.input',[
                                            'object' => isset($state) ? $state : NULL,
                                            'name'=> 'name',
                                            'label'=>'State name',
                                            'autocomplete'=>'off',
                                           'class' => 'text-left ltr',
                                            'required'=>'required'])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                            'object' => isset($state) ? $state : NULL,
                                            'name' => 'country_code',
                                            'label' => 'country_code',
                                           'class' => 'text-left ltr'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                            'object' => isset($state) ? $state : NULL,
                                            'name' => 'fips_code',
                                            'label' => 'fips_code',
                                           'class' => 'text-left ltr'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                            'object' => isset($state) ? $state : NULL,
                                            'name' => 'iso2',
                                            'label' => 'iso2',
                                           'class' => 'text-left ltr'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                            'object' => isset($state) ? $state : NULL,
                                            'name' => 'type',
                                            'label' => 'type',
                                           'class' => 'text-left ltr'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                            'object' => isset($state) ? $state : NULL,
                                            'name' => 'latitude',
                                            'label' => 'latitude',
                                           'class' => 'text-left ltr'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                            'object' => isset($state) ? $state : NULL,
                                            'name' => 'longitude',
                                            'label' => 'longitude',
                                           'class' => 'text-left ltr'
                                        ])@endcomponent
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="checkbox checkbox-primary">
                                        <input id="flag"
                                               type="checkbox"
                                               name="flag"
                                               value="{{ TRUE }}"
                                               @if(isset($state) && $state->flag == TRUE) checked @endif >
                                        <label for="flag">{{ __("Is Visible For User") }}؟</label>
                                    </div>
                                    @include('components.form.error',['name'=>'flag'])
                                </div>


                                <div class="row">
                                    <div class="col-sm-12 d-flex justify-content-between">
                                        <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                                        @include('components.form.activities',['object'=>(isset($state) ? $state : null)])
                                    </div>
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
        const parentStateFormSection = $("#edit-state-form-section");
        let CountryIDEditApply = {{ isset($state) ? $state->country_id : 0}};
        {{--let StateIDEditApply = {{ $apply->state_id ? $apply->state_id : 0 }};--}}
        {{--let CityIDEditApply = {{ $apply->city_id ? $apply->city_id : 0}};--}}

        $(document).ready(function () {
            getCountryListEditApply()
        })
        function getCountryListEditApply() {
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
                    parentStateFormSection.find(".country_id").html(row).select2();
                },

            });
        }

    </script>

@endpush
