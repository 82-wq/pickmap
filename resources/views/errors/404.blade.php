<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.panel.shared/title-meta', ['title' => 'Page not found'])
    @include('layouts.panel.shared/head-css', ["mode" => $mode ?? '', "demo" => $demo ?? ''])
</head>

<body>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-xl-4 mb-4 mt-5">
            <div class="error-text-box">
                <svg viewBox="0 0 600 200">
                    <symbol id="s-text">
                        <text text-anchor="middle" x="50%" y="50%" dy=".35em">404!</text>
                    </symbol>
                    <use class="text" xlink:href="#s-text"></use>
                    <use class="text" xlink:href="#s-text"></use>
                    <use class="text" xlink:href="#s-text"></use>
                    <use class="text" xlink:href="#s-text"></use>
                    <use class="text" xlink:href="#s-text"></use>
                </svg>
            </div>
            <div class="text-center">
                <h3 class="mt-0 mb-2">{{ __("Whoops! Page not found") }}</h3>
                <p class="text-muted mb-3">
                    {{ __("It's looking like you may have taken a wrong turn. Don't worry... it happens to the best of us. You might want to check your internet connection. Here's a little tip that might help you get back on track.") }}
                </p>
                <a href="{{url('/')}}" class="btn btn-success waves-effect waves-light">{{ __("Back to Home") }}</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>