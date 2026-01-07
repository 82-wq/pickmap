@extends('layouts.site.site')

@section('title', __(config('app.name')))

@section('head')
    <meta name="title" content="پیک‌مپ : اپلیکشن یکپارچه‌سازی اطلاعات و مدیریت پرونده‌های بیزینسی">
    <meta name="description" content="با استفاده از این اپلیکیشن، تمام نیازهای کاربران جهت دریافت ویزا به‌صورت یکپارچه در یک مکان نگه‌داری می‌شود و کاربر در جریان تمام امور انجام شده در مورد پرونده خود قرار می‌گیرد.">
    <meta name="robots" content="index">
    <meta name="googlebot" content="index">
    <meta name="robots" content="index">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:locale" content="fa_IR">
    <meta property="og:type" content="website">
    <meta property="og:title" content="پیک‌مپ : اپلیکشن یکپارچه‌سازی اطلاعات و مدیریت پرونده‌های بیزینسی">
    <meta property="og:description" content="با استفاده از این اپلیکیشن، تمام نیازهای کاربران جهت دریافت ویزا به‌صورت یکپارچه در یک مکان نگه‌داری می‌شود و کاربر در جریان تمام امور انجام شده در مورد پرونده خود قرار می‌گیرد. ">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="پیک‌مپ">
    <meta property="og:image" content="https://visapick.com/fa/wp-content/uploads/2017/05/visapick-slider01-13.jpg">
    <meta property="icon" content="https://visapick.com/fa/wp-content/uploads/2017/05/visapick-slider01-13.jpg">
    <meta property="og:image:secure_url" content="https://visapick.com/fa/wp-content/uploads/2017/05/visapick-slider01-13.jpg">
    <meta property="og:image:width" content="300">
    <meta property="og:image:height" content="300">
    <meta property="og:image:alt" content="پیک‌مپ : اپلیکشن یکپارچه‌سازی اطلاعات و مدیریت پرونده‌های بیزینسی">
    <meta property="og:image:type" content="image/jpeg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="پیک‌مپ : اپلیکشن یکپارچه‌سازی اطلاعات و مدیریت پرونده‌های بیزینسی">
    <meta name="twitter:description" content="با استفاده از این اپلیکیشن، تمام نیازهای کاربران جهت دریافت ویزا به‌صورت یکپارچه در یک مکان نگه‌داری می‌شود و کاربر در جریان تمام امور انجام شده در مورد پرونده خود قرار می‌گیرد.">
    <meta name="twitter:site" content="@visapickmap">
    <meta name="twitter:creator" content="@visapickmap">
    <meta name="twitter:image" content="https://visapick.com/fa/wp-content/uploads/2017/05/visapick-slider01-13.jpg">

    {{--no robots--}}
    <meta name="robots" content="noindex" />
    <meta name="googlebot" content="noindex" />
    <meta name="googlebot-news" content="noindex" />
    <meta name="slurp" content="noindex" />
    <meta name="msnbot" content="noindex" />

    <style>
        .btn-success {
            color: #fff;
            background-color: #0a354d;
            border-color: #0a354d;
        }

        .btn-warning {
            color: #fff;
            background-color: #ec7829;
            border-color: #ec7829;
        }

        .container {
            height: auto !important;
        }
        .app-carousel-inner{
            padding: 108px 100px;
        }
        @media screen AND (max-width: 600px) {
            .app-carousel-inner{
                padding: 25px 25px !important;
            }
        }
        #section-header-img{
            animation: move 5s infinite;
        }
        @keyframes move {
            0% {
                transform: rotate3d(1, 1, -1, 0deg);
            }
            50% {
                transform: rotate3d(1, 5, -2, 5deg);
            }
            100% {
                transform: rotate3d(1, 1, -1, 0deg);
            }
        }
        .app-dl{
            transition: all 0.5s ease;
            /*border: 2px solid transparent;*/
            overflow: hidden;
            border-radius: 10px;

        }
        .app-dl:hover{
            transform: scale(1.1);
            z-index: 10000;
            /*border: 2px solid #fff;*/
            box-shadow: 0px 0px 15px 5px #18181842;

        }

    </style>
@endsection

