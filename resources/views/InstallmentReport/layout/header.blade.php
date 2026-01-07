<div class="crt-header">
    <div class="header-date">
        <ul>
            <li>
                <span class="name">No :</span>
                <span class="desc">{{ $installmentLog->installment_id }}</span>
            </li>
            <li>
                <span class="name">Date :</span>
                <span class="desc">{{ $installmentLog->show_created_at }}</span>
            </li>
            <li>
                <span class="name">Index :</span>
                <span class="desc">1047</span>
            </li>
        </ul>
        <h6>@yield('titlePage')</h6>
    </div>
    <div class="logo">
        <img src="/installment-assets/images/logo.jpg" alt="logo">
    </div>
</div>
