@extends(panelBladeType(), ["page_title"=> (isset($discountCode) ? __("Edit discount code") : __("Create New discount code"))])

@section('content')

    <div class="container-fluid">

        @component('components.html.breadcrumb',[
    		'active'=> isset($discountCode) ? __("Edit discount code") : __("Create New discount code") ,
    		'items' => [
    			['title'=>__('Discount Codes'),'url'=>route('discount-codes.index')]
    		],
    	])@endcomponent

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ isset($discountCode) ? url('discount-codes/'.$discountCode->id) : route('discount-codes.store') }}"
                              method="post"
                              id="quickForm"
                              enctype="multipart/form-data">
                            @csrf
                            @if(isset($discountCode))
                                @method('PATCH')
                                <input type="hidden" name="id" id="id" value="{{ $discountCode->id }}">
                            @else
                                @method('POST')
                            @endif
                            <input type="hidden" name="redirectBack" value="{{ url()->previous() }}">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        @component('components.form.input',[
                                            'object' => isset($discountCode) ? $discountCode : NULL,
                                            'name' => 'code',
                                            'label' => 'Discount Code',
                                            'required'=>'required',
                                           'class' => 'text-left ltr'
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-2">
                                        @component('components.form.input',[
                                           'object' => isset($discountCode) ? $discountCode : NULL,
                                           'name' => 'price',
                                           'label' => 'Price',
                                           'class' => 'text-left ltr'
                                       ])@endcomponent
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-sm-12 d-flex justify-content-between">
                                        <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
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

