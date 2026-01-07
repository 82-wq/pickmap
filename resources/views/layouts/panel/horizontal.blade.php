<!DOCTYPE html>
<html lang="{{ auth()->user()->lang }}"  dir="{{ auth()->user()->lang == 'fa' ? 'rtl' : 'ltr' }}">

<head>
    @include('layouts.panel.shared/title-meta', ['title' => $page_title])
    @include('layouts.panel.shared/head-css', ["mode" => $mode ?? auth()->user()->lang == 'fa' ? 'rtl' : 'ltr', "demo" => $demo ?? ''])
</head>


<body class="loading" data-layout-mode="horizontal"  data-layout='{{ auth()->user()->theme_details }}'  @yield('body-extra')>

    <!-- Begin page -->
    <div id="wrapper">

        @include('layouts.panel.shared/topbar')

        @include('layouts.panel.shared/horizontal')

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content my-2">
                @yield('content')

            </div>
            <!-- content -->

            @include('layouts.panel.shared/footer')

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->


    </div>
    <!-- END wrapper -->

    @include('components.search-right-modal')

{{--    @include('layouts.panel.shared/right-sidebar')--}}

    @include('layouts.panel.shared/footer-script')

</body>

</html>
