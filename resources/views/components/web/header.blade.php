<div class="container py-3">
    <div class="row">
        <div class="col-xl-2 col-lg-2 col-sm-8 col-xs-10">
            <div class="d-block" id="logo">
                <a href="{{ url('/') }}" title="{{ __(env("APP_NAME")) }}" class="text-decoration-none d-inline-block ">
                    <img src="{{ asset('/assets/images/smarter-apply-logo.png') }}"
                         class="w-100 d-"
                         alt="{{ __(env("APP_NAME")) }}">
                </a>
            </div>
        </div>
        <div class="col-xl-9 col-lg-9 col-sm-12 col-xs-2">
            <button class="btn border-0 d-lg-none d-md-block d-sm-block d-xs-block" onclick="navAction('open');"><i class="far fa-list"></i></button>
            <nav class="d-lg-block d-md-none d-sm-none col-xs-hidden">
                <ul class="m-0 p-0 list-unstyled nav-group">
                    <li class="nav-item">
                        <a href="{{ url('/')  }}"
                           class="text-decoration-none d-inline block px-2 float-start font-18 fw-bold color-1 h-color-3 montserrat">
                            {{ __("HOME") }}
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="dropdown-toggle text-decoration-none d-inline block px-2 float-start font-18 fw-bold color-1 h-color-3 montserrat" href="#" id="showChild_1" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ __("Country") }}
                        </a>
                    </li>

                    @guest
                        <li class="nav-item">
                            <a href="{{ route('login') }}"
                               class="text-decoration-none d-inline block px-2 float-start font-18 fw-bold color-1 h-color-3 montserrat ">
                                {{ __("Sign In") }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}"
                               class="text-decoration-none d-inline block px-2 float-start font-18 fw-bold color-1 h-color-3 montserrat ">
                                {{ __("Sign Up") }}
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ url('/dashboard') }}"
                               class="text-decoration-none d-inline block px-2 float-start font-18 fw-bold color-1 h-color-3 montserrat ">
                                {{ __("Dashboard") }}
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>
</div>

