@extends(panelBladeType(), ["page_title"=> __('Forms')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        ["name"=>"Name", "data"=> "label", "className"=> "text-center text-wrap"],
        ["name"=>"English name", "data"=> "en_label", "className"=> "text-center  text-wrap"],
        ["name"=>"Type", "data"=> "type", "className"=> "text-center  max-width-70 text-wrap"],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp
@push('css')
    <style>
        span.select2-container--open{
            z-index: 1000000;
        }
    </style>
@endpush
@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Forms') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',[
                           'name'=>'forms',
                           'modal' => true,
                           'target' => 'formModal'
                       ])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('forms.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.form.formModal')
    @include('panel.error.createErrorModal')
@endsection

@push('js')
    @include('panel.form.validateScript')
@endpush
