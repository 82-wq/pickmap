<div id="mySidenav" class="sidenav bg-color-10 shadow-lg">
    <a href="javascript:void(0)" class="position-relative d-block text-start color-3 font-20 text-decoration-none py-2 px-3 " onclick="navAction('close');">&times; {{ __("Close") }}</a>
    <hr class="m-0 bg-secondary">
    <ul class="list-unstyled dropdown">
        <li>
            <a href="#"
               onclick="submenu(1,1)"
               data-toggle="dropdown"
               aria-haspopup="true"
               aria-expanded="false"
               class="text-start font-18 color-5 py-2 px-3 text-decoration-none d-block dropdown-toggle">
                About
            </a>
            <ul  class="list-unstyled ps-2 d-block d-none"
                 id="sub_menu_1_1">
                <li>
                    <a href="#"
                       class="text-start font-18 color-5 py-2 px-3 text-decoration-none d-block">
                        submenu1
                    </a>
                </li>
                <li>
                    <a href="#"
                       onclick="submenu(2,1)"
                       class="text-start font-18 color-5 py-2 px-3 text-decoration-none d-block dropdown-toggle">
                        submenu2
                    </a>
                    <ul  class="list-unstyled ps-2 d-block d-none"
                         id="sub_menu_2_1">
                        <li>
                            <a href="#"
                               class="text-start font-18 color-5 py-2 px-3 text-decoration-none d-block">
                                submenu1
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-start font-18 color-5 py-2 px-3 text-decoration-none d-block">
                                submenu2
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </li>
        <li>
            <a href="#"
               data-toggle="dropdown"
               aria-haspopup="true"
               aria-expanded="false"
               class="text-start font-18 color-5 py-2 px-3 text-decoration-none d-block">
                contact us
            </a>
        </li>
        <li>
            <a href="#"
               onclick="submenu(1,3)"
               data-toggle="dropdown"
               aria-haspopup="true"
               aria-expanded="false"
               class="text-start font-18 color-5 py-2 px-3 text-decoration-none d-block dropdown-toggle">
                About
            </a>
            <ul  class="list-unstyled ps-2 d-block d-none"
                 id="sub_menu_1_3">
                <li>
                    <a href="#"
                       class="text-start font-18 color-5 py-2 px-3 text-decoration-none d-block">
                        submenu1
                    </a>
                </li>
                <li>
                    <a href="#"
                       onclick="submenu(2,3)"
                       class="text-start font-18 color-5 py-2 px-3 text-decoration-none d-block dropdown-toggle">
                        submenu2
                    </a>
                    <ul  class="list-unstyled ps-2 d-block d-none"
                         id="sub_menu_2_3">
                        <li>
                            <a href="#"
                               class="text-start font-18 color-5 py-2 px-3 text-decoration-none d-block">
                                submenu1
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-start font-18 color-5 py-2 px-3 text-decoration-none d-block">
                                submenu2
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </li>
    </ul>

</div>
