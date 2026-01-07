@extends(panelBladeType(), ["page_title"=> __('User export')])


@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('User Export') ,
        ])@endcomponent

        <div class="row  "
             id="UserIndexParent">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{url('/users-export-download')}}" method="get" enctype="multipart/form-data">
                            @csrf
                            @method('post')
                            <div class="row">
                                <div class="col-md-3">
                                    @component('components.form.input',[
                                        'label' => 'From date',
                                        'name' => 'from_date',
                                        'required' => true,
                                        'class' => 'datepicker ',
                                        'attributes' => ' data-provide=datepicker ',
                                             'value' => \Illuminate\Support\Carbon::now()->format('Y/m/d')

                                    ])@endcomponent
                                </div>
                                <div class="col-md-3">
                                    @component('components.form.input',[
                                        'label' => 'To date',
                                        'name' => 'to_date',
                                        'required' => true,
                                        'class' => 'datepicker ',
                                        'attributes' => ' data-provide=datepicker ',
                                             'value' => \Illuminate\Support\Carbon::now()->format('Y/m/d')
                                    ])@endcomponent
                                </div>
{{--                                <div class="col-md-2">--}}
{{--                                    @component('components.form.select',[--}}
{{--                                            'items' => ['application' => 'از طریق اپلیکیشن','panel' => 'ایجاد به وسیله اپراتور'],--}}
{{--                                            'name' => 'register_from',--}}
{{--                                            'label' => 'ثبت نام از',--}}
{{--                                            'pleasechoose' => true,--}}
{{--                                            'required' => true,--}}
{{--                                    ])@endcomponent--}}
{{--                                </div>--}}
                                {{--                                <div class="col-md-6">--}}
                                {{--                                    @component('components.form.select',[--}}
                                {{--                                            'items' => ['first_name','last_name','email','country_code','mobile'],--}}
                                {{--                                            'name' => 'columns',--}}
                                {{--                                            'multiple' => true,--}}
                                {{--                                            'label' => 'Columns',--}}
                                {{--                                    ])@endcomponent--}}
                                {{--                                </div>--}}
                            </div>
                            <div class="row">
                                <div class="col-sm-12 d-flex justify-content-between">
                                    <button type="submit" class="btn btn-success">{{ __("Download") }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
