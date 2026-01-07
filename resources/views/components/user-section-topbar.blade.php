<li class="align-items-center d-none d-lg-flex">
    <div class="dropdown">
        <a class="dropdown-toggle border rounded-pill px-0 background-item-topbar border-color-item-topbar-border py-1 "
           data-bs-toggle="dropdown"
           href="#"
           role="button"
           aria-haspopup="false"
           aria-expanded="false">
            <img src="{{ auth()->user()}}"
                 alt="user-image"
                 class="rounded-circle p-2px" style="width: 32px;height: 32px">
            <span class="pro-user-name me-1 text-white">
                <i class="mdi mdi-chevron-down"></i>
            </span>
        </a>
        <div class="dropdown-menu dropdown-menu-end profile-dropdown ">
            <!-- item-->
            <a href="javascript:void(0);"
               data-bs-target="#profileEditModal"
               data-bs-toggle="modal"
               class="dropdown-item notify-item">
                <i class="fe-user"></i>
                <span>{{ __('My Account') }}</span>
            </a>
            <div class="dropdown-divider"></div>
            <a href="{{ url('/dashboard/1') }}?lang=en"
               class="dropdown-item">
                <img src="{{asset('assets/panel/images/flags/us.jpg')}}"
                     alt="user-image"
                     class="me-1"
                     height="12">
                <span class="align-middle">English</span>
            </a>
            <a href="{{ url('/dashboard/1') }}?lang=fa"
               class="dropdown-item">
                <img src="{{asset('assets/panel/images/flags/iran.png')}}"
                     alt="user-image"
                     class="me-1"
                     height="12">
                <span class="align-middle">Persian</span>
            </a>
            <div class="dropdown-divider"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="javascript:void(0);"
                   class="dropdown-item notify-item"
                   onclick="event.preventDefault();this.closest('form').submit();">
                    <i class="fe-log-out"></i>
                    <span>{{ __('Logout') }}</span>
                </a>
            </form>

        </div>
    </div>

</li>

@push('js')
    @include('components.quick.profileEdit')
@endpush
