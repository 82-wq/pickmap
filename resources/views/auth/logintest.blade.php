<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>{{ __("Log In") }} | Visapickmap</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- App favicon -->
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('assets/images/icon/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('assets/images/icon/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('assets/images/icon/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/images/icon/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('assets/images/icon/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('assets/images/icon/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('assets/images/icon/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('assets/images/icon/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/icon/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192"  href="{{ asset('assets/images/icon/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/icon//favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('assets/images/icon/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/icon/favicon-16x16.png') }}">

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ asset('img/icon/ms-icon-144x144.png') }}">
    <meta name="theme-color" content="#ffffff">

    <link href="{{asset('assets/panel/css/default/bootstrap.min.css')}}" rel="stylesheet" type="text/css" id="bs-default-stylesheet"/>
    <link href="{{asset('assets/panel/css/default/app.min.css')}} " rel="stylesheet" type="text/css" id="app-default-stylesheet"/>
    <link href="{{asset('assets/panel/css/default/bootstrap-dark.min.css')}} " rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled/>
    <link href="{{asset('assets/panel/css/default/app-dark.min.css')}} " rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled/>


    {!! htmlScriptTagJsApi()  !!}

    <style>
        #MyLoading{
            z-index: 100000;
            background: #ffffffed;
            height: 100%;
            position: absolute;
            width: 100%;
            display: block;
            top: 0;
            padding: 15px 0;
        }
        #MyLoading p{
            text-align: center;
            padding: 5px;
            font-size: 16px;
            font-weight: 600;
        }
        #MyLoading img{
            display: block;
            margin: auto;
            border-radius: 100%;
        }
    </style>
</head>