@section('content')

    <main class="main-content" id="pickmap_product_introduction">

        <div class="header h-fullscreen " id="pickmap_welcome" style="     padding: 12% 0;">
            <div class="container">
                <div class="row align-items-center h-100">
                    <div class="col-lg-5 text-right">
                        <h2 class="fw-600 aos-init aos-animate font-35 pt-sm-1 pt-4"
                            data-aos="fade-up"
                            data-aos-duration="100">
                            <span class="text-warning">
                                یکپـارچـه‌سـازی
                            </span>
                            اطلاعـات و
                            <br>
                            <span class="text-info ">
                                مدیریت
                            </span>
                            پرونده‌های بیزینسی
                        </h2>
                        <p class="lead mt-5 mb-8 aos-init aos-animate" data-aos="fade-up" data-aos-duration="200">
                            اولین اپلیکیشن مدیریت و یکپارچه‌سازی پرونده‌های ویزای بیزینسی در جهان، جهت انجام تمام امور
                            مربوط به دریافت ویزای بیزینسی. با قابلیت یادآوری برای انجام به‌موقع کارها برای کلاینت و وکیل
                            مهاجرت
                        </p>
                        <div class=" d-flex ">
                           <div class="col-sm-6 col-6 px-0 d-none">
                               <a href="https://play.google.com/store/apps/details?id=com.visapick.app" class="p-1 d-flex align-content-stretch">
                                   <img src="{{asset('assets/site/images/dd1.png')}}"
                                        class="w-100 d-inline-block app-dl"
                                        alt="دانلود اپلیکیشن پیک‌مپ برای اندروید با لینک مستقیم">
                               </a>
                           </div>
                           <div class="col-sm-6 col-6 px-0 d-none">
                               <a href="https://sibche.com/applications/pickmap-1" target="_blank" class="p-1 d-flex align-content-stretch">
                                   <img src="{{asset('assets/site/images/dd2.png')}}"
                                        class="w-100 d-inline-block app-dl"
                                        alt="دانلود اپلیکیشن پیک‌مپ برای ios از سیبچه">
                               </a>
                           </div>
                        </div>

                        <div class="d-flex mb-sm-0 mb-5">

                            <div class="col-sm-6 col-6 px-0">
                                <a href="https://app.visapickmap.com" class="p-1 d-flex align-content-stretch">
                                    <img src="{{asset('assets/site/images/dd3.png')}}"
                                         class="w-100 d-inline-block app-dl"
                                         alt="اپلیکیشن پیک‌مپ برای PWA">
                                </a>
                            </div>
                            <div class="col-sm-6 col-6 px-0 d-none">
                                <a href="https://cafebazaar.ir/app/com.visapick.app" class="p-1 d-flex align-content-stretch">
                                    <img src="{{asset('assets/site/images/badge-new.png')}}"
                                         class="w-100 d-inline-block app-dl"
                                         alt="اپلیکیشن پیک‌مپ دانلود از بازار برای اندروید">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7 d-block aos-init aos-animate" data-aos="fade-up" data-aos-duration="200">
                        <img src="{{ asset('assets/site/images/VisaPickMap-ship.gif') }}" id="section-header-img" alt="پیک‌مپ  اپلیکشن یکپارچه‌سازی اطلاعات و مدیریت پرونده‌های بیزینسی" data-aos="fade-up" class="aos-init aos-animate">
                    </div>
                </div>
            </div>
        </div>

        <section class="section py-4 " id="pickmap_help">
            <div class="container">
                <div class="section-header pt-sm-0 pt-7">
                    <h2 data-aos="fade-up" data-aos-duration="500" class="pt-sm-0 pt-7">
                        راهنمای استفاده
                    </h2>
                </div>


                <div class="row ">
                    <div class="col-md-7 pt-60 m-auto" data-aos="fade-up" data-aos-duration="700">
                        <p class="d-flex align-items-center justify-content-between">
                            <span>
                            راهنمای دانلود و نصب اپلیکیشن پیک‌مپ در اندروید و  IOS
                            </span>
                            <a class="btn btn-success btn-sm d-inline-block mx-2" href="{{  asset('assets/pdf/install-app.pdf') }}">
                                    <span class="d-inline-block font-14 text-center">
                                       دانلود راهنما
                                    </span>
                            </a>
                        </p>
                        <p class="d-flex align-items-center justify-content-between">
                            <span>
                                راهنمای به‌روز رسانی اپلیکیشن در IOS
                            </span>
                            <span>

                                <a class="btn btn-success btn-sm  d-inline-block mx-2" href="{{ asset('assets/pdf/safari-clear-cache.pdf') }}">
                                    <span class="d-inline-block font-14 text-center">
                                       دانلود راهنما
                                    </span>
                            </a>

                            </span>
                        </p>
                        <p class="d-flex align-items-center justify-content-between">
                           <span>
                                راهنمای اسکن مدارک توسط اپلیکیشن CamScanner
                           </span>
                            <span>

                            <a class="btn btn-warning btn-sm  d-inline-block " href="https://www.camscanner.com/download">
                                    <span class="d-inline-block font-14 text-center">
                                       دانلود CamScanner
                                    </span>
                            </a>
                                <a class="btn btn-success btn-sm d-inline-block mx-2"
                                   href="{{ asset('assets/pdf/Cam_Scanner.pdf') }}">
                                    <span class=" d-inline-block font-14 text-center">
                                       دانلود راهنما
                                    </span>
                            </a>
                            </span>
                        </p>

                        <p class="d-flex align-items-center justify-content-between">
                           <span>
                               فشرده‌سازی آنلاین فایل
                           </span>
                            <span>

                            <a class="btn btn-warning btn-sm  d-inline-block " href="https://compressor.io/">
                                    <span class="d-inline-block font-14 text-center">
                                       ورود به سایت
                                    </span>
                            </a>
                            </span>
                        </p>
                    </div>

                </div>

            </div>
        </section>

        <section class="section" id="pickmap_about_product">
            <div class="container">
                <div class="section-header">
                    <h2 data-aos="fade-up" data-aos-duration="500">
                        تمام نیازهای کاربر در یک اپلیکیشن
                    </h2>
                    <hr>
                    <p class="lead" data-aos="fade-up" data-aos-duration="700">
                        با استفاده از این اپلیکیشن، تمام نیازهای کاربران جهت دریافت ویزا به صورت یکپارچه در یک مکان نگه
                        داری می‌شود و کاربر در جریان تمام امور انجام شده در مورد پرونده خود قرار می‌گیرد.
                        با استفاده از این اپلیکیشن شانس دریافت ویزای بیزینسی شما بیشتر خواهد شد.
                    </p>
                </div>


                <div class="row ">

                    <section class="container pt-60 m-auto" id="pickmap_image_gallery" style="direction: ltr">
                        <div class="app-scrin-inner">
                            <div class="app-carousel-inner pb-8 pt-0">
                                <div class="app-carousel owl-carousel owl-loaded owl-drag">
                                    <div class="owl-stage-outer">
                                        <div class="owl-stage" style="transition: all 0.25s ease 0s; width: 4840px; transform: translate3d(-2640px, 0px, 0px);">
                                            <div class="owl-item active">
                                                <div class="single-app-image ">
                                                    <img src="{{ asset('assets/site/images/Bazar01.jpg') }}"
                                                         class="border-radius-15rem overflow-hidden"
                                                         data-rjs="2" alt="">
                                                </div>
                                            </div>
                                            <div class="owl-item active">
                                                <div class="single-app-image">
                                                    <img src="{{ asset('assets/site/images/Bazar02.jpg') }}"
                                                         class="border-radius-15rem overflow-hidden" data-rjs="2" alt="">
                                                </div>
                                            </div>
                                            <div class="owl-item active">
                                                <div class="single-app-image">
                                                    <img src="{{ asset('assets/site/images/Bazar03.jpg') }}"
                                                         class="border-radius-15rem overflow-hidden" data-rjs="2" alt="">
                                                </div>
                                            </div>
                                            <div class="owl-item">
                                                <div class="single-app-image">
                                                    <img src="{{ asset('assets/site/images/Bazar04.jpg') }}"
                                                         class="border-radius-15rem overflow-hidden" data-rjs="2" alt="">
                                                </div>
                                            </div>
                                            <div class="owl-item">
                                                <div class="single-app-image">
                                                    <img src="{{ asset('assets/site/images/Bazar05.jpg') }}"
                                                         class="border-radius-15rem overflow-hidden" data-rjs="2" alt="">
                                                </div>
                                            </div>
                                            <div class="owl-item center">
                                                <div class="single-app-image">
                                                    <img src="{{ asset('assets/site/images/Bazar06.jpg') }}"
                                                         class="border-radius-15rem overflow-hidden" data-rjs="2" alt="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </section>


                    <div class="container">
                        <div class="section-header" id="pickmap_possibilities">
                            <h2 data-aos="fade-up" data-aos-duration="500">
                                برخی از امکانات اپلیکیشن
                            </h2>
                            <hr>
                        </div>
                    </div>


                    <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-duration="2000">
                        <div class="media">
                            <div class="lead-6 line-height-1 text-lighter w-25px mx-1">
                                <img src="{{asset('assets/site/images/execution.svg')}}" alt="پیک‌مپ مراحل اجرایی">
                            </div>
                            <div class="media-body text-right">
                                <h5>مراحل اجرایی</h5>
                                <p>
                                    تمام مواردی که کلاینت برای دریافت ویزا نیاز به انجام دادن ‌آن‌ها دارد، به ترتیب و با
                                    جزییات کامل در یک لیست تفکیک شده در اختیار او قرار می‌گیرد. </p>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-duration="2200">
                        <div class="media">
                            <div class="lead-6 line-height-1 text-lighter w-25px mx-1">
                                <img src="{{asset('assets/site/images/finance.svg')}}" alt="پیک‌مپ امور مالی">
                            </div>
                            <div class="media-body text-right">
                                <h5>امور مالی</h5>
                                <p>
                                    پرداخت هزینه‌ها و مدیریت اقساط و فیش‌های واریزی به صورت یکپارچه داخل اپلیکیشن انجام
                                    می‌شود و یه سادگی تمام مسائل مالی مربوط به ویزا مدیریت می‌شود.
                                </p>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-duration="2400">
                        <div class="media">
                            <div class="lead-6 line-height-1 text-lighter w-25px mx-1">
                                <img src="{{asset('assets/site/images/advisor.svg')}}" alt="پیک‌مپ مشاور بیزینس">
                            </div>
                            <div class="media-body text-right">
                                <h5>مشاور بیزینس</h5>
                                <p>
                                    نکات مهم در جلساتی که با مشاور بیزینس برگزار می‌شود داخل اپلیکیشن ثبت شده و وکیل
                                    مهاجرتی به سادگی در جریان این اطلاعات قرار می‌گیرد.
                                </p>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-duration="2600">
                        <div class="media">
                            <div class="lead-6 line-height-1 text-lighter w-25px mx-1">
                                <img src="{{asset('assets/site/images/notif.svg')}}" alt="پیک‌مپ یادآوری‌ها">
                            </div>
                            <div class="media-body text-right">
                                <h5>یادآوری‌ها</h5>
                                <p>
                                    قابلیت تنظیم یادآوری برای تاریخ‌های مهم پروسه ویزا و دریافت پیام‌های یادآوری برای
                                    تمام وقایع مرتبط با ویزا

                                </p>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-duration="2800">
                        <div class="media">
                            <div class="lead-6 line-height-1 text-lighter w-25px mx-1">
                                <img src="{{asset('assets/site/images/lawyer.svg')}}" alt="پیک‌مپ ارتباط با وکیل">
                            </div>
                            <div class="media-body text-right">
                                <h5>ارتباط با وکیل</h5>
                                <p>
                                    به راحتی می‌توانید از طریق اپلیکیشن پیک‌مپ با وکیل، مشاور بیزینس و تیم مالی شرکت و
                                    یا مسئول پرونده خود تماس گرفته و یا پیام ارسال کنید.

                                </p>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-duration="3000">
                        <div class="media">
                            <div class="lead-6 line-height-1 text-lighter w-25px mx-1">
                                <img src="{{asset('assets/site/images/finance.svg')}}" alt="پیک‌مپ اطلاعات پرونده">
                            </div>
                            <div class="media-body text-right">
                                <h5>اطلاعات پرونده</h5>
                                <p>
                                    تمام جزییات پرونده و سایر اطلاعات مورد نیاز داخل اپلیکیشن برای شما قرار داده شده
                                    است. تنها کافی است این اپلیکیشن روی گوشی شما نصب باشد تا همیشه پرونده را همراه خود
                                    داشته باشید.

                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>


        <section class="app-video" style="background-image: url('{{ asset('assets/site/images/Banner.jpg') }}');">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="theme-video-wrap">
                            <a href="javascript:void(0);" class="video-btn d-flex justify-content-around align-content-around" onclick="show_video();">
                                <i class="ion-ios-play text-secondary font-75 m-auto d-flex"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="section bg-gray overflow-hidden" id="pickmap_contact_us">
            <div class="container">
                <div class="row">

                    <div class="col-md-6 align-self-center text-right" data-aos="fade-up" data-aos-duration="200">
                        <h2>
                            ویزای بیزینسی در دستان شماست
                        </h2><br>
                        <p>
                            برای دریافت ویزای بیزینسی استرالیا و اقامت در کشور زیبای استرالیا کافی است همین امروز اقدام
                            کنید و با کمک متخصصان ویزاپیک اقامت استرالیا را دریافت کنید. </p>
                        <br>
                        <a class="btn btn-lg btn-round btn-primary shadow-3" href="tel:+989392368116 ">با ما ارتباط
                            بگیرید</a>

                    </div>

                    <div class="col-md-5 mx-auto text-center mt-8 mt-md-0">
                        <img src="{{ asset('assets/site/images/mmmmm111.png') }}"
                             alt="پیک‌مپ ارتباط با ما" data-aos-duration="2000" data-aos="fade-up">
                    </div>

                </div>
            </div>
        </section>


        <section class="section py-7 " style="background-color: #8ea6e6">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-9">
                        <h4 class="mb-0 text-white text-right">
                            هنوز مطمئن نیستی؟ فرم ارزیابی رو پر کن و شانست رو امتحان کن
                        </h4>
                    </div>

                    <div class="col-md-3 text-left">
                        <a class="btn btn-lg btn-round btn-light" href="https://visapick.com/fa/business-enquiry-form/">
                            فرم
                            ارزیابی رایگان
                        </a>
                    </div>
                </div>
            </div>
        </section>


        <section class="section bg-gray " id="pickmap_success">
            <div class="container text-center">
                <header class="section-header">
                    <h2>موفقیت‌های ویزاپیک
                    </h2>
                    <hr>
                    <p class="lead">
                        ما از اپلیکیشن خود بسیار هیجان زده هستیم و به آن افتخار می‌کنیم. پیک‌مپ تنها یکی از موفقیت‌ها و
                        دست‌آوردهای ویزاپیک است.
                    </p>
                </header>


                <div class="row gap-y">

                    <div class="col-lg-4 transition_25 success_item">
                        <div class="video-btn-wrapper">
                            <img class="shadow-2 rounded"
                                 src="{{ asset('assets/site/images/testi-1.jpg') }}"
                                 alt="پیک‌مپ تجربه موفق دریافت ویزا">
                            <a class="btn btn-glass btn-circle btn-light" href="https://www.youtube.com/watch?v=ah4pcPbRi2M" data-provide="lightbox"><i class="fa fa-play"></i></a>
                        </div>
                        <br>
                        <h6><a href="#">تجربه‌های موفق بسیار در دریافت ویزا</a></h6>
                    </div>


                    <div class="col-lg-4 transition_25 success_item">
                        <div class="video-btn-wrapper">
                            <img class="shadow-2 rounded" src="{{ asset('assets/site/images/testi-2.jpg') }}" alt="پیک‌مپ تجربه موفق دریافت ویزا">
                            <a class="btn btn-glass btn-circle btn-light" href="https://www.aparat.com/video/video/embed/videohash/k537p/vt/frame" data-provide="lightbox"><i class="fa fa-play"></i></a>
                        </div>
                        <br>
                        <h6><a href="#">برگزاری سمینارها و وبینارهای کاربردی با بیشترین تعداد شرکت‌کننده</a></h6>
                    </div>


                    <div class="col-lg-4 transition_25 success_item">
                        <div class="video-btn-wrapper">
                            <img class="shadow-2 rounded" src="{{ asset('assets/site/images/testi-3.jpg') }}" alt="پیک‌مپ تجربه موفق دریافت ویزا">
                            <a class="btn btn-glass btn-circle btn-light" href="https://www.youtube.com/watch?v=ah4pcPbRi2M" data-provide="lightbox"><i class="fa fa-play"></i></a>
                        </div>
                        <br>
                        <h6><a href="#">پیشرو در ارائه خدمات حرفه‌ای در زمینه ویزا</a></h6>
                    </div>

                </div>


                <div class="text-center mt-7">
                    <a class="btn btn-outline-primary px-7" href="https://visapick.com/fa/%D8%AF%D8%B1%D8%A8%D8%A7%D8%B1%D9%87-%D9%88%DB%8C%D8%B2%D8%A7%D9%BE%DB%8C%DA%A9/">مشاهده
                        همه</a>
                </div>

            </div>
        </section>


        <section class="section py-7 ">
            <div class="container">
                <div class="row gap-y align-items-center">
                    <div class="col-md-6 text-right">
                        <h3>
                            عضو خانواده بزرگ ویزاپیک شوید </h3>
                        <p>خبرها رو زودتر از هر منبع خبری دیگری دریافت کنید</p>
                    </div>

                    <div class="col-md-auto ml-auto text-left">
                        <form class="form-inline">
                            <div class="form-group">
                                <input type="text" class="form-control w-250 mb-2 mr-sm-2" placeholder="آدرس ایمیل"/>
                            </div>
                            <button type="submit" class="btn btn-lg btn-primary mb-2">عضویت</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

    </main>




    <div class="modal fade" id="videoModalCenter" tabindex="1" role="dialog" aria-labelledby="videoModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content" style="background: transparent !important;">
                <div class="modal-body" style="background: transparent !important;">
                    <div class="mx-auto" id="pickmap_video">
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection


