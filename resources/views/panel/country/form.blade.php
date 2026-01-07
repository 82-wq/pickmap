@extends(panelBladeType(), ["page_title"=> (isset($country) ? __("Edit Country") : __("Create New Country"))])

@section('content')

    <div class="container-fluid">

        @component('components.html.breadcrumb',[
    		'active'=> isset($country) ? __("Edit Country") : __("Create New Country") ,
    		'items' => [
    			['title'=>__('Country'),'url'=>route('countries.index')]
    		],
    	])@endcomponent

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ isset($country) ? route('countries.update', ['country'=>$country]) : route('countries.store') }}"
                              method="post"
                              id="quickForm"
                              enctype="multipart/form-data">
                            @csrf
                            @if(isset($country))
                                @method('PATCH')
                                <input type="hidden" name="id" id="id" value="{{ $country->id }}">
                            @else
                                @method('POST')
                            @endif
                            <input type="hidden" name="redirectBack" value="{{ url()->previous() }}">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        @component('components.form.input',[
                                            'object' => isset($country) ? $country : NULL,
                                            'name' => 'name',
                                            'label' => 'Name',
                                            'required'=>'required',
                                           'class' => 'text-left ltr'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'iso3',
                                           'label' => 'iso3',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'numeric_code',
                                           'label' => 'numeric_code',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'iso2',
                                           'label' => 'iso2',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'phonecode',
                                           'label' => 'phonecode',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'capital',
                                           'label' => 'capital',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>

                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'currency',
                                           'label' => 'Currency',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'currency_name',
                                           'label' => 'currency_name',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'currency_symbol',
                                           'label' => 'currency_symbol',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'tld',
                                           'label' => 'tld',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'native',
                                           'label' => 'native',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'region',
                                           'label' => 'region',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'subregion',
                                           'label' => 'subregion',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'timezones',
                                           'label' => 'timezones',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'translations',
                                           'label' => 'translations',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'latitude',
                                           'label' => 'latitude',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'longitude',
                                           'label' => 'longitude',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'emoji',
                                           'label' => 'emoji',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($country) ? $country : NULL,
                                           'name' => 'emojiU',
                                           'label' => 'emojiU',
                                       ])@endcomponent
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="checkbox checkbox-primary">
                                        <input id="flag"
                                               type="checkbox"
                                               name="flag"
                                               value="{{ TRUE }}"
                                               @if(isset($country) && $country->flag == TRUE) checked @endif >
                                        <label for="flag">{{ __("Is Visible For User") }}؟</label>
                                    </div>
                                    @include('components.form.error',['name'=>'flag'])
                                </div>

                                <div class="row">
                                    <div class="col-sm-12 d-flex justify-content-between">
                                        <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                                        @include('components.form.activities',['object'=>(isset($country) ? $country : null)])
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