<body class="loading auth-fluid-pages pb-0">

    <div class="auth-fluid">
        <!--Auth fluid left content -->
        <div class="auth-fluid-form-box">
            <div class="align-items-center d-flex h-100">
                <div class="card-body">

                    <!-- Logo -->
                    <div class="auth-brand text-center text-lg-start">
                        <div class="auth-logo">
                            <a href="{{ url('/') }}" class="logo logo-dark text-center">
                                <span class="logo-lg">
                                    <img src="{{asset('assets/images/logo-dark.png')}}" alt="" height="60">
                                </span>
                            </a>

                            <a href="{{ url('/') }}" class="logo logo-light text-center">
                                <span class="logo-lg">
                                    <img src="{{asset('assets/images/logo-light.png')}}" alt="" height="60">
                                </span>
                            </a>
                        </div>
                    </div>


                    <h4 class="mt-0">Sign In</h4>
                    <p class="text-muted mb-4">Enter your email address and password to access account.</p>

                    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>
                    <br>@endif
                    @if(session('status'))<div class=" alert alert-success">{{ session('status') }}
                    </div>
                    <br>@endif

                    @if (sizeof($errors) > 0)
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li class="text-danger">{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <form method="POST" class="position-relative" id="loginForm" action="{{ route('login') }}?_t=%{{ hash('sha256', rand(11111,99999)) }}%">
                        @csrf
                        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response" value="">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input class="form-control" name="email" type="email" id="email" required="" placeholder="Enter your email">
                        </div>
                        <div class="mb-3">
                            <a href="#" class="text-muted float-end"><small>Forgot your password?</small></a>
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password">
                                <div class="input-group-text" data-password="false">
                                    <span class="password-eye"></span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember" value="{{ true }}">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                        </div>

                        <div id="sectionSubmit" class="d-none">
                            <div class="mb-3">
                                <label for="sms_verification_code" class="form-label">
                                    Verification code
                                    <span style="padding: 5px 0px 0px;color: red;" id="countdownSection" class="d-none">
                                        <span id="countdown">120 second</span>
                                        <a href="javascript:void(0)" class="d-none" id="resendSMSCode" onclick="SMSVerification()">
                                            Send code again? Click here
                                        </a>
                                    </span>
                                </label>
                                <input class="form-control" name="sms_verification_code" type="number" id="sms_verification_code" required="" minlength="6" maxlength="6" max="999999" placeholder="Enter verification code">

                            </div>

                            <div class="text-center d-grid ">
                                <button class="btn btn-primary g-recaptcha"
                                        data-sitekey="6LfVIkoqAAAAAM_PMWm85BMa7EqgZeCsUCjojQ-l"
                                        data-callback='loginFormSubmit'
                                        data-action='submit'
                                        onclick="loginFormSubmit()"
                                        type="submit">Log In
                                    <span class="loadingLogin d-none"><x-spinner-15px color="text-white"/></span>
                                </button>
                            </div>

                        </div>
                        <span class="text-danger text-center" id="alertResponse"></span>
                        <div class="text-center d-grid" id="btnSMSVerification">
                            <button class="btn btn-primary  g-recaptcha"
                                    data-sitekey="6LfVIkoqAAAAAM_PMWm85BMa7EqgZeCsUCjojQ-l"
                                    data-callback='SMSVerification'
                                    onclick="SMSVerification()"
                                    data-action='submit'
                                    type="button">Send SMS
                                <span class="loadingSendSMS d-none"><x-spinner-15px color="text-white"/></span>
                            </button>
                        </div>

                        <div id="MyLoading" class="">
                            <img src="{{ asset('/assets/images/sec-loading-2.gif') }}" alt="">
                            <p>Check your connection ...</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="auth-fluid-right text-center">
            <div class="auth-user-testimonial">
                <img src="{{ asset('assets/images/VisaPick_blackwhite_logo_02.png') }}" alt="">
            </div>
        </div>
    </div>

</body>
</html>
<script src="{{asset('assets/panel/js/vendor.min.js')}}"></script>
<script src="{{asset('assets/panel/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>
<script src="{{ asset('assets/panel/js/app.min.js')}}"></script>
<script src="https://www.google.com/recaptcha/api.js?render=6LfVIkoqAAAAAM_PMWm85BMa7EqgZeCsUCjojQ-l"
        integrity="sha384-oqVuAfXRKap7fdgcCY5uykM6+R9GqQ8K/uxy9rx7HNQlGYl1kPzQho1wx4JwY8wC"
        crossorigin="anonymous"></script>
<script>

    const countdownElement = document.getElementById('countdown');
    let timeLeft = 120; // second
    let ReCToken = ''; // second
    $(document).ready(function (){
        getToken();
    })
    function getToken() {
        // e.preventDefault();
        grecaptcha.ready(function() {
            grecaptcha.execute('6LfVIkoqAAAAAM_PMWm85BMa7EqgZeCsUCjojQ-l', {action: 'submit'}).then(function(token) {
                ReCToken = token;
                if(token){
                    $("input#g-recaptcha-response").val(token)
                    $("#MyLoading").fadeOut();
                }else{
                    $("#MyLoading").html(`<img src="/assets/images/danger-1.gif" alt=""><p class="text-danger">Your connection not safe!</p>`)
                }
            });
        });
    }
    function loginFormSubmit(){
        $(".loadingLogin").removeClass('d-none');
        $("#loginForm").submit();
        delayToRun(function (){
            $(".loadingLogin").addClass('d-none');
        },5000)
    }
    function SMSVerification(){
        $("#alertResponse").html('');
        let data = new FormData();
        data.append('_token', '{{ csrf_token() }}');
        data?.append('_method', "POST");
        data.append('email', $("#email").val());
        data.append('password', $("#password").val());
        data.append('g-recaptcha-response', ReCToken);
        $(".loadingSendSMS").removeClass('d-none');
        $.ajax({
            type: "POST",
            url: "{{ url('/login-sms-verification') }}",
            data: data,
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            dataType: "json",
            success: function(response){
                $(".loadingSendSMS").addClass('d-none');
                $("#sectionSubmit").removeClass('d-none');
                $("#btnSMSVerification").addClass('d-none');
                if(!response?.errors){
                    $("#alertResponse").html(response?.message);
                    // $("#sectionSubmit").addClass('d-none');
                    $("#countdownSection").addClass('d-none');
                }
                if(response?.data){
                    $("#alertResponse").html('');
                    $("#countdownSection").removeClass('d-none');
                    $('#resendSMSCode').addClass('d-none');
                    clearInterval(countdown);
                    timeLeft = 120
                    countdown();
                    getToken();
                }
            },
            error: function (data) {
                $("#countdownSection").addClass('d-none');
                $("#alertResponse").html(data?.responseJSON?.message);
                $("#sectionSubmit").removeClass('d-none');
                $("#btnSMSVerification").addClass('d-none');
                $(".loadingSendSMS").addClass('d-none');
                // $.each(data.responseJSON.errors, function (key, value) {
                //     $("#alertResponse").html(data?.message);
                // });
            },

        });
    }
    function countdown(){
        const countdown = setInterval(() => {
            if (timeLeft <= 0) {
                clearInterval(countdown);
                countdownElement.innerText = "TIME'S UP!";
                $('#resendSMSCode').removeClass('d-none');
            } else {
                countdownElement.innerText = timeLeft + ' second';
                timeLeft -= 1; // Decrease the time left by 1 second
                $('#resendSMSCode').addClass('d-none');

            }
        }, 1000);
    }
    (function() {
        const isDevToolsOpen = () => {
            const threshold = 160; // Threshold for console open detection
            const widthDiff = window.outerWidth - window.innerWidth > threshold;
            const heightDiff = window.outerHeight - window.innerHeight > threshold;

            return widthDiff || heightDiff;
        };

        const checkDevTools = setInterval(() => {
            if (isDevToolsOpen()) {
                // alert("Developer tools detected! You are not allowed to inspect this page.");
                {{--localStorage.clear();--}}
                {{--sessionStorage.clear();--}}
                {{--let data = new FormData();--}}
                {{--data.append('_token', '{{ csrf_token() }}');--}}
                {{--data?.append('_method', "POST");--}}
                {{--$.ajax({--}}
                {{--    url:'/block-ip',--}}
                {{--    type: "post",--}}
                {{--    data: data,--}}
                {{--    processData: false,--}}
                {{--    contentType: false,--}}
                {{--    success: function(response){--}}

                {{--        // window.location.href = '/';--}}
                {{--    },--}}
                {{--})--}}
            }
        }, 1000);

        // Clean up the interval if the page is closed
        window.addEventListener('beforeunload', () => {
            clearInterval(checkDevTools);
        });
    })();
</script>
