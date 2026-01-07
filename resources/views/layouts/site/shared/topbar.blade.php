<div class="header-main ">
    <div class="top-bar bg-secondary">
        <div class="container ">
            <div class="row ">
                <div class="col-xl-8 col-lg-8 col-sm-4 col-7 ">
                    <div class="top-bar-left d-flex">
                        <div class="clearfix">
                            <ul class="socials">
                                <li>
                                    <a class="social-icon text-white" href="#">
                                        <i class="fa fa-facebook" aria-hidden="true"></i>
                                    </a>
                                </li>
                                <li> <a class="social-icon text-white" href="#">
                                        <i class="fa fa-twitter"></i>
                                    </a>
                                </li>
                                <li> <a class="social-icon text-white" href="#">
                                        <i class="fa fa-linkedin"></i></a> </li>
                                <li> <a class="social-icon text-white" href="#"><i class="fa
                                        fa-google-plus"></i></a> </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-sm-8 col-5 ">
                    <div class="top-bar-right ">
                        <ul class="custom ">
                            <li>
                                <a href="{{ route('register') }}" class="text-dark "><i class="fa fa-user mr-1 "></i>
                                    <span>Register</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('login') }}" class="text-dark "><i class="fa fa-sign-in mr-1 "></i>
                                    <span>Login</span>
                                </a>
                            </li>
                            @auth
                                <li class="dropdown">
                                    <a href="#" class="text-dark"
                                       data-toggle="dropdown"
                                       aria-expanded="false">
                                        <i class="fa fa-home mr-1"></i>
                                        <span>
                                                    My Dashboard
                                                    <i class="fa fa-caret-down text-white ml-1"></i>
                                                </span>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow"
                                         x-placement="bottom-end"
                                         style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(-68px, 20px, 0px);">
                                        <a href="{{ route('dashboard.index') }}"
                                           class="dropdown-item">
                                            <i class="dropdown-icon icon icon-user"></i>
                                            dashboard
                                        </a>
                                        <a class="dropdown-item"href="{{ route('logout') }}"
                                           onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                            <i class="dropdown-icon icon icon-power"></i>
                                            Log out
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                    </div>
                                </li>
                            @endauth
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Header -->
<div class="sticky" style="margin-bottom: 0px;">
    <div class="horizontal-header clearfix shadow-lg" style="background: #ffffff !important;">
        <div class="container py-2">
            <a id="horizontal-navtoggle" class="animated-arrow">
                <span></span>
            </a>
            <span class="smllogo">
                        <img src="{{ asset('img/logo-dark.png') }}" alt="img" width="120"></span>
            <span class="smllogo-white">
                        <img src="{{ asset('img/logo-dark.png') }}" alt="img" width="120">
                    </span>
            <a href="tel:245-6325-3256" class="callusbtn color-1"><i class="fa fa-phone" aria-hidden="true"></i></a>
        </div>
    </div>
