@extends(panelBladeType(), ["page_title"=> __('File Manage')])

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('File Manager') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <iframe src="{{ url('laravel-filemanager') }}" style="border: 1px solid #CCCCCC" height="750px" width="100%"></iframe>
            </div>
        </div>
    </div>

@endsection

