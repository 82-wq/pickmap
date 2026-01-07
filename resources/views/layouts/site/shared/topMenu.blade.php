<div id="mySidenav" class="sidenav shadow  "  style="z-index: 1030;">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
    <a class="font-20" href="javascript:void(0);" onclick="scroll_to('pickmap_welcome');">پیک مپ</a>
    <a class="font-20" href="javascript:void(0);" onclick="scroll_to('pickmap_about_product');">معرفی محصول</a>
    <a class="font-20" href="javascript:void(0);" onclick="scroll_to('pickmap_possibilities');">امکانات</a>
    <a class="font-20" href="javascript:void(0);" onclick="scroll_to('pickmap_contact_us');">ارتباط با ما</a>
    <a class="font-20" href="javascript:void(0);" onclick="scroll_to('pickmap_success');">موفقیت ها</a>
</div>
<nav class="navbar navbar-expand-lg navbar-dark transition_50" id="myHeader">
    <div class="container">
        <div class="navbar-left mr-4 text-right">
            <button class="navbar-toggler" type="button" onclick="openNav();"><span class="navbar-toggler-icon"></span></button>
            <a class="navbar-brand" href="{{ url('/') }}">
                <img class="logo-dark" src="{{ asset('assets/site/images/logo-dark.png') }}" alt="logo" style="width: 200px;">
                <img class="logo-light" src="{{ asset('assets/site/images/logo-light.png') }}" alt="logo">
            </a>
        </div>
        <section class="navbar-mobile">
            <nav class="nav nav-navbar nav-text-normal mr-auto text-right">
                <a class="nav-link " href="javascript:void(0);" onclick="scroll_to('pickmap_welcome');">پیک مپ</a>
                <a class="nav-link " href="javascript:void(0);" onclick="scroll_to('pickmap_about_product');">معرفی محصول</a>
                <a class="nav-link " href="javascript:void(0);" onclick="scroll_to('pickmap_possibilities');">امکانات</a>
                <a class="nav-link " href="javascript:void(0);" onclick="scroll_to('pickmap_contact_us');">ارتباط با ما</a>
                <a class="nav-link " href="javascript:void(0);" onclick="scroll_to('pickmap_success');">موفقیت ها</a>
            </nav>
        </section>
    </div>
</nav>