</div>
<div class="jumps-prevent" style="padding-top: 0px;"></div>
<!-- /Mobile Header -->
<!--Header-->
<header class="header-main bg-white sticky-wrapper horizontal-main " id="sticky-wrapper">
    <div class="header-search header-logosec p-0">
        <div class="container ">
            <div class="row ">
                <div class="col-lg-3 col-md-12 ">
                    <div class="header-search-logo d-none d-lg-block  pt-2">
                        <a class="header-logo" href="{{ url('/') }}">
                            <img src="{{ asset('img/Horizontal.svg') }}"
                                 class="header-brand-img">
                            <img src="{{ asset('img/Horizontal.svg') }}"
                                 class="header-brand-img header-white" alt="logo ">
                        </a>
                    </div>
                </div>
                <div class="col-lg-9 col-md-12 ">
                    <div style=" ">
                        <div class="header-style  clearfix ">
                            <div class="horizontal-mainwrapper container clearfix ">
                                <nav class="horizontalMenu clearfix d-md-flex ">
                                    <div class="horizontal-overlapbg "></div>
                                    <ul class="horizontalMenu-list ">
                                        <li aria-haspopup="true">
                                            <a href="{{ url('/') }}" class="{{ request()->routeIs('welcome') ? 'active font-weight-bold' : '' }} ">
                                                {{ __("Home") }}
                                            </a>
                                        </li>
                                        <li aria-haspopup="true ">
                                            <a href="{{ url('/course-item') }}">Course</a>
                                        </li>
                                        <li aria-haspopup="true ">
                                            <a href="{{ url('/institute-item') }}">Institute </a>
                                        </li>
                                        <li aria-haspopup="true ">
                                            <a href="{{ url('/user-profile') }}">dashboard </a>
                                        </li>
                                        <li aria-haspopup="true " >
                                            <a href="{{ url('/about-us') }}"
                                               class="{{ request()->routeIs('about_us') ? 'active font-weight-bold' : '' }} ">About Us </a></li>
                                        <li aria-haspopup="true "><span class="horizontalMenu-click "><i
                                                        class="horizontalMenu-arrow fa fa-angle-down "></i></span><a
                                                    href="# ">Blog
                                                <span class="fe fe-chevron-down m-0 "></span></a>
                                            <ul class="sub-menu ">
                                                <li aria-haspopup="true "><span class="horizontalMenu-click02 "><i
                                                                class="horizontalMenu-arrow fa fa-angle-down "></i></span><a
                                                            href="# ">Blog
                                                        Grid <i
                                                                class="fa fa-angle-right float-right mt-1 d-none d-lg-block "></i></a>
                                                    <ul class="sub-menu ">
                                                        <li aria-haspopup="true "><a href="blog-grid.html ">Blog
                                                                Grid
                                                                Left</a>
                                                        </li>
                                                        <li aria-haspopup="true "><a href="blog-grid-right.html ">Blog
                                                                Grid
                                                                Right</a>
                                                        </li>
                                                        <li aria-haspopup="true "><a href="blog-grid-center.html ">Blog
                                                                Grid
                                                                Center</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li aria-haspopup="true "><span class="horizontalMenu-click02 "><i
                                                                class="horizontalMenu-arrow fa fa-angle-down "></i></span><a
                                                            href="# ">Blog
                                                        List <i
                                                                class="fa fa-angle-right float-right mt-1 d-none d-lg-block "></i></a>
                                                    <ul class="sub-menu ">
                                                        <li aria-haspopup="true "><a href="blog-list.html ">Blog
                                                                List
                                                                Left</a>
                                                        </li>
                                                        <li aria-haspopup="true "><a href="blog-list-right.html ">Blog
                                                                List
                                                                Right</a>
                                                        </li>
                                                        <li aria-haspopup="true "><a href="blog-list-center.html ">Blog
                                                                List
                                                                Center</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li aria-haspopup="true "><span class="horizontalMenu-click02 "><i
                                                                class="horizontalMenu-arrow fa fa-angle-down "></i></span><a
                                                            href="# ">Blog
                                                        Details <i
                                                                class="fa fa-angle-right float-right mt-1 d-none d-lg-block "></i></a>
                                                    <ul class="sub-menu ">
                                                        <li aria-haspopup="true "><a href="blog-details.html ">Blog
                                                                Details
                                                                Left</a>
                                                        </li>
                                                        <li aria-haspopup="true "><a
                                                                    href="blog-details-right.html ">Blog Details
                                                                Right</a></li>
                                                        <li aria-haspopup="true "><a
                                                                    href="blog-details-center.html ">Blog Details
                                                                Center</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li aria-haspopup="true "><a href="contact.html "> Contact Us</a></li>
                                        <li aria-haspopup="true " class="d-lg-none mt-5 pb-5 mt-lg-0 "><span><a
                                                        class="btn btn-info "
                                                        href="ad-posts.html ">Register Now</a></span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/Header-->


</header>
<!--/Horizontal-main -->