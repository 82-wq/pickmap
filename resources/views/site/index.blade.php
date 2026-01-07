@extends('layouts.site.site')

@section('title', "Visapickmap")

@push('head')
    <meta name="title" content="پیک‌مپ : اپلیکیشن یکپارچه‌سازی اطلاعات و مدیریت پرونده‌های بیزینسی"/>
    <meta name="description"
          content="با استفاده از این اپلیکیشن، تمام نیازهای کاربران جهت دریافت ویزا به‌صورت یکپارچه در یک مکان نگه‌داری می‌شود و کاربر در جریان تمام امور انجام شده در مورد پرونده خود قرار می‌گیرد."/>

    <link rel="canonical" href="{{ url()->current() }}"/>
    <meta property="og:locale" content="fa_IR"/>
    <meta property="og:type" content="website"/>
    <meta property="og:title" content="پیک‌مپ : اپلیکیشن یکپارچه‌سازی اطلاعات و مدیریت پرونده‌های بیزینسی"/>
    <meta property="og:description"
          content="با استفاده از این اپلیکیشن، تمام نیازهای کاربران جهت دریافت ویزا به‌صورت یکپارچه در یک مکان نگه‌داری می‌شود و کاربر در جریان تمام امور انجام شده در مورد پرونده خود قرار می‌گیرد. "/>
    <meta property="og:url" content="{{ url()->current() }}"/>
    <meta property="og:site_name" content="پیک‌مپ"/>
    <meta property="og:image" content="https://visapickmap.com/assets/images/icon/android-icon-192x192.png"/>
    <meta property="icon" type="image/png" sizes="192x192"
          content="https://visapickmap.com/assets/images/icon/android-icon-192x192.png"/>
    <meta property="og:image:secure_url" content="https://visapickmap.com/assets/images/icon/android-icon-192x192.png"/>
    <meta property="og:image:width" content="300"/>
    <meta property="og:image:height" content="300"/>
    <meta property="og:image:alt" content="پیک‌مپ : اپلیکشن یکپارچه‌سازی اطلاعات و مدیریت پرونده‌های بیزینسی"/>
    <meta property="og:image:type" content="image/jpeg"/>
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:title" content="پیک‌مپ : اپلیکشن یکپارچه‌سازی اطلاعات و مدیریت پرونده‌های بیزینسی"/>
    <meta name="twitter:description"
          content="با استفاده از این اپلیکیشن، تمام نیازهای کاربران جهت دریافت ویزا به‌صورت یکپارچه در یک مکان نگه‌داری می‌شود و کاربر در جریان تمام امور انجام شده در مورد پرونده خود قرار می‌گیرد.">
    <meta name="twitter:site" content="@visapickmap">
    <meta name="twitter:creator" content="@visapickmap">
    <meta name="twitter:image" content="https://visapickmap.com/assets/images/icon/android-icon-192x192.png">

    {{--no robots--}}
    <meta name="robots" content="index"/>
    <meta name="googlebot" content="index"/>
    <meta name="googlebot-news" content="index"/>
    <meta name="slurp" content="index"/>
    <meta name="msnbot" content="index"/>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet"/>

    <!-- App Screenshots Swiper Slider Section -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
@endpush

