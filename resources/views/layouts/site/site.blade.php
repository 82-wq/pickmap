<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description"
          content=" با استفاده از این اپلیکیشن، تمام نیازهای کاربران جهت دریافت ویزا به صورت یکپارچه در یک مکان نگه داری میشود و کاربر در جریان تمام امور انجام شده در مورد پرونده خود قرار میگیرد.">
    <meta name="keywords" content="">
    <title>@yield('title')</title>
    <link href="{{ asset('assets/site/assets/css/page.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('assets/site/assets/libs/ionic/css/ionicons.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/site/assets/libs/owl/owl.carousel.min.css') }}"/>
    <link rel="icon" type="image/png" sizes="192x192"
          href="{{ asset('/assets/images/icon/android-icon-192x192.png') }}"/>
    @stack('head')
</head>

<body dir="rtl" class="iran-sans">
    @include('layouts.site.shared.topMenu')
    <div class="container-fluid">
        @yield('content')
    </div>
    @include('layouts.site.shared.footer')
</body>
<script src="https://code.jquery.com/jquery-3.7.1.slim.js"
        integrity="sha256-UgvvN8vBkgO0luPSUl2s8TIlOSYRoGFAX4jlCIm9Adc="
        crossorigin="anonymous"></script>
<script src="{{ asset('assets/site/assets/libs/bootstrap/v4/js/bootstrap.bundle.js') }}"></script>
<script src="{{ asset('assets/site/assets/libs/aos/aos.js') }}"></script>
<script src="{{ asset('assets/site/assets/libs/owl/owl.carousel.min.js') }}"></script>
<script>
    AOS.init();
    window.onscroll = function () {
        myFunction()
    };
    var header = document.getElementById("myHeader");
    var sticky = header.offsetTop;

    function myFunction() {
        if (window.pageYOffset > sticky) {
            header.classList.add("sticky");
        } else {
            header.classList.remove("sticky");
        }
    }

    function scroll_to(id) {
        $('html, body').animate({scrollTop: $("#" + id).offset().top}, 1000);
    }

    // lightGallery(document.getElementById('animated-thumbnails-gallery'));
    $(document).ready(function () {
        $('#pickmap_welcome_video').bind('contextmenu', function () {
            return false;
        });
    });

    $(".owl-carousel").owlCarousel({
        loop: !0,
        items: 4,
        margin: 15,
        stagePadding: 30,
        smartSpeed: 2000,
        autoplay: 0,
        speed: 200,
        autoplayTimeout: 1e3,
        autoplayHoverPause: 2500,
        nav: 0,
        responsive: {
            0: {items: 1},
            600: {items: 2},
            1e3: {items: 3}
        }
    });

    function openNav() {
        document.getElementById("mySidenav").style.width = "250px";
    }

    function closeNav() {
        document.getElementById("mySidenav").style.width = "0";
    }

</script>
@stack('js')
</html>
