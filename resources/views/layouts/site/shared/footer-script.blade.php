@if(session()->has('flash_message'))
    <div id="toast-container" class="toast-bottom-right">
        <div class="toast toast-{{ session('flash_message.type') }}" aria-live="polite" style="position: fixed;bottom: 10px;right: 18px;z-index: 10000" id="success-alert">
            <button type="button" class="toast-close-button" role="button">×</button>
            <div class="toast-message">{{ session('flash_message.message') }} </div>
            {{ session()->forget('flash_message') }}
        </div>
    </div>

@endif
<!-- JQuery js-->
<script src="{{ asset('site/js/jquery-3.2.1.min.js')}}"></script>

<!-- Bootstrap js -->
<script src="{{ asset('site/plugins/bootstrap-4.3.1/js/popper.min.js')}}"></script>
<script src="{{ asset('site/plugins/bootstrap-4.3.1/js/bootstrap.bundle.min.js')}}"></script>

<!--JQuery Sparkline js-->
<script src="{{ asset('site/js/jquery.sparkline.min.js')}}"></script>

<!-- Circle Progress js-->
<script src="{{ asset('site/js/circle-progress.min.js')}}"></script>

<!-- Star Rating js-->
<script src="{{ asset('site/plugins/rating/jquery.rating-stars.js')}}"></script>

<!--Counters js-->
<script src="{{ asset('site/plugins/counters/counterup.min.js')}}"></script>
<script src="{{ asset('site/plugins/counters/waypoints.min.js')}}"></script>
<script src="{{ asset('site/plugins/counters/numeric-counter.js')}}"></script>

<!--Owl Carousel js -->
<script src="{{ asset('site/plugins/owl-carousel/owl.carousel.js') }}"></script>

<!--Horizontal Menu js-->
<script src="{{ asset('site/plugins/horizontal-menu/horizontal-menu.js') }}"></script>

<!--JQuery TouchSwipe js-->
<script src="{{ asset('site/js/jquery.touchSwipe.min.js') }}"></script>

<!--Select2 js -->
<script src="{{ asset('site/plugins/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('site/js/select2.js') }}"></script>


<script src="{{ asset('site/plugins/jquery-uislider/jquery-ui.js') }}"></script>
<script src="{{ asset('site/js/uislider.js') }}"></script>

<!-- Custom scroll bar js-->
<script src="{{ asset('site/plugins/scroll-bar/jquery.mCustomScrollbar.js') }}"></script>

<!-- Image-tooltip js -->
<script src="{{ asset('site/plugins/image-tooltip/image-tooltip.js') }}"></script>

<!--Auto Complete js -->
<script src="{{ asset('site/plugins/autocomplete/jquery.autocomplete.js') }}"></script>
<script src="{{ asset('site/plugins/autocomplete/autocomplete.js') }}"></script>

<!-- Sticky js-->
<script src="{{ asset('site/js/sticky.js') }}"></script>

<!-- Swipe js-->
<script src="{{ asset('site/js/swipe.js') }}"></script>

<!-- Scripts js-->
<script src="{{ asset('site/js/owl-carousel.js') }}"></script>

<!-- Custom js-->
<script src="{{ asset('site/js/custom.js') }}"></script>
<script src="{{ asset('assets/js/webapi.js') }}"></script>
<script src="{{ asset('vendor/mustache/mustache.min.js') }}"></script>
<script src="{{ asset('vendor/sticky-sidebar/sticky-sidebar.min.js') }}"></script>
<script>
    var sidebar = new StickySidebar('#sidebar-content', {
        containerSelector: '#main-content',
        innerWrapperSelector: '.sidebar__inner',
        topSpacing: 20,
        bottomSpacing: 5
    });
</script>
@yield('js')