@section('content')
    <main class="main-content">
        <!-- Hero Section -->
        <section id="pickmap_welcome" class="hero-pattern hero-pro-section position-relative overflow-hidden"
                 style="min-height: 520px;">
            <div class="hero-bg-pattern" aria-hidden="true"
                 style="position:absolute; inset:0; z-index:1; pointer-events:none; opacity:0.22;">
                <svg width="100%" height="100%" viewBox="0 0 1200 400" fill="none" xmlns="http://www.w3.org/2000/svg"
                     preserveAspectRatio="none" style="position:absolute; inset:0; width:100%; height:100%;">
                    <path d="M0 200 Q300 400 600 200 T1200 200" stroke="#ec7625" stroke-width="18" fill="none"
                          opacity="0.09"/>
                    <circle cx="120" cy="80" r="18" fill="#09344D" fill-opacity="0.10"/>
                    <circle cx="1040" cy="320" r="28" fill="#ec7625" fill-opacity="0.13"/>
                    <rect x="800" y="60" width="32" height="32" rx="16" fill="#ec7625" fill-opacity="0.10"/>
                    <rect x="220" y="340" width="18" height="18" rx="9" fill="#09344D" fill-opacity="0.08"/>
                </svg>
            </div>
            <div class="container position-relative" style="z-index:2;">
                <div class="row align-items-center flex-column-reverse flex-md-row">
                    <div class="col-md-7">
                        <div class="hero-content">
                            <h1 class="hero-title mb-4" data-aos="fade-up" data-aos-duration="700">
                                <span class="hero-emoji" style="font-size:3.1rem;">🎯</span>
                                <span style="font-weight:900; letter-spacing:-1px;">
                                با <span class="pickmap-gradient-text">Pickmap</span>، پرونده مهاجرتی‌تان همیشه در دسترس و تحت کنترل شماست
                            </span>
                            </h1>
                            <p class="hero-desc mb-4" data-aos="fade-up" data-aos-delay="200" data-aos-duration="700">
                                اپلیکیشن Pickmap، طراحی شده توسط تیم حرفه‌ای ویزاپیک، یک ابزار هوشمند و جامع برای مدیریت
                                صفر تا صد مسیر دریافت ویزای استرالیاست.<br>
                                از مرحله ثبت اطلاعات هویتی و تحصیلی گرفته تا بارگذاری مدارک، پیگیری قسط‌ها، بررسی سوابق
                                سفر، مدیریت اسناد مربوط به بستگان و پیگیری پرونده از طریق وکیل یا مشاور مهاجرت، همه چیز
                                در یک محیط ساده و امن در اختیار شما قرار دارد.
                            </p>
                            <div class="hero-download d-flex flex-wrap justify-content-start gap-2" data-aos="fade-up"
                                 data-aos-delay="400" data-aos-duration="700">
                                <a href="https://cafebazaar.ir/app/com.visapick.app" target="_blank"
                                   class="pickmap-app-btn pickmap-app-btn-android">
                                    <i class="bi bi-android2"></i>
                                    دریافت از کافه بازار
                                </a>
                                <a href="https://play.google.com/store/apps/details?id=com.visapick.app" target="_blank"
                                   class="pickmap-app-btn pickmap-app-btn-play-store">
                                    <img src="{{asset('/assets/images/google-play-store.png')}}"
                                         width="25px"
                                         alt="">

                                    دریافت از Play Store
                                </a>
{{--                                <a href="https://apps.apple.com/app/id000000000" target="_blank"--}}
{{--                                   class="pickmap-app-btn pickmap-app-btn-ios">--}}
{{--                                    <i class="bi bi-apple"></i> دانلود iOS--}}
{{--                                </a>--}}
                                <a href="https://appv2.visapickmap.com" target="_blank"
                                   class="pickmap-app-btn pickmap-app-btn-web">
                                    <i class="bi bi-globe2"></i> نسخه وب اپلیکیشن
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 mb-4 mb-md-0 text-center position-relative" data-aos="fade-left"
                         data-aos-delay="300" data-aos-duration="900">
                        <!-- وکتور الهام‌بخش مدرن -->
                        <img src="{{ asset('/assets/site/images/VisaPickMap-ship.gif') }}" alt="اپلیکیشن مهاجرتی"
                             class="img-fluid hero-img" style="max-height:340px;">
                    </div>
                </div>
            </div>
        </section>


        <section class="py-5 bg-light" id="pickmap_help">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="section-title mb-2">راهنمای استفاده</h2>
                    <div
                        style="width:120px; height:18px; margin:0 auto; margin-top:-12px; z-index:0; position:relative;">
                        <svg width="120" height="18" viewBox="0 0 120 18" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 12 Q60 24 120 12" stroke="#ec7625" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>
                <div class="row g-4 justify-content-center">
                    <!-- کارت راهنمای نصب اپلیکیشن -->
                    <div class="col-md-6 col-lg-5">
                        <div class="help-card h-100 d-flex flex-column flex-md-row align-items-center gap-3 p-4">
                        <span class="help-icon">
                            <i class="bi bi-phone"></i>
                        </span>
                            <div class="flex-grow-1">
                                <h5 class="help-title">راهنمای دانلود و نصب اپلیکیشن پیک‌مپ در اندروید و iOS</h5>
                                <a class="help-btn" href="{{ asset('assets/pdf/install-app.pdf') }}" target="_blank">
                                    <i class="bi bi-download"></i> دانلود راهنما
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- کارت راهنمای به‌روزرسانی iOS -->
                    <div class="col-md-6 col-lg-5">
                        <div class="help-card h-100 d-flex flex-column flex-md-row align-items-center gap-3 p-4">
                        <span class="help-icon bg-second">
                            <i class="bi bi-arrow-repeat"></i>
                        </span>
                            <div class="flex-grow-1">
                                <h5 class="help-title">راهنمای به‌روزرسانی اپلیکیشن در iOS</h5>
                                <a class="help-btn" href="{{ asset('assets/pdf/safari-clear-cache.pdf') }}"
                                   target="_blank">
                                    <i class="bi bi-download"></i> دانلود راهنما
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- کارت راهنمای اسکن مدارک -->
                    <div class="col-md-6 col-lg-5">
                        <div class="help-card h-100 d-flex flex-column flex-md-row align-items-center gap-3 p-4">
                        <span class="help-icon bg-first">
                            <i class="bi bi-camera"></i>
                        </span>
                            <div class="flex-grow-1">
                                <h5 class="help-title">راهنمای اسکن مدارک توسط اپلیکیشن CamScanner</h5>
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    <a class="help-btn help-btn-outline" href="https://www.camscanner.com/download"
                                       target="_blank">
                                        <i class="bi bi-box-arrow-up-right"></i> دانلود CamScanner
                                    </a>
                                    <a class="help-btn" href="{{ asset('assets/pdf/Cam_Scanner.pdf') }}"
                                       target="_blank">
                                        <i class="bi bi-download"></i> دانلود راهنما
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- کارت فشرده‌سازی فایل -->
                    <div class="col-md-6 col-lg-5">
                        <div class="help-card h-100 d-flex flex-column flex-md-row align-items-center gap-3 p-4">
                        <span class="help-icon bg-warning text-white">
                            <i class="bi bi-file-earmark-zip"></i>
                        </span>
                            <div class="flex-grow-1">
                                <h5 class="help-title">فشرده‌سازی آنلاین فایل</h5>
                                <a class="help-btn help-btn-outline" href="https://compressor.io/" target="_blank">
                                    <i class="bi bi-box-arrow-up-right"></i> ورود به سایت
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Features Section -->
        <section class="py-5 features-rtl" id="pickmap_possibilities">
            <div class="container feature-pattern-bg position-relative">
                <div class="text-center mb-5">
                    <h2 class="section-title">امکانات کلیدی اپلیکیشن</h2>
                    <p class="section-desc">همه ابزارهای مورد نیاز برای مدیریت مهاجرت و پرونده‌های بیزینسی در یک
                        اپلیکیشن</p>
                </div>
                <div class="row g-4 justify-content-center">
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card h-100">
                        <span class="feature-icon">
                            <!-- User Info SVG -->
                            <svg width="36" height="36" viewBox="0 0 44 44" fill="none"
                                 xmlns="http://www.w3.org/2000/svg"><circle cx="22" cy="22" r="22" fill="url(#grad1)"/><circle
                                    cx="22" cy="18" r="7" fill="#ec7625"/><rect x="11" y="29" width="22" height="6"
                                                                                rx="3" fill="#09344D"
                                                                                fill-opacity="0.12"/></svg>
                            <svg width="0" height="0">
                                <defs>
                                    <linearGradient id="grad1" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#ec7625" stop-opacity="0.18"/>
                                        <stop offset="100%" stop-color="#09344D" stop-opacity="0.13"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </span>
                            <h3 class="feature-title">مدیریت اطلاعات هویتی و خانوادگی</h3>
                            <p class="feature-desc">ثبت و بروزرسانی اطلاعات شخصی، تحصیلی و کاری نفر اصلی پرونده و سایر
                                اعضای خانواده</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card h-100">
                        <span class="feature-icon">
                            <!-- Upload SVG -->
                            <svg width="36" height="36" viewBox="0 0 44 44" fill="none"
                                 xmlns="http://www.w3.org/2000/svg"><circle cx="22" cy="22" r="22" fill="url(#grad2)"/><path
                                    d="M22 29V15M22 15L17 20M22 15L27 20" stroke="#ec7625" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <svg width="0" height="0">
                                <defs>
                                    <linearGradient id="grad2" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#09344D" stop-opacity="0.13"/>
                                        <stop offset="100%" stop-color="#ec7625" stop-opacity="0.18"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </span>
                            <h3 class="feature-title">آپلود و مدیریت مدارک</h3>
                            <p class="feature-desc">آپلود و مدیریت تمامی مدارک مورد نیاز</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card h-100">
                        <span class="feature-icon">
                            <!-- Status SVG -->
                            <svg width="36" height="36" viewBox="0 0 44 44" fill="none"
                                 xmlns="http://www.w3.org/2000/svg"><circle cx="22" cy="22" r="22" fill="url(#grad3)"/><path
                                    d="M14 22h16M22 14v16" stroke="#09344D" stroke-width="2.2" stroke-linecap="round"/><circle
                                    cx="22" cy="22" r="3.5" fill="#ec7625"/></svg>
                            <svg width="0" height="0">
                                <defs>
                                    <linearGradient id="grad3" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#ec7625" stop-opacity="0.13"/>
                                        <stop offset="100%" stop-color="#09344D" stop-opacity="0.13"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </span>
                            <h3 class="feature-title">وضعیت پرونده و کارشناس</h3>
                            <p class="feature-desc">نمایش آخرین وضعیت پرونده و کارشناس فعلی شما</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card h-100">
                        <span class="feature-icon">
                            <!-- Sections SVG -->
                            <svg width="36" height="36" viewBox="0 0 44 44" fill="none"
                                 xmlns="http://www.w3.org/2000/svg"><circle cx="22" cy="22" r="22" fill="url(#grad4)"/><rect
                                    x="13" y="13" width="8" height="8" rx="2" fill="#ec7625"/><rect x="23" y="13"
                                                                                                    width="8" height="8"
                                                                                                    rx="2"
                                                                                                    fill="#ec7625"
                                                                                                    fill-opacity="0.6"/><rect
                                    x="13" y="23" width="8" height="8" rx="2" fill="#09344D" fill-opacity="0.6"/><rect
                                    x="23" y="23" width="8" height="8" rx="2" fill="#ec7625" fill-opacity="0.3"/></svg>
                            <svg width="0" height="0">
                                <defs>
                                    <linearGradient id="grad4" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#09344D" stop-opacity="0.13"/>
                                        <stop offset="100%" stop-color="#ec7625" stop-opacity="0.18"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </span>
                            <h3 class="feature-title">بخش‌های تخصصی پرونده</h3>
                            <p class="feature-desc">بخش جداگانه برای ویزاها، سفرها، آدرس‌ها، بستگان و...</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card h-100">
                        <span class="feature-icon">
                            <!-- Ticket SVG -->
                            <svg width="36" height="36" viewBox="0 0 44 44" fill="none"
                                 xmlns="http://www.w3.org/2000/svg"><circle cx="22" cy="22" r="22" fill="url(#grad5)"/><rect
                                    x="14" y="18" width="16" height="8" rx="3" fill="#09344D" fill-opacity="0.12"/><path
                                    d="M18 22h8" stroke="#ec7625" stroke-width="2" stroke-linecap="round"/><circle
                                    cx="22" cy="22" r="2" fill="#ec7625"/></svg>
                            <svg width="0" height="0">
                                <defs>
                                    <linearGradient id="grad5" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#ec7625" stop-opacity="0.13"/>
                                        <stop offset="100%" stop-color="#09344D" stop-opacity="0.13"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </span>
                            <h3 class="feature-title">تیکت و ارتباط با کارشناس</h3>
                            <p class="feature-desc">تیکت و ارتباط با کارشناس پرونده و پاسخ به درخواست‌ها</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card h-100">
                        <span class="feature-icon">
                            <!-- Progress SVG -->
                            <svg width="36" height="36" viewBox="0 0 44 44" fill="none"
                                 xmlns="http://www.w3.org/2000/svg"><circle cx="22" cy="22" r="22" fill="url(#grad6)"/><path
                                    d="M22 32c5.523 0 10-4.477 10-10" stroke="#ec7625" stroke-width="2.2"
                                    stroke-linecap="round"/><circle cx="22" cy="22" r="4" fill="#ec7625"/></svg>
                            <svg width="0" height="0">
                                <defs>
                                    <linearGradient id="grad6" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#09344D" stop-opacity="0.13"/>
                                        <stop offset="100%" stop-color="#ec7625" stop-opacity="0.18"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </span>
                            <h3 class="feature-title">روند پیشرفت پرونده</h3>
                            <p class="feature-desc">جزییات مربوط به روند پیشرفت پرونده</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card h-100">
                        <span class="feature-icon">
                            <!-- Finance SVG -->
                            <svg width="36" height="36" viewBox="0 0 44 44" fill="none"
                                 xmlns="http://www.w3.org/2000/svg"><circle cx="22" cy="22" r="22" fill="url(#grad7)"/><rect
                                    x="14" y="18" width="16" height="8" rx="3" fill="#09344D" fill-opacity="0.12"/><path
                                    d="M18 22h8" stroke="#ec7625" stroke-width="2" stroke-linecap="round"/><circle
                                    cx="22" cy="22" r="2" fill="#ec7625"/></svg>
                            <svg width="0" height="0">
                                <defs>
                                    <linearGradient id="grad7" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#ec7625" stop-opacity="0.13"/>
                                        <stop offset="100%" stop-color="#09344D" stop-opacity="0.13"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </span>
                            <h3 class="feature-title">مدیریت مالی و پرداخت‌ها</h3>
                            <p class="feature-desc">قابلیت ذخیره‌سازی مستندات مالی و پیگیری پرداخت‌ها</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="py-5 bg-white">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 class="section-title mb-2">

                        تمام نیازهای کاربر در یک اپلیکیشن

                    </h2>
                    <p class="section-desc">
                        با استفاده از این اپلیکیشن، تمام نیازهای کاربران جهت دریافت ویزا به صورت یکپارچه در یک مکان نگه
                        داری می‌شود و کاربر در جریان تمام امور انجام شده در مورد پرونده خود قرار می‌گیرد. با استفاده از
                        این اپلیکیشن شانس دریافت ویزای بیزینسی شما بیشتر خواهد شد.

                    </p>
                </div>
                <div class="pickmap-swiper-wrap position-relative">
                    <div class="swiper pickmap-swiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide d-flex align-items-center justify-content-center">
                                <img src="{{ asset('assets/site/images/Bazar01.jpg') }}" alt="اسکرین‌شات 1"
                                     class="img-fluid rounded-4"
                                     style="max-width:320px; box-shadow:0 2px 16px #09344d13; background:#fff;">
                            </div>
                            <div class="swiper-slide d-flex align-items-center justify-content-center">
                                <img src="{{ asset('assets/site/images/Bazar02.jpg') }}" alt="اسکرین‌شات 2"
                                     class="img-fluid rounded-4"
                                     style="max-width:320px; box-shadow:0 2px 16px #09344d13; background:#fff;">
                            </div>
                            <div class="swiper-slide d-flex align-items-center justify-content-center">
                                <img src="{{ asset('assets/site/images/Bazar03.jpg') }}" alt="اسکرین‌شات 3"
                                     class="img-fluid rounded-4"
                                     style="max-width:320px; box-shadow:0 2px 16px #09344d13; background:#fff;">
                            </div>
                            <div class="swiper-slide d-flex align-items-center justify-content-center">
                                <img src="{{ asset('assets/site/images/Bazar04.jpg') }}" alt="اسکرین‌شات 4"
                                     class="img-fluid rounded-4"
                                     style="max-width:320px; box-shadow:0 2px 16px #09344d13; background:#fff;">
                            </div>
                            <div class="swiper-slide d-flex align-items-center justify-content-center">
                                <img src="{{ asset('assets/site/images/Bazar05.jpg') }}" alt="اسکرین‌شات 5"
                                     class="img-fluid rounded-4"
                                     style="max-width:320px; box-shadow:0 2px 16px #09344d13; background:#fff;">
                            </div>
                            <div class="swiper-slide d-flex align-items-center justify-content-center">
                                <img src="{{ asset('assets/site/images/Bazar06.jpg') }}" alt="اسکرین‌شات 6"
                                     class="img-fluid rounded-4"
                                     style="max-width:320px; box-shadow:0 2px 16px #09344d13; background:#fff;">
                            </div>
                        </div>
                        <!-- Add Pagination -->
                        <div class="swiper-pagination"></div>
                        <!-- Add Navigation -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Video Section -->
        <section class="py-5 bg-light" id="pickmap_about_product">
            <div class="container py-5">
                <div class="mb-4 text-center">
                    <h2 class="fw-bold mb-2" style="color:var(--first); font-size:1.5rem;">ویدیوی معرفی اپلیکیشن
                        Pickmap</h2>
                    <div class="text-muted" style="font-size:1rem;">با تماشای این ویدیو با امکانات و مزایای اپلیکیشن
                        بیشتر آشنا شوید.
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="video-cover-box mb-2" style="cursor:pointer;" onclick="show_video()">
                            <img src="{{ asset('assets/site/images/Banner.jpg') }}" alt="کاور ویدیو"
                                 class="video-cover-img">
                            <div class="video-cover-overlay"></div>
                            <button onclick="show_video()" aria-label="پخش ویدیو" class="video-play-btn">
                                <span class="pulse"></span>
                                <svg width="44" height="44" viewBox="0 0 44 44" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="22" cy="22" r="22" fill="#ec7625"/>
                                    <polygon points="18,14 32,22 18,30" fill="#fff"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="py-5 my-6">
            <div class="container">
                <div class="row justify-content-center align-items-center">
                    <div class="col-lg-7 order-2 order-lg-1">
                        <div class="mb-4">
                            <h2 class="fw-bold mb-3" style="color:var(--first); font-size:2rem;">چرا <span
                                    style="color:var(--second);">Pickmap</span> انتخاب هوشمندانه‌ای‌ست؟</h2>
                        </div>
                        <ul class="pickmap-why-list list-unstyled text-end mx-auto" style="max-width:600px;">
                            <li class="d-flex align-items-start mb-3">
                            <span class="why-icon d-inline-flex align-items-center justify-content-center me-2"
                                  style="width:38px; height:38px; border-radius:50%; background:rgba(236,118,37,0.10); color:var(--second); font-size:1.5rem;">
                                <svg width="22" height="22" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11"
                                                                                                    r="11"
                                                                                                    fill="#ec7625"
                                                                                                    fill-opacity="0.13"/><path
                                        d="M7 11.5l3 3 5-6" stroke="#ec7625" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"/></svg>
                            </span>
                                <span class="fw-bold" style="font-size:1.08rem; color:var(--first);">یکپارچگی کامل اطلاعات مهاجرتی در یک اپلیکیشن</span>
                            </li>
                            <li class="d-flex align-items-start mb-3">
                            <span class="why-icon d-inline-flex align-items-center justify-content-center me-2"
                                  style="width:38px; height:38px; border-radius:50%; background:rgba(236,118,37,0.10); color:var(--second); font-size:1.5rem;">
                                <svg width="22" height="22" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11"
                                                                                                    r="11"
                                                                                                    fill="#ec7625"
                                                                                                    fill-opacity="0.13"/><path
                                        d="M7 11.5l3 3 5-6" stroke="#ec7625" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"/></svg>
                            </span>
                                <span class="fw-bold" style="font-size:1.08rem; color:var(--first);">جلوگیری از گم‌شدن یا فراموشی مدارک و اطلاعات مهم</span>
                            </li>
                            <li class="d-flex align-items-start mb-3">
                            <span class="why-icon d-inline-flex align-items-center justify-content-center me-2"
                                  style="width:38px; height:38px; border-radius:50%; background:rgba(236,118,37,0.10); color:var(--second); font-size:1.5rem;">
                                <svg width="22" height="22" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11"
                                                                                                    r="11"
                                                                                                    fill="#ec7625"
                                                                                                    fill-opacity="0.13"/><path
                                        d="M7 11.5l3 3 5-6" stroke="#ec7625" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"/></svg>
                            </span>
                                <span class="fw-bold" style="font-size:1.08rem; color:var(--first);">افزایش سرعت و دقت در فرایند رسیدگی به پرونده</span>
                            </li>
                            <li class="d-flex align-items-start mb-3">
                            <span class="why-icon d-inline-flex align-items-center justify-content-center me-2"
                                  style="width:38px; height:38px; border-radius:50%; background:rgba(236,118,37,0.10); color:var(--second); font-size:1.5rem;">
                                <svg width="22" height="22" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11"
                                                                                                    r="11"
                                                                                                    fill="#ec7625"
                                                                                                    fill-opacity="0.13"/><path
                                        d="M7 11.5l3 3 5-6" stroke="#ec7625" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"/></svg>
                            </span>
                                <span class="fw-bold" style="font-size:1.08rem; color:var(--first);">ارتباط مستقیم و منظم با کارشناسان و وکیل مهاجرتی</span>
                            </li>
                            <li class="d-flex align-items-start mb-3">
                            <span class="why-icon d-inline-flex align-items-center justify-content-center me-2"
                                  style="width:38px; height:38px; border-radius:50%; background:rgba(236,118,37,0.10); color:var(--second); font-size:1.5rem;">
                                <svg width="22" height="22" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11"
                                                                                                    r="11"
                                                                                                    fill="#ec7625"
                                                                                                    fill-opacity="0.13"/><path
                                        d="M7 11.5l3 3 5-6" stroke="#ec7625" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"/></svg>
                            </span>
                                <span class="fw-bold" style="font-size:1.08rem; color:var(--first);">امنیت بالا در حفظ اطلاعات شخصی و محرمانه کاربران</span>
                            </li>
                            <li class="d-flex align-items-start mb-3">
                            <span class="why-icon d-inline-flex align-items-center justify-content-center me-2"
                                  style="width:38px; height:38px; border-radius:50%; background:rgba(236,118,37,0.10); color:var(--second); font-size:1.5rem;">
                                <svg width="22" height="22" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11"
                                                                                                    r="11"
                                                                                                    fill="#ec7625"
                                                                                                    fill-opacity="0.13"/><path
                                        d="M7 11.5l3 3 5-6" stroke="#ec7625" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"/></svg>
                            </span>
                                <span class="fw-bold" style="font-size:1.08rem; color:var(--first);">رابط کاربری ساده، زیبا و فارسی‌سازی‌شده برای کاربران ایرانی</span>
                            </li>
                        </ul>
                        <div class="text-center mt-4">
                            <a href="https://app.visapickmap.com"
                               class="pickmap-cta-btn-2 d-inline-flex align-items-center justify-content-center"
                               style="font-size:1.18rem; font-weight:900; padding:1rem 2.7rem; border-radius:2.5rem; background:linear-gradient(90deg, #ec7625 0%, #09344D 100%); color:#fff; box-shadow:0 6px 32px #ec76253a; border:none; transition:all .18s; letter-spacing:-0.5px;text-decoration:none!important;">
                            <span class="me-2"
                                  style="display:inline-block; animation:ctaArrow 1.2s infinite alternate cubic-bezier(.4,0,.6,1);">
                                <svg width="28" height="28" viewBox="0 0 28 28" fill="none"
                                     xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="14" fill="#fff"
                                                                                fill-opacity="0.13"/><path
                                        d="M9 14h7m0 0-3-3m3 3-3 3" stroke="#fff" stroke-width="2.2"
                                        stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                                <span>شروع مسیر مهاجرت با Pickmap</span>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5 mb-4 mb-lg-0 order-1 order-lg-2 text-center">
                        <img src="{{ asset('assets/site/images/mmmmm111.png') }}" alt="چرا Pickmap"
                             class="img-fluid rounded-4" style="max-width:340px;">
                    </div>
                </div>
            </div>
        </section>

        <!-- Pickmap Mission Section -->
        <section class="py-5">
            <div class="container">
                <div class="row justify-content-center align-items-center">
                    <div class="col-lg-11">
                        <div
                            class="pickmap-mission-box d-flex flex-column flex-md-row align-items-center gap-5 p-5 p-md-5 mx-auto"
                            style="background:#f8fafc; border-radius:2.7rem; box-shadow:0 4px 32px #09344d13;">
                            <div class="flex-shrink-0 mb-4 mb-md-0 text-center">
                                <!-- وکتور الهام‌بخش مهاجرت/موفقیت مدرن‌تر -->
                                <svg width="170" height="170" viewBox="0 0 170 170" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <ellipse cx="85" cy="85" rx="85" ry="85" fill="#ec7625" fill-opacity="0.10"/>
                                    <path d="M50 120 Q85 50 120 120" stroke="#ec7625" stroke-width="6" fill="none"/>
                                    <circle cx="85" cy="60" r="13" fill="#ec7625"/>
                                    <rect x="72" y="120" width="26" height="14" rx="7" fill="#09344D"
                                          fill-opacity="0.13"/>
                                    <path d="M85 73v55" stroke="#09344D" stroke-width="3"/>
                                    <path d="M85 60 Q100 80 120 60" stroke="#09344D" stroke-width="2" fill="none"/>
                                    <circle cx="120" cy="60" r="4" fill="#ec7625"/>
                                </svg>
                            </div>
                            <div class="flex-grow-1 ">
                                <h3 class="fw-bold mb-3  "
                                    style="color:var(--first); font-size:2rem; position:relative;">
                                    باور و رسالت ما در ویزاپیک
                                    <svg width="120" height="12" viewBox="0 0 120 12" fill="none"
                                         xmlns="http://www.w3.org/2000/svg"
                                         style="position:absolute; right:0; bottom:-10px;">
                                        <path d="M0 8 Q60 16 120 8" stroke="#ec7625" stroke-width="4"
                                              stroke-linecap="round"/>
                                    </svg>
                                </h3>
                                <p class="mb-0  text-justify"
                                   style="font-size:1.25rem; color:#222; line-height:2.2; font-weight:500;">
                                    ما در ویزاپیک باور داریم که مهاجرت یک تصمیم مهم و مسیر پیچیده است، و هدف ما این است
                                    که این مسیر را برای شما ساده، شفاف و حرفه‌ای کنیم. ارائه خدمات دقیق، قابل اعتماد و
                                    بر پایه تکنولوژی روز، همواره جزو اولویت‌های اصلی ماست. <span
                                        style="color:var(--second); font-weight:900;">Pickmap</span> یکی از ابزارهایی‌ست
                                    که با تمام توان توسعه داده‌ایم تا شما بتوانید با خیال راحت مسیر مهاجرتتان را مدیریت
                                    کنید.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Success Stories Section -->
        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5 position-relative">
                    <h2 class="section-title mb-2" style="position:relative; z-index:1;">داستان‌های موفقیت</h2>
                    <div
                        style="width:120px; height:18px; margin:0 auto; margin-top:-12px; z-index:0; position:relative;">
                        <svg width="120" height="18" viewBox="0 0 120 18" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 12 Q60 24 120 12" stroke="#ec7625" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <p class="section-desc mt-3">تجربه کاربران موفق ما در مسیر مهاجرت و دریافت ویزا</p>
                </div>
                <div class="row g-4 justify-content-center">
                    <div class="col-md-6 col-lg-4">
                        <a href="https://www.youtube.com/watch?v=ah4pcPbRi2M"
                           class="success-card-flat p-4 h-100 d-flex flex-column align-items-center text-center position-relative text-decoration-none"
                           style="background:#fff; border-radius:2rem; box-shadow:0 6px 32px #ec76252a; border:2px solid #fff; transition:box-shadow .22s, border .22s;">
                        <span
                            style="position:absolute; top:-28px; right:24px; background:linear-gradient(135deg,#ec7625 60%,#09344D 100%); border-radius:50%; width:54px; height:54px; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 12px #ec76252a;">
                            <svg width="28" height="28" viewBox="0 0 28 28" fill="none"><path
                                    d="M8 12c0-2.21 1.79-4 4-4s4 1.79 4 4-1.79 4-4 4v4" stroke="#fff" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                            <img src="{{ asset('assets/site/images/testi-1.jpg') }}"
                                 class="img-fluid rounded-4 mb-3 mt-3" alt="موفقیت 1"
                                 style="max-width:120px; box-shadow:0 2px 12px #09344d13;">
                            <h6 class="fw-bold mb-2" style="color:var(--first); font-size:1.13rem;">تجربه موفق دریافت
                                ویزا</h6>
                            <p class="small mb-0" style="color:#444; font-size:1.01rem; line-height:2;">کاربر ما با
                                استفاده از پیک‌مپ توانست در کمترین زمان ویزای خود را دریافت کند.</p>
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <a href="https://www.aparat.com/video/video/embed/videohash/k537p/vt/frame"
                           class="success-card-flat p-4 h-100 d-flex flex-column align-items-center text-center position-relative text-decoration-none"
                           style="background:#fff; border-radius:2rem; box-shadow:0 6px 32px #ec76252a; border:2px solid #fff; transition:box-shadow .22s, border .22s;">
                        <span
                            style="position:absolute; top:-28px; right:24px; background:linear-gradient(135deg,#ec7625 60%,#09344D 100%); border-radius:50%; width:54px; height:54px; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 12px #ec76252a;">
                            <svg width="28" height="28" viewBox="0 0 28 28" fill="none"><path
                                    d="M8 12c0-2.21 1.79-4 4-4s4 1.79 4 4-1.79 4-4 4v4" stroke="#fff" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                            <img src="{{ asset('assets/site/images/testi-2.jpg') }}"
                                 class="img-fluid rounded-4 mb-3 mt-3" alt="موفقیت 2"
                                 style="max-width:120px; box-shadow:0 2px 12px #09344d13;">
                            <h6 class="fw-bold mb-2" style="color:var(--first); font-size:1.13rem;">سمینارهای
                                پرمخاطب</h6>
                            <p class="small mb-0" style="color:#444; font-size:1.01rem; line-height:2;">برگزاری وبینارها
                                و سمینارهای تخصصی با حضور بیشترین تعداد شرکت‌کننده.</p>
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <a href="https://www.youtube.com/watch?v=ah4pcPbRi2M"
                           class="success-card-flat p-4 h-100 d-flex flex-column align-items-center text-center position-relative text-decoration-none"
                           style="background:#fff; border-radius:2rem; box-shadow:0 6px 32px #ec76252a; border:2px solid #fff; transition:box-shadow .22s, border .22s;">
                        <span
                            style="position:absolute; top:-28px; right:24px; background:linear-gradient(135deg,#ec7625 60%,#09344D 100%); border-radius:50%; width:54px; height:54px; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 12px #ec76252a;">
                            <svg width="28" height="28" viewBox="0 0 28 28" fill="none"><path
                                    d="M8 12c0-2.21 1.79-4 4-4s4 1.79 4 4-1.79 4-4 4v4" stroke="#fff" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                            <img src="{{ asset('assets/site/images/testi-3.jpg') }}"
                                 class="img-fluid rounded-4 mb-3 mt-3" alt="موفقیت 3"
                                 style="max-width:120px; box-shadow:0 2px 12px #09344d13;">
                            <h6 class="fw-bold mb-2" style="color:var(--first); font-size:1.13rem;">خدمات حرفه‌ای و
                                پیشرو</h6>
                            <p class="small mb-0" style="color:#444; font-size:1.01rem; line-height:2;">پیک‌مپ پیشرو در
                                ارائه خدمات حرفه‌ای و نوآورانه در حوزه مهاجرت و ویزا.</p>
                        </a>
                    </div>
                </div>
            </div>
        </section>


        <!-- Contact Us Section -->
        <section class="py-5 bg-white" id="pickmap_contact_us">
            <div class="container">
                <div class="row justify-content-center align-items-center">
                    <div class="col-lg-12">
                        <div
                            class="contactus-modern-box mx-auto p-5 p-md-5 d-flex flex-column flex-md-row align-items-center gap-5"
                            style="background:#fff; border-radius:2.7rem; box-shadow:0 4px 32px #09344d13; position:relative; overflow:hidden;">
                            <div class="flex-shrink-0 mb-3 mb-md-0 text-center" style="z-index:1;">
                                <!-- آیکون چت مدرن -->
                                <div
                                    style="width:90px; height:90px; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#ec7625 0%,#09344D 100%); border-radius:50%; box-shadow:0 2px 16px #ec76252a;padding:10px">
                                    <img src="{{ asset('assets/images/icon/android-icon-192x192.png') }}"
                                         style="    filter: grayscale(100%) brightness(100);" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 " style="z-index:1;">
                                <h3 class="fw-bold mb-2"
                                    style="color:var(--first); font-size:1.5rem; letter-spacing:-0.5px;">ارتباط سریع با
                                    تیم ویزاپیک</h3>
                                <p class="mb-4" style="font-size:1.13rem; color:#222; line-height:2.1;">سوال داری یا
                                    نیاز به مشاوره داری؟ تیم ما همیشه آماده پاسخگویی و راهنمایی توست! روی دکمه زیر کلیک
                                    کن و با ما در ارتباط باش.</p>
                                <a href="https://visapick.com/fa/%D8%AF%D8%B1%D8%A8%D8%A7%D8%B1%D9%87-%D9%88%DB%8C%D8%B2%D8%A7%D9%BE%DB%8C%DA%A9/contact-us/"
                                   target="_blank"
                                   class="contactus-modern-btn d-inline-flex align-items-center justify-content-center"
                                   style="font-size:1.13rem; font-weight:900; padding:1rem 2.5rem; border-radius:2.5rem; background:linear-gradient(90deg, #ec7625 0%, #09344D 100%); color:#fff; box-shadow:0 6px 32px #ec76253a; border:none; transition:all .18s; gap:0.7rem; text-decoration:none !important;">
                                <span
                                    style="display:inline-block; animation:ctaArrow 1.2s infinite alternate cubic-bezier(.4,0,.6,1);">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12"
                                                                                                        r="12"
                                                                                                        fill="#fff"
                                                                                                        fill-opacity="0.13"/><path
                                            d="M8 12h7m0 0-3-3m3 3-3 3" stroke="#fff" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                                    ارتباط با ما
                                </a>
                            </div>
                            <!-- افکت پس‌زمینه مدرن -->
                            <div
                                style="position:absolute; left:-60px; bottom:-60px; width:180px; height:180px; background:radial-gradient(circle, #ec7625 0%, #fff0 80%); opacity:0.18; z-index:0;"></div>
                            <div
                                style="position:absolute; right:-40px; top:-40px; width:120px; height:120px; background:radial-gradient(circle, #09344D 0%, #fff0 80%); opacity:0.13; z-index:0;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


    </main>

    <!-- Video Modal -->
    <div id="pickmapVideoModal"
         style="display:none; position:fixed; z-index:9999; top:0; left:0; width:100vw; height:100vh; background:rgba(20,30,40,0.88); align-items:center; justify-content:center;">
        <div
            style="max-width:90vw; max-height:90vh; background:#fff; border-radius:1.5rem; box-shadow:0 8px 48px #09344d33; position:relative; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:1.5rem;">
            <button onclick="close_video()" aria-label="بستن"
                    style="position:absolute; top:1rem; left:1rem; background:rgba(0,0,0,0.08); border:none; border-radius:50%; width:38px; height:38px; display:flex; align-items:center; justify-content:center; font-size:1.7rem; color:#09344D; cursor:pointer; z-index:2;">
                &times;
            </button>
            <video id="pickmapVideo" controls
                   style="max-width:80vw; max-height:70vh; border-radius:1rem; background:#000;">
                <source src="{{ asset('/assets/video/pickmap.m4v') }}" type="video/mp4">
                مرورگر شما از پخش ویدیو پشتیبانی نمی‌کند.
            </video>
        </div>
    </div>

