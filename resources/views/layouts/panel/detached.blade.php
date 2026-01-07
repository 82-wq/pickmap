<!DOCTYPE html>
<html >

<head>
   
</head>

<body class="loading"
      data-layout-mode="detached">

    <!-- Begin page -->
    <div id="wrapper">

        @include('layouts.panel.shared/topbar')

        @include('layouts.panel.shared/left-sidebar')

        <div class="content-page">
            <div class="content">
                @yield('content')
            </div>
            @include('layouts.panel.shared/footer')
        </div>

    </div>



    @include('layouts.panel.shared/right-sidebar')

    @include('layouts.panel.shared/footer-script')
</body>

</html>