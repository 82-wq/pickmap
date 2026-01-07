<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.panel.shared/title-meta', ['title' => $page_title])
    @include('layouts.panel.shared/head-css', ["mode" => $mode ?? '', "demo" => $demo ?? ''])
</head>

<body class="loading authentication-bg authentication-bg-pattern">

<div class="account-pages mt-5 mb-5">
    <div class="container">
        <div class="row justify-content-center">
            @yield('content')
        </div>
    </div>
</div>



<footer class="footer footer-alt">
    2015 - <script>document.write(new Date().getFullYear()) </script> &copy; UBold theme by
    <a href="" class="text-white-50">Univly</a>
</footer>

@include('layouts.panel.shared.footer-script')

</body>
</html>