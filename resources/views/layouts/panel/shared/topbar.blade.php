<div class="navbar-custom" style="background-color: #09344D;">
    <div class="container-fluid">
        <ul class="list-unstyled topnav-menu float-end mb-0 d-flex align-items-center gap-2" style="min-height: 70px;">





{{--            <x-change-language-topbar />--}}

            <x-currency-price-header-panel />

            <x-topbar-tools/>

            <x-ticket-header-panel />

            <x-user-notification-header-panel />

            <x-action-plan-topbar-dropdown />

            <x-user-section-topbar />


        </ul>

        <!-- LOGO -->
        <div class="logo-box">
            <a href="{{ url('/') }}"
               target="_blank"
               class="logo logo-dark text-center">
                <span class="logo-sm">
                    <img src="{{asset('assets/images/logo-sm.png')}}"
                         alt=""
                         height="40">
                    <!-- <span class="logo-lg-text-light">UBold</span> -->
                </span>
                <span class="logo-lg">
                    <img src="{{asset('assets/images/logo-dark.png')}}"
                         alt=""
                         height="45">
                    <!-- <span class="logo-lg-text-light">U</span> -->
                </span>
            </a>

            <a href="{{ url('/') }}"
               target="_blank"
               class="logo logo-light text-center">
                <span class="logo-sm">
                    <img src="{{asset('assets/images/logo-sm.png')}}"
                         alt=""
                         height="40">
                </span>
                <span class="logo-lg">
                    <img src="{{asset('assets/images/logo-light.png')}}"
                         alt=""
                         height="45">
                </span>
            </a>
        </div>

        <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
            <li>
                <button class="button-menu-mobile waves-effect waves-light">
                    <i class="fe-menu"></i>
                </button>
            </li>

            <li>
                <!-- Mobile menu toggle (Horizontal Layout)-->
                <a class="navbar-toggle nav-link"
                   data-bs-toggle="collapse"
                   data-bs-target="#topnav-menu-content">
                    <div class="lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </a>
            </li>


            <x-topbar-search/>
        </ul>
    </div>
</div>
