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


                    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>
                    <br>@endif
                    @if(session('success'))<div class=" alert alert-success">{{ session('success') }}
                    </div>
                    <br>@endif

                    @if (sizeof($errors) > 0)
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li class="text-danger">{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="d-none success_send"><div class="alert alert-success">{{ __("Your password change successfully") }}</div></div>

                    <form method="POST" id="ResetPassword" class="position-relative" action="{{ route('password.update') }}">
                    @csrf
                        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response" value="">

                    <!-- Password Reset Token -->
                        <input type="hidden" name="token" value="{{ $request->route('token') }}">

                        <div class="mb-3">
                            <label for="emailaddress" class="form-label">Email address</label>
                            <input class="form-control" autocomplete="false" type="email" name="email" id="emailaddress" required placeholder="Enter your email">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" autocomplete="false" name="password" class="form-control" placeholder="Enter your password">
                                <div class="input-group-text" data-password="false">
                                    👁
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Password confirmation</label>
                            <div class="input-group input-group-merge">
                                <input type="password" autocomplete="false" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Enter your password confirmation">
                                <div class="input-group-text" data-password="false">
                                    👁
                                </div>
                            </div>
                        </div>

                        <span class="text-secondary text-center" id="alertResponse"></span>
                        <div class="text-center d-grid">
                            <button class="btn btn-primary waves-effect waves-light g-recaptcha"
                                    data-sitekey="6LfVIkoqAAAAAM_PMWm85BMa7EqgZeCsUCjojQ-l"
                                    data-callback='ResetPassword'
                                    data-action='submit'
                                    type="button">
                                Reset Password
                                <span class="loadingResetPassword d-none"><x-spinner-15px color="text-white"/></span>
                            </button>
                        </div>
                        <div id="MyLoading" class="">
                            <img src="{{ asset('/assets/images/sec-loading-2.gif') }}" alt="">
                            <p>Check your connection ...</p>
                        </div>
                    </form>


                </div> <!-- end .card-body -->
            </div> <!-- end .align-items-center.d-flex.h-100-->
        </div>
        <!-- end auth-fluid-form-box-->

        <!-- Auth fluid right content -->
        <div class="auth-fluid-right text-center">
            <div class="auth-user-testimonial">
                <img src="{{ asset('assets/images/VisaPick_blackwhite_logo_02.png') }}" alt="">
            </div> <!-- end auth-user-testimonial-->
        </div>
        <!-- end Auth fluid right content -->
    </div>
    <!-- end auth-fluid-->

    @include('layouts.panel.shared.footer-script')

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
    // function ResetPassword(){
    //     $(".loadingResetPassword").removeClass('d-none');
    //     document.getElementById('g-recaptcha-response').value = ReCToken;
    //     $("form#ResetPassword").submit();
    // }
    function ResetPassword(){
        $("#alertResponse").html('');
        $(".success_send").addClass('d-none');
        let data = new FormData();
        data.append('_token', '{{ csrf_token() }}');
        data?.append('_method', "POST");
        data?.append('token', "{{ $request->route('token') }}");
        data.append('email', $("#emailaddress").val());
        data.append('password', $("#password").val());
        data.append('password_confirmation', $("#password_confirmation").val());
        data.append('g-recaptcha-response', ReCToken);
        $(".loadingResetPassword").removeClass('d-none');
        $.ajax({
            type: "POST",
            url: "{{ url('/reset-password') }}",
            data: data,
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            dataType: "json",
            success: function(response){
                $(".loadingResetPassword").addClass('d-none');
                if(!response?.errors){
                    $("#alertResponse").html(response?.message);
                }
                if(response?.data){
                    // $("#alertResponse").html(response?.message);
                    $(".success_send").removeClass('d-none');
                    getToken();
                }
            },
            error: function (data) {
                $(".loadingResetPassword").addClass('d-none');
                $("#alertResponse").html(data?.message);
                $.each(data.responseJSON.errors, function (key, value) {
                    $("#alertResponse").html(value);
                });
            },

        });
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
