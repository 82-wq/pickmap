<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible"
          content="ie=edge">
    <title>{{ __("Generate File number") }}</title>
    <link rel="stylesheet"
          href="{{ asset('assets/site/assets/libs/bootstrap/css/bootstrap-grid.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/site/assets/libs/bootstrap/css/bootstrap.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/panel/libs/toastr/toastr.min.css') }}">

    <style>
        .card-header {
            font-size: 20px;
            font-weight: 600;
        }
        .form-control {
            padding: 12px 18px;
            border-radius: 12px;
            border-color: #ddd;
        }
        .rounded-3 {
            border-radius: 1.2rem!important;
        }
       .alert {
            font-size: 20px;
            border-style: dashed;
            border-width: 3px;
        }
    </style>

</head>
<body>

<div class="main">
    <div class="container">
        <div class="row">
            <div class="col-md-6 m-auto mt-5">
                <div class="card border-light rounded-3 overflow-hidden shadow-lg">
                    <div class="card-header bg-dark text-white border-0 py-3 text-center">
                        {{ __("Generate VisaPick file number") }}
                    </div>
                    <div class="card-body p-5">
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                @component('components.form.input',[
                                    'name' => 'first_name',
                                    'label' => 'First name (English)',
                                     'placeholder' => 'Please Enter first name in english',
                                    'required' => 'required',
                                ])@endcomponent
                            </div>
                            <div class="col-md-12">
                                @component('components.form.input',[
                                    'name' => 'last_name',
                                    'label' => 'Last name (English)',
                                    'placeholder' => 'Please Enter last name in english',
                                    'required' => 'required',
                                ])@endcomponent
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-12">
                                <button id="online_generator"
                                        class="btn btn-lg btn-success w-50 text-center d-block m-auto"
                                        type="button"
                                        onclick="generateFileNumber()">
                                    {{ __("Generate") }}
                                </button>
                            </div>
                        </div>

                        <div class="row" >
                            <div class="col-6 m-auto p-1" id="result"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
<script src="{{ asset('assets/panel/libs/jquery/3.2.1/jquery.min.js') }}"></script>
<script src="{{ asset('assets/panel/libs/toastr/toastr.min.js') }}"></script>
<script>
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
                localStorage.clear();
                sessionStorage.clear();
                let data = new FormData();
                data.append('_token', '{{ csrf_token() }}');
                data?.append('_method', "POST");
                $.ajax({
                    url:'/block-ip',
                    type: "post",
                    data: data,
                    processData: false,
                    contentType: false,
                    success: function(response){
                        window.location.href = '/';
                    },
                })
            }
        }, 1000);

        // Clean up the interval if the page is closed
        window.addEventListener('beforeunload', () => {
            clearInterval(checkDevTools);
        });
    })();
    function generateFileNumber(){
        let firstName = document.getElementById('first_name').value;
        let lastName = document.getElementById('last_name').value;
        if(firstName.length < 1){
            alert('please enter first name');
            return null;
        }
        if(lastName.length < 1){
            alert('please enter last name');
            return null;
        }

        //get 3 char from first name
        let firstNameChar = generateSlice(firstName,0,2).toUpperCase();;
        //get 2 char from last name
        let lastNameChar = generateSlice(lastName,0,4).toUpperCase();;
        // get year  like  2023 => 23
        let year = generateYear();
        // generate 4 random  char
        let random = generateRandomNumber(4);

        let result = lastNameChar + firstNameChar + '.' + year + '.' + random;

        let html = '<div class="alert alert-danger mt-2  text-center d-block p-2 font-weight-bold" onclick="copyToClipboard(\''+result+'\')">'+result+'</div>';

        document.getElementById('result').innerHTML = html;
    }

    function generateSlice(value, start = 0,end = 3){
        let charGenerate = value.slice(start,end);
        return charGenerate;
    }


    function generateYear(){
        let year = (new Date().getFullYear()).toString()
        let last2Char = year.slice(2,4);
        return last2Char;
    }
    function generateRandomNumber(length) {
        var result           = '';
        var characters       = '123456789';
        var charactersLength = characters.length;
        for ( var i = 0; i < length; i++ ) {
            result += characters.charAt(Math.floor(Math.random() * charactersLength));
        }
        return result;
    }


    function copyToClipboard(text){
        navigator.clipboard.writeText(text);
        flash('copy successfully','success');
    }

    //falsh alert
    function flash(message, color = 'success', isReload = false) {
        toastr[color](message);
        if (isReload) {
            location.reload()
        }
    }

    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": false,
        "progressBar": true,
        "positionClass": "toast-bottom-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "7000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut",
        "rtl": false
    }


</script>
</html>
