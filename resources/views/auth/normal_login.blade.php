<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex,nofollow">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>page not found</title>
    <link href="{{asset('assets/panel/css/default/bootstrap.min.css')}}" rel="stylesheet" type="text/css" id="bs-default-stylesheet"/>
    <link href="{{asset('assets/panel/css/default/app.min.css')}} " rel="stylesheet" type="text/css" id="app-default-stylesheet"/>
    <link href="{{asset('assets/panel/css/default/bootstrap-dark.min.css')}} " rel="stylesheet" type="text/css" id="bs-dark-stylesheet" disabled/>
    <link href="{{asset('assets/panel/css/default/app-dark.min.css')}} " rel="stylesheet" type="text/css" id="app-dark-stylesheet" disabled/>
    <link href="{{asset('assets/panel/css/other.css')}}" rel="stylesheet" type="text/css"/>

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Vazirmatn', sans-serif;
        }
        .login-card {
            max-width: 400px;
            margin: auto;
            margin-top: 10vh;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.25);
        }
    </style>
</head>
<body>

<div class="card login-card p-4">
    <span class="logo-lg m-auto">
                                    <img src="{{asset('assets/images/logo-dark.png')}}" alt="" height="60">
                                </span>
    <h3 class="text-center mb-4">ورود به حساب</h3>
    <form action="/dsvwpovh34g380hbneorlvnl" method="post">
        @csrf
        @method('POST')
        <div class="mb-3">
            <label for="email" class="form-label">ایمیل</label>
            <input type="email" name="email" class="form-control ltr" id="email" placeholder="ایمیل خود را وارد کنید">
            @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>
        <div class="mb-3 position-relative ">
            <label for="password" class="form-label">رمز عبور</label>
            <div class="input-group ltr">
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       id="password" placeholder="رمز عبور">
                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                    👁️
                </button>
            </div>
            @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember">
                <label class="form-check-label" for="remember">
                    مرا به خاطر بسپار
                </label>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100">ورود</button>
    </form>
</div>

</body>
<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const passwordInput = document.getElementById('password');
        const isPassword = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
        this.textContent = isPassword ? '🙈' : '👁️';
    });
</script>
<script src="{{asset('assets/panel/js/vendor.min.js')}}"></script>
<script src="{{asset('assets/panel/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>
<script src="{{ asset('assets/panel/js/app.min.js')}}"></script>
</html>
