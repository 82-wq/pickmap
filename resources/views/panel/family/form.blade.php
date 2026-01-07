@extends(panelBladeType(), ["page_title"=> (isset($user) ? __("Edit Family") : __("Create Family"))])


@push('css')
    <style>

        .end-0 {
            right: auto !important;
        }

        div:not(body)::-webkit-scrollbar {
            width: 5px;
            height: 5px;
            border-radius: 10px;
            overflow: hidden;
        }

        div:not(body)::-webkit-scrollbar-track {
            background: #f3f7f9;
            border-radius: 10px;
            overflow: hidden;
        }

        div:not(body)::-webkit-scrollbar-thumb {
            background: #dadee0;
            border-radius: 10px;
            overflow: hidden;
        }

        div:not(body)::-webkit-scrollbar-thumb:hover {
            background: #6658dd;
        }

        .breadcrumb-item + .breadcrumb-item {
            padding-right: 0.5rem;
            padding-left: 0 !important;
        }

        .task-item:before {
            top: calc(50% - 10px);
            line-height: 1;
        }

        .search-bar span {
            left: auto;
        }

        .unselected-list {
            max-height: 300px;
            overflow-y: auto;
        }

        .unselected-list .bg-light {
            background-color: transparent !important;
            border-bottom: 1px solid #f3f7f9;
            margin-bottom: 0 !important;
        }

        .btn-group-200 {
            width: 200px;
            display: inline-block;
        }

        .btn-group-200 > .btn {
            float: left;
        }

        .collapse > div .bg-light {
            background-color: transparent !important;
            border: 2px solid #f3f7f9;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgb(241 85 108 / 50%);
            }

            100% {
                box-shadow: 0 0 0 10px rgb(241 85 108 / 0%);
            }
        }

        .pulse {
            animation-duration: 1s;
            animation-name: pulse;
            animation-iteration-count: infinite;
        }

        .ms-container {
            max-width: 100%;
        }

        .ms-container .ms-selectable,
        .ms-container .ms-selection {
            width: calc(50% - 10px);
        }

        .bg-placeholder.bg-light {
            background-color: #fff !important;
            border: 2px dashed rgb(247 184 75 / 30%) !important;
        }


        .dot-stage {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            padding: 2rem 0;
            margin: 0 -5%;
            overflow: hidden;
        }

        .dot-floating {
            position: relative;
            width: 10px;
            height: 10px;
            border-radius: 5px;
            background-color: #516FC3;
            color: #516FC3;
            -webkit-animation: dot-floating 3s infinite cubic-bezier(0.15, 0.6, 0.9, 0.1);
            animation: dot-floating 3s infinite cubic-bezier(0.15, 0.6, 0.9, 0.1);
        }

        .dot-floating::before, .dot-floating::after {
            content: "";
            display: inline-block;
            position: absolute;
            top: 0;
        }

        .dot-floating::before {
            left: -12px;
            width: 10px;
            height: 10px;
            border-radius: 5px;
            background-color: #516FC3;
            color: #516FC3;
            -webkit-animation: dot-floating-before 3s infinite ease-in-out;
            animation: dot-floating-before 3s infinite ease-in-out;
        }

        .dot-floating::after {
            left: -24px;
            width: 10px;
            height: 10px;
            border-radius: 5px;
            background-color: #516FC3;
            color: #516FC3;
            -webkit-animation: dot-floating-after 3s infinite cubic-bezier(0.4, 0, 1, 1);
            animation: dot-floating-after 3s infinite cubic-bezier(0.4, 0, 1, 1);
        }

        @-webkit-keyframes dot-floating {
            0% {
                left: calc(-50% - 5px);
            }
            75% {
                left: calc(50% + 105px);
            }
            100% {
                left: calc(50% + 105px);
            }
        }

        @keyframes dot-floating {
            0% {
                left: calc(-50% - 5px);
            }
            75% {
                left: calc(50% + 105px);
            }
            100% {
                left: calc(50% + 105px);
            }
        }

        @-webkit-keyframes dot-floating-before {
            0% {
                left: -50px;
            }
            50% {
                left: -12px;
            }
            75% {
                left: -50px;
            }
            100% {
                left: -50px;
            }
        }

        @keyframes dot-floating-before {
            0% {
                left: -50px;
            }
            50% {
                left: -12px;
            }
            75% {
                left: -50px;
            }
            100% {
                left: -50px;
            }
        }

        @-webkit-keyframes dot-floating-after {
            0% {
                left: -100px;
            }
            50% {
                left: -24px;
            }
            75% {
                left: -100px;
            }
            100% {
                left: -100px;
            }
        }

        @keyframes dot-floating-after {
            0% {
                left: -100px;
            }
            50% {
                left: -24px;
            }
            75% {
                left: -100px;
            }
            100% {
                left: -100px;
            }
        }

        .card {
            border-radius: 20px;
        }

        .btn {
            border-radius: 8px;
        }

        .sw-parent-user {
            cursor: pointer;
        }

        .sw-parent-user, .sw-parent-user * {
            transition: all .2s ease-in-out;
        }

        .sw-parent-user:hover, .sw-parent-user.active {
            background-color: #294DB6 !important;
        }

        .sw-parent-user:hover h3, .sw-parent-user.active h3 {
            color: #fff;
        }

        .sw-parent-user:hover .text-secondary, .sw-parent-user.active .text-secondary {
            color: #ddd !important;
        }

        .sw-parent-user:hover .btn-outline-primary, .sw-parent-user.active .btn-outline-primary {
            color: #fff;
            border-color: rgb(255 255 255 / 20%);
        }

        .sw-parent-user:hover .border-bottom, .sw-parent-user.active .border-bottom {
            border-bottom: 1px solid rgb(255 255 255 / 10%) !important;
        }

        .sw-parent-user:hover .text-muted, .sw-parent-user.active .text-muted {
            color: rgb(255 255 255 / 75%) !important;
        }

        .sw-user-list {
            padding: 8px;
            padding-left: 16px;
            margin-bottom: 10px;
            border-radius: 12px;
            background-color: #F5F6F8;
            cursor: pointer;
            transition: all .2s ease-in-out;
        }

        .sw-user-list:hover, .sw-user-list.active {
            border-color: #294DB6;
            background-color: #294DB6;
        }

        .sw-user-list h5 {
            transition: all .2s ease-in-out;
        }

        .sw-user-list:hover h5, .sw-user-list.active h5 {
            color: #fff;
        }

        .sw-user-list .text-muted {
            transition: all .2s ease-in-out;
        }

        .sw-user-list:hover .text-muted, .sw-user-list.active .text-muted {
            color: rgb(255 255 255 / 75%) !important;
        }

        .sw-user-list img {
            width: 50px;
            border-radius: 8px;
        }

        .rounded-3 {
            border-radius: 12px !important;
        }

        .navtab-bg .nav-link {
            padding: 15px 0;
            font-size: 16px;
            border-radius: 10px;
            background-color: #fff!important;
        }
        .nav-link.active{
            color: #fff!important;
            background: #473e9b!important;
        }
        .form-control, .form-select {
            font-size: 16px !important;
            padding: 12px 16px !important;
            border: 2px solid #F5F6F8 !important;
            border-radius: 12px !important;
        }

        .form-label {
            margin-right: 5px;
        }

        .bg-soft-success {
            background-color: rgb(26 188 156 / 10%) !important;
        }

        .form-control[type=file]::file-selector-button {
            border-radius: 8px;
            background-color: #fff;
            transition: all .2s ease-in-out;
        }

        .form-control[type=file]:hover::file-selector-button {
            color: #fff !important;
            background-color: var(--ct-component-active-bg) !important;
            box-shadow: 5px 0 10px rgba(0, 0, 0, 0.1);
        }

        input[type="file"] {
            position: relative;
        }

        input[type="file"]:after {
            content: 'بارگذاری مدرک';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            font-size: 13px;
            text-align: center;
            line-height: 40px;
            background-color: #f3f7f9;
            pointer-events: none;
            z-index: 9;
            transition: all .15s ease-in-out;
        }

        input[type="file"]:hover:after {
            color: #fff;
            background-color: #294DB6;
        }

        input[type="file"].is-valid:after {
            content: 'تائید شده';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            font-size: 14px;
            text-align: center;
            line-height: 42px;
            color: #1abc9c;
            background-color: #fff;
            pointer-events: none;
            z-index: 9;
        }

        input[type="file"].form-control {
            font-size: 11px;
        }

        .form-floating[dir=ltr] > .form-control ~ label {
            transform-origin: left top;
        }

        .my-add-user-list {
            max-height: 60vh;
            overflow-y: auto;
        }

        .my-add-user-list .form-check {
            padding-right: 0;
        }

        .my-add-user-list .form-check .form-check-input {
            float: left;
            margin-top: 8px;
        }

        .bg-soft-warning {
            background-color: rgb(247 184 75 / 12%) !important;
        }

        .item-img {
            height: 50px;
            width: 50px;
        }

        .select2-container--open{
            z-index: 100000000!important;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> isset($user) ? __("Edit Family") : __("Create Family") ,
            'items' => [
                ['title'=>__('Family'),'url' => url()->current()]
            ],
        ])@endcomponent
        <div class="row">
            <div class="col-xl-4 col-lg-5 col-md-12"
                 id="sidebarFamily">
                @include('panel.family.part.sidebar',['user'=> $user ?? null])
            </div>

            <div class="col-xl-8 col-lg-7 col-md-12 bg-white p-2"
                 id="familyContent">
                <div class="alert  text-center d-block w-100  p-5 "
                     onclick="runAnimation('sidebarFamily','animate__shakeY');">
                    <p class="text-center d-block m-0 font-20">
                        {{ __("Please choose") }}
                    </p>
                </div>
                {{--                @include('panel.family.familyContent')--}}
            </div>
        </div>
    </div>



    @include('panel.family.addUserToFamilyModal')
    @include('panel.user.createUserModal')
@endsection


@push('js')
    <script>

        let familyContent = $('div#familyContent');
        let sidebarFamily = $('div#sidebarFamily');
        let BASE_URL = "{{ url('/') }}";
        let Supervisor = {{ $user->id }};

        //get data of user family by userID from api and inner HTML in div#familyContent
        function showContent(object, userID, supervisor = false) {
            $(sidebarFamily).find('.sw-user-list,.sw-parent-user').removeClass('active');
            $(object).addClass('active');
            supervisor ? $(sidebarFamily).find('.sw-parent-user').addClass('active') : null;
            getUserData(userID);

            function getUserData(userID) {
                familyContent.html(loadingGif());
                let url = BASE_URL + '/families/' + (supervisor ? Supervisor : userID)  + '/edit';
                $.ajax({
                    url: url,
                    type: 'get',
                    data: '',
                    success: function (data) {
                        familyContent.html(data);
                    },
                });
            }
        }
    </script>
@endpush
