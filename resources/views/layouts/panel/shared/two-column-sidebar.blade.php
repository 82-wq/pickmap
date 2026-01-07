<!-- ========== Left Sidebar Start ========== -->
<div class="left-side-menu">

    <div class="h-100">

        <div class="sidebar-content">
            <div class="sidebar-icon-menu h-100" data-simplebar>
                <!-- LOGO -->
                <a href="{{ url('/') }}" class="logo">
                    <span>
                        <img src="{{asset('assets/images/logo-sm-light.png')}}" alt="" height="28">
                    </span>
                </a>
                <nav class="nav flex-column" id="two-col-sidenav-main">
                    <a class="nav-link" href="#dashboard" title="Dashboard">
                        <i data-feather="home"></i>
                    </a>
                    <a class="nav-link" href="#apps" title="Apps">
                        <i data-feather="grid"></i>
                    </a>
                    <a class="nav-link" href="#pages" title="Pages">
                        <i data-feather="file-text"></i>
                    </a>
                    <a class="nav-link" href="#layouts" title="Layouts">
                        <i data-feather="layout"></i>
                    </a>
                    <a class="nav-link" href="#uielements" title="UI Elements">
                        <i data-feather="briefcase"></i>
                    </a>
                    <a class="nav-link" href="#components" title="Components">
                        <i data-feather="package"></i>
                    </a>
                </nav>
            </div>
            <!--- Sidemenu -->
            <div class="sidebar-main-menu">
                <div id="two-col-menu" class="h-100" data-simplebar>
                    <div class="twocolumn-menu-item d-block" id="dashboard">
                        <div class="title-box">
                            <h5 class="menu-title">Dashboards</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ url('/') }}">Dashboard 1</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Dashboard 2</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Dashboard 3</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Dashboard 4</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="twocolumn-menu-item" id="apps">
                        <h5 class="menu-title">Apps</h5>
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link" href="#">Calendar</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Chat</a>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarEcommerce" data-bs-toggle="collapse" class="nav-link">
                                    <span> Ecommerce </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarEcommerce">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">Dashboard</a>
                                        </li>

                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarCrm" data-bs-toggle="collapse" class="nav-link">
                                    <span> CRM </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarCrm">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">Dashboard</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarEmail" data-bs-toggle="collapse" class="nav-link">
                                    <span> Email </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarEmail">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">Inbox</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Social Feed</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Companies</a>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarProjects" data-bs-toggle="collapse" class="nav-link">
                                    <span> Projects </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarProjects">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">List</a>
                                        </li>
                                        <li>
                                            <a href="#">Detail</a>
                                        </li>
                                        <li>
                                            <a href="#">Create Project</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarTasks" data-bs-toggle="collapse" class="nav-link">
                                    <span> Tasks </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarTasks">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">List</a>
                                        </li>
                                        <li>
                                            <a href="#">Details</a>
                                        </li>
                                        <li>
                                            <a href="#">Kanban Board</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarContacts" data-bs-toggle="collapse" class="nav-link">
                                    <span> Contacts </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarContacts">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">Members List</a>
                                        </li>
                                        <li>
                                            <a href="#">Profile</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarTickets" data-bs-toggle="collapse" class="nav-link">
                                    <span> Tickets </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarTickets">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">List</a>
                                        </li>
                                        <li>
                                            <a href="#">Detail</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">File Manager</a>
                            </li>
                        </ul>
                    </div>

                    <div class="twocolumn-menu-item" id="pages">
                        <div class="title-box">
                            <h5 class="menu-title">Pages</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Starter</a>
                                </li>

                                <li class="nav-item">
                                    <a href="#sidebarAuth" data-bs-toggle="collapse" class="nav-link">
                                        <span> Auth Pages </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="sidebarAuth">
                                        <ul class="nav-second-level">
                                            <li>
                                                <a href="#">Log In</a>
                                            </li>
                                            <li>
                                                <a href="#">Log In 2</a>
                                            </li>

                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <a href="#sidebarErrors" data-bs-toggle="collapse" class="nav-link">
                                        Error Pages <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="sidebarErrors">
                                        <ul class="nav-second-level">
                                            <li>
                                                <a href="#">Error 404</a>
                                            </li>
                                            <li>
                                                <a href="#">Error 404 Two</a>
                                            </li>

                                        </ul>
                                    </div>
                                </li>

                            </ul>
                        </div>
                    </div>

                    <div class="twocolumn-menu-item" id="layouts">
                        <div class="title-box">
                            <h5 class="menu-title">Layouts</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Vertical</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Horizontal</a>
                                </li>

                            </ul>
                        </div>
                    </div>

                    <div class="twocolumn-menu-item" id="uielements">
                        <div class="title-box">
                            <h5 class="menu-title">UI Elements</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Buttons</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Cards</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Avatars</a>
                                </li>

                            </ul>
                        </div>
                    </div>

                    <div class="twocolumn-menu-item" id="components">
                        <div class="title-box">
                            <h5 class="menu-title">Components</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a href="#sidebarExtendedui" data-bs-toggle="collapse" class="nav-link">
                                        <span class="badge bg-info float-end">Hot</span>
                                        <span> Extended UI </span>
                                    </a>
                                    <div class="collapse" id="sidebarExtendedui">
                                        <ul class="nav-second-level">
                                            <li>
                                                <a href="#">Nestable List</a>
                                            </li>
                                            <li>
                                                <a href="#">Range Slider</a>
                                            </li>
                                            <li>
                                                <a href="#">Dragula</a>
                                            </li>

                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <a href="#sidebarIcons" data-bs-toggle="collapse" class="nav-link">
                                        <span> Icons </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="sidebarIcons">
                                        <ul class="nav-second-level">
                                            <li>
                                                <a href="#">Two Tone Icons</a>
                                            </li>
                                            <li>
                                                <a href="#">Feather Icons</a>
                                            </li>
                                            <li>
                                                <a href="#">Material Design Icons</a>
                                            </li>
                                            <li>
                                                <a href="#">Dripicons</a>
                                            </li>

                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <a href="#sidebarForms" data-bs-toggle="collapse" class="nav-link">
                                        <span> Forms </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="sidebarForms">
                                        <ul class="nav-second-level">
                                            <li>
                                                <a href="#">General Elements</a>
                                            </li>
                                            <li>
                                                <a href="#">Advanced</a>
                                            </li>
                                            <li>
                                                <a href="#">Validation</a>
                                            </li>
                                            <li>
                                                <a href="#">Pickers</a>
                                            </li>

                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <a href="#sidebarTables" data-bs-toggle="collapse" class="nav-link">
                                        <span> Tables </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="sidebarTables">
                                        <ul class="nav-second-level">
                                            <li>
                                                <a href="#">Basic Tables</a>
                                            </li>
                                            <li>
                                                <a href="#">Data Tables</a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <a href="#sidebarCharts" data-bs-toggle="collapse" class="nav-link">
                                        <span> Charts </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="sidebarCharts">
                                        <ul class="nav-second-level">
                                            <li>
                                                <a href="#">Apex Charts</a>
                                            </li>
                                            <li>
                                                <a href="#">Flot Charts</a>
                                            </li>
                                            <li>
                                                <a href="#">Morris Charts</a>
                                            </li>
                                            <li>
                                                <a href="#">Chartjs Charts</a>
                                            </li>
                                            <li>
                                                <a href="#">Peity Charts</a>
                                            </li>
                                            <li>
                                                <a href="#">Chartist Charts</a>
                                            </li>
                                            <li>
                                                <a href="#">C3 Charts</a>
                                            </li>
                                            <li>
                                                <a href="#">Sparklines Charts</a>
                                            </li>
                                            <li>
                                                <a href="#">Jquery Knob Charts</a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <a href="#sidebarMaps" data-bs-toggle="collapse" class="nav-link">
                                        <span> Maps </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="sidebarMaps">
                                        <ul class="nav-second-level">
                                            <li>
                                                <a href="#">Google Maps</a>
                                            </li>
                                            <li>
                                                <a href="#">Vector Maps</a>
                                            </li>
                                            <li>
                                                <a href="#">Mapael Maps</a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <a href="#sidebarMultilevel" data-bs-toggle="collapse" class="nav-link">
                                        <span> Multi Level </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="sidebarMultilevel">
                                        <ul class="nav-second-level">
                                            <li>
                                                <a href="#sidebarMultilevel2" data-bs-toggle="collapse">
                                                    Second Level <span class="menu-arrow"></span>
                                                </a>
                                                <div class="collapse" id="sidebarMultilevel2">
                                                    <ul class="nav-second-level">
                                                        <li>
                                                            <a href="javascript: void(0);">Item 1</a>
                                                        </li>
                                                        <li>
                                                            <a href="javascript: void(0);">Item 2</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>

                                            <li>
                                                <a href="#sidebarMultilevel3" data-bs-toggle="collapse">
                                                    Third Level <span class="menu-arrow"></span>
                                                </a>
                                                <div class="collapse" id="sidebarMultilevel3">
                                                    <ul class="nav-second-level">
                                                        <li>
                                                            <a href="javascript: void(0);">Item 1</a>
                                                        </li>
                                                        <li>
                                                            <a href="#sidebarMultilevel4" data-bs-toggle="collapse">
                                                                Item 2 <span class="menu-arrow"></span>
                                                            </a>
                                                            <div class="collapse" id="sidebarMultilevel4">
                                                                <ul class="nav-second-level">
                                                                    <li>
                                                                        <a href="javascript: void(0);">Item 1</a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="javascript: void(0);">Item 2</a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>

            </div>
            <div class="clearfix"></div>
        </div>
        <!-- End Sidebar -->

    </div>
    <!-- Sidebar -left -->

</div>
<!-- Left Sidebar End -->