@extends(panelBladeType(), ["page_title"=> __('Visa')])

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
             'active'=> __("Visa information"),
             'items' => [
                 ['title'=>__('Visa'),'url' => route('visas.index')]
             ],
        ])@endcomponent
        <div class="row">
            <div class="col-lg-3 col-xl-3">
                @include('panel.visa.part.sidebar')
            </div>
            <div class="col-lg-9 col-xl-9">
                @include('panel.'.request()->get('section','label').'.'.request()->get('file','section'))
            </div>
        </div>
    </div>
@endsection

