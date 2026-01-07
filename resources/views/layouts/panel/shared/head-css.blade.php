@stack('css')

<!-- icons -->
<link href="{{asset('assets/panel/css/icons.min.css')}}" rel="stylesheet" type="text/css"/>
<!-- third party css -->
<link href="{{asset('assets/panel/libs/datatables/datatables.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{asset('assets/panel/libs/bootstrap-datepicker/bootstrap-datepicker.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{asset('assets/panel/libs/dropify/dropify.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{asset('assets/panel/libs/multiselect/multiselect.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{asset('assets/panel/libs/jquery-toast-plugin/jquery-toast-plugin.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{ asset('assets/panel/libs/jquery-confirm/jquery-confirm.min.css') }}" rel="stylesheet"  type="text/css">
<link rel="stylesheet" href="{{ asset('assets/panel/libs/toastr/toastr.min.css') }}">
<!-- third party css end -->
<link rel="stylesheet" href="{{ asset('assets/panel/libs/select2/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/panel/libs/bootstrap-table/bootstrap-table.min.css') }}">

<link rel="stylesheet" href="{{ asset('assets/panel/libs/animate.css/animate.min.css') }}">

{{--froala_editor start --}}
<link rel="stylesheet" href="{{ asset('assets/panel/libs/froala-editor/css/froala_editor.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/panel/libs/froala-editor/css/froala_style.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/panel/libs/froala-editor/css/plugins/code_view.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/panel/libs/froala-editor/css/plugins/image_manager.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/panel/libs/froala-editor/css/plugins/image.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/panel/libs/froala-editor/css/plugins/table.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/panel/libs/froala-editor/css/plugins/video.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/panel/libs/froala-editor/css/codemirror.min.css') }}">
{{--froala_editor end --}}


{{--<link rel="stylesheet" href="{{ asset('assets/panel/libs/persian_calender/jspc-gray.css') }}">--}}
<link rel="stylesheet" href="{{ asset('assets/panel/fonts/moonicon/style.css') }}">
@if(isset($mode) && $mode == 'rtl')

    <!-- App css -->
    @if(isset($demo) && $demo == 'creative')

        <link href="{{asset('assets/panel/css/creative/bootstrap-rtl.min.css')}}" rel="stylesheet" type="text/css" id="bs-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/creative/app-rtl.min.css')}} " rel="stylesheet" type="text/css" id="app-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/creative/bootstrap-dark-rtl.min.css')}} " rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled/>
        <link href="{{asset('assets/panel/css/creative/app-dark-rtl.min.css')}} " rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled/>

    @elseif(isset($demo) && $demo == 'modern')

        <link href="{{asset('assets/panel/css/modern/bootstrap-rtl.min.css')}}" rel="stylesheet" type="text/css" id="bs-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/modern/app-rtl.min.css')}} " rel="stylesheet" type="text/css" id="app-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/modern/bootstrap-dark-rtl.min.css')}} " rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled/>
        <link href="{{asset('assets/panel/css/modern/app-dark-rtl.min.css')}} " rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled/>

    @elseif(isset($demo) && $demo == 'material')

        <link href="{{asset('assets/panel/css/material/bootstrap-rtl.min.css')}}" rel="stylesheet" type="text/css" id="bs-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/material/app-rtl.min.css')}} " rel="stylesheet" type="text/css" id="app-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/material/bootstrap-dark-rtl.min.css')}} " rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled/>
        <link href="{{asset('assets/panel/css/material/app-dark-rtl.min.css')}} " rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled/>

    @elseif(isset($demo) && $demo == 'purple')
        <link href="{{asset('assets/panel/css/purple/bootstrap-rtl.min.css')}}" rel="stylesheet" type="text/css" id="bs-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/purple/app-rtl.min.css')}} " rel="stylesheet" type="text/css" id="app-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/purple/bootstrap-dark-rtl.min.css')}} " rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled/>
        <link href="{{asset('assets/panel/css/purple/app-dark-rtl.min.css')}} " rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled/>

    @else
        <link href="{{asset('assets/panel/css/default/bootstrap-rtl.min.css')}}" rel="stylesheet" type="text/css" id="bs-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/default/app-rtl.min.css')}} " rel="stylesheet" type="text/css" id="app-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/default/bootstrap-dark-rtl.min.css')}} " rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled/>
        <link href="{{asset('assets/panel/css/default/app-dark-rtl.min.css')}} " rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled/>
    @endif
@else
    <!-- App css -->
    @if(isset($demo) && $demo == 'creative')
        <link href="{{asset('assets/panel/css/creative/bootstrap.min.css')}}" rel="stylesheet" type="text/css" id="bs-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/creative/app.min.css')}} " rel="stylesheet" type="text/css" id="app-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/creative/bootstrap-dark.min.css')}} " rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled/>
        <link href="{{asset('assets/panel/css/creative/app-dark.min.css')}} " rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled/>
    @elseif(isset($demo) && $demo == 'modern')
        <link href="{{asset('assets/panel/css/modern/bootstrap.min.css')}}" rel="stylesheet" type="text/css" id="bs-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/modern/app.min.css')}} " rel="stylesheet" type="text/css" id="app-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/modern/bootstrap-dark.min.css')}} " rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled/>
        <link href="{{asset('assets/panel/css/modern/app-dark.min.css')}} " rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled/>
    @elseif(isset($demo) && $demo == 'material')
        <link href="{{asset('assets/panel/css/material/bootstrap.min.css')}}" rel="stylesheet" type="text/css" id="bs-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/material/app.min.css')}} " rel="stylesheet" type="text/css" id="app-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/material/bootstrap-dark.min.css')}} " rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled/>
        <link href="{{asset('assets/panel/css/material/app-dark.min.css')}} " rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled/>

    @elseif(isset($demo) && $demo == 'purple')
        <link href="{{asset('assets/panel/css/purple/bootstrap.min.css')}}" rel="stylesheet" type="text/css" id="bs-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/purple/app.min.css')}} " rel="stylesheet" type="text/css" id="app-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/purple/bootstrap-dark.min.css')}} " rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled/>
        <link href="{{asset('assets/panel/css/purple/app-dark.min.css')}} " rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled/>
    @else

        <link href="{{asset('assets/panel/css/default/bootstrap.min.css')}}" rel="stylesheet" type="text/css" id="bs-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/default/app.min.css')}} " rel="stylesheet" type="text/css" id="app-default-stylesheet"/>
        <link href="{{asset('assets/panel/css/default/bootstrap-dark.min.css')}} " rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled/>
        <link href="{{asset('assets/panel/css/default/app-dark.min.css')}} " rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled/>
    @endif
@endif

{{--@vite(['resources/css/app.css'])--}}
<!-- my style -->
<link href="{{asset('assets/panel/css/other.css')}}" rel="stylesheet" type="text/css"/>