@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        new Swiper('.pickmap-swiper', {
            slidesPerView: 1.3,
            spaceBetween: 32,
            centeredSlides: true,
            loop: true,
            grabCursor: true,
            pagination: {el: '.swiper-pagination', clickable: true},
            navigation: {nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev'},
            breakpoints: {
                768: {slidesPerView: 2.2},
                1200: {slidesPerView: 3}
            }
        });
    </script>
    <script>
        function show_video() {
            document.getElementById('pickmapVideoModal').style.display = 'flex';
            var vid = document.getElementById('pickmapVideo');
            vid.currentTime = 0;
            setTimeout(function () {
                try {
                    vid.play();
                } catch (e) { /* ignore play error */
                }
            }, 120);
        }

        function close_video() {
            document.getElementById('pickmapVideoModal').style.display = 'none';
            var vid = document.getElementById('pickmapVideo');
            vid.pause();
        }

        // بستن با کلیک بیرون مدال
        document.addEventListener('click', function (e) {
            var modal = document.getElementById('pickmapVideoModal');
            var videoBox = modal && modal.querySelector('div');
            if (modal && modal.style.display === 'flex' && !videoBox.contains(e.target) && e.target !== document.querySelector('.video-play-btn')) {
                close_video();
            }
        });
        // جلوگیری از اسکرول بک‌گراند هنگام باز بودن مدال
        const modal = document.getElementById('pickmapVideoModal');
        if (modal) {
            modal.addEventListener('wheel', function (e) {
                e.stopPropagation();
            }, {passive: false});
        }
    </script>
@endpush



