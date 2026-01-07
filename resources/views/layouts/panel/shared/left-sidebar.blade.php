<!-- ========== Left Sidebar Start ========== -->
<div class="left-side-menu">

    <div class="h-100" data-simplebar>

        <!-- User box -->
        <div class="user-box text-center">
            <img src="{{ auth()->user() }}" alt="user-img" title="Mat Helme" class="rounded-circle avatar-md">
            <div class="dropdown">
                <a href="javascript: void(0);" class="text-dark dropdown-toggle h5 mt-2 mb-1 d-block" data-bs-toggle="dropdown">{{ auth()->user()->full_name }}</a>
                <div class="dropdown-menu user-pro-dropdown">

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <i class="fe-user me-1"></i>
                        <span>{{__("My Account")}}</span>
                    </a>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <i class="fe-settings me-1"></i>
                        <span>{{__("Settings")}}</span>
                    </a>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <i class="fe-lock me-1"></i>
                        <span>{{ __("Lock Screen") }}</span>
                    </a>

                    <!-- item-->
                    <a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();" class="dropdown-item notify-item">
                        <i class="fe-log-out me-1"></i>
                        <span>{{ __("Logout") }}</span>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </a>

                </div>
            </div>
            <p class="text-muted"</p>
        </div>

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <ul id="side-menu">

                <li>
                    <a href="{{ url('dashboard') }}">
                        <i class="fe-grid"></i>
                        <span> {{ __("Dashboard") }} </span>
                    </a>
                </li>
                @can('applies.index')
                <li>
                    <a href="{{ url('applies') }}">
                        <i class="fe-file-minus"></i>
                        <span> {{ __("Apply") }} </span>
                    </a>
                </li>
                @endcan
                @can('users.index')
                    <li>
                        <a href="{{ url('users') }}">
                            <i class="fe-users"></i>
                            <span> {{ __("Users") }} </span>
                        </a>
                    </li>
                @endcan
                @can('medias.index')
                    <li>
                        <a href="{{ url('medias') }}">
                            <i class=" mdi mdi-folder-open-outline"></i>
                            <span> {{ __("Document list") }} </span>
                        </a>
                    </li>
                @endcan

                @can('addresses.index')
                    <li>
                        <a href="{{ url('addresses') }}">
                            <i class="fe-map-pin"></i>
                            <span> {{ __("Address") }} </span>
                        </a>
                    </li>
                @endcan

                @can('accounting.index')
                    <li>
                        <a href="{{ url('step/accounting') }}">
                            <i class="fe-layers"></i>
                            <span> {{ __("Accounting Step") }} </span>
                        </a>
                    </li>
                @endcan

                @can('executive.index')
                    <li>
                        <a href="{{ url('step/executive') }}">
                            <i class="fe-layers"></i>
                            <span> {{ __("Executive Step") }} </span>
                        </a>
                    </li>
                @endcan

                @can('installments.index')
                    <li>
                        <a href="{{ url('installments') }}">
                            <i class="fe-dollar-sign"></i>
                            <span> {{ __("Installments") }} </span>
                        </a>
                    </li>
                @endcan

                @can('introductions.index')
                    <li>
                        <a href="{{ url('introductions') }}">
                            <i class="fe-check-circle"></i>
                            <span> {{ __("Introduction") }} </span>
                        </a>
                    </li>
                @endcan

                @can('visas.index')
                    <li>
                        <a href="{{ url('visas') }}">
                            <i class="mdi mdi-credit-card-marker"></i>
                            <span> {{ __("Visas") }} </span>
                        </a>
                    </li>
                @endcan

                @can('motivational.index')
                    <li>
                        <a href="{{ url('motivational') }}">
                            <i class="fe-italic"></i>
                            <span> {{ __("Motivational Phrases") }} </span>
                        </a>
                    </li>
                @endcan

                @can('notes.index')
                    <li>
                        <a href="{{ url('notes') }}">
                            <i class="fe-edit"></i>
                            <span> {{ __("Notes") }} </span>
                        </a>
                    </li>
                @endcan

                @can('services.index')
                    <li>
                        <a href="{{ url('services') }}">
                            <i class="fe-refresh-ccw"></i>
                            <span> {{ __("Services") }} </span>
                        </a>
                    </li>
                @endcan

                @can('events.index')
                    <li>
                        <a href="{{ url('events') }}">
                            <i class="fe-life-buoy"></i>
                            <span> {{ __("Events") }} </span>
                        </a>
                    </li>
                @endcan

                @can('chats.index')
                    <li>
                        <a href="{{ url('chats') }}">
                            <i class="fe-message-square"></i>
                            <span> {{ __("Chat") }} </span>
                        </a>
                    </li>
                @endcan

                @can('reservations.index')
                    <li>
                        <a href="{{ url('reservations') }}">
                            <i class="fe-message-square"></i>
                            <span> {{ __("Reservations") }} </span>
                        </a>
                    </li>
                @endcan



                @can('roles.index')
                    <li>
                        <a href="{{ route('roles.index') }}">
                            <i class="fe-pocket"></i>
                            <span>{{ __("Role") }}</span>
                        </a>
                    </li>
                @endcan

                @can('countries.index')
                    <li>
                        <a href="{{ route('countries.index') }}">
                            <i class="fe-map"></i>
                            <span> {{ __("Country") }} </span>
                        </a>
                    </li>
                @endcan

                @can('states.index')
                    <li>
                        <a href="{{ route('states.index') }}">
                            <i class="fe-map"></i>
                            <span> {{ __("State") }} </span>
                        </a>
                    </li>
                @endcan

                @can('bells.index')
                    <li>
                        <a href="{{ route('bells.index') }}">
                            <i class="fe-bell"></i>
                            <span> {{ __("Bells") }} </span>
                        </a>
                    </li>
                @endcan
                @can('documents.index')
                    <li>
                        <a href="{{ route('documents.index') }}">
                            <i class="fe-bell"></i>
                            <span> {{ __("Documents") }} </span>
                        </a>
                    </li>
                @endcan
                @can('categories.index')
                    <li>
                        <a href="{{ route('categories.index') }}">
                            <i class="fe-bell"></i>
                            <span> {{ __("Categories") }} </span>
                        </a>
                    </li>
                @endcan
            </ul>
        </div>

        <div class="clearfix"></div>
    </div>
</div>